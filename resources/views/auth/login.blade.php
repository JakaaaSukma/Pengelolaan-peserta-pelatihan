<x-layouts.auth title="Masuk ke Akun">
    <div class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center"
         x-data="{
            showPassword: false,
            email: '{{ old('email') }}',
            password: '',
            fillDemo(r) {
                if (r === 'member') {
                    this.email = 'member@demo.com';
                    this.password = 'password';
                } else {
                    this.email = 'trainer@demo.com';
                    this.password = 'password';
                }
            }
         }">

        <!-- Left Editorial Stage: Clear 6-Stage Training Context -->
        <div class="hidden lg:flex lg:col-span-6 flex-col justify-between space-y-8 pr-4">
            <div class="space-y-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-accent-text">
                    Sistem Monitoring Pelatihan Kerja
                </p>
                <h1 class="font-headline text-4xl font-extrabold tracking-tight text-ink leading-[1.12]">
                    Pantau pelatihan hingga penempatan kerja dalam satu alur.
                </h1>
                <p class="text-sm text-ink-secondary leading-relaxed max-w-[46ch]">
                    Peserta memantau progres kompetensi, mengakses modul presentasi maupun PDF langsung di browser, serta mengonfirmasi jadwal wawancara mitra industri.
                </p>
            </div>

            <!-- Real App Pipeline Preview (No fabricated stats) -->
            <div class="swiss-panel p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-rule-subtle">
                    <span class="font-headline text-sm font-bold text-ink">Alur Perjalanan 6 Tahap</span>
                    <span class="font-mono text-xs font-medium text-ink-muted">01 - 06</span>
                </div>
                <ol class="grid grid-cols-2 gap-3 text-xs">
                    @foreach(['Pendaftaran', 'Melengkapi Data', 'Pelatihan', 'Evaluasi', 'Interview', 'Penempatan Kerja'] as $idx => $stageName)
                        <li class="flex items-center gap-2.5 p-2.5 rounded-xl bg-surface-subtle/70 border border-rule-subtle">
                            <span class="w-6 h-6 rounded-lg bg-surface-elevated border border-rule font-mono text-[11px] font-semibold text-accent-text flex items-center justify-center shrink-0 tabular-nums">
                                0{{ $idx + 1 }}
                            </span>
                            <span class="font-medium text-ink">{{ $stageName }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>

        <!-- Right Interactive Sign-In Card -->
        <div class="lg:col-span-6 w-full max-w-md mx-auto">
            <div class="swiss-panel border-t-2 border-t-accent p-6 sm:p-8 shadow-lift">
                <div class="mb-6 pb-5 border-b border-rule-subtle">
                    <p class="text-xs font-semibold uppercase tracking-wider text-accent-text mb-1.5">
                        Autentikasi Akun
                    </p>
                    <h2 class="font-headline text-2xl font-bold tracking-tight text-ink">
                        Masuk ke Akun
                    </h2>
                    <p class="text-xs sm:text-sm text-ink-secondary mt-1">
                        Masukkan alamat email dan kata sandi untuk membuka ruang kerja TalentTrack.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-5 p-3.5 rounded-xl bg-status-danger-subtle border border-status-danger/30 text-status-danger text-xs flex items-center gap-2.5" role="alert">
                        <span class="material-symbols-outlined text-[16px] shrink-0" aria-hidden="true">error</span>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="space-y-1.5">
                        <label for="email" class="block text-xs font-semibold text-ink-secondary">
                            Alamat Email
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-ink-muted text-[18px]" aria-hidden="true">mail</span>
                            <input type="email"
                                   name="email"
                                   id="email"
                                   x-model="email"
                                   required
                                   placeholder="nama@email.com"
                                   class="w-full pl-11 pr-4 py-2.5 swiss-input">
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <label for="password" class="block text-xs font-semibold text-ink-secondary">
                                Kata Sandi
                            </label>
                            <button type="button"
                                    @click="$store.toast.notify('Untuk akun demo, silakan gunakan tombol akses cepat di bawah.', 'info')"
                                    class="swiss-link text-xs font-medium text-accent-text">
                                Lupa kata sandi?
                            </button>
                        </div>
                        <div class="relative">
                            <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-ink-muted text-[18px]" aria-hidden="true">lock</span>
                            <input :type="showPassword ? 'text' : 'password'"
                                   name="password"
                                   id="password"
                                   x-model="password"
                                   required
                                   placeholder="Masukkan kata sandi"
                                   class="w-full pl-11 pr-11 py-2.5 swiss-input">
                            <button type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-lg flex items-center justify-center text-ink-muted hover:text-ink hover:bg-surface-subtle transition-colors"
                                    aria-label="Tampilkan kata sandi">
                                <span class="material-symbols-outlined text-[18px]" x-text="showPassword ? 'visibility_off' : 'visibility'" aria-hidden="true"></span>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center pt-1">
                        <input type="checkbox"
                               name="remember"
                               id="remember"
                               class="w-4 h-4 rounded border-rule text-accent focus:ring-accent bg-surface-elevated">
                        <label for="remember" class="ml-2.5 text-xs text-ink-secondary">
                            Ingat saya di perangkat ini
                        </label>
                    </div>

                    <button type="submit"
                            class="group w-full min-h-[44px] py-2.5 px-4 swiss-btn-primary text-sm flex items-center justify-center gap-2 mt-2">
                        <span>Masuk Sekarang</span>
                        <x-animated-icon name="arrow" />
                    </button>
                </form>

                <a href="{{ route('auth.google') }}"
                   class="w-full min-h-[42px] py-2 px-4 swiss-btn-secondary text-xs flex items-center justify-center gap-2.5 mt-3">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#EA4335" d="M12 10.2v3.9h5.4c-.2 1.3-1.5 3.9-5.4 3.9-3.3 0-5.9-2.7-5.9-6s2.7-6 5.9-6c1.8 0 3.1.8 3.8 1.5l2.6-2.5C16.7 3.4 14.6 2.5 12 2.5 6.8 2.5 2.5 6.8 2.5 12s4.3 9.5 9.5 9.5c5.5 0 9.1-3.9 9.1-9.3 0-.6-.1-1.1-.2-1.6H12z"/>
                        <path fill="#34A853" d="M3.6 7.6l3.2 2.4C7.7 7.9 9.7 6.5 12 6.5c1.8 0 3.1.8 3.8 1.5l2.6-2.5C16.7 3.4 14.6 2.5 12 2.5 8.3 2.5 5.1 4.6 3.6 7.6z"/>
                        <path fill="#FBBC05" d="M12 21.5c2.5 0 4.6-.8 6.1-2.3l-2.9-2.4c-.8.5-1.8.9-3.2.9-2.5 0-4.7-1.7-5.4-4l-3.2 2.5c1.5 3.1 4.7 5.3 8.6 5.3z"/>
                        <path fill="#4285F4" d="M21.1 12.2c0-.7-.1-1.3-.2-2H12v3.9h5.4c-.3 1.4-1.1 2.5-2.2 3.2l2.9 2.4c1.7-1.6 3-4.1 3-7.5z"/>
                    </svg>
                    <span>Masuk dengan Google (Gmail)</span>
                </a>

                <div class="mt-5 pt-4 border-t border-rule-subtle flex items-center justify-between text-xs">
                    <span class="text-ink-muted">Peserta baru?</span>
                    <x-skiper40 variant="001" href="{{ route('register') }}" class="font-semibold text-accent-text">
                        Daftar Akun Peserta
                    </x-skiper40>
                </div>

                <div class="mt-5 pt-4 border-t border-rule-subtle">
                    <span class="block text-[11px] font-semibold uppercase tracking-wider text-ink-muted mb-3">
                        Akses Cepat Demo
                    </span>
                    <div class="grid grid-cols-2 gap-2.5">
                        <button type="button"
                                @click="fillDemo('member')"
                                class="min-h-[40px] px-3 py-2 swiss-btn-secondary text-xs flex items-center justify-center gap-1.5">
                            <span class="material-symbols-outlined text-[16px] text-accent-text" aria-hidden="true">person</span>
                            <span>Akun Member</span>
                        </button>
                        <button type="button"
                                @click="fillDemo('trainer')"
                                class="min-h-[40px] px-3 py-2 swiss-btn-secondary text-xs flex items-center justify-center gap-1.5">
                            <span class="material-symbols-outlined text-[16px] text-ink" aria-hidden="true">badge</span>
                            <span>Akun Trainer</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.auth>
