<x-layouts.app title="Contoh Soal · Tes Matematika Dasar">
    <div class="max-w-4xl mx-auto space-y-8">
        <!-- Breadcrumb & Header -->
        <div class="pb-6 border-b border-rule-subtle flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <a href="{{ route('member.psikotest.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-accent-text hover:underline mb-2">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Daftar Psikotest</span>
                </a>
                <h1 class="font-headline text-2xl sm:text-3xl font-bold tracking-tight text-ink">
                    Contoh &amp; Petunjuk: Tes Matematika Dasar
                </h1>
                <p class="text-sm text-ink-secondary mt-1.5">
                    Pahami contoh soal dan aturan waktu di bawah ini. Timer belum berjalan sebelum Anda menekan tombol <strong class="text-ink">Lanjut ke Soal</strong>.
                </p>
            </div>
            <span class="inline-flex items-center gap-1.5 text-xs font-mono font-semibold px-3 py-1.5 rounded-full bg-surface-subtle border border-rule text-ink shrink-0">
                <span class="material-symbols-outlined text-[16px] text-accent-text" aria-hidden="true">timer</span>
                <span>{{ $durationMinutes }} Menit · {{ $totalQuestions }} Soal</span>
            </span>
        </div>

        <!-- Rules Card -->
        <div class="swiss-panel border-t-2 border-t-accent p-6 md:p-8 space-y-5">
            <h2 class="font-headline text-lg font-bold text-ink">Aturan Pengerjaan</h2>
            <ul class="space-y-3 text-xs sm:text-sm text-ink-secondary">
                <li class="flex items-start gap-3">
                    <span class="w-6 h-6 rounded-lg bg-accent-subtle text-accent-text font-mono text-xs font-bold flex items-center justify-center shrink-0">1</span>
                    <span>Anda akan mengerjakan <strong class="text-ink">{{ $totalQuestions }} soal acak</strong> (kombinasi soal berhitung dasar, pecahan desimal, konversi waktu, dan soal cerita). Setiap peserta mendapat susunan soal yang berbeda.</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="w-6 h-6 rounded-lg bg-accent-subtle text-accent-text font-mono text-xs font-bold flex items-center justify-center shrink-0">2</span>
                    <span>Waktu pengerjaan adalah <strong class="text-ink">{{ $durationMinutes }} menit</strong> terhitung tepat sejak Anda menekan tombol <strong class="text-ink">Lanjut ke Soal</strong> dan masuk ke halaman soal pertama.</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="w-6 h-6 rounded-lg bg-accent-subtle text-accent-text font-mono text-xs font-bold flex items-center justify-center shrink-0">3</span>
                    <span>Di akhir sesi tersedia halaman pengecekan status <strong class="text-ink">Sudah Terjawab</strong> dan <strong class="text-ink">Belum Terjawab</strong>. Anda bisa kembali mengubah jawaban selama waktu masih tersedia.</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="w-6 h-6 rounded-lg bg-accent-subtle text-accent-text font-mono text-xs font-bold flex items-center justify-center shrink-0">4</span>
                    <span>Bila waktu habis, jawaban otomatis terkunci dan tidak dapat diubah lagi. Hasil penilaian akan direkap dan hanya dapat dilihat oleh Instruktur.</span>
                </li>
            </ul>
        </div>

        <!-- Example Questions -->
        <div class="swiss-panel p-6 md:p-8 space-y-5">
            <div class="pb-4 border-b border-rule-subtle">
                <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block mb-1">Panduan Jawaban</span>
                <h2 class="font-headline text-lg font-bold text-ink">Contoh Soal &amp; Cara Pengisian</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 rounded-xl bg-surface-subtle/70 border border-rule space-y-2">
                    <span class="text-[11px] font-semibold text-ink-muted uppercase tracking-wider">Contoh 1 · Perkalian / Pembagian</span>
                    <p class="font-mono text-base font-bold text-ink">15 x 4 = ?</p>
                    <p class="text-xs text-ink-secondary">
                        Cara isi: cukup ketik angka <span class="font-mono font-bold px-1.5 py-0.5 rounded bg-surface-elevated border border-rule text-ink">60</span>
                    </p>
                </div>

                <div class="p-4 rounded-xl bg-surface-subtle/70 border border-rule space-y-2">
                    <span class="text-[11px] font-semibold text-ink-muted uppercase tracking-wider">Contoh 2 · Desimal &amp; Negatif</span>
                    <p class="font-mono text-base font-bold text-ink">2,50 + 1,25 = ? &nbsp;|&nbsp; 10 - 25 = ?</p>
                    <p class="text-xs text-ink-secondary">
                        Cara isi: gunakan koma atau titik (<span class="font-mono font-bold text-ink">3,75</span> atau <span class="font-mono font-bold text-ink">3.75</span>) dan tanda minus (<span class="font-mono font-bold text-ink">-15</span>).
                    </p>
                </div>

                <div class="p-4 rounded-xl bg-surface-subtle/70 border border-rule space-y-2">
                    <span class="text-[11px] font-semibold text-ink-muted uppercase tracking-wider">Contoh 3 · Konversi Waktu</span>
                    <p class="font-mono text-base font-bold text-ink">2 Menit = ... detik</p>
                    <p class="text-xs text-ink-secondary">
                        Cara isi: ketik <span class="font-mono font-bold px-1.5 py-0.5 rounded bg-surface-elevated border border-rule text-ink">120</span> (satuan detik sudah tertera di samping kotak jawaban).
                    </p>
                </div>

                <div class="p-4 rounded-xl bg-surface-subtle/70 border border-rule space-y-2">
                    <span class="text-[11px] font-semibold text-ink-muted uppercase tracking-wider">Contoh 4 · Soal Hitungan Produksi</span>
                    <p class="text-xs sm:text-sm font-medium text-ink">Setiap menit menghasilkan 4 pcs produk. Berapa hasil dalam 1 jam?</p>
                    <p class="text-xs text-ink-secondary">
                        Hitung: 60 menit x 4 = <span class="font-mono font-bold px-1.5 py-0.5 rounded bg-surface-elevated border border-rule text-ink">240</span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Start Trigger -->
        <div class="swiss-panel p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <p class="text-xs sm:text-sm text-ink-secondary">
                Sudah memahami seluruh contoh soal dan siap mengerjakan?
            </p>
            <form action="{{ route('member.psikotest.start') }}" method="POST" class="shrink-0">
                @csrf
                <button type="submit"
                        class="group w-full sm:w-auto min-h-[46px] px-6 py-3 swiss-btn-primary text-sm flex items-center justify-center gap-2">
                    <span>Lanjut ke Soal</span>
                    <x-animated-icon name="arrow" />
                </button>
            </form>
        </div>
    </div>
</x-layouts.app>
