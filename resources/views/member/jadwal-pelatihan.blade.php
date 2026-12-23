<x-layouts.app title="Jadwal Pelatihan">
    <div class="space-y-8"
         x-data="{
            showMapModal: false,
            modalLocation: '',
            modalTitle: '',
            showActionModal: false,
            actionType: 'reschedule',
            actionTrainingId: null,
            actionTrainingLabel: '',
            openMap(title, loc) {
                this.modalTitle = title;
                this.modalLocation = loc;
                this.showMapModal = true;
            },
            openTrainingAction(trainingId, type, label) {
                this.actionTrainingId = trainingId;
                this.actionType = type;
                this.actionTrainingLabel = label;
                this.showActionModal = true;
            }
         }"
         @keydown.escape.window="showMapModal = false; showActionModal = false">

        <div class="pb-6 border-b border-rule-subtle flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block mb-1.5">
                    Kurikulum Vokasi
                </span>
                <h1 class="font-headline text-2xl sm:text-3xl font-bold tracking-tight text-ink">
                    Jadwal Pelatihan & Workshop
                </h1>
                <p class="text-sm text-ink-secondary mt-1.5 max-w-[65ch]">
                    Ikuti setiap sesi pelatihan tatap muka maupun webinar daring untuk memenuhi syarat kompetensi penempatan kerja.
                </p>
            </div>

            <div class="inline-flex items-center p-1 rounded-xl bg-surface-subtle border border-rule shrink-0">
                <a href="{{ route('member.jadwal-pelatihan', array_filter(['tipe' => 'all', 'q' => $search])) }}"
                   class="px-3.5 py-2 rounded-lg text-xs transition-all {{ $filter === 'all' ? 'bg-surface-elevated text-ink font-semibold shadow-subtle' : 'text-ink-muted hover:text-ink font-medium' }}">
                    Semua
                </a>
                <a href="{{ route('member.jadwal-pelatihan', array_filter(['tipe' => 'offline', 'q' => $search])) }}"
                   class="px-3.5 py-2 rounded-lg text-xs font-mono tabular-nums transition-all {{ $filter === 'offline' ? 'bg-surface-elevated text-ink font-semibold shadow-subtle' : 'text-ink-muted hover:text-ink font-medium' }}">
                    Offline ({{ $offlineCount }})
                </a>
                <a href="{{ route('member.jadwal-pelatihan', array_filter(['tipe' => 'online', 'q' => $search])) }}"
                   class="px-3.5 py-2 rounded-lg text-xs font-mono tabular-nums transition-all {{ $filter === 'online' ? 'bg-surface-elevated text-ink font-semibold shadow-subtle' : 'text-ink-muted hover:text-ink font-medium' }}">
                    Online ({{ $onlineCount }})
                </a>
            </div>
        </div>

        <form action="{{ route('member.jadwal-pelatihan') }}" method="GET" class="swiss-panel p-4 flex flex-col sm:flex-row items-center gap-3">
            <input type="hidden" name="tipe" value="{{ $filter }}">
            <div class="relative flex-1 w-full">
                <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-ink-muted text-[18px]" aria-hidden="true">search</span>
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       aria-label="Cari tanda sesi (#plth01) atau judul pelatihan"
                       placeholder="Cari tanda kelas (mis: #plth01) atau judul pelatihan..."
                       class="w-full pl-11 pr-4 py-2.5 swiss-input text-xs sm:text-sm">
            </div>
            <button type="submit" class="w-full sm:w-auto min-h-[42px] px-5 py-2 swiss-btn-primary text-xs">Cari Kelas</button>
            @if($search !== '')
                <a href="{{ route('member.jadwal-pelatihan', ['tipe' => $filter]) }}" class="w-full sm:w-auto min-h-[42px] px-4 py-2 swiss-btn-secondary text-xs flex items-center justify-center">Reset</a>
            @endif
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($trainings as $t)
                @php
                    $myAttendance = $t->attendances->first();
                    $isPast = $t->tanggal->isPast();
                @endphp
                <div class="swiss-panel swiss-card-hover p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between pb-3 border-b border-rule-subtle mb-4">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-lg bg-accent-subtle text-accent-text border border-accent/25">
                                    {{ $t->display_code }}
                                </span>
                                <x-badge-status :status="$t->tipe" />
                            </div>
                            @if($myAttendance)
                                <x-badge-status :status="$myAttendance->status_kehadiran" />
                            @else
                                <span class="text-xs font-medium text-ink-muted">Belum Terdaftar</span>
                            @endif
                        </div>

                        <h3 class="font-headline text-lg font-bold text-ink mb-2 leading-snug">
                            {{ $t->judul }}
                        </h3>
                        <p class="text-xs sm:text-sm text-ink-secondary leading-relaxed line-clamp-3 mb-5 max-w-[60ch]">
                            {{ $t->materi }}
                        </p>

                        <div class="space-y-2.5 pt-3 border-t border-rule-subtle text-xs">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-ink-muted">Tanggal</span>
                                <span class="font-mono font-semibold tabular-nums text-ink">{{ $t->tanggal->format('d M Y') }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-ink-muted">Waktu</span>
                                <span class="font-mono font-semibold tabular-nums text-ink">{{ substr($t->jam_mulai, 0, 5) }} - {{ substr($t->jam_selesai, 0, 5) }} WIB</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-ink-muted">Instruktur</span>
                                <span class="font-medium text-ink">{{ $t->trainer->name }}</span>
                            </div>
                            <div class="flex items-start justify-between gap-2 pt-2 border-t border-rule-subtle">
                                <span class="text-ink-muted shrink-0">
                                    {{ $t->isOffline() ? 'Lokasi' : 'Platform' }}
                                </span>
                                <span class="text-right text-ink-secondary">
                                    {{ $t->isOffline() ? ($t->lokasi ?? 'Pusat Pelatihan Vokasi') : ($t->platform ?? 'Video Conference') }}
                                </span>
                            </div>

                            @if($t->modules->count() > 0)
                                <div class="pt-3 border-t border-rule-subtle space-y-2">
                                    <span class="text-xs font-medium text-ink-muted block">Modul Terkait:</span>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($t->modules as $mod)
                                            <a href="{{ route('member.modules.download', $mod->id) }}"
                                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-surface-subtle border border-rule hover:border-rule-strong text-ink text-xs font-medium transition-colors">
                                                <span class="material-symbols-outlined text-[15px] text-accent-text" aria-hidden="true">{{ $mod->icon }}</span>
                                                <span class="truncate max-w-[140px]">{{ $mod->judul }}</span>
                                                <span class="font-mono text-[10px] uppercase text-ink-muted">({{ $mod->file_type }})</span>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Kode Absensi Sesi (Berlaku Offline & Online) -->
                    <div class="mt-5 pt-4 border-t border-rule-subtle">
                        @if($myAttendance && $myAttendance->status_kehadiran === 'hadir')
                            <div class="p-3.5 rounded-xl bg-status-success-subtle/70 border border-status-success/30 flex items-center justify-between gap-2 text-xs">
                                <div class="flex items-center gap-2 text-status-success font-semibold">
                                    <span class="material-symbols-outlined text-[17px]" aria-hidden="true">verified</span>
                                    <span>Absensi Sesi Tercatat (Hadir)</span>
                                </div>
                                @if($myAttendance->checked_in_at)
                                    <span class="font-mono text-[11px] text-ink-secondary tabular-nums">
                                        {{ $myAttendance->checked_in_at->format('d M Y, H:i') }}
                                    </span>
                                @endif
                            </div>
                        @else
                            <form action="{{ route('member.jadwal-pelatihan.absen', $t->id) }}" method="POST" class="space-y-2">
                                @csrf
                                <label for="absen_code_{{ $t->id }}" class="block text-xs font-semibold text-ink-secondary">
                                    Absensi Sesi {{ $t->isOffline() ? 'Offline' : 'Online' }} (Kode dari Trainer)
                                </label>
                                <div class="flex flex-col sm:flex-row gap-2">
                                    <input type="text"
                                           name="attendance_code"
                                           id="absen_code_{{ $t->id }}"
                                           required
                                           autocomplete="off"
                                           autocapitalize="characters"
                                           placeholder="Masukkan kode sesi"
                                           class="flex-1 swiss-input py-2 px-3 text-xs uppercase font-mono tracking-wider">
                                    <button type="submit"
                                            class="min-h-[40px] px-4 py-2 swiss-btn-primary text-xs font-semibold inline-flex items-center justify-center gap-1.5 shrink-0">
                                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">fact_check</span>
                                        <span>Absen Hadir</span>
                                    </button>
                                </div>
                                @if(session('absen_error_training_id') == $t->id && $errors->has('attendance_code'))
                                    <p class="text-[11px] text-status-danger font-medium">{{ $errors->first('attendance_code') }}</p>
                                @endif
                            </form>

                            @if($myAttendance && $myAttendance->status_kehadiran === 'reschedule')
                                <div class="mt-3 p-3.5 rounded-xl bg-status-warning-subtle/80 border border-status-warning/35 text-xs space-y-1">
                                    <div class="flex items-center gap-1.5 font-semibold text-status-warning">
                                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">schedule_send</span>
                                        <span>Pengajuan Reschedule Terkirim</span>
                                    </div>
                                    <p class="text-ink-secondary">
                                        Jadwal baru tidak langsung ditentukan. Nanti Anda akan dihubungi kembali oleh Trainer.
                                    </p>
                                    @if($myAttendance->reschedule_reason)
                                        <p class="text-[11px] text-ink-muted italic">"{{ $myAttendance->reschedule_reason }}"</p>
                                    @endif
                                </div>
                            @elseif($myAttendance && $myAttendance->status_kehadiran === 'ditolak')
                                <div class="mt-3 p-3.5 rounded-xl bg-status-danger-subtle/80 border border-status-danger/35 text-xs space-y-1">
                                    <div class="flex items-center gap-1.5 font-semibold text-status-danger">
                                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">cancel</span>
                                        <span>Pelatihan Ditolak</span>
                                    </div>
                                    @if($myAttendance->rejection_reason)
                                        <p class="text-[11px] text-ink-secondary italic">"{{ $myAttendance->rejection_reason }}"</p>
                                    @endif
                                </div>
                            @endif

                            <div class="mt-3 grid grid-cols-2 gap-2">
                                <button type="button"
                                        @click='openTrainingAction({{ $t->id }}, "reschedule", @json($t->display_code . " - " . $t->judul))'
                                        data-testid="btn-reschedule-training-{{ $t->id }}"
                                        class="min-h-[38px] px-3 py-2 rounded-xl border text-xs font-semibold inline-flex items-center justify-center gap-1.5 transition-colors {{
                                            ($myAttendance?->status_kehadiran === 'reschedule')
                                                ? 'bg-status-warning text-white border-status-warning'
                                                : 'bg-surface-elevated border-rule text-status-warning hover:bg-status-warning-subtle hover:border-status-warning'
                                        }}">
                                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">schedule_send</span>
                                    <span>Ajukan Reschedule</span>
                                </button>
                                <button type="button"
                                        @click='openTrainingAction({{ $t->id }}, "reject", @json($t->display_code . " - " . $t->judul))'
                                        data-testid="btn-reject-training-{{ $t->id }}"
                                        class="min-h-[38px] px-3 py-2 rounded-xl border text-xs font-semibold inline-flex items-center justify-center gap-1.5 transition-colors {{
                                            ($myAttendance?->status_kehadiran === 'ditolak')
                                                ? 'bg-status-danger text-white border-status-danger'
                                                : 'bg-surface-elevated border-rule text-status-danger hover:bg-status-danger-subtle hover:border-status-danger'
                                        }}">
                                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">cancel</span>
                                    <span>Tolak Pelatihan</span>
                                </button>
                            </div>
                        @endif
                    </div>

                    <div class="mt-4 pt-4 border-t border-rule-subtle flex items-center justify-between gap-3">
                        @if($myAttendance && $myAttendance->nilai !== null)
                            <div class="font-mono text-xs">
                                Nilai: <strong class="text-status-success font-semibold tabular-nums">{{ $myAttendance->nilai }}/100</strong>
                            </div>
                        @else
                            <span class="text-xs font-medium text-ink-muted">{{ $isPast ? 'Selesai' : 'Mendatang' }}</span>
                        @endif

                        @if($t->isOffline())
                            <button type="button"
                                    @click="openMap({{ \Illuminate\Support\Js::from($t->judul) }}, {{ \Illuminate\Support\Js::from($t->lokasi ?? 'Pusat Pelatihan Kerja Vokasi') }})"
                                    class="min-h-[40px] px-4 py-2 swiss-btn-secondary text-xs flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">map</span>
                                <span>Lihat Peta</span>
                            </button>
                        @elseif($t->isOnline())
                            @if($t->link_meeting)
                                <a href="{{ $t->link_meeting }}" target="_blank" rel="noopener noreferrer" class="group min-h-[40px] px-4 py-2 swiss-btn-primary text-xs flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">video_camera_front</span>
                                    <span>Gabung Meeting</span>
                                    <x-animated-icon name="external" />
                                </a>
                            @else
                                <span class="text-xs text-ink-muted">Tautan menyusul</span>
                            @endif
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-2 text-center py-16 text-ink-muted swiss-panel">
                    <span class="material-symbols-outlined text-4xl mb-2 opacity-50" aria-hidden="true">event_busy</span>
                    <p class="text-sm font-medium text-ink">Tidak ada jadwal pelatihan untuk filter ini.</p>
                    <p class="text-xs text-ink-muted mt-1">Pilih filter "Semua" untuk melihat seluruh jadwal kelas.</p>
                </div>
            @endforelse
        </div>

        <!-- Map Modal -->
        <div x-show="showMapModal"
             x-transition:enter="transition ease-swiss duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-swiss duration-120"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
             role="dialog"
             aria-modal="true"
             aria-label="Lokasi Workshop">
            <div @click.outside="showMapModal = false" class="w-full max-w-lg swiss-modal p-6">
                <div class="flex items-center justify-between pb-3 border-b border-rule-subtle mb-4">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] text-accent-text" aria-hidden="true">pin_drop</span>
                        <h3 class="font-headline text-base font-bold text-ink">Lokasi Workshop</h3>
                    </div>
                    <button type="button" @click="showMapModal = false" class="w-8 h-8 rounded-lg flex items-center justify-center text-ink-muted hover:text-ink hover:bg-surface-subtle transition-colors" aria-label="Tutup">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                    </button>
                </div>

                <div class="space-y-4">
                    <div>
                        <span class="text-xs text-ink-muted block mb-1">Materi Sesi</span>
                        <h4 class="font-semibold text-sm text-ink" x-text="modalTitle"></h4>
                    </div>

                    <div class="p-4 rounded-xl bg-surface-subtle border border-rule text-xs">
                        <span class="text-ink-muted block mb-1">Alamat / Ruangan</span>
                        <p class="text-ink font-medium text-sm" x-text="modalLocation"></p>
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" @click="showMapModal = false" class="min-h-[40px] px-4 py-2 swiss-btn-secondary text-xs">Tutup</button>
                        <a :href="`https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(modalLocation)}`"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="group min-h-[40px] px-4 py-2 swiss-btn-primary text-xs flex items-center gap-1.5">
                            <span>Buka Google Maps</span>
                            <x-animated-icon name="external" />
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Pengajuan Reschedule / Tolak Pelatihan -->
        <div x-show="showActionModal"
             style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
             role="dialog"
             aria-modal="true"
             aria-labelledby="training-action-modal-title">
            <div @click.outside="showActionModal = false" class="w-full max-w-md swiss-modal p-6 space-y-4">
                <div class="flex items-start justify-between gap-3 pb-3 border-b border-rule-subtle">
                    <div>
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-accent-text block"
                              x-text="actionType === 'reschedule' ? 'Penjadwalan Ulang Kelas' : 'Konfirmasi Penolakan'"></span>
                        <h3 id="training-action-modal-title"
                            class="font-headline text-lg font-bold text-ink mt-0.5"
                            x-text="actionType === 'reschedule' ? 'Ajukan Reschedule Pelatihan' : 'Tolak Pelatihan'"></h3>
                    </div>
                    <button type="button" @click="showActionModal = false" class="w-8 h-8 rounded-lg flex items-center justify-center text-ink-muted hover:text-ink hover:bg-surface-subtle transition-colors" aria-label="Tutup">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                    </button>
                </div>

                <div class="p-3 rounded-xl bg-surface-subtle border border-rule text-xs space-y-1">
                    <span class="text-ink-muted block">Kelas Pelatihan</span>
                    <p class="font-semibold text-ink" x-text="actionTrainingLabel"></p>
                </div>

                <template x-if="actionType === 'reschedule'">
                    <div class="p-3 rounded-xl bg-status-warning-subtle/80 border border-status-warning/35 text-xs text-ink-secondary leading-relaxed">
                        Jadwal pengganti tidak langsung ditentukan saat pengajuan ini. Setelah dikirim, Anda akan dihubungi kembali oleh Trainer untuk konfirmasi jadwal berikutnya.
                    </div>
                </template>

                <template x-if="actionType === 'reject'">
                    <div class="p-3 rounded-xl bg-status-danger-subtle/80 border border-status-danger/35 text-xs text-ink-secondary leading-relaxed">
                        Penolakan kelas pelatihan akan tercatat pada rekap riwayat aktivitas Anda di akun Trainer.
                    </div>
                </template>

                <form :action="actionType === 'reschedule' ? `/member/jadwal-pelatihan/${actionTrainingId}/reschedule` : `/member/jadwal-pelatihan/${actionTrainingId}/tolak`"
                      method="POST"
                      class="space-y-4">
                    @csrf
                    <div>
                        <label for="training_action_alasan" class="block text-xs font-semibold text-ink-secondary mb-1.5">
                            <span x-text="actionType === 'reschedule' ? 'Alasan Pengajuan Reschedule *' : 'Alasan Penolakan Pelatihan *'"></span>
                        </label>
                        <textarea id="training_action_alasan"
                                  name="alasan"
                                  rows="4"
                                  required
                                  maxlength="500"
                                  placeholder="Jelaskan alasan Anda secara singkat dan jelas..."
                                  class="w-full swiss-input text-xs"></textarea>
                    </div>
                    <div class="flex justify-end gap-3 pt-2 border-t border-rule-subtle">
                        <button type="button" @click="showActionModal = false" class="min-h-[40px] px-4 py-2 swiss-btn-secondary text-xs">
                            Batal
                        </button>
                        <button type="submit"
                                data-testid="submit-training-action"
                                class="min-h-[40px] px-5 py-2 text-xs font-semibold rounded-lg text-white transition-colors"
                                :class="actionType === 'reschedule' ? 'bg-amber-600 hover:bg-amber-700' : 'bg-red-600 hover:bg-red-700'">
                            <span x-text="actionType === 'reschedule' ? 'Kirim Pengajuan Reschedule' : 'Konfirmasi Tolak Pelatihan'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
