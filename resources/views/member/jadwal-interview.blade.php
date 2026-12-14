<x-layouts.app title="Jadwal Interview">
    <div class="space-y-8"
         x-data="{
            showModal: false,
            modalAction: '',
            modalStatus: '',
            modalTitle: '',
            modalInterviewId: null,
            openConfirmModal(interviewId, status, title) {
                this.modalInterviewId = interviewId;
                this.modalStatus = status;
                this.modalTitle = title;
                this.showModal = true;
            }
         }"
         @keydown.escape.window="showModal = false">

        <div class="pb-6 border-b border-rule-subtle flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block mb-1.5">
                    Pipeline Rekrutmen Industri
                </span>
                <h1 class="font-headline text-2xl sm:text-3xl font-bold tracking-tight text-ink">
                    Jadwal Wawancara Kerja
                </h1>
                <p class="text-sm text-ink-secondary mt-1.5 max-w-[68ch]">
                    Lakukan konfirmasi kehadiran tepat waktu agar instruktur dan pihak HR mitra dapat mengalokasikan slot wawancara.
                </p>
            </div>
            <x-svg-follow-scroll variant="tracker" label="Agenda Seleksi" />
        </div>

        @if($upcomingInterview)
            <div class="swiss-panel border-t-2 border-t-accent p-6 md:p-8 shadow-lift"
                 x-data="{
                    target: new Date('{{ $upcomingInterview->tanggal->format('Y-m-d') }}T{{ $upcomingInterview->jam }}').getTime(),
                    days: 0,
                    hours: 0,
                    minutes: 0,
                    seconds: 0,
                    init() {
                        this.update();
                        setInterval(() => this.update(), 1000);
                    },
                    update() {
                        let now = new Date().getTime();
                        let diff = this.target - now;
                        if (diff > 0) {
                            this.days = Math.floor(diff / (1000 * 60 * 60 * 24));
                            this.hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                            this.minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                            this.seconds = Math.floor((diff % (1000 * 60)) / 1000);
                        }
                    }
                 }">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block mb-2">
                            Countdown Sesi Terdekat
                        </span>
                        <h2 class="font-headline text-2xl sm:text-3xl font-bold tracking-tight text-ink">
                            {{ $upcomingInterview->perusahaan }}
                        </h2>
                        <p class="text-sm font-semibold text-accent-text mt-1">
                            Posisi: {{ $upcomingInterview->posisi }} ({{ strtoupper($upcomingInterview->tipe) }})
                        </p>
                        <p class="font-mono text-xs text-ink-secondary mt-2 tabular-nums">
                            {{ $upcomingInterview->tanggal->format('d F Y') }} · {{ substr($upcomingInterview->jam, 0, 5) }} WIB
                        </p>
                    </div>

                    <div class="flex items-center gap-2 sm:gap-3">
                        <div class="flex flex-col items-center justify-center w-16 h-20 rounded-2xl bg-surface-subtle border border-rule">
                            <span class="font-mono text-2xl font-bold tabular-nums text-ink" x-text="days">0</span>
                            <span class="text-[11px] font-medium text-ink-muted mt-1">Hari</span>
                        </div>
                        <span class="font-mono text-lg text-ink-muted">:</span>
                        <div class="flex flex-col items-center justify-center w-16 h-20 rounded-2xl bg-surface-subtle border border-rule">
                            <span class="font-mono text-2xl font-bold tabular-nums text-ink" x-text="hours">0</span>
                            <span class="text-[11px] font-medium text-ink-muted mt-1">Jam</span>
                        </div>
                        <span class="font-mono text-lg text-ink-muted">:</span>
                        <div class="flex flex-col items-center justify-center w-16 h-20 rounded-2xl bg-surface-subtle border border-rule">
                            <span class="font-mono text-2xl font-bold tabular-nums text-ink" x-text="minutes">0</span>
                            <span class="text-[11px] font-medium text-ink-muted mt-1">Menit</span>
                        </div>
                        <span class="font-mono text-lg text-ink-muted">:</span>
                        <div class="flex flex-col items-center justify-center w-16 h-20 rounded-2xl bg-accent-subtle border border-accent/35">
                            <span class="font-mono text-2xl font-bold tabular-nums text-accent-text" x-text="seconds">0</span>
                            <span class="text-[11px] font-semibold text-accent-text mt-1">Detik</span>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="space-y-4">
            @forelse($interviews as $inv)
                @php
                    $conf = $inv->confirmation;
                    $status = $conf ? $conf->status : 'menunggu';
                @endphp
                <div class="swiss-panel p-6 md:p-8 flex flex-col lg:flex-row lg:items-start justify-between gap-6">
                    <div class="space-y-3 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-badge-status :status="$inv->tipe" />
                            <x-badge-status :status="$status" />
                            <x-badge-status :status="$inv->hasil" />
                        </div>

                        <div>
                            <h3 class="font-headline text-xl font-bold text-ink">
                                {{ $inv->perusahaan }}
                            </h3>
                            <p class="text-sm font-medium text-accent-text mt-0.5">
                                Posisi: {{ $inv->posisi }}
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-3 border-t border-rule-subtle text-xs max-w-2xl">
                            <div>
                                <span class="text-ink-muted block">Tanggal</span>
                                <span class="font-mono font-semibold tabular-nums text-ink">{{ $inv->tanggal->format('d M Y') }}</span>
                            </div>
                            <div>
                                <span class="text-ink-muted block">Waktu</span>
                                <span class="font-mono font-semibold tabular-nums text-ink">{{ substr($inv->jam, 0, 5) }} WIB</span>
                            </div>
                            <div>
                                <span class="text-ink-muted block">{{ $inv->tipe === 'offline' ? 'Lokasi' : 'Metode' }}</span>
                                <span class="text-ink-secondary">
                                    {{ $inv->tipe === 'offline' ? ($inv->lokasi ?? 'Kantor Pusat Mitra') : ($inv->link ? 'Online Meeting Room' : 'Tautan dari mitra') }}
                                </span>
                            </div>
                        </div>

                        @if($conf && $conf->alasan)
                            <div class="p-3.5 rounded-xl bg-surface-subtle border border-rule text-xs text-ink-secondary max-w-2xl">
                                <span class="font-semibold text-ink-muted block mb-0.5">Catatan Alasan Anda</span>
                                "{{ $conf->alasan }}"
                            </div>
                        @endif

                        @if($inv->feedback)
                            <div class="p-3.5 rounded-xl bg-accent-subtle border border-accent/25 text-xs text-ink max-w-2xl">
                                <span class="font-semibold text-accent-text block mb-0.5">Feedback Perusahaan</span>
                                "{{ $inv->feedback }}"
                            </div>
                        @endif
                    </div>

                    <div class="flex flex-col gap-2.5 shrink-0 w-full lg:w-64 pt-4 lg:pt-0 border-t lg:border-t-0 lg:border-l border-rule-subtle lg:pl-6">
                        @if($inv->tipe === 'online' && $inv->link)
                            <a href="{{ $inv->link }}" target="_blank" rel="noopener noreferrer" class="group w-full min-h-[42px] py-2.5 px-4 swiss-btn-primary text-xs flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">video_camera_front</span>
                                <span>Buka Meeting Room</span>
                                <x-animated-icon name="external" />
                            </a>
                        @endif

                        <form action="{{ route('member.jadwal-interview.confirm', $inv->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="hadir">
                            <button type="submit"
                                    class="w-full min-h-[42px] py-2.5 px-4 rounded-xl border text-xs font-semibold flex items-center justify-center gap-1.5 transition-colors {{
                                        $status === 'hadir'
                                            ? 'bg-status-success text-white border-status-success'
                                            : 'bg-surface-elevated border-rule text-status-success hover:bg-status-success-subtle hover:border-status-success'
                                    }}">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">check_circle</span>
                                <span>{{ $status === 'hadir' ? 'Telah Konfirmasi Hadir' : 'Konfirmasi Hadir' }}</span>
                            </button>
                        </form>

                        <div class="grid grid-cols-2 gap-2">
                            <button type="button"
                                    @click="openConfirmModal({{ $inv->id }}, 'tidak_hadir', 'Konfirmasi Tidak Hadir')"
                                    class="min-h-[40px] py-2 px-3 rounded-xl border text-xs font-medium flex items-center justify-center gap-1 transition-colors {{
                                        $status === 'tidak_hadir'
                                            ? 'bg-status-danger text-white border-status-danger'
                                            : 'bg-surface-elevated border-rule text-status-danger hover:bg-status-danger-subtle hover:border-status-danger'
                                    }}">
                                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">cancel</span>
                                <span>Tidak</span>
                            </button>

                            <button type="button"
                                    @click="openConfirmModal({{ $inv->id }}, 'reschedule', 'Minta Reschedule Wawancara')"
                                    class="min-h-[40px] py-2 px-3 rounded-xl border text-xs font-medium flex items-center justify-center gap-1 transition-colors {{
                                        $status === 'reschedule'
                                            ? 'bg-status-warning text-white border-status-warning'
                                            : 'bg-surface-elevated border-rule text-status-warning hover:bg-status-warning-subtle hover:border-status-warning'
                                    }}">
                                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">schedule_send</span>
                                <span>Ubah</span>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-16 text-ink-muted swiss-panel">
                    <span class="material-symbols-outlined text-4xl mb-2 opacity-50" aria-hidden="true">calendar_month</span>
                    <p class="text-sm font-medium text-ink">Belum ada agenda wawancara kerja yang dijadwalkan.</p>
                </div>
            @endforelse
        </div>

        <!-- Modal Alasan Konfirmasi -->
        <div x-show="showModal"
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
             aria-label="Konfirmasi Alasan Wawancara">
            <div @click.outside="showModal = false" class="w-full max-w-md swiss-modal p-6">
                <div class="flex items-center justify-between pb-3 border-b border-rule-subtle mb-4">
                    <h3 class="font-headline text-base font-bold text-ink" x-text="modalTitle"></h3>
                    <button type="button" @click="showModal = false" class="w-8 h-8 rounded-lg flex items-center justify-center text-ink-muted hover:text-ink hover:bg-surface-subtle transition-colors" aria-label="Tutup">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                    </button>
                </div>

                <form :action="`/member/jadwal-interview/${modalInterviewId}/confirm`" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="status" :value="modalStatus">

                    <div>
                        <label for="alasan" class="block text-xs font-semibold text-ink-secondary mb-1.5">
                            Alasan Wajib Diisi *
                        </label>
                        <textarea name="alasan" id="alasan" rows="4" required
                                  placeholder="Jelaskan kendala Anda secara profesional..."
                                  class="w-full swiss-input"></textarea>
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" @click="showModal = false" class="min-h-[40px] px-4 py-2 swiss-btn-secondary text-xs">
                            Batal
                        </button>
                        <button type="submit" class="min-h-[40px] px-5 py-2 swiss-btn-primary text-xs">
                            Kirim Konfirmasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
