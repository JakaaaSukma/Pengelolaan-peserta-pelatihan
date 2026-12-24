<x-layouts.app title="Pengecekan Tes Buta Warna">
    <div class="max-w-4xl mx-auto space-y-6"
         x-data="{
            remaining: {{ $remainingSeconds }},
            expiresAtMs: {{ $expiresAtTimestamp * 1000 }},
            isLocked: {{ $isLocked ? 'true' : 'false' }},
            init() {
                this.$store.examLock.set(!this.isLocked);
                if (this.isLocked) return;
                const tick = () => {
                    const left = Math.max(0, Math.floor((this.expiresAtMs - Date.now()) / 1000));
                    this.remaining = left;
                    if (left <= 0) {
                        this.isLocked = true;
                        this.$store.examLock.set(false);
                        window.location.reload();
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

        <div class="swiss-panel border-t-2 border-t-accent p-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block">Pengecekan Akhir</span>
                <h1 class="font-headline text-2xl font-bold text-ink">Ringkasan Jawaban Tes Buta Warna</h1>
                <p class="text-xs sm:text-sm text-ink-secondary mt-1">
                    {{ $isLocked ? 'Waktu pengerjaan telah berakhir. Klik tombol Selesai untuk melihat hasil.' : 'Periksa kembali semua plat sebelum mengirim jawaban akhir.' }}
                </p>
            </div>

            <div class="px-4 py-2 rounded-xl border text-xs font-mono font-bold tabular-nums flex items-center gap-1.5"
                 :class="isLocked || remaining <= 60 ? 'bg-status-danger-subtle border-status-danger/40 text-status-danger' : 'bg-accent-subtle border-accent/30 text-accent-text'">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">timer</span>
                <span x-text="isLocked ? '00:00 (Terkunci)' : formatTime(remaining)"></span>
            </div>
        </div>

        <div class="swiss-panel p-6 space-y-5">
            <div class="grid grid-cols-2 gap-4 text-xs">
                <div class="p-4 rounded-xl bg-status-success-subtle/40 border border-status-success/30">
                    <span class="text-ink-muted block">Sudah Dijawab</span>
                    <span class="font-mono text-2xl font-bold text-status-success tabular-nums">{{ $answeredCount }}</span>
                </div>
                <div class="p-4 rounded-xl bg-surface-subtle border border-rule">
                    <span class="text-ink-muted block">Belum Dijawab</span>
                    <span class="font-mono text-2xl font-bold text-ink tabular-nums">{{ $unansweredCount }}</span>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                @foreach($answers as $item)
                    <div class="p-3.5 rounded-xl border text-xs flex items-center justify-between gap-2
                                {{ $item->member_answer !== null ? 'bg-surface-elevated border-status-success/30' : 'bg-surface-subtle border-status-warning/40' }}">
                        <div>
                            <span class="font-mono font-bold text-ink block">Plat #{{ $item->question_order }}</span>
                            <span class="font-mono text-[11px] {{ $item->member_answer !== null ? 'text-status-success font-semibold' : 'text-ink-muted italic' }}">
                                {{ $item->member_answer ?? 'Belum dijawab' }}
                            </span>
                        </div>
                        @if(! $isLocked)
                            <a href="{{ route('member.psikotest.buta-warna.question', ['attempt' => $attempt->id, 'no' => $item->question_order]) }}"
                               class="px-2.5 py-1 rounded-lg bg-surface-subtle border border-rule text-[11px] font-semibold text-ink hover:border-accent">
                                Ubah
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="pt-4 border-t border-rule-subtle flex flex-wrap items-center justify-between gap-3">
                @if(! $isLocked)
                    <a href="{{ route('member.psikotest.buta-warna.question', ['attempt' => $attempt->id, 'no' => 1]) }}"
                       class="min-h-[44px] px-4 py-2 swiss-btn-secondary text-xs inline-flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                        <span>Kembali ke Plat</span>
                    </a>
                @else
                    <div></div>
                @endif

                <form action="{{ route('member.psikotest.buta-warna.finish.post', $attempt->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="min-h-[44px] px-6 py-2.5 swiss-btn-primary text-xs sm:text-sm font-semibold inline-flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">fact_check</span>
                        <span>Selesai &amp; Lihat Hasil Tes Buta Warna</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
