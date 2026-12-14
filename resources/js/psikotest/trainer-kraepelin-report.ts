import { rekap, nilai, type Lajur, type Kode } from '../../../kraepelin-scoring.ts';
import { EDUCATION_NORM_PRESETS, DEFAULT_KODE } from './kraepelin-config.ts';

export function createTrainerKraepelinReport(options: {
    lajur: Lajur[];
    initialKode?: Kode;
    durationMinutes?: number;
}) {
    const lajur = Array.isArray(options.lajur) ? options.lajur : [];
    const durationMinutes = options.durationMinutes && options.durationMinutes > 0
        ? options.durationMinutes
        : 12.5;

    return {
        presets: EDUCATION_NORM_PRESETS,
        kode: { ...(options.initialKode || DEFAULT_KODE) },
        selectedPreset: 'custom',
        hoverIndex: null as number | null,

        recap: { y: [] as number[], benar: 0, salah: 0, terlewat: 0 },
        scoring: null as ReturnType<typeof nilai> | null,

        init() {
            this.syncPresetName();
            this.compute();
        },

        applyPreset(key: string) {
            const found = this.presets.find((p) => p.key === key);
            if (!found) return;
            this.selectedPreset = found.key;
            this.kode = { ...found.kode };
            this.compute();
        },

        syncPresetName() {
            const matched = this.presets.find((p) =>
                p.kode.panker === Number(this.kode.panker)
                && p.kode.janker === Number(this.kode.janker)
                && p.kode.hanker === Number(this.kode.hanker)
                && p.kode.tianker === Number(this.kode.tianker)
            );
            this.selectedPreset = matched ? matched.key : 'custom';
        },

        compute() {
            this.syncPresetName();
            const parsedKode: Kode = {
                panker: Number(this.kode.panker),
                janker: Number(this.kode.janker),
                hanker: Number(this.kode.hanker),
                tianker: Number(this.kode.tianker),
            };
            this.recap = rekap(lajur);
            if (this.recap.y.length >= 2) {
                this.scoring = nilai(this.recap.y, this.recap.salah, this.recap.terlewat, parsedKode);
            }
        },

        get totalDikerjakan(): number {
            return this.recap.benar + this.recap.salah;
        },

        get kecepatanPerMenit(): string {
            return (this.totalDikerjakan / durationMinutes).toFixed(2);
        },

        get ketelitianPersen(): string {
            if (this.totalDikerjakan === 0) return '0.00';
            return ((this.recap.benar / this.totalDikerjakan) * 100).toFixed(2);
        },

        get yZero(): number {
            return this.scoring ? this.scoring.regresi.a : 0;
        },

        get yEnd(): number {
            if (!this.scoring) return 0;
            return this.scoring.regresi.a + this.scoring.regresi.b * this.recap.y.length;
        },

        get trendDirection(): string {
            if (!this.scoring) return 'Stabil';
            if (this.scoring.hanker.nilai > 0.05) return 'Meningkat';
            if (this.scoring.hanker.nilai < -0.05) return 'Menurun';
            return 'Stabil';
        },

        // SVG chart geometry (viewBox 900 x 320)
        get chartMaxY(): number {
            const rawMax = Math.max(12, ...this.recap.y, Math.ceil(this.yZero), Math.ceil(this.yEnd));
            return Math.ceil(rawMax / 2) * 2;
        },

        xCoord(colOneBased: number): number {
            const n = Math.max(2, this.recap.y.length);
            const left = 52;
            const right = 880;
            return left + ((colOneBased - 1) / (n - 1)) * (right - left);
        },

        yCoord(val: number): number {
            const top = 24;
            const bottom = 270;
            const ratio = Math.min(1, Math.max(0, val / this.chartMaxY));
            return bottom - ratio * (bottom - top);
        },

        get polylinePoints(): string {
            return this.recap.y
                .map((val, idx) => `${this.xCoord(idx + 1).toFixed(1)},${this.yCoord(val).toFixed(1)}`)
                .join(' ');
        },

        get regressionLine(): { x1: number; y1: number; x2: number; y2: number } {
            const n = this.recap.y.length;
            if (!this.scoring || n < 2) {
                return { x1: 52, y1: 270, x2: 880, y2: 270 };
            }
            const yStart = this.scoring.regresi.a + this.scoring.regresi.b * 1;
            const yFinish = this.scoring.regresi.a + this.scoring.regresi.b * n;
            return {
                x1: this.xCoord(1),
                y1: this.yCoord(yStart),
                x2: this.xCoord(n),
                y2: this.yCoord(yFinish),
            };
        },

        get yTicks(): number[] {
            const max = this.chartMaxY;
            const step = Math.max(2, Math.ceil(max / 5));
            const ticks: number[] = [];
            for (let v = 0; v <= max; v += step) {
                ticks.push(v);
            }
            if (ticks[ticks.length - 1] !== max) ticks.push(max);
            return ticks;
        },

        get svgChartMarkup(): string {
            const n = this.recap.y.length;
            if (!this.scoring || n < 2) {
                return '';
            }

            const yGrid = this.yTicks
                .map((tick) => {
                    const cy = this.yCoord(tick).toFixed(1);
                    return `<line x1="52" y1="${cy}" x2="880" y2="${cy}" stroke="currentColor" class="text-rule-subtle" stroke-width="1" />`
                        + `<text x="42" y="${(Number(cy) + 4).toFixed(1)}" text-anchor="end" fill="currentColor" class="text-ink-muted font-mono text-[10px]">${tick}</text>`;
                })
                .join('');

            const xGrid = this.recap.y
                .map((_, idx) => {
                    const col = idx + 1;
                    const cx = this.xCoord(col).toFixed(1);
                    const label = (col === 1 || col % 5 === 0)
                        ? `<text x="${cx}" y="290" text-anchor="middle" fill="currentColor" class="text-ink-muted font-mono text-[10px]">${col}</text>`
                        : '';
                    return `<line x1="${cx}" y1="24" x2="${cx}" y2="270" stroke="currentColor" class="text-rule-subtle opacity-60" stroke-width="1" />${label}`;
                })
                .join('');

            const reg = this.regressionLine;
            const regLine = `<line x1="${reg.x1.toFixed(1)}" y1="${reg.y1.toFixed(1)}" x2="${reg.x2.toFixed(1)}" y2="${reg.y2.toFixed(1)}" stroke="#16a34a" stroke-width="2" stroke-dasharray="6 4" />`;
            const poly = `<polyline points="${this.polylinePoints}" fill="none" stroke="currentColor" class="text-accent" stroke-width="2.25" stroke-linejoin="round" />`;

            const dots = this.recap.y
                .map((val, idx) => {
                    const col = idx + 1;
                    const cx = this.xCoord(col).toFixed(1);
                    const cy = this.yCoord(val).toFixed(1);
                    const regVal = (this.scoring!.regresi.a + this.scoring!.regresi.b * col).toFixed(2);
                    return `<circle cx="${cx}" cy="${cy}" r="3.5" fill="currentColor" class="text-accent"><title>Lajur ${col}: y = ${val} | Regresi = ${regVal}</title></circle>`;
                })
                .join('');

            return `<svg viewBox="0 0 900 310" class="w-full min-w-[600px] h-auto select-none" role="img" aria-label="Grafik hasil tes Kraepelin dan garis regresi">${yGrid}${xGrid}${regLine}${poly}${dots}</svg>`;
        },

        categoryBadgeClass(kat: string): string {
            if (kat === 'Baik sekali' || kat === 'Baik') {
                return 'bg-status-success-subtle text-status-success border-status-success/30';
            }
            if (kat === 'Sedang') {
                return 'bg-accent-subtle text-accent-text border-accent/30';
            }
            if (kat === 'Kurang') {
                return 'bg-status-warning-subtle text-status-warning border-status-warning/30';
            }
            return 'bg-status-danger-subtle text-status-danger border-status-danger/30';
        },
    };
}
