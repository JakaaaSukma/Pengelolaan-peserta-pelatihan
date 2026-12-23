<?php

namespace App\Services;

use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use ZipArchive;

class SimpleXlsxExporter
{
    /**
     * Build a multi-sheet .xlsx binary download response using PHP's built-in ZipArchive.
     *
     * @param  array<int, array{name: string, rows: array<int, array<int, string|int|float|null>>, header_row?: int}>  $sheets
     */
    public static function downloadXlsx(array $sheets, string $filename): BinaryFileResponse
    {
        $tempPath = tempnam(sys_get_temp_dir(), 'tt_xlsx_') . '.xlsx';
        $zip = new ZipArchive();

        if ($zip->open($tempPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Gagal membuat arsip file Excel.');
        }

        $normalizedSheets = [];
        $usedNames = [];

        foreach ($sheets as $index => $sheet) {
            $rawName = preg_replace('/[\\\\\/\?\*\[\]:]/', ' ', (string) ($sheet['name'] ?? ('Sheet ' . ($index + 1))));
            $baseName = mb_substr(trim($rawName) ?: ('Sheet' . ($index + 1)), 0, 28);
            $sheetName = $baseName;
            $suffix = 2;
            while (in_array(mb_strtolower($sheetName), $usedNames, true)) {
                $sheetName = mb_substr($baseName, 0, 25) . ' ' . $suffix++;
            }
            $usedNames[] = mb_strtolower($sheetName);

            $normalizedSheets[] = [
                'name' => $sheetName,
                'rows' => $sheet['rows'] ?? [],
                'header_row' => $sheet['header_row'] ?? 0,
            ];
        }

        $zip->addFromString('[Content_Types].xml', self::contentTypesXml(count($normalizedSheets)));
        $zip->addFromString('_rels/.rels', self::rootRelsXml());
        $zip->addFromString('xl/workbook.xml', self::workbookXml($normalizedSheets));
        $zip->addFromString('xl/_rels/workbook.xml.rels', self::workbookRelsXml(count($normalizedSheets)));
        $zip->addFromString('xl/styles.xml', self::stylesXml());

        foreach ($normalizedSheets as $idx => $sheet) {
            $sheetNum = $idx + 1;
            $zip->addFromString(
                "xl/worksheets/sheet{$sheetNum}.xml",
                self::worksheetXml($sheet['rows'], (int) $sheet['header_row'])
            );
        }

        $zip->close();

        return response()->download(
            $tempPath,
            $filename,
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        )->deleteFileAfterSend(true);
    }

    /**
     * Build a UTF-8 BOM CSV download response compatible with Excel.
     *
     * @param  array<int, array<int, string|int|float|null>>  $rows
     */
    public static function downloadCsv(array $rows, string $filename): StreamedResponse
    {
        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Microsoft Excel
            fwrite($handle, "\xEF\xBB\xBF");

            foreach ($rows as $row) {
                $safeRow = array_map(fn ($cell) => self::sanitizeCsvCell($cell), $row);
                fputcsv($handle, $safeRow);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private static function sanitizeCsvCell(string|int|float|null $value): string
    {
        if ($value === null) {
            return '';
        }
        $str = (string) $value;
        // Neutralize formula injection in CSV consumers while allowing negative numeric strings cleanly
        if (preg_match('/^[\s\x00-\x1F]*[=+@\t\r]/', $str) === 1) {
            return "'" . $str;
        }
        if (preg_match('/^[\s\x00-\x1F]*-/', $str) === 1 && ! is_numeric(trim($str))) {
            return "'" . $str;
        }

        return $str;
    }

    private static function cleanXmlString(string $value): string
    {
        $stripped = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $value) ?? $value;

        return htmlspecialchars($stripped, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private static function columnLetter(int $index): string
    {
        $letter = '';
        $n = $index + 1;
        while ($n > 0) {
            $rem = ($n - 1) % 26;
            $letter = chr(65 + $rem) . $letter;
            $n = intdiv($n - 1, 26);
        }

        return $letter;
    }

    /**
     * @param  array<int, array<int, string|int|float|null>>  $rows
     */
    private static function worksheetXml(array $rows, int $headerRow): string
    {
        $colWidths = [];
        foreach ($rows as $row) {
            foreach ($row as $colIdx => $cell) {
                $len = mb_strlen((string) ($cell ?? ''));
                $colWidths[$colIdx] = max($colWidths[$colIdx] ?? 10, min(48, $len + 4));
            }
        }

        $colsXml = '';
        if (! empty($colWidths)) {
            $colsXml .= '<cols>';
            foreach ($colWidths as $colIdx => $width) {
                $cNum = $colIdx + 1;
                $colsXml .= '<col min="' . $cNum . '" max="' . $cNum . '" width="' . $width . '" customWidth="1"/>';
            }
            $colsXml .= '</cols>';
        }

        $sheetData = '';
        foreach ($rows as $rIdx => $row) {
            $rNum = $rIdx + 1;
            $style = $rIdx === $headerRow ? ' s="1"' : ($rIdx < $headerRow ? ' s="2"' : '');
            $sheetData .= '<row r="' . $rNum . '">';
            foreach ($row as $cIdx => $value) {
                $ref = self::columnLetter($cIdx) . $rNum;
                if ($value === null || $value === '') {
                    $sheetData .= '<c r="' . $ref . '"' . $style . '/>';
                    continue;
                }

                if (is_int($value) || is_float($value)) {
                    $sheetData .= '<c r="' . $ref . '"' . $style . '><v>' . $value . '</v></c>';
                } else {
                    $escaped = self::cleanXmlString((string) $value);
                    $sheetData .= '<c r="' . $ref . '"' . $style . ' t="inlineStr"><is><t>' . $escaped . '</t></is></c>';
                }
            }
            $sheetData .= '</row>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . $colsXml
            . '<sheetData>' . $sheetData . '</sheetData>'
            . '</worksheet>';
    }

    private static function contentTypesXml(int $sheetCount): string
    {
        $overrides = '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>';

        for ($i = 1; $i <= $sheetCount; $i++) {
            $overrides .= '<Override PartName="/xl/worksheets/sheet' . $i . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . $overrides
            . '</Types>';
    }

    private static function rootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
    }

    /**
     * @param  array<int, array{name: string}>  $sheets
     */
    private static function workbookXml(array $sheets): string
    {
        $sheetsXml = '';
        foreach ($sheets as $idx => $sheet) {
            $id = $idx + 1;
            $name = self::cleanXmlString($sheet['name']);
            $sheetsXml .= '<sheet name="' . $name . '" sheetId="' . $id . '" r:id="rId' . $id . '"/>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>' . $sheetsXml . '</sheets>'
            . '</workbook>';
    }

    private static function workbookRelsXml(int $sheetCount): string
    {
        $rels = '';
        for ($i = 1; $i <= $sheetCount; $i++) {
            $rels .= '<Relationship Id="rId' . $i . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . $i . '.xml"/>';
        }
        $stylesId = $sheetCount + 1;
        $rels .= '<Relationship Id="rId' . $stylesId . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . $rels
            . '</Relationships>';
    }

    private static function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="3">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FF1C1917"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="4">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFB91C1C"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF5F5F4"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><bottom style="thin"><color rgb="FFD6D3D1"/></bottom></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="3">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"/>'
            . '<xf numFmtId="0" fontId="2" fillId="3" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
            . '</cellXfs>'
            . '</styleSheet>';
    }
}
