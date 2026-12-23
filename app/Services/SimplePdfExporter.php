<?php

namespace App\Services;

use Symfony\Component\HttpFoundation\StreamedResponse;

class SimplePdfExporter
{
    public const PAGE_WIDTH = 841.89; // A4 Landscape width in pt
    public const PAGE_HEIGHT = 595.28; // A4 Landscape height in pt

    /** @var array<int, string> */
    private array $pages = [];

    private string $currentStream = '';

    /**
     * Approximate WinAnsi character width factor for Helvetica at 1pt.
     */
    private const CHAR_WIDTH_NARROW = 'fijltI1.,:;|!()[]{}\'" ';
    private const CHAR_WIDTH_WIDE = 'mwMWGOQD@%#';

    public function addPage(): void
    {
        if ($this->currentStream !== '') {
            $this->pages[] = $this->currentStream;
        }
        $this->currentStream = '';
    }

    /**
     * Draw a rectangle using top-down coordinates (y=0 at top of page).
     *
     * @param  array{0: float, 1: float, 2: float}|null  $fillRgb
     * @param  array{0: float, 1: float, 2: float}|null  $strokeRgb
     */
    public function rect(
        float $x,
        float $yTop,
        float $w,
        float $h,
        ?array $fillRgb = null,
        ?array $strokeRgb = null,
        float $lineWidth = 0.6
    ): void {
        $yBottom = self::PAGE_HEIGHT - $yTop - $h;
        $cmd = "q\n";
        if ($fillRgb !== null) {
            $cmd .= sprintf("%.3F %.3F %.3F rg\n", $fillRgb[0], $fillRgb[1], $fillRgb[2]);
        }
        if ($strokeRgb !== null) {
            $cmd .= sprintf("%.3F w %.3F %.3F %.3F RG\n", $lineWidth, $strokeRgb[0], $strokeRgb[1], $strokeRgb[2]);
        }

        $op = match (true) {
            $fillRgb !== null && $strokeRgb !== null => 'B',
            $fillRgb !== null => 'f',
            $strokeRgb !== null => 'S',
            default => 'n',
        };

        $cmd .= sprintf("%.2F %.2F %.2F %.2F re %s\nQ\n", $x, $yBottom, $w, $h, $op);
        $this->currentStream .= $cmd;
    }

    /**
     * Draw a straight line using top-down coordinates.
     *
     * @param  array{0: float, 1: float, 2: float}  $rgb
     */
    public function line(
        float $x1,
        float $yTop1,
        float $x2,
        float $yTop2,
        array $rgb = [0, 0, 0],
        float $lineWidth = 0.6,
        bool $dashed = false
    ): void {
        $py1 = self::PAGE_HEIGHT - $yTop1;
        $py2 = self::PAGE_HEIGHT - $yTop2;
        $dashCmd = $dashed ? "[3 2] 0 d\n" : '';
        $this->currentStream .= sprintf(
            "q\n%.3F w %.3F %.3F %.3F RG\n%s%.2F %.2F m %.2F %.2F l S\nQ\n",
            $lineWidth,
            $rgb[0],
            $rgb[1],
            $rgb[2],
            $dashCmd,
            $x1,
            $py1,
            $x2,
            $py2
        );
    }

    /**
     * Draw a continuous polyline across top-down points [[x, yTop], ...].
     *
     * @param  array<int, array{0: float, 1: float}>  $points
     * @param  array{0: float, 1: float, 2: float}  $rgb
     */
    public function polyline(array $points, array $rgb, float $lineWidth = 1.3): void
    {
        if (count($points) < 2) {
            return;
        }

        $cmd = sprintf("q\n%.3F w 1 J 1 j %.3F %.3F %.3F RG\n", $lineWidth, $rgb[0], $rgb[1], $rgb[2]);
        foreach ($points as $idx => $pt) {
            $px = $pt[0];
            $py = self::PAGE_HEIGHT - $pt[1];
            $cmd .= sprintf("%.2F %.2F %s\n", $px, $py, $idx === 0 ? 'm' : 'l');
        }
        $cmd .= "S\nQ\n";
        $this->currentStream .= $cmd;
    }

