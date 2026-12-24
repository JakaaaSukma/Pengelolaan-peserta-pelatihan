<x-layouts.app title="Daftar Member">
    @php
        $pageMemberIds = $members->pluck('id')->values()->all();
        $exportCatalog = $exportMembersList->map(fn ($u) => [
            'id' => $u->id,
            'name' => $u->name,
            'email' => $u->email,
            'tahap' => str_replace('_', ' ', $u->profile?->tahap_saat_ini ?? 'pendaftaran'),
            'jurusan' => $u->profile?->jurusan ?? '-',
        ])->values()->all();
    @endphp

    <div class="space-y-8"
         x-data="{
            selectedIds: @js(array_map('intval', old('member_ids', []))),
            pageIds: @js($pageMemberIds),
            allMembers: @js($exportCatalog),
            showExportModal: {{ $errors->hasAny(['export_members', 'export_psikotest', 'member_id']) || ($errors->has('member_ids') && !$errors->hasAny(['tahap', 'perusahaan', 'posisi', 'status', 'bulk_action'])) || request()->boolean('export') ? 'true' : 'false' }},
            exportTab: '{{ $errors->hasAny(['export_psikotest', 'member_id']) ? 'psikotest' : 'members' }}',
            showBulkModal: {{ $errors->hasAny(['bulk_action', 'tahap', 'perusahaan', 'posisi', 'status']) ? 'true' : 'false' }},
            bulkTab: '{{ $errors->hasAny(['perusahaan', 'posisi', 'status']) ? 'placement' : 'stage' }}',
            bulkTahap: '{{ old('tahap', 'pelatihan') }}',
            bulkPerusahaan: '{{ old('perusahaan', '') }}',
            bulkPosisi: '{{ old('posisi', '') }}',
            bulkTanggalMulai: '{{ old('tanggal_mulai', '') }}',
            bulkStatus: '{{ old('status', 'ditempatkan') }}',
            memberExportScope: '{{ old('scope', 'all') }}',
            memberExportFormat: '{{ old('format', 'xlsx') }}',
            psikoTestType: '{{ old('test_type', 'both') }}',
            psikoMemberScope: '{{ old('member_scope', 'all') }}',
            psikoSingleId: '{{ old('member_id', $exportCatalog[0]['id'] ?? '') }}',
            psikoFormat: '{{ old('format', 'xlsx') }}',
            memberSearchQuery: '',
            get filteredChecklist() {
                const q = this.memberSearchQuery.trim().toLowerCase();
                if (!q) return this.allMembers;
                return this.allMembers.filter((m) =>
                    m.name.toLowerCase().includes(q) ||
                    m.email.toLowerCase().includes(q) ||
                    m.jurusan.toLowerCase().includes(q)
                );
            },
            get isAllPageSelected() {
                return this.pageIds.length > 0 && this.pageIds.every((id) => this.selectedIds.includes(id));
            },
            toggleAllPage(checked) {
                if (checked) {
                    const merged = new Set([...this.selectedIds, ...this.pageIds]);
                    this.selectedIds = Array.from(merged);
                } else {
                    this.selectedIds = this.selectedIds.filter((id) => !this.pageIds.includes(id));
                }
            },
            toggleMember(id) {
                if (this.selectedIds.includes(id)) {
                    this.selectedIds = this.selectedIds.filter((item) => item !== id);
                } else {
                    this.selectedIds = [...this.selectedIds, id];
                }
            },
            selectAllMembers() {
                this.selectedIds = this.allMembers.map((m) => m.id);
            },
            clearSelectedMembers() {
                this.selectedIds = [];
            },
            openExport(tab = 'members', scope = null) {
                this.exportTab = tab;
                if (scope) {
                    if (tab === 'members') this.memberExportScope = scope;
                    if (tab === 'psikotest') this.psikoMemberScope = scope;
                }
                this.showExportModal = true;
            },
            openBulkModal(tab = 'stage') {
                this.bulkTab = tab;
                this.showBulkModal = true;
            },
            openFilterMenu: null,
            selectedFilters: {
                code_reff: @js($filters['code_reff'] ?? []),
                pendidikan: @js($filters['pendidikan'] ?? []),
                tahap: @js($filters['tahap'] ?? []),
                progres: @js($filters['progres'] ?? []),
                penempatan: @js($filters['penempatan'] ?? [])
            },
            toggleFilterMenu(name) {
                this.openFilterMenu = this.openFilterMenu === name ? null : name;
            },
            toggleFilterValue(group, value) {
                const list = this.selectedFilters[group] || [];
                if (list.includes(value)) {
                    this.selectedFilters[group] = list.filter((v) => v !== value);
                } else {
                    this.selectedFilters[group] = [...list, value];
                }
            },
            clearFilterGroup(group) {
                this.selectedFilters[group] = [];
            },
            showDeleteModal: false,
            deleteTarget: { id: null, name: '', email: '', alasan: '' },
            openDeleteModal(member) {
                this.deleteTarget = {
                    id: member.id,
                    name: member.name,
                    email: member.email,
                    alasan: ''
                };
                this.showDeleteModal = true;
            }
         }"
         @keydown.escape.window="showExportModal = false; showBulkModal = false; showDeleteModal = false; openFilterMenu = null">

        <div class="pb-6 border-b border-rule-subtle flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block mb-1.5">
                    Basis Data Kandidat
                </span>
                <h1 class="font-headline text-2xl sm:text-3xl font-bold tracking-tight text-ink">
                    Daftar Member &amp; Monitoring
                </h1>
                <p class="text-sm text-ink-secondary mt-1.5 max-w-[65ch]">
                    Cari, filter berdasarkan tahapan karir, dan ekspor profil peserta maupun hasil psikotest dengan pilihan fleksibel.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <button type="button"
                        @click="openBulkModal('stage')"
                        data-testid="open-bulk-modal"
                        class="min-h-[44px] px-4 py-2.5 swiss-btn-secondary text-xs font-semibold inline-flex items-center gap-2">
                    <span class="material-symbols-outlined text-[17px] text-accent-text" aria-hidden="true">checklist</span>
                    <span>Aksi Massal</span>
                </button>
                <button type="button"
                        @click="openExport('members')"
                        data-testid="open-export-modal"
                        class="min-h-[44px] px-4 py-2.5 swiss-btn-primary text-xs font-semibold inline-flex items-center gap-2">
                    <span class="material-symbols-outlined text-[17px]" aria-hidden="true">download</span>
                    <span>Export Data &amp; Psikotest</span>
                </button>
                <a href="{{ route('trainer.members.deletion-history') }}"
                   data-testid="open-deletion-history"
                   class="min-h-[44px] px-4 py-2.5 swiss-btn-secondary text-xs font-semibold inline-flex items-center gap-2">
                    <span class="material-symbols-outlined text-[17px] text-accent-text" aria-hidden="true">history</span>
                    <span>Riwayat Hapus</span>
                    @if(($deletionHistoryCount ?? 0) > 0)
                        <span class="font-mono text-[10px] px-1.5 py-0.5 rounded bg-surface-subtle border border-rule text-ink">{{ $deletionHistoryCount }}</span>
                    @endif
                </a>
                <a href="{{ route('trainer.registration-token.index') }}" class="min-h-[44px] px-4 py-2.5 swiss-btn-secondary text-xs font-semibold inline-flex items-center gap-2">
                    <span class="material-symbols-outlined text-[17px] text-accent-text" aria-hidden="true">vpn_key</span>
                    <span>Token Pendaftaran</span>
                </a>
                <x-svg-follow-scroll variant="tracker" label="Direktori Member" />
            </div>
        </div>

        @php
            $hasActiveFilter = filled($filters['q'] ?? null)
                || ! empty($filters['code_reff'])
                || ! empty($filters['pendidikan'])
                || ! empty($filters['tahap'])
                || ! empty($filters['progres'])
                || ! empty($filters['penempatan']);

            $filterGroups = [
                [
                    'key' => 'code_reff',
                    'label' => 'Code Reff',
                    'default' => 'Semua Code Reff',
                    'mono' => true,
                    'options' => collect(['__empty__' => 'Belum Ada Code Reff'])
                        ->merge(collect($codeReffOptions)->mapWithKeys(fn ($v) => [$v => $v]))
                        ->all(),
                ],
                [
                    'key' => 'pendidikan',
                    'label' => 'Pendidikan / Jurusan',
                    'default' => 'Semua Pendidikan / Jurusan',
                    'mono' => false,
                    'options' => collect($educationOptions)->mapWithKeys(fn ($v) => [$v => $v])->all(),
                ],
                [
                    'key' => 'tahap',
                    'label' => 'Tahapan Karir',
                    'default' => 'Semua Tahapan',
                    'mono' => false,
                    'options' => collect($stages)->mapWithKeys(fn ($st, $k) => [$k => $st['order'] . '. ' . $st['label']])->all(),
                ],
                [
                    'key' => 'progres',
                    'label' => 'Progres',
                    'default' => 'Semua Progres',
                    'mono' => false,
                    'options' => collect($progressOptions)->mapWithKeys(fn ($p, $k) => [$k => $p['label']])->all(),
                ],
                [
                    'key' => 'penempatan',
                    'label' => 'Penempatan',
                    'default' => 'Semua Penempatan',
                    'mono' => false,
                    'options' => $placementOptions,
                ],
            ];
        @endphp

        <div class="swiss-panel p-4 sm:p-5 space-y-4 relative z-20">
            <form action="{{ route('trainer.members.index') }}" method="GET" class="space-y-3.5" data-testid="member-filter-form">
                <!-- Baris 1: Pencarian Kata Kunci & Aksi -->
                <div class="flex flex-col sm:flex-row items-center gap-3">
                    <div class="relative flex-1 w-full">
                        <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-ink-muted text-[18px]" aria-hidden="true">search</span>
                        <input type="text"
                               name="q"
                               aria-label="Cari peserta berdasarkan nama, email, code reff, jurusan, atau keahlian"
                               value="{{ $filters['q'] ?? '' }}"
                               placeholder="Cari nama, email, code reff, jurusan, perusahaan, atau skill..."
                               class="w-full pl-11 pr-4 py-2.5 swiss-input">
                    </div>

                    <div class="flex items-center gap-2 w-full sm:w-auto shrink-0">
                        <button type="submit" class="flex-1 sm:flex-initial min-h-[42px] px-5 py-2.5 swiss-btn-primary text-xs">
                            Terapkan Filter
                        </button>

                        @if($hasActiveFilter)
                            <a href="{{ route('trainer.members.index') }}" class="flex-1 sm:flex-initial min-h-[42px] px-4 py-2.5 swiss-btn-secondary text-xs flex items-center justify-center">
                                Reset Filter
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Baris 2: Filter Multi-Pilih (Bisa pilih > 1 nilai dalam tiap kategori & antar kategori) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 pt-2 border-t border-rule-subtle">
                    @foreach($filterGroups as $fg)
                        <div class="relative" @click.outside="if (openFilterMenu === '{{ $fg['key'] }}') openFilterMenu = null">
                            <span class="block text-[11px] font-semibold text-ink-muted mb-1">{{ $fg['label'] }}</span>
                            <button type="button"
                                    @click="toggleFilterMenu('{{ $fg['key'] }}')"
                                    data-testid="filter-trigger-{{ $fg['key'] }}"
                                    :aria-expanded="(openFilterMenu === '{{ $fg['key'] }}').toString()"
                                    class="w-full swiss-input py-2 px-3 text-xs flex items-center justify-between gap-2 text-left {{ $fg['mono'] ? 'font-mono' : '' }}">
                                <span class="truncate"
                                      :class="(selectedFilters['{{ $fg['key'] }}']?.length || 0) > 0 ? 'font-semibold text-ink' : 'text-ink-muted'"
                                      x-text="(selectedFilters['{{ $fg['key'] }}']?.length || 0) === 0 ? '{{ $fg['default'] }}' : (selectedFilters['{{ $fg['key'] }}'].length === 1 ? selectedFilters['{{ $fg['key'] }}'][0] : selectedFilters['{{ $fg['key'] }}'].length + ' dipilih')">
                                    {{ $fg['default'] }}
                                </span>
                                <span class="flex items-center gap-1 shrink-0">
                                    <span x-show="(selectedFilters['{{ $fg['key'] }}']?.length || 0) > 0"
                                          style="display: none;"
                                          class="px-1.5 py-0.5 rounded-full bg-accent text-accent-fg font-mono text-[10px] font-bold leading-none tabular-nums"
                                          x-text="selectedFilters['{{ $fg['key'] }}'].length"></span>
                                    <span class="material-symbols-outlined text-[16px] text-ink-muted transition-transform duration-150"
                                          :class="openFilterMenu === '{{ $fg['key'] }}' ? 'rotate-180' : ''"
                                          aria-hidden="true">expand_more</span>
                                </span>
                            </button>

                            <!-- Multi-select Checkbox Popover -->
                            <div x-show="openFilterMenu === '{{ $fg['key'] }}'"
                                 style="display: none;"
                                 data-testid="filter-menu-{{ $fg['key'] }}"
                                 class="absolute left-0 right-0 sm:min-w-[230px] mt-1.5 rounded-xl bg-surface-elevated border border-rule shadow-modal z-40 overflow-hidden">
                                <div class="max-h-56 overflow-y-auto divide-y divide-rule-subtle p-1">
                                    @forelse($fg['options'] as $optVal => $optLabel)
                                        <label class="px-2.5 py-2 rounded-lg flex items-center gap-2.5 cursor-pointer hover:bg-surface-subtle transition-colors text-xs">
                                            <input type="checkbox"
                                                   value="{{ $optVal }}"
                                                   :checked="selectedFilters['{{ $fg['key'] }}'].includes(@js((string) $optVal))"
                                                   @change="toggleFilterValue('{{ $fg['key'] }}', @js((string) $optVal))"
                                                   class="w-4 h-4 rounded border-rule text-accent focus:ring-accent shrink-0">
                                            <span class="text-ink truncate {{ $fg['mono'] ? 'font-mono' : '' }}">{{ $optLabel }}</span>
                                        </label>
                                    @empty
                                        <p class="px-3 py-3 text-[11px] text-ink-muted">Belum ada opsi tersedia.</p>
                                    @endforelse
                                </div>
                                <div class="px-2.5 py-2 border-t border-rule-subtle bg-surface-subtle/60 flex items-center justify-between gap-2">
                                    <button type="button"
                                            @click="clearFilterGroup('{{ $fg['key'] }}')"
                                            class="text-[11px] font-medium text-ink-muted hover:text-ink">
                                        Bersihkan
                                    </button>
                                    <button type="submit"
                                            class="px-3 py-1 rounded-lg bg-accent text-accent-fg text-[11px] font-semibold">
                                        Terapkan
                                    </button>
                                </div>
                            </div>

                            <!-- Hidden array inputs keep selections serialized across all 5 dropdowns -->
                            <template x-for="val in selectedFilters['{{ $fg['key'] }}']" :key="'hf-{{ $fg['key'] }}-' + val">
                                <input type="hidden" name="{{ $fg['key'] }}[]" :value="val">
                            </template>
                        </div>
                    @endforeach
                </div>
            </form>

            @if($hasActiveFilter)
                <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-rule-subtle text-[11px] text-ink-secondary">
                    <span>
                        Menampilkan <strong class="font-mono text-ink">{{ $members->total() }}</strong> peserta sesuai filter aktif.
                    </span>
                    <button type="button"
                            @click="openExport('members', 'filtered')"
                            class="font-semibold text-accent-text hover:underline inline-flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]" aria-hidden="true">download</span>
                        <span>Export Hasil Filter Ini</span>
                    </button>
                </div>
            @endif
        </div>

        <!-- Contextual Bulk Selection Bar -->
        <div x-show="selectedIds.length > 0"
             style="display: none;"
             class="swiss-panel border-accent/30 bg-accent-subtle/40 px-5 py-3.5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 text-xs font-semibold text-ink">
                <span class="w-7 h-7 rounded-lg bg-accent text-accent-fg font-mono font-bold flex items-center justify-center tabular-nums" x-text="selectedIds.length"></span>
                <span>member dipilih</span>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button"
                        @click="openBulkModal('stage')"
                        class="min-h-[36px] px-3.5 py-1.5 swiss-btn-primary text-xs font-semibold inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">sync_alt</span>
                    <span>Ubah Tahap Massal</span>
                </button>
                <button type="button"
                        @click="openBulkModal('placement')"
                        class="min-h-[36px] px-3.5 py-1.5 swiss-btn-primary text-xs font-semibold inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">work</span>
                    <span>Input Penempatan Massal</span>
                </button>
                <button type="button"
                        @click="openExport('members', 'selected')"
                        class="min-h-[36px] px-3.5 py-1.5 swiss-btn-secondary text-xs font-semibold inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[15px] text-accent-text" aria-hidden="true">badge</span>
                    <span>Export Profil Terpilih</span>
                </button>
                <button type="button"
                        @click="openExport('psikotest', 'selected')"
                        class="min-h-[36px] px-3.5 py-1.5 swiss-btn-secondary text-xs font-semibold inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[15px] text-accent-text" aria-hidden="true">psychology</span>
                    <span>Export Psikotest Terpilih</span>
                </button>
                <button type="button"
                        @click="clearSelectedMembers()"
                        class="min-h-[36px] px-3 py-1.5 text-xs font-medium text-ink-muted hover:text-ink transition-colors">
                    Bersihkan Pilihan
                </button>
            </div>
        </div>

        <div class="swiss-panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-rule text-xs font-semibold text-ink-muted bg-surface-subtle/60">
                            <th class="py-3.5 pl-5 pr-2 w-10">
                                <input type="checkbox"
                                       aria-label="Pilih seluruh member di halaman ini"
                                       :checked="isAllPageSelected"
                                       @change="toggleAllPage($event.target.checked)"
                                       class="w-4 h-4 rounded border-rule text-accent focus:ring-accent">
                            </th>
                            <th class="py-3.5 px-4">Peserta</th>
                            <th class="py-3.5 px-4">Usia</th>
                            <th class="py-3.5 px-4">Tgl Daftar</th>
                            <th class="py-3.5 px-4">Code Reff</th>
                            <th class="py-3.5 px-4">Kontak &amp; NIK</th>
                            <th class="py-3.5 px-4">Pendidikan / Jurusan</th>
                            <th class="py-3.5 px-4">Tahap</th>
                            <th class="py-3.5 px-4">Aktivitas &amp; Penolakan</th>
                            <th class="py-3.5 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rule-subtle text-xs sm:text-sm">
                        @forelse($members as $m)
                            @php
                                $profile = $m->profile;
                                $usia = $profile?->age;
                            @endphp
                            <tr class="hover:bg-surface-subtle/70 transition-colors">
                                <td class="py-4 pl-5 pr-2">
                                    <input type="checkbox"
                                           aria-label="Pilih {{ $m->name }}"
                                           :checked="selectedIds.includes({{ $m->id }})"
                                           @change="toggleMember({{ $m->id }})"
                                           class="w-4 h-4 rounded border-rule text-accent focus:ring-accent">
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $m->avatar_url }}" alt="{{ $m->name }}" width="36" height="36" class="w-9 h-9 rounded-xl object-cover border border-rule">
                                        <div>
                                            <a href="{{ route('trainer.members.show', $m->id) }}" class="font-semibold text-ink hover:text-accent-text transition-colors block">
                                                {{ $m->name }}
                                            </a>
                                            <span class="font-mono text-[11px] text-ink-muted">{{ $m->email }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap font-mono tabular-nums text-xs">
                                    @if($usia !== null)
                                        <span class="font-semibold text-ink block">{{ $usia }} tahun</span>
                                        <span class="text-[11px] text-ink-muted">{{ $profile->tanggal_lahir->format('d M Y') }}</span>
                                    @else
                                        <span class="text-ink-muted">-</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap font-mono tabular-nums text-xs">
                                    <span class="text-ink block">{{ $m->created_at?->format('d M Y') ?? '-' }}</span>
                                    <span class="text-[11px] text-ink-muted">{{ $m->created_at ? 'Lama: ' . $m->membership_duration_label : '' }}</span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap font-mono text-xs">
                                    @if(filled($profile?->code_reff))
                                        <span class="px-2.5 py-1 rounded-lg bg-accent-subtle text-accent-text border border-accent/25 font-bold tracking-wider">
                                            {{ $profile->code_reff }}
                                        </span>
                                    @else
                                        <span class="text-ink-muted">-</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap font-mono tabular-nums text-xs">
                                    <span class="text-ink block">{{ $profile?->no_hp ?? '-' }}</span>
                                    <span class="text-[11px] text-ink-muted">{{ $profile?->nik ? substr($profile->nik, 0, 6) . '******' : '-' }}</span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap text-xs">
                                    <span class="font-medium block text-ink">{{ $profile?->jurusan ?? '-' }}</span>
                                    <span class="text-xs text-ink-muted">{{ $profile?->pendidikan_terakhir ?? 'Belum diisi' }}</span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full border border-accent/25 bg-accent-subtle text-accent-text capitalize">
                                        {{ str_replace('_', ' ', $profile?->tahap_saat_ini ?? 'pendaftaran') }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap font-mono tabular-nums text-[11px]">
                                    @php
                                        $pelCount = (int) ($m->trainings_attended_count ?? 0);
                                        $wawCount = (int) ($m->interviews_count ?? 0);
                                        $tolakPelCount = (int) ($m->training_rejections_count ?? 0);
                                        $tolakPenCount = (int) ($m->placement_rejections_count ?? 0);
                                        $reschCount = (int) ($m->training_reschedules_count ?? 0);
                                    @endphp
                                    <div class="flex items-center gap-2 text-ink">
                                        <span>Pelatihan: <strong>{{ $pelCount }}x</strong></span>
                                        <span class="text-ink-muted">·</span>
                                        <span>Wawancara: <strong>{{ $wawCount }}x</strong></span>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                        <span class="px-2 py-0.5 rounded border text-[10px] font-semibold {{ $tolakPelCount >= 3 ? 'bg-status-danger-subtle text-status-danger border-status-danger/40' : ($tolakPelCount > 0 ? 'bg-surface-subtle text-ink border-rule' : 'bg-surface-subtle/50 text-ink-muted border-rule-subtle') }}">
                                            Tolak Pelatihan: {{ $tolakPelCount }}x
                                        </span>
                                        <span class="px-2 py-0.5 rounded border text-[10px] font-semibold {{ $tolakPenCount >= 3 ? 'bg-status-danger-subtle text-status-danger border-status-danger/40' : ($tolakPenCount > 0 ? 'bg-surface-subtle text-ink border-rule' : 'bg-surface-subtle/50 text-ink-muted border-rule-subtle') }}">
                                            Tolak Penempatan: {{ $tolakPenCount }}x
                                        </span>
                                        @if($reschCount > 0)
                                            <span class="px-2 py-0.5 rounded border bg-status-warning-subtle text-status-warning border-status-warning/35 text-[10px] font-semibold">
                                                Reschedule: {{ $reschCount }}x
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap text-right">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <a href="{{ route('trainer.members.show', $m->id) }}" class="inline-flex items-center px-3.5 py-1.5 swiss-btn-primary text-xs">
                                            Detail
                                        </a>
                                        <button type="button"
                                                @click='openDeleteModal(@json(["id" => $m->id, "name" => $m->name, "email" => $m->email]))'
                                                data-testid="delete-member-{{ $m->id }}"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-red-500/35 bg-red-500/10 text-red-400 hover:bg-red-500/20 text-xs font-semibold transition-colors">
                                            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">delete</span>
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-12 text-ink-muted text-xs">
                                    Tidak ada data member yang cocok dengan filter pencarian. Pilih "Reset" untuk menampilkan seluruh peserta.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($members->hasPages())
                <div class="p-4 border-t border-rule-subtle">
                    {{ $members->links() }}
                </div>
            @endif
        </div>

        <!-- Export Modal (Data Member & Hasil Psikotest) -->
        <div x-show="showExportModal"
             style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
             role="dialog"
             aria-modal="true"
             aria-labelledby="export-modal-title">
            <div @click.outside="showExportModal = false"
                 class="swiss-panel border-t-2 border-t-accent w-full max-w-2xl max-h-[90vh] overflow-y-auto p-6 sm:p-7 space-y-6">
                <div class="flex items-start justify-between gap-4 pb-4 border-b border-rule-subtle">
                    <div>
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-accent-text block">Pusat Unduhan Data Trainer</span>
                        <h2 id="export-modal-title" class="font-headline text-xl font-bold text-ink mt-0.5">
                            Export Data Member &amp; Hasil Psikologi
                        </h2>
                        <p class="text-xs text-ink-muted mt-1">
                            Total terdaftar saat ini: <strong class="font-mono text-ink">{{ count($exportCatalog) }} member</strong>.
                        </p>
                    </div>
                    <button type="button"
                            @click="showExportModal = false"
                            class="w-9 h-9 rounded-lg flex items-center justify-center text-ink-muted hover:text-ink hover:bg-surface-subtle transition-colors"
                            aria-label="Tutup modal export">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                    </button>
                </div>

                @if($errors->hasAny(['export_members', 'export_psikotest', 'member_id', 'member_ids']))
                    <div class="p-3.5 rounded-xl bg-status-danger-subtle border border-status-danger/30 text-status-danger text-xs" role="alert">
                        {{ $errors->first('export_members') ?: $errors->first('export_psikotest') ?: $errors->first('member_id') ?: $errors->first('member_ids') }}
                    </div>
                @endif

                <!-- Export Tabs -->
                <div class="flex items-center gap-2 p-1 rounded-xl bg-surface-subtle border border-rule">
                    <button type="button"
                            @click="exportTab = 'members'"
                            class="flex-1 min-h-[40px] px-4 py-2 rounded-lg text-xs font-semibold transition-all flex items-center justify-center gap-2"
                            :class="exportTab === 'members' ? 'bg-surface-elevated text-ink shadow-subtle' : 'text-ink-secondary hover:text-ink'">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">groups</span>
                        <span>Jumlah &amp; Profil Member</span>
                    </button>
                    <button type="button"
                            @click="exportTab = 'psikotest'"
                            data-testid="tab-export-psikotest"
                            class="flex-1 min-h-[40px] px-4 py-2 rounded-lg text-xs font-semibold transition-all flex items-center justify-center gap-2"
                            :class="exportTab === 'psikotest' ? 'bg-surface-elevated text-ink shadow-subtle' : 'text-ink-secondary hover:text-ink'">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">psychology</span>
                        <span>Hasil Tes Psikologi</span>
                    </button>
                </div>

                <!-- TAB 1: EXPORT JUMLAH & PROFIL MEMBER -->
                <form x-show="exportTab === 'members'"
                      action="{{ route('trainer.export.members') }}"
                      method="POST"
                      class="space-y-5">
                    @csrf
                    <input type="hidden" name="q" value="{{ $filters['q'] ?? '' }}">
                    @foreach(($filters['code_reff'] ?? []) as $v)
                        <input type="hidden" name="code_reff[]" value="{{ $v }}">
                    @endforeach
                    @foreach(($filters['pendidikan'] ?? []) as $v)
                        <input type="hidden" name="pendidikan[]" value="{{ $v }}">
                    @endforeach
                    @foreach(($filters['tahap'] ?? []) as $v)
                        <input type="hidden" name="tahap[]" value="{{ $v }}">
                    @endforeach
                    @foreach(($filters['progres'] ?? []) as $v)
                        <input type="hidden" name="progres[]" value="{{ $v }}">
                    @endforeach
                    @foreach(($filters['penempatan'] ?? []) as $v)
                        <input type="hidden" name="penempatan[]" value="{{ $v }}">
                    @endforeach

                    <div class="p-4 rounded-xl bg-surface-subtle/70 border border-rule text-xs text-ink-secondary space-y-1.5 leading-relaxed">
                        <p class="font-semibold text-ink">Kolom yang disertakan dalam file export:</p>
                        <p>
                            Rekap jumlah total member, nama lengkap, email akun &amp; aktif, umur (otomatis dari tanggal lahir), tempat/tanggal lahir, alamat KTP &amp; domisili, riwayat pendidikan (SD/SMP/SMA/Jurusan/Universitas), keluarga &amp; kontak darurat, NPWP, vaksin, keahlian, pengalaman, status penempatan kerja, serta ringkasan jumlah per tahap karir.
                        </p>
                        <p class="text-[11px] font-semibold text-accent-text">
                            * Foto profil peserta dikecualikan secara otomatis sesuai kebijakan export.
                        </p>
                    </div>

                    <div class="space-y-2.5">
                        <label class="block text-xs font-semibold text-ink">Cakupan Member</label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                            <label class="p-3 rounded-xl border cursor-pointer transition-colors text-xs"
                                   :class="memberExportScope === 'all' ? 'border-accent bg-accent-subtle/40 text-ink' : 'border-rule bg-surface-elevated text-ink-secondary'">
                                <input type="radio" name="scope" value="all" x-model="memberExportScope" class="sr-only">
                                <span class="font-bold block">Seluruh Member</span>
                                <span class="text-[11px] text-ink-muted mt-0.5 block">{{ count($exportCatalog) }} peserta</span>
                            </label>

                            <label class="p-3 rounded-xl border cursor-pointer transition-colors text-xs"
                                   :class="memberExportScope === 'filtered' ? 'border-accent bg-accent-subtle/40 text-ink' : 'border-rule bg-surface-elevated text-ink-secondary'">
                                <input type="radio" name="scope" value="filtered" x-model="memberExportScope" class="sr-only">
                                <span class="font-bold block">Sesuai Filter Tabel</span>
                                <span class="text-[11px] text-ink-muted mt-0.5 block">Cari / filter tahap aktif</span>
                            </label>

                            <label class="p-3 rounded-xl border cursor-pointer transition-colors text-xs"
                                   :class="memberExportScope === 'selected' ? 'border-accent bg-accent-subtle/40 text-ink' : 'border-rule bg-surface-elevated text-ink-secondary'">
                                <input type="radio" name="scope" value="selected" x-model="memberExportScope" class="sr-only">
                                <span class="font-bold block">Member Terpilih</span>
                                <span class="text-[11px] text-ink-muted mt-0.5 block"><span x-text="selectedIds.length"></span> dicentang</span>
                            </label>
                        </div>
                    </div>

                    <template x-if="memberExportScope === 'selected'">
                        <div class="space-y-2">
                            <template x-for="id in selectedIds" :key="'mexp-' + id">
                                <input type="hidden" name="member_ids[]" :value="id">
                            </template>
                            <p x-show="selectedIds.length === 0" class="text-xs text-status-danger">
                                Belum ada member yang dicentang pada tabel maupun daftar pilihan.
                            </p>
                        </div>
                    </template>

                    <div class="space-y-2">
                        <label class="block text-xs font-semibold text-ink">Format Berkas</label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                            <label class="p-3 rounded-xl border cursor-pointer text-xs flex items-center gap-2.5"
                                   :class="memberExportFormat === 'xlsx' ? 'border-accent bg-accent-subtle/40 text-ink' : 'border-rule bg-surface-elevated text-ink-secondary'">
                                <input type="radio" name="format" value="xlsx" x-model="memberExportFormat" class="sr-only">
                                <span class="material-symbols-outlined text-[18px] text-accent-text" aria-hidden="true">table_view</span>
                                <div>
                                    <span class="font-bold block">Excel (.xlsx)</span>
                                    <span class="text-[11px] text-ink-muted">Multi-sheet &amp; rekap jumlah</span>
                                </div>
                            </label>
                            <label class="p-3 rounded-xl border cursor-pointer text-xs flex items-center gap-2.5"
                                   :class="memberExportFormat === 'pdf' ? 'border-accent bg-accent-subtle/40 text-ink' : 'border-rule bg-surface-elevated text-ink-secondary'">
                                <input type="radio" name="format" value="pdf" x-model="memberExportFormat" class="sr-only">
                                <span class="material-symbols-outlined text-[18px] text-accent-text" aria-hidden="true">picture_as_pdf</span>
                                <div>
                                    <span class="font-bold block">PDF (.pdf)</span>
                                    <span class="text-[11px] text-ink-muted">Siap cetak landscape</span>
                                </div>
                            </label>
                            <label class="p-3 rounded-xl border cursor-pointer text-xs flex items-center gap-2.5"
                                   :class="memberExportFormat === 'csv' ? 'border-accent bg-accent-subtle/40 text-ink' : 'border-rule bg-surface-elevated text-ink-secondary'">
                                <input type="radio" name="format" value="csv" x-model="memberExportFormat" class="sr-only">
                                <span class="material-symbols-outlined text-[18px] text-ink-muted" aria-hidden="true">csv</span>
                                <div>
                                    <span class="font-bold block">CSV (.csv)</span>
                                    <span class="text-[11px] text-ink-muted">UTF-8 BOM</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-rule-subtle flex items-center justify-end gap-3">
                        <button type="button" @click="showExportModal = false" class="min-h-[42px] px-4 py-2 swiss-btn-secondary text-xs">
                            Batal
                        </button>
                        <button type="submit"
                                :disabled="memberExportScope === 'selected' && selectedIds.length === 0"
                                class="min-h-[42px] px-5 py-2 swiss-btn-primary text-xs inline-flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                            <span class="material-symbols-outlined text-[17px]" aria-hidden="true">download</span>
                            <span>Unduh Data &amp; Profil Member</span>
                        </button>
                    </div>
                </form>

                <!-- TAB 2: EXPORT HASIL PSIKOTEST MEMBER -->
                <form x-show="exportTab === 'psikotest'"
                      style="display: none;"
                      action="{{ route('trainer.export.psikotest') }}"
                      method="POST"
                      class="space-y-5">
                    @csrf

                    <!-- 1. Test Type Options -->
                    <div class="space-y-2.5">
                        <label class="block text-xs font-semibold text-ink">1. Pilih Jenis Tes Psikologi</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
                            <label class="p-3 rounded-xl border cursor-pointer transition-colors text-xs"
                                   :class="psikoTestType === 'matematika_dasar' ? 'border-accent bg-accent-subtle/40 text-ink' : 'border-rule bg-surface-elevated text-ink-secondary'">
                                <input type="radio" name="test_type" value="matematika_dasar" x-model="psikoTestType" class="sr-only">
                                <span class="font-bold block">Matematika Dasar</span>
                                <span class="text-[11px] text-ink-muted mt-0.5 block">Skor, benar/salah &amp; rincian soal</span>
                            </label>

                            <label class="p-3 rounded-xl border cursor-pointer transition-colors text-xs"
                                   :class="psikoTestType === 'kraepelin' ? 'border-accent bg-accent-subtle/40 text-ink' : 'border-rule bg-surface-elevated text-ink-secondary'">
                                <input type="radio" name="test_type" value="kraepelin" x-model="psikoTestType" class="sr-only">
                                <span class="font-bold block">Tes Kraepelin</span>
                                <span class="text-[11px] text-ink-muted mt-0.5 block">Panker, Janker, Tianker, Hanker &amp; y1..50</span>
                            </label>

                            <label class="p-3 rounded-xl border cursor-pointer transition-colors text-xs"
                                   :class="psikoTestType === 'buta_warna' ? 'border-accent bg-accent-subtle/40 text-ink' : 'border-rule bg-surface-elevated text-ink-secondary'">
                                <input type="radio" name="test_type" value="buta_warna" x-model="psikoTestType" class="sr-only">
                                <span class="font-bold block">Tes Buta Warna</span>
                                <span class="text-[11px] text-ink-muted mt-0.5 block">Klasifikasi Ishihara &amp; skor plat</span>
                            </label>

                            <label class="p-3 rounded-xl border cursor-pointer transition-colors text-xs"
                                   :class="psikoTestType === 'both' ? 'border-accent bg-accent-subtle/40 text-ink' : 'border-rule bg-surface-elevated text-ink-secondary'">
                                <input type="radio" name="test_type" value="both" x-model="psikoTestType" class="sr-only">
                                <span class="font-bold block">Keduanya</span>
                                <span class="text-[11px] text-ink-muted mt-0.5 block">Matematika Dasar &amp; Kraepelin</span>
                            </label>
                        </div>
                    </div>

                    <!-- 2. Member Selection Scope -->
                    <div class="space-y-2.5">
                        <label class="block text-xs font-semibold text-ink">2. Pilih Member yang Akan Diekspor</label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                            <label class="p-3 rounded-xl border cursor-pointer transition-colors text-xs"
                                   :class="psikoMemberScope === 'single' ? 'border-accent bg-accent-subtle/40 text-ink' : 'border-rule bg-surface-elevated text-ink-secondary'">
                                <input type="radio" name="member_scope" value="single" x-model="psikoMemberScope" class="sr-only">
                                <span class="font-bold block">1 Member Dipilih</span>
                                <span class="text-[11px] text-ink-muted mt-0.5 block">Hasil individu tertentu</span>
                            </label>

                            <label class="p-3 rounded-xl border cursor-pointer transition-colors text-xs"
                                   :class="psikoMemberScope === 'selected' ? 'border-accent bg-accent-subtle/40 text-ink' : 'border-rule bg-surface-elevated text-ink-secondary'">
                                <input type="radio" name="member_scope" value="selected" x-model="psikoMemberScope" class="sr-only">
                                <span class="font-bold block">Beberapa Member</span>
                                <span class="text-[11px] text-ink-muted mt-0.5 block"><span x-text="selectedIds.length"></span> member dipilih</span>
                            </label>

                            <label class="p-3 rounded-xl border cursor-pointer transition-colors text-xs"
                                   :class="psikoMemberScope === 'all' ? 'border-accent bg-accent-subtle/40 text-ink' : 'border-rule bg-surface-elevated text-ink-secondary'">
                                <input type="radio" name="member_scope" value="all" x-model="psikoMemberScope" class="sr-only">
                                <span class="font-bold block">Seluruh Member</span>
                                <span class="text-[11px] text-ink-muted mt-0.5 block">Semua {{ count($exportCatalog) }} peserta</span>
                            </label>
                        </div>
                    </div>

                    <!-- Conditional Selector: Single Member -->
                    <div x-show="psikoMemberScope === 'single'" style="display: none;" class="space-y-2">
                        <label for="psiko_single_member_id" class="block text-xs font-semibold text-ink">Pilih 1 Member</label>
                        <select id="psiko_single_member_id"
                                :name="psikoMemberScope === 'single' ? 'member_id' : null"
                                x-model="psikoSingleId"
                                class="w-full swiss-input py-2.5 text-xs">
                            @foreach($exportCatalog as $item)
                                <option value="{{ $item['id'] }}">
                                    {{ $item['name'] }} ({{ $item['email'] }}) - {{ $item['jurusan'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Conditional Selector: Multiple Members -->
                    <div x-show="psikoMemberScope === 'selected'" style="display: none;" class="space-y-2.5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <label class="block text-xs font-semibold text-ink">
                                Centang Beberapa Member (<span x-text="selectedIds.length"></span> terpilih)
                            </label>
                            <div class="flex items-center gap-2 text-[11px]">
                                <button type="button" @click="selectAllMembers()" class="font-semibold text-accent-text hover:underline">Pilih Semua</button>
                                <span class="text-ink-muted">/</span>
                                <button type="button" @click="clearSelectedMembers()" class="font-medium text-ink-muted hover:text-ink">Kosongkan</button>
                            </div>
                        </div>

                        <input type="text"
                               x-model="memberSearchQuery"
                               placeholder="Cari nama atau email member..."
                               class="w-full swiss-input py-2 px-3 text-xs">

                        <div class="max-h-48 overflow-y-auto rounded-xl border border-rule divide-y divide-rule-subtle bg-surface-subtle/40">
                            <template x-for="m in filteredChecklist" :key="'chk-' + m.id">
                                <label class="px-3.5 py-2.5 flex items-center justify-between gap-3 cursor-pointer hover:bg-surface-subtle transition-colors text-xs">
                                    <span class="flex items-center gap-2.5 min-w-0">
                                        <input type="checkbox"
                                               :checked="selectedIds.includes(m.id)"
                                               @change="toggleMember(m.id)"
                                               class="w-4 h-4 rounded border-rule text-accent focus:ring-accent shrink-0">
                                        <span class="truncate font-semibold text-ink" x-text="m.name"></span>
                                    </span>
                                    <span class="font-mono text-[11px] text-ink-muted truncate shrink-0" x-text="m.email"></span>
                                </label>
                            </template>
                            <div x-show="filteredChecklist.length === 0" class="px-4 py-4 text-center text-xs text-ink-muted">
                                Member tidak ditemukan.
                            </div>
                        </div>

                        <template x-if="psikoMemberScope === 'selected'">
                            <div>
                                <template x-for="id in selectedIds" :key="'pexp-' + id">
                                    <input type="hidden" name="member_ids[]" :value="id">
                                </template>
                            </div>
                        </template>
                    </div>

                    <!-- 3. Format -->
                    <div class="space-y-2">
                        <label class="block text-xs font-semibold text-ink">3. Format Berkas</label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                            <label class="p-3 rounded-xl border cursor-pointer text-xs flex items-center gap-2.5"
                                   :class="psikoFormat === 'xlsx' ? 'border-accent bg-accent-subtle/40 text-ink' : 'border-rule bg-surface-elevated text-ink-secondary'">
                                <input type="radio" name="format" value="xlsx" x-model="psikoFormat" class="sr-only">
                                <span class="material-symbols-outlined text-[18px] text-accent-text" aria-hidden="true">table_view</span>
                                <div>
                                    <span class="font-bold block">Excel (.xlsx)</span>
                                    <span class="text-[11px] text-ink-muted">Sheet terpisah</span>
                                </div>
                            </label>
                            <label class="p-3 rounded-xl border cursor-pointer text-xs flex items-center gap-2.5"
                                   :class="psikoFormat === 'pdf' ? 'border-accent bg-accent-subtle/40 text-ink' : 'border-rule bg-surface-elevated text-ink-secondary'">
                                <input type="radio" name="format" value="pdf" x-model="psikoFormat" class="sr-only">
                                <span class="material-symbols-outlined text-[18px] text-accent-text" aria-hidden="true">picture_as_pdf</span>
                                <div>
                                    <span class="font-bold block">PDF (.pdf)</span>
                                    <span class="text-[11px] text-ink-muted">Template Grafik Kraepelin</span>
                                </div>
                            </label>
                            <label class="p-3 rounded-xl border cursor-pointer text-xs flex items-center gap-2.5"
                                   :class="psikoFormat === 'csv' ? 'border-accent bg-accent-subtle/40 text-ink' : 'border-rule bg-surface-elevated text-ink-secondary'">
                                <input type="radio" name="format" value="csv" x-model="psikoFormat" class="sr-only">
                                <span class="material-symbols-outlined text-[18px] text-ink-muted" aria-hidden="true">csv</span>
                                <div>
                                    <span class="font-bold block">CSV (.csv)</span>
                                    <span class="text-[11px] text-ink-muted">UTF-8 BOM</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-rule-subtle flex items-center justify-end gap-3">
                        <button type="button" @click="showExportModal = false" class="min-h-[42px] px-4 py-2 swiss-btn-secondary text-xs">
                            Batal
                        </button>
                        <button type="submit"
                                :disabled="psikoMemberScope === 'selected' && selectedIds.length === 0"
                                class="min-h-[42px] px-5 py-2 swiss-btn-primary text-xs inline-flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                            <span class="material-symbols-outlined text-[17px]" aria-hidden="true">download</span>
                            <span>Unduh Hasil Psikotest</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Bulk Stage & Bulk Placement Modal -->
        <div x-show="showBulkModal"
             style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
             role="dialog"
             aria-modal="true"
             aria-labelledby="bulk-modal-title">
            <div @click.outside="showBulkModal = false"
                 class="swiss-panel border-t-2 border-t-accent w-full max-w-2xl max-h-[90vh] overflow-y-auto p-6 sm:p-7 space-y-6">
                <div class="flex items-start justify-between gap-4 pb-4 border-b border-rule-subtle">
                    <div>
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-accent-text block">Pembaruan Massal Peserta</span>
                        <h2 id="bulk-modal-title" class="font-headline text-xl font-bold text-ink mt-0.5">
                            Ubah Tahap &amp; Input Penempatan Massal
                        </h2>
                        <p class="text-xs text-ink-muted mt-1">
                            Terpilih saat ini: <strong class="font-mono text-accent-text" x-text="selectedIds.length + ' member'"></strong>
                        </p>
                    </div>
                    <button type="button"
                            @click="showBulkModal = false"
                            class="w-9 h-9 rounded-lg flex items-center justify-center text-ink-muted hover:text-ink hover:bg-surface-subtle transition-colors"
                            aria-label="Tutup modal aksi massal">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                    </button>
                </div>

                @if($errors->hasAny(['bulk_action', 'tahap', 'perusahaan', 'posisi', 'status']))
                    <div class="p-3.5 rounded-xl bg-status-danger-subtle border border-status-danger/30 text-status-danger text-xs" role="alert">
                        {{ $errors->first('bulk_action') ?: $errors->first('tahap') ?: $errors->first('perusahaan') ?: $errors->first('posisi') ?: $errors->first('status') }}
                    </div>
                @endif

                <!-- Shared Member Multi-Select Checklist -->
                <div class="space-y-2.5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <label class="block text-xs font-semibold text-ink">
                            Daftar Member Terpilih (<span x-text="selectedIds.length"></span> dari {{ count($exportCatalog) }})
                        </label>
                        <div class="flex items-center gap-2 text-[11px]">
                            <button type="button" @click="selectAllMembers()" class="font-semibold text-accent-text hover:underline">Pilih Semua</button>
                            <span class="text-ink-muted">/</span>
                            <button type="button" @click="clearSelectedMembers()" class="font-medium text-ink-muted hover:text-ink">Kosongkan</button>
                        </div>
                    </div>

                    <input type="text"
                           x-model="memberSearchQuery"
                           placeholder="Cari nama atau email member untuk ditambah/dihapus..."
                           class="w-full swiss-input py-2 px-3 text-xs">

                    <div class="max-h-40 overflow-y-auto rounded-xl border border-rule divide-y divide-rule-subtle bg-surface-subtle/40">
                        <template x-for="m in filteredChecklist" :key="'bchk-' + m.id">
                            <label class="px-3.5 py-2 flex items-center justify-between gap-3 cursor-pointer hover:bg-surface-subtle transition-colors text-xs">
                                <span class="flex items-center gap-2.5 min-w-0">
                                    <input type="checkbox"
                                           :checked="selectedIds.includes(m.id)"
                                           @change="toggleMember(m.id)"
                                           class="w-4 h-4 rounded border-rule text-accent focus:ring-accent shrink-0">
                                    <span class="truncate font-semibold text-ink" x-text="m.name"></span>
                                </span>
                                <span class="font-mono text-[11px] text-ink-muted truncate capitalize shrink-0" x-text="m.tahap"></span>
                            </label>
                        </template>
                    </div>
                </div>

                <!-- Bulk Action Tabs -->
                <div class="flex items-center gap-2 p-1 rounded-xl bg-surface-subtle border border-rule">
                    <button type="button"
                            @click="bulkTab = 'stage'"
                            data-testid="tab-bulk-stage"
                            class="flex-1 min-h-[40px] px-4 py-2 rounded-lg text-xs font-semibold transition-all flex items-center justify-center gap-2"
                            :class="bulkTab === 'stage' ? 'bg-surface-elevated text-ink shadow-subtle' : 'text-ink-secondary hover:text-ink'">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">sync_alt</span>
                        <span>Ubah Tahap Massal</span>
                    </button>
                    <button type="button"
                            @click="bulkTab = 'placement'"
                            data-testid="tab-bulk-placement"
                            class="flex-1 min-h-[40px] px-4 py-2 rounded-lg text-xs font-semibold transition-all flex items-center justify-center gap-2"
                            :class="bulkTab === 'placement' ? 'bg-surface-elevated text-ink shadow-subtle' : 'text-ink-secondary hover:text-ink'">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">work</span>
                        <span>Input Penempatan Massal</span>
                    </button>
                </div>

                <!-- TAB 1: BULK UPDATE STAGE -->
                <form x-show="bulkTab === 'stage'"
                      action="{{ route('trainer.members.bulk-stage') }}"
                      method="POST"
                      class="space-y-4">
                    @csrf
                    <template x-for="id in selectedIds" :key="'bs-' + id">
                        <input type="hidden" name="member_ids[]" :value="id">
                    </template>

                    <div>
                        <label for="bulk_tahap" class="block text-xs font-semibold text-ink mb-1.5">Tahap Perjalanan Tujuan *</label>
                        <select id="bulk_tahap" name="tahap" x-model="bulkTahap" required class="w-full swiss-input py-2.5 text-xs">
                            @foreach($stages as $key => $st)
                                <option value="{{ $key }}">{{ $st['order'] }}. {{ $st['label'] }} ({{ $st['percentage'] }}%)</option>
                            @endforeach
                        </select>
                        <p class="text-[11px] text-ink-muted mt-1.5">
                            Seluruh member yang dipilih akan langsung diperbarui tahap karirnya dan menerima notifikasi dalam sistem.
                        </p>
                    </div>

                    <div class="pt-3 border-t border-rule-subtle flex items-center justify-end gap-3">
                        <button type="button" @click="showBulkModal = false" class="min-h-[42px] px-4 py-2 swiss-btn-secondary text-xs">
                            Batal
                        </button>
                        <button type="submit"
                                :disabled="selectedIds.length === 0"
                                class="min-h-[42px] px-5 py-2 swiss-btn-primary text-xs inline-flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                            <span class="material-symbols-outlined text-[17px]" aria-hidden="true">save</span>
                            <span x-text="`Simpan Tahap (${selectedIds.length} Member)`">Simpan Tahap</span>
                        </button>
                    </div>
                </form>

                <!-- TAB 2: BULK UPDATE PLACEMENT -->
                <form x-show="bulkTab === 'placement'"
                      style="display: none;"
                      action="{{ route('trainer.members.bulk-placement') }}"
                      method="POST"
                      class="space-y-4">
                    @csrf
                    <template x-for="id in selectedIds" :key="'bp-' + id">
                        <input type="hidden" name="member_ids[]" :value="id">
                    </template>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="bulk_perusahaan" class="block text-xs font-semibold text-ink mb-1.5">Perusahaan Mitra *</label>
                            <input type="text" id="bulk_perusahaan" name="perusahaan" x-model="bulkPerusahaan" required placeholder="Contoh: PT. Astra Honda Motor" class="w-full swiss-input text-xs">
                        </div>
                        <div>
                            <label for="bulk_posisi" class="block text-xs font-semibold text-ink mb-1.5">Posisi / Jabatan *</label>
                            <input type="text" id="bulk_posisi" name="posisi" x-model="bulkPosisi" required placeholder="Contoh: Operator Produksi" class="w-full swiss-input text-xs">
                        </div>
                        <div>
                            <label for="bulk_tanggal_mulai" class="block text-xs font-semibold text-ink mb-1.5">Tanggal Mulai (Opsional)</label>
                            <input type="date" id="bulk_tanggal_mulai" name="tanggal_mulai" x-model="bulkTanggalMulai" class="w-full swiss-input font-mono text-xs">
                        </div>
                        <div>
                            <label for="bulk_status" class="block text-xs font-semibold text-ink mb-1.5">Status Penempatan *</label>
                            <select id="bulk_status" name="status" x-model="bulkStatus" required class="w-full swiss-input text-xs">
                                <option value="proses">Masih Proses</option>
                                <option value="ditempatkan">Resmi Ditempatkan</option>
                                <option value="selesai">Kontrak Selesai</option>
                                <option value="ditolak">Ditolak Member</option>
                                <option value="batal">Batal</option>
                            </select>
                        </div>
                    </div>

                    <p class="text-[11px] text-ink-muted">
                        Jika status dipilih <strong class="text-ink">Resmi Ditempatkan</strong>, tahap perjalanan seluruh member terpilih otomatis diperbarui ke <strong class="text-ink">Penempatan Kerja (100%)</strong> dan notifikasi dikirim ke masing-masing peserta.
                    </p>

                    <div class="pt-3 border-t border-rule-subtle flex items-center justify-end gap-3">
                        <button type="button" @click="showBulkModal = false" class="min-h-[42px] px-4 py-2 swiss-btn-secondary text-xs">
                            Batal
                        </button>
                        <button type="submit"
                                :disabled="selectedIds.length === 0"
                                class="min-h-[42px] px-5 py-2 swiss-btn-primary text-xs inline-flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                            <span class="material-symbols-outlined text-[17px]" aria-hidden="true">work</span>
                            <span x-text="`Simpan Penempatan (${selectedIds.length} Member)`">Simpan Penempatan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Delete Member Confirmation Modal -->
        <div x-show="showDeleteModal"
             style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
             role="dialog"
             aria-modal="true"
             aria-labelledby="delete-member-modal-title">
            <div @click.outside="showDeleteModal = false"
                 class="swiss-panel border-t-2 border-t-red-500 w-full max-w-lg p-6 sm:p-7 space-y-5">
                <div class="flex items-start justify-between gap-4 pb-4 border-b border-rule-subtle">
                    <div>
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-red-400 block">Konfirmasi Penghapusan Member</span>
                        <h2 id="delete-member-modal-title" class="font-headline text-xl font-bold text-ink mt-0.5">
                            Hapus Akun Peserta?
                        </h2>
                    </div>
                    <button type="button" @click="showDeleteModal = false" class="p-1.5 rounded-lg text-ink-muted hover:text-ink hover:bg-surface-subtle transition-colors" aria-label="Tutup modal hapus">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>

                <div class="p-3.5 rounded-lg border border-red-500/30 bg-red-500/10 text-xs space-y-1">
                    <p class="font-semibold text-ink" x-text="deleteTarget.name"></p>
                    <p class="font-mono text-ink-secondary" x-text="deleteTarget.email"></p>
                    <p class="text-red-300 pt-1">
                        Akun peserta beserta profil, absensi, dan berkas lamaran akan dihapus permanen. Data snapshot, waktu penghapusan, nama instruktur, dan alamat IP Anda akan otomatis disimpan di Riwayat Penghapusan Member.
                    </p>
                </div>

                <form :action="`{{ url('/trainer/members') }}/${deleteTarget.id}`" method="POST" class="space-y-4">
                    @csrf
                    @method('DELETE')
                    <div>
                        <label for="delete_alasan" class="block text-xs font-semibold text-ink mb-1.5">Alasan Penghapusan (Opsional)</label>
                        <textarea id="delete_alasan"
                                  name="alasan"
                                  x-model="deleteTarget.alasan"
                                  rows="3"
                                  maxlength="500"
                                  placeholder="Contoh: Mengundurkan diri sebelum penempatan atau duplikat akun..."
                                  class="w-full swiss-input text-xs"></textarea>
                    </div>
                    <div class="pt-3 border-t border-rule-subtle flex items-center justify-end gap-3">
                        <button type="button"
                                @click="showDeleteModal = false"
                                data-testid="cancel-delete-member"
                                class="min-h-[42px] px-4 py-2 swiss-btn-secondary text-xs">
                            Batal
                        </button>
                        <button type="submit"
                                data-testid="confirm-delete-member"
                                class="min-h-[42px] px-5 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-semibold inline-flex items-center gap-2 transition-colors">
                            <span class="material-symbols-outlined text-[17px]" aria-hidden="true">delete_forever</span>
                            <span>Hapus Permanen</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
