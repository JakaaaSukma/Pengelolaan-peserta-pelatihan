<x-layouts.app title="Token Pendaftaran Peserta">
    <div class="space-y-8"
         x-data="{
            revealed: false,
            copied: false,
            tokenValue: @js($plainToken ?? ''),
            copyToken() {
                if (!this.tokenValue) return;
                navigator.clipboard.writeText(this.tokenValue).then(() => {
                    this.copied = true;
                    setTimeout(() => { this.copied = false; }, 2200);
                });
            }
         }">

        <!-- Header -->
        <div class="pb-6 border-b border-rule-subtle flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-status-success-subtle text-status-success border border-status-success/25 inline-flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[14px]" aria-hidden="true">enhanced_encryption</span>
                        <span>Terenkripsi AES-256 + HMAC-SHA256</span>
                    </span>
                    <span class="text-xs font-medium text-ink-muted">Kontrol Akses Pendaftaran</span>
                </div>
                <h1 class="font-headline text-2xl sm:text-3xl font-bold tracking-tight text-ink">
                    Token Pendaftaran Peserta
                </h1>
                <p class="text-sm text-ink-secondary mt-1.5 max-w-[68ch]">
                    Calon peserta wajib memverifikasi token ini sebelum membuat akun biasa atau mendaftar via Gmail. Token tersimpan terenkripsi di basis data dan token lama langsung hangus saat Anda menggantinya.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('trainer.dashboard') }}" class="min-h-[44px] px-4 py-2.5 swiss-btn-secondary text-xs font-semibold inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[17px]" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Dashboard</span>
                </a>
                <a href="{{ route('trainer.members.index') }}" class="min-h-[44px] px-4 py-2.5 swiss-btn-secondary text-xs font-semibold inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[17px]" aria-hidden="true">group</span>
                    <span>Daftar Member</span>
                </a>
            </div>
        </div>

        <!-- Active Token Overview -->
        <div class="swiss-panel border-t-2 border-t-accent p-6 md:p-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-rule-subtle">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block mb-1">01 · Token Aktif Saat Ini</span>
                    <h2 class="font-headline text-xl font-bold text-ink">
                        {{ $activeToken->label ?: 'Token Pendaftaran Resmi' }}
                    </h2>
                </div>
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full bg-status-success-subtle text-status-success border border-status-success/25 w-fit">
                    <span class="w-2 h-2 rounded-full bg-status-success" aria-hidden="true"></span>
                    <span>Aktif Digunakan</span>
                </span>
            </div>

            <div class="p-5 sm:p-6 rounded-2xl bg-surface-subtle/70 border border-rule flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="space-y-1.5 min-w-0">
                    <span class="text-xs font-semibold text-ink-muted block">Kode Token Pendaftaran</span>
                    <div class="font-mono text-xl sm:text-2xl font-bold tracking-wider text-ink select-all break-all">
                        <span x-show="revealed" style="display: none;" x-text="tokenValue"></span>
                        <span x-show="!revealed" aria-label="Token disamarkan">{{ str_repeat('•', max(10, strlen($plainToken ?? ''))) }}</span>
                    </div>
                    <p class="text-[11px] text-ink-muted">
                        Token disamarkan secara default untuk mencegah kebocoran lewat layar. Klik Tampilkan atau Salin untuk membagikan ke calon peserta.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    <button type="button"
                            @click="revealed = !revealed"
                            class="min-h-[44px] px-4 py-2.5 swiss-btn-secondary text-xs font-semibold inline-flex items-center gap-2">
                        <span class="material-symbols-outlined text-[17px]" x-text="revealed ? 'visibility_off' : 'visibility'" aria-hidden="true"></span>
                        <span x-text="revealed ? 'Sembunyikan' : 'Tampilkan Token'"></span>
                    </button>

                    <button type="button"
                            @click="copyToken()"
                            class="min-h-[44px] px-5 py-2.5 swiss-btn-primary text-xs font-semibold inline-flex items-center gap-2">
                        <span class="material-symbols-outlined text-[17px]" x-text="copied ? 'check' : 'content_copy'" aria-hidden="true"></span>
                        <span x-text="copied ? 'Token Disalin!' : 'Salin Token'"></span>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-1">
                <div class="p-4 rounded-xl bg-surface-subtle/50 border border-rule-subtle">
                    <span class="text-[11px] font-medium text-ink-muted block">Total Pendaftar Token Ini</span>
                    <span class="font-mono text-lg font-bold tabular-nums text-ink mt-1 block">{{ $activeToken->usage_count }} Peserta</span>
                </div>
                <div class="p-4 rounded-xl bg-surface-subtle/50 border border-rule-subtle">
                    <span class="text-[11px] font-medium text-ink-muted block">Ringkasan Tersembunyi</span>
                    <span class="font-mono text-sm font-semibold text-ink mt-1.5 block">{{ $activeToken->token_hint }}</span>
                </div>
                <div class="p-4 rounded-xl bg-surface-subtle/50 border border-rule-subtle">
                    <span class="text-[11px] font-medium text-ink-muted block">Diterbitkan Oleh</span>
                    <span class="text-xs sm:text-sm font-semibold text-ink mt-1.5 block truncate">{{ $activeToken->creator?->name ?? 'Sistem' }}</span>
                </div>
                <div class="p-4 rounded-xl bg-surface-subtle/50 border border-rule-subtle">
                    <span class="text-[11px] font-medium text-ink-muted block">Diaktifkan Pada</span>
                    <span class="font-mono text-xs font-semibold text-ink mt-1.5 block tabular-nums">{{ $activeToken->created_at?->format('d M Y, H:i') }}</span>
                </div>
            </div>
        </div>

        <!-- Rotate / Replace Token Forms -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Form 1: Generate CSPRNG Token -->
            <div class="swiss-panel p-6 md:p-7 flex flex-col justify-between space-y-5">
                <div class="space-y-2 pb-4 border-b border-rule-subtle">
                    <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block">02 · Rotasi Cepat (CSPRNG)</span>
                    <h2 class="font-headline text-lg font-bold text-ink">Buat Token Acak Aman Baru</h2>
                    <p class="text-xs text-ink-secondary leading-relaxed">
                        Menghasilkan kombinasi 12 karakter acak kriptografis berformat <span class="font-mono">GIK-XXXX-XXXX</span>. Token sebelumnya langsung dinonaktifkan dan diarsipkan.
                    </p>
                </div>

                <form action="{{ route('trainer.registration-token.generate') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="space-y-1.5">
                        <label for="gen_label" class="block text-xs font-semibold text-ink-secondary">
                            Label Gelombang / Catatan <span class="font-normal text-ink-muted">(Opsional)</span>
                        </label>
                        <input type="text"
                               name="label"
                               id="gen_label"
                               maxlength="100"
                               placeholder="Mis: Batch Mei 2026 - Ruang A"
                               class="w-full swiss-input">
                    </div>

                    <button type="submit"
                            class="group w-full min-h-[44px] px-5 py-2.5 swiss-btn-primary text-xs sm:text-sm inline-flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">autorenew</span>
                        <span>Acak &amp; Ganti Token Sekarang</span>
                        <x-animated-icon name="arrow" />
                    </button>
                </form>
            </div>

            <!-- Form 2: Custom Token -->
            <div class="swiss-panel p-6 md:p-7 flex flex-col justify-between space-y-5">
                <div class="space-y-2 pb-4 border-b border-rule-subtle">
                    <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block">03 · Token Kustom Trainer</span>
                    <h2 class="font-headline text-lg font-bold text-ink">Ganti dengan Token Pilihan Sendiri</h2>
                    <p class="text-xs text-ink-secondary leading-relaxed">
                        Tetapkan token khusus minimal 6 karakter (huruf, angka, tanda hubung <span class="font-mono">-</span>, atau <span class="font-mono">_</span>). Otomatis dinormalisasi ke huruf kapital dan dienkripsi AES-256.
                    </p>
                </div>

                <form action="{{ route('trainer.registration-token.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div class="space-y-1.5">
                            <label for="custom_token" class="block text-xs font-semibold text-ink-secondary">
                                Token Baru *
                            </label>
                            <input type="text"
                                   name="custom_token"
                                   id="custom_token"
                                   required
                                   minlength="6"
                                   maxlength="40"
                                   pattern="[A-Za-z0-9\-_]+"
                                   placeholder="Mis: GYOKAI-MEI26"
                                   class="w-full swiss-input uppercase font-mono">
                        </div>
                        <div class="space-y-1.5">
                            <label for="custom_label" class="block text-xs font-semibold text-ink-secondary">
                                Label / Keterangan <span class="font-normal text-ink-muted">(Opsional)</span>
                            </label>
                            <input type="text"
                                   name="label"
                                   id="custom_label"
                                   maxlength="100"
                                   placeholder="Mis: Seleksi Gelombang 2"
                                   class="w-full swiss-input">
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full min-h-[44px] px-5 py-2.5 swiss-btn-secondary border-accent/40 text-accent-text hover:bg-accent-subtle text-xs sm:text-sm font-semibold inline-flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">vpn_key</span>
                        <span>Simpan &amp; Enkripsi Token Kustom</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Audit / Rotation History (No Plaintext Stored/Shown) -->
        <div class="swiss-panel overflow-hidden">
            <div class="p-6 border-b border-rule-subtle flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block mb-1">04 · Riwayat Rotasi</span>
                    <h2 class="font-headline text-lg font-bold text-ink">Log Token Pendaftaran</h2>
                </div>
                <span class="text-xs text-ink-muted">Hanya menyimpan ringkasan tersamar untuk mencegah kebocoran riwayat token</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-rule text-xs font-semibold text-ink-muted bg-surface-subtle/60">
                            <th class="py-3.5 px-6">Token Tersamar</th>
                            <th class="py-3.5 px-4">Label / Gelombang</th>
                            <th class="py-3.5 px-4">Pendaftar</th>
                            <th class="py-3.5 px-4">Dibuat Oleh</th>
                            <th class="py-3.5 px-4">Waktu Dibuat</th>
                            <th class="py-3.5 px-6 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rule-subtle text-xs sm:text-sm">
                        @foreach($history as $item)
                            <tr class="hover:bg-surface-subtle/60 transition-colors">
                                <td class="py-3.5 px-6 font-mono font-semibold text-ink whitespace-nowrap">{{ $item->token_hint }}</td>
                                <td class="py-3.5 px-4 text-ink-secondary">{{ $item->label ?: '-' }}</td>
                                <td class="py-3.5 px-4 font-mono tabular-nums text-ink">{{ $item->usage_count }}</td>
                                <td class="py-3.5 px-4 text-ink-secondary">{{ $item->creator?->name ?? 'Sistem' }}</td>
                                <td class="py-3.5 px-4 font-mono text-xs text-ink-muted whitespace-nowrap">{{ $item->created_at?->format('d M Y, H:i') }}</td>
                                <td class="py-3.5 px-6 text-right whitespace-nowrap">
                                    @if($item->is_active)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-status-success-subtle text-status-success border border-status-success/25">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-surface-subtle text-ink-muted border border-rule">
                                            Dinonaktifkan
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>