    /**
     * Draw a small square/circle marker using top-down center coordinates.
     *
     * @param  array{0: float, 1: float, 2: float}  $rgb
     */
    public function dot(float $cx, float $cyTop, float $radius, array $rgb): void
    {
        $this->rect($cx - $radius, $cyTop - $radius, $radius * 2, $radius * 2, $rgb, null, 0);
    }

    /**
     * Draw single-line text using top-down baseline coordinate.
     * Font keys: 'F1' = Helvetica, 'F2' = Helvetica-Bold, 'F3' = Helvetica-Oblique.
     *
     * @param  array{0: float, 1: float, 2: float}  $rgb
     */
    public function text(
        float $x,
        float $yTopBaseline,
        string $text,
        float $fontSize = 9.5,
        string $font = 'F1',
        array $rgb = [0, 0, 0],
        string $align = 'left',
        float $boxWidth = 0.0,
        bool $underline = false
    ): void {
        $encoded = $this->toWinAnsi($text);
        $textW = $this->estimateWidth($encoded, $fontSize, $font === 'F2');

        $drawX = $x;
        if ($boxWidth > 0) {
            if ($align === 'center') {
                $drawX = $x + max(0, ($boxWidth - $textW) / 2);
            } elseif ($align === 'right') {
                $drawX = $x + max(0, $boxWidth - $textW);
            }
        } elseif ($align === 'right') {
            $drawX = $x - $textW;
        }

        $py = self::PAGE_HEIGHT - $yTopBaseline;
        $escaped = $this->escapePdfText($encoded);

        $this->currentStream .= sprintf(
            "q\nBT\n/%s %.2F Tf\n%.3F %.3F %.3F rg\n1 0 0 1 %.2F %.2F Tm\n(%s) Tj\nET\nQ\n",
            $font,
            $fontSize,
            $rgb[0],
            $rgb[1],
            $rgb[2],
            $drawX,
            $py,
            $escaped
        );

        if ($underline && $textW > 0) {
            $this->line($drawX, $yTopBaseline + 1.5, $drawX + $textW, $yTopBaseline + 1.5, $rgb, max(0.5, $fontSize * 0.08));
        }
    }

    /**
     * Draw 90-degree counter-clockwise rotated text centered vertically around (x, cyTop).
     *
     * @param  array{0: float, 1: float, 2: float}  $rgb
     */
    public function rotatedText90(
        float $x,
        float $cyTop,
        string $text,
        float $fontSize = 8.5,
        string $font = 'F2',
        array $rgb = [0, 0, 0]
    ): void {
        $encoded = $this->toWinAnsi($text);
        $textW = $this->estimateWidth($encoded, $fontSize, $font === 'F2');
        $py = self::PAGE_HEIGHT - $cyTop - ($textW / 2);
        $escaped = $this->escapePdfText($encoded);

        $this->currentStream .= sprintf(
            "q\nBT\n/%s %.2F Tf\n%.3F %.3F %.3F rg\n0 1 -1 0 %.2F %.2F Tm\n(%s) Tj\nET\nQ\n",
            $font,
            $fontSize,
            $rgb[0],
            $rgb[1],
            $rgb[2],
            $x,
            $py,
            $escaped
        );
    }

    public function truncateToWidth(string $text, float $maxWidthPt, float $fontSize = 8.0, bool $bold = false): string
    {
        $clean = trim(preg_replace('/\s+/', ' ', $text) ?? $text);
        if ($clean === '') {
            return '-';
        }
        if ($this->estimateWidth($clean, $fontSize, $bold) <= $maxWidthPt) {
            return $clean;
        }

        $out = $clean;
        while (mb_strlen($out) > 2 && $this->estimateWidth($out . '...', $fontSize, $bold) > $maxWidthPt) {
            $out = mb_substr($out, 0, -1);
        }

        return rtrim($out) . '...';
    }

