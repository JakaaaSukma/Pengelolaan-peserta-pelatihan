<x-layouts.app title="Contoh Tes Buta Warna">
    <div class="max-w-3xl mx-auto space-y-8">
        <div class="pb-6 border-b border-rule-subtle flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <a href="{{ route('member.psikotest.index') }}" class="text-xs font-medium text-ink-muted hover:text-ink inline-flex items-center gap-1.5 mb-2">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Daftar Psikotest</span>
                </a>
                <h1 class="font-headline text-2xl sm:text-3xl font-bold tracking-tight text-ink">
                    Instruksi &amp; Contoh Plat Tes Buta Warna
                </h1>
                <p class="text-sm text-ink-secondary mt-1.5">
                    Pelajari contoh soal Ishihara berikut sebelum memulai. Hasil tes dapat dilihat oleh Anda dan Trainer.
                </p>
            </div>
        </div>

        <div class="swiss-panel border-t-2 border-t-accent p-6 sm:p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                <div class="md:col-span-5 flex flex-col items-center justify-center p-4 rounded-2xl bg-surface-subtle border border-rule">
                    <img src="{{ asset($samplePlate['image']) }}"
                         alt="Contoh Plat Kontrol Tes Buta Warna"
                         width="240"
                         height="240"
                         class="w-[230px] h-[230px] rounded-full object-contain bg-white shadow-subtle">
                    <span class="text-[11px] font-mono text-ink-muted mt-3">Contoh Plat Kontrol · Jawaban: 12</span>
                </div>

                <div class="md:col-span-7 space-y-4">
                    <h2 class="font-headline text-lg font-bold text-ink">Cara Mengerjakan Tes</h2>
                    <ul class="space-y-3 text-xs sm:text-sm text-ink-secondary">
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-lg bg-accent-subtle text-accent-text font-mono text-xs font-bold flex items-center justify-center shrink-0">1</span>
                            <span>Amati plat gambar berwarna dan pilih <strong class="text-ink">angka</strong> yang terlihat di dalam lingkaran.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-lg bg-accent-subtle text-accent-text font-mono text-xs font-bold flex items-center justify-center shrink-0">2</span>
                            <span>Pilih <strong class="text-ink">Tidak ada angka</strong> jika Anda tidak melihat angka pada gambar.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-lg bg-accent-subtle text-accent-text font-mono text-xs font-bold flex items-center justify-center shrink-0">3</span>
                            <span>Gunakan kecerahan layar normal agar kontras warna tetap jelas terbaca.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-lg bg-accent-subtle text-accent-text font-mono text-xs font-bold flex items-center justify-center shrink-0">4</span>
                            <span>Terdapat <strong class="text-ink">{{ $totalPlates }} plat angka</strong> dengan batas waktu <strong class="text-ink">{{ $durationMinutes }} menit</strong>.</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-5 border-t border-rule-subtle flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <p class="text-xs text-ink-muted">
                    Timer {{ $durationMinutes }} menit berjalan otomatis setelah Anda menekan tombol di samping.
                </p>
                <form action="{{ route('member.psikotest.buta-warna.start') }}" method="POST">
                    @csrf
                    <button type="submit" class="group w-full sm:w-auto min-h-[46px] px-6 py-2.5 swiss-btn-primary text-xs sm:text-sm inline-flex items-center justify-center gap-2">
                        <span>Lanjut ke Plat Pertama</span>
                        <x-animated-icon name="arrow" />
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
