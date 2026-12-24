<x-layouts.app title="Tes Kraepelin">
    <div class="max-w-5xl mx-auto space-y-6"
         x-data="createPauliEngine({
            mode: '{{ $mode }}',
            startUrl: '{{ route('member.psikotest.pauli.start', $mode) }}',
            syncUrlTemplate: '{{ route('member.psikotest.pauli.sync', ['attempt' => '__ATTEMPT__']) }}',
            finishUrlTemplate: '{{ route('member.psikotest.pauli.finish.post', ['attempt' => '__ATTEMPT__']) }}',
            csrfToken: '{{ csrf_token() }}',
            defaultKode: @js($defaultKode),
            resumeAttempt: @js($resumeAttempt ?? null)
         })"
         @pagehide.window="destroy()">

        <!-- Error Banner -->
        <div x-show="errorMessage" style="display: none;" role="alert"
             class="p-4 rounded-xl bg-status-danger-subtle border border-status-danger/30 text-status-danger text-xs sm:text-sm flex items-center gap-2.5">
            <span class="material-symbols-outlined text-[18px] shrink-0" aria-hidden="true">error</span>
            <span x-text="errorMessage"></span>
        </div>

        <!-- ========================================================= -->
        <!-- TAHAP 1: HALAMAN INSTRUKSI DENGAN CONTOH VISUAL           -->
        <!-- ========================================================= -->
        <div x-show="stage === 'instructions'" class="space-y-6">
            <div class="pb-5 border-b border-rule-subtle flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <a href="{{ route('member.psikotest.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-accent-text hover:underline mb-2">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Daftar Psikotest</span>
                    </a>
                    <h1 class="font-headline text-2xl sm:text-3xl font-bold tracking-tight text-ink">
                        Instruksi Tes Kraepelin
                    </h1>
                    <p class="text-sm text-ink-secondary mt-1">
                        Pahami contoh visual penjumlahan dari bawah ke atas sebelum masuk ke latihan singkat.
                    </p>
                </div>
                <span class="inline-flex items-center gap-1.5 text-xs font-mono font-semibold px-3 py-1.5 rounded-full bg-surface-subtle border border-rule text-ink shrink-0">
                    <span class="material-symbols-outlined text-[16px] text-accent-text" aria-hidden="true">timer</span>
                    <span x-text="`${config.jumlahLajur} Lajur · ${config.durasiTotalMenit.toString().replace('.', ',')} Menit`">50 Lajur · 12,5 Menit</span>
                </span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <!-- Rules -->
                <div class="lg:col-span-7 swiss-panel border-t-2 border-t-accent p-6 md:p-7 space-y-5">
                    <h2 class="font-headline text-lg font-bold text-ink">Aturan Pengerjaan</h2>
                    <ul class="space-y-3 text-xs sm:text-sm text-ink-secondary">
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-lg bg-accent-subtle text-accent-text font-mono text-xs font-bold flex items-center justify-center shrink-0">1</span>
                            <span>Kerjakan berurutan dari <strong class="text-ink">BAWAH ke ATAS</strong> pada setiap lajur angka acak <span class="font-mono">1-9</span>.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-lg bg-accent-subtle text-accent-text font-mono text-xs font-bold flex items-center justify-center shrink-0">2</span>
                            <span>Jumlahkan dua angka yang berdekatan, lalu ketikkan hanya <strong class="text-ink">DIGIT SATUAN</strong> dari hasilnya (contoh: <span class="font-mono font-bold text-ink">8 + 7 = 15 &rarr; ketik 5</span>, <span class="font-mono font-bold text-ink">3 + 4 = 7 &rarr; ketik 7</span>).</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-lg bg-accent-subtle text-accent-text font-mono text-xs font-bold flex items-center justify-center shrink-0">3</span>
                            <span>Setiap angka tengah dipakai dua kali (dengan angka di bawahnya lalu angka di atasnya). Satu ketukan langsung menyimpan jawaban dan pindah ke pasangan berikutnya.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-lg bg-accent-subtle text-accent-text font-mono text-xs font-bold flex items-center justify-center shrink-0">4</span>
                            <span>Terdapat <strong class="text-ink" x-text="config.jumlahLajur + ' lajur'">50 lajur</strong> dengan waktu <strong class="text-ink" x-text="config.intervalDetik + ' detik'">15 detik</strong> per lajur (total <strong class="text-ink" x-text="config.durasiTotalMenit.toString().replace('.', ',') + ' menit'">12,5 menit</strong> waktu kerja). Setiap perpindahan lajur terdapat <strong class="text-ink" x-text="config.jedaPerpindahanDetik + ' detik jeda'">1 detik jeda</strong> agar tidak salah input.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-lg bg-accent-subtle text-accent-text font-mono text-xs font-bold flex items-center justify-center shrink-0">5</span>
                            <span>Jangan berpindah tab atau menutup browser selama tes berlangsung. Aktivitas perpindahan tab tercatat oleh sistem untuk Instruktur.</span>
                        </li>
                    </ul>
                </div>

                <!-- Visual Column Example (Bottom-to-top) -->
                <div class="lg:col-span-5 swiss-panel p-6 space-y-4">
                    <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block">Contoh Visual (Bawah ke Atas)</span>
                    <div class="p-4 rounded-2xl bg-surface-subtle/80 border border-rule flex items-center justify-around gap-4">
                        <!-- Visual Stack -->
                        <div class="flex flex-col-reverse items-center gap-1 font-mono">
                            <span class="w-9 h-9 rounded-lg bg-surface-elevated border border-rule font-bold text-ink flex items-center justify-center">8</span>
                            <div class="flex items-center gap-2 ml-14">
                                <span class="w-8 h-7 rounded-md bg-accent text-accent-fg text-xs font-bold flex items-center justify-center">5</span>
                                <span class="text-[11px] text-ink-muted whitespace-nowrap">8 + 7 = 15</span>
                            </div>
                            <span class="w-9 h-9 rounded-lg bg-accent-subtle border border-accent/40 font-bold text-accent-text flex items-center justify-center">7</span>
                            <div class="flex items-center gap-2 ml-14">
                                <span class="w-8 h-7 rounded-md bg-surface-elevated border border-accent text-accent-text text-xs font-bold flex items-center justify-center">1</span>
                                <span class="text-[11px] text-ink-muted whitespace-nowrap">7 + 4 = 11</span>
                            </div>
                            <span class="w-9 h-9 rounded-lg bg-surface-elevated border border-rule font-bold text-ink flex items-center justify-center">4</span>
                            <div class="flex items-center gap-2 ml-14">
                                <span class="w-8 h-7 rounded-md bg-surface-elevated border border-rule text-ink text-xs font-bold flex items-center justify-center">7</span>
                                <span class="text-[11px] text-ink-muted whitespace-nowrap">4 + 3 = 7</span>
                            </div>
                            <span class="w-9 h-9 rounded-lg bg-surface-elevated border border-rule font-bold text-ink flex items-center justify-center">3</span>
                        </div>

                        <div class="text-xs text-ink-secondary space-y-2 max-w-[16ch]">
                            <div class="inline-flex items-center gap-1 text-accent-text font-semibold">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_upward</span>
                                <span>Arah Kerja</span>
                            </div>
                            <p class="text-[11px] leading-relaxed">Angka <strong class="text-ink">7</strong> dijumlahkan dengan <strong class="text-ink">8</strong> (=5), lalu dijumlahkan lagi dengan <strong class="text-ink">4</strong> (=1).</p>
                        </div>
                    </div>
                    <p class="text-[11px] text-ink-muted">
                        Pada Desktop cukup tekan tombol angka <span class="font-mono font-semibold text-ink">0-9</span> di keyboard. Pada HP/Mobile tersedia tombol angka di layar.
                    </p>
                </div>
            </div>

            <div class="swiss-panel p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <p class="text-xs sm:text-sm text-ink-secondary">
                    Coba terlebih dahulu melalui latihan singkat dengan umpan balik langsung sebelum tes dimulai.
                </p>
                <button type="button"
                        @click="startPractice()"
                        class="group min-h-[44px] px-6 py-2.5 swiss-btn-primary text-xs sm:text-sm inline-flex items-center justify-center gap-2 shrink-0">
                    <span>Mulai Latihan Singkat</span>
                    <x-animated-icon name="arrow" />
                </button>
            </div>
        </div>

        <!-- ========================================================= -->
        <!-- TAHAP 2: LATIHAN SINGKAT DENGAN UMPAN BALIK BENAR / SALAH -->
        <!-- ========================================================= -->
        <div x-show="stage === 'practice'" style="display: none;" class="space-y-6">
            <div class="swiss-panel p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block">Tahap Latihan</span>
                    <h2 class="font-headline text-xl font-bold text-ink">Latihan Singkat (Dengan Umpan Balik)</h2>
                    <p class="text-xs text-ink-secondary mt-0.5">
                        Jumlahkan dua angka yang disorot dari bawah ke atas, lalu tekan digit satuannya (<span class="font-mono">0-9</span>).
                    </p>
                </div>
                <span class="font-mono text-xs font-semibold px-3 py-1.5 rounded-full bg-surface-subtle border border-rule text-ink tabular-nums shrink-0"
                      x-text="`Progres: ${Math.min(practicePair, practiceAngka.length - 1)}/${practiceAngka.length - 1}`"></span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
                <!-- Practice Column Viewport (Fixed Window - No Scroll, Zero Clipping) -->
                <div class="md:col-span-6 swiss-panel p-6">
                    <div class="min-h-[380px] sm:min-h-[410px] overflow-hidden px-4 py-6 rounded-2xl bg-surface-subtle/60 border border-rule flex items-center justify-center">
                        <div class="inline-flex flex-col-reverse items-center gap-1">
                            <template x-for="idx in visibleIndices(practiceAngka.length, practicePair)" :key="'prac-' + idx">
                                <div class="flex flex-col-reverse items-center gap-1">
                                    <!-- Digit node -->
                                    <div class="w-11 h-11 rounded-xl font-mono text-lg font-bold flex items-center justify-center border"
                                         :class="(idx === practicePair || idx === practicePair + 1) ? 'bg-accent-subtle text-accent-text border-accent ring-2 ring-accent/25 scale-105' : 'bg-surface-elevated text-ink border-rule'">
                                        <span x-text="practiceAngka[idx]"></span>
                                    </div>

                                    <!-- Answer slot BETWEEN idx and idx+1 (positioned visually above idx) -->
                                    <template x-if="idx < practiceAngka.length - 1">
                                        <div class="flex items-center gap-2 ml-16 -my-1"
                                             :data-active-pair="idx === practicePair ? 'true' : 'false'">
                                            <div class="w-10 h-8 rounded-lg font-mono text-sm font-bold flex items-center justify-center border"
                                                 :class="idx === practicePair
                                                    ? 'bg-accent text-accent-fg border-accent shadow-subtle'
                                                    : (practiceJawaban[idx] !== undefined
                                                        ? (practiceJawaban[idx] === ((practiceAngka[idx] + practiceAngka[idx + 1]) % 10)
                                                            ? 'bg-status-success-subtle text-status-success border-status-success/40'
                                                            : 'bg-status-danger-subtle text-status-danger border-status-danger/40')
                                                        : 'bg-surface-subtle text-ink-muted border-rule-subtle')">
                                                <span x-text="practiceJawaban[idx] === null ? '-' : (practiceJawaban[idx] !== undefined ? practiceJawaban[idx] : (idx === practicePair ? '?' : ''))"></span>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Numpad + Proceed -->
                <div class="md:col-span-6 swiss-panel p-6 space-y-5">
                    <div class="flex items-center justify-between pb-3 border-b border-rule-subtle">
                        <span class="font-headline text-sm font-bold text-ink">Numpad Jawaban (0-9)</span>
                        <span class="text-[11px] text-ink-muted">Atau tekan tombol 0-9 di keyboard</span>
                    </div>

                    <div class="grid grid-cols-3 gap-2.5">
                        <template x-for="n in [1,2,3,4,5,6,7,8,9]" :key="'pnum-' + n">
                            <button type="button"
                                    @click="inputDigit(n)"
                                    :disabled="practiceFinished"
                                    class="min-h-[52px] rounded-xl swiss-btn-secondary font-mono text-lg font-bold hover:border-accent hover:text-accent-text disabled:opacity-40"
                                    x-text="n"></button>
                        </template>
                        <button type="button"
                                @click="skipCurrentPair()"
                                :disabled="practiceFinished"
                                class="min-h-[52px] rounded-xl swiss-btn-secondary text-xs font-semibold text-ink-muted disabled:opacity-40">
                            Lewati
                        </button>
                        <button type="button"
                                @click="inputDigit(0)"
                                :disabled="practiceFinished"
                                class="min-h-[52px] rounded-xl swiss-btn-secondary font-mono text-lg font-bold hover:border-accent hover:text-accent-text disabled:opacity-40">
                            0
                        </button>
                        <button type="button"
                                @click="startPractice()"
                                class="min-h-[52px] rounded-xl swiss-btn-secondary text-xs font-semibold text-accent-text">
                            Ulangi
                        </button>
                    </div>

                    <div class="pt-4 border-t border-rule-subtle space-y-3">
                        <p class="text-xs text-ink-secondary" x-show="!practiceFinished">
                            Coba selesaikan minimal beberapa pasangan latihan untuk membiasakan diri sebelum tes sesungguhnya dimulai.
                        </p>
                        <p class="text-xs font-semibold text-status-success" x-show="practiceFinished" style="display: none;">
                            Latihan selesai! Klik tombol di bawah untuk memulai tes sesungguhnya.
                        </p>
                        <button type="button"
                                @click="beginCountdownAndAttempt()"
                                class="group w-full min-h-[46px] px-5 py-3 swiss-btn-primary text-sm flex items-center justify-center gap-2">
                            <span>Mulai Tes Sekarang (Hitung Mundur 3-2-1)</span>
                            <x-animated-icon name="arrow" />
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================================= -->
        <!-- TAHAP 3: HITUNG MUNDUR 3 - 2 - 1                          -->
        <!-- ========================================================= -->
        <div x-show="stage === 'countdown'" style="display: none;" class="swiss-panel p-12 sm:p-20 text-center space-y-4">
            <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block">Bersiap Mengerjakan</span>
            <div class="w-28 h-28 rounded-3xl bg-accent text-accent-fg font-mono text-6xl font-extrabold flex items-center justify-center mx-auto shadow-lift tabular-nums"
                 x-text="countdownNumber">3</div>
            <p class="text-sm text-ink-secondary">
                Siapkan jari Anda di tombol angka <span class="font-mono font-semibold text-ink">0-9</span>. Mulai dari angka paling bawah!
            </p>
        </div>

        <!-- ========================================================= -->
        <!-- TAHAP 4: TES SESUNGGUHNYA (TANPA UMPAN BALIK)             -->
        <!-- ========================================================= -->
        <div x-show="stage === 'test'" style="display: none;" class="space-y-5">
            <!-- Top Timer Bar (timestamp-driven, non-interactive) -->
            <div class="swiss-panel p-4 sm:p-5 flex flex-wrap items-center justify-between gap-3 pointer-events-none select-none">
                <div>
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-accent-text block" x-text="config.title"></span>
                    <h2 class="font-headline text-lg sm:text-xl font-bold text-ink tabular-nums"
                        x-text="`Lajur ${currentCol + 1} dari ${config.jumlahLajur}`"></h2>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <div x-show="isTransitionPause"
                         style="display: none;"
                         class="px-3.5 py-2 rounded-xl bg-status-warning-subtle border border-status-warning/50 text-status-warning text-xs font-bold flex items-center gap-1.5 animate-pulse"
                         data-testid="kraepelin-transition-pause-badge">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">pause_circle</span>
                        <span>Pindah Lajur · Jeda <span x-text="config.jedaPerpindahanDetik">1</span>d</span>
                    </div>

                    <div class="px-3.5 py-2 rounded-xl border text-xs font-mono font-bold tabular-nums flex items-center gap-1.5"
                         :class="colRemainingSec <= 3 ? 'bg-status-danger-subtle border-status-danger/40 text-status-danger' : 'bg-accent-subtle border-accent/30 text-accent-text'">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">hourglass_bottom</span>
                        <span>Lajur: <span x-text="`${colRemainingSec}d`"></span></span>
                    </div>

                    <div class="px-3.5 py-2 rounded-xl bg-surface-subtle border border-rule text-xs font-mono font-bold text-ink tabular-nums flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">timer</span>
                        <span>Total: <span x-text="formatMMSS(totalRemainingSec)"></span></span>
                    </div>

                    <div x-show="tabSwitchCount > 0" style="display: none;"
                         class="px-3 py-2 rounded-xl bg-status-warning-subtle border border-status-warning/30 text-status-warning text-[11px] font-semibold">
                        Perpindahan tab tercatat (<span x-text="tabSwitchCount"></span>x)
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <!-- Active Column Workspace (Bottom-to-top, non-interactive) -->
                <div class="lg:col-span-7 swiss-panel border-t-2 border-t-accent p-5 sm:p-6 space-y-3 pointer-events-none select-none">
                    <div class="flex items-center justify-between text-xs pb-2 border-b border-rule-subtle">
                        <span class="text-ink-muted" x-text="isTransitionPause ? `Pindah ke Lajur ${currentCol + 1} (jeda ${config.jedaPerpindahanDetik} detik)...` : `Kerjakan dari bawah ke atas (jeda ${config.jedaPerpindahanDetik}d tiap pindah lajur)`">Kerjakan dari bawah ke atas</span>
                        <span class="font-mono font-semibold text-ink tabular-nums" x-text="`Terisi: ${totalAnsweredInTest}`"></span>
                    </div>

                    <div class="relative min-h-[380px] sm:min-h-[410px] overflow-hidden px-4 py-6 rounded-2xl bg-surface-subtle/60 border flex items-center justify-center transition-colors"
                         :class="isTransitionPause ? 'border-status-warning/60' : 'border-rule'"
                         data-testid="kraepelin-column-viewport">
                        <div x-show="isTransitionPause"
                             style="display: none;"
                             class="absolute top-3 left-1/2 -translate-x-1/2 z-10 px-3.5 py-1.5 rounded-full bg-surface-elevated border border-status-warning/50 text-status-warning text-[11px] font-bold shadow-subtle whitespace-nowrap">
                            Pindah Lajur! Jeda <span x-text="config.jedaPerpindahanDetik">1</span> detik... siap di angka bawah
                        </div>
                        <template x-if="lajur[currentCol]">
                            <div class="inline-flex flex-col-reverse items-center gap-1">
                                <template x-for="idx in visibleIndices(lajur[currentCol].angka.length, currentPair)" :key="'col-' + currentCol + '-' + idx">
                                    <div class="flex flex-col-reverse items-center gap-1">
                                        <div class="w-11 h-11 rounded-xl font-mono text-lg font-bold flex items-center justify-center border"
                                             :class="(idx === currentPair || idx === currentPair + 1) ? 'bg-accent-subtle text-accent-text border-accent ring-2 ring-accent/25 scale-105' : 'bg-surface-elevated text-ink border-rule'">
                                            <span x-text="lajur[currentCol].angka[idx]"></span>
                                        </div>

                                        <template x-if="idx < lajur[currentCol].angka.length - 1">
                                            <div class="flex items-center gap-2 ml-16 -my-1"
                                                 :data-active-pair="idx === currentPair ? 'true' : 'false'">
                                                <div class="w-10 h-8 rounded-lg font-mono text-sm font-bold flex items-center justify-center border"
                                                     :class="idx === currentPair
                                                        ? 'bg-accent text-accent-fg border-accent shadow-subtle'
                                                        : (lajur[currentCol].jawaban[idx] !== undefined
                                                            ? 'bg-surface-elevated text-ink border-rule-strong'
                                                            : 'bg-surface-subtle text-ink-muted border-rule-subtle')">
                                                    <span x-text="lajur[currentCol].jawaban[idx] === null ? '-' : (lajur[currentCol].jawaban[idx] !== undefined ? lajur[currentCol].jawaban[idx] : (idx === currentPair ? '?' : ''))"></span>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Numpad Controls (Only Interactive Region During Test) -->
                <div class="lg:col-span-5 swiss-panel p-5 sm:p-6 space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-rule-subtle pointer-events-none select-none">
                        <span class="font-headline text-sm font-bold text-ink">Input Cepat (0-9)</span>
                        <span class="text-[11px] text-ink-muted">Keyboard 0-9 / Numpad</span>
                    </div>

                    <div class="grid grid-cols-3 gap-2.5" data-testid="pauli-numpad">
                        <template x-for="n in [1,2,3,4,5,6,7,8,9]" :key="'tnum-' + n">
                            <button type="button"
                                    @click="inputDigit(n)"
                                    :disabled="isTransitionPause"
                                    class="min-h-[56px] rounded-xl swiss-btn-secondary font-mono text-xl font-bold hover:border-accent hover:text-accent-text active:scale-95 disabled:opacity-40 disabled:pointer-events-none"
                                    x-text="n"></button>
                        </template>
                        <button type="button"
                                @click="skipCurrentPair()"
                                :disabled="isTransitionPause"
                                class="min-h-[56px] rounded-xl swiss-btn-secondary text-xs font-semibold text-ink-muted active:scale-95 disabled:opacity-40 disabled:pointer-events-none">
                            Lewati
                        </button>
                        <button type="button"
                                @click="inputDigit(0)"
                                :disabled="isTransitionPause"
                                class="min-h-[56px] rounded-xl swiss-btn-secondary font-mono text-xl font-bold hover:border-accent hover:text-accent-text active:scale-95 disabled:opacity-40 disabled:pointer-events-none">
                            0
                        </button>
                        <div class="min-h-[56px] rounded-xl bg-surface-subtle/60 border border-rule-subtle flex flex-col items-center justify-center text-[10px] font-mono text-ink-muted pointer-events-none select-none">
                            <span>Lajur</span>
                            <span class="font-bold text-ink text-xs" x-text="`${currentCol + 1}/${config.jumlahLajur}`"></span>
                        </div>
                    </div>

                    <div class="p-3.5 rounded-xl bg-surface-subtle/70 border border-rule-subtle text-[11px] text-ink-muted leading-relaxed pointer-events-none select-none">
                        Setiap lajur berjalan <strong class="text-ink" x-text="config.intervalDetik + ' detik'"></strong> dengan jeda <strong class="text-ink" x-text="config.jedaPerpindahanDetik + ' detik'"></strong> saat perpindahan lajur agar input tetap terkendali hingga seluruh <span x-text="config.jumlahLajur"></span> lajur berakhir.
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================================= -->
        <!-- TAHAP 5 (PRE-REDIRECT): MENGIRIM DATA KE SERVER           -->
        <!-- ========================================================= -->
        <div x-show="stage === 'submitting'" style="display: none;" class="swiss-panel p-12 text-center space-y-4">
            <div class="w-14 h-14 rounded-2xl bg-accent-subtle text-accent-text flex items-center justify-center mx-auto animate-pulse">
                <span class="material-symbols-outlined text-[28px]" aria-hidden="true">cloud_upload</span>
            </div>
            <h2 class="font-headline text-xl font-bold text-ink">Menyimpan Lembar Jawaban...</h2>
            <p class="text-xs sm:text-sm text-ink-secondary">Mohon tunggu sebentar, jawaban Anda sedang dikirim ke Instruktur.</p>
        </div>
    </div>
</x-layouts.app>
