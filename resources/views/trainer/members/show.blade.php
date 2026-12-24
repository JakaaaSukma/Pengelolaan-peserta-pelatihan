<x-layouts.app title="Detail Member - {{ $member->name }}">
    <div class="space-y-8" x-data="{ activeTab: 'profil', showDeleteModal: false }" @keydown.escape.window="showDeleteModal = false">
        <div class="flex items-center gap-2 text-xs font-medium text-ink-muted">
            <x-skiper40 variant="000" href="{{ route('trainer.members.index') }}" class="hover:text-ink flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                <span>Daftar Member</span>
            </x-skiper40>
            <span>/</span>
            <span class="text-ink font-semibold">{{ $member->name }}</span>
        </div>

        @php
            $profile = $member->profile;
            $pct = $profile ? $profile->progress_percentage : 16;
        @endphp

        <div class="swiss-panel border-t-2 border-t-accent p-6 md:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="flex items-start sm:items-center gap-5">
                <img src="{{ $member->avatar_url }}" alt="{{ $member->name }}" width="80" height="80" class="w-16 h-16 md:w-20 md:h-20 rounded-2xl object-cover border border-rule shrink-0">
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="font-headline text-2xl sm:text-3xl font-bold tracking-tight text-ink">
                            {{ $member->name }}
                        </h1>
                        <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full border border-accent/25 bg-accent-subtle text-accent-text capitalize">
                            {{ str_replace('_', ' ', $profile?->tahap_saat_ini ?? 'pendaftaran') }}
                        </span>
                    </div>
                    <p class="font-mono text-xs text-ink-secondary tabular-nums">
                        {{ $member->email }} · {{ $profile?->no_hp ?? '-' }} · NIK: {{ $profile?->nik ?? '-' }}
                    </p>
                    <p class="text-xs text-ink-muted">
                        {{ $profile?->pendidikan_terakhir ?? '-' }} ({{ $profile?->jurusan ?? '-' }})
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                @if($profile?->berkas_lamaran_path)
                    <a href="{{ route('trainer.members.berkas-lamaran', $member->id) }}" target="_blank" rel="noopener noreferrer" class="min-h-[40px] px-4 py-2 swiss-btn-primary text-xs flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">folder_zip</span>
                        <span>Berkas Pelamaran PDF</span>
                    </a>
                @else
                    <span class="px-3 py-1.5 rounded-full border border-rule bg-surface-subtle text-xs text-ink-muted">Berkas Pelamaran Belum Diunggah</span>
                @endif

                @if($profile?->cv_path)
                    <a href="{{ route('trainer.members.cv', ['member' => $member->id, 'download' => 1]) }}" target="_blank" rel="noopener noreferrer" class="min-h-[40px] px-4 py-2 swiss-btn-secondary text-xs flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px] text-accent-text" aria-hidden="true">picture_as_pdf</span>
                        <span>Download CV</span>
                    </a>
                @else
                    <span class="px-3 py-1.5 rounded-full border border-rule bg-surface-subtle text-xs text-ink-muted">CV Belum Diunggah</span>
                @endif

                <form action="{{ route('trainer.export.members') }}" method="POST" class="inline-flex items-center gap-1.5">
                    @csrf
                    <input type="hidden" name="scope" value="selected">
                    <input type="hidden" name="member_ids[]" value="{{ $member->id }}">
                    <select name="format" aria-label="Format export profil member" class="swiss-input py-2 px-2.5 text-xs w-auto">
                        <option value="xlsx">XLSX</option>
                        <option value="pdf">PDF</option>
                        <option value="csv">CSV</option>
                    </select>
                    <button type="submit" class="min-h-[40px] px-3.5 py-2 swiss-btn-secondary text-xs inline-flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px] text-accent-text" aria-hidden="true">download</span>
                        <span>Export Profil</span>
                    </button>
                </form>

                <x-badge-status :status="$member->latestPlacement?->status ?? 'proses'" />

                <button type="button"
                        @click="showDeleteModal = true"
                        data-testid="detail-delete-member"
                        class="min-h-[40px] px-3.5 py-2 rounded-lg border border-red-500/35 bg-red-500/10 text-red-400 hover:bg-red-500/20 text-xs font-semibold inline-flex items-center gap-1.5 transition-colors">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span>
                    <span>Hapus Member</span>
                </button>
            </div>
        </div>

        <!-- Rekap Aktivitas & Riwayat Penolakan Member -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4" data-testid="member-activity-stats">
            <div class="swiss-panel p-5">
                <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted block">Total Pelatihan</span>
                <p class="font-mono text-2xl font-bold text-ink tabular-nums mt-1">
                    {{ $memberActivityStats['trainings_attended'] }} kali
                </p>
                @if($memberActivityStats['training_reschedules'] > 0)
                    <span class="inline-block mt-1.5 text-[11px] font-semibold px-2 py-0.5 rounded bg-status-warning-subtle text-status-warning border border-status-warning/30">
                        Reschedule aktif: {{ $memberActivityStats['training_reschedules'] }}x
                    </span>
                @endif
            </div>
            <div class="swiss-panel p-5">
                <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted block">Total Wawancara</span>
                <p class="font-mono text-2xl font-bold text-ink tabular-nums mt-1">
                    {{ $memberActivityStats['interviews'] }} kali
                </p>
            </div>
            <div class="swiss-panel p-5 {{ $memberActivityStats['training_rejections'] >= 3 ? 'border-t-2 border-t-status-danger' : '' }}">
                <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted block">Penolakan Pelatihan</span>
                <p class="font-mono text-2xl font-bold tabular-nums mt-1 {{ $memberActivityStats['training_rejections'] >= 3 ? 'text-status-danger' : 'text-ink' }}">
                    {{ $memberActivityStats['training_rejections'] }} kali
                </p>
                @if($memberActivityStats['training_rejections'] >= 3)
                    <span class="inline-block mt-1.5 text-[11px] font-semibold px-2 py-0.5 rounded bg-status-danger-subtle text-status-danger border border-status-danger/35">
                        Sudah >= 3x Penolakan
                    </span>
                @endif
            </div>
            <div class="swiss-panel p-5 {{ $memberActivityStats['placement_rejections'] >= 3 ? 'border-t-2 border-t-status-danger' : '' }}">
                <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted block">Penolakan Penempatan Kerja</span>
                <p class="font-mono text-2xl font-bold tabular-nums mt-1 {{ $memberActivityStats['placement_rejections'] >= 3 ? 'text-status-danger' : 'text-ink' }}">
                    {{ $memberActivityStats['placement_rejections'] }} kali
                </p>
                @if($memberActivityStats['placement_rejections'] >= 3)
                    <span class="inline-block mt-1.5 text-[11px] font-semibold px-2 py-0.5 rounded bg-status-danger-subtle text-status-danger border border-status-danger/35">
                        Sudah >= 3x Penolakan
                    </span>
                @endif
            </div>
        </div>

        <div class="swiss-panel p-6 md:p-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-4 border-b border-rule-subtle">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted block mb-1">01 · Progres Pipeline</span>
                    <h2 class="font-headline text-xl font-bold text-ink">Tahap Perjalanan Member</h2>
                    <p class="font-mono text-xs text-ink-secondary tabular-nums mt-0.5">Kemajuan: {{ $pct }}%</p>
                </div>

                <form action="{{ route('trainer.members.update-stage', $member->id) }}" method="POST" class="flex items-center gap-2">
                    @csrf
                    <label for="tahap" class="text-xs font-semibold text-ink-secondary whitespace-nowrap">Ubah Tahap:</label>
                    <select name="tahap" id="tahap" class="swiss-input py-2 px-3 text-xs">
                        @foreach($stages as $key => $st)
                            <option value="{{ $key }}" {{ ($profile?->tahap_saat_ini ?? 'pendaftaran') == $key ? 'selected' : '' }}>
                                {{ $st['order'] }}. {{ $st['label'] }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="min-h-[38px] px-4 py-2 swiss-btn-primary text-xs">
                        Simpan
                    </button>
                </form>
            </div>

            <x-progress-timeline :stages="$timelineStages" :currentStage="$profile?->tahap_saat_ini" />
        </div>

        <div class="swiss-panel p-6">
            <h3 class="font-headline text-base font-bold text-ink pb-3 border-b border-rule-subtle mb-4 flex items-center justify-between">
                <span>Pencatatan Penempatan Kerja Mitra</span>
                <span class="font-mono text-xs font-medium text-ink-muted">02 · Penyaluran</span>
            </h3>

            <form action="{{ route('trainer.members.update-placement', $member->id) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                @csrf
                <div class="lg:col-span-2">
                    <label for="perusahaan_penempatan" class="block text-xs font-semibold text-ink-muted mb-1">Perusahaan Mitra</label>
                    <input type="text" id="perusahaan_penempatan" name="perusahaan" required value="{{ old('perusahaan', $member->latestPlacement?->perusahaan) }}" placeholder="Nama PT / Instansi" class="w-full swiss-input text-xs">
                </div>
                <div>
                    <label for="posisi_penempatan" class="block text-xs font-semibold text-ink-muted mb-1">Posisi / Jabatan</label>
                    <input type="text" id="posisi_penempatan" name="posisi" required value="{{ old('posisi', $member->latestPlacement?->posisi) }}" placeholder="Contoh: Web Developer" class="w-full swiss-input text-xs">
                </div>
                <div>
                    <label for="status_penempatan" class="block text-xs font-semibold text-ink-muted mb-1">Status</label>
                    <select id="status_penempatan" name="status" required class="w-full swiss-input text-xs">
                        <option value="proses" {{ ($member->latestPlacement?->status ?? '') == 'proses' ? 'selected' : '' }}>Masih Proses</option>
                        <option value="ditempatkan" {{ ($member->latestPlacement?->status ?? '') == 'ditempatkan' ? 'selected' : '' }}>Resmi Ditempatkan</option>
                        <option value="selesai" {{ ($member->latestPlacement?->status ?? '') == 'selesai' ? 'selected' : '' }}>Kontrak Selesai</option>
                        <option value="ditolak" {{ ($member->latestPlacement?->status ?? '') == 'ditolak' ? 'selected' : '' }}>Ditolak Member</option>
                        <option value="batal" {{ ($member->latestPlacement?->status ?? '') == 'batal' ? 'selected' : '' }}>Batal</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full min-h-[40px] py-2.5 px-4 swiss-btn-primary text-xs">
                        Simpan Penempatan
                    </button>
                </div>
            </form>

            @if($member->placements->isNotEmpty())
                <div class="mt-5 pt-4 border-t border-rule-subtle space-y-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted block">Riwayat Penawaran &amp; Penempatan Kerja ({{ $member->placements->count() }})</span>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($member->placements->sortByDesc('id') as $pl)
                            <div class="p-3.5 rounded-xl bg-surface-subtle/70 border border-rule text-xs space-y-1">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-semibold text-ink">{{ $pl->perusahaan }}</span>
                                    <x-badge-status :status="$pl->status" />
                                </div>
                                <p class="text-ink-secondary">{{ $pl->posisi }}</p>
                                @if($pl->rejection_reason)
                                    <p class="text-[11px] text-status-danger italic">Alasan penolakan: "{{ $pl->rejection_reason }}"</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Tabs -->
        <div class="inline-flex flex-wrap items-center gap-1 p-1 rounded-xl bg-surface-subtle border border-rule" role="tablist" aria-label="Detail informasi member">
            <button type="button" role="tab" @click="activeTab = 'profil'"
                    :aria-selected="(activeTab === 'profil').toString()"
                    :class="activeTab === 'profil' ? 'bg-surface-elevated text-ink font-semibold shadow-subtle' : 'text-ink-muted hover:text-ink'"
                    class="px-4 py-2 rounded-lg text-xs whitespace-nowrap transition-all">
                Biodata & Kompetensi
            </button>
            <button type="button" role="tab" @click="activeTab = 'pelatihan'"
                    :aria-selected="(activeTab === 'pelatihan').toString()"
                    :class="activeTab === 'pelatihan' ? 'bg-surface-elevated text-ink font-semibold shadow-subtle' : 'text-ink-muted hover:text-ink'"
                    class="px-4 py-2 rounded-lg text-xs whitespace-nowrap font-mono tabular-nums transition-all">
                Pelatihan ({{ $member->attendances->count() }})
            </button>
            <button type="button" role="tab" @click="activeTab = 'interview'"
                    :aria-selected="(activeTab === 'interview').toString()"
                    :class="activeTab === 'interview' ? 'bg-surface-elevated text-ink font-semibold shadow-subtle' : 'text-ink-muted hover:text-ink'"
                    class="px-4 py-2 rounded-lg text-xs whitespace-nowrap font-mono tabular-nums transition-all">
                Interview ({{ $member->interviews->count() }})
            </button>
            <button type="button" role="tab" @click="activeTab = 'catatan'"
                    :aria-selected="(activeTab === 'catatan').toString()"
                    :class="activeTab === 'catatan' ? 'bg-surface-elevated text-ink font-semibold shadow-subtle' : 'text-ink-muted hover:text-ink'"
                    class="px-4 py-2 rounded-lg text-xs whitespace-nowrap font-mono tabular-nums transition-all">
                Catatan ({{ $member->progressNotesAsMember->count() }})
            </button>
            <button type="button" role="tab" @click="activeTab = 'psikotest'"
                    :aria-selected="(activeTab === 'psikotest').toString()"
                    :class="activeTab === 'psikotest' ? 'bg-surface-elevated text-ink font-semibold shadow-subtle' : 'text-ink-muted hover:text-ink'"
                    class="px-4 py-2 rounded-lg text-xs whitespace-nowrap font-mono tabular-nums transition-all">
                Psikotest ({{ $member->psikotestAttempts->count() }})
            </button>
        </div>

        <!-- TAB 1 -->
        <div x-show="activeTab === 'profil'" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="swiss-panel p-6 space-y-4">
                <h3 class="font-headline text-base font-bold text-ink border-b border-rule-subtle pb-2.5">
                    Data Pribadi & Kontak
                </h3>
                <div class="grid grid-cols-2 gap-4 text-xs">
                    <div class="col-span-2 pb-2 border-b border-rule-subtle flex items-center justify-between gap-2">
                        <span class="text-ink-muted">Code Reff Peserta</span>
                        <span class="font-mono font-bold text-accent-text px-2.5 py-0.5 rounded bg-accent-subtle border border-accent/25">{{ $profile?->code_reff ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-ink-muted block mb-0.5">Tempat, Tgl Lahir</span>
                        <span class="font-medium text-ink">{{ $profile?->tempat_lahir ?? '-' }}, {{ $profile?->tanggal_lahir?->format('d M Y') ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-ink-muted block mb-0.5">Usia Saat Ini</span>
                        <span class="font-mono font-semibold text-ink">{{ $profile?->age !== null ? $profile->age . ' tahun' : '-' }}</span>
                    </div>
                    <div>
                        <span class="text-ink-muted block mb-0.5">Tanggal Daftar Akun</span>
                        <span class="font-mono font-medium text-ink block">{{ $member->created_at?->format('d M Y') ?? '-' }}</span>
                        <span class="font-mono text-[11px] text-ink-muted">{{ $member->created_at ? 'Lama: ' . $member->membership_duration_label : '' }}</span>
                    </div>
                    <div>
                        <span class="text-ink-muted block mb-0.5">Jenis Kelamin</span>
                        <span class="font-medium text-ink">{{ $profile?->jenis_kelamin === 'L' ? 'Laki-laki' : ($profile?->jenis_kelamin === 'P' ? 'Perempuan' : '-') }}</span>
                    </div>
                    <div>
                        <span class="text-ink-muted block mb-0.5">Status Pernikahan</span>
                        <span class="font-medium text-ink">{{ $profile?->status_pernikahan ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-ink-muted block mb-0.5">Ekspektasi Gaji</span>
                        <span class="font-mono font-medium tabular-nums text-ink">{{ $profile?->ekspektasi_gaji ?? '-' }}</span>
                    </div>
                    <div class="col-span-2 pt-2 border-t border-rule-subtle">
                        <span class="text-ink-muted block mb-0.5">Alamat Domisili</span>
                        <span class="font-medium text-ink">{{ $profile?->alamat ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <div class="swiss-panel p-6 space-y-4">
                <h3 class="font-headline text-base font-bold text-ink border-b border-rule-subtle pb-2.5">
                    Keahlian & Minat Karir
                </h3>
                <div class="space-y-4 text-xs">
                    <div>
                        <span class="text-ink-muted block mb-0.5">Bidang & Lokasi Minat</span>
                        <span class="font-medium text-ink">{{ $profile?->bidang_minat ?? '-' }} ({{ $profile?->lokasi_minat ?? '-' }})</span>
                    </div>
                    <div>
                        <span class="text-ink-muted block mb-1.5">Keahlian (Skills)</span>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach(explode(',', (string)$profile?->skill) as $sk)
                                @if(trim($sk))
                                    <span class="px-2.5 py-1 rounded-lg bg-surface-subtle border border-rule-subtle text-xs font-medium text-ink">
                                        {{ trim($sk) }}
                                    </span>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <span class="text-ink-muted block mb-0.5">Sertifikat</span>
                        <span class="font-medium text-ink">{{ $profile?->sertifikat ?? '-' }}</span>
                    </div>
                    <div class="pt-2 border-t border-rule-subtle">
                        <span class="text-ink-muted block mb-0.5">Pengalaman Kerja</span>
                        <p class="text-ink-secondary leading-relaxed">{{ $profile?->pengalaman_kerja ?? 'Fresh graduate / Belum ada pengalaman.' }}</p>
                    </div>
                </div>
            </div>

            <!-- Extended Data Calon Peserta Magang -->
            <div class="swiss-panel p-6 space-y-4 md:col-span-2">
                <h3 class="font-headline text-base font-bold text-ink border-b border-rule-subtle pb-2.5">
                    Data Kelengkapan Calon Peserta Magang (KTP, Keluarga, Pendidikan, NPWP &amp; Vaksin)
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
                    <div>
                        <span class="text-ink-muted block mb-0.5">No. KK / Kewarganegaraan</span>
                        <span class="font-mono font-medium text-ink">{{ $profile?->no_kk ?? '-' }} ({{ $profile?->kewarganegaraan ?? '-' }})</span>
                    </div>
                    <div>
                        <span class="text-ink-muted block mb-0.5">Status PTKP / Gol. Darah</span>
                        <span class="font-mono font-medium text-ink">{{ $profile?->status_ptkp ?? '-' }} / {{ $profile?->golongan_darah ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-ink-muted block mb-0.5">Tinggi / Berat / Agama</span>
                        <span class="font-medium text-ink">{{ $profile?->tinggi_badan ?? '-' }} cm / {{ $profile?->berat_badan ?? '-' }} kg / {{ $profile?->agama ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-ink-muted block mb-0.5">Tujuan Perusahaan</span>
                        <span class="font-semibold text-accent-text">{{ $profile?->tujuan_perusahaan ?? '-' }}</span>
                    </div>
                    <div class="sm:col-span-2">
                        <span class="text-ink-muted block mb-0.5">Alamat KTP ({{ $profile?->kota_ktp ?? '-' }}, {{ $profile?->provinsi_ktp ?? '-' }})</span>
                        <span class="font-medium text-ink">{{ $profile?->alamat_ktp ?? '-' }}</span>
                    </div>
                    <div class="sm:col-span-2">
                        <span class="text-ink-muted block mb-0.5">Orang Tua &amp; Kontak Keluarga Darurat</span>
                        <span class="font-medium text-ink block">Ibu: {{ $profile?->nama_ibu ?? '-' }} ({{ $profile?->pekerjaan_ibu ?? '-' }}) · Ayah: {{ $profile?->nama_ayah ?? '-' }} ({{ $profile?->pekerjaan_ayah ?? '-' }})</span>
                        <span class="text-ink-secondary">Darurat: {{ $profile?->nama_keluarga_darurat ?? '-' }} ({{ $profile?->hubungan_keluarga ?? '-' }}) - {{ $profile?->no_telepon_keluarga ?? '-' }}</span>
                    </div>
                    <div class="sm:col-span-2">
                        <span class="text-ink-muted block mb-0.5">Pendidikan Terakhir</span>
                        <span class="font-medium text-ink block">
                            {{ $profile?->pendidikan_terakhir ?? '-' }} — {{ $profile?->nama_sekolah ?? $profile?->universitas ?? $profile?->sekolah_sma ?? '-' }}
                        </span>
                        <span class="text-ink-secondary">
                            Jurusan: {{ $profile?->jurusan ?? $profile?->jurusan_sma ?? '-' }} · Tahun Lulus: {{ $profile?->tahun_lulus ?? '-' }}
                        </span>
                        @if(filled($profile?->sekolah_dasar) || filled($profile?->sekolah_smp))
                            <span class="text-[11px] text-ink-muted block mt-0.5">
                                Riwayat Lama — SD: {{ $profile?->sekolah_dasar ?? '-' }} · SMP: {{ $profile?->sekolah_smp ?? '-' }}
                            </span>
                        @endif
                    </div>
                    <div>
                        <span class="text-ink-muted block mb-0.5">No. NPWP (Opsional)</span>
                        <span class="font-mono text-ink">{{ $profile?->no_npwp ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-ink-muted block mb-0.5">Vaksin 1 (Opsional)</span>
                        <span class="text-ink">{{ $profile?->jenis_vaksin_1 ? $profile->jenis_vaksin_1 . ' (' . ($profile->tanggal_vaksin_1?->format('d M Y') ?? '-') . ')' : '-' }}</span>
                    </div>
                    <div class="sm:col-span-2 lg:col-span-4 pt-3 border-t border-rule-subtle flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <span class="text-ink-muted block mb-0.5">Berkas Pelamaran Terpadu (1 PDF: Surat Lamaran, Ijazah, KTP, KK, SKCK, Sertifikat, Pas Foto, Paklaring)</span>
                            @if($profile?->berkas_lamaran_path)
                                <span class="font-mono text-ink font-medium">
                                    {{ $profile->berkas_lamaran_nama ?: 'berkas-pelamaran.pdf' }}
                                    @if($profile->berkas_lamaran_uploaded_at)
                                        · Diunggah {{ $profile->berkas_lamaran_uploaded_at->format('d M Y, H:i') }}
                                    @endif
                                </span>
                            @else
                                <span class="text-ink-muted">Belum diunggah oleh peserta</span>
                            @endif
                        </div>
                        @if($profile?->berkas_lamaran_path)
                            <div class="flex items-center gap-2 shrink-0">
                                <a href="{{ route('trainer.members.berkas-lamaran', $member->id) }}" target="_blank" rel="noopener noreferrer" class="min-h-[38px] px-3.5 py-1.5 swiss-btn-secondary text-xs inline-flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[15px] text-accent-text" aria-hidden="true">visibility</span>
                                    <span>Lihat PDF</span>
                                </a>
                                <a href="{{ route('trainer.members.berkas-lamaran', ['member' => $member->id, 'download' => 1]) }}" class="min-h-[38px] px-3.5 py-1.5 swiss-btn-secondary text-xs inline-flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">download</span>
                                    <span>Unduh</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2 -->
        <div x-show="activeTab === 'pelatihan'" style="display: none;" class="swiss-panel p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead>
                        <tr class="border-b border-rule text-xs font-semibold text-ink-muted">
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4">Materi Pelatihan</th>
                            <th class="py-3 px-4">Kehadiran</th>
                            <th class="py-3 px-4">Nilai</th>
                            <th class="py-3 px-4">Catatan Evaluasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rule-subtle">
                        @forelse($member->attendances as $att)
                            <tr>
                                <td class="py-3 px-4 whitespace-nowrap font-mono tabular-nums text-xs">{{ $att->training->tanggal->format('d M Y') }}</td>
                                <td class="py-3 px-4 font-semibold text-ink">
                                    <span class="font-mono text-[11px] font-bold px-2 py-0.5 rounded bg-accent-subtle text-accent-text border border-accent/25 mr-1.5">{{ $att->training->display_code }}</span>
                                    <span>{{ $att->training->judul }}</span>
                                </td>
                                <td class="py-3 px-4"><x-badge-status :status="$att->status_kehadiran" /></td>
                                <td class="py-3 px-4 font-mono font-semibold tabular-nums">{{ $att->nilai ? $att->nilai . '/100' : '-' }}</td>
                                <td class="py-3 px-4 text-xs text-ink-secondary space-y-1">
                                    <span>{{ $att->catatan ?? '-' }}</span>
                                    @if($att->status_kehadiran === 'reschedule')
                                        <span class="block text-status-warning font-medium">
                                            Pengajuan Reschedule{{ $att->reschedule_reason ? ': ' . $att->reschedule_reason : '' }} (menunggu dihubungi kembali oleh Trainer)
                                        </span>
                                    @elseif($att->status_kehadiran === 'ditolak' && $att->rejection_reason)
                                        <span class="block text-status-danger font-medium">
                                            Penolakan Pelatihan: {{ $att->rejection_reason }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-6 text-center text-ink-muted">Belum ada rekaman kehadiran pelatihan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 3 -->
        <div x-show="activeTab === 'interview'" style="display: none;" class="swiss-panel p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead>
                        <tr class="border-b border-rule text-xs font-semibold text-ink-muted">
                            <th class="py-3 px-4">Perusahaan</th>
                            <th class="py-3 px-4">Posisi</th>
                            <th class="py-3 px-4">Waktu</th>
                            <th class="py-3 px-4">Konfirmasi</th>
                            <th class="py-3 px-4">Hasil</th>
                            <th class="py-3 px-4">Feedback</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rule-subtle">
                        @forelse($member->interviews as $inv)
                            <tr>
                                <td class="py-3 px-4 font-semibold text-ink">{{ $inv->perusahaan }}</td>
                                <td class="py-3 px-4 text-accent-text font-medium">{{ $inv->posisi }}</td>
                                <td class="py-3 px-4 whitespace-nowrap font-mono tabular-nums text-xs">{{ $inv->tanggal->format('d M Y') }} {{ substr($inv->jam, 0, 5) }}</td>
                                <td class="py-3 px-4"><x-badge-status :status="$inv->confirmation?->status ?? 'menunggu'" /></td>
                                <td class="py-3 px-4"><x-badge-status :status="$inv->hasil" /></td>
                                <td class="py-3 px-4 text-xs text-ink-secondary">{{ $inv->feedback ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-6 text-center text-ink-muted">Belum ada agenda interview untuk member ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 4 -->
        <div x-show="activeTab === 'catatan'" style="display: none;" class="space-y-6">
            <div class="swiss-panel p-6">
                <h3 class="font-headline text-base font-bold text-ink pb-3 border-b border-rule-subtle mb-4">
                    Tambah Catatan Evaluasi Baru untuk {{ $member->name }}
                </h3>
                <form action="{{ route('trainer.members.add-note', $member->id) }}" method="POST" class="space-y-3">
                    @csrf
                    <label for="catatan_member" class="sr-only">Catatan evaluasi</label>
                    <textarea id="catatan_member" name="catatan" rows="3" required placeholder="Tuliskan catatan perkembangan teknis, soft skill, atau saran persiapan interview..." class="w-full swiss-input"></textarea>
                    <div class="flex justify-end">
                        <button type="submit" class="min-h-[40px] px-5 py-2 swiss-btn-primary text-xs">
                            Simpan Catatan ke Buku Saku
                        </button>
                    </div>
                </form>
            </div>

            <div class="space-y-3">
                @forelse($member->progressNotesAsMember as $note)
                    <div class="swiss-panel p-5 space-y-2">
                        <div class="flex items-center justify-between text-xs pb-2 border-b border-rule-subtle">
                            <span class="font-semibold text-ink">{{ $note->trainer->name }}</span>
                            <span class="font-mono text-xs tabular-nums text-ink-muted">{{ $note->created_at->format('d M Y H:i') }}</span>
                        </div>
                        <p class="text-sm text-ink-secondary leading-relaxed">
                            "{{ $note->catatan }}"
                        </p>
                    </div>
                @empty
                    <div class="text-center py-8 text-ink-muted text-xs">Belum ada catatan evaluasi untuk member ini.</div>
                @endforelse
            </div>
        </div>

        <!-- TAB 5: HASIL PSIKOTEST (KHUSUS INSTRUKTUR) -->
        <div x-show="activeTab === 'psikotest'" style="display: none;" class="space-y-6">
            <div class="swiss-panel p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="font-headline text-sm font-bold text-ink">Export Hasil Psikotest Member Ini</h3>
                    <p class="text-xs text-ink-muted mt-0.5">Pilih jenis hasil tes yang ingin diunduh untuk {{ $member->name }}.</p>
                </div>
                <form action="{{ route('trainer.export.psikotest') }}" method="POST" class="flex flex-wrap items-center gap-2">
                    @csrf
                    <input type="hidden" name="member_scope" value="single">
                    <input type="hidden" name="member_id" value="{{ $member->id }}">
                    <select name="test_type" aria-label="Pilih jenis psikotest untuk di-export" class="swiss-input py-2 px-3 text-xs w-auto min-w-[190px]">
                        <option value="both">Matematika Dasar &amp; Kraepelin</option>
                        <option value="matematika_dasar">Matematika Dasar Saja</option>
                        <option value="kraepelin">Tes Kraepelin Saja</option>
                        <option value="buta_warna">Tes Buta Warna Saja</option>
                    </select>
                    <select name="format" aria-label="Format file export" class="swiss-input py-2 px-3 text-xs w-auto">
                        <option value="xlsx">Excel (.xlsx)</option>
                        <option value="pdf">PDF (.pdf)</option>
                        <option value="csv">CSV (.csv)</option>
                    </select>
                    <button type="submit" class="min-h-[38px] px-4 py-2 swiss-btn-primary text-xs inline-flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">download</span>
                        <span>Unduh</span>
                    </button>
                </form>
            </div>

            @forelse($member->psikotestAttempts as $attempt)
                <div class="swiss-panel border-t-2 border-t-accent p-6 space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-rule-subtle">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                <span class="text-xs font-semibold uppercase tracking-wider text-accent-text">
                                    {{ match ($attempt->test_type) {
                                        'pauli' => 'Tes Pauli',
                                        'kraepelin' => 'Tes Kraepelin',
                                        'buta_warna' => 'Tes Buta Warna (Ishihara)',
                                        default => 'Tes Matematika Dasar',
                                    } }}
                                </span>
                                @if($attempt->status === 'submitted')
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-status-success-subtle text-status-success border border-status-success/25">Selesai Dikirim</span>
                                @elseif($attempt->status === 'expired')
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-status-warning-subtle text-status-warning border border-status-warning/25">Waktu Habis</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-accent-subtle text-accent-text border border-accent/25">Sedang Mengerjakan</span>
                                @endif
                            </div>
                            <h3 class="font-headline text-lg font-bold text-ink">
                                Hasil Evaluasi Jawaban Peserta
                            </h3>
                            <p class="font-mono text-xs text-ink-muted mt-0.5">
                                Mulai: {{ $attempt->started_at?->format('d M Y H:i:s') }}
                                @if($attempt->submitted_at)
                                    · Selesai: {{ $attempt->submitted_at->format('d M Y H:i:s') }}
                                @endif
                            </p>
                        </div>

                        <form action="{{ route('trainer.members.psikotest.reset', ['member' => $member->id, 'attempt' => $attempt->id]) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="min-h-[38px] px-4 py-2 swiss-btn-secondary text-xs font-semibold text-status-danger border-status-danger/30 hover:bg-status-danger-subtle inline-flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">restart_alt</span>
                                <span>Izinkan Tes Ulang</span>
                            </button>
                        </form>
                    </div>

                    @if(in_array($attempt->test_type, ['pauli', 'kraepelin']) && !empty($attempt->meta_json['lajur']))
                        @php
                            $meta = $attempt->meta_json;
                            $tabSwitchCount = (int) ($meta['tab_switch_count'] ?? 0);
                            $durationMinutes = max(1, ($attempt->duration_seconds ?? 750) / 60);
                        @endphp
                        <div class="space-y-6"
                             x-data="createTrainerKraepelinReport({
                                lajur: @js($meta['lajur']),
                                initialKode: @js($meta['kode'] ?? ['panker' => 3, 'janker' => 3, 'hanker' => 3, 'tianker' => 3]),
                                durationMinutes: {{ $durationMinutes }}
                             })">

                            <!-- Norma Pendidikan + Tab Switch Telemetry -->
                            <div class="p-4 rounded-xl bg-surface-subtle/70 border border-rule flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                                <div class="flex flex-wrap items-center gap-3">
                                    <label for="norm_preset_{{ $attempt->id }}" class="text-xs font-semibold text-ink-secondary">Norma Pendidikan:</label>
                                    <select id="norm_preset_{{ $attempt->id }}"
                                            x-model="selectedPreset"
                                            @change="applyPreset($event.target.value)"
                                            class="swiss-input py-1.5 px-3 text-xs">
                                        <template x-for="preset in presets" :key="preset.key">
                                            <option :value="preset.key" x-text="preset.label"></option>
                                        </template>
                                        <option value="custom">Kustom</option>
                                    </select>
                                    <div class="flex items-center gap-2 text-[11px] font-mono text-ink-muted">
                                        <label>P:<input type="number" min="1" max="8" x-model.number="kode.panker" @change="compute()" class="w-11 swiss-input py-1 px-1.5 text-center text-xs"></label>
                                        <label>J:<input type="number" min="1" max="5" x-model.number="kode.janker" @change="compute()" class="w-11 swiss-input py-1 px-1.5 text-center text-xs"></label>
                                        <label>H:<input type="number" min="1" max="7" x-model.number="kode.hanker" @change="compute()" class="w-11 swiss-input py-1 px-1.5 text-center text-xs"></label>
                                        <label>T:<input type="number" min="1" max="8" x-model.number="kode.tianker" @change="compute()" class="w-11 swiss-input py-1 px-1.5 text-center text-xs"></label>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 text-xs">
                                    @if($tabSwitchCount > 0)
                                        <span class="px-3 py-1 rounded-full bg-status-warning-subtle text-status-warning border border-status-warning/30 font-semibold">
                                            Perpindahan Tab: {{ $tabSwitchCount }}x tercatat
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full bg-status-success-subtle text-status-success border border-status-success/30 font-semibold">
                                            Fokus Penuh · 0x pindah tab
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- 4 Aspek Resmi + Kecepatan & Ketelitian -->
                            <template x-if="scoring">
                                <div class="space-y-6">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                                        <!-- Panker -->
                                        <div class="p-4 rounded-xl bg-surface-subtle/70 border border-rule-subtle space-y-2">
                                            <div class="flex items-center justify-between">
                                                <span class="text-xs font-bold text-ink">Panker <span class="font-normal text-ink-muted">(Speed)</span></span>
                                                <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full border"
                                                      :class="categoryBadgeClass(scoring.panker.kategori)"
                                                      x-text="scoring.panker.kategori"></span>
                                            </div>
                                            <span class="font-mono text-2xl font-bold text-ink tabular-nums block" x-text="scoring.panker.nilai.toFixed(2)"></span>
                                            <span class="text-[11px] text-ink-muted block" x-text="`Kecepatan: ${kecepatanPerMenit} soal/menit`"></span>
                                        </div>

                                        <!-- Janker -->
                                        <div class="p-4 rounded-xl bg-surface-subtle/70 border border-rule-subtle space-y-2">
                                            <div class="flex items-center justify-between">
                                                <span class="text-xs font-bold text-ink">Janker <span class="font-normal text-ink-muted">(Ritme)</span></span>
                                                <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full border"
                                                      :class="categoryBadgeClass(scoring.janker.kategori)"
                                                      x-text="scoring.janker.kategori"></span>
                                            </div>
                                            <span class="font-mono text-2xl font-bold text-ink tabular-nums block" x-text="scoring.janker.nilai.toFixed(2)"></span>
                                            <span class="text-[11px] text-ink-muted block">Simpangan rata-rata antar lajur</span>
                                        </div>

                                        <!-- Hanker -->
                                        <div class="p-4 rounded-xl bg-surface-subtle/70 border border-rule-subtle space-y-2">
                                            <div class="flex items-center justify-between">
                                                <span class="text-xs font-bold text-ink">Hanker <span class="font-normal text-ink-muted">(Ausdeur)</span></span>
                                                <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full border"
                                                      :class="categoryBadgeClass(scoring.hanker.kategori)"
                                                      x-text="scoring.hanker.kategori"></span>
                                            </div>
                                            <div class="flex items-baseline gap-2">
                                                <span class="font-mono text-2xl font-bold text-ink tabular-nums" x-text="scoring.hanker.nilai.toFixed(2)"></span>
                                                <span class="text-xs font-semibold text-accent-text" x-text="trendDirection"></span>
                                            </div>
                                            <span class="font-mono text-[11px] text-ink-muted block" x-text="`y(0)=${yZero.toFixed(2)} · y(${recap.y.length})=${yEnd.toFixed(2)}`"></span>
                                        </div>

                                        <!-- Tianker -->
                                        <div class="p-4 rounded-xl bg-surface-subtle/70 border border-rule-subtle space-y-2">
                                            <div class="flex items-center justify-between">
                                                <span class="text-xs font-bold text-ink">Tianker <span class="font-normal text-ink-muted">(Error)</span></span>
                                                <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full border"
                                                      :class="categoryBadgeClass(scoring.tianker.kategori)"
                                                      x-text="scoring.tianker.kategori"></span>
                                            </div>
                                            <span class="font-mono text-2xl font-bold text-ink tabular-nums block" x-text="scoring.tianker.nilai"></span>
                                            <span class="text-[11px] text-ink-muted block" x-text="`Salah: ${recap.salah} · Lewat: ${recap.terlewat} · Ketelitian: ${ketelitianPersen}%`"></span>
                                        </div>
                                    </div>

                                    <!-- Summary Strip Error & Accuracy -->
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                                        <div class="p-3 rounded-xl bg-surface-subtle/50 border border-rule-subtle">
                                            <span class="text-ink-muted block">Total Dikerjakan</span>
                                            <span class="font-mono text-base font-bold text-ink tabular-nums" x-text="totalDikerjakan"></span>
                                        </div>
                                        <div class="p-3 rounded-xl bg-surface-subtle/50 border border-rule-subtle">
                                            <span class="text-ink-muted block">Jawaban Benar</span>
                                            <span class="font-mono text-base font-bold text-status-success tabular-nums" x-text="recap.benar"></span>
                                        </div>
                                        <div class="p-3 rounded-xl bg-surface-subtle/50 border border-rule-subtle">
                                            <span class="text-ink-muted block">Sum of Error (Salah)</span>
                                            <span class="font-mono text-base font-bold text-status-danger tabular-nums" x-text="recap.salah"></span>
                                        </div>
                                        <div class="p-3 rounded-xl bg-surface-subtle/50 border border-rule-subtle">
                                            <span class="text-ink-muted block">Sum of Skipeds (Lewat)</span>
                                            <span class="font-mono text-base font-bold text-status-warning tabular-nums" x-text="recap.terlewat"></span>
                                        </div>
                                    </div>

                                    <!-- Interactive SVG Chart: y per lajur + Garis Regresi a + bx -->
                                    <div class="p-5 rounded-2xl bg-surface-subtle/50 border border-rule space-y-4">
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                            <div>
                                                <h4 class="font-headline text-sm font-bold text-ink">Grafik Hasil Tes Kraepelin (y per Lajur &amp; Garis Regresi)</h4>
                                                <p class="font-mono text-[11px] text-ink-muted" x-text="`Regresi linier: y = ${scoring.regresi.a.toFixed(2)} + (${scoring.regresi.b.toFixed(4)})x`"></p>
                                            </div>
                                            <div class="flex items-center gap-4 text-[11px]">
                                                <span class="inline-flex items-center gap-1.5 text-ink-secondary">
                                                    <span class="w-3 h-0.5 bg-accent inline-block"></span> Nilai y (diisi per lajur)
                                                </span>
                                                <span class="inline-flex items-center gap-1.5 text-ink-secondary">
                                                    <span class="w-3 h-0.5 bg-status-success border-b border-dashed inline-block"></span> Garis Regresi (a + bx)
                                                </span>
                                            </div>
                                        </div>

                                        <div class="w-full overflow-x-auto" x-html="svgChartMarkup"></div>
                                        <p class="text-[11px] text-ink-muted">Arahkan kursor ke titik lajur untuk melihat nilai y aktual dan nilai garis regresi.</p>
                                    </div>

                                    <!-- Compact 50-column Table (x & y) -->
                                    <div class="overflow-x-auto border border-rule-subtle rounded-xl">
                                        <table class="w-full text-center text-[11px] font-mono tabular-nums">
                                            <thead>
                                                <tr class="bg-surface-subtle/70 border-b border-rule text-ink-muted">
                                                    <th class="py-2 px-3 text-left font-sans font-semibold">Lajur (x)</th>
                                                    <template x-for="(_, idx) in recap.y" :key="'thx-' + idx">
                                                        <th class="py-2 px-1.5" x-text="idx + 1"></th>
                                                    </template>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="py-2 px-3 text-left font-sans font-semibold text-ink">Nilai (y)</td>
                                                    <template x-for="(val, idx) in recap.y" :key="'tdy-' + idx">
                                                        <td class="py-2 px-1.5 font-bold text-ink" x-text="val"></td>
                                                    </template>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </template>
                        </div>
                    @elseif($attempt->test_type === 'buta_warna')
                        <x-psikotest.buta-warna-report :attempt="$attempt" />
                    @else
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="p-4 rounded-xl bg-surface-subtle/70 border border-rule-subtle">
                            <span class="text-[11px] text-ink-muted block">Skor Akhir</span>
                            <span class="font-mono text-2xl font-bold text-accent-text tabular-nums mt-1 block">{{ number_format($attempt->score_percentage, 0) }}%</span>
                        </div>
                        <div class="p-4 rounded-xl bg-surface-subtle/70 border border-rule-subtle">
                            <span class="text-[11px] text-ink-muted block">Jawaban Benar</span>
                            <span class="font-mono text-2xl font-bold text-status-success tabular-nums mt-1 block">{{ $attempt->correct_count }}</span>
                        </div>
                        <div class="p-4 rounded-xl bg-surface-subtle/70 border border-rule-subtle">
                            <span class="text-[11px] text-ink-muted block">Jawaban Salah</span>
                            <span class="font-mono text-2xl font-bold text-status-danger tabular-nums mt-1 block">{{ $attempt->wrong_count }}</span>
                        </div>
                        <div class="p-4 rounded-xl bg-surface-subtle/70 border border-rule-subtle">
                            <span class="text-[11px] text-ink-muted block">Tidak Dijawab</span>
                            <span class="font-mono text-2xl font-bold text-ink-muted tabular-nums mt-1 block">{{ $attempt->unanswered_count }}</span>
                        </div>
                    </div>

                    <div class="overflow-x-auto border border-rule-subtle rounded-xl">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="border-b border-rule bg-surface-subtle/70 text-ink-muted font-semibold">
                                    <th class="py-3 px-4">#</th>
                                    <th class="py-3 px-3">Bank</th>
                                    <th class="py-3 px-4">Pertanyaan</th>
                                    <th class="py-3 px-4">Jawaban Member</th>
                                    <th class="py-3 px-4">Kunci Benar</th>
                                    <th class="py-3 px-4 text-right">Penilaian Sistem</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-rule-subtle">
                                @foreach($attempt->answers as $ans)
                                    <tr class="hover:bg-surface-subtle/50">
                                        <td class="py-3 px-4 font-mono font-bold text-ink">{{ $ans->question_order }}</td>
                                        <td class="py-3 px-3 font-mono text-[11px] text-ink-muted whitespace-nowrap">
                                            #{{ $ans->question_number }} ({{ $ans->question_group }})
                                        </td>
                                        <td class="py-3 px-4 text-ink font-medium">{{ $ans->question_text }}</td>
                                        <td class="py-3 px-4 font-mono font-semibold {{ $ans->member_answer !== null ? 'text-ink' : 'text-ink-muted italic' }}">
                                            {{ $ans->member_answer ?? 'Kosong' }}
                                        </td>
                                        <td class="py-3 px-4 font-mono font-semibold text-status-success">
                                            {{ $ans->expected_display }}
                                        </td>
                                        <td class="py-3 px-4 text-right whitespace-nowrap">
                                            @if($ans->is_correct === true)
                                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-status-success-subtle text-status-success border border-status-success/25">
                                                    Benar
                                                </span>
                                            @elseif($ans->is_correct === false)
                                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-status-danger-subtle text-status-danger border border-status-danger/25">
                                                    Salah
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-surface-subtle text-ink-muted border border-rule">
                                                    Tidak Dijawab
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            @empty
                <div class="swiss-panel p-8 text-center text-xs text-ink-muted">
                    Member ini belum mengerjakan Psikotest.
                </div>
            @endforelse
        </div>

        <!-- Delete Member Confirmation Modal -->
        <div x-show="showDeleteModal"
             style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
             role="dialog"
             aria-modal="true"
             aria-labelledby="detail-delete-modal-title">
            <div @click.outside="showDeleteModal = false"
                 class="swiss-panel border-t-2 border-t-red-500 w-full max-w-lg p-6 sm:p-7 space-y-5">
                <div class="flex items-start justify-between gap-4 pb-4 border-b border-rule-subtle">
                    <div>
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-red-400 block">Konfirmasi Penghapusan Member</span>
                        <h2 id="detail-delete-modal-title" class="font-headline text-xl font-bold text-ink mt-0.5">
                            Hapus Akun Peserta?
                        </h2>
                    </div>
                    <button type="button" @click="showDeleteModal = false" class="p-1.5 rounded-lg text-ink-muted hover:text-ink hover:bg-surface-subtle transition-colors" aria-label="Tutup modal hapus">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>

                <div class="p-3.5 rounded-lg border border-red-500/30 bg-red-500/10 text-xs space-y-1">
                    <p class="font-semibold text-ink">{{ $member->name }}</p>
                    <p class="font-mono text-ink-secondary">{{ $member->email }}</p>
                    <p class="text-red-300 pt-1">
                        Akun peserta beserta profil, absensi, dan berkas lamaran akan dihapus permanen. Data snapshot, waktu penghapusan, nama instruktur, dan alamat IP Anda akan otomatis disimpan di Riwayat Penghapusan Member.
                    </p>
                </div>

                <form action="{{ route('trainer.members.destroy', $member->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('DELETE')
                    <div>
                        <label for="detail_delete_alasan" class="block text-xs font-semibold text-ink mb-1.5">Alasan Penghapusan (Opsional)</label>
                        <textarea id="detail_delete_alasan"
                                  name="alasan"
                                  rows="3"
                                  maxlength="500"
                                  placeholder="Contoh: Mengundurkan diri sebelum penempatan atau duplikat akun..."
                                  class="w-full swiss-input text-xs"></textarea>
                    </div>
                    <div class="pt-3 border-t border-rule-subtle flex items-center justify-end gap-3">
                        <button type="button" @click="showDeleteModal = false" class="min-h-[42px] px-4 py-2 swiss-btn-secondary text-xs">
                            Batal
                        </button>
                        <button type="submit" class="min-h-[42px] px-5 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-semibold inline-flex items-center gap-2 transition-colors">
                            <span class="material-symbols-outlined text-[17px]" aria-hidden="true">delete_forever</span>
                            <span>Hapus Permanen</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
