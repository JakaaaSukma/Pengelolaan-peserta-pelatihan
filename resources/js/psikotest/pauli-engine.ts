import { rekap, nilai, type Lajur, type Kode } from '../../../kraepelin-scoring.ts';
import { KRAEPELIN_TEST_CONFIG, DEFAULT_KODE, type KraepelinMode, type KraepelinModeConfig } from './kraepelin-config.ts';

export type PauliStage = 'instructions' | 'practice' | 'countdown' | 'test' | 'submitting';

export interface KraepelinTimelineState {
    finished: boolean;
    col: number;
    isTransitionPause: boolean;
    colRemainingSec: number;
    totalRemainingSec: number;
    pauseRemainingMs: number;
    totalSessionMs: number;
}

/**
 * Compute column index, inter-column 1-second transition pause state, and remaining timers
 * from total elapsed milliseconds since the test started.
 */
export function computeKraepelinTimeline(
    elapsedMs: number,
    cfg: Pick<KraepelinModeConfig, 'jumlahLajur' | 'intervalDetik' | 'jedaPerpindahanDetik'>
): KraepelinTimelineState {
    const colMs = Math.max(1000, cfg.intervalDetik * 1000);
    const pauseMs = Math.max(0, (cfg.jedaPerpindahanDetik ?? 0) * 1000);
    const totalCols = Math.max(1, cfg.jumlahLajur);
    const totalSessionMs = totalCols * colMs + Math.max(0, totalCols - 1) * pauseMs;
    const clampedElapsed = Math.max(0, elapsedMs);

    if (clampedElapsed >= totalSessionMs) {
        return {
            finished: true,
            col: totalCols - 1,
            isTransitionPause: false,
            colRemainingSec: 0,
            totalRemainingSec: 0,
            pauseRemainingMs: 0,
            totalSessionMs,
        };
    }

    const totalRemainingSec = Math.max(0, Math.ceil((totalSessionMs - clampedElapsed) / 1000));

    // Lajur pertama (indeks 0) langsung dimulai tanpa jeda awal
    if (clampedElapsed < colMs || totalCols === 1) {
        return {
            finished: false,
            col: 0,
            isTransitionPause: false,
            colRemainingSec: Math.max(0, Math.ceil((colMs - clampedElapsed) / 1000)),
            totalRemainingSec,
            pauseRemainingMs: 0,
            totalSessionMs,
        };
    }

    const slotMs = pauseMs + colMs;
    const afterFirst = clampedElapsed - colMs;
    const col = Math.min(totalCols - 1, 1 + Math.floor(afterFirst / slotMs));
    const slotElapsed = afterFirst - (col - 1) * slotMs;

    if (pauseMs > 0 && slotElapsed < pauseMs) {
        return {
            finished: false,
            col,
            isTransitionPause: true,
            colRemainingSec: cfg.intervalDetik,
            totalRemainingSec,
            pauseRemainingMs: pauseMs - slotElapsed,
            totalSessionMs,
        };
    }

    const workElapsed = slotElapsed - pauseMs;

    return {
        finished: false,
        col,
        isTransitionPause: false,
        colRemainingSec: Math.max(0, Math.ceil((colMs - workElapsed) / 1000)),
        totalRemainingSec,
        pauseRemainingMs: 0,
        totalSessionMs,
    };
}

export interface TabSwitchEvent {
    at_second: number;
    event: string;
}

export interface ResumeAttemptPayload {
    attempt_id: number;
    lajur: Lajur[];
    remaining_total_ms: number;
    tab_switch_count?: number;
    tab_switches?: TabSwitchEvent[];
    duration_seconds?: number;
}

function randomDigits(count: number): number[] {
    const out: number[] = [];
    for (let i = 0; i < count; i++) {
        out.push(Math.floor(Math.random() * 9) + 1);
    }
    return out;
}

