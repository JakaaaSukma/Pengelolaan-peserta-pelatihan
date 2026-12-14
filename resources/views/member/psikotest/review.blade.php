<x-layouts.app title="Pengecekan Jawaban · Tes Matematika Dasar">
    <div class="max-w-5xl mx-auto space-y-6"
         x-data="{
            remaining: {{ $remainingSeconds }},
            expiresAt: {{ $expiresAtTimestamp }},
            isLocked: {{ $isLocked ? 'true' : 'false' }},
            intervalId: null,
            init() {
                this.$store.examLock?.set(true);
                if (!this.isLocked) {
                    this.tick();
                    this.intervalId = setInterval(() => this.tick(), 1000);
                }
            },
            tick() {
                const nowSec = Math.floor(Date.now() / 1000);
                this.remaining = Math.max(0, this.expiresAt - nowSec);
                if (this.remaining <= 0) {
                    this.isLocked = true;
                    if (this.intervalId) {
                        clearInterval(this.intervalId);
                        this.intervalId = null;
                    }
                }
            },
            formatTime(sec) {
                const m = Math.floor(sec / 60).toString().padStart(2, '0');
                const s = (sec % 60).toString().padStart(2, '0');
                return `${m}:${s}`;
            }
         }">

        <!-- Header & Timer -->
        <div class="swiss-panel border-t-2 border-t-accent p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block mb-1">Pengecekan Akhir</span>
                <h1 class="font-headline text-2xl font-bold text-ink">
                    Ringkasan Jawaban Tes Matematika Dasar
                </h1>
                <p class="text-xs sm:text-sm text-ink-secondary mt-1">
                    Periksa kembali soal yang sudah terjawab maupun belum terjawab sebelum menekan tombol <strong class="text-ink">Selesai &amp; Kirim Jawaban</strong>.
                </p>
            </div>

            <div class="px-4 py-2.5 rounded-xl border text-xs font-mono font-bold tabular-nums shrink-0 flex items-center gap-2"
                 :class="isLocked ? 'bg-status-danger-subtle border-status-danger/40 text-status-danger' : (remaining <= 60 ? 'bg-status-warning-subtle border-status-warning/40 text-status-warning' : 'bg-surface-subtle border-rule text-ink')">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">timer</span>
                <span x-show="!isLocked">Sisa Waktu: <span x-text="formatTime(remaining)"></span></span>
                <span x-show="isLocked" style="display: none;">Waktu Habis · Terkunci</span>
            </div>
        </div>

        @if($isLocked)
            <div class="p-4 rounded-xl bg-status-danger-subtle border border-status-danger/30 text-status-danger text-xs sm:text-sm flex items-start gap-3" role="alert">
                <span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5" aria-hidden="true">lock</span>
                <div>
                    <p class="font-bold">Waktu Pengerjaan Telah Berakhir</p>
                    <p class="mt-0.5">Batas waktu 10 menit sudah habis. Anda tidak dapat mengubah atau menambah jawaban lagi. Silakan klik tombol Selesai &amp; Kirim di bawah.</p>
                </div>
            </div>
        @endif

        <!-- Summary Strip -->
        <div class="grid grid-cols-3 gap-4">
            <div class="swiss-panel p-4">
                <span class="text-xs text-ink-muted block">Total Soal</span>
                <span class="font-mono text-2xl font-bold text-ink tabular-nums mt-1 block">{{ $attempt->total_questions }}</span>
            </div>
            <div class="swiss-panel p-4">
                <span class="text-xs text-ink-muted block">Sudah Terjawab</span>
                <span class="font-mono text-2xl font-bold text-status-success tabular-nums mt-1 block">{{ $answeredCount }}</span>
            </div>
            <div class="swiss-panel p-4">
                <span class="text-xs text-ink-muted block">Belum Terjawab</span>
                <span class="font-mono text-2xl font-bold {{ $unansweredCount > 0 ? 'text-status-warning' : 'text-ink-muted' }} tabular-nums mt-1 block">{{ $unansweredCount }}</span>
            </div>
        </div>

        <!-- 20-Item Review List -->
        <div class="swiss-panel overflow-hidden">
            <div class="p-5 border-b border-rule-subtle flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <h2 class="font-headline text-base font-bold text-ink">Daftar Pengecekan 20 Soal</h2>
                <span class="text-xs text-ink-muted">
                    {{ $isLocked ? 'Terkunci karena waktu telah berakhir' : 'Klik Ubah / Kerjakan untuk kembali ke soal selama waktu masih tersedia' }}
                </span>
            </div>

            <div class="divide-y divide-rule-subtle">
                @foreach($answers as $item)
                    @php
                        $isAnswered = $item->member_answer !== null && $item->member_answer !== '';
                    @endphp
                    <div class="p-4 sm:px-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-surface-subtle/50 transition-colors">
                        <div class="flex items-start gap-3 min-w-0">
                            <span class="w-8 h-8 rounded-lg font-mono text-xs font-bold flex items-center justify-center shrink-0 {{ $isAnswered ? 'bg-status-success-subtle text-status-success border border-status-success/30' : 'bg-status-warning-subtle text-status-warning border border-status-warning/30' }}">
                                {{ $item->question_order }}
                            </span>
                            <div class="min-w-0 space-y-1">
                                <p class="text-xs sm:text-sm font-medium text-ink">{{ $item->question_text }}</p>
                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    @if($isAnswered)
                                        <span class="text-status-success font-semibold">Sudah Terjawab:</span>
                                        <span class="font-mono font-bold text-ink px-2 py-0.5 rounded bg-surface-subtle border border-rule">{{ $item->member_answer }}</span>
                                    @else
                                        <span class="text-status-warning font-semibold">Belum Terjawab</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="shrink-0">
                            <template x-if="!isLocked">
                                <a href="{{ route('member.psikotest.question', ['attempt' => $attempt->id, 'no' => $item->question_order]) }}"
                                   class="min-h-[38px] px-3.5 py-2 swiss-btn-secondary text-xs font-semibold inline-flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[15px] text-accent-text" aria-hidden="true">edit</span>
                                    <span>{{ $isAnswered ? 'Ubah Jawaban' : 'Kerjakan Soal' }}</span>
                                </a>
                            </template>
                            <template x-if="isLocked">
                                <span class="inline-flex items-center gap-1 text-[11px] font-medium text-ink-muted px-3 py-1.5 rounded-lg bg-surface-subtle border border-rule">
                                    <span class="material-symbols-outlined text-[14px]" aria-hidden="true">lock</span>
                                    <span>Terkunci</span>
                                </span>
                            </template>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Final Submit Action -->
        <div class="swiss-panel p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <p class="text-xs sm:text-sm text-ink-secondary">
                @if($unansweredCount > 0 && ! $isLocked)
                    Masih terdapat <strong class="text-status-warning">{{ $unansweredCount }} soal belum terjawab</strong>. Jika sudah yakin, klik tombol Selesai di samping.
                @else
                    Seluruh jawaban siap dikirim dan akan langsung tercatat untuk dinilai oleh Instruktur.
                @endif
            </p>

            <form action="{{ route('member.psikotest.finish.post', $attempt->id) }}" method="POST" class="shrink-0">
                @csrf
                <button type="submit"
                        class="group w-full sm:w-auto min-h-[46px] px-6 py-3 swiss-btn-primary text-sm inline-flex items-center justify-center gap-2">
                    <x-animated-icon name="check" />
                    <span>Selesai &amp; Kirim Jawaban</span>
                </button>
            </form>
        </div>
    </div>
</x-layouts.app>
