<x-layouts.app title="Soal {{ $questionNo }} · Tes Matematika Dasar">
    <div class="max-w-5xl mx-auto space-y-6"
         x-data="{
            remaining: {{ $remainingSeconds }},
            expiresAt: {{ $expiresAtTimestamp }},
            intervalId: null,
            reviewUrl: '{{ route('member.psikotest.review', $attempt->id) }}',
            init() {
                this.$store.examLock?.set(true);
                this.tick();
                this.intervalId = setInterval(() => this.tick(), 1000);
            },
            tick() {
                const nowSec = Math.floor(Date.now() / 1000);
                this.remaining = Math.max(0, this.expiresAt - nowSec);
                if (this.remaining <= 0 && this.intervalId) {
                    clearInterval(this.intervalId);
                    this.intervalId = null;
                    window.location.href = this.reviewUrl;
                }
            },
            formatTime(sec) {
                const m = Math.floor(sec / 60).toString().padStart(2, '0');
                const s = (sec % 60).toString().padStart(2, '0');
                return `${m}:${s}`;
            },
            submitWithAction(action, targetNo = null) {
                this.$refs.actionInput.value = action;
                if (targetNo !== null) {
                    this.$refs.targetNoInput.value = targetNo;
                }
                this.$refs.answerForm.submit();
            }
         }">

        <!-- Sticky Top Status Bar (Timer + Progress) -->
        <div class="swiss-panel p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-[11px] font-semibold uppercase tracking-wider text-accent-text block">Tes Matematika Dasar</span>
                <h1 class="font-headline text-lg sm:text-xl font-bold text-ink">
                    Soal {{ $questionNo }} dari {{ $attempt->total_questions }}
                </h1>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <div class="px-3.5 py-2 rounded-xl border text-xs font-mono font-bold tabular-nums flex items-center gap-2 transition-colors"
                     :class="remaining <= 60 ? 'bg-status-danger-subtle border-status-danger/40 text-status-danger' : 'bg-surface-subtle border-rule text-ink'">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">timer</span>
                    <span>Sisa Waktu: <span x-text="formatTime(remaining)">{{ str_pad(floor($remainingSeconds / 60), 2, '0', STR_PAD_LEFT) }}:{{ str_pad($remainingSeconds % 60, 2, '0', STR_PAD_LEFT) }}</span></span>
                </div>

                <button type="button"
                        @click="submitWithAction('review')"
                        class="min-h-[40px] px-4 py-2 swiss-btn-secondary text-xs font-semibold inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px] text-accent-text" aria-hidden="true">fact_check</span>
                    <span>Pengecekan Jawaban</span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Main Question Card -->
            <div class="lg:col-span-8 swiss-panel border-t-2 border-t-accent p-6 md:p-8 space-y-6">
                <form x-ref="answerForm"
                      action="{{ route('member.psikotest.save-answer', ['attempt' => $attempt->id, 'no' => $questionNo]) }}"
                      method="POST"
                      class="space-y-6">
                    @csrf
                    <input type="hidden" name="action" x-ref="actionInput" value="next">
                    <input type="hidden" name="target_no" x-ref="targetNoInput" value="{{ $questionNo }}">

                    <div class="flex items-center justify-between pb-3 border-b border-rule-subtle text-xs">
                        <span class="font-mono font-semibold text-accent-text">SOAL NOMOR {{ $questionNo }}</span>
                        @if($currentAnswer->member_answer !== null && $currentAnswer->member_answer !== '')
                            <span class="px-2.5 py-0.5 rounded-full bg-status-success-subtle text-status-success font-semibold border border-status-success/25">
                                Sudah Terjawab
                            </span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full bg-surface-subtle text-ink-muted font-medium border border-rule">
                                Belum Terjawab
                            </span>
                        @endif
                    </div>

                    <div class="py-2">
                        <p class="font-headline text-xl sm:text-2xl font-bold text-ink leading-relaxed">
                            {{ $currentAnswer->question_text }}
                        </p>
                    </div>

                    <div class="space-y-2">
                        <label for="member_answer" class="block text-xs font-semibold text-ink-secondary">
                            Jawaban Anda
                        </label>
                        <div class="flex items-center gap-3">
                            <input type="text"
                                   name="member_answer"
                                   id="member_answer"
                                   value="{{ old('member_answer', $currentAnswer->member_answer) }}"
                                   inputmode="text"
                                   autocomplete="off"
                                   autofocus
                                   placeholder="Ketik jawaban angka Anda di sini..."
                                   class="w-full max-w-sm px-4 py-3 swiss-input font-mono text-lg font-semibold">
                            @if($questionUnit)
                                <span class="text-sm font-semibold text-ink-secondary shrink-0">{{ $questionUnit }}</span>
                            @endif
                        </div>
                        <p class="text-[11px] text-ink-muted">
                            Untuk bilangan desimal dapat memakai koma (misal <span class="font-mono">2,02</span>) atau titik (<span class="font-mono">2.02</span>). Kosongkan bila ingin dilewati terlebih dahulu.
                        </p>
                    </div>

                    <!-- Navigation Actions -->
                    <div class="pt-5 border-t border-rule-subtle flex flex-wrap items-center justify-between gap-3">
                        @if($questionNo > 1)
                            <button type="button"
                                    @click="submitWithAction('prev')"
                                    class="min-h-[44px] px-4 py-2.5 swiss-btn-secondary text-xs sm:text-sm inline-flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[17px]" aria-hidden="true">arrow_back</span>
                                <span>Sebelumnya</span>
                            </button>
                        @else
                            <div></div>
                        @endif

                        @if($questionNo < $attempt->total_questions)
                            <button type="submit"
                                    class="group min-h-[44px] px-6 py-2.5 swiss-btn-primary text-xs sm:text-sm inline-flex items-center gap-2 ml-auto">
                                <span>Simpan &amp; Lanjut Soal {{ $questionNo + 1 }}</span>
                                <x-animated-icon name="arrow" />
                            </button>
                        @else
                            <button type="button"
                                    @click="submitWithAction('review')"
                                    class="group min-h-[44px] px-6 py-2.5 swiss-btn-primary text-xs sm:text-sm inline-flex items-center gap-2 ml-auto">
                                <span>Simpan &amp; Cek Semua Jawaban</span>
                                <x-animated-icon name="check" />
                            </button>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Question Number Navigator -->
            <div class="lg:col-span-4 swiss-panel p-5 sm:p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-rule-subtle">
                    <h2 class="font-headline text-sm font-bold text-ink">Navigasi Nomor Soal</h2>
                    <span class="font-mono text-xs text-ink-muted tabular-nums">
                        {{ $answers->whereNotNull('member_answer')->count() }}/{{ $attempt->total_questions }}
                    </span>
                </div>

                <div class="grid grid-cols-5 gap-2">
                    @foreach($answers as $item)
                        @php
                            $isCurrent = $item->question_order === $questionNo;
                            $isAnswered = $item->member_answer !== null && $item->member_answer !== '';
                        @endphp
                        <button type="button"
                                @click="submitWithAction('jump', {{ $item->question_order }})"
                                class="min-h-[40px] rounded-xl font-mono text-xs font-bold tabular-nums border transition-all flex items-center justify-center {{ $isCurrent ? 'bg-accent text-accent-fg border-accent ring-2 ring-accent/30' : ($isAnswered ? 'bg-status-success-subtle text-status-success border-status-success/30 hover:border-status-success' : 'bg-surface-subtle text-ink-secondary border-rule hover:border-rule-strong') }}"
                                aria-label="Buka soal nomor {{ $item->question_order }}">
                            {{ $item->question_order }}
                        </button>
                    @endforeach
                </div>

                <div class="pt-3 border-t border-rule-subtle flex flex-wrap gap-3 text-[11px] text-ink-muted">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded bg-accent" aria-hidden="true"></span> Sedang dibuka
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded bg-status-success-subtle border border-status-success/40" aria-hidden="true"></span> Terjawab
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded bg-surface-subtle border border-rule" aria-hidden="true"></span> Kosong
                    </span>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
