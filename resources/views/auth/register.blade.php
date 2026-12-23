<x-layouts.auth title="Daftar Akun Peserta">
    <div class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center"
         x-data="{
            showPassword: false,
            showConfirm: false,
            name: '{{ old('name') }}',
            email: '{{ old('email') }}',
            codeReff: '{{ old('code_reff') }}',
            clickedTeguh: false,
            clickedGyokai: false,
            checkedTeguh: false,
            checkedGyokai: false,
            get igGateReady() {
                return this.clickedTeguh && this.clickedGyokai && this.checkedTeguh && this.checkedGyokai;
            }
         }">

        <!-- Left Editorial Stage -->
        <div class="hidden lg:flex lg:col-span-6 flex-col justify-between space-y-8 pr-4">
            <div class="space-y-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-accent-text">
                    Pendaftaran Peserta Baru
                </p>
                <h1 class="font-headline text-4xl font-extrabold tracking-tight text-ink leading-[1.12]">
                    Verifikasi token Trainer, lalu lengkapi formulir Calon Peserta Magang.
                </h1>
                <p class="text-sm text-ink-secondary leading-relaxed max-w-[46ch]">
                    Untuk menjaga keamanan sistem, pendaftaran peserta baru menggunakan akun biasa maupun Gmail hanya dapat dilakukan dengan token resmi yang diberikan oleh Trainer.
                </p>
            </div>

            <div class="swiss-panel p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-rule-subtle">
                    <span class="font-headline text-sm font-bold text-ink">Alur Pendaftaran Terproteksi</span>
                    <span class="font-mono text-xs font-medium text-ink-muted">4 Langkah</span>
                </div>
                <ol class="space-y-3 text-xs">
                    <li class="flex items-start gap-3 p-3 rounded-xl {{ ! $tokenVerified ? 'bg-accent-subtle/60 border border-accent/25' : 'bg-status-success-subtle/60 border border-status-success/25' }}">
                        <span class="w-6 h-6 rounded-lg {{ ! $tokenVerified ? 'bg-accent text-accent-fg' : 'bg-status-success text-white' }} font-mono text-[11px] font-bold flex items-center justify-center shrink-0">01</span>
                        <div>
                            <span class="font-semibold text-ink block">Masukkan Token dari Trainer</span>
                            <span class="text-ink-secondary">Verifikasi token pendaftaran terenkripsi yang dibagikan Trainer Anda.</span>
                        </div>
                    </li>
                    <li class="flex items-start gap-3 p-3 rounded-xl {{ $tokenVerified ? 'bg-accent-subtle/60 border border-accent/25' : 'bg-surface-subtle/70 border border-rule-subtle' }}">
                        <span class="w-6 h-6 rounded-lg {{ $tokenVerified ? 'bg-accent text-accent-fg' : 'bg-surface-elevated border border-rule text-accent-text' }} font-mono text-[11px] font-semibold flex items-center justify-center shrink-0">02</span>
                        <div>
                            <span class="font-semibold text-ink block">Buat Akun (Biasa atau Gmail)</span>
                            <span class="text-ink-secondary">Daftarkan nama lengkap dan alamat email aktif Anda.</span>
                        </div>
                    </li>
                    <li class="flex items-start gap-3 p-3 rounded-xl bg-surface-subtle/70 border border-rule-subtle">
                        <span class="w-6 h-6 rounded-lg bg-surface-elevated border border-rule font-mono text-[11px] font-semibold text-accent-text flex items-center justify-center shrink-0">03</span>
                        <div>
                            <span class="font-semibold text-ink block">Isi Data Calon Peserta Magang</span>
                            <span class="text-ink-secondary">Lengkapi biodata KTP, keluarga, pendidikan, NPWP, dan vaksin (Bagian 1-3).</span>
                        </div>
                    </li>
                    <li class="flex items-start gap-3 p-3 rounded-xl bg-surface-subtle/70 border border-rule-subtle">
                        <span class="w-6 h-6 rounded-lg bg-surface-elevated border border-rule font-mono text-[11px] font-semibold text-accent-text flex items-center justify-center shrink-0">04</span>
                        <div>
                            <span class="font-semibold text-ink block">Masuk Ruang Kerja Pelatihan</span>
                            <span class="text-ink-secondary">Akses katalog modul, jadwal workshop, buku saku, dan jadwal interview.</span>
                        </div>
                    </li>
                </ol>
            </div>
        </div>

        <!-- Right Token Gate & Sign-Up Card -->
        <div class="lg:col-span-6 w-full max-w-md mx-auto">
            <div class="swiss-panel border-t-2 border-t-accent p-6 sm:p-8 shadow-lift">
                <div class="mb-6 pb-5 border-b border-rule-subtle">
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-accent-text">
                            {{ $tokenVerified ? 'Tahap 2 dari 2 · Buat Akun' : 'Tahap 1 dari 2 · Verifikasi Token' }}
                        </p>
                        <span class="text-[11px] font-mono font-medium px-2 py-0.5 rounded-full bg-surface-subtle border border-rule text-ink-muted">
                            Terenkripsi
                        </span>
                    </div>
                    <h2 class="font-headline text-2xl font-bold tracking-tight text-ink">
                        {{ $tokenVerified ? 'Daftar Akun Peserta' : 'Masukkan Token Pendaftaran' }}
                    </h2>
                    <p class="text-xs sm:text-sm text-ink-secondary mt-1">
                        {{ $tokenVerified
                            ? 'Token terverifikasi. Daftar dengan akun Gmail atau formulir akun standar untuk melanjutkan ke pengisian data.'
                            : 'Sebelum mendaftarkan akun, masukkan token akses resmi yang diberikan oleh Trainer Anda.' }}
                    </p>
                </div>

                @if (session('success'))
                    <div class="mb-5 p-3.5 rounded-xl bg-status-success-subtle border border-status-success/30 text-status-success text-xs leading-relaxed flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-[16px] shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('info'))
                    <div class="mb-5 p-3.5 rounded-xl bg-accent-subtle border border-accent/25 text-ink text-xs leading-relaxed flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-[16px] text-accent-text shrink-0 mt-0.5" aria-hidden="true">info</span>
                        <span>{{ session('info') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-5 p-3.5 rounded-xl bg-status-danger-subtle border border-status-danger/30 text-status-danger text-xs flex items-start gap-2.5" role="alert">
                        <span class="material-symbols-outlined text-[16px] shrink-0 mt-0.5" aria-hidden="true">error</span>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 p-3.5 rounded-xl bg-status-danger-subtle border border-status-danger/30 text-status-danger text-xs space-y-1" role="alert">
                        @foreach ($errors->all() as $err)
                            <p class="flex items-start gap-2">
                                <span class="material-symbols-outlined text-[15px] shrink-0 mt-0.5" aria-hidden="true">error</span>
                                <span>{{ $err }}</span>
                            </p>
                        @endforeach
                    </div>
                @endif

                @if (! $tokenVerified)
                    <!-- STEP 1: MANDATORY ENCRYPTED TOKEN GATE -->
                    @if (! empty($pendingGoogle))
                        <div class="mb-5 p-4 rounded-xl bg-surface-subtle/90 border border-accent/30 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                @if (! empty($pendingGoogle['picture']))
                                    <img src="{{ $pendingGoogle['picture'] }}"
                                         alt="{{ $pendingGoogle['name'] ?? 'Google Avatar' }}"
                                         width="36"
                                         height="36"
                                         class="w-9 h-9 rounded-full object-cover border border-rule shrink-0">
                                @else
                                    <div class="w-9 h-9 rounded-full bg-accent-subtle text-accent-text font-bold text-xs flex items-center justify-center shrink-0">
                                        G
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <span class="text-[11px] font-semibold uppercase tracking-wider text-accent-text block">Akun Google Dipilih</span>
                                    <span class="text-xs font-bold text-ink block truncate">{{ $pendingGoogle['name'] ?? '-' }}</span>
                                    <span class="font-mono text-[11px] text-ink-secondary block truncate">{{ $pendingGoogle['email'] }}</span>
                                </div>
                            </div>
                            <form action="{{ route('auth.google.cancel') }}" method="POST" class="shrink-0">
                                @csrf
                                <button type="submit" class="text-[11px] font-semibold text-ink-muted hover:text-status-danger transition-colors px-2 py-1">
                                    Ganti Akun
                                </button>
                            </form>
                        </div>
                    @endif

                    @if (! $hasActiveToken)
                        <div class="mb-5 p-4 rounded-xl bg-status-warning-subtle border border-status-warning/30 text-status-warning text-xs leading-relaxed flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5" aria-hidden="true">lock_clock</span>
                            <span>Pendaftaran belum dibuka atau Trainer belum menerbitkan token aktif. Hubungi Trainer Anda untuk mengaktifkan token pendaftaran.</span>
                        </div>
                    @endif

                    <form action="{{ route('register.verify-token') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="space-y-1.5">
                            <label for="registration_token" class="block text-xs font-semibold text-ink-secondary">
                                Token Pendaftaran dari Trainer *
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-ink-muted text-[18px]" aria-hidden="true">vpn_key</span>
                                <input type="text"
                                       name="registration_token"
                                       id="registration_token"
                                       required
                                       autocomplete="off"
                                       autocapitalize="characters"
                                       placeholder="Masukkan token (mis: GIK-XXXX-XXXX)"
                                       class="w-full pl-11 pr-4 py-2.5 swiss-input uppercase font-mono tracking-wider">
                            </div>
                            <p class="text-[11px] text-ink-muted">
                                Token bersifat rahasia, terenkripsi di sistem, dan sewaktu-waktu dapat diganti oleh Trainer.
                            </p>
                        </div>

                        <!-- Permintaan Follow Instagram Official (UX Gate) -->
                        <div class="p-4 rounded-xl bg-surface-subtle/80 border border-rule space-y-3" data-testid="token-ig-follow-box">
                            <div class="space-y-0.5">
                                <span class="text-[11px] font-semibold uppercase tracking-wider text-accent-text block">
                                    Wajib Follow Akun Resmi
                                </span>
                                <p class="text-xs text-ink-secondary leading-relaxed">
                                    Klik tombol <strong class="text-ink">Follow IG</strong> pada kedua akun Instagram resmi di bawah ini terlebih dahulu, lalu centang konfirmasi untuk mengaktifkan tombol verifikasi:
                                </p>
                            </div>

                            <div class="space-y-2 text-xs">
                                <div class="flex items-center justify-between gap-2 p-2.5 rounded-lg bg-surface-elevated border transition-colors"
                                     :class="clickedTeguh && checkedTeguh ? 'border-status-success/40' : 'border-rule-subtle'">
                                    <label class="flex items-center gap-2 text-ink font-medium min-w-0"
                                           :class="clickedTeguh ? 'cursor-pointer' : 'cursor-not-allowed opacity-60'">
                                        <input type="checkbox"
                                               name="follow_ig_teguh"
                                               value="1"
                                               required
                                               x-model="checkedTeguh"
                                               :disabled="!clickedTeguh"
                                               class="w-4 h-4 rounded border-rule text-accent focus:ring-accent shrink-0 disabled:opacity-50 disabled:cursor-not-allowed">
                                        <span class="min-w-0">
                                            <span class="block truncate">@teguhimam.official</span>
                                            <span class="block text-[10px] font-normal"
                                                  :class="clickedTeguh ? 'text-status-success' : 'text-ink-muted'"
                                                  x-text="clickedTeguh ? 'Tautan dibuka · Silakan centang' : 'Klik Follow IG dulu'"></span>
                                        </span>
                                    </label>
                                    <x-skiper40 variant="001"
                                                href="https://www.instagram.com/teguhimam.official/"
                                                :external="true"
                                                x-on:click="clickedTeguh = true"
                                                data-testid="ig-link-teguh"
                                                class="font-semibold text-accent-text shrink-0">
                                        <span x-text="clickedTeguh ? 'Buka Lagi' : 'Follow IG'">Follow IG</span>
                                    </x-skiper40>
                                </div>

                                <div class="flex items-center justify-between gap-2 p-2.5 rounded-lg bg-surface-elevated border transition-colors"
                                     :class="clickedGyokai && checkedGyokai ? 'border-status-success/40' : 'border-rule-subtle'">
                                    <label class="flex items-center gap-2 text-ink font-medium min-w-0"
                                           :class="clickedGyokai ? 'cursor-pointer' : 'cursor-not-allowed opacity-60'">
                                        <input type="checkbox"
                                               name="follow_ig_gyokai"
                                               value="1"
                                               required
                                               x-model="checkedGyokai"
                                               :disabled="!clickedGyokai"
                                               class="w-4 h-4 rounded border-rule text-accent focus:ring-accent shrink-0 disabled:opacity-50 disabled:cursor-not-allowed">
                                        <span class="min-w-0">
                                            <span class="block truncate">@gyokaiindonesiakompeten</span>
                                            <span class="block text-[10px] font-normal"
                                                  :class="clickedGyokai ? 'text-status-success' : 'text-ink-muted'"
                                                  x-text="clickedGyokai ? 'Tautan dibuka · Silakan centang' : 'Klik Follow IG dulu'"></span>
                                        </span>
                                    </label>
                                    <x-skiper40 variant="001"
                                                href="https://www.instagram.com/gyokaiindonesiakompeten/"
                                                :external="true"
                                                x-on:click="clickedGyokai = true"
                                                data-testid="ig-link-gyokai"
                                                class="font-semibold text-accent-text shrink-0">
                                        <span x-text="clickedGyokai ? 'Buka Lagi' : 'Follow IG'">Follow IG</span>
                                    </x-skiper40>
                                </div>
                            </div>

                            <p x-show="!igGateReady" class="text-[11px] text-ink-muted leading-relaxed">
                                Tombol verifikasi akan otomatis aktif setelah kedua tautan Instagram diklik dan konfirmasi dicentang.
                            </p>
                        </div>

                        <button type="submit"
                                data-testid="btn-verify-token"
                                :disabled="!igGateReady"
                                class="group w-full min-h-[44px] py-2.5 px-4 swiss-btn-primary text-sm flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">verified_user</span>
                            <span>{{ ! empty($pendingGoogle) ? 'Verifikasi Token & Lanjut Isi Identitas' : 'Verifikasi Token & Lanjutkan' }}</span>
                            <x-animated-icon name="arrow" />
                        </button>
                    </form>
                @else
                    <!-- STEP 2: UNLOCKED GMAIL & STANDARD ACCOUNT CREATION -->
                    <div class="mb-5 p-3.5 rounded-xl bg-status-success-subtle/70 border border-status-success/30 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="material-symbols-outlined text-[18px] text-status-success shrink-0" aria-hidden="true">verified</span>
                            <div class="min-w-0">
                                <span class="text-xs font-semibold text-ink block">Token Trainer Terverifikasi</span>
                                <span class="text-[11px] text-ink-secondary font-mono block truncate">
                                    {{ $verifiedTokenHint }}@if($verifiedTokenLabel) · {{ $verifiedTokenLabel }}@endif
                                </span>
                            </div>
                        </div>
                        <form action="{{ route('register.reset-token') }}" method="POST" class="shrink-0">
                            @csrf
                            <button type="submit" class="text-[11px] font-semibold text-accent-text hover:underline px-2 py-1">
                                Ganti Token
                            </button>
                        </form>
                    </div>

                    <!-- Gmail / Google OAuth Button -->
                    <a href="{{ route('auth.google', ['mode' => 'register']) }}"
                       class="w-full min-h-[44px] py-2.5 px-4 swiss-btn-secondary text-xs sm:text-sm flex items-center justify-center gap-2.5 mb-4">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#EA4335" d="M12 10.2v3.9h5.4c-.2 1.3-1.5 3.9-5.4 3.9-3.3 0-5.9-2.7-5.9-6s2.7-6 5.9-6c1.8 0 3.1.8 3.8 1.5l2.6-2.5C16.7 3.4 14.6 2.5 12 2.5 6.8 2.5 2.5 6.8 2.5 12s4.3 9.5 9.5 9.5c5.5 0 9.1-3.9 9.1-9.3 0-.6-.1-1.1-.2-1.6H12z"/>
                            <path fill="#34A853" d="M3.6 7.6l3.2 2.4C7.7 7.9 9.7 6.5 12 6.5c1.8 0 3.1.8 3.8 1.5l2.6-2.5C16.7 3.4 14.6 2.5 12 2.5 8.3 2.5 5.1 4.6 3.6 7.6z"/>
                            <path fill="#FBBC05" d="M12 21.5c2.5 0 4.6-.8 6.1-2.3l-2.9-2.4c-.8.5-1.8.9-3.2.9-2.5 0-4.7-1.7-5.4-4l-3.2 2.5c1.5 3.1 4.7 5.3 8.6 5.3z"/>
                            <path fill="#4285F4" d="M21.1 12.2c0-.7-.1-1.3-.2-2H12v3.9h5.4c-.3 1.4-1.1 2.5-2.2 3.2l2.9 2.4c1.7-1.6 3-4.1 3-7.5z"/>
                        </svg>
                        <span>Daftar dengan Akun Google (Gmail)</span>
                    </a>

                    @if (! $googleConfigured)
                        <p class="text-[11px] text-ink-muted text-center mb-4">
                            Atau daftarkan email <span class="font-mono">@gmail.com</span> / email aktif Anda langsung di formulir bawah.
                        </p>
                    @endif

                    <div class="relative flex items-center py-2 mb-4">
                        <div class="flex-grow border-t border-rule-subtle"></div>
                        <span class="shrink mx-3 text-[11px] font-medium uppercase tracking-wider text-ink-muted">atau daftar akun biasa</span>
                        <div class="flex-grow border-t border-rule-subtle"></div>
                    </div>

                    <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                        @csrf

                        <div class="space-y-1.5">
                            <label for="name" class="block text-xs font-semibold text-ink-secondary">
                                Nama Lengkap *
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-ink-muted text-[18px]" aria-hidden="true">person</span>
                                <input type="text"
                                       name="name"
                                       id="name"
                                       x-model="name"
                                       required
                                       placeholder="Nama lengkap sesuai KTP"
                                       class="w-full pl-11 pr-4 py-2.5 swiss-input uppercase">
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label for="email" class="block text-xs font-semibold text-ink-secondary">
                                Alamat Email / Gmail Aktif *
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-ink-muted text-[18px]" aria-hidden="true">mail</span>
                                <input type="email"
                                       name="email"
                                       id="email"
                                       x-model="email"
                                       required
                                       placeholder="{{ request('via') === 'gmail' ? 'namaanda@gmail.com' : 'nama@gmail.com / email aktif' }}"
                                       class="w-full pl-11 pr-4 py-2.5 swiss-input">
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label for="code_reff" class="block text-xs font-semibold text-ink-secondary">
                                Code Reff *
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-ink-muted text-[18px]" aria-hidden="true">confirmation_number</span>
                                <input type="text"
                                       name="code_reff"
                                       id="code_reff"
                                       x-model="codeReff"
                                       required
                                       maxlength="60"
                                       oninput="this.value = this.value.toUpperCase()"
                                       placeholder="Masukkan code reff"
                                       class="w-full pl-11 pr-4 py-2.5 swiss-input font-mono uppercase">
                            </div>
                            <p class="text-[11px] font-medium text-accent-text">
                                Silahkan minta code reff ke admin.
                            </p>
                        </div>

                        <div class="space-y-1.5">
                            <label for="password" class="block text-xs font-semibold text-ink-secondary">
                                Kata Sandi * <span class="font-normal text-ink-muted">(minimal 8 karakter)</span>
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-ink-muted text-[18px]" aria-hidden="true">lock</span>
                                <input :type="showPassword ? 'text' : 'password'"
                                       name="password"
                                       id="password"
                                       required
                                       minlength="8"
                                       placeholder="Buat kata sandi"
                                       class="w-full pl-11 pr-11 py-2.5 swiss-input">
                                <button type="button"
                                        @click="showPassword = !showPassword"
                                        class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-lg flex items-center justify-center text-ink-muted hover:text-ink hover:bg-surface-subtle transition-colors"
                                        aria-label="Tampilkan kata sandi">
                                    <span class="material-symbols-outlined text-[18px]" x-text="showPassword ? 'visibility_off' : 'visibility'" aria-hidden="true"></span>
                                </button>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label for="password_confirmation" class="block text-xs font-semibold text-ink-secondary">
                                Konfirmasi Kata Sandi *
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-ink-muted text-[18px]" aria-hidden="true">lock_reset</span>
                                <input :type="showConfirm ? 'text' : 'password'"
                                       name="password_confirmation"
                                       id="password_confirmation"
                                       required
                                       minlength="8"
                                       placeholder="Ulangi kata sandi"
                                       class="w-full pl-11 pr-11 py-2.5 swiss-input">
                                <button type="button"
                                        @click="showConfirm = !showConfirm"
                                        class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-lg flex items-center justify-center text-ink-muted hover:text-ink hover:bg-surface-subtle transition-colors"
                                        aria-label="Tampilkan konfirmasi kata sandi">
                                    <span class="material-symbols-outlined text-[18px]" x-text="showConfirm ? 'visibility_off' : 'visibility'" aria-hidden="true"></span>
                                </button>
                            </div>
                        </div>

                        <button type="submit"
                                class="group w-full min-h-[44px] py-2.5 px-4 swiss-btn-primary text-sm flex items-center justify-center gap-2 mt-2">
                            <span>Daftar &amp; Isi Data Peserta</span>
                            <x-animated-icon name="arrow" />
                        </button>
                    </form>
                @endif

                <div class="mt-6 pt-5 border-t border-rule-subtle flex items-center justify-between text-xs">
                    <span class="text-ink-muted">Sudah memiliki akun?</span>
                    <x-skiper40 variant="001" href="{{ route('login') }}" class="font-semibold text-accent-text">
                        Masuk ke Akun
                    </x-skiper40>
                </div>
            </div>
        </div>
    </div>
</x-layouts.auth>
