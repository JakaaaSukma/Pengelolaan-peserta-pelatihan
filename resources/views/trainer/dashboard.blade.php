<x-layouts.app title="Dashboard Trainer">
    <div class="space-y-8">
        <!-- Header Block -->
        <div class="swiss-panel p-6 md:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-accent-subtle text-accent-text border border-accent/25">
                        Instruktur & Supervisor Vokasi
                    </span>
                    <span class="text-xs font-medium text-ink-muted">
                        Pipeline Monitoring
                    </span>
                </div>
                <h1 class="font-headline text-2xl sm:text-3xl font-bold tracking-tight text-ink">
                    Monitoring Member & Penempatan Kerja
                </h1>
                <p class="text-sm text-ink-secondary mt-1.5 max-w-[68ch]">
                    Pantau performa peserta pelatihan vokasi, kelayakan kompetensi teknis, dan akselerasi wawancara mitra industri.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('trainer.members.index', ['export' => 1]) }}" class="min-h-[44px] px-4 py-2.5 swiss-btn-secondary text-xs font-semibold flex items-center gap-2">
                    <span class="material-symbols-outlined text-[17px] text-accent-text" aria-hidden="true">download</span>
                    <span>Export Data</span>
                </a>
                <a href="{{ route('trainer.registration-token.index') }}" class="min-h-[44px] px-4 py-2.5 swiss-btn-secondary text-xs font-semibold flex items-center gap-2">
                    <span class="material-symbols-outlined text-[17px] text-accent-text" aria-hidden="true">vpn_key</span>
                    <span>Token Pendaftaran</span>
                </a>
                <a href="{{ route('trainer.trainings.index') }}" class="min-h-[44px] px-4 py-2.5 swiss-btn-secondary text-xs font-semibold flex items-center gap-2">
                    <span class="material-symbols-outlined text-[17px]" aria-hidden="true">calendar_month</span>
                    <span>Jadwal Pelatihan</span>
                </a>
                <a href="{{ route('trainer.interviews.index') }}" class="group min-h-[44px] px-5 py-2.5 swiss-btn-primary text-xs flex items-center gap-2">
                    <span class="material-symbols-outlined text-[17px]" aria-hidden="true">add</span>
                    <span>Jadwal Interview Baru</span>
                    <x-animated-icon name="arrow" />
                </a>
            </div>
        </div>

        <!-- KPI Stat Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            <x-stat-card title="Total Member" :value="$totalMembers" subtitle="Peserta" icon="group" badge="Terdaftar" />
            <x-stat-card title="Profil Lengkap" :value="$activeMembers" subtitle="Aktif" icon="verified_user" badge="Siap" badgeType="success" />
            <x-stat-card title="Interview Minggu Ini" :value="$interviewsThisWeek" subtitle="Sesi" icon="contact_mail" badge="Rekrutmen" badgeType="warning" />
            <x-stat-card title="Ditempatkan" :value="$placedMembersCount" subtitle="Kandidat" icon="work" badge="Disalurkan" badgeType="success" />
        </div>

        <!-- 1. Pipeline Funnel Distribution -->
        <div class="swiss-panel p-6 md:p-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 pb-4 border-b border-rule-subtle">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block mb-1">01 · Pipeline Funnel</span>
                    <h2 class="font-headline text-xl font-bold text-ink">Distribusi Tahapan Peserta</h2>
                </div>
                <div class="flex flex-wrap items-center gap-4 text-xs font-medium tabular-nums">
                    <span class="flex items-center gap-2 text-ink-secondary">
                        <span class="w-2.5 h-2.5 rounded-full bg-accent" aria-hidden="true"></span> Belum Ditempatkan ({{ $unplacedMembersCount }})
                    </span>
                    <span class="flex items-center gap-2 text-ink-secondary">
                        <span class="w-2.5 h-2.5 rounded-full bg-status-success" aria-hidden="true"></span> Sudah Ditempatkan ({{ $placedMembersCount }})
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
                    <div class="p-4 rounded-xl bg-surface-subtle/80 border border-rule-subtle space-y-2.5">
                        <span class="text-[11px] font-semibold text-ink-muted block truncate">{{ $meta['label'] }}</span>
                        <div class="flex items-baseline justify-between">
                            <span class="font-mono text-2xl font-bold tabular-nums text-ink">{{ $count }}</span>
                            <span class="font-mono text-xs tabular-nums text-ink-muted">{{ $pct }}%</span>
                        </div>
                        <div class="w-full bg-rule-subtle h-1.5 rounded-full overflow-hidden">
                            <div class="{{ $meta['color'] }} h-full rounded-full origin-left" style="transform: scaleX({{ $pct / 100 }})"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- 2. Skiper 49 Perspective Carousel: Candidate Spotlight -->
        @if($recentMembers->count() > 0)
            <x-perspective-carousel title="Sorotan Kandidat Aktif"
                                    subtitle="Perspective Deck · Geser untuk evaluasi cepat peserta"
                                    :autoplay="true"
                                    :count="$recentMembers->count()">
                @foreach($recentMembers as $m)
                    @php $mpct = $m->profile ? $m->profile->progress_percentage : 16; @endphp
                    <div class="swiper-slide h-auto">
                        <div class="h-full min-h-[240px] p-6 rounded-2xl bg-surface-subtle/80 border border-rule flex flex-col justify-between gap-4">
                            <div class="space-y-3">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <img src="{{ $m->avatar_url }}" alt="{{ $m->name }}" width="40" height="40" class="w-10 h-10 rounded-xl object-cover border border-rule shrink-0">
                                        <div class="min-w-0">
                                            <h3 class="font-headline text-sm font-bold text-ink truncate">{{ $m->name }}</h3>
                                            <span class="text-xs text-ink-muted block truncate">{{ $m->profile?->jurusan ?? 'Peserta Vokasi' }}</span>
                                        </div>
                                    </div>
                                    <span class="font-mono text-xs font-bold tabular-nums text-accent-text shrink-0">{{ $mpct }}%</span>
                                </div>

                                <div class="w-full bg-rule-subtle h-1.5 rounded-full overflow-hidden">
                                    <div class="bg-accent h-full rounded-full" style="width: {{ $mpct }}%"></div>
                                </div>

                                <div class="flex flex-wrap items-center gap-2 pt-1">
                                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full border border-accent/25 bg-accent-subtle text-accent-text capitalize">
                                        {{ str_replace('_', ' ', $m->profile?->tahap_saat_ini ?? 'pendaftaran') }}
                                    </span>
                                    <x-badge-status :status="$m->latestPlacement?->status ?? 'proses'" />
                                </div>
                            </div>

                            <div class="pt-3 border-t border-rule-subtle flex items-center justify-between gap-2">
                                <span class="font-mono text-[11px] text-ink-muted truncate">{{ $m->email }}</span>
                                <x-skiper40 variant="001" href="{{ route('trainer.members.show', $m->id) }}" class="text-xs font-semibold text-accent-text shrink-0">
                                    Evaluasi
                                </x-skiper40>
                            </div>
                        </div>
                    </div>
                @endforeach
            </x-perspective-carousel>
        @endif

        <!-- 3. Recent Registered Members Table -->
        <div class="swiss-panel p-6 md:p-8">
            <div class="flex items-end justify-between pb-4 border-b border-rule-subtle mb-4">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted block mb-1">02 · Kandidat Terbaru</span>
                    <h2 class="font-headline text-xl font-bold text-ink">Peserta Masuk Monitoring</h2>
                </div>
                <x-skiper40 variant="001" href="{{ route('trainer.members.index') }}" class="text-xs font-semibold text-accent-text">
                    Semua Member
                </x-skiper40>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-rule text-xs font-semibold text-ink-muted">
                            <th class="py-3 px-4">Nama Peserta</th>
                            <th class="py-3 px-4">Pendidikan & Jurusan</th>
                            <th class="py-3 px-4">Tahap Saat Ini</th>
                            <th class="py-3 px-4">Penempatan</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rule-subtle text-xs sm:text-sm">
                        @foreach($recentMembers as $m)
                            <tr class="hover:bg-surface-subtle/70 transition-colors">
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $m->avatar_url }}" alt="{{ $m->name }}" width="36" height="36" class="w-9 h-9 rounded-xl object-cover border border-rule">
                                        <div>
                                            <span class="font-semibold text-ink block">{{ $m->name }}</span>
                                            <span class="font-mono text-[11px] text-ink-muted">{{ $m->email }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap text-xs">
                                    <span class="text-ink font-medium block">{{ $m->profile?->jurusan ?? '-' }}</span>
                                    <span class="text-xs text-ink-muted">{{ $m->profile?->pendidikan_terakhir ?? 'Belum diisi' }}</span>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full border border-accent/25 bg-accent-subtle text-accent-text capitalize">
                                        {{ str_replace('_', ' ', $m->profile?->tahap_saat_ini ?? 'pendaftaran') }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <x-badge-status :status="$m->latestPlacement?->status ?? 'proses'" />
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap text-right">
                                    <a href="{{ route('trainer.members.show', $m->id) }}" class="inline-flex items-center px-3.5 py-1.5 swiss-btn-secondary text-xs">
                                        Detail & Evaluasi
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 4. Upcoming Schedules -->
        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12 lg:col-span-6 swiss-panel p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-rule-subtle">
                    <h3 class="font-headline text-base font-bold text-ink">Pelatihan Mendatang</h3>
                    <x-skiper40 variant="001" href="{{ route('trainer.trainings.index') }}" class="text-xs font-semibold text-accent-text">
                        Kelola
                    </x-skiper40>
                </div>

                <div class="divide-y divide-rule-subtle">
                    @forelse($upcomingTrainings as $ut)
                        <div class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-mono text-[11px] font-bold px-2 py-0.5 rounded bg-accent-subtle text-accent-text border border-accent/25 shrink-0">{{ $ut->display_code }}</span>
                                    <span class="text-xs sm:text-sm font-semibold text-ink block truncate">{{ $ut->judul }}</span>
                                </div>
                                <span class="font-mono text-xs text-ink-muted tabular-nums">{{ $ut->tanggal->format('d M Y') }} · {{ substr($ut->jam_mulai, 0, 5) }} WIB</span>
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
                    <h3 class="font-headline text-base font-bold text-ink">Interview & Konfirmasi Member</h3>
                    <x-skiper40 variant="001" href="{{ route('trainer.interviews.index') }}" class="text-xs font-semibold text-accent-text">
                        Kelola
                    </x-skiper40>
                </div>

                <div class="divide-y divide-rule-subtle">
                    @forelse($upcomingInterviews as $ui)
                        <div class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                            <div>
                                <span class="text-xs sm:text-sm font-semibold text-ink block">{{ $ui->member->name }}</span>
                                <span class="font-mono text-xs text-ink-muted tabular-nums">{{ $ui->perusahaan }} ({{ $ui->posisi }}) · {{ $ui->tanggal->format('d M') }}</span>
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
