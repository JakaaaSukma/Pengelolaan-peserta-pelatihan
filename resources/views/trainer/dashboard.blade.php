<x-layouts.app title="Dashboard Trainer">
    <div class="space-y-8">
        <!-- Trainer Header Block -->
        <div class="pb-6 border-b border-rule flex flex-col lg:flex-row lg:items-end justify-between gap-6">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <span class="font-mono text-[10px] font-semibold uppercase tracking-widest px-2 py-0.5 rounded-none bg-accent-subtle text-accent-text border border-accent/30">
                        Instruktur & Supervisor Vokasi
                    </span>
                    <span class="font-mono text-[11px] text-ink-muted">
                        // Pipeline Monitoring
                    </span>
                </div>
                <h1 class="text-swiss-display text-ink">
                    Monitoring Member & Penempatan Kerja
                </h1>
                <p class="text-swiss-body text-ink-secondary mt-1.5 max-w-[68ch]">
                    Pantau performa peserta pelatihan vokasi, kelayakan kompetensi teknis, dan akselerasi wawancara mitra industri.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('trainer.trainings.index') }}" class="px-4 py-2.5 swiss-btn-secondary text-xs flex items-center gap-2">
                    <span class="material-symbols-outlined text-[16px]">calendar_month</span>
                    <span>Jadwal Pelatihan</span>
                </a>
                <a href="{{ route('trainer.interviews.index') }}" class="px-4 py-2.5 swiss-btn-primary text-xs flex items-center gap-2">
                    <span class="material-symbols-outlined text-[16px]">add</span>
                    <span>Jadwal Interview Baru</span>
                </a>
            </div>
        </div>

        <!-- KPI Stat Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            <x-stat-card title="Total Member" :value="$totalMembers" subtitle="Peserta" icon="group" badge="Terdaftar" />
            <x-stat-card title="Profil Lengkap" :value="$activeMembers" subtitle="Aktif" icon="verified_user" badge="Siap" badgeType="success" />
            <x-stat-card title="Interview Minggu Ini" :value="$interviewsThisWeek" subtitle="Sesi" icon="contact_mail" badge="Rekrutmen" badgeType="warning" />
            <x-stat-card title="Ditempatkan" :value="$placedMembersCount" subtitle="Kandidat" icon="work" badge="Disalurkan" badgeType="success" />
        </div>

        <!-- 2. Pipeline Funnel Distribution (6-column Swiss Grid) -->
        <div class="swiss-panel p-6 md:p-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 pb-4 border-b border-rule-subtle">
                <div>
                    <span class="font-mono text-[10px] font-semibold uppercase tracking-widest text-ink-muted block mb-1">01 // Pipeline Funnel</span>
                    <h2 class="text-swiss-h1 text-ink">Distribusi Tahapan Peserta</h2>
                </div>
                <div class="flex flex-wrap items-center gap-4 font-mono text-[11px] tabular-nums">
                    <span class="flex items-center gap-1.5 text-ink-secondary">
                        <span class="w-2 h-2 bg-accent rounded-none"></span> Belum Ditempatkan ({{ $unplacedMembersCount }})
                    </span>
                    <span class="flex items-center gap-1.5 text-ink-secondary">
                        <span class="w-2 h-2 bg-status-success rounded-none"></span> Sudah Ditempatkan ({{ $placedMembersCount }})
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                @php
                    $stageMetadata = [
                        'pendaftaran' => ['label' => '01. Pendaftaran', 'color' => 'bg-ink-muted'],
                        'melengkapi_data' => ['label' => '02. Lengkapi Data', 'color' => 'bg-ink-secondary'],
                        'pelatihan' => ['label' => '03. Pelatihan', 'color' => 'bg-ink'],
                        'evaluasi' => ['label' => '04. Evaluasi', 'color' => 'bg-accent'],
                        'interview' => ['label' => '05. Interview', 'color' => 'bg-accent'],
                        'penempatan_kerja' => ['label' => '06. Ditempatkan', 'color' => 'bg-status-success'],
                    ];
                @endphp

                @foreach($stagesDistribution as $key => $count)
                    @php
                        $meta = $stageMetadata[$key] ?? ['label' => ucfirst($key), 'color' => 'bg-accent'];
                        $pct = $totalMembers > 0 ? round(($count / $totalMembers) * 100) : 0;
                    @endphp
                    <div class="p-4 rounded-none bg-surface-subtle border border-rule-subtle space-y-2.5">
                        <span class="font-mono text-[10px] font-semibold uppercase tracking-wider text-ink-muted block truncate">{{ $meta['label'] }}</span>
                        <div class="flex items-baseline justify-between">
                            <span class="font-mono text-2xl font-semibold tabular-nums text-ink">{{ $count }}</span>
                            <span class="font-mono text-[11px] tabular-nums text-ink-muted">{{ $pct }}%</span>
                        </div>
                        <div class="w-full bg-rule h-[2px] overflow-hidden">
                            <div class="{{ $meta['color'] }} h-full origin-left" style="transform: scaleX({{ $pct / 100 }})"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- 3. Recent Registered Members Table -->
        <div class="swiss-panel p-6 md:p-8">
            <div class="flex items-end justify-between pb-4 border-b border-rule-subtle mb-4">
                <div>
                    <span class="font-mono text-[10px] font-semibold uppercase tracking-widest text-ink-muted block mb-1">02 // Kandidat Terbaru</span>
                    <h2 class="text-swiss-h1 text-ink">Peserta Masuk Monitoring</h2>
                </div>
                <a href="{{ route('trainer.members.index') }}" class="swiss-link font-mono text-[11px] font-semibold uppercase tracking-wider text-accent-text">
                    Semua Member &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-rule font-mono text-[11px] uppercase tracking-wider text-ink-muted">
                            <th class="py-3 px-4">Nama Peserta</th>
                            <th class="py-3 px-4">Pendidikan & Jurusan</th>
                            <th class="py-3 px-4">Tahap Saat Ini</th>
                            <th class="py-3 px-4">Penempatan</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rule-subtle text-xs sm:text-sm">
                        @foreach($recentMembers as $m)
                            <tr class="hover:bg-surface-subtle transition-colors duration-120">
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $m->avatar_url }}" alt="{{ $m->name }}" class="w-8 h-8 rounded-none object-cover border border-rule">
                                        <div>
                                            <span class="font-semibold text-ink block">{{ $m->name }}</span>
                                            <span class="font-mono text-[11px] text-ink-muted">{{ $m->email }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap text-xs">
                                    <span class="text-ink font-medium block">{{ $m->profile?->jurusan ?? '—' }}</span>
                                    <span class="font-mono text-[11px] text-ink-muted">{{ $m->profile?->pendidikan_terakhir ?? 'Belum isi' }}</span>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="font-mono text-[10px] uppercase tracking-wider font-semibold px-2 py-0.5 rounded-none border border-accent/30 bg-accent-subtle text-accent-text">
                                        {{ str_replace('_', ' ', $m->profile?->tahap_saat_ini ?? 'pendaftaran') }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <x-badge-status :status="$m->latestPlacement?->status ?? 'proses'" />
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap text-right">
                                    <a href="{{ route('trainer.members.show', $m->id) }}" class="px-3 py-1.5 swiss-btn-secondary text-xs">
                                        Detail & Evaluasi
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 4. Upcoming Schedules 12-Col Grid -->
        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12 lg:col-span-6 swiss-panel p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-rule-subtle">
                    <h3 class="text-swiss-h3 text-ink">Pelatihan Mendatang</h3>
                    <a href="{{ route('trainer.trainings.index') }}" class="swiss-link font-mono text-[11px] font-semibold uppercase text-accent-text">Kelola &rarr;</a>
                </div>

                <div class="divide-y divide-rule-subtle">
                    @forelse($upcomingTrainings as $ut)
                        <div class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                            <div>
                                <span class="text-xs font-semibold text-ink block">{{ $ut->judul }}</span>
                                <span class="font-mono text-[11px] text-ink-muted tabular-nums">{{ $ut->tanggal->format('d M Y') }} &bull; {{ substr($ut->jam_mulai, 0, 5) }} WIB</span>
                            </div>
                            <x-badge-status :status="$ut->tipe" />
                        </div>
                    @empty
                        <div class="text-center py-6 text-ink-muted text-xs">Belum ada jadwal pelatihan mendatang.</div>
                    @endforelse
                </div>
            </div>

            <div class="col-span-12 lg:col-span-6 swiss-panel p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-rule-subtle">
                    <h3 class="text-swiss-h3 text-ink">Interview & Konfirmasi Member</h3>
                    <a href="{{ route('trainer.interviews.index') }}" class="swiss-link font-mono text-[11px] font-semibold uppercase text-accent-text">Kelola &rarr;</a>
                </div>

                <div class="divide-y divide-rule-subtle">
                    @forelse($upcomingInterviews as $ui)
                        <div class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                            <div>
                                <span class="text-xs font-semibold text-ink block">{{ $ui->member->name }}</span>
                                <span class="font-mono text-[11px] text-ink-muted tabular-nums">{{ $ui->perusahaan }} ({{ $ui->posisi }}) &bull; {{ $ui->tanggal->format('d M') }}</span>
                            </div>
                            <x-badge-status :status="$ui->confirmation?->status ?? 'menunggu'" />
                        </div>
                    @empty
                        <div class="text-center py-6 text-ink-muted text-xs">Belum ada agenda interview mendatang.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
