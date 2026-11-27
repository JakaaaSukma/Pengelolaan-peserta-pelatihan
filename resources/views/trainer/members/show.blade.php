<x-layouts.app title="Detail Member - {{ $member->name }}">
    <div class="space-y-8" x-data="{ activeTab: 'profil' }">
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 font-mono text-[11px] uppercase tracking-wider text-ink-muted">
            <a href="{{ route('trainer.members.index') }}" class="swiss-link hover:text-ink flex items-center gap-1">
                <span class="material-symbols-outlined text-[15px]">arrow_back</span>
                <span>Daftar Member</span>
            </a>
            <span>/</span>
            <span class="text-ink font-semibold">{{ $member->name }}</span>
        </div>

        @php
            $profile = $member->profile;
            $pct = $profile ? $profile->progress_percentage : 16;
        @endphp

        <!-- Member Header Panel -->
        <div class="swiss-panel border-t-2 border-t-accent p-6 md:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="flex items-start sm:items-center gap-5">
                <img src="{{ $member->avatar_url }}" alt="{{ $member->name }}" class="w-16 h-16 md:w-20 md:h-20 rounded-none object-cover border border-rule-strong shrink-0">
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-swiss-h1 md:text-swiss-display text-ink">
                            {{ $member->name }}
                        </h1>
                        <span class="font-mono text-[10px] uppercase tracking-wider font-semibold px-2 py-0.5 rounded-none border border-accent/30 bg-accent-subtle text-accent-text">
                            {{ str_replace('_', ' ', $profile?->tahap_saat_ini ?? 'pendaftaran') }}
                        </span>
                    </div>
                    <p class="font-mono text-xs text-ink-secondary tabular-nums">
                        {{ $member->email }} &bull; {{ $profile?->no_hp ?? '—' }} &bull; NIK: {{ $profile?->nik ?? '—' }}
                    </p>
                    <p class="text-xs text-ink-muted">
                        {{ $profile?->pendidikan_terakhir ?? '—' }} ({{ $profile?->jurusan ?? '—' }})
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                @if($profile?->cv_path)
                    <a href="{{ asset('storage/' . $profile->cv_path) }}" target="_blank" class="px-4 py-2 swiss-btn-secondary text-xs flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px] text-accent-text">picture_as_pdf</span>
                        <span>Download CV</span>
                    </a>
                @else
                    <span class="px-3 py-1.5 rounded-none border border-rule bg-surface-subtle font-mono text-[11px] text-ink-muted">CV Belum Diunggah</span>
                @endif

                <x-badge-status :status="$member->latestPlacement?->status ?? 'proses'" />
            </div>
        </div>

        <!-- Timeline + Stage Updater -->
        <div class="swiss-panel p-6 md:p-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-4 border-b border-rule-subtle">
                <div>
                    <span class="font-mono text-[10px] font-semibold uppercase tracking-widest text-ink-muted block mb-1">01 // Progres Pipeline</span>
                    <h2 class="text-swiss-h1 text-ink">Tahap Perjalanan Member</h2>
                    <p class="font-mono text-xs text-ink-secondary tabular-nums mt-0.5">Kemajuan: {{ $pct }}%</p>
                </div>

                <form action="{{ route('trainer.members.update-stage', $member->id) }}" method="POST" class="flex items-center gap-2">
                    @csrf
                    <label for="tahap" class="font-mono text-[11px] uppercase tracking-wider font-semibold text-ink-secondary whitespace-nowrap">Ubah Tahap:</label>
                    <select name="tahap" id="tahap" class="swiss-input py-1.5 px-3 text-xs">
                        @foreach($stages as $key => $st)
                            <option value="{{ $key }}" {{ ($profile?->tahap_saat_ini ?? 'pendaftaran') == $key ? 'selected' : '' }}>
                                {{ $st['order'] }}. {{ $st['label'] }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-4 py-1.5 swiss-btn-primary text-xs">
                        Simpan
                    </button>
                </form>
            </div>

            <x-progress-timeline :stages="$timelineStages" :currentStage="$profile?->tahap_saat_ini" />
        </div>

        <!-- Placement Update Quick Panel -->
        <div class="swiss-panel p-6">
            <h3 class="text-swiss-h3 text-ink pb-3 border-b border-rule-subtle mb-4 flex items-center justify-between">
                <span>Pencatatan Penempatan Kerja Mitra</span>
                <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted">02 // Penyaluran</span>
            </h3>

            <form action="{{ route('trainer.members.update-placement', $member->id) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                @csrf
                <div class="lg:col-span-2">
                    <label class="block font-mono text-[10px] uppercase tracking-wider font-semibold text-ink-muted mb-1">Perusahaan Mitra</label>
                    <input type="text" name="perusahaan" required value="{{ old('perusahaan', $member->latestPlacement?->perusahaan) }}" placeholder="Nama PT / Instansi" class="w-full swiss-input text-xs">
                </div>
                <div>
                    <label class="block font-mono text-[10px] uppercase tracking-wider font-semibold text-ink-muted mb-1">Posisi / Jabatan</label>
                    <input type="text" name="posisi" required value="{{ old('posisi', $member->latestPlacement?->posisi) }}" placeholder="Contoh: Web Developer" class="w-full swiss-input text-xs">
                </div>
                <div>
                    <label class="block font-mono text-[10px] uppercase tracking-wider font-semibold text-ink-muted mb-1">Status</label>
                    <select name="status" required class="w-full swiss-input text-xs">
                        <option value="proses" {{ ($member->latestPlacement?->status ?? '') == 'proses' ? 'selected' : '' }}>Masih Proses</option>
                        <option value="ditempatkan" {{ ($member->latestPlacement?->status ?? '') == 'ditempatkan' ? 'selected' : '' }}>Resmi Ditempatkan</option>
                        <option value="selesai" {{ ($member->latestPlacement?->status ?? '') == 'selesai' ? 'selected' : '' }}>Kontrak Selesai</option>
                        <option value="batal" {{ ($member->latestPlacement?->status ?? '') == 'batal' ? 'selected' : '' }}>Batal</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full py-2.5 px-4 swiss-btn-primary text-xs">
                        Simpan Penempatan
                    </button>
                </div>
            </form>
        </div>

        <!-- Detail Tabs Navigation -->
        <div class="flex items-center gap-1 border-b border-rule overflow-x-auto">
            <button @click="activeTab = 'profil'"
                    :class="activeTab === 'profil' ? 'border-accent text-ink font-semibold' : 'border-transparent text-ink-muted hover:text-ink'"
                    class="px-4 py-2.5 text-xs font-medium border-b-2 whitespace-nowrap transition-colors duration-120">
                Biodata & Kompetensi
            </button>
            <button @click="activeTab = 'pelatihan'"
                    :class="activeTab === 'pelatihan' ? 'border-accent text-ink font-semibold' : 'border-transparent text-ink-muted hover:text-ink'"
                    class="px-4 py-2.5 text-xs font-medium border-b-2 whitespace-nowrap font-mono tabular-nums transition-colors duration-120">
                Pelatihan ({{ $member->attendances->count() }})
            </button>
            <button @click="activeTab = 'interview'"
                    :class="activeTab === 'interview' ? 'border-accent text-ink font-semibold' : 'border-transparent text-ink-muted hover:text-ink'"
                    class="px-4 py-2.5 text-xs font-medium border-b-2 whitespace-nowrap font-mono tabular-nums transition-colors duration-120">
                Interview ({{ $member->interviews->count() }})
            </button>
            <button @click="activeTab = 'catatan'"
                    :class="activeTab === 'catatan' ? 'border-accent text-ink font-semibold' : 'border-transparent text-ink-muted hover:text-ink'"
                    class="px-4 py-2.5 text-xs font-medium border-b-2 whitespace-nowrap font-mono tabular-nums transition-colors duration-120">
                Catatan ({{ $member->progressNotesAsMember->count() }})
            </button>
        </div>

        <!-- TAB 1: BIODATA & KOMPETENSI -->
        <div x-show="activeTab === 'profil'" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="swiss-panel p-6 space-y-4">
                <h3 class="text-swiss-h3 text-ink border-b border-rule-subtle pb-2.5">
                    Data Pribadi & Kontak
                </h3>
                <div class="grid grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted block mb-0.5">Tempat, Tgl Lahir</span>
                        <span class="font-medium text-ink">{{ $profile?->tempat_lahir ?? '—' }}, {{ $profile?->tanggal_lahir?->format('d M Y') ?? '—' }}</span>
                    </div>
                    <div>
                        <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted block mb-0.5">Jenis Kelamin</span>
                        <span class="font-medium text-ink">{{ $profile?->jenis_kelamin === 'L' ? 'Laki-laki' : ($profile?->jenis_kelamin === 'P' ? 'Perempuan' : '—') }}</span>
                    </div>
                    <div>
                        <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted block mb-0.5">Status Pernikahan</span>
                        <span class="font-medium text-ink">{{ $profile?->status_pernikahan ?? '—' }}</span>
                    </div>
                    <div>
                        <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted block mb-0.5">Ekspektasi Gaji</span>
                        <span class="font-mono font-medium tabular-nums text-ink">{{ $profile?->ekspektasi_gaji ?? '—' }}</span>
                    </div>
                    <div class="col-span-2 pt-2 border-t border-rule-subtle">
                        <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted block mb-0.5">Alamat Domisili</span>
                        <span class="font-medium text-ink">{{ $profile?->alamat ?? '—' }}</span>
                    </div>
                </div>
            </div>

            <div class="swiss-panel p-6 space-y-4">
                <h3 class="text-swiss-h3 text-ink border-b border-rule-subtle pb-2.5">
                    Keahlian & Minat Karir
                </h3>
                <div class="space-y-4 text-xs">
                    <div>
                        <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted block mb-0.5">Bidang & Lokasi Minat</span>
                        <span class="font-medium text-ink">{{ $profile?->bidang_minat ?? '—' }} ({{ $profile?->lokasi_minat ?? '—' }})</span>
                    </div>
                    <div>
                        <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted block mb-1.5">Keahlian (Skills)</span>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach(explode(',', (string)$profile?->skill) as $sk)
                                @if(trim($sk))
                                    <span class="px-2 py-0.5 rounded-none bg-surface-subtle border border-rule font-mono text-[11px] text-ink">
                                        {{ trim($sk) }}
                                    </span>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted block mb-0.5">Sertifikat</span>
                        <span class="font-medium text-ink">{{ $profile?->sertifikat ?? '—' }}</span>
                    </div>
                    <div class="pt-2 border-t border-rule-subtle">
                        <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted block mb-0.5">Pengalaman Kerja</span>
                        <p class="text-ink-secondary leading-relaxed">{{ $profile?->pengalaman_kerja ?? 'Fresh graduate / Belum ada pengalaman.' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: RIWAYAT PELATIHAN -->
        <div x-show="activeTab === 'pelatihan'" style="display: none;" class="swiss-panel p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead>
                        <tr class="border-b border-rule font-mono text-[11px] uppercase tracking-wider text-ink-muted">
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
                                <td class="py-3 px-4 font-semibold text-ink">{{ $att->training->judul }}</td>
                                <td class="py-3 px-4"><x-badge-status :status="$att->status_kehadiran" /></td>
                                <td class="py-3 px-4 font-mono font-semibold tabular-nums">{{ $att->nilai ? $att->nilai . '/100' : '—' }}</td>
                                <td class="py-3 px-4 text-xs text-ink-secondary">{{ $att->catatan ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-6 text-center text-ink-muted">Belum ada rekaman kehadiran pelatihan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 3: RIWAYAT INTERVIEW -->
        <div x-show="activeTab === 'interview'" style="display: none;" class="swiss-panel p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead>
                        <tr class="border-b border-rule font-mono text-[11px] uppercase tracking-wider text-ink-muted">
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
                                <td class="py-3 px-4 text-xs text-ink-secondary">{{ $inv->feedback ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-6 text-center text-ink-muted">Belum ada agenda interview untuk member ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 4: CATATAN PERKEMBANGAN -->
        <div x-show="activeTab === 'catatan'" style="display: none;" class="space-y-6">
            <div class="swiss-panel p-6">
                <h3 class="text-swiss-h3 text-ink pb-3 border-b border-rule-subtle mb-4">
                    Tambah Catatan Evaluasi Baru untuk {{ $member->name }}
                </h3>
                <form action="{{ route('trainer.members.add-note', $member->id) }}" method="POST" class="space-y-3">
                    @csrf
                    <textarea name="catatan" rows="3" required placeholder="Tuliskan catatan perkembangan teknis, soft skill, atau saran persiapan interview..." class="w-full swiss-input"></textarea>
                    <div class="flex justify-end">
                        <button type="submit" class="px-5 py-2 swiss-btn-primary text-xs">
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
                            <span class="font-mono text-[11px] tabular-nums text-ink-muted">{{ $note->created_at->format('d M Y H:i') }}</span>
                        </div>
                        <p class="text-swiss-body text-ink-secondary">
                            "{{ $note->catatan }}"
                        </p>
                    </div>
                @empty
                    <div class="text-center py-8 text-ink-muted text-xs">Belum ada catatan evaluasi untuk member ini.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.app>
