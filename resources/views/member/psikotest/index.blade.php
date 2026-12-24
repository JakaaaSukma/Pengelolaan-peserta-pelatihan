<x-layouts.app title="Psikotest Peserta">
    <div class="space-y-8">
        <!-- Header -->
        <div class="pb-6 border-b border-rule-subtle flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block mb-1.5">
                    Asesmen &amp; Evaluasi Kompetensi
                </span>
                <h1 class="font-headline text-2xl sm:text-3xl font-bold tracking-tight text-ink">
                    Pusat Psikotest Peserta
                </h1>
                <p class="text-sm text-ink-secondary mt-1.5 max-w-[65ch]">
                    Pilih modul psikotest yang tersedia di bawah ini. Pelajari contoh soal terlebih dahulu sebelum waktu pengerjaan dimulai.
                </p>
            </div>
            <x-svg-follow-scroll variant="tracker" label="Psikotest" />
        </div>

        <!-- Available Tests Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- 1. Tes Matematika Dasar (Active) -->
            <div class="swiss-panel border-t-2 border-t-accent p-6 flex flex-col justify-between space-y-6">
                <div class="space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <span class="w-11 h-11 rounded-xl bg-accent-subtle text-accent-text flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">calculate</span>
                        </span>
                        @if(! $matematikaAttempt)
                            <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-status-success-subtle text-status-success border border-status-success/25">
                                Siap Dikerjakan
                            </span>
                        @elseif($matematikaAttempt->status === 'in_progress')
                            <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-status-warning-subtle text-status-warning border border-status-warning/25">
                                Sedang Berlangsung
                            </span>
                        @else
                            <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-surface-subtle text-ink-secondary border border-rule">
                                Sudah Dikirim
                            </span>
                        @endif
                    </div>

                    <div>
                        <h2 class="font-headline text-xl font-bold text-ink">
                            Tes Matematika Dasar
                        </h2>
                        <p class="text-xs sm:text-sm text-ink-secondary mt-1.5 leading-relaxed">
                            Menguji ketelitian berhitung dasar, pecahan desimal, bilangan negatif, konversi satuan waktu, dan soal cerita hitungan kerja.
                        </p>
                    </div>

                    <dl class="grid grid-cols-2 gap-3 pt-2 border-t border-rule-subtle text-xs">
                        <div class="p-3 rounded-xl bg-surface-subtle/70 border border-rule-subtle">
                            <dt class="text-ink-muted">Jumlah Soal</dt>
                            <dd class="font-mono font-bold text-ink mt-0.5">{{ $totalQuestions }} Soal Acak</dd>
                        </div>
                        <div class="p-3 rounded-xl bg-surface-subtle/70 border border-rule-subtle">
                            <dt class="text-ink-muted">Durasi Waktu</dt>
                            <dd class="font-mono font-bold text-ink mt-0.5">{{ $durationMinutes }} Menit</dd>
                        </div>
                    </dl>
                </div>

                <div class="pt-2">
                    @if(! $matematikaAttempt)
                        <a href="{{ route('member.psikotest.example') }}"
                           class="group w-full min-h-[44px] px-5 py-2.5 swiss-btn-primary text-xs sm:text-sm flex items-center justify-center gap-2">
                            <span>Pilih Tes &amp; Lihat Contoh</span>
                            <x-animated-icon name="arrow" />
                        </a>
                    @elseif($matematikaAttempt->status === 'in_progress')
                        @php
                            $resumeMatematikaNo = max(1, min($matematikaAttempt->total_questions, (int) ($matematikaAttempt->meta_json['current_question'] ?? 1)));
                        @endphp
                        <a href="{{ route('member.psikotest.question', ['attempt' => $matematikaAttempt->id, 'no' => $resumeMatematikaNo]) }}"
                           class="group w-full min-h-[44px] px-5 py-2.5 swiss-btn-primary text-xs sm:text-sm flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">timer</span>
                            <span>Lanjutkan Pengerjaan (Soal {{ $resumeMatematikaNo }})</span>
                        </a>
                    @elseif($matematikaAttempt->status === 'expired')
                        <a href="{{ route('member.psikotest.review', $matematikaAttempt->id) }}"
                           class="w-full min-h-[44px] px-5 py-2.5 swiss-btn-secondary text-xs sm:text-sm flex items-center justify-center gap-2">
                            <span>Lihat Ringkasan Terkirim</span>
                        </a>
                    @else
                        <a href="{{ route('member.psikotest.finish', $matematikaAttempt->id) }}"
                           class="w-full min-h-[44px] px-5 py-2.5 swiss-btn-secondary text-xs sm:text-sm flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-status-success" aria-hidden="true">check_circle</span>
                            <span>Selesai · Menunggu Nilai Instruktur</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- 2. Tes Kraepelin (Aktif) -->
            <div class="swiss-panel border-t-2 border-t-accent p-6 flex flex-col justify-between space-y-6">
                <div class="space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <span class="w-11 h-11 rounded-xl bg-accent-subtle text-accent-text flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">show_chart</span>
                        </span>
                        @if($kraepelinAttempt && $kraepelinAttempt->status === 'submitted')
                            <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-surface-subtle text-ink-secondary border border-rule">
                                Sudah Dikirim
                            </span>
                        @elseif($kraepelinAttempt && $kraepelinAttempt->status === 'in_progress')
                            <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-accent-subtle text-accent-text border border-accent/25">
                                Sedang Berlangsung
                            </span>
                        @else
                            <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-status-success-subtle text-status-success border border-status-success/25">
                                Siap Dikerjakan
                            </span>
                        @endif
                    </div>

                    <div>
                        <h2 class="font-headline text-xl font-bold text-ink">
                            Tes Kraepelin
                        </h2>
                        <p class="text-xs sm:text-sm text-ink-secondary mt-1.5 leading-relaxed">
                            Asesmen kecepatan kerja (Panker), ketelitian (Tianker), ritme (Janker), dan daya tahan (Hanker) dengan grafik &amp; regresi linier.
                        </p>
                    </div>

                    <dl class="grid grid-cols-2 gap-3 pt-2 border-t border-rule-subtle text-xs">
                        <div class="p-3 rounded-xl bg-surface-subtle/70 border border-rule-subtle">
                            <dt class="text-ink-muted">Struktur</dt>
                            <dd class="font-mono font-bold text-ink mt-0.5">50 Lajur · 15d/Lajur</dd>
                        </div>
                        <div class="p-3 rounded-xl bg-surface-subtle/70 border border-rule-subtle">
                            <dt class="text-ink-muted">Durasi Total</dt>
                            <dd class="font-mono font-bold text-ink mt-0.5">12,5 Menit</dd>
                        </div>
                    </dl>
                </div>

                <div class="pt-2">
                    @if($kraepelinAttempt && $kraepelinAttempt->status === 'submitted')
                        <a href="{{ route('member.psikotest.pauli.finish', $kraepelinAttempt->id) }}"
                           class="w-full min-h-[44px] px-5 py-2.5 swiss-btn-secondary text-xs sm:text-sm flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-status-success" aria-hidden="true">check_circle</span>
                            <span>Selesai · Menunggu Nilai Instruktur</span>
                        </a>
                    @elseif($kraepelinAttempt && $kraepelinAttempt->status === 'in_progress')
                        <a href="{{ route('member.psikotest.pauli.show', 'kraepelin') }}"
                           class="group w-full min-h-[44px] px-5 py-2.5 swiss-btn-primary text-xs sm:text-sm flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">timer</span>
                            <span>Lanjutkan Tes Kraepelin</span>
                        </a>
                    @else
                        <a href="{{ route('member.psikotest.pauli.show', 'kraepelin') }}"
                           class="group w-full min-h-[44px] px-5 py-2.5 swiss-btn-primary text-xs sm:text-sm flex items-center justify-center gap-2">
                            <span>Mulai Simulasi Tes Kraepelin</span>
                            <x-animated-icon name="arrow" />
                        </a>
                    @endif
                </div>
            </div>

            <!-- 3. Tes Buta Warna (Ishihara) -->
            <div class="swiss-panel border-t-2 border-t-accent p-6 flex flex-col justify-between space-y-6">
                <div class="space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <span class="w-11 h-11 rounded-xl bg-accent-subtle text-accent-text flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">palette</span>
                        </span>
                        @if(! $butaWarnaAttempt)
                            <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-status-success-subtle text-status-success border border-status-success/25">
                                Siap Dikerjakan
                            </span>
                        @elseif($butaWarnaAttempt->status === 'in_progress')
                            <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-status-warning-subtle text-status-warning border border-status-warning/25">
                                Sedang Berlangsung
                            </span>
                        @else
                            @php
                                $bwBadge = match ($butaWarnaClassification['badge'] ?? 'warning') {
                                    'success' => 'bg-status-success-subtle text-status-success border-status-success/25',
                                    'warning' => 'bg-status-warning-subtle text-status-warning border-status-warning/25',
                                    default => 'bg-status-danger-subtle text-status-danger border-status-danger/25',
                                };
                            @endphp
                            <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full border {{ $bwBadge }}">
                                {{ $butaWarnaClassification['label'] ?? 'Selesai' }}
                            </span>
                        @endif
                    </div>

                    <div>
                        <h2 class="font-headline text-xl font-bold text-ink">
                            Tes Buta Warna (Ishihara)
                        </h2>
                        <p class="text-xs sm:text-sm text-ink-secondary mt-1.5 leading-relaxed">
                            Skrining penglihatan warna menggunakan plat Ishihara digital. Hasil klasifikasi dapat dilihat langsung oleh peserta dan Trainer.
                        </p>
                    </div>

                    <dl class="grid grid-cols-2 gap-3 pt-2 border-t border-rule-subtle text-xs">
                        <div class="p-3 rounded-xl bg-surface-subtle/70 border border-rule-subtle">
                            <dt class="text-ink-muted">Jumlah Plat</dt>
                            <dd class="font-mono font-bold text-ink mt-0.5">{{ $butaWarnaTotalPlates ?? 12 }} Plat Acak</dd>
                        </div>
                        <div class="p-3 rounded-xl bg-surface-subtle/70 border border-rule-subtle">
                            <dt class="text-ink-muted">Durasi Waktu</dt>
                            <dd class="font-mono font-bold text-ink mt-0.5">{{ $butaWarnaDurationMinutes ?? 5 }} Menit</dd>
                        </div>
                    </dl>
                </div>

                <div class="pt-2">
                    @if(! $butaWarnaAttempt)
                        <a href="{{ route('member.psikotest.buta-warna.example') }}"
                           class="group w-full min-h-[44px] px-5 py-2.5 swiss-btn-primary text-xs sm:text-sm flex items-center justify-center gap-2">
                            <span>Pilih Tes &amp; Lihat Contoh</span>
                            <x-animated-icon name="arrow" />
                        </a>
                    @elseif($butaWarnaAttempt->status === 'in_progress')
                        @php
                            $resumeButaWarnaNo = max(1, min($butaWarnaAttempt->total_questions, (int) ($butaWarnaAttempt->meta_json['current_question'] ?? 1)));
                        @endphp
                        <a href="{{ route('member.psikotest.buta-warna.question', ['attempt' => $butaWarnaAttempt->id, 'no' => $resumeButaWarnaNo]) }}"
                           class="group w-full min-h-[44px] px-5 py-2.5 swiss-btn-primary text-xs sm:text-sm flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">timer</span>
                            <span>Lanjutkan Pengerjaan (Plat {{ $resumeButaWarnaNo }})</span>
                        </a>
                    @elseif($butaWarnaAttempt->status === 'expired')
                        <a href="{{ route('member.psikotest.buta-warna.review', $butaWarnaAttempt->id) }}"
                           class="w-full min-h-[44px] px-5 py-2.5 swiss-btn-secondary text-xs sm:text-sm flex items-center justify-center gap-2">
                            <span>Tinjau &amp; Lihat Hasil</span>
                        </a>
                    @else
                        <a href="{{ route('member.psikotest.buta-warna.finish', $butaWarnaAttempt->id) }}"
                           class="w-full min-h-[44px] px-5 py-2.5 swiss-btn-primary text-xs sm:text-sm flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
                            <span>Lihat Hasil Tes ({{ round((float) $butaWarnaAttempt->score_percentage) }}%)</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
