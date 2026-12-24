<x-layouts.app title="Tes Buta Warna - Plat {{ $questionNo }}">
    <div class="max-w-5xl mx-auto space-y-6"
         x-data="{
            remaining: {{ $remainingSeconds }},
            expiresAtMs: {{ $expiresAtTimestamp * 1000 }},
            selectedChoice: @js(old('member_answer', $currentAnswer->member_answer)),
            init() {
                this.$store.examLock.set(true);
                const tick = () => {
                    const left = Math.max(0, Math.floor((this.expiresAtMs - Date.now()) / 1000));
                    this.remaining = left;
                    if (left <= 0) {
                        window.location.href = '{{ route('member.psikotest.buta-warna.review', $attempt->id) }}';
                    }
                };
                tick();
                this._timer = setInterval(tick, 1000);
            },
            destroy() {
                this.$store.examLock.set(false);
                if (this._timer) clearInterval(this._timer);
            },
            formatTime(sec) {
                const m = String(Math.floor(sec / 60)).padStart(2, '0');
                const s = String(sec % 60).padStart(2, '0');
                return `${m}:${s}`;
            }
         }">

        <!-- Top Progress & Timer Bar -->
        <div class="swiss-panel p-4 sm:p-5 flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-wider text-accent-text block">Tes Buta Warna (Ishihara)</span>
                <h1 class="font-headline text-lg sm:text-xl font-bold text-ink tabular-nums">
                    Plat {{ $questionNo }} dari {{ $attempt->total_questions }}
                </h1>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <div class="px-3.5 py-2 rounded-xl bg-surface-subtle border border-rule text-xs font-mono font-semibold text-ink">
                    Terjawab: {{ $attempt->answered_count }}/{{ $attempt->total_questions }}
                </div>
                <div class="px-3.5 py-2 rounded-xl border text-xs font-mono font-bold tabular-nums flex items-center gap-1.5"
                     :class="remaining <= 60 ? 'bg-status-danger-subtle border-status-danger/40 text-status-danger' : 'bg-accent-subtle border-accent/30 text-accent-text'">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">timer</span>
                    <span x-text="formatTime(remaining)"></span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Plat Ishihara & Pilihan Jawaban -->
            <div class="lg:col-span-8 swiss-panel border-t-2 border-t-accent p-6 sm:p-8 space-y-6">
                <div class="flex flex-col items-center justify-center p-5 rounded-2xl bg-surface-subtle/70 border border-rule">
                    <img src="{{ $plateImageUrl }}"
                         alt="Plat Ishihara nomor {{ $questionNo }}"
                         width="290"
                         height="290"
                         class="w-[250px] h-[250px] sm:w-[290px] sm:h-[290px] rounded-full object-contain bg-white shadow-lift select-none">
                </div>

                <form action="{{ route('member.psikotest.buta-warna.save-answer', ['attempt' => $attempt->id, 'no' => $questionNo]) }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <span class="block text-xs sm:text-sm font-semibold text-ink mb-3">
                            Angka yang berada di dalam gambar di atas adalah ...
                        </span>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($plateOptions as $optIdx => $optLabel)
                                @php
                                    $letter = ['A', 'B', 'C', 'D'][$optIdx] ?? (string) ($optIdx + 1);
                                    $normalizedOpt = mb_strtoupper(trim($optLabel));
                                    $isSelected = mb_strtoupper(trim((string) old('member_answer', $currentAnswer->member_answer))) === $normalizedOpt;
                                @endphp
                                <label class="p-3.5 rounded-xl border cursor-pointer transition-colors flex items-center gap-3 text-sm font-semibold"
                                       :class="selectedChoice && selectedChoice.toUpperCase() === @js($normalizedOpt)
                                           ? 'border-accent bg-accent-subtle/60 text-ink ring-2 ring-accent/25'
                                           : 'border-rule bg-surface-elevated text-ink-secondary hover:border-rule-strong hover:text-ink'">
                                    <input type="radio"
                                           name="member_answer"
                                           value="{{ $optLabel }}"
                                           x-model="selectedChoice"
                                           {{ $isSelected ? 'checked' : '' }}
                                           class="sr-only">
                                    <span class="w-7 h-7 rounded-lg font-mono text-xs font-bold flex items-center justify-center shrink-0"
                                          :class="selectedChoice && selectedChoice.toUpperCase() === @js($normalizedOpt)
                                              ? 'bg-accent text-accent-fg'
                                              : 'bg-surface-subtle text-ink-muted border border-rule'">
                                        {{ $letter }}
                                    </span>
                                    <span class="font-mono">{{ $optLabel }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-4 border-t border-rule-subtle flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            @if($questionNo > 1)
                                <button type="submit" name="action" value="prev" class="min-h-[42px] px-4 py-2 swiss-btn-secondary text-xs inline-flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                                    <span>Sebelumnya</span>
                                </button>
                            @endif
                            <button type="submit" name="action" value="review" class="min-h-[42px] px-4 py-2 swiss-btn-secondary text-xs">
                                Halaman Pengecekan
                            </button>
                        </div>

                        <button type="submit" name="action" value="next" class="min-h-[42px] px-5 py-2 swiss-btn-primary text-xs font-semibold inline-flex items-center gap-1.5">
                            <span>{{ $questionNo >= $attempt->total_questions ? 'Simpan & Tinjau Jawaban' : 'Simpan & Lanjut' }}</span>
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Number Navigator -->
            <div class="lg:col-span-4 swiss-panel p-5 space-y-4">
                <span class="text-xs font-bold text-ink block">Navigasi Plat (1–{{ $attempt->total_questions }})</span>
                <div class="grid grid-cols-4 gap-2">
                    @foreach($answers as $navItem)
                        <a href="{{ route('member.psikotest.buta-warna.question', ['attempt' => $attempt->id, 'no' => $navItem->question_order]) }}"
                           class="h-10 rounded-xl font-mono text-xs font-bold flex items-center justify-center border transition-colors
                                  {{ $navItem->question_order === $questionNo
                                      ? 'bg-accent text-accent-fg border-accent'
                                      : ($navItem->member_answer !== null
                                          ? 'bg-status-success-subtle text-status-success border-status-success/30'
                                          : 'bg-surface-subtle text-ink-muted border-rule hover:border-rule-strong') }}">
                            {{ $navItem->question_order }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
