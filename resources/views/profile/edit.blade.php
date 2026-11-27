<x-layouts.app title="Profil Akun">
    <div class="space-y-8" x-data="{
        avatarPreview: '{{ $user->avatar_url }}',
        previewImage(e) {
            const file = e.target.files[0];
            if (file) {
                this.avatarPreview = URL.createObjectURL(file);
            }
        }
    }">
        <!-- Swiss Header Block -->
        <div class="pb-6 border-b border-rule flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="font-mono text-[11px] font-semibold uppercase tracking-widest text-accent-text block mb-2">
                    Pengaturan Akun
                </span>
                <h1 class="text-swiss-display text-ink">
                    Profil Pengguna
                </h1>
                <p class="text-swiss-body text-ink-secondary mt-1.5 max-w-[65ch]">
                    Kelola data identitas, preferensi akun, kata sandi, serta berkas pencari kerja Anda.
                </p>
            </div>

            <span class="inline-flex items-center px-2.5 py-1 rounded-none border border-rule bg-surface-elevated font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary">
                {{ $user->isTrainer() ? 'Instruktur / Trainer' : 'Peserta Pelatihan' }}
            </span>
        </div>

        <!-- 12-Column Asymmetric Grid Form -->
        <form action="{{ $user->isTrainer() ? route('trainer.profile.update') : route('member.profile.update') }}"
              method="POST"
              enctype="multipart/form-data"
              class="grid grid-cols-12 gap-6 items-start">
            @csrf
            @method('PUT')

            <!-- Left Column (4 cols): Avatar & Account Summary -->
            <div class="col-span-12 lg:col-span-4 swiss-panel p-6 space-y-6">
                <div class="flex flex-col items-start gap-4">
                    <div class="relative group">
                        <img :src="avatarPreview"
                             alt="{{ $user->name }}"
                             class="w-28 h-28 rounded-none object-cover border border-rule-strong transition-opacity duration-120 group-hover:opacity-80">
                        <label for="foto"
                               class="absolute inset-0 flex flex-col items-center justify-center bg-black/60 rounded-none text-white opacity-0 group-hover:opacity-100 cursor-pointer transition-opacity duration-120 text-xs font-medium">
                            <span class="material-symbols-outlined text-[20px] mb-1">photo_camera</span>
                            <span>Ubah Foto</span>
                        </label>
                        <input type="file" name="foto" id="foto" accept="image/*" @change="previewImage" class="hidden">
                    </div>

                    <div class="w-full pt-4 border-t border-rule-subtle space-y-1">
                        <h2 class="text-swiss-h2 text-ink">
                            {{ $user->name }}
                        </h2>
                        <p class="font-mono text-xs text-ink-secondary truncate">
                            {{ $user->email }}
                        </p>
                        <div class="pt-2 flex items-center justify-between text-xs border-t border-rule-subtle mt-3">
                            <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted">Terdaftar</span>
                            <span class="font-mono text-xs tabular-nums text-ink">{{ $user->created_at->format('d M Y') }}</span>
                        </div>
                    </div>

                    <p class="text-[11px] text-ink-muted leading-relaxed">
                        Arahkan kursor dan klik foto untuk mengganti avatar akun (JPG/PNG maksimal 2MB).
                    </p>
                </div>
            </div>

            <!-- Right Column (8 cols): Account Credentials & Member Biodata -->
            <div class="col-span-12 lg:col-span-8 space-y-6">
                <!-- Section 1: Pengaturan Akun & Keamanan -->
                <div class="swiss-panel p-6 space-y-5">
                    <h3 class="text-swiss-h3 text-ink border-b border-rule-subtle pb-3 flex items-center justify-between">
                        <span>Informasi Akun & Kata Sandi</span>
                        <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted">01 // Kredensial</span>
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Nama Lengkap *</label>
                            <input type="text" name="name" id="name" required value="{{ old('name', $user->name) }}" class="w-full swiss-input">
                        </div>
                        <div>
                            <label for="email" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Alamat Email *</label>
                            <input type="email" name="email" id="email" required value="{{ old('email', $user->email) }}" class="w-full swiss-input font-mono">
                        </div>
                    </div>

                    <div class="pt-4 border-t border-rule-subtle space-y-3">
                        <span class="font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-muted block">
                            Ubah Kata Sandi (Opsional — kosongkan jika tetap)
                        </span>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="password" class="block text-xs font-medium text-ink-secondary mb-1">Kata Sandi Baru</label>
                                <input type="password" name="password" id="password" placeholder="Minimal 8 karakter" class="w-full swiss-input">
                            </div>
                            <div>
                                <label for="password_confirmation" class="block text-xs font-medium text-ink-secondary mb-1">Ulangi Kata Sandi Baru</label>
                                <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Ulangi kata sandi baru" class="w-full swiss-input">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Biodata Member -->
                @if($user->isMember())
                    <div class="swiss-panel p-6 space-y-5">
                        <h3 class="text-swiss-h3 text-ink border-b border-rule-subtle pb-3 flex items-center justify-between">
                            <span>Biodata & Dokumen Pencari Kerja</span>
                            <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted">02 // Portofolio</span>
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div>
                                <label for="nik" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">NIK (16 Digit)</label>
                                <input type="text" name="nik" id="nik" value="{{ old('nik', $profile?->nik) }}" class="w-full swiss-input font-mono tabular-nums">
                            </div>
                            <div>
                                <label for="no_hp" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">No. HP / WhatsApp</label>
                                <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp', $profile?->no_hp) }}" class="w-full swiss-input font-mono tabular-nums">
                            </div>
                            <div>
                                <label for="jenis_kelamin" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Jenis Kelamin</label>
                                <select name="jenis_kelamin" id="jenis_kelamin" class="w-full swiss-input">
                                    <option value="L" {{ old('jenis_kelamin', $profile?->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('jenis_kelamin', $profile?->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div>
                                <label for="tempat_lahir" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" id="tempat_lahir" value="{{ old('tempat_lahir', $profile?->tempat_lahir) }}" class="w-full swiss-input">
                            </div>
                            <div>
                                <label for="tanggal_lahir" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="{{ old('tanggal_lahir', $profile?->tanggal_lahir?->format('Y-m-d')) }}" class="w-full swiss-input font-mono tabular-nums">
                            </div>
                            <div>
                                <label for="status_pernikahan" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Status Pernikahan</label>
                                <select name="status_pernikahan" id="status_pernikahan" class="w-full swiss-input">
                                    <option value="Belum Menikah" {{ old('status_pernikahan', $profile?->status_pernikahan) == 'Belum Menikah' ? 'selected' : '' }}>Belum Menikah</option>
                                    <option value="Menikah" {{ old('status_pernikahan', $profile?->status_pernikahan) == 'Menikah' ? 'selected' : '' }}>Menikah</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="alamat" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Alamat Domisili Lengkap</label>
                            <textarea name="alamat" id="alamat" rows="2" class="w-full swiss-input">{{ old('alamat', $profile?->alamat) }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="pendidikan_terakhir" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Pendidikan Terakhir</label>
                                <input type="text" name="pendidikan_terakhir" id="pendidikan_terakhir" value="{{ old('pendidikan_terakhir', $profile?->pendidikan_terakhir) }}" class="w-full swiss-input">
                            </div>
                            <div>
                                <label for="jurusan" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Jurusan / Program Studi</label>
                                <input type="text" name="jurusan" id="jurusan" value="{{ old('jurusan', $profile?->jurusan) }}" class="w-full swiss-input">
                            </div>
                        </div>

                        <div>
                            <label for="skill" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Keahlian (Pisahkan koma)</label>
                            <input type="text" name="skill" id="skill" value="{{ old('skill', $profile?->skill) }}" class="w-full swiss-input">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="bidang_minat" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Bidang / Posisi Minat</label>
                                <input type="text" name="bidang_minat" id="bidang_minat" value="{{ old('bidang_minat', $profile?->bidang_minat) }}" class="w-full swiss-input">
                            </div>
                            <div>
                                <label for="lokasi_minat" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Lokasi Kerja Minat</label>
                                <input type="text" name="lokasi_minat" id="lokasi_minat" value="{{ old('lokasi_minat', $profile?->lokasi_minat) }}" class="w-full swiss-input">
                            </div>
                        </div>

                        <div class="p-4 rounded-none bg-surface-subtle border border-rule flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <label for="cv" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink mb-1.5">Dokumen CV (PDF maks. 5MB)</label>
                                <input type="file" name="cv" id="cv" accept=".pdf" class="text-xs text-ink-secondary file:mr-3 file:py-1.5 file:px-3 file:rounded-none file:border file:border-rule file:text-xs file:font-semibold file:bg-surface-elevated file:text-ink hover:file:border-rule-strong cursor-pointer">
                            </div>
                            @if($profile?->cv_path)
                                <a href="{{ asset('storage/' . $profile->cv_path) }}" target="_blank" class="px-3.5 py-2 swiss-btn-secondary text-xs flex items-center gap-1.5 shrink-0">
                                    <span class="material-symbols-outlined text-[16px] text-accent-text">picture_as_pdf</span>
                                    <span>Unduh CV Tersimpan</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Submit Bar -->
                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ $user->isTrainer() ? route('trainer.dashboard') : route('member.dashboard') }}"
                       class="px-5 py-2.5 swiss-btn-secondary text-xs sm:text-sm">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 swiss-btn-primary text-xs sm:text-sm flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px]">check</span>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-layouts.app>
