<x-layouts.app title="Hasil Tes Buta Warna">
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="pb-5 border-b border-rule-subtle flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <a href="{{ route('member.psikotest.index') }}" class="text-xs font-medium text-ink-muted hover:text-ink inline-flex items-center gap-1.5 mb-2">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Pusat Psikotest</span>
                </a>
                <h1 class="font-headline text-2xl sm:text-3xl font-bold text-ink">
                    Hasil Tes Buta Warna (Ishihara)
                </h1>
                <p class="font-mono text-xs text-ink-muted mt-1">
                    Mulai: {{ $attempt->started_at?->format('d M Y H:i') }}
                    @if($attempt->submitted_at)
                        · Selesai: {{ $attempt->submitted_at->format('d M Y H:i') }}
                    @endif
                </p>
            </div>

            <a href="{{ route('member.dashboard') }}" class="min-h-[42px] px-4 py-2 swiss-btn-secondary text-xs inline-flex items-center gap-1.5 shrink-0">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">dashboard</span>
                <span>Ke Dashboard Member</span>
            </a>
        </div>

        <div class="swiss-panel border-t-2 border-t-accent p-6">
            <x-psikotest.buta-warna-report :attempt="$attempt" :classification="$classification" />
        </div>
    </div>
</x-layouts.app>
