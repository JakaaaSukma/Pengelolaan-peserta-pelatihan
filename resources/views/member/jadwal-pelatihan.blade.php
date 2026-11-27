<x-layouts.app title="Jadwal Pelatihan">
    <div class="space-y-8" x-data="{
        showMapModal: false,
        modalLocation: '',
        modalTitle: '',
        openMap(title, loc) {
            this.modalTitle = title;
            this.modalLocation = loc;
            this.showMapModal = true;
        }
    }">
        <!-- Header -->
        <div class="pb-6 border-b border-rule flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="font-mono text-[11px] font-semibold uppercase tracking-widest text-accent-text block mb-2">
                    Kurikulum Vokasi
                </span>
                <h1 class="text-swiss-display text-ink">
                    Jadwal Pelatihan & Workshop
                </h1>
                <p class="text-swiss-body text-ink-secondary mt-1.5 max-w-[65ch]">
                    Ikuti setiap sesi pelatihan tatap muka maupun webinar daring untuk memenuhi syarat kompetensi penempatan kerja.
                </p>
            </div>

            <!-- Filter Segmented Control -->
            <div class="inline-flex items-center p-0.5 rounded-none bg-surface-subtle border border-rule shrink-0">
                <a href="{{ route('member.jadwal-pelatihan', ['tipe' => 'all']) }}"
                   class="px-3.5 py-1.5 rounded-none text-xs font-medium transition-colors duration-120 {{ $filter === 'all' ? 'bg-surface-elevated text-ink font-semibold border border-rule' : 'text-ink-muted hover:text-ink border border-transparent' }}">
                    Semua
                </a>
                <a href="{{ route('member.jadwal-pelatihan', ['tipe' => 'offline']) }}"
                   class="px-3.5 py-1.5 rounded-none text-xs font-medium font-mono tabular-nums transition-colors duration-120 {{ $filter === 'offline' ? 'bg-surface-elevated text-ink font-semibold border border-rule' : 'text-ink-muted hover:text-ink border border-transparent' }}">
                    Offline ({{ $offlineCount }})
                </a>
                <a href="{{ route('member.jadwal-pelatihan', ['tipe' => 'online']) }}"
                   class="px-3.5 py-1.5 rounded-none text-xs font-medium font-mono tabular-nums transition-colors duration-120 {{ $filter === 'online' ? 'bg-surface-elevated text-ink font-semibold border border-rule' : 'text-ink-muted hover:text-ink border border-transparent' }}">
                    Online ({{ $onlineCount }})
                </a>
            </div>
        </div>

        <!-- Training Schedule Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($trainings as $t)
                @php
                    $myAttendance = $t->attendances->first();
                    $isPast = $t->tanggal->isPast();
                @endphp
                <div class="swiss-panel swiss-card-hover p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between pb-3 border-b border-rule-subtle mb-4">
                            <x-badge-status :status="$t->tipe" />
                            @if($myAttendance)
                                <x-badge-status :status="$myAttendance->status_kehadiran" />
                            @else
                                <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted">Belum Terdaftar</span>
                            @endif
                        </div>

                        <h3 class="text-swiss-h2 text-ink mb-2">
                            {{ $t->judul }}
                        </h3>
                        <p class="text-xs text-ink-secondary leading-relaxed line-clamp-3 mb-5 max-w-[60ch]">
                            {{ $t->materi }}
                        </p>

                        <!-- Metadata Rules -->
                        <div class="space-y-2.5 pt-3 border-t border-rule-subtle text-xs">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted">Tanggal</span>
                                <span class="font-mono font-medium tabular-nums text-ink">{{ $t->tanggal->format('d M Y') }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted">Waktu</span>
                                <span class="font-mono font-medium tabular-nums text-ink">{{ substr($t->jam_mulai, 0, 5) }}–{{ substr($t->jam_selesai, 0, 5) }} WIB</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted">Instruktur</span>
                                <span class="font-medium text-ink">{{ $t->trainer->name }}</span>
                            </div>
                            <div class="flex items-start justify-between gap-2 pt-2 border-t border-rule-subtle">
                                <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted shrink-0">
                                    {{ $t->isOffline() ? 'Lokasi' : 'Platform' }}
                                </span>
                                <span class="text-right text-ink-secondary">
                                    {{ $t->isOffline() ? ($t->lokasi ?? 'Pusat Pelatihan Vokasi') : ($t->platform ?? 'Video Conference') }}
                                </span>
                            </div>

                            @if($t->modules->count() > 0)
                                <div class="pt-3 border-t border-rule-subtle space-y-1.5">
                                    <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted block">Modul Terkait:</span>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($t->modules as $mod)
                                            <a href="{{ route('member.modules.download', $mod->id) }}"
                                               class="inline-flex items-center gap-1 px-2.5 py-1 rounded-none bg-surface-subtle border border-rule hover:border-rule-strong text-ink text-[11px] font-medium transition-colors duration-120">
                                                <span class="material-symbols-outlined text-[14px] text-accent-text">{{ $mod->icon }}</span>
                                                <span class="truncate max-w-[140px]">{{ $mod->judul }}</span>
                                                <span class="font-mono text-[9px] uppercase text-ink-muted">({{ $mod->file_type }})</span>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Bottom Actions -->
                    <div class="mt-6 pt-4 border-t border-rule-subtle flex items-center justify-between">
                        @if($myAttendance && $myAttendance->nilai !== null)
                            <div class="font-mono text-xs">
                                Nilai: <strong class="text-status-success font-semibold tabular-nums">{{ $myAttendance->nilai }}/100</strong>
                            </div>
                        @else
                            <span class="font-mono text-[11px] uppercase tracking-wider text-ink-muted">{{ $isPast ? 'Selesai' : 'Mendatang' }}</span>
                        @endif

                        @if($t->isOffline())
                            <button type="button"
                                    @click="openMap('{{ addslashes($t->judul) }}', '{{ addslashes($t->lokasi ?? 'Pusat Pelatihan Kerja Vokasi') }}')"
                                    class="px-3.5 py-2 swiss-btn-secondary text-xs flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[15px]">map</span>
                                <span>Lihat Peta</span>
                            </button>
                        @elseif($t->isOnline())
                            @if($t->link_meeting)
                                <a href="{{ $t->link_meeting }}" target="_blank" class="px-4 py-2 swiss-btn-primary text-xs flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[15px]">video_camera_front</span>
                                    <span>Gabung Meeting</span>
                                </a>
                            @else
                                <span class="font-mono text-[11px] text-ink-muted">Tautan menyusul</span>
                            @endif
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-2 text-center py-16 text-ink-muted swiss-panel">
                    <span class="material-symbols-outlined text-4xl mb-2 opacity-50">event_busy</span>
                    <p class="text-sm font-medium">Tidak ada jadwal pelatihan untuk filter ini.</p>
                </div>
            @endforelse
        </div>

        <!-- Offline Location Map Modal (Crisp Swiss Modal) -->
        <div x-show="showMapModal"
             x-transition:enter="transition ease-swiss duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-swiss duration-120"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60">
            <div @click.outside="showMapModal = false" class="w-full max-w-lg swiss-modal p-6">
                <div class="flex items-center justify-between pb-3 border-b border-rule-subtle mb-4">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] text-accent-text">pin_drop</span>
                        <h3 class="text-swiss-h3 text-ink">Lokasi Workshop</h3>
                    </div>
                    <button @click="showMapModal = false" class="text-ink-muted hover:text-ink transition-colors" aria-label="Tutup">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>

                <div class="space-y-4">
                    <div>
                        <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted block mb-1">Materi Sesi</span>
                        <h4 class="font-semibold text-sm text-ink" x-text="modalTitle"></h4>
                    </div>

                    <div class="p-4 rounded-none bg-surface-subtle border border-rule text-xs">
                        <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted block mb-1">Alamat / Ruangan</span>
                        <p class="text-ink font-medium" x-text="modalLocation"></p>
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" @click="showMapModal = false" class="px-4 py-2 swiss-btn-secondary text-xs">Tutup</button>
                        <a :href="`https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(modalLocation)}`"
                           target="_blank"
                           class="px-4 py-2 swiss-btn-primary text-xs flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[15px]">open_in_new</span>
                            <span>Buka Google Maps</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