    public function toBinaryString(): string
    {
        $allPages = $this->pages;
        if ($this->currentStream !== '') {
            $allPages[] = $this->currentStream;
        }
        if (empty($allPages)) {
            $allPages[] = '';
        }

        // Fixed objects: 1=Catalog, 2=Pages, 3=F1 Helvetica, 4=F2 Helvetica-Bold, 5=F3 Helvetica-Oblique
        $objects = [
            1 => '', // placeholder for Catalog
            2 => '', // placeholder for Pages
            3 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
            5 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Oblique /Encoding /WinAnsiEncoding >>',
        ];

        $pageObjIds = [];
        $nextId = 6;

        foreach ($allPages as $streamContent) {
            $pageId = $nextId++;
            $contentId = $nextId++;
            $pageObjIds[] = $pageId;

            $compressed = gzcompress($streamContent, 6);
            $streamData = $compressed !== false ? $compressed : $streamContent;
            $filter = $compressed !== false ? '/Filter /FlateDecode ' : '';

            $objects[$contentId] = "<< {$filter}/Length " . strlen($streamData) . " >>\nstream\n{$streamData}\nendstream";
            $objects[$pageId] = sprintf(
                '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2F %.2F] /Resources << /Font << /F1 3 0 R /F2 4 0 R /F3 5 0 R >> >> /Contents %d 0 R >>',
                self::PAGE_WIDTH,
                self::PAGE_HEIGHT,
                $contentId
            );
        }

        $kidsRefs = implode(' ', array_map(fn ($id) => "{$id} 0 R", $pageObjIds));
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[2] = '<< /Type /Pages /Kids [ ' . $kidsRefs . ' ] /Count ' . count($pageObjIds) . ' >>';
        ksort($objects);

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [0 => 0];

        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $totalObjs = count($objects) + 1;
        $pdf .= "xref\n0 {$totalObjs}\n";
        $pdf .= "0000000000 65535 f \n";
        foreach ($objects as $id => $_body) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$id]);
        }

        $pdf .= "trailer\n<< /Size {$totalObjs} /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }

    public function download(string $filename): StreamedResponse
    {
        $binary = $this->toBinaryString();

        return response()->streamDownload(function () use ($binary) {
            echo $binary;
        }, $filename, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    /**
     * Render one full A4 Landscape page matching the company Kraepelin GRAFIK PDF template.
     *
     * @param  array<string, mixed>|null  $eval
     */
    public function renderKraepelinTemplatePage(string $memberName, ?array $eval, ?string $submittedLabel = null): void
    {
        $this->addPage();

        // Outer heavy black border (matching reference PDF)
        $this->rect(22, 26, 797.89, 534, [1, 1, 1], [0, 0, 0], 1.8);

        // Top Header: NAMA + HASIL PSIKOTEST
        $upperName = mb_strtoupper(trim($memberName) ?: '-');
        $this->text(28, 43, 'NAMA :   ' . $this->truncateToWidth($upperName, 290, 11, true), 11, 'F2', [0, 0, 0], 'left', 0, true);
        $this->text(340, 43, 'HASIL PSIKOTEST', 11, 'F2', [0, 0, 0], 'left', 0, true);

        if ($submittedLabel) {
            $this->text(530, 43, $submittedLabel, 8.2, 'F1', [0.35, 0.35, 0.35], 'right', 280);
        }

        // Chart Outer Box
        $boxX = 32;
        $boxY = 56;
        $boxW = 777.89;
        $boxH = 318;
        $this->rect($boxX, $boxY, $boxW, $boxH, [1, 1, 1], [0.45, 0.45, 0.45], 0.6);

        // Chart Heading
        $this->text($boxX, 74, 'GRAFIK HASIL TES KRAEPELIN', 12, 'F2', [0.2, 0.2, 0.2], 'center', $boxW);

        // Y-axis title ("Nilai Y") rotated vertically
        $this->rotatedText90(46, 198, 'Nilai Y', 8.5, 'F2', [0, 0, 0]);

        // Plot grid geometry (50 columns)
        $plotLeft = 82;
        $plotRight = 798;
        $plotW = $plotRight - $plotLeft; // 716 pt -> 14.32 pt per column
        $colW = $plotW / 50.0;
        $plotTop = 86;
        $plotBottom = 314;
        $plotH = $plotBottom - $plotTop; // 228 pt

        $recap = $eval['recap'] ?? null;
        $scoring = $eval['scoring'] ?? null;
        $yValues = is_array($recap['y'] ?? null) ? array_values($recap['y']) : [];
        $hasData = is_array($eval) && count($yValues) >= 2 && is_array($scoring);

        $a = $hasData ? (float) $scoring['regresi']['a'] : 0.0;
        $b = $hasData ? (float) $scoring['regresi']['b'] : 0.0;

        $yDisplay = [];
        $regDisplay = [];
        for ($i = 0; $i < 50; $i++) {
            $xCol = $i + 1;
            $yDisplay[] = $hasData && isset($yValues[$i]) ? (float) $yValues[$i] : 0.0;
            $regDisplay[] = $hasData ? max(0.0, $a + ($b * $xCol)) : 0.0;
        }

        $maxVal = max(max($yDisplay), max($regDisplay));
        if (! $hasData || $maxVal <= 0) {
            $yMax = 1.0;
            $yStep = 0.1;
            $isDecimalScale = true;
        } elseif ($maxVal <= 10) {
            $yMax = 10.0;
            $yStep = 1.0;
            $isDecimalScale = false;
        } elseif ($maxVal <= 20) {
            $yMax = 20.0;
            $yStep = 2.0;
            $isDecimalScale = false;
        } else {
            $yMax = (float) (ceil($maxVal / 5) * 5);
            $yStep = $yMax <= 35 ? 5.0 : 10.0;
            $isDecimalScale = false;
        }

        // Horizontal Y gridlines & tick labels
        $steps = (int) round($yMax / $yStep);
        for ($s = 0; $s <= $steps; $s++) {
            $val = $s * $yStep;
            $gy = $plotBottom - (($val / $yMax) * $plotH);
            $isBase = $s === 0;
            $this->line($plotLeft, $gy, $plotRight, $gy, $isBase ? [0.2, 0.2, 0.2] : [0.76, 0.76, 0.76], $isBase ? 0.8 : 0.45);
            $tickStr = $isDecimalScale
                ? ($val == 0.0 ? '0' : ($val >= 0.99 ? '1' : str_replace('.', ',', number_format($val, 1))))
                : (string) (int) round($val);
            $this->text($plotLeft - 4, $gy + 2.5, $tickStr, 7.2, 'F1', [0.15, 0.15, 0.15], 'right');
        }

        // Vertical column boundaries (0..50)
        for ($c = 0; $c <= 50; $c++) {
            $gx = $plotLeft + ($c * $colW);
            $this->line($gx, $plotTop, $gx, $plotBottom, [0.8, 0.8, 0.8], 0.45);
        }
        $this->line($plotLeft, $plotTop, $plotLeft, $plotBottom, [0.25, 0.25, 0.25], 0.75);

        // Plot actual y polyline (blue) & regression polyline (red)
        $yPts = [];
        $regPts = [];
        for ($c = 0; $c < 50; $c++) {
            $cx = $plotLeft + (($c + 0.5) * $colW);
            $cy = $plotBottom - (min($yMax, max(0.0, $yDisplay[$c])) / $yMax) * $plotH;
            $ry = $plotBottom - (min($yMax, max(0.0, $regDisplay[$c])) / $yMax) * $plotH;
            $yPts[] = [$cx, $cy];
            $regPts[] = [$cx, $ry];
        }

        if ($hasData) {
            $this->polyline($yPts, [0.145, 0.388, 0.922], 1.35);
            foreach ($yPts as $pt) {
                $this->dot($pt[0], $pt[1], 1.5, [0.145, 0.388, 0.922]);
            }
            $this->polyline($regPts, [0.863, 0.149, 0.149], 1.2);
        }

        // Attached Chart Data Table directly below plot (3 rows: Col 1..50, y, a+bx)
        $tblTop = $plotBottom;
        $rowH = 16.5;
        $legX = 40;
        $legW = $plotLeft - $legX; // 42 pt

        for ($r = 0; $r < 3; $r++) {
            $ry = $tblTop + ($r * $rowH);
            // Left legend cell
            $this->rect($legX, $ry, $legW, $rowH, null, [0.65, 0.65, 0.65], 0.45);

            if ($r === 1) {
                $this->line($legX + 4, $ry + 8.2, $legX + 16, $ry + 8.2, [0.145, 0.388, 0.922], 1.5);
                $this->text($legX + 19, $ry + 11, 'y', 7.2, 'F2', [0.1, 0.1, 0.1]);
            } elseif ($r === 2) {
                $this->line($legX + 4, $ry + 8.2, $legX + 16, $ry + 8.2, [0.863, 0.149, 0.149], 1.5);
                $this->text($legX + 18, $ry + 11, 'a+bx', 6.5, 'F2', [0.1, 0.1, 0.1]);
            }

            // 50 Column cells
            for ($c = 0; $c < 50; $c++) {
                $cx = $plotLeft + ($c * $colW);
                $this->rect($cx, $ry, $colW, $rowH, null, [0.68, 0.68, 0.68], 0.4);
                $cellTxt = match ($r) {
                    0 => (string) ($c + 1),
                    1 => (string) (int) round($yDisplay[$c]),
                    2 => $hasData ? (string) round($regDisplay[$c], 1) : '0',
                };
                $font = $r === 0 ? 'F2' : 'F1';
                $size = $r === 2 && strlen($cellTxt) >= 4 ? 5.6 : 6.6;
                $this->text($cx, $ry + 11, $cellTxt, $size, $font, [0.1, 0.1, 0.1], 'center', $colW);
            }
        }

        // Bottom Psychometric Summary & Analysis Section (matching reference PDF bottom block)
        $botY = 392;
        $this->text(118, $botY, 'Pembulatan', 9.5, 'F2', [0, 0, 0], 'center', 72, true);
        $this->text(215, $botY, 'Analisis', 9.5, 'F2', [0, 0, 0], 'center', 130, true);
        $this->text(360, $botY, 'Kategori / Norma', 9.5, 'F2', [0, 0, 0], 'center', 120, true);

        $pankerVal = $hasData ? number_format((float) $scoring['panker']['nilai'], 2) : '-';
        $jankerVal = $hasData ? number_format((float) $scoring['janker']['nilai'], 2) : '-';
        $hankerVal = $hasData ? number_format((float) $scoring['hanker']['nilai'], 2) : '-';
        $y0Val = $hasData ? number_format($a, 2) : '-';
        $y50Val = $hasData ? number_format($a + (50 * $b), 2) : '-';
        $hankerNum = $hasData ? (float) $scoring['hanker']['nilai'] : 0.0;
        $diffVal = $hasData ? number_format($hankerNum, 2) : '-';
        $trendWord = ! $hasData ? 'belum dikerjakan' : ($hankerNum > 0.05 ? 'meningkat' : ($hankerNum < -0.05 ? 'menurun' : 'stabil'));
        $tiankerVal = $hasData ? (string) $scoring['tianker']['nilai'] : '-';

        $rows = [
            [
                'label' => 'Panker',
                'val' => $pankerVal,
                'highlight' => true,
                'factor' => '(speed factor)',
                'factorColor' => [0.1, 0.1, 0.1],
                'kat' => $hasData ? $scoring['panker']['kategori'] : '-',
                'katColor' => [0.11, 0.31, 0.85],
            ],
            [
                'label' => 'Janker',
                'val' => $jankerVal,
                'highlight' => true,
                'factor' => '(rithme factor)',
                'factorColor' => [0.1, 0.1, 0.1],
                'kat' => $hasData ? $scoring['janker']['kategori'] : '-',
                'katColor' => [0.11, 0.31, 0.85],
            ],
            [
                'label' => 'Hanker',
                'val' => $hankerVal,
                'highlight' => false,
                'factor' => '(ausdeur factor)',
                'factorColor' => [0.1, 0.1, 0.1],
                'kat' => '',
                'katColor' => [0.1, 0.1, 0.1],
            ],
            [
                'label' => 'y(0)',
                'val' => $y0Val,
                'highlight' => false,
                'factor' => '',
                'factorColor' => [0.1, 0.1, 0.1],
                'kat' => '',
                'katColor' => [0.1, 0.1, 0.1],
            ],
            [
                'label' => 'y(50)',
                'val' => $y50Val,
                'highlight' => false,
                'factor' => '',
                'factorColor' => [0.1, 0.1, 0.1],
                'kat' => '',
                'katColor' => [0.1, 0.1, 0.1],
            ],
            [
                'label' => 'y(50)-y(0)',
                'val' => $diffVal,
                'highlight' => false,
                'factor' => $trendWord,
                'factorColor' => [0.82, 0.12, 0.12],
                'kat' => $hasData ? $scoring['hanker']['kategori'] : '-',
                'katColor' => [0.11, 0.31, 0.85],
            ],
            [
                'label' => 'Tianker',
                'val' => $tiankerVal,
                'highlight' => true,
                'factor' => '(salah + terlewat)',
                'factorColor' => [0.1, 0.1, 0.1],
                'kat' => $hasData ? $scoring['tianker']['kategori'] : '-',
                'katColor' => [0.11, 0.31, 0.85],
            ],
        ];

        foreach ($rows as $idx => $item) {
            $ry = 402 + ($idx * 20);
            $this->text(32, $ry + 13, $item['label'], 9.2, 'F2', [0, 0, 0], 'center', 82, true);

            if ($item['highlight']) {
                $this->rect(124, $ry, 60, 18, [0.996, 0.886, 0.886], [0.863, 0.149, 0.149], 0.7);
                $this->text(124, $ry + 12.5, $item['val'], 9, 'F2', [0.6, 0.08, 0.08], 'center', 60);
            } else {
                $this->rect(124, $ry, 60, 18, [0.98, 0.98, 0.98], [0.8, 0.8, 0.8], 0.45);
                $this->text(124, $ry + 12.5, $item['val'], 9, 'F2', [0.1, 0.1, 0.1], 'center', 60);
            }

            if ($item['factor'] !== '') {
                $fontType = $item['label'] === 'y(50)-y(0)' ? 'F2' : 'F3';
                $this->text(204, $ry + 12.5, $item['factor'], 8.8, $fontType, $item['factorColor'], 'left', 150);
            }

            if ($item['kat'] !== '') {
                $this->text(360, $ry + 12.5, $item['kat'], 8.8, 'F2', $item['katColor'], 'center', 120);
            }
        }

        // Right-side summary card (clean telemetry without altering reference layout)
        $statX = 505;
        $statY = 396;
        $statW = 298;
        $statH = 148;
        $this->rect($statX, $statY, $statW, $statH, [0.98, 0.98, 0.98], [0.75, 0.75, 0.75], 0.6);
        $this->text($statX + 12, $statY + 18, 'RINGKASAN PENGERJAAN KRAEPELIN', 8.5, 'F2', [0.15, 0.15, 0.15]);
        $this->line($statX + 12, $statY + 24, $statX + $statW - 12, $statY + 24, [0.82, 0.82, 0.82], 0.5);

        $kode = $eval['kode'] ?? ['panker' => 3, 'janker' => 3, 'hanker' => 3, 'tianker' => 3];
        $telemetry = [
            ['Total Dijawab (Sum of Test)', $hasData ? (string) ($eval['diisi_total'] ?? 0) . ' pasangan' : 'Belum dikerjakan'],
            ['Jawaban Benar / Salah', $hasData ? (($recap['benar'] ?? 0) . ' benar / ' . ($recap['salah'] ?? 0) . ' salah') : '-'],
            ['Dilewati (Skip) / Ketelitian', $hasData ? (($recap['terlewat'] ?? 0) . ' skip / ' . number_format((float) ($eval['accuracy'] ?? 0), 2) . '%') : '-'],
            ['Persamaan Garis Regresi', $hasData ? sprintf('y = %.2f + (%.4f)x', $a, $b) : '-'],
            ['Kode Norma Pendidikan', sprintf('P%d · J%d · H%d · T%d', $kode['panker'], $kode['janker'], $kode['hanker'], $kode['tianker'])],
            ['Perpindahan Tab Browser', $hasData ? ((int) ($eval['tab_switch_count'] ?? 0) . 'x tercatat') : '0x'],
        ];

        foreach ($telemetry as $tIdx => $pair) {
            $ty = $statY + 41 + ($tIdx * 17.5);
            $this->text($statX + 12, $ty, $pair[0], 7.8, 'F1', [0.35, 0.35, 0.35]);
            $this->text($statX + $statW - 12, $ty, $pair[1], 7.8, 'F2', [0.1, 0.1, 0.1], 'right');
        }
    }

    /**
     * Render clean paginated tabular pages (used for Profil Member & Matematika Dasar PDFs).
     *
     * @param  array<int, string>  $headers
     * @param  array<int, float>  $colWidths
     * @param  array<int, array<int, string|int|float|null>>  $rows
     * @param  array<int, string>  $metaLines
     */
    public function renderTablePages(
        string $title,
        array $metaLines,
        array $headers,
        array $colWidths,
        array $rows,
        string $footerNote = ''
    ): void {
        $marginX = 24.0;
        $headerH = 22.0;
        $rowH = 19.0;
        $maxBottomY = 556.0;

        $chunks = empty($rows) ? [[]] : [];
        if (! empty($rows)) {
            $startY = 92.0 + $headerH;
            $perPage = max(1, (int) floor(($maxBottomY - $startY) / $rowH));
            $chunks = array_chunk($rows, $perPage);
        }

        $totalPages = count($chunks);
        foreach ($chunks as $pageIndex => $chunk) {
            $this->addPage();
            $this->rect(18, 20, 805.89, 555, [1, 1, 1], [0.2, 0.2, 0.2], 1.0);

            $this->text($marginX, 40, $title, 13, 'F2', [0.11, 0.1, 0.09]);
            $metaLine = implode('   |   ', $metaLines);
            $this->text($marginX, 55, $this->truncateToWidth($metaLine, 760, 8.2), 8.2, 'F1', [0.38, 0.35, 0.33]);
            $this->text(798, 40, 'Halaman ' . ($pageIndex + 1) . ' / ' . $totalPages, 8, 'F2', [0.45, 0.45, 0.45], 'right');
            $this->line($marginX, 64, 808, 64, [0.85, 0.15, 0.15], 1.4);

            // Table Header
            $curX = $marginX;
            $headerY = 74.0;
            foreach ($headers as $cIdx => $hTitle) {
                $w = $colWidths[$cIdx] ?? 60.0;
                $this->rect($curX, $headerY, $w, $headerH, [0.725, 0.11, 0.11], [0.6, 0.1, 0.1], 0.45);
                $label = $this->truncateToWidth((string) $hTitle, $w - 6, 7.3, true);
                $this->text($curX + 3, $headerY + 14, $label, 7.3, 'F2', [1, 1, 1]);
                $curX += $w;
            }

            // Table Data Rows
            if (empty($chunk)) {
                $this->text($marginX, $headerY + 42, 'Belum ada data untuk kriteria yang dipilih.', 9, 'F3', [0.45, 0.45, 0.45]);
            } else {
                foreach ($chunk as $rIdx => $row) {
                    $ry = $headerY + $headerH + ($rIdx * $rowH);
                    $bg = $rIdx % 2 === 1 ? [0.975, 0.975, 0.975] : [1, 1, 1];
                    $curX = $marginX;
                    foreach ($colWidths as $cIdx => $w) {
                        $this->rect($curX, $ry, $w, $rowH, $bg, [0.85, 0.85, 0.85], 0.35);
                        $cellVal = (string) ($row[$cIdx] ?? '-');
                        $label = $this->truncateToWidth($cellVal, $w - 6, 7.0);
                        $this->text($curX + 3, $ry + 12.5, $label, 7.0, 'F1', [0.12, 0.12, 0.12]);
                        $curX += $w;
                    }
                }
            }

            if ($footerNote !== '') {
                $this->text($marginX, 567, $footerNote, 7.4, 'F3', [0.45, 0.45, 0.45]);
            }
        }
    }

    private function toWinAnsi(string $text): string
    {
        $converted = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $text);

        return $converted !== false ? $converted : $text;
    }

    private function escapePdfText(string $text): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
    }

    private function estimateWidth(string $text, float $fontSize, bool $bold): float
    {
        $sum = 0.0;
        $len = strlen($text);
        for ($i = 0; $i < $len; $i++) {
            $ch = $text[$i];
            if (str_contains(self::CHAR_WIDTH_NARROW, $ch)) {
                $sum += 0.30;
            } elseif (str_contains(self::CHAR_WIDTH_WIDE, $ch)) {
                $sum += 0.78;
            } elseif (ctype_upper($ch)) {
                $sum += 0.67;
            } else {
                $sum += 0.52;
            }
        }

        return $sum * $fontSize * ($bold ? 1.05 : 1.0);
    }
}