export function createPauliEngine(options: {
    mode?: KraepelinMode;
    startUrl: string;
    syncUrlTemplate?: string;
    finishUrlTemplate: string;
    csrfToken: string;
    defaultKode?: Kode;
    resumeAttempt?: ResumeAttemptPayload | null;
}) {
    const mode: KraepelinMode = 'kraepelin';
    const cfg = KRAEPELIN_TEST_CONFIG[mode];

    return {
        config: cfg,
        stage: 'instructions' as PauliStage,
        attemptId: null as number | null,
        errorMessage: '',

        // Practice state (1 lajur pendek)
        practiceAngka: randomDigits(cfg.latihanAngka),
        practiceJawaban: [] as (number | null)[],
        practicePair: 0,

        // Countdown state (performance.now)
        countdownNumber: cfg.hitungMundurDetik,
        countdownStartPerf: 0,

        // Test state (50 lajur x 15 detik kerja + jeda 1 detik tiap pindah lajur)
        lajur: [] as Lajur[],
        currentCol: 0,
        currentPair: 0,
        isTransitionPause: false,
        colRemainingSec: cfg.intervalDetik,
        totalRemainingSec: cfg.durasiSesiDetik,
        testStartPerf: 0,
        _rafId: null as number | null,
        _syncIntervalId: null as number | null,
        _dirtySync: false,
        _syncInFlight: false,
        isFinishing: false,

        // Tab-switch & lifecycle tracking
        _initialized: false,
        tabSwitchCount: 0,
        tabSwitches: [] as TabSwitchEvent[],
        _boundVisibility: null as (() => void) | null,
        _boundBlur: null as (() => void) | null,
        _boundPageHide: null as (() => void) | null,
        _boundKeydown: null as ((e: KeyboardEvent) => void) | null,

        setExamLock(locked: boolean) {
            const alpine = (window as unknown as {
                Alpine?: { store?: (name: string) => { set?: (val: boolean) => void } };
            }).Alpine;
            alpine?.store?.('examLock')?.set?.(locked);
        },

        draftStorageKey(attemptId: number): string {
            return `pauli_draft_${cfg.mode}_${attemptId}`;
        },

        saveLocalDraft() {
            if (!this.attemptId) return;
            try {
                window.localStorage.setItem(
                    this.draftStorageKey(this.attemptId),
                    JSON.stringify({
                        attemptId: this.attemptId,
                        lajur: this.lajur,
                        tabSwitchCount: this.tabSwitchCount,
                        tabSwitches: this.tabSwitches,
                        updatedAt: Date.now(),
                    })
                );
            } catch {
                // Ignore quota / privacy mode storage errors
            }
        },

        loadLocalDraft(attemptId: number): {
            lajur?: Lajur[];
            tabSwitchCount?: number;
            tabSwitches?: TabSwitchEvent[];
        } | null {
            try {
                const raw = window.localStorage.getItem(this.draftStorageKey(attemptId));
                if (!raw) return null;
                const parsed = JSON.parse(raw);
                if (!parsed || parsed.attemptId !== attemptId || !Array.isArray(parsed.lajur)) {
                    return null;
                }
                return parsed;
            } catch {
                return null;
            }
        },

        clearLocalDraft() {
            if (!this.attemptId) return;
            try {
                window.localStorage.removeItem(this.draftStorageKey(this.attemptId));
            } catch {
                // Ignore storage errors
            }
        },

        mergeLajurAnswers(serverLajur: Lajur[], localLajur?: Lajur[] | null): Lajur[] {
            if (!Array.isArray(localLajur) || localLajur.length !== serverLajur.length) {
                return serverLajur.map((col) => ({
                    angka: Array.isArray(col.angka) ? [...col.angka] : [],
                    jawaban: Array.isArray(col.jawaban) ? [...col.jawaban] : [],
                }));
            }

            return serverLajur.map((col, idx) => {
                const localCol = localLajur[idx];
                const serverAns = Array.isArray(col.jawaban) ? col.jawaban : [];
                const localAns = Array.isArray(localCol?.jawaban) ? localCol.jawaban : [];
                const sameColumn =
                    Array.isArray(localCol?.angka) &&
                    Array.isArray(col.angka) &&
                    localCol.angka.length === col.angka.length;

                const chosenAns = sameColumn && localAns.length > serverAns.length ? localAns : serverAns;
                return {
                    angka: Array.isArray(col.angka) ? [...col.angka] : [],
                    jawaban: [...chosenAns],
                };
            });
        },

        async syncAttempt(useKeepalive = false) {
            if (!this.attemptId || !options.syncUrlTemplate || this.isFinishing || this.stage !== 'test') {
                return;
            }
            if (!useKeepalive && this._syncInFlight) return;

            this.saveLocalDraft();
            const syncUrl = options.syncUrlTemplate.replace('__ATTEMPT__', String(this.attemptId));
            if (!useKeepalive) this._syncInFlight = true;

            try {
                const res = await fetch(syncUrl, {
                    method: 'POST',
                    keepalive: useKeepalive,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': options.csrfToken,
                    },
                    body: JSON.stringify({
                        lajur: this.lajur,
                        tab_switch_count: this.tabSwitchCount,
                        tab_switches: this.tabSwitches,
                    }),
                });
                if (!useKeepalive && res.status === 409) {
                    const data = await res.json().catch(() => null);
                    if (data?.redirect) {
                        this.clearLocalDraft();
                        window.location.href = data.redirect;
                    }
                }
            } catch {
                // Silent network failure; local draft preserves answers until next sync
            } finally {
                if (!useKeepalive) this._syncInFlight = false;
            }
        },

        resumeActiveSession(payload: ResumeAttemptPayload) {
            this.attemptId = payload.attempt_id;
            const localDraft = this.loadLocalDraft(payload.attempt_id);

            const baseLajur =
                Array.isArray(payload.lajur) && payload.lajur.length === cfg.jumlahLajur
                    ? payload.lajur
                    : Array.from({ length: cfg.jumlahLajur }, () => ({
                          angka: randomDigits(cfg.angkaPerLajur),
                          jawaban: [],
                      }));

            this.lajur = this.mergeLajurAnswers(baseLajur, localDraft?.lajur);

            const serverSwitches = Array.isArray(payload.tab_switches) ? payload.tab_switches : [];
            const localSwitches = Array.isArray(localDraft?.tabSwitches) ? localDraft.tabSwitches : [];
            this.tabSwitches = localSwitches.length > serverSwitches.length ? localSwitches : serverSwitches;
            this.tabSwitchCount = Math.max(
                payload.tab_switch_count ?? 0,
                localDraft?.tabSwitchCount ?? 0,
                this.tabSwitches.length
            );

            const totalSessionMs = cfg.durasiSesiDetik * 1000;
            const remainingMs = Math.max(0, Math.min(totalSessionMs, Number(payload.remaining_total_ms ?? totalSessionMs)));
            const elapsedMs = Math.max(0, totalSessionMs - remainingMs);
            const timeline = computeKraepelinTimeline(elapsedMs, cfg);
            const activeCol = this.lajur[timeline.col];

            this.currentCol = timeline.col;
            this.isTransitionPause = timeline.isTransitionPause;
            this.currentPair = activeCol
                ? Math.min(Math.max(0, activeCol.angka.length - 1), activeCol.jawaban.length)
                : 0;
            this.setExamLock(true);

            if (remainingMs <= 0 || timeline.finished) {
                void this.finishTest();
                return;
            }

            this.startActualTest(elapsedMs);
        },

        init() {
            if (this._initialized) return;
            this._initialized = true;
            this._boundKeydown = (e: KeyboardEvent) => this.handleKeydown(e);
            window.addEventListener('keydown', this._boundKeydown);

            this._boundVisibility = () => {
                if (document.hidden && this.stage === 'test') {
                    this.recordTabLeave('visibility_hidden');
                }
            };
            this._boundBlur = () => {
                if (this.stage === 'test') {
                    this.recordTabLeave('window_blur');
                }
            };
            this._boundPageHide = () => {
                if (this.stage === 'test' && this.attemptId && !this.isFinishing) {
                    this.saveLocalDraft();
                    void this.syncAttempt(true);
                }
            };
            document.addEventListener('visibilitychange', this._boundVisibility);
            window.addEventListener('blur', this._boundBlur);
            window.addEventListener('pagehide', this._boundPageHide);

            if (options.resumeAttempt && options.resumeAttempt.attempt_id) {
                this.resumeActiveSession(options.resumeAttempt);
            } else {
                this.setExamLock(false);
            }
        },

        destroy() {
            if (this.stage === 'test' && this.attemptId && !this.isFinishing) {
                this.saveLocalDraft();
                void this.syncAttempt(true);
            }
            if (this._rafId !== null) {
                cancelAnimationFrame(this._rafId);
                this._rafId = null;
            }
            if (this._syncIntervalId !== null) {
                clearInterval(this._syncIntervalId);
                this._syncIntervalId = null;
            }
            if (this._boundKeydown) window.removeEventListener('keydown', this._boundKeydown);
            if (this._boundVisibility) document.removeEventListener('visibilitychange', this._boundVisibility);
            if (this._boundBlur) window.removeEventListener('blur', this._boundBlur);
            if (this._boundPageHide) window.removeEventListener('pagehide', this._boundPageHide);
        },

        recordTabLeave(eventType: string) {
            const elapsedSec = this.testStartPerf > 0
                ? Math.max(0, Math.round((performance.now() - this.testStartPerf) / 1000))
                : 0;
            this.tabSwitchCount += 1;
            this.tabSwitches.push({ at_second: elapsedSec, event: eventType });
            this._dirtySync = true;
            this.saveLocalDraft();
        },

        startPractice() {
            this.practiceAngka = randomDigits(cfg.latihanAngka);
            this.practiceJawaban = [];
            this.practicePair = 0;
            this.stage = 'practice';
        },

        async beginCountdownAndAttempt() {
            this.errorMessage = '';
            // Prepare all 50 randomized columns bottom-to-top and persist upfront
            const initialLajur: Lajur[] = Array.from({ length: cfg.jumlahLajur }, () => ({
                angka: randomDigits(cfg.angkaPerLajur),
                jawaban: [],
            }));
            const kode = options.defaultKode || DEFAULT_KODE;

            try {
                const res = await fetch(options.startUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': options.csrfToken,
                    },
                    body: JSON.stringify({
                        mode: cfg.mode,
                        total_lajur: cfg.jumlahLajur,
                        interval_detik: cfg.intervalDetik,
                        durasi_total_detik: cfg.durasiTotalDetik,
                        lajur: initialLajur,
                        kode,
                    }),
                });
                const data = await res.json();
                if (!res.ok) {
                    if (data?.redirect) {
                        window.location.href = data.redirect;
                        return;
                    }
                    this.errorMessage = data?.message || 'Gagal memulai sesi tes. Silakan muat ulang halaman.';
                    return;
                }

                if (data?.resumed && data?.attempt_id) {
                    this.resumeActiveSession(data as ResumeAttemptPayload);
                    return;
                }

                this.attemptId = data.attempt_id;
                this.lajur =
                    Array.isArray(data?.lajur) && data.lajur.length === cfg.jumlahLajur
                        ? data.lajur
                        : initialLajur;
            } catch {
                this.errorMessage = 'Koneksi terputus saat memulai tes. Periksa jaringan Anda.';
                return;
            }

            this.currentCol = 0;
            this.currentPair = 0;
            this.isTransitionPause = false;
            this.tabSwitchCount = 0;
            this.tabSwitches = [];
            this.saveLocalDraft();
            this.setExamLock(true);

            this.countdownNumber = cfg.hitungMundurDetik;
            this.countdownStartPerf = performance.now();
            this.stage = 'countdown';

            const runCountdown = () => {
                const elapsedSec = (performance.now() - this.countdownStartPerf) / 1000;
                const rem = Math.ceil(cfg.hitungMundurDetik - elapsedSec);
                if (rem <= 0) {
                    this.startActualTest(0);
                    return;
                }
                this.countdownNumber = rem;
                this._rafId = requestAnimationFrame(runCountdown);
            };
            this._rafId = requestAnimationFrame(runCountdown);
        },

        startActualTest(initialElapsedMs = 0) {
            this.stage = 'test';
            this.setExamLock(true);
            this.testStartPerf = performance.now() - Math.max(0, initialElapsedMs);

            const initialTimeline = computeKraepelinTimeline(initialElapsedMs, cfg);
            this.currentCol = initialTimeline.col;
            this.isTransitionPause = initialTimeline.isTransitionPause;
            this.colRemainingSec = initialTimeline.colRemainingSec;
            this.totalRemainingSec = initialTimeline.totalRemainingSec;

            if (this._syncIntervalId !== null) {
                clearInterval(this._syncIntervalId);
            }
            this._syncIntervalId = window.setInterval(() => {
                if (this.stage === 'test' && this._dirtySync && !this.isFinishing) {
                    this._dirtySync = false;
                    void this.syncAttempt(false);
                }
            }, 3000);

            const loop = () => {
                if (this.stage !== 'test' || this.isFinishing) return;

                const elapsed = performance.now() - this.testStartPerf;
                const timeline = computeKraepelinTimeline(elapsed, cfg);

                if (timeline.finished) {
                    this.isTransitionPause = false;
                    this.colRemainingSec = 0;
                    this.totalRemainingSec = 0;
                    void this.finishTest();
                    return;
                }

                if (timeline.col !== this.currentCol) {
                    this.currentCol = timeline.col;
                    const activeCol = this.lajur[timeline.col];
                    this.currentPair = activeCol
                        ? Math.min(Math.max(0, activeCol.angka.length - 1), activeCol.jawaban.length)
                        : 0;
                    this._dirtySync = false;
                    void this.syncAttempt(false);
                }

                this.isTransitionPause = timeline.isTransitionPause;
                this.colRemainingSec = timeline.colRemainingSec;
                this.totalRemainingSec = timeline.totalRemainingSec;

                this._rafId = requestAnimationFrame(loop);
            };

            this._rafId = requestAnimationFrame(loop);
        },

        handleKeydown(e: KeyboardEvent) {
            if (this.stage !== 'practice' && this.stage !== 'test') return;
            if (e.ctrlKey || e.metaKey || e.altKey) return;

            if (e.key >= '0' && e.key <= '9') {
                e.preventDefault();
                if (this.stage === 'test' && this.isTransitionPause) return;
                this.inputDigit(Number(e.key));
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (this.stage === 'test' && this.isTransitionPause) return;
                this.skipCurrentPair();
            }
        },

        inputDigit(digit: number) {
            if (this.stage === 'practice') {
                const maxPairs = this.practiceAngka.length - 1;
                if (this.practicePair >= maxPairs) return;

                this.practiceJawaban[this.practicePair] = digit;
                this.practicePair += 1;
                return;
            }

            if (this.stage === 'test') {
                if (this.isTransitionPause) return;
                const col = this.lajur[this.currentCol];
                if (!col) return;
                const maxPairs = col.angka.length - 1;
                if (this.currentPair >= maxPairs) return;

                col.jawaban[this.currentPair] = digit;
                this.currentPair += 1;
                this._dirtySync = true;
                this.saveLocalDraft();
            }
        },

        skipCurrentPair() {
            if (this.stage === 'practice') {
                const maxPairs = this.practiceAngka.length - 1;
                if (this.practicePair >= maxPairs) return;
                this.practiceJawaban[this.practicePair] = null;
                this.practicePair += 1;
                return;
            }

            if (this.stage === 'test') {
                if (this.isTransitionPause) return;
                const col = this.lajur[this.currentCol];
                if (!col) return;
                const maxPairs = col.angka.length - 1;
                if (this.currentPair >= maxPairs) return;

                col.jawaban[this.currentPair] = null;
                this.currentPair += 1;
                this._dirtySync = true;
                this.saveLocalDraft();
            }
        },

        visibleIndices(totalDigits: number, activePair: number): number[] {
            if (totalDigits <= 0) return [];
            const windowSize = Math.min(totalDigits, 4);
            let start = Math.max(0, activePair - 1);
            if (start + windowSize > totalDigits) {
                start = Math.max(0, totalDigits - windowSize);
            }
            const indices: number[] = [];
            for (let i = start; i < start + windowSize; i++) {
                indices.push(i);
            }
            return indices;
        },

        async finishTest() {
            if (this.isFinishing || !this.attemptId) return;
            this.isFinishing = true;
            this.stage = 'submitting';
            if (this._rafId !== null) {
                cancelAnimationFrame(this._rafId);
                this._rafId = null;
            }
            if (this._syncIntervalId !== null) {
                clearInterval(this._syncIntervalId);
                this._syncIntervalId = null;
            }

            // Use official scoring module untouched
            const recap = rekap(this.lajur);
            const kode = options.defaultKode || DEFAULT_KODE;
            const scoring = nilai(recap.y, recap.salah, recap.terlewat, kode);

            const finishUrl = options.finishUrlTemplate.replace('__ATTEMPT__', String(this.attemptId));

            try {
                const res = await fetch(finishUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': options.csrfToken,
                    },
                    body: JSON.stringify({
                        mode: cfg.mode,
                        lajur: this.lajur,
                        recap,
                        scoring,
                        kode,
                        tab_switch_count: this.tabSwitchCount,
                        tab_switches: this.tabSwitches,
                        duration_seconds: cfg.durasiTotalDetik,
                    }),
                });
                const data = await res.json();
                this.clearLocalDraft();
                window.location.href = data?.redirect || finishUrl;
            } catch {
                this.errorMessage = 'Gagal mengirim hasil tes ke server. Mencoba ulang...';
                this.isFinishing = false;
            }
        },

        formatMMSS(totalSec: number): string {
            const m = Math.floor(totalSec / 60).toString().padStart(2, '0');
            const s = Math.max(0, totalSec % 60).toString().padStart(2, '0');
            return `${m}:${s}`;
        },

        get practiceFinished(): boolean {
            return this.practicePair >= this.practiceAngka.length - 1;
        },

        get totalAnsweredInTest(): number {
            return this.lajur.reduce((sum, col) => {
                return sum + col.jawaban.filter((j) => j !== null && j !== undefined).length;
            }, 0);
        },
    };
}
