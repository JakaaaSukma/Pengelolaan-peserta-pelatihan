<x-layouts.auth title="Masuk ke Akun">
    <div class="w-full max-w-md" x-data="{
        role: 'member',
        showPassword: false,
        email: '{{ old('email') }}',
        password: '',
        fillDemo(r) {
            this.role = r;
            if (r === 'member') {
                this.email = 'member@demo.com';
                this.password = 'password';
            } else {
                this.email = 'trainer@demo.com';
                this.password = 'password';
            }
        }
    }">
        <div class="swiss-panel border-t-2 border-t-accent p-6 sm:p-8">
            <!-- Header Title -->
            <div class="mb-6 pb-5 border-b border-rule-subtle">
                <span class="font-mono text-[11px] font-semibold uppercase tracking-widest text-accent-text block mb-2">
                    01 // Autentikasi Sistem
                </span>
                <h1 class="text-swiss-h1 text-ink">
                    Masuk ke Akun
                </h1>
                <p class="text-swiss-body text-ink-secondary mt-1.5 max-w-[42ch]">
                    Monitoring terpadu pelatihan vokasi dan penempatan kerja.
                </p>
            </div>

            <!-- Role Switcher Toggle -->
            <div class="grid grid-cols-2 border border-rule bg-surface-subtle p-0.5 rounded-none mb-6">
                <button type="button"
                        @click="role = 'member'"
                        :class="role === 'member' ? 'bg-surface-elevated text-ink font-semibold border border-rule' : 'text-ink-muted hover:text-ink border border-transparent font-medium'"
                        class="py-2 rounded-none text-xs flex items-center justify-center gap-2 transition-colors duration-120 ease-swiss">
                    <span class="material-symbols-outlined text-[16px]">person</span>
                    <span>Peserta</span>
                </button>
                <button type="button"
                        @click="role = 'trainer'"
                        :class="role === 'trainer' ? 'bg-surface-elevated text-ink font-semibold border border-rule' : 'text-ink-muted hover:text-ink border border-transparent font-medium'"
                        class="py-2 rounded-none text-xs flex items-center justify-center gap-2 transition-colors duration-120 ease-swiss">
                    <span class="material-symbols-outlined text-[16px]">badge</span>
                    <span>Instruktur</span>
                </button>
            </div>

            <!-- Validation Error Alert -->
            @if ($errors->any())
                <div class="mb-5 p-3.5 rounded-none bg-status-danger-subtle border border-status-danger/40 border-l-2 border-l-status-danger text-status-danger text-xs flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-[16px] shrink-0">error</span>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Email Input -->
                <div class="space-y-1.5">
                    <label for="email" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary">
                        Alamat Email
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ink-muted text-[18px]">mail</span>
                        <input type="email"
                               name="email"
                               id="email"
                               x-model="email"
                               required
                               placeholder="nama@email.com"
                               class="w-full pl-10 pr-4 py-2.5 swiss-input">
                    </div>
                </div>

                <!-- Password Input -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label for="password" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary">
                            Kata Sandi
                        </label>
                        <button type="button"
                                @click="$store.toast.notify('Untuk akun demo, silakan gunakan tombol demo di bawah.', 'info')"
                                class="swiss-link font-mono text-[11px] text-accent-text">
                            Lupa password?
                        </button>
                    </div>
                    <div class="relative">
                        <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ink-muted text-[18px]">lock</span>
                        <input :type="showPassword ? 'text' : 'password'"
                               name="password"
                               id="password"
                               x-model="password"
                               required
                               placeholder="••••••••"
                               class="w-full pl-10 pr-10 py-2.5 swiss-input">
                        <button type="button"
                                @click="showPassword = !showPassword"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-ink-muted hover:text-ink transition-colors duration-120"
                                aria-label="Tampilkan kata sandi">
                            <span class="material-symbols-outlined text-[18px]" x-text="showPassword ? 'visibility_off' : 'visibility'"></span>
                        </button>
                    </div>
                </div>

                <!-- Remember Me Checkbox -->
                <div class="flex items-center pt-1">
                    <input type="checkbox"
                           name="remember"
                           id="remember"
                           class="w-4 h-4 rounded-none border-rule text-accent focus:ring-accent bg-surface-elevated">
                    <label for="remember" class="ml-2 text-xs text-ink-secondary">
                        Ingat saya di perangkat ini
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                        class="w-full py-2.5 px-4 swiss-btn-primary text-sm flex items-center justify-center gap-2 mt-2">
                    <span class="material-symbols-outlined text-[18px]">login</span>
                    <span>Masuk Sekarang</span>
                </button>
            </form>

            <!-- Quick Demo Login Buttons -->
            <div class="mt-6 pt-5 border-t border-rule-subtle">
                <span class="block font-mono text-[10px] font-semibold text-ink-muted uppercase tracking-widest mb-3">
                    Akses Cepat Demo
                </span>
                <div class="grid grid-cols-2 gap-2.5">
                    <button type="button"
                            @click="fillDemo('member')"
                            class="px-3 py-2 swiss-btn-secondary text-xs flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-[15px] text-accent-text">person</span>
                        <span>Akun Member</span>
                    </button>
                    <button type="button"
                            @click="fillDemo('trainer')"
                            class="px-3 py-2 swiss-btn-secondary text-xs flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-[15px] text-ink">badge</span>
                        <span>Akun Trainer</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-layouts.auth>
