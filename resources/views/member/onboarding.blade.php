<x-layouts.auth title="Lengkapi Data Pencari Kerja">
    <div class="w-full max-w-3xl my-4" x-data="{
        step: 1,
        totalSteps: 4,
        nextStep() {
            if (this.step === 1) {
                if (!document.getElementById('nik').value || !document.getElementById('tempat_lahir').value || !document.getElementById('tanggal_lahir').value || !document.getElementById('no_hp').value || !document.getElementById('alamat').value) {
                    $store.toast.notify('Harap lengkapi semua kolom wajib di Tahap 1!', 'error');
                    return;
                }
            }
            if (this.step === 2) {
                if (!document.getElementById('pendidikan_terakhir').value || !document.getElementById('jurusan').value) {
                    $store.toast.notify('Harap isi pendidikan terakhir & jurusan di Tahap 2!', 'error');
                    return;
                }
            }
            if (this.step === 3) {
                if (!document.getElementById('skill').value) {
                    $store.toast.notify('Harap sebutkan keahlian / skill Anda di Tahap 3!', 'error');
                    return;
                }
            }
            if (this.step < this.totalSteps) {
                this.step++;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        },
        prevStep() {
            if (this.step > 1) {
                this.step--;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }
    }">
        <div class="swiss-panel border-t-2 border-t-accent p-6 sm:p-10">
            <!-- Header Progress -->
            <div class="mb-8">
                <div class="flex items-center justify-between pb-4 border-b border-rule-subtle mb-5">
                    <span class="font-mono text-[11px] font-semibold uppercase tracking-widest text-accent-text">
                        Onboarding Member Baru
                    </span>
                    <span class="font-mono text-xs font-semibold tabular-nums text-ink-secondary" x-text="`0${step} / 0${totalSteps}`"></span>
                </div>

                <h1 class="text-swiss-display text-ink">
                    Lengkapi Profil Pencari Kerja
                </h1>
                <p class="text-swiss-body text-ink-secondary mt-2 max-w-[65ch]">
                    Data Anda akan digunakan oleh instruktur untuk pemetaan kompetensi dan penyaluran kerja ke mitra industri.
                </p>

                <!-- Step Progress Bar (Transform-only scaleX) -->
                <div class="w-full bg-rule h-[2px] mt-6 overflow-hidden">
                    <div class="bg-accent h-full w-full origin-left transition-transform duration-320 ease-swiss"
                         :style="`transform: scaleX(${step / totalSteps})`"></div>
                </div>

                <!-- Step Indicator Labels -->
                <div class="grid grid-cols-4 gap-2 mt-3 font-mono text-[11px] uppercase tracking-wider">
                    <span :class="step >= 1 ? 'text-accent-text font-semibold' : 'text-ink-muted'">01. Biodata</span>
                    <span :class="step >= 2 ? 'text-accent-text font-semibold' : 'text-ink-muted'">02. Pendidikan</span>
                    <span :class="step >= 3 ? 'text-accent-text font-semibold' : 'text-ink-muted'">03. Keahlian</span>
                    <span :class="step >= 4 ? 'text-accent-text font-semibold' : 'text-ink-muted'">04. Minat & CV</span>
                </div>
            </div>

            <!-- Errors Alert -->
            @if ($errors->any())
                <div class="mb-6 p-4 rounded-none bg-status-danger-subtle border border-status-danger/40 border-l-2 border-l-status-danger text-status-danger text-xs">
                    <p class="font-semibold uppercase tracking-wider mb-1">Terdapat kesalahan pada formulir:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Multi-Step -->
            <form action="{{ route('member.onboarding.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- STEP 1: DATA PRIBADI -->
                <div x-show="step === 1" x-transition.duration.200ms class="space-y-5">
                    <h2 class="text-swiss-h2 text-ink pb-2 border-b border-rule-subtle flex items-center gap-2">
                        <span class="font-mono text-xs text-accent-text">01</span>
                        <span>Data Pribadi</span>
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Nama Lengkap</label>
                            <input type="text" value="{{ Auth::user()->name }}" disabled class="w-full swiss-input opacity-60 cursor-not-allowed">
                        </div>
                        <div>
                            <label for="nik" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">NIK (16 Digit) *</label>
                            <input type="text" name="nik" id="nik" maxlength="20" required value="{{ old('nik', $profile?->nik) }}" placeholder="3273xxxxxxxxxxxx" class="w-full swiss-input font-mono tabular-nums">
                        </div>
                        <div>
                            <label for="tempat_lahir" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Tempat Lahir *</label>
                            <input type="text" name="tempat_lahir" id="tempat_lahir" required value="{{ old('tempat_lahir', $profile?->tempat_lahir) }}" placeholder="Kota Kelahiran" class="w-full swiss-input">
                        </div>
                        <div>
                            <label for="tanggal_lahir" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Tanggal Lahir *</label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir" required value="{{ old('tanggal_lahir', $profile?->tanggal_lahir?->format('Y-m-d')) }}" class="w-full swiss-input font-mono tabular-nums">
                        </div>
                        <div>
                            <label for="jenis_kelamin" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Jenis Kelamin *</label>
                            <select name="jenis_kelamin" id="jenis_kelamin" required class="w-full swiss-input">
                                <option value="L" {{ old('jenis_kelamin', $profile?->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin', $profile?->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label for="status_pernikahan" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Status Pernikahan *</label>
                            <select name="status_pernikahan" id="status_pernikahan" required class="w-full swiss-input">
                                <option value="Belum Menikah" {{ old('status_pernikahan', $profile?->status_pernikahan) == 'Belum Menikah' ? 'selected' : '' }}>Belum Menikah</option>
                                <option value="Menikah" {{ old('status_pernikahan', $profile?->status_pernikahan) == 'Menikah' ? 'selected' : '' }}>Menikah</option>
                            </select>
                        </div>
                        <div>
                            <label for="no_hp" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">No. HP / WhatsApp *</label>
                            <input type="text" name="no_hp" id="no_hp" required value="{{ old('no_hp', $profile?->no_hp) }}" placeholder="08123456789" class="w-full swiss-input font-mono tabular-nums">
                        </div>
                        <div>
                            <label for="foto" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Foto Profil (JPG/PNG maks. 2MB)</label>
                            <input type="file" name="foto" id="foto" accept="image/*" class="w-full text-xs text-ink-secondary file:mr-3 file:py-2 file:px-3 file:rounded-none file:border file:border-rule file:text-xs file:font-semibold file:bg-surface-subtle file:text-ink hover:file:border-rule-strong cursor-pointer">
                        </div>
                    </div>
                    <div>
                        <label for="alamat" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Alamat Domisili Lengkap *</label>
                        <textarea name="alamat" id="alamat" rows="2" required placeholder="Jl. Contoh No. 123, Kelurahan, Kecamatan, Kota" class="w-full swiss-input">{{ old('alamat', $profile?->alamat) }}</textarea>
                    </div>
                </div>

                <!-- STEP 2: PENDIDIKAN & PENGALAMAN -->
                <div x-show="step === 2" x-transition.duration.200ms style="display: none;" class="space-y-5">
                    <h2 class="text-swiss-h2 text-ink pb-2 border-b border-rule-subtle flex items-center gap-2">
                        <span class="font-mono text-xs text-accent-text">02</span>
                        <span>Riwayat Pendidikan & Pengalaman</span>
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="pendidikan_terakhir" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Pendidikan Terakhir *</label>
                            <select name="pendidikan_terakhir" id="pendidikan_terakhir" required class="w-full swiss-input">
                                <option value="">-- Pilih Pendidikan --</option>
                                <option value="SMK / SMA" {{ old('pendidikan_terakhir', $profile?->pendidikan_terakhir) == 'SMK / SMA' ? 'selected' : '' }}>SMK / SMA</option>
                                <option value="D3" {{ old('pendidikan_terakhir', $profile?->pendidikan_terakhir) == 'D3' ? 'selected' : '' }}>Diploma 3 (D3)</option>
                                <option value="D4 / S1" {{ old('pendidikan_terakhir', $profile?->pendidikan_terakhir) == 'D4 / S1' ? 'selected' : '' }}>Diploma 4 / Sarjana (D4 / S1)</option>
                                <option value="S2" {{ old('pendidikan_terakhir', $profile?->pendidikan_terakhir) == 'S2' ? 'selected' : '' }}>Magister (S2)</option>
                            </select>
                        </div>
                        <div>
                            <label for="jurusan" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Jurusan / Program Studi *</label>
                            <input type="text" name="jurusan" id="jurusan" required value="{{ old('jurusan', $profile?->jurusan) }}" placeholder="Contoh: Rekayasa Perangkat Lunak" class="w-full swiss-input">
                        </div>
                    </div>

                    <div>
                        <label for="pengalaman_kerja" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Pengalaman Kerja / Magang (Opsional)</label>
                        <textarea name="pengalaman_kerja" id="pengalaman_kerja" rows="3" placeholder="Sebutkan nama perusahaan/instansi, posisi, durasi, dan tugas yang dikerjakan..." class="w-full swiss-input">{{ old('pengalaman_kerja', $profile?->pengalaman_kerja) }}</textarea>
                    </div>
                </div>

                <!-- STEP 3: KEAHLIAN & SERTIFIKAT -->
                <div x-show="step === 3" x-transition.duration.200ms style="display: none;" class="space-y-5">
                    <h2 class="text-swiss-h2 text-ink pb-2 border-b border-rule-subtle flex items-center gap-2">
                        <span class="font-mono text-xs text-accent-text">03</span>
                        <span>Keahlian & Sertifikasi</span>
                    </h2>

                    <div>
                        <label for="skill" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Keahlian Utama *</label>
                        <textarea name="skill" id="skill" rows="3" required placeholder="Contoh: Laravel, Tailwind CSS, JavaScript, MySQL, UI Design Figma" class="w-full swiss-input">{{ old('skill', $profile?->skill) }}</textarea>
                        <span class="font-mono text-[11px] text-ink-muted mt-1 block">Pisahkan setiap keahlian dengan tanda koma (,).</span>
                    </div>

                    <div>
                        <label for="sertifikat" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Sertifikat Kompetensi (Opsional)</label>
                        <textarea name="sertifikat" id="sertifikat" rows="2" placeholder="Contoh: BNSP Junior Web Developer (2023), Dicoding React Developer" class="w-full swiss-input">{{ old('sertifikat', $profile?->sertifikat) }}</textarea>
                    </div>
                </div>

                <!-- STEP 4: MINAT KARIR & UPLOAD CV -->
                <div x-show="step === 4" x-transition.duration.200ms style="display: none;" class="space-y-5">
                    <h2 class="text-swiss-h2 text-ink pb-2 border-b border-rule-subtle flex items-center gap-2">
                        <span class="font-mono text-xs text-accent-text">04</span>
                        <span>Minat Karir & Berkas Pendukung</span>
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="bidang_minat" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Bidang / Posisi Diminati *</label>
                            <input type="text" name="bidang_minat" id="bidang_minat" required value="{{ old('bidang_minat', $profile?->bidang_minat) }}" placeholder="Contoh: Web Developer, UI Designer" class="w-full swiss-input">
                        </div>
                        <div>
                            <label for="lokasi_minat" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Lokasi Kerja Diminati *</label>
                            <input type="text" name="lokasi_minat" id="lokasi_minat" required value="{{ old('lokasi_minat', $profile?->lokasi_minat) }}" placeholder="Contoh: Bandung, Jakarta, Remote" class="w-full swiss-input">
                        </div>
                    </div>

                    <div>
                        <label for="ekspektasi_gaji" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Ekspektasi Gaji Per Bulan (Opsional)</label>
                        <input type="text" name="ekspektasi_gaji" id="ekspektasi_gaji" value="{{ old('ekspektasi_gaji', $profile?->ekspektasi_gaji) }}" placeholder="Contoh: Rp 6.000.000 - Rp 8.000.000" class="w-full swiss-input font-mono tabular-nums">
                    </div>

                    <div class="p-4 rounded-none bg-surface-subtle border border-rule">
                        <label for="cv" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink mb-2">Upload CV Terbaru (Format PDF, Maks. 5MB)</label>
                        <input type="file" name="cv" id="cv" accept=".pdf" class="w-full text-xs text-ink-secondary file:mr-3 file:py-2 file:px-3 file:rounded-none file:border file:border-rule file:text-xs file:font-semibold file:bg-surface-elevated file:text-ink hover:file:border-rule-strong cursor-pointer">
                        @if($profile?->cv_path)
                            <span class="font-mono text-[11px] text-status-success mt-2 block">File CV tersimpan sebelumnya. Unggah kembali jika ingin mengganti.</span>
                        @endif
                    </div>
                </div>

                <!-- Step Navigation Buttons -->
                <div class="flex items-center justify-between pt-6 border-t border-rule-subtle mt-8">
                    <button type="button"
                            @click="prevStep()"
                            x-show="step > 1"
                            class="px-5 py-2.5 swiss-btn-secondary text-xs sm:text-sm flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                        <span>Sebelumnya</span>
                    </button>

                    <div x-show="step === 1"></div>

                    <button type="button"
                            @click="nextStep()"
                            x-show="step < totalSteps"
                            class="ml-auto px-6 py-2.5 swiss-btn-primary text-xs sm:text-sm flex items-center gap-1.5">
                        <span>Lanjutkan</span>
                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </button>

                    <button type="submit"
                            x-show="step === totalSteps"
                            style="display: none;"
                            class="ml-auto px-6 py-2.5 swiss-btn-primary text-xs sm:text-sm flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px]">check</span>
                        <span>Simpan & Masuk Dashboard</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.auth>
