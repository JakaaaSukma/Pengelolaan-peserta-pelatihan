<x-layouts.app title="Psikotest Selesai">
    <div class="max-w-2xl mx-auto">
        <div class="swiss-panel border-t-2 border-t-accent p-6 sm:p-10 text-center space-y-6">
            <div class="w-16 h-16 rounded-2xl bg-status-success-subtle text-status-success border border-status-success/25 flex items-center justify-center mx-auto">
                <span class="material-symbols-outlined text-[32px]" aria-hidden="true">task_alt</span>
            </div>

            <div class="space-y-2">
                <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block">Tes Matematika Dasar</span>
                <h1 class="font-headline text-2xl sm:text-3xl font-bold text-ink">
                    Jawaban Anda Telah Diterima
                </h1>
                <p class="text-sm text-ink-secondary max-w-[48ch] mx-auto leading-relaxed">
                    Seluruh jawaban psikotest Anda sudah tercatat di sistem dan dikirimkan kepada Instruktur untuk proses evaluasi dan penilaian akhir.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-left pt-2">
                <div class="p-4 rounded-xl bg-surface-subtle/70 border border-rule-subtle">
                    <span class="text-[11px] text-ink-muted block">Soal Terjawab</span>
                    <span class="font-mono text-base font-bold text-ink mt-1 block">{{ $attempt->answered_count }} / {{ $attempt->total_questions }}</span>
                </div>
                <div class="p-4 rounded-xl bg-surface-subtle/70 border border-rule-subtle">
                    <span class="text-[11px] text-ink-muted block">Waktu Mulai</span>
                    <span class="font-mono text-xs font-semibold text-ink mt-1.5 block">{{ $attempt->started_at?->format('d M Y, H:i') }}</span>
                </div>
                <div class="p-4 rounded-xl bg-surface-subtle/70 border border-rule-subtle">
                    <span class="text-[11px] text-ink-muted block">Waktu Selesai</span>
                    <span class="font-mono text-xs font-semibold text-ink mt-1.5 block">{{ $attempt->submitted_at?->format('d M Y, H:i') }}</span>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-surface-subtle/60 border border-rule-subtle text-xs text-ink-muted">
                Sesuai kebijakan seleksi, skor dan rincian hasil penilaian hanya dapat dilihat oleh Instruktur pembimbing.
            </div>

            <div class="pt-2 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('member.psikotest.index') }}" class="min-h-[44px] px-5 py-2.5 swiss-btn-secondary text-xs sm:text-sm inline-flex items-center">
                    Kembali ke Daftar Psikotest
                </a>
                <a href="{{ route('member.dashboard') }}" class="min-h-[44px] px-5 py-2.5 swiss-btn-primary text-xs sm:text-sm inline-flex items-center">
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</x-layouts.app>
