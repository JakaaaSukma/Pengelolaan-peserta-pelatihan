<x-layouts.app title="Dashboard Member">
    <div class="space-y-8" x-data="{ showPlacementRejectModal: false }" @keydown.escape.window="showPlacementRejectModal = false">
        <!-- Editorial Hero Banner + Action Decisions -->
        <div class="swiss-panel p-6 md:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="flex items-start sm:items-center gap-5">
                <img src="{{ $user->avatar_url }}"
                     alt="{{ $user->name }}"
                     width="64"
                     height="64"
                     fetchpriority="high"
                     class="w-16 h-16 rounded-2xl object-cover border border-rule shadow-subtle shrink-0">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1.5">
                        <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-accent-subtle text-accent-text border border-accent/25">
                            Peserta Aktif
                        </span>
                        <span class="text-xs font-medium text-ink-muted">
                            {{ $profile?->jurusan ?? 'Pencari Kerja' }}
                        </span>
                    </div>
                    <h1 class="font-headline text-2xl sm:text-3xl font-bold tracking-tight text-ink">
                        {{ $user->name }}
                    </h1>
                    <p class="text-sm text-ink-secondary mt-1 max-w-[65ch]">
                        Pantau progres pelatihan vokasi, akses materi terbaru, dan konfirmasi jadwal wawancara industri Anda.
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('member.psikotest.index') }}" class="min-h-[44px] px-4 py-2.5 swiss-btn-secondary text-xs font-semibold flex items-center gap-2">
                    <span class="material-symbols-outlined text-[17px] text-accent-text" aria-hidden="true">psychology</span>
                    <span>Psikotest</span>
                </a>
                <a href="{{ route('member.buku-saku') }}" class="min-h-[44px] px-4 py-2.5 swiss-btn-secondary text-xs font-semibold flex items-center gap-2">
                    <span class="material-symbols-outlined text-[17px] text-ink-secondary" aria-hidden="true">menu_book</span>
                    <span>Buka Buku Saku</span>
                </a>
                <a href="{{ route('member.jadwal-interview') }}" class="group min-h-[44px] px-5 py-2.5 swiss-btn-primary text-xs flex items-center gap-2">
                    <span>Jadwal Interview</span>
                    <x-animated-icon name="arrow" />
                </a>
            </div>
        </div>

        <!-- 1. 6-Stage Career Pipeline -->
        <div class="swiss-panel p-6 md:p-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 pb-5 mb-5 border-b border-rule-subtle">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block mb-1">
                        01 · Progres Pipeline
                    </span>
                    <h2 class="font-headline text-xl font-bold text-ink">
                        Alur Perjalanan Karir Member
                    </h2>
                    <p class="text-xs text-ink-secondary mt-1">
                        Enam tahapan terstruktur dari pendaftaran hingga penempatan kerja
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-xs font-medium text-ink-muted">Kemajuan</span>
                    <span class="font-mono text-sm font-bold tabular-nums px-3 py-1 rounded-full bg-accent-subtle text-accent-text border border-accent/25">
                        {{ $progressPercentage }}%
                    </span>
                </div>
            </div>

            <x-progress-timeline :stages="$timelineStages" :currentStage="$profile?->tahap_saat_ini" />
        </div>

        <!-- 2. Real KPI Strip -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            <x-stat-card title="Pelatihan Dihadiri" :value="$totalTrainingsAttended" subtitle="Sesi" icon="school" badge="Kehadiran" />
            <x-stat-card title="Jadwal Interview" :value="$totalInterviews" subtitle="Mitra" icon="contact_mail" badge="Peluang" />
            <x-stat-card title="Tahap Perjalanan" :value="$progressPercentage" subtitle="%" icon="trending_up" badge="Aktif" badgeType="success" />
            <x-stat-card title="Pemberitahuan"
                         :value="$unreadNotificationsCount"
                         subtitle="Belum dibaca"
                         icon="notifications"
                         :badge="$unreadNotificationsCount > 0 ? 'Baru' : 'Terbaca'"
                         :badgeType="$unreadNotificationsCount > 0 ? 'warning' : 'success'" />
        </div>

        <!-- 3. Priority Schedules Split (Decision Cards) -->
        <div class="grid grid-cols-12 gap-6">
            <!-- Next Training -->
            <div class="col-span-12 lg:col-span-6 swiss-panel p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-4 border-b border-rule-subtle mb-5">
                        <div>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-ink-muted">02 · Pelatihan Terdekat</span>
                            <h3 class="font-headline text-base font-bold text-ink mt-0.5">Agenda Kelas Berikutnya</h3>
                        </div>
                        @if($nextTraining)
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="font-mono text-xs font-bold px-2.5 py-0.5 rounded-lg bg-accent-subtle text-accent-text border border-accent/25">{{ $nextTraining->display_code }}</span>
                                <x-badge-status :status="$nextTraining->tipe" />
                            </div>
                        @endif
                    </div>

                    @if($nextTraining)
                        <div class="space-y-4">
                            <h4 class="font-headline text-lg font-bold text-ink leading-snug">
                                {{ $nextTraining->judul }}
                            </h4>
                            <p class="text-xs sm:text-sm text-ink-secondary line-clamp-2 max-w-[60ch]">
                                {{ $nextTraining->materi }}
                            </p>

                            <div class="grid grid-cols-2 gap-4 pt-4 border-t border-rule-subtle text-xs">
                                <div>
                                    <span class="text-[11px] font-medium text-ink-muted block mb-0.5">Tanggal</span>
                                    <span class="font-mono font-semibold tabular-nums text-ink">{{ $nextTraining->tanggal->format('d M Y') }}</span>
                                </div>
                                <div>
                                    <span class="text-[11px] font-medium text-ink-muted block mb-0.5">Waktu</span>
                                    <span class="font-mono font-semibold tabular-nums text-ink">{{ substr($nextTraining->jam_mulai, 0, 5) }} - {{ substr($nextTraining->jam_selesai, 0, 5) }} WIB</span>
                                </div>
                                <div class="col-span-2">
                                    <span class="text-[11px] font-medium text-ink-muted block mb-0.5">
                                        {{ $nextTraining->isOffline() ? 'Lokasi Ruangan' : 'Platform Meeting' }}
                                    </span>
                                    <span class="text-xs text-ink-secondary">
                                        {{ $nextTraining->isOffline() ? ($nextTraining->lokasi ?? 'Ruang Lab Vokasi') : ($nextTraining->platform . ' (' . ($nextTraining->link_meeting ?? 'Tautan di jadwal') . ')') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="py-10 text-center text-ink-muted">
                            <span class="material-symbols-outlined text-3xl mb-2 opacity-50" aria-hidden="true">event_busy</span>
                            <p class="text-xs">Belum ada jadwal pelatihan terdekat.</p>
                        </div>
                    @endif
                </div>

                @if($nextTraining)
                    <div class="mt-6 pt-4 border-t border-rule-subtle flex flex-wrap items-center justify-between gap-4">
                        <div class="text-xs text-ink-secondary">
                            Instruktur: <span class="font-semibold text-ink">{{ $nextTraining->trainer->name }}</span>
                        </div>
                        @if($nextTraining->isOnline() && $nextTraining->link_meeting)
                            <a href="{{ $nextTraining->link_meeting }}" target="_blank" rel="noopener noreferrer" class="group min-h-[40px] px-4 py-2 swiss-btn-primary text-xs flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">video_camera_front</span>
                                <span>Gabung Meeting</span>
                                <x-animated-icon name="external" />
                            </a>
                        @else
                            <a href="{{ route('member.jadwal-pelatihan') }}" class="group min-h-[40px] px-4 py-2 swiss-btn-primary text-xs flex items-center gap-1.5">
                                <span>Lihat Detail</span>
                                <x-animated-icon name="arrow" />
                            </a>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Next Interview -->
            <div class="col-span-12 lg:col-span-6 swiss-panel p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-4 border-b border-rule-subtle mb-5">
                        <div>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-ink-muted">03 · Interview Terdekat</span>
                            <h3 class="font-headline text-base font-bold text-ink mt-0.5">Rekrutmen Mitra Industri</h3>
                        </div>
                        @if($nextInterview && $nextInterview->confirmation)
                            <x-badge-status :status="$nextInterview->confirmation->status" />
                        @endif
                    </div>

                    @if($nextInterview)
                        <div class="space-y-4">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <h4 class="font-headline text-lg font-bold text-ink">
                                        {{ $nextInterview->perusahaan }}
                                    </h4>
                                    <p class="text-sm font-medium text-accent-text mt-0.5">
                                        {{ $nextInterview->posisi }}
                                    </p>
                                </div>
                                <span class="font-mono text-[11px] font-semibold uppercase px-2.5 py-0.5 rounded-full border border-rule bg-surface-subtle text-ink-secondary">
                                    {{ strtoupper($nextInterview->tipe) }}
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-4 pt-4 border-t border-rule-subtle text-xs">
                                <div>
                                    <span class="text-[11px] font-medium text-ink-muted block mb-0.5">Tanggal</span>
                                    <span class="font-mono font-semibold tabular-nums text-ink">{{ $nextInterview->tanggal->format('d M Y') }}</span>
                                </div>
                                <div>
                                    <span class="text-[11px] font-medium text-ink-muted block mb-0.5">Pukul</span>
                                    <span class="font-mono font-semibold tabular-nums text-ink">{{ substr($nextInterview->jam, 0, 5) }} WIB</span>
                                </div>
                            </div>

                            @if($nextInterview->confirmation && $nextInterview->confirmation->status === 'menunggu')
                                <div class="p-3.5 rounded-xl bg-status-warning-subtle border border-status-warning/30 text-xs flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-2 text-ink">
                                        <span class="material-symbols-outlined text-[17px] text-status-warning shrink-0" aria-hidden="true">priority_high</span>
                                        <span class="font-medium">Konfirmasi kehadiran diperlukan segera.</span>
                                    </div>
                                    <x-skiper40 variant="001" href="{{ route('member.jadwal-interview') }}" class="font-semibold text-status-warning shrink-0">
                                        Konfirmasi
                                    </x-skiper40>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="py-10 text-center text-ink-muted">
                            <span class="material-symbols-outlined text-3xl mb-2 opacity-50" aria-hidden="true">work_outline</span>
                            <p class="text-xs">Belum ada jadwal wawancara kerja yang dijadwalkan.</p>
                        </div>
                    @endif
                </div>

                @if($nextInterview)
                    <div class="mt-6 pt-4 border-t border-rule-subtle flex flex-wrap items-center justify-between gap-4">
                        <span class="font-mono text-xs text-ink-muted tabular-nums">
                            Countdown: <span class="text-ink font-semibold">{{ $nextInterview->tanggal->diffForHumans() }}</span>
                        </span>
                        <a href="{{ route('member.jadwal-interview') }}" class="group min-h-[40px] px-4 py-2 swiss-btn-primary text-xs flex items-center gap-1.5">
                            <span>Buka & Konfirmasi</span>
                            <x-animated-icon name="arrow" />
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- 4. Skiper 49 Inverted Perspective Carousel (Featured Modules & Training Highlights) -->
        @php
            $carouselItems = collect();
            foreach ($upcomingTrainings as $ut) {
                $carouselItems->push([
                    'kind' => 'Sesi Pelatihan',
                    'badge' => strtoupper($ut->tipe),
                    'title' => $ut->judul,
                    'desc' => $ut->materi,
                    'meta' => $ut->tanggal->format('d M Y') . ' · ' . $ut->trainer->name,
                    'url' => route('member.jadwal-pelatihan'),
                    'cta' => 'Buka Jadwal',
                ]);
            }
            foreach ($featuredModules as $mod) {
                $carouselItems->push([
                    'kind' => 'Materi Belajar',
                    'badge' => strtoupper($mod->file_type),
                    'title' => $mod->judul,
                    'desc' => $mod->deskripsi ?? 'Materi pelatihan vokasi siap pelajari.',
                    'meta' => $mod->kategori . ' · ' . $mod->formatted_file_size,
                    'url' => route('member.modules.index'),
                    'cta' => 'Pelajari Modul',
                ]);
            }
        @endphp

        @if($carouselItems->count() > 0)
            <x-perspective-carousel title="Sorotan Agenda & Modul Belajar"
                                    subtitle="Dek Interaktif 3D · Geser atau klik panah"
                                    :autoplay="true"
                                    :count="$carouselItems->count()">
                @foreach($carouselItems as $item)
                    <div class="swiper-slide h-auto">
                        <div class="h-full min-h-[250px] p-6 rounded-2xl bg-surface-subtle/70 border border-rule flex flex-col justify-between gap-5 transition-colors hover:border-rule-strong">
                            <div class="space-y-3">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[11px] font-semibold text-accent-text">{{ $item['kind'] }}</span>
                                    <span class="font-mono text-[10px] font-semibold px-2.5 py-0.5 rounded-full border border-rule bg-surface-elevated text-ink-secondary">
                                        {{ $item['badge'] }}
                                    </span>
                                </div>
                                <h3 class="font-headline text-base font-bold text-ink leading-snug line-clamp-2">
                                    {{ $item['title'] }}
                                </h3>
                                <p class="text-xs text-ink-secondary leading-relaxed line-clamp-3">
                                    {{ $item['desc'] }}
                                </p>
                            </div>
                            <div class="pt-4 border-t border-rule-subtle flex items-center justify-between gap-2">
                                <span class="font-mono text-[11px] text-ink-muted truncate">{{ $item['meta'] }}</span>
                                <x-skiper40 variant="001" href="{{ $item['url'] }}" class="text-xs font-semibold text-accent-text shrink-0">
                                    {{ $item['cta'] }}
                                </x-skiper40>
                            </div>
                        </div>
                    </div>
                @endforeach
            </x-perspective-carousel>
        @endif

        @if($latestPlacement)
            <!-- Penawaran & Status Penempatan Kerja -->
            <div class="swiss-panel border-t-2 border-t-accent p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                <div class="space-y-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-accent-text">Penyaluran &amp; Penempatan Kerja</span>
                        <x-badge-status :status="$latestPlacement->status" />
                    </div>
                    <h3 class="font-headline text-lg font-bold text-ink">
                        {{ $latestPlacement->perusahaan }}
                    </h3>
                    <p class="text-xs sm:text-sm text-ink-secondary">
                        Posisi: <strong class="text-ink">{{ $latestPlacement->posisi }}</strong>
                        @if($latestPlacement->tanggal_mulai)
                            · Mulai: <span class="font-mono text-ink">{{ $latestPlacement->tanggal_mulai->format('d M Y') }}</span>
                        @endif
                    </p>
                    @if($latestPlacement->status === 'ditolak' && $latestPlacement->rejection_reason)
                        <p class="text-xs text-status-danger italic">
                            Alasan Penolakan: "{{ $latestPlacement->rejection_reason }}"
                        </p>
                    @endif
                </div>

                @if(in_array($latestPlacement->status, ['proses', 'ditempatkan'], true))
                    <div class="shrink-0">
                        <button type="button"
                                @click="showPlacementRejectModal = true"
                                data-testid="btn-reject-placement"
                                class="min-h-[42px] px-4 py-2 rounded-xl border border-status-danger/40 bg-status-danger-subtle/70 text-status-danger hover:bg-status-danger hover:text-white text-xs font-semibold inline-flex items-center gap-1.5 transition-colors">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">cancel</span>
                            <span>Tolak Penempatan</span>
                        </button>
                    </div>
                @endif
            </div>
        @endif

        <!-- 5. Progress Notes & Notifications -->
        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12 lg:col-span-8 swiss-panel p-6">
                <div class="flex items-center justify-between pb-4 border-b border-rule-subtle mb-4">
                    <div>
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-ink-muted">04 · Mentoring</span>
                        <h3 class="font-headline text-base font-bold text-ink mt-0.5">Catatan Perkembangan dari Trainer</h3>
                    </div>
                    <x-skiper40 variant="001" href="{{ route('member.buku-saku') }}" class="text-xs font-semibold text-accent-text">
                        Lihat Buku Saku
                    </x-skiper40>
                </div>

                @php
                    $latestNotes = $user->progressNotesAsMember()->with('trainer')->latest()->take(3)->get();
                @endphp

                <div class="divide-y divide-rule-subtle">
                    @forelse($latestNotes as $note)
                        <div class="py-4 first:pt-1 last:pb-1 space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-semibold text-xs text-ink">{{ $note->trainer->name }}</span>
                                <span class="font-mono text-[11px] text-ink-muted tabular-nums">{{ $note->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm text-ink-secondary leading-relaxed max-w-[70ch]">
                                "{{ $note->catatan }}"
                            </p>
                        </div>
                    @empty
                        <div class="text-center py-8 text-ink-muted text-xs">
                            Belum ada catatan evaluasi dari instruktur.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="col-span-12 lg:col-span-4 swiss-panel p-6">
                <div class="flex items-center justify-between gap-2 pb-4 border-b border-rule-subtle mb-4">
                    <div>
                        <h3 class="font-headline text-base font-bold text-ink">Pemberitahuan</h3>
                        <span class="font-mono text-[11px] tabular-nums {{ $unreadNotificationsCount > 0 ? 'text-accent-text font-semibold' : 'text-ink-muted' }}">
                            {{ $unreadNotificationsCount > 0 ? $unreadNotificationsCount . ' Belum dibaca' : 'Semua terbaca' }}
                        </span>
                    </div>
                    @if($unreadNotificationsCount > 0)
                        <form action="{{ route('notifications.read-all') }}" method="POST" class="shrink-0">
                            @csrf
                            <button type="submit" class="text-[11px] font-semibold text-accent-text hover:underline">
                                Tandai semua dibaca
                            </button>
                        </form>
                    @endif
                </div>

                <div class="divide-y divide-rule-subtle">
                    @forelse($notifications as $notif)
                        <div class="py-3 first:pt-1 last:pb-1 text-xs space-y-1 {{ $notif->is_read ? 'opacity-75' : '' }}">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-1.5 min-w-0">
                                    @if(! $notif->is_read)
                                        <span class="w-2 h-2 rounded-full bg-accent shrink-0" aria-hidden="true"></span>
                                    @endif
                                    <span class="truncate {{ $notif->is_read ? 'font-medium text-ink-secondary' : 'font-semibold text-ink' }}">{{ $notif->judul }}</span>
                                    @if(! $notif->is_read)
                                        <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded bg-accent-subtle text-accent-text border border-accent/25 shrink-0">Baru</span>
                                    @endif
                                </div>
                                <span class="font-mono text-[10px] text-ink-muted shrink-0 tabular-nums">{{ $notif->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="line-clamp-2 leading-relaxed {{ $notif->is_read ? 'text-ink-muted' : 'text-ink-secondary' }}">{{ $notif->pesan }}</p>
                            @if(! $notif->is_read)
                                <form action="{{ route('notifications.read', $notif->id) }}" method="POST" class="pt-1 flex justify-end">
                                    @csrf
                                    <button type="submit" class="text-[11px] font-semibold text-accent-text hover:underline">
                                        Tandai dibaca
                                    </button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-8 text-ink-muted text-xs">
                            Tidak ada notifikasi saat ini.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        @if($latestPlacement && in_array($latestPlacement->status, ['proses', 'ditempatkan'], true))
            <!-- Modal Tolak Penempatan Kerja -->
            <div x-show="showPlacementRejectModal"
                 style="display: none;"
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
                 role="dialog"
                 aria-modal="true"
                 aria-labelledby="reject-placement-modal-title">
                <div @click.outside="showPlacementRejectModal = false" class="w-full max-w-md swiss-modal p-6 space-y-4">
                    <div class="flex items-start justify-between gap-3 pb-3 border-b border-rule-subtle">
                        <div>
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-status-danger block">Konfirmasi Penolakan</span>
                            <h3 id="reject-placement-modal-title" class="font-headline text-lg font-bold text-ink mt-0.5">
                                Tolak Penempatan Kerja?
                            </h3>
                        </div>
                        <button type="button" @click="showPlacementRejectModal = false" class="w-8 h-8 rounded-lg flex items-center justify-center text-ink-muted hover:text-ink hover:bg-surface-subtle transition-colors" aria-label="Tutup">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                        </button>
                    </div>

                    <div class="p-3 rounded-xl bg-surface-subtle border border-rule text-xs space-y-1">
                        <p class="font-semibold text-ink">{{ $latestPlacement->perusahaan }}</p>
                        <p class="text-ink-secondary">Posisi: {{ $latestPlacement->posisi }}</p>
                    </div>

                    <form action="{{ route('member.placement.reject', $latestPlacement->id) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="placement_rejection_alasan" class="block text-xs font-semibold text-ink-secondary mb-1.5">
                                Alasan Penolakan Penempatan *
                            </label>
                            <textarea id="placement_rejection_alasan"
                                      name="alasan"
                                      rows="4"
                                      required
                                      maxlength="500"
                                      placeholder="Jelaskan alasan penolakan penempatan kerja ini..."
                                      class="w-full swiss-input text-xs"></textarea>
                        </div>
                        <div class="flex justify-end gap-3 pt-2 border-t border-rule-subtle">
                            <button type="button" @click="showPlacementRejectModal = false" class="min-h-[40px] px-4 py-2 swiss-btn-secondary text-xs">
                                Batal
                            </button>
                            <button type="submit"
                                    data-testid="submit-reject-placement"
                                    class="min-h-[40px] px-5 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-semibold">
                                Konfirmasi Tolak Penempatan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
</x-layouts.app>
