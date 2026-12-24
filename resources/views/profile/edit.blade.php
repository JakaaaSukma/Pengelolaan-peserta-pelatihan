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
        <div class="pb-6 border-b border-rule-subtle flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block mb-1.5">
                    Pengaturan Akun
                </span>
                <h1 class="font-headline text-2xl sm:text-3xl font-bold tracking-tight text-ink">
                    Profil Pengguna
                </h1>
                <p class="text-sm text-ink-secondary mt-1.5 max-w-[65ch]">
                    Kelola data identitas, preferensi akun, kata sandi, serta berkas pencari kerja Anda.
                </p>
            </div>

            <span class="inline-flex items-center px-3 py-1 rounded-full border border-rule bg-surface-elevated text-xs font-semibold text-ink-secondary">
                {{ $user->isTrainer() ? 'Instruktur / Trainer' : 'Peserta Pelatihan' }}
            </span>
        </div>

        <form action="{{ $user->isTrainer() ? route('trainer.profile.update') : route('member.profile.update') }}"
              method="POST"
              enctype="multipart/form-data"
              class="grid grid-cols-12 gap-6 items-start">
            @csrf
            @method('PUT')

            <div class="col-span-12 lg:col-span-4 swiss-panel p-6 space-y-6">
                <div class="flex flex-col items-start gap-4">
                    <div class="relative group">
                        <img :src="avatarPreview"
                             alt="{{ $user->name }}"
                             width="112"
                             height="112"
                             class="w-28 h-28 rounded-2xl object-cover border border-rule shadow-subtle transition-opacity group-hover:opacity-85">
                        <label for="foto"
                               class="absolute inset-0 flex flex-col items-center justify-center bg-black/60 rounded-2xl text-white opacity-0 group-hover:opacity-100 transition-opacity text-xs font-medium">
                            <span class="material-symbols-outlined text-[20px] mb-1" aria-hidden="true">photo_camera</span>
                            <span>Ubah Foto</span>
                        </label>
                        <input type="file" name="foto" id="foto" accept="image/*" @change="previewImage" class="hidden">
                    </div>

                    <div class="w-full pt-4 border-t border-rule-subtle space-y-1">
                        <h2 class="font-headline text-lg font-bold text-ink">
                            {{ $user->name }}
                        </h2>
                        <p class="font-mono text-xs text-ink-secondary truncate">
                            {{ $user->email }}
                        </p>
                        <div class="pt-3 flex items-center justify-between text-xs border-t border-rule-subtle mt-3">
                            <span class="text-ink-muted">Terdaftar</span>
                            <span class="font-mono font-medium tabular-nums text-ink">{{ $user->created_at->format('d M Y') }}</span>
                        </div>
                    </div>

                    <p class="text-xs text-ink-muted leading-relaxed">
                        Klik foto di atas untuk mengganti avatar akun (JPG/PNG maksimal 2MB).
                    </p>
                </div>
            </div>

            <div class="col-span-12 lg:col-span-8 space-y-6">
                <div class="swiss-panel p-6 space-y-5">
                    <h3 class="font-headline text-base font-bold text-ink border-b border-rule-subtle pb-3 flex items-center justify-between">
                        <span>Informasi Akun & Kata Sandi</span>
                        <span class="font-mono text-[11px] font-medium text-ink-muted">01 · Kredensial</span>
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-xs font-semibold text-ink-secondary mb-1.5">Nama Lengkap *</label>
                            <input type="text" name="name" id="name" required value="{{ old('name', $user->name) }}" class="w-full swiss-input">
                        </div>
                        <div>
                            <label for="email" class="block text-xs font-semibold text-ink-secondary mb-1.5">Alamat Email *</label>
                            <input type="email" name="email" id="email" required value="{{ old('email', $user->email) }}" class="w-full swiss-input font-mono">
                        </div>
                    </div>

                    <div class="pt-4 border-t border-rule-subtle space-y-3">
                        <span class="text-xs font-semibold text-ink-muted block">
                            Keamanan Akun (Kata sandi saat ini wajib diisi bila mengganti email atau kata sandi baru)
                        </span>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label for="current_password" class="block text-xs font-medium text-ink-secondary mb-1">Kata Sandi Saat Ini</label>
                                <input type="password" name="current_password" id="current_password" autocomplete="current-password" placeholder="Diperlukan saat ganti email/sandi" class="w-full swiss-input">
                            </div>
                            <div>
                                <label for="password" class="block text-xs font-medium text-ink-secondary mb-1">Kata Sandi Baru</label>
                                <input type="password" name="password" id="password" autocomplete="new-password" placeholder="Minimal 8 karakter" class="w-full swiss-input">
                            </div>
                            <div>
                                <label for="password_confirmation" class="block text-xs font-medium text-ink-secondary mb-1">Ulangi Kata Sandi Baru</label>
                                <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password" placeholder="Ulangi kata sandi baru" class="w-full swiss-input">
                            </div>
                        </div>
                    </div>
                </div>

                @if($user->isMember())
                    <div class="swiss-panel p-6 space-y-5">
                        <h3 class="font-headline text-base font-bold text-ink border-b border-rule-subtle pb-3 flex items-center justify-between">
                            <span>Biodata & Dokumen Pencari Kerja</span>
                            <span class="font-mono text-[11px] font-medium text-ink-muted">02 · Portofolio</span>
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div>
                                <label for="nik" class="block text-xs font-semibold text-ink-secondary mb-1.5">NIK (16 Digit)</label>
                                <input type="text" name="nik" id="nik" value="{{ old('nik', $profile?->nik) }}" class="w-full swiss-input font-mono tabular-nums">
                            </div>
                            <div>
                                <label for="no_hp" class="block text-xs font-semibold text-ink-secondary mb-1.5">No. HP / WhatsApp</label>
                                <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp', $profile?->no_hp) }}" class="w-full swiss-input font-mono tabular-nums">
                            </div>
                            <div>
                                <label for="jenis_kelamin" class="block text-xs font-semibold text-ink-secondary mb-1.5">Jenis Kelamin</label>
                                <select name="jenis_kelamin" id="jenis_kelamin" class="w-full swiss-input">
                                    <option value="L" {{ old('jenis_kelamin', $profile?->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('jenis_kelamin', $profile?->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div>
                                <label for="tempat_lahir" class="block text-xs font-semibold text-ink-secondary mb-1.5">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" id="tempat_lahir" value="{{ old('tempat_lahir', $profile?->tempat_lahir) }}" class="w-full swiss-input">
                            </div>
                            <div>
                                <label for="tanggal_lahir" class="block text-xs font-semibold text-ink-secondary mb-1.5">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="{{ old('tanggal_lahir', $profile?->tanggal_lahir?->format('Y-m-d')) }}" class="w-full swiss-input font-mono tabular-nums">
                            </div>
                            <div>
                                <label for="status_pernikahan" class="block text-xs font-semibold text-ink-secondary mb-1.5">Status Pernikahan</label>
                                <select name="status_pernikahan" id="status_pernikahan" class="w-full swiss-input">
                                    <option value="Belum Menikah" {{ old('status_pernikahan', $profile?->status_pernikahan) == 'Belum Menikah' ? 'selected' : '' }}>Belum Menikah</option>
                                    <option value="Menikah" {{ old('status_pernikahan', $profile?->status_pernikahan) == 'Menikah' ? 'selected' : '' }}>Menikah</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="alamat" class="block text-xs font-semibold text-ink-secondary mb-1.5">Alamat Domisili Lengkap</label>
                            <textarea name="alamat" id="alamat" rows="2" class="w-full swiss-input">{{ old('alamat', $profile?->alamat) }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="pendidikan_terakhir" class="block text-xs font-semibold text-ink-secondary mb-1.5">Pendidikan Terakhir</label>
                                <select name="pendidikan_terakhir" id="pendidikan_terakhir" class="w-full swiss-input">
                                    <option value="">-- Pilih Jenjang --</option>
                                    @php $currentEdu = old('pendidikan_terakhir', $profile?->pendidikan_terakhir); @endphp
                                    @foreach(\App\Models\MemberProfile::EDUCATION_LEVELS as $eduKey => $eduLabel)
                                        <option value="{{ $eduKey }}" {{ $currentEdu === $eduKey ? 'selected' : '' }}>{{ $eduLabel }}</option>
                                    @endforeach
                                    @if(filled($currentEdu) && !array_key_exists($currentEdu, \App\Models\MemberProfile::EDUCATION_LEVELS))
                                        <option value="{{ $currentEdu }}" selected>{{ $currentEdu }}</option>
                                    @endif
                                </select>
                            </div>
                            <div>
                                <label for="nama_sekolah" class="block text-xs font-semibold text-ink-secondary mb-1.5">Nama Sekolah / Kampus</label>
                                <input type="text" name="nama_sekolah" id="nama_sekolah" value="{{ old('nama_sekolah', $profile?->nama_sekolah ?? $profile?->universitas ?? $profile?->sekolah_sma) }}" class="w-full swiss-input uppercase">
                            </div>
                            <div>
                                <label for="jurusan" class="block text-xs font-semibold text-ink-secondary mb-1.5">Jurusan / Program Studi</label>
                                <input type="text" name="jurusan" id="jurusan" value="{{ old('jurusan', $profile?->jurusan ?? $profile?->jurusan_sma) }}" class="w-full swiss-input">
                            </div>
                            <div>
                                <label for="tahun_lulus" class="block text-xs font-semibold text-ink-secondary mb-1.5">Tahun Lulus</label>
                                <input type="number" name="tahun_lulus" id="tahun_lulus" min="1960" max="{{ (int) date('Y') + 1 }}" step="1" inputmode="numeric" value="{{ old('tahun_lulus', $profile?->tahun_lulus) }}" placeholder="Contoh: 2021" class="w-full swiss-input font-mono tabular-nums">
                            </div>
                        </div>

                        <div>
                            <label for="skill" class="block text-xs font-semibold text-ink-secondary mb-1.5">Keahlian (Pisahkan koma)</label>
                            <input type="text" name="skill" id="skill" value="{{ old('skill', $profile?->skill) }}" class="w-full swiss-input">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="bidang_minat" class="block text-xs font-semibold text-ink-secondary mb-1.5">Bidang / Posisi Minat</label>
                                <input type="text" name="bidang_minat" id="bidang_minat" value="{{ old('bidang_minat', $profile?->bidang_minat) }}" class="w-full swiss-input">
                            </div>
                            <div>
                                <label for="lokasi_minat" class="block text-xs font-semibold text-ink-secondary mb-1.5">Lokasi Kerja Minat</label>
                                <input type="text" name="lokasi_minat" id="lokasi_minat" value="{{ old('lokasi_minat', $profile?->lokasi_minat) }}" class="w-full swiss-input">
                            </div>
                        </div>

                        <div class="p-4 rounded-xl bg-surface-subtle border border-rule flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <label for="cv" class="block text-xs font-semibold text-ink mb-1.5">Dokumen CV (PDF maks. 5MB)</label>
                                <input type="file" name="cv" id="cv" accept=".pdf" class="text-xs text-ink-secondary file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-rule file:text-xs file:font-semibold file:bg-surface-elevated file:text-ink hover:file:border-rule-strong">
                            </div>
                            @if($profile?->cv_path)
                                <a href="{{ route('member.cv', ['download' => 1]) }}" target="_blank" rel="noopener noreferrer" class="min-h-[40px] px-3.5 py-2 swiss-btn-secondary text-xs flex items-center gap-1.5 shrink-0">
                                    <span class="material-symbols-outlined text-[16px] text-accent-text" aria-hidden="true">picture_as_pdf</span>
                                    <span>Unduh CV Tersimpan</span>
                                </a>
                            @endif
                        </div>

                        <!-- Berkas Pelamaran Terpadu (1 File PDF isi 8 Dokumen) -->
                        <div class="p-5 sm:p-6 rounded-2xl bg-surface-subtle/70 border border-accent/25 space-y-4"
                             x-data="{ selectedBerkasName: '' }">
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 pb-3 border-b border-rule-subtle">
                                <div class="space-y-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <label for="berkas_lamaran" class="text-sm font-bold text-ink">
                                            Berkas Pelamaran Terpadu (1 File PDF)
                                        </label>
                                        <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-accent-subtle text-accent-text border border-accent/25">
                                            Maks. 15MB · Privat
                                        </span>
                                    </div>
                                    <p class="text-xs text-ink-secondary leading-relaxed">
                                        Peserta hanya mengunggah <strong class="text-ink">1 file PDF saja</strong> yang telah digabung dan berisikan dokumen berikut:
                                    </p>
                                </div>

                                @if($profile?->berkas_lamaran_path)
                                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                                        <a href="{{ route('member.berkas-lamaran') }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="min-h-[40px] px-3.5 py-2 swiss-btn-secondary text-xs inline-flex items-center gap-1.5">
                                            <span class="material-symbols-outlined text-[16px] text-accent-text" aria-hidden="true">visibility</span>
                                            <span>Lihat PDF</span>
                                        </a>
                                        <a href="{{ route('member.berkas-lamaran', ['download' => 1]) }}"
                                           class="min-h-[40px] px-3.5 py-2 swiss-btn-secondary text-xs inline-flex items-center gap-1.5">
                                            <span class="material-symbols-outlined text-[16px] text-ink" aria-hidden="true">download</span>
                                            <span>Unduh</span>
                                        </a>
                                    </div>
                                @endif
                            </div>

                            <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2 text-xs">
                                @foreach([
                                    '1. Surat Lamaran',
                                    '2. Ijazah',
                                    '3. KTP',
                                    '4. Kartu Keluarga',
                                    '5. SKCK',
                                    '6. Sertifikat (bila ada)',
                                    '7. Pas Foto',
                                    '8. Paklaring',
                                ] as $docItem)
                                    <li class="px-3 py-2 rounded-xl bg-surface-elevated border border-rule-subtle text-ink font-medium flex items-center gap-2">
                                        <span class="material-symbols-outlined text-[15px] text-accent-text shrink-0" aria-hidden="true">description</span>
                                        <span>{{ $docItem }}</span>
                                    </li>
                                @endforeach
                            </ol>

                            <div class="pt-1 space-y-2">
                                <input type="file"
                                       name="berkas_lamaran"
                                       id="berkas_lamaran"
                                       accept=".pdf,application/pdf"
                                       @change="selectedBerkasName = $event.target.files[0]?.name || ''"
                                       class="w-full text-xs text-ink-secondary file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border file:border-rule file:text-xs file:font-semibold file:bg-surface-elevated file:text-ink hover:file:border-rule-strong">

                                <p class="text-xs text-accent-text font-medium" x-show="selectedBerkasName" style="display: none;" x-text="`File siap diunggah: ${selectedBerkasName}`"></p>

                                @if($profile?->berkas_lamaran_path)
                                    <p class="text-[11px] text-status-success font-medium flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[15px]" aria-hidden="true">check_circle</span>
                                        <span>
                                            Tersimpan: <span class="font-mono">{{ $profile->berkas_lamaran_nama ?: 'berkas-pelamaran.pdf' }}</span>
                                            @if($profile->berkas_lamaran_uploaded_at)
                                                · Diunggah {{ $profile->berkas_lamaran_uploaded_at->format('d M Y, H:i') }}
                                            @endif
                                        </span>
                                    </p>
                                @else
                                    <p class="text-[11px] text-ink-muted">
                                        Belum ada file berkas pelamaran yang diunggah. Pastikan ke-8 dokumen digabung menjadi 1 file PDF sebelum diunggah, lalu klik Simpan Perubahan.
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ $user->isTrainer() ? route('trainer.dashboard') : route('member.dashboard') }}"
                       class="min-h-[44px] px-5 py-2.5 swiss-btn-secondary text-xs sm:text-sm flex items-center">
                        Batal
                    </a>
                    <button type="submit"
                            class="group min-h-[44px] px-6 py-2.5 swiss-btn-primary text-xs sm:text-sm flex items-center gap-2">
                        <x-animated-icon name="check" />
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-layouts.app>
