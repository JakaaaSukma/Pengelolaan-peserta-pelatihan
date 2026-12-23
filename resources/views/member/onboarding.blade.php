<x-layouts.auth title="Formulir Calon Peserta Magang">
    <div class="w-full max-w-4xl my-4" x-data="{
        part: 1,
        totalParts: 3,
        igFile1: '',
        igFile2: '',
        nextPart() {
            if (this.part === 1) {
                const container = this.$refs.part1;
                const requiredEls = container.querySelectorAll('[required]');
                for (const el of requiredEls) {
                    if (el.type === 'radio') {
                        const checked = container.querySelector(`input[name='${el.name}']:checked`);
                        if (!checked) {
                            el.focus();
                            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            $store.toast.notify('Harap lengkapi seluruh pilihan wajib bertanda (*) pada Bagian 1.', 'error');
                            return;
                        }
                    } else if (!el.value || !String(el.value).trim()) {
                        el.focus();
                        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        $store.toast.notify('Harap lengkapi semua kolom wajib bertanda (*) pada Bagian 1.', 'error');
                        return;
                    }
                }
            }
            if (this.part < this.totalParts) {
                this.part++;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        },
        prevPart() {
            if (this.part > 1) {
                this.part--;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        },
        copyKtpAddress() {
            const target = document.getElementById('alamat_domisili');
            if (target) {
                target.value = 'SAMA DENGAN KTP';
            }
        }
    }">
        <div class="swiss-panel border-t-4 border-t-accent p-6 sm:p-10 shadow-lift">
            <!-- Form Document Header -->
            <div class="mb-8">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-rule-subtle mb-5">
                    <div class="flex items-center gap-2.5">
                        <span class="px-2.5 py-1 rounded-full bg-accent text-accent-fg font-mono text-[11px] font-bold"
                              x-text="`Bagian ${part} dari ${totalParts}`">Bagian 1 dari 3</span>
                        <span class="font-mono text-xs font-semibold text-ink-muted">GIK4-OP-001 F/15.02.2023/Rev.01</span>
                    </div>
                    <span class="text-xs text-ink-secondary font-mono">{{ Auth::user()->email }}</span>
                </div>

                <h1 class="font-headline text-2xl sm:text-3xl font-extrabold tracking-tight text-ink">
                    CALON PESERTA MAGANG
                </h1>
                <p class="text-xs sm:text-sm text-ink-secondary mt-2 max-w-[70ch]">
                    Lengkapi data diri Anda dengan benar sesuai KTP dan ijazah. Kolom bertanda <span class="text-status-danger font-bold">*</span> wajib diisi, sedangkan kolom berlabel <span class="font-semibold text-ink">Opsional</span> boleh dikosongkan bila tidak ada.
                </p>

                <!-- Progress Bar -->
                <div class="w-full bg-rule-subtle h-1.5 rounded-full mt-6 overflow-hidden">
                    <div class="bg-accent h-full w-full rounded-full origin-left transition-transform duration-320 ease-kinetic"
                         :style="`transform: scaleX(${part / totalParts})`"></div>
                </div>

                <div class="grid grid-cols-3 gap-2 mt-3 text-xs font-medium">
                    <button type="button" @click="part = 1" class="text-left transition-colors" :class="part >= 1 ? 'text-accent-text font-semibold' : 'text-ink-muted'">
                        01. Biodata, Keluarga & Pendidikan
                    </button>
                    <button type="button" @click="nextPart()" class="text-left transition-colors" :class="part >= 2 ? 'text-accent-text font-semibold' : 'text-ink-muted'">
                        02. Follow Akun Official Gyokai
                    </button>
                    <button type="button" @click="if (part === 2) nextPart()" class="text-left transition-colors" :class="part >= 3 ? 'text-accent-text font-semibold' : 'text-ink-muted'">
                        03. Saluran WhatsApp
                    </button>
                </div>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-status-danger-subtle border border-status-danger/30 text-status-danger text-xs" role="alert">
                    <p class="font-semibold mb-1">Mohon periksa kembali isian formulir:</p>
                    <ul class="list-disc list-inside space-y-0.5 max-h-40 overflow-y-auto">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('member.onboarding.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- ========================================================= -->
                <!-- BAGIAN 1 DARI 3: BIODATA, KELUARGA, PENDIDIKAN, NPWP & VAKSIN -->
                <!-- ========================================================= -->
                <div x-show="part === 1" x-ref="part1" x-transition.duration.200ms class="space-y-8">

                    <!-- Sub-blok A: Identitas Pribadi & Kependudukan -->
                    <section class="space-y-5 p-5 sm:p-6 rounded-2xl bg-surface-subtle/50 border border-rule-subtle">
                        <div class="pb-3 border-b border-rule-subtle flex items-center justify-between gap-2">
                            <h2 class="font-headline text-base sm:text-lg font-bold text-ink">01 · Identitas Pribadi & Kependudukan</h2>
                            <span class="text-[11px] font-semibold text-status-danger">Wajib bertanda *</span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2">
                                <label for="code_reff" class="block text-xs font-semibold text-ink mb-1">
                                    CODE REFF <span class="text-status-danger">*</span>
                                </label>
                                <p class="text-[11px] font-medium text-accent-text mb-1.5">Silahkan minta code reff ke admin</p>
                                <input type="text" name="code_reff" id="code_reff" required maxlength="60"
                                       value="{{ old('code_reff', $profile?->code_reff) }}"
                                       oninput="this.value = this.value.toUpperCase()"
                                       placeholder="MASUKKAN CODE REFF DARI ADMIN"
                                       class="w-full swiss-input font-mono uppercase">
                            </div>

                            <div>
                                <label for="nama_lengkap" class="block text-xs font-semibold text-ink mb-1">
                                    NAMA LENGKAP <span class="text-status-danger">*</span>
                                </label>
                                <p class="text-[11px] text-ink-muted mb-1.5">NAMA HARUS HURUF BESAR (KAPITAL) - CONTOH : GYOKAI INDONESIA</p>
                                <input type="text" name="nama_lengkap" id="nama_lengkap" required
                                       value="{{ old('nama_lengkap', strtoupper((string) Auth::user()->name)) }}"
                                       oninput="this.value = this.value.toUpperCase()"
                                       placeholder="CONTOH : GYOKAI INDONESIA"
                                       class="w-full swiss-input uppercase">
                            </div>

                            <div>
                                <label for="email_aktif" class="block text-xs font-semibold text-ink mb-1">
                                    EMAIL (EMAIL AKTIF) <span class="text-status-danger">*</span>
                                </label>
                                <p class="text-[11px] text-ink-muted mb-1.5">Gunakan alamat email aktif (Gmail / email pribadi)</p>
                                <input type="email" name="email_aktif" id="email_aktif" required
                                       value="{{ old('email_aktif', $profile?->email_aktif ?? Auth::user()->email) }}"
                                       placeholder="nama@gmail.com"
                                       class="w-full swiss-input">
                            </div>

                            <div>
                                <label for="tempat_lahir" class="block text-xs font-semibold text-ink mb-1.5">
                                    TEMPAT LAHIR <span class="text-status-danger">*</span>
                                </label>
                                <input type="text" name="tempat_lahir" id="tempat_lahir" required
                                       value="{{ old('tempat_lahir', $profile?->tempat_lahir) }}"
                                       placeholder="Kota/Kabupaten kelahiran"
                                       class="w-full swiss-input">
                            </div>

                            <div>
                                <label for="tanggal_lahir" class="block text-xs font-semibold text-ink mb-1.5">
                                    TANGGAL LAHIR <span class="text-status-danger">*</span>
                                </label>
                                <input type="date" name="tanggal_lahir" id="tanggal_lahir" required
                                       value="{{ old('tanggal_lahir', $profile?->tanggal_lahir?->format('Y-m-d')) }}"
                                       class="w-full swiss-input font-mono tabular-nums">
                            </div>

                            <div>
                                <label for="nik" class="block text-xs font-semibold text-ink mb-1.5">
                                    NIK KTP <span class="text-status-danger">*</span>
                                </label>
                                <input type="text" name="nik" id="nik" required maxlength="20"
                                       value="{{ old('nik', $profile?->nik) }}"
                                       placeholder="16 digit NIK KTP"
                                       class="w-full swiss-input font-mono tabular-nums">
                            </div>

                            <div>
                                <label for="no_kk" class="block text-xs font-semibold text-ink mb-1.5">
                                    Nomor Kartu Keluarga <span class="text-status-danger">*</span>
                                </label>
                                <input type="text" name="no_kk" id="no_kk" required maxlength="30"
                                       value="{{ old('no_kk', $profile?->no_kk) }}"
                                       placeholder="16 digit Nomor KK"
                                       class="w-full swiss-input font-mono tabular-nums">
                            </div>

                            <div>
                                <label for="agama" class="block text-xs font-semibold text-ink mb-1">
                                    AGAMA <span class="text-status-danger">*</span>
                                </label>
                                <p class="text-[11px] text-ink-muted mb-1.5">PENULISAN HARUS HURUF BESAR (KAPITAL) - CONTOH : ISLAM</p>
                                <input type="text" name="agama" id="agama" required
                                       value="{{ old('agama', $profile?->agama) }}"
                                       oninput="this.value = this.value.toUpperCase()"
                                       placeholder="CONTOH : ISLAM"
                                       class="w-full swiss-input uppercase">
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label for="tinggi_badan" class="block text-xs font-semibold text-ink mb-1.5">
                                        TINGGI BADAN <span class="text-status-danger">*</span>
                                    </label>
                                    <input type="text" name="tinggi_badan" id="tinggi_badan" required
                                           value="{{ old('tinggi_badan', $profile?->tinggi_badan) }}"
                                           placeholder="cm (mis: 170)"
                                           class="w-full swiss-input font-mono tabular-nums">
                                </div>
                                <div>
                                    <label for="berat_badan" class="block text-xs font-semibold text-ink mb-1.5">
                                        BERAT BADAN <span class="text-status-danger">*</span>
                                    </label>
                                    <input type="text" name="berat_badan" id="berat_badan" required
                                           value="{{ old('berat_badan', $profile?->berat_badan) }}"
                                           placeholder="kg (mis: 62)"
                                           class="w-full swiss-input font-mono tabular-nums">
                                </div>
                            </div>
                        </div>

                        <!-- Radio Groups Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 pt-2">
                            <!-- JENIS KELAMIN * -->
                            <fieldset class="p-4 rounded-xl bg-surface-elevated border border-rule-subtle space-y-2.5">
                                <legend class="text-xs font-semibold text-ink px-1">
                                    JENIS KELAMIN <span class="text-status-danger">*</span>
                                </legend>
                                @php $jk = old('jenis_kelamin', $profile?->jenis_kelamin); @endphp
                                <label class="flex items-center gap-2.5 text-xs text-ink">
                                    <input type="radio" name="jenis_kelamin" value="P" required {{ $jk === 'P' ? 'checked' : '' }} class="text-accent focus:ring-accent">
                                    <span>Perempuan</span>
                                </label>
                                <label class="flex items-center gap-2.5 text-xs text-ink">
                                    <input type="radio" name="jenis_kelamin" value="L" required {{ $jk === 'L' ? 'checked' : '' }} class="text-accent focus:ring-accent">
                                    <span>Laki-laki</span>
                                </label>
                            </fieldset>

                            <!-- STATUS * -->
                            <fieldset class="p-4 rounded-xl bg-surface-elevated border border-rule-subtle space-y-2.5">
                                <legend class="text-xs font-semibold text-ink px-1">
                                    STATUS <span class="text-status-danger">*</span>
                                </legend>
                                @php $stNikah = old('status_nikah_singkat', $profile?->status_nikah_singkat); @endphp
                                <label class="flex items-center gap-2.5 text-xs text-ink">
                                    <input type="radio" name="status_nikah_singkat" value="SUDAH MENIKAH" required {{ $stNikah === 'SUDAH MENIKAH' ? 'checked' : '' }} class="text-accent focus:ring-accent">
                                    <span>SUDAH MENIKAH</span>
                                </label>
                                <label class="flex items-center gap-2.5 text-xs text-ink">
                                    <input type="radio" name="status_nikah_singkat" value="BELUM MENIKAH" required {{ $stNikah === 'BELUM MENIKAH' ? 'checked' : '' }} class="text-accent focus:ring-accent">
                                    <span>BELUM MENIKAH</span>
                                </label>
                            </fieldset>

                            <!-- KEWARGANEGARAAN * -->
                            <fieldset class="p-4 rounded-xl bg-surface-elevated border border-rule-subtle space-y-2.5">
                                <legend class="text-xs font-semibold text-ink px-1">
                                    KEWARGANEGARAAN <span class="text-status-danger">*</span>
                                </legend>
                                @php $wn = old('kewarganegaraan', $profile?->kewarganegaraan); @endphp
                                <label class="flex items-center gap-2.5 text-xs text-ink">
                                    <input type="radio" name="kewarganegaraan" value="INDONESIA" required {{ $wn === 'INDONESIA' ? 'checked' : '' }} class="text-accent focus:ring-accent">
                                    <span>INDONESIA</span>
                                </label>
                                <label class="flex items-center gap-2.5 text-xs text-ink">
                                    <input type="radio" name="kewarganegaraan" value="WNA" required {{ $wn === 'WNA' ? 'checked' : '' }} class="text-accent focus:ring-accent">
                                    <span>WNA</span>
                                </label>
                            </fieldset>

                            <!-- GOLONGAN DARAH * -->
                            <fieldset class="p-4 rounded-xl bg-surface-elevated border border-rule-subtle space-y-2">
                                <legend class="text-xs font-semibold text-ink px-1">
                                    GOLONGAN DARAH <span class="text-status-danger">*</span>
                                </legend>
                                @php $gd = old('golongan_darah', $profile?->golongan_darah); @endphp
                                <div class="grid grid-cols-2 gap-2 pt-1">
                                    @foreach(['A', 'B', 'AB', 'O'] as $blood)
                                        <label class="flex items-center gap-2 text-xs text-ink">
                                            <input type="radio" name="golongan_darah" value="{{ $blood }}" required {{ $gd === $blood ? 'checked' : '' }} class="text-accent focus:ring-accent">
                                            <span>{{ $blood }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>

                            <!-- Status pernikahan (PTKP) * -->
                            <fieldset class="sm:col-span-2 p-4 rounded-xl bg-surface-elevated border border-rule-subtle space-y-2">
                                <legend class="text-xs font-semibold text-ink px-1">
                                    Status pernikahan <span class="text-status-danger">*</span>
                                </legend>
                                @php $ptkp = old('status_ptkp', $profile?->status_ptkp); @endphp
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1">
                                    @foreach([
                                        'TK' => 'TK : Tidak kawin dan tidak ada tanggungan',
                                        'K0' => 'K0 : Kawin dan tidak ada tanggungan',
                                        'K1' => 'K1 : Kawin dengan satu tanggungan',
                                        'K2' => 'K2 : Kawin dengan dua tanggungan',
                                        'K3' => 'K3 : Kawin dengan tiga tanggungan',
                                    ] as $code => $label)
                                        <label class="flex items-center gap-2 text-xs text-ink">
                                            <input type="radio" name="status_ptkp" value="{{ $code }}" required {{ $ptkp === $code ? 'checked' : '' }} class="text-accent focus:ring-accent shrink-0">
                                            <span>{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>
                        </div>
                    </section>

                    <!-- Sub-blok B: Alamat KTP & Domisili -->
                    <section class="space-y-5 p-5 sm:p-6 rounded-2xl bg-surface-subtle/50 border border-rule-subtle">
                        <div class="pb-3 border-b border-rule-subtle">
                            <h2 class="font-headline text-base sm:text-lg font-bold text-ink">02 · Wilayah & Alamat</h2>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="provinsi_ktp" class="block text-xs font-semibold text-ink mb-1.5">
                                    PROVINSI (sesuai ktp) <span class="text-status-danger">*</span>
                                </label>
                                <input type="text" name="provinsi_ktp" id="provinsi_ktp" required
                                       value="{{ old('provinsi_ktp', $profile?->provinsi_ktp) }}"
                                       placeholder="Contoh: BANTEN / JAWA BARAT"
                                       class="w-full swiss-input">
                            </div>

                            <div>
                                <label for="kota_ktp" class="block text-xs font-semibold text-ink mb-1.5">
                                    KOTA (sesuai ktp) <span class="text-status-danger">*</span>
                                </label>
                                <input type="text" name="kota_ktp" id="kota_ktp" required
                                       value="{{ old('kota_ktp', $profile?->kota_ktp) }}"
                                       placeholder="Contoh: KAB. TANGERANG / KOTA BANDUNG"
                                       class="w-full swiss-input">
                            </div>
                        </div>

                        <div>
                            <label for="alamat_ktp" class="block text-xs font-semibold text-ink mb-1">
                                ALAMAT SESUAI KTP <span class="text-status-danger">*</span>
                            </label>
                            <p class="text-[11px] text-ink-muted mb-1.5">HARUS BERISI (RT/RW, KELURAHAN &amp; KECAMATAN - SESUAI KTP) // HURUF BESAR (KAPITAL)</p>
                            <textarea name="alamat_ktp" id="alamat_ktp" rows="2" required
                                      oninput="this.value = this.value.toUpperCase()"
                                      placeholder="JL. ... RT 001/RW 002, KEL. ..., KEC. ..."
                                      class="w-full swiss-input uppercase">{{ old('alamat_ktp', $profile?->alamat_ktp) }}</textarea>
                        </div>

                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                                <label for="alamat_domisili" class="block text-xs font-semibold text-ink">
                                    ALAMAT TEMPAT TINGGAL SAAT INI <span class="text-status-danger">*</span>
                                </label>
                                <button type="button" @click="copyKtpAddress()"
                                        class="text-[11px] font-semibold px-2.5 py-1 rounded-lg bg-surface-elevated border border-rule hover:border-rule-strong text-accent-text transition-colors">
                                    Isi: SAMA DENGAN KTP
                                </button>
                            </div>
                            <p class="text-[11px] text-ink-muted mb-1.5">JIKA ALAMAT SAMA DENGAN KTP TULIS DENGAN (SAMA DENGAN KTP) // HURUF BESAR (KAPITAL)</p>
                            <textarea name="alamat_domisili" id="alamat_domisili" rows="2" required
                                      oninput="this.value = this.value.toUpperCase()"
                                      placeholder="Tulis alamat domisili atau ketik SAMA DENGAN KTP"
                                      class="w-full swiss-input uppercase">{{ old('alamat_domisili', $profile?->alamat_domisili ?? $profile?->alamat) }}</textarea>
                        </div>
                    </section>

                    <!-- Sub-blok C: Orang Tua & Kontak Darurat Keluarga -->
                    <section class="space-y-5 p-5 sm:p-6 rounded-2xl bg-surface-subtle/50 border border-rule-subtle">
                        <div class="pb-3 border-b border-rule-subtle">
                            <h2 class="font-headline text-base sm:text-lg font-bold text-ink">03 · Data Orang Tua & Kontak Darurat</h2>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="nama_ibu" class="block text-xs font-semibold text-ink mb-1">
                                    NAMA IBU KANDUNG <span class="text-status-danger">*</span>
                                </label>
                                <p class="text-[11px] text-ink-muted mb-1.5">PENULISAN HARUS HURUF BESAR (KAPITAL) - CONTOH : MURSIDAH</p>
                                <input type="text" name="nama_ibu" id="nama_ibu" required
                                       value="{{ old('nama_ibu', $profile?->nama_ibu) }}"
                                       oninput="this.value = this.value.toUpperCase()"
                                       placeholder="CONTOH : MURSIDAH"
                                       class="w-full swiss-input uppercase">
                            </div>

                            <div>
                                <label for="pekerjaan_ibu" class="block text-xs font-semibold text-ink mb-1">
                                    PEKERJAAN IBU KANDUNG <span class="text-status-danger">*</span>
                                </label>
                                <p class="text-[11px] text-ink-muted mb-1.5">PENULISAN HARUS HURUF BESAR (KAPITAL) - CONTOH : IRT</p>
                                <input type="text" name="pekerjaan_ibu" id="pekerjaan_ibu" required
                                       value="{{ old('pekerjaan_ibu', $profile?->pekerjaan_ibu) }}"
                                       oninput="this.value = this.value.toUpperCase()"
                                       placeholder="CONTOH : IRT"
                                       class="w-full swiss-input uppercase">
                            </div>

                            <div>
                                <label for="nama_ayah" class="block text-xs font-semibold text-ink mb-1">
                                    NAMA AYAH KANDUNG <span class="text-status-danger">*</span>
                                </label>
                                <p class="text-[11px] text-ink-muted mb-1.5">PENULISAN HARUS HURUF BESAR (KAPITAL) - CONTOH : MURSIDIN</p>
                                <input type="text" name="nama_ayah" id="nama_ayah" required
                                       value="{{ old('nama_ayah', $profile?->nama_ayah) }}"
                                       oninput="this.value = this.value.toUpperCase()"
                                       placeholder="CONTOH : MURSIDIN"
                                       class="w-full swiss-input uppercase">
                            </div>

                            <div>
                                <label for="pekerjaan_ayah" class="block text-xs font-semibold text-ink mb-1">
                                    PEKERJAAN AYAH KANDUNG <span class="text-status-danger">*</span>
                                </label>
                                <p class="text-[11px] text-ink-muted mb-1.5">PENULISAN HARUS HURUF BESAR (KAPITAL) - CONTOH : KARYAWAN SWASTA</p>
                                <input type="text" name="pekerjaan_ayah" id="pekerjaan_ayah" required
                                       value="{{ old('pekerjaan_ayah', $profile?->pekerjaan_ayah) }}"
                                       oninput="this.value = this.value.toUpperCase()"
                                       placeholder="CONTOH : KARYAWAN SWASTA"
                                       class="w-full swiss-input uppercase">
                            </div>

                            <div>
                                <label for="no_hp" class="block text-xs font-semibold text-ink mb-1.5">
                                    NOMOR WA <span class="text-status-danger">*</span>
                                </label>
                                <input type="text" name="no_hp" id="no_hp" required
                                       value="{{ old('no_hp', $profile?->no_hp) }}"
                                       placeholder="08xxxxxxxxxx"
                                       class="w-full swiss-input font-mono tabular-nums">
                            </div>

                            <div>
                                <label for="no_telepon_keluarga" class="block text-xs font-semibold text-ink mb-1.5">
                                    NO TELEPON YANG BISA DI HUBUNGI (AYAH/IBU/KAKA/ADIK) <span class="text-status-danger">*</span>
                                </label>
                                <input type="text" name="no_telepon_keluarga" id="no_telepon_keluarga" required
                                       value="{{ old('no_telepon_keluarga', $profile?->no_telepon_keluarga) }}"
                                       placeholder="08xxxxxxxxxx"
                                       class="w-full swiss-input font-mono tabular-nums">
                            </div>

                            <div>
                                <label for="nama_keluarga_darurat" class="block text-xs font-semibold text-ink mb-1.5">
                                    BERIKAN NAMA KELUARGA YANG BISA DI HUBUNGI <span class="text-status-danger">*</span>
                                </label>
                                <input type="text" name="nama_keluarga_darurat" id="nama_keluarga_darurat" required
                                       value="{{ old('nama_keluarga_darurat', $profile?->nama_keluarga_darurat) }}"
                                       placeholder="Nama lengkap anggota keluarga"
                                       class="w-full swiss-input">
                            </div>

                            <fieldset class="p-4 rounded-xl bg-surface-elevated border border-rule-subtle">
                                <legend class="text-xs font-semibold text-ink px-1">
                                    HUBUNGAN KELUARGA (Ayah, Ibu, Kakak, atau Adik) <span class="text-status-danger">*</span>
                                </legend>
                                @php $hub = old('hubungan_keluarga', $profile?->hubungan_keluarga); @endphp
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 pt-2">
                                    @foreach(['AYAH', 'IBU', 'KAKA', 'ADIK'] as $rel)
                                        <label class="flex items-center gap-2 text-xs text-ink">
                                            <input type="radio" name="hubungan_keluarga" value="{{ $rel }}" required {{ $hub === $rel ? 'checked' : '' }} class="text-accent focus:ring-accent">
                                            <span>{{ $rel }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>
                        </div>
                    </section>

                    <!-- Sub-blok D: Riwayat Pendidikan -->
                    <section class="space-y-5 p-5 sm:p-6 rounded-2xl bg-surface-subtle/50 border border-rule-subtle">
                        <div class="pb-3 border-b border-rule-subtle">
                            <h2 class="font-headline text-base sm:text-lg font-bold text-ink">04 · Riwayat Pendidikan</h2>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="sekolah_dasar" class="block text-xs font-semibold text-ink mb-1">
                                    SEKOLAH DASAR <span class="text-status-danger">*</span>
                                </label>
                                <p class="text-[11px] text-ink-muted mb-1.5">FORMAT PENULISAN (NAMA SEKOLAH::TAHUN KELULUSAN) , CONTOH = SDN 01 TIGARAKSA::2013</p>
                                <input type="text" name="sekolah_dasar" id="sekolah_dasar" required
                                       value="{{ old('sekolah_dasar', $profile?->sekolah_dasar) }}"
                                       placeholder="SDN 01 TIGARAKSA::2013"
                                       class="w-full swiss-input">
                            </div>

                            <div>
                                <label for="sekolah_smp" class="block text-xs font-semibold text-ink mb-1">
                                    SEKOLAH LANJUTAN TINGKAT PERTAMA <span class="text-status-danger">*</span>
                                </label>
                                <p class="text-[11px] text-ink-muted mb-1.5">FORMAT PENULISAN (NAMA SEKOLAH::TAHUN KELULUSAN) , CONTOH = SMPN 01 TIGARAKSA::2013</p>
                                <input type="text" name="sekolah_smp" id="sekolah_smp" required
                                       value="{{ old('sekolah_smp', $profile?->sekolah_smp) }}"
                                       placeholder="SMPN 01 TIGARAKSA::2016"
                                       class="w-full swiss-input">
                            </div>

                            <div>
                                <label for="sekolah_sma" class="block text-xs font-semibold text-ink mb-1">
                                    SEKOLAH MENENGAH TINGKAT ATAS <span class="text-status-danger">*</span>
                                </label>
                                <p class="text-[11px] text-ink-muted mb-1.5">FORMAT PENULISAN (NAMA SEKOLAH::TAHUN KELULUSAN) , CONTOH = SMAN 01 TIGARAKSA::2013</p>
                                <input type="text" name="sekolah_sma" id="sekolah_sma" required
                                       value="{{ old('sekolah_sma', $profile?->sekolah_sma) }}"
                                       placeholder="SMAN 01 TIGARAKSA::2019"
                                       class="w-full swiss-input">
                            </div>

                            <div>
                                <label for="jurusan_sma" class="block text-xs font-semibold text-ink mb-1.5">
                                    JURUSAN SEKOLAH MENENGAH TINGKAT ATAS <span class="text-status-danger">*</span>
                                </label>
                                <input type="text" name="jurusan_sma" id="jurusan_sma" required
                                       value="{{ old('jurusan_sma', $profile?->jurusan_sma ?? $profile?->jurusan) }}"
                                       placeholder="Contoh: IPA / TKJ / REKAYASA PERANGKAT LUNAK"
                                       class="w-full swiss-input">
                            </div>

                            <div class="md:col-span-2">
                                <div class="flex items-center justify-between mb-1.5">
                                    <label for="universitas" class="block text-xs font-semibold text-ink">
                                        UNIVERSITAS (JIKA ADA)
                                    </label>
                                    <span class="text-[11px] font-medium px-2 py-0.5 rounded-full bg-surface-elevated border border-rule text-ink-muted">Opsional</span>
                                </div>
                                <input type="text" name="universitas" id="universitas"
                                       value="{{ old('universitas', $profile?->universitas) }}"
                                       placeholder="Kosongkan jika tidak menempuh jenjang universitas"
                                       class="w-full swiss-input">
                            </div>
                        </div>
                    </section>

                    <!-- Sub-blok E: Penempatan, NPWP & Vaksinasi -->
                    <section class="space-y-5 p-5 sm:p-6 rounded-2xl bg-surface-subtle/50 border border-rule-subtle">
                        <div class="pb-3 border-b border-rule-subtle">
                            <h2 class="font-headline text-base sm:text-lg font-bold text-ink">05 · Tujuan Perusahaan, NPWP & Vaksinasi</h2>
                        </div>

                        <div>
                            <label for="tujuan_perusahaan" class="block text-xs font-semibold text-ink mb-1">
                                TUJUAN PERUSAHAAN <span class="text-status-danger">*</span>
                            </label>
                            <p class="text-[11px] text-ink-muted mb-1.5">NAMA PERUSAHAAN HARUS LENGKAP DAN HURUF BESAR (KAPITAL), CONTOH : PT. GYOKAI INDONESIA</p>
                            <input type="text" name="tujuan_perusahaan" id="tujuan_perusahaan" required
                                   value="{{ old('tujuan_perusahaan', $profile?->tujuan_perusahaan) }}"
                                   oninput="this.value = this.value.toUpperCase()"
                                   placeholder="CONTOH : PT. GYOKAI INDONESIA"
                                   class="w-full swiss-input uppercase">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 border-t border-rule-subtle">
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label for="no_npwp" class="block text-xs font-semibold text-ink">NO NPWP</label>
                                    <span class="text-[11px] font-medium px-2 py-0.5 rounded-full bg-surface-elevated border border-rule text-ink-muted">Opsional</span>
                                </div>
                                <p class="text-[11px] text-ink-muted mb-1.5">JIKA TIDAK ADA HARAP SEGERA MEMBUAT</p>
                                <input type="text" name="no_npwp" id="no_npwp"
                                       value="{{ old('no_npwp', $profile?->no_npwp) }}"
                                       placeholder="Nomor NPWP (opsional)"
                                       class="w-full swiss-input font-mono tabular-nums">
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label for="alamat_npwp" class="block text-xs font-semibold text-ink">ALAMAT NPWP</label>
                                    <span class="text-[11px] font-medium px-2 py-0.5 rounded-full bg-surface-elevated border border-rule text-ink-muted">Opsional</span>
                                </div>
                                <p class="text-[11px] text-ink-muted mb-1.5">Alamat yang tertera pada kartu NPWP (jika ada)</p>
                                <textarea name="alamat_npwp" id="alamat_npwp" rows="1"
                                          placeholder="Alamat NPWP (opsional)"
                                          class="w-full swiss-input">{{ old('alamat_npwp', $profile?->alamat_npwp) }}</textarea>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2 border-t border-rule-subtle">
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label for="tanggal_vaksin_1" class="block text-xs font-semibold text-ink">TANGGAL VAKSIN 1</label>
                                    <span class="text-[10px] font-medium px-2 py-0.5 rounded-full bg-surface-elevated border border-rule text-ink-muted">Opsional</span>
                                </div>
                                <input type="date" name="tanggal_vaksin_1" id="tanggal_vaksin_1"
                                       value="{{ old('tanggal_vaksin_1', $profile?->tanggal_vaksin_1?->format('Y-m-d')) }}"
                                       class="w-full swiss-input font-mono tabular-nums">
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label for="jenis_vaksin_1" class="block text-xs font-semibold text-ink">JENIS VAKSIN 1</label>
                                    <span class="text-[10px] font-medium px-2 py-0.5 rounded-full bg-surface-elevated border border-rule text-ink-muted">Opsional</span>
                                </div>
                                <input type="text" name="jenis_vaksin_1" id="jenis_vaksin_1"
                                       value="{{ old('jenis_vaksin_1', $profile?->jenis_vaksin_1) }}"
                                       placeholder="Sinovac / Pfizer / dll"
                                       class="w-full swiss-input">
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label for="tempat_vaksin_1" class="block text-xs font-semibold text-ink">TEMPAT VAKSIN 1</label>
                                    <span class="text-[10px] font-medium px-2 py-0.5 rounded-full bg-surface-elevated border border-rule text-ink-muted">Opsional</span>
                                </div>
                                <input type="text" name="tempat_vaksin_1" id="tempat_vaksin_1"
                                       value="{{ old('tempat_vaksin_1', $profile?->tempat_vaksin_1) }}"
                                       placeholder="Lokasi fasilitas kesehatan"
                                       class="w-full swiss-input">
                            </div>
                        </div>
                    </section>
                </div>

                <!-- ========================================================= -->
                <!-- BAGIAN 2 DARI 3: FOLLOW & SUBSCRIBE AKUN OFFICIAL GYOKAI   -->
                <!-- ========================================================= -->
                <div x-show="part === 2" x-transition.duration.200ms style="display: none;" class="space-y-6">
                    <div class="p-6 rounded-2xl bg-surface-subtle/60 border border-rule-subtle space-y-4">
                        <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block">Bagian 2 dari 3</span>
                        <h2 class="font-headline text-xl font-bold text-ink">
                            Follow dan subscribe akun official gyokai
                        </h2>
                        <div class="space-y-2.5 text-xs sm:text-sm">
                            <p class="flex flex-wrap items-center gap-2 text-ink-secondary">
                                <span>Silahkan follow akun IG official kami:</span>
                                <x-skiper40 variant="001" href="https://www.instagram.com/gyokaiindonesiakompeten/" :external="true" class="font-semibold text-accent-text">
                                    @gyokaiindonesiakompeten
                                </x-skiper40>
                            </p>
                            <p class="flex flex-wrap items-center gap-2 text-ink-secondary">
                                <span>Silahkan follow akun IG official:</span>
                                <x-skiper40 variant="001" href="https://www.instagram.com/teguhimam.official/" :external="true" class="font-semibold text-accent-text">
                                    @teguhimam.official
                                </x-skiper40>
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="p-5 rounded-2xl bg-surface-elevated border border-rule space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <label for="bukti_follow_ig_1" class="text-xs sm:text-sm font-semibold text-ink">
                                    Silahkan upload bukti sudah follow IG kami
                                </label>
                                <span class="text-[11px] font-medium px-2 py-0.5 rounded-full bg-surface-subtle border border-rule text-ink-muted shrink-0">Opsional</span>
                            </div>
                            <input type="file" name="bukti_follow_ig_1" id="bukti_follow_ig_1" accept="image/*,.pdf"
                                   @change="igFile1 = $event.target.files[0]?.name || ''"
                                   class="w-full text-xs text-ink-secondary file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border file:border-rule file:text-xs file:font-semibold file:bg-surface-subtle file:text-ink hover:file:border-rule-strong">
                            <p class="text-[11px] text-ink-muted" x-show="igFile1" x-text="`Dipilih: ${igFile1}`"></p>
                            @if($profile?->bukti_follow_ig_1)
                                <p class="text-[11px] font-medium text-status-success">Berkas bukti sebelumnya sudah tersimpan.</p>
                            @endif
                        </div>

                        <div class="p-5 rounded-2xl bg-surface-elevated border border-rule space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <label for="bukti_follow_ig_2" class="text-xs sm:text-sm font-semibold text-ink">
                                    Silahkan upload bukti sudah follow akun official
                                </label>
                                <span class="text-[11px] font-medium px-2 py-0.5 rounded-full bg-surface-subtle border border-rule text-ink-muted shrink-0">Opsional</span>
                            </div>
                            <input type="file" name="bukti_follow_ig_2" id="bukti_follow_ig_2" accept="image/*,.pdf"
                                   @change="igFile2 = $event.target.files[0]?.name || ''"
                                   class="w-full text-xs text-ink-secondary file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border file:border-rule file:text-xs file:font-semibold file:bg-surface-subtle file:text-ink hover:file:border-rule-strong">
                            <p class="text-[11px] text-ink-muted" x-show="igFile2" x-text="`Dipilih: ${igFile2}`"></p>
                            @if($profile?->bukti_follow_ig_2)
                                <p class="text-[11px] font-medium text-status-success">Berkas bukti sebelumnya sudah tersimpan.</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- ========================================================= -->
                <!-- BAGIAN 3 DARI 3: JOIN SALURAN WHATSAPP                    -->
                <!-- ========================================================= -->
                <div x-show="part === 3" x-transition.duration.200ms style="display: none;" class="space-y-6">
                    <div class="p-6 sm:p-8 rounded-2xl bg-surface-subtle/60 border border-rule-subtle space-y-5">
                        <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block">Bagian 3 dari 3</span>
                        <h2 class="font-headline text-xl sm:text-2xl font-bold text-ink">
                            Silahkan Join saluran whatsapp kami untuk info updatenya
                        </h2>
                        <p class="text-xs sm:text-sm text-ink-secondary max-w-[60ch]">
                            Dapatkan pembaruan jadwal pelatihan, panggilan interview perusahaan, dan informasi penyaluran kerja terbaru melalui saluran resmi WhatsApp kami.
                        </p>

                        <div class="pt-1 flex flex-wrap items-center gap-3">
                            <a href="https://whatsapp.com/channel/0029VbBnYvZLo4hj94zJWh2U"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="group min-h-[44px] px-5 py-2.5 swiss-btn-primary text-xs sm:text-sm inline-flex items-center gap-2">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">forum</span>
                                <span>Gabung Saluran WhatsApp Official</span>
                                <x-animated-icon name="external" />
                            </a>
                        </div>

                        <div class="pt-4 border-t border-rule-subtle">
                            <label class="flex items-center gap-3 text-xs sm:text-sm text-ink">
                                <input type="checkbox"
                                       name="joined_wa_channel"
                                       value="1"
                                       {{ old('joined_wa_channel', $profile?->joined_wa_channel) ? 'checked' : '' }}
                                       class="w-4 h-4 rounded border-rule text-accent focus:ring-accent bg-surface-elevated">
                                <span>Saya sudah bergabung ke saluran WhatsApp untuk menerima info update <span class="text-ink-muted">(Opsional)</span></span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Step Footer Controls -->
                <div class="flex items-center justify-between pt-6 border-t border-rule-subtle mt-8">
                    <button type="button"
                            @click="prevPart()"
                            x-show="part > 1"
                            class="group min-h-[44px] px-5 py-2.5 swiss-btn-secondary text-xs sm:text-sm flex items-center gap-1.5">
                        <x-animated-icon name="arrow" direction="left" />
                        <span>Kembali</span>
                    </button>

                    <div x-show="part === 1"></div>

                    <button type="button"
                            @click="nextPart()"
                            x-show="part < totalParts"
                            class="group ml-auto min-h-[44px] px-6 py-2.5 swiss-btn-primary text-xs sm:text-sm flex items-center gap-1.5">
                        <span>Lanjutkan ke bagian berikutnya</span>
                        <x-animated-icon name="arrow" />
                    </button>

                    <button type="submit"
                            x-show="part === totalParts"
                            style="display: none;"
                            class="group ml-auto min-h-[44px] px-6 py-2.5 swiss-btn-primary text-xs sm:text-sm flex items-center gap-2">
                        <x-animated-icon name="check" />
                        <span>Kirim &amp; Simpan Data Magang</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.auth>
