<x-layouts.app title="Dashboard Member">
    <div class="space-y-8">
        <!-- Swiss Header & Action Bar -->
        <div class="pb-6 border-b border-rule flex flex-col lg:flex-row lg:items-end justify-between gap-6">
            <div class="flex items-start sm:items-center gap-4">
                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                     class="w-16 h-16 rounded-none object-cover border border-rule-strong shrink-0">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1.5">
                        <span class="font-mono text-[10px] font-semibold uppercase tracking-widest px-2 py-0.5 rounded-none bg-accent-subtle text-accent-text border border-accent/30">
                            Peserta Aktif // Batch 14
                        </span>
                        <span class="font-mono text-[11px] text-ink-muted">
                            {{ $profile?->jurusan ?? 'Pencari Kerja' }}
                        </span>
                    </div>
                    <h1 class="text-swiss-display text-ink">
                        {{ $user->name }}
                    </h1>
                    <p class="text-swiss-body text-ink-secondary mt-1 max-w-[65ch]">
                        Pantau kemajuan kompetensi, jadwal pelatihan terpadu, dan jadwal wawancara mitra korporat secara langsung.
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('member.buku-saku') }}" class="px-4 py-2.5 swiss-btn-secondary text-xs flex items-center gap-2">
                    <span class="material-symbols-outlined text-[16px] text-ink-secondary">menu_book</span>
                    <span>Buka Buku Saku</span>
                </a>
                <a href="{{ route('member.jadwal-interview') }}" class="px-4 py-2.5 swiss-btn-primary text-xs flex items-center gap-2">
                    <span class="material-symbols-outlined text-[16px]">event_available</span>
                    <span>Jadwal Interview</span>
                </a>
            </div>
        </div>

        <!-- 1. Progress Tracker Horizontal -->
        <div class="swiss-panel p-6 md:p-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 pb-5 mb-6 border-b border-rule-subtle">
                <div>
                    <span class="font-mono text-[10px] font-semibold uppercase tracking-widest text-ink-muted block mb-1">
                        01 // Progres Pipeline
                    </span>
                    <h2 class="text-swiss-h1 text-ink">
                        Alur Perjalanan Karir Member
                    </h2>
                    <p class="text-xs text-ink-secondary mt-1">
                        6 Tahapan terstruktur dari pendaftaran hingga penempatan kerja
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="font-mono text-[11px] uppercase tracking-wider text-ink-muted">Kemajuan</span>
                    <span class="font-mono text-sm font-semibold tabular-nums px-2.5 py-1 rounded-none bg-accent-subtle text-accent-text border border-accent/30">
                        {{ $progressPercentage }}%
                    </span>
                </div>
            </div>

            <x-progress-timeline :stages="$timelineStages" :currentStage="$profile?->tahap_saat_ini" />
        </div>

        <!-- 2. KPI / Stat Cards (4-col / 12-col aligned) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            <x-stat-card title="Pelatihan Dihadiri" :value="$totalTrainingsAttended" subtitle="Sesi" icon="school" badge="Kehadiran" />
            <x-stat-card title="Jadwal Interview" :value="$totalInterviews" subtitle="Mitra" icon="contact_mail" badge="Peluang" badgeType="info" />
            <x-stat-card title="Tahap Perjalanan" :value="$profile ? $profile->progress_percentage : 16" subtitle="%" icon="trending_up" badge="Aktif" badgeType="success" />
            <x-stat-card title="Pemberitahuan" :value="$notifications->count()" subtitle="Pesan" icon="notifications" badge="Update" />
        </div>

        <!-- 3. Upcoming Training & Upcoming Interview (12-Col Grid) -->
        <div class="grid grid-cols-12 gap-6">
            <!-- Next Training -->
            <div class="col-span-12 lg:col-span-6 swiss-panel p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-4 border-b border-rule-subtle mb-5">
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-[11px] font-semibold uppercase tracking-widest text-ink-muted">02 //</span>
                            <h3 class="text-swiss-h3 text-ink">Pelatihan Terdekat</h3>
                        </div>
                        @if($nextTraining)
                            <x-badge-status :status="$nextTraining->tipe" />
                        @endif
                    </div>

                    @if($nextTraining)
                        <div class="space-y-4">
                            <h4 class="text-swiss-h2 text-ink">
                                {{ $nextTraining->judul }}
                            </h4>
                            <p class="text-xs text-ink-secondary line-clamp-2 max-w-[60ch]">
                                {{ $nextTraining->materi }}
                            </p>

                            <div class="grid grid-cols-2 gap-4 pt-3 border-t border-rule-subtle text-xs">
                                <div>
                                    <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted block mb-0.5">Tanggal</span>
                                    <span class="font-mono font-medium tabular-nums text-ink">{{ $nextTraining->tanggal->format('d M Y') }}</span>
                                </div>
                                <div>
                                    <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted block mb-0.5">Waktu</span>
                                    <span class="font-mono font-medium tabular-nums text-ink">{{ substr($nextTraining->jam_mulai, 0, 5) }}–{{ substr($nextTraining->jam_selesai, 0, 5) }} WIB</span>
                                </div>
                                <div class="col-span-2">
                                    <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted block mb-0.5">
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
                            <span class="material-symbols-outlined text-3xl mb-2 opacity-50">event_busy</span>
                            <p class="text-xs">Belum ada jadwal pelatihan terdekat.</p>
                        </div>
                    @endif
                </div>

                @if($nextTraining)
                    <div class="mt-6 pt-4 border-t border-rule-subtle flex items-center justify-between gap-4">
                        <div class="text-xs text-ink-secondary">
                            Instruktur: <span class="font-semibold text-ink">{{ $nextTraining->trainer->name }}</span>
                        </div>
                        @if($nextTraining->isOnline() && $nextTraining->link_meeting)
                            <a href="{{ $nextTraining->link_meeting }}" target="_blank" class="px-4 py-2 swiss-btn-primary text-xs flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[15px]">video_camera_front</span>
                                <span>Gabung Meeting</span>
                            </a>
                        @else
                            <a href="{{ route('member.jadwal-pelatihan') }}" class="px-4 py-2 swiss-btn-primary text-xs flex items-center gap-1.5">
                                <span>Lihat Detail</span>
                                <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                            </a>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Next Interview -->
            <div class="col-span-12 lg:col-span-6 swiss-panel p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-4 border-b border-rule-subtle mb-5">
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-[11px] font-semibold uppercase tracking-widest text-ink-muted">03 //</span>
                            <h3 class="text-swiss-h3 text-ink">Interview Terdekat</h3>
                        </div>
                        @if($nextInterview && $nextInterview->confirmation)
                            <x-badge-status :status="$nextInterview->confirmation->status" />
                        @endif
                    </div>

                    @if($nextInterview)
                        <div class="space-y-4">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <h4 class="text-swiss-h2 text-ink">
                                        {{ $nextInterview->perusahaan }}
                                    </h4>
                                    <p class="text-sm font-medium text-accent-text mt-0.5">
                                        {{ $nextInterview->posisi }}
                                    </p>
                                </div>
                                <span class="font-mono text-[10px] font-semibold uppercase tracking-wider px-2 py-0.5 rounded-none border border-rule bg-surface-subtle text-ink-secondary">
                                    {{ strtoupper($nextInterview->tipe) }}
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-4 pt-3 border-t border-rule-subtle text-xs">
                                <div>
                                    <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted block mb-0.5">Tanggal</span>
                                    <span class="font-mono font-medium tabular-nums text-ink">{{ $nextInterview->tanggal->format('d M Y') }}</span>
                                </div>
                                <div>
                                    <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted block mb-0.5">Pukul</span>
                                    <span class="font-mono font-medium tabular-nums text-ink">{{ substr($nextInterview->jam, 0, 5) }} WIB</span>
                                </div>
                            </div>

                            @if($nextInterview->confirmation && $nextInterview->confirmation->status === 'menunggu')
                                <div class="p-3 rounded-none bg-status-warning-subtle border border-status-warning/30 border-l-2 border-l-status-warning text-xs flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2 text-ink">
                                        <span class="material-symbols-outlined text-[16px] text-status-warning">priority_high</span>
                                        <span>Konfirmasi kehadiran diperlukan segera.</span>
                                    </div>
                                    <a href="{{ route('member.jadwal-interview') }}" class="swiss-link font-mono text-[11px] font-semibold text-status-warning uppercase">Konfirmasi</a>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="py-10 text-center text-ink-muted">
                            <span class="material-symbols-outlined text-3xl mb-2 opacity-50">work_outline</span>
                            <p class="text-xs">Belum ada jadwal wawancara kerja yang dijadwalkan.</p>
                        </div>
                    @endif
                </div>

                @if($nextInterview)
                    <div class="mt-6 pt-4 border-t border-rule-subtle flex items-center justify-between gap-4">
                        <span class="font-mono text-xs text-ink-muted tabular-nums">
                            Countdown: <span class="text-ink font-semibold">{{ $nextInterview->tanggal->diffForHumans() }}</span>
                        </span>
                        <a href="{{ route('member.jadwal-interview') }}" class="px-4 py-2 swiss-btn-primary text-xs flex items-center gap-1.5">
                            <span>Buka & Konfirmasi</span>
                            <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- 4. Progress Notes from Trainer & Recent Notifications (12-Col Grid) -->
        <div class="grid grid-cols-12 gap-6">
            <!-- Progress Notes from Trainer (8 cols) -->
            <div class="col-span-12 lg:col-span-8 swiss-panel p-6">
                <div class="flex items-center justify-between pb-4 border-b border-rule-subtle mb-4">
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-[11px] font-semibold uppercase tracking-widest text-ink-muted">04 //</span>
                        <h3 class="text-swiss-h3 text-ink">Catatan Perkembangan dari Trainer</h3>
                    </div>
                    <a href="{{ route('member.buku-saku') }}" class="swiss-link font-mono text-[11px] font-semibold uppercase tracking-wider text-accent-text">
                        Lihat Buku Saku &rarr;
                    </a>
                </div>

                @php
                    $latestNotes = $user->progressNotesAsMember()->with('trainer')->latest()->take(3)->get();
                @endphp

                <div class="divide-y divide-rule-subtle">
                    @forelse($latestNotes as $note)
                        <div class="py-4 first:pt-1 last:pb-1 space-y-1.5">
                            <div class="flex items-center justify-between">
                                <span class="font-semibold text-xs text-ink">{{ $note->trainer->name }}</span>
                                <span class="font-mono text-[11px] text-ink-muted tabular-nums">{{ $note->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-swiss-body text-ink-secondary max-w-[70ch]">
                                "{{ $note->catatan }}"
                            </p>
                        </div>
                    @empty
                        <div class="text-center py-8 text-ink-muted text-xs">
                            Belum ada catatan evaluasi dari trainer.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Notifications Mini Feed (4 cols) -->
            <div class="col-span-12 lg:col-span-4 swiss-panel p-6">
                <div class="flex items-center justify-between pb-4 border-b border-rule-subtle mb-4">
                    <h3 class="text-swiss-h3 text-ink">Pemberitahuan</h3>
                    <span class="font-mono text-[11px] text-ink-muted tabular-nums">{{ $notifications->count() }} Terkini</span>
                </div>

                <div class="divide-y divide-rule-subtle">
                    @forelse($notifications as $notif)
                        <div class="py-3 first:pt-0 last:pb-0 text-xs space-y-1">
                            <span class="font-semibold text-ink block">{{ $notif->judul }}</span>
                            <p class="text-ink-secondary line-clamp-2 leading-relaxed">{{ $notif->pesan }}</p>
                            <span class="font-mono text-[10px] text-ink-muted block pt-0.5 tabular-nums">{{ $notif->created_at->diffForHumans() }}</span>
                        </div>
                    @empty
                        <div class="text-center py-8 text-ink-muted text-xs">
                            Tidak ada notifikasi baru.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
