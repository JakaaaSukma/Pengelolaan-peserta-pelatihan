<x-layouts.app title="Absensi Pelatihan - {{ $training->judul }}">
    <div class="space-y-8">
        <div class="flex items-center justify-between gap-4">
            <div class="flex items-center gap-2 text-xs font-medium text-ink-muted min-w-0">
                <x-skiper40 variant="000" href="{{ route('trainer.trainings.index') }}" class="hover:text-ink flex items-center gap-1.5 shrink-0">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                    <span>Daftar Pelatihan</span>
                </x-skiper40>
                <span>/</span>
                <span class="text-ink font-semibold truncate">{{ $training->judul }}</span>
            </div>
            <x-svg-follow-scroll variant="tracker" label="Progres Input" />
        </div>

        <div class="swiss-panel border-t-2 border-t-accent p-6 md:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-lg bg-accent-subtle text-accent-text border border-accent/25">
                        {{ $training->display_code }}
                    </span>
                    <x-badge-status :status="$training->tipe" />
                    <span class="text-xs text-ink-secondary">Instruktur: <strong class="text-ink">{{ $training->trainer->name }}</strong></span>
                </div>
                <h1 class="font-headline text-2xl sm:text-3xl font-bold tracking-tight text-ink">
                    {{ $training->judul }}
                </h1>
                <p class="text-sm text-ink-secondary max-w-[65ch]">
                    {{ $training->materi }}
                </p>
                <div class="flex flex-wrap items-center gap-3 pt-2 font-mono text-xs text-ink-secondary tabular-nums">
                    <span>{{ $training->tanggal->format('d M Y') }}</span>
                    <span>·</span>
                    <span>{{ substr($training->jam_mulai, 0, 5) }} - {{ substr($training->jam_selesai, 0, 5) }} WIB</span>
                    <span>·</span>
                    <span class="font-sans">{{ $training->isOffline() ? ($training->lokasi ?? 'Lab') : ($training->platform ?? 'Meeting') }}</span>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row lg:flex-col items-stretch sm:items-center lg:items-end gap-3 shrink-0">
                <div class="p-5 rounded-2xl bg-surface-subtle border border-rule text-center min-w-[140px]">
                    <span class="font-mono text-3xl font-bold tabular-nums text-ink block">
                        {{ $training->attendances->count() }}
                    </span>
                    <span class="text-xs text-ink-muted font-medium mt-1 block">Total Peserta</span>
                </div>

                <form action="{{ route('trainer.trainings.reminder', $training->id) }}" method="POST" class="flex flex-col items-stretch lg:items-end gap-1">
                    @csrf
                    <button type="submit"
                            class="min-h-[42px] px-4 py-2 swiss-btn-primary text-xs font-semibold inline-flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">forward_to_inbox</span>
                        <span>Kirim Reminder Email</span>
                    </button>
                    @if($training->reminder_sent_at)
                        <span class="text-[11px] font-mono text-ink-muted">
                            Terakhir dikirim: {{ $training->reminder_sent_at->format('d M Y H:i') }}
                        </span>
                    @endif
                </form>
            </div>
        </div>

        <!-- Kode Absensi Unik Per Sesi (Online / Offline) -->
        <div class="swiss-panel p-6 md:p-8 space-y-6"
             x-data="{
                revealed: false,
                copied: false,
                codeValue: @js($attendanceCodePlain),
                copyCode() {
                    if (!this.codeValue) return;
                    navigator.clipboard.writeText(this.codeValue).then(() => {
                        this.copied = true;
                        setTimeout(() => { this.copied = false; }, 2200);
                    });
                }
             }">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-rule-subtle">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="text-xs font-semibold uppercase tracking-wider text-accent-text">Kode Absensi Sesi ({{ strtoupper($training->tipe) }})</span>
                        <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-status-success-subtle text-status-success border border-status-success/25">
                            Enkripsi AES-256 · Khusus Sesi Ini
                        </span>
                    </div>
                    <h2 class="font-headline text-xl font-bold text-ink">Kode Verifikasi Kehadiran Peserta</h2>
                    <p class="text-xs text-ink-secondary mt-1">
                        Bagikan kode ini kepada peserta agar dapat melakukan absensi mandiri pada sesi {{ $training->isOffline() ? 'tatap muka' : 'online' }} ini. Anda dapat mengubah kode kapan saja dan tiap sesi memiliki kode unik berbeda.
                    </p>
                </div>
                @if($training->attendance_code_updated_at)
                    <span class="font-mono text-[11px] text-ink-muted shrink-0">
                        Diperbarui: {{ $training->attendance_code_updated_at->format('d M Y, H:i') }}
                    </span>
                @endif
            </div>

            <div class="p-5 rounded-2xl bg-surface-subtle/70 border border-rule flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="space-y-1">
                    <span class="text-xs font-semibold text-ink-muted block">Kode Absensi Aktif Sesi Ini</span>
                    <div class="font-mono text-2xl font-bold tracking-wider text-ink select-all">
                        <span x-show="revealed" style="display: none;" x-text="codeValue"></span>
                        <span x-show="!revealed" aria-label="Kode sesi disamarkan">{{ str_repeat('•', max(8, strlen($attendanceCodePlain ?? ''))) }}</span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    <button type="button"
                            @click="revealed = !revealed"
                            class="min-h-[42px] px-4 py-2 swiss-btn-secondary text-xs font-semibold inline-flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]" x-text="revealed ? 'visibility_off' : 'visibility'" aria-hidden="true"></span>
                        <span x-text="revealed ? 'Sembunyikan' : 'Tampilkan Kode'"></span>
                    </button>
                    <button type="button"
                            @click="copyCode()"
                            class="min-h-[42px] px-4 py-2 swiss-btn-primary text-xs font-semibold inline-flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]" x-text="copied ? 'check' : 'content_copy'" aria-hidden="true"></span>
                        <span x-text="copied ? 'Kode Disalin!' : 'Salin Kode'"></span>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-end">
                <form action="{{ route('trainer.trainings.update-attendance-code', $training->id) }}" method="POST" class="lg:col-span-8 flex flex-col sm:flex-row items-stretch sm:items-end gap-3">
                    @csrf
                    @method('PUT')
                    <div class="flex-1 space-y-1.5">
                        <label for="attendance_code" class="block text-xs font-semibold text-ink-secondary">
                            Ubah ke Kode Kustom (Min. 4 karakter)
                        </label>
                        <input type="text"
                               name="attendance_code"
                               id="attendance_code"
                               required
                               minlength="4"
                               maxlength="32"
                               pattern="[A-Za-z0-9\-_]+"
                               placeholder="Mis: SESI-PAGI-01"
                               class="w-full swiss-input uppercase font-mono">
                    </div>
                    <button type="submit" class="min-h-[44px] px-5 py-2.5 swiss-btn-secondary text-xs font-semibold inline-flex items-center justify-center gap-1.5 shrink-0">
                        <span class="material-symbols-outlined text-[16px] text-accent-text" aria-hidden="true">vpn_key</span>
                        <span>Simpan Kode Baru</span>
                    </button>
                </form>

                <form action="{{ route('trainer.trainings.regenerate-attendance-code', $training->id) }}" method="POST" class="lg:col-span-4">
                    @csrf
                    <button type="submit" class="w-full min-h-[44px] px-5 py-2.5 swiss-btn-primary text-xs font-semibold inline-flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">autorenew</span>
                        <span>Acak Kode Baru</span>
                    </button>
                </form>
            </div>
        </div>

        @if($training->modules->count() > 0)
            <div class="swiss-panel p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-rule-subtle">
                    <h3 class="font-headline text-sm font-bold text-ink">
                        Modul Terlampir ({{ $training->modules->count() }})
                    </h3>
                    <x-skiper40 variant="001" href="{{ route('trainer.modules.index') }}" class="text-xs font-semibold text-accent-text">
                        Kelola Semua Modul
                    </x-skiper40>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                    @foreach($training->modules as $m)
                        <div class="p-3.5 rounded-xl bg-surface-subtle border border-rule flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5 truncate">
                                <span class="material-symbols-outlined text-[18px] {{ $m->isPdf() ? 'text-accent-text' : 'text-status-warning' }}" aria-hidden="true">{{ $m->icon }}</span>
                                <div class="truncate">
                                    <span class="font-semibold text-xs text-ink block truncate">{{ $m->judul }}</span>
                                    <span class="font-mono text-[10px] text-ink-muted uppercase">{{ $m->file_type }} · {{ $m->formatted_file_size }}</span>
                                </div>
                            </div>
                            <a href="{{ route('trainer.modules.download', $m->id) }}" class="w-8 h-8 swiss-btn-secondary shrink-0 flex items-center justify-center" title="Unduh Modul" aria-label="Unduh modul {{ $m->judul }}">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">download</span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="swiss-panel p-6 md:p-8">
            <div class="pb-4 border-b border-rule-subtle mb-6">
                <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted block mb-1">01 · Penilaian & Kehadiran</span>
                <h2 class="font-headline text-xl font-bold text-ink">Absensi & Nilai Evaluasi Peserta</h2>
                <p class="text-xs text-ink-secondary mt-1">
                    Perbarui kehadiran, berikan nilai (0 sampai 100), dan masukan catatan perkembangan untuk buku saku digital peserta.
                </p>
            </div>

            <form action="{{ route('trainer.trainings.update-attendance', $training->id) }}" method="POST">
                @csrf
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-rule text-xs font-semibold text-ink-muted">
                                <th class="py-3 px-4">Nama Peserta</th>
                                <th class="py-3 px-4 w-44">Kehadiran</th>
                                <th class="py-3 px-4 w-32">Nilai (0-100)</th>
                                <th class="py-3 px-4">Catatan Evaluasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-rule-subtle text-xs sm:text-sm">
                            @forelse($training->attendances as $att)
                                <tr class="hover:bg-surface-subtle/70 transition-colors">
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $att->member->avatar_url }}" alt="{{ $att->member->name }}" width="34" height="34" class="w-8 h-8 rounded-xl object-cover border border-rule">
                                            <div>
                                                <span class="font-semibold text-ink block">{{ $att->member->name }}</span>
                                                <span class="text-xs text-ink-muted block">{{ $att->member->profile?->jurusan ?? 'Peserta' }}</span>
                                                @if($att->checked_in_at)
                                                    <span class="font-mono text-[10px] text-status-success block">Absen kode: {{ $att->checked_in_at->format('d M Y H:i') }}</span>
                                                @endif
                                                @if($att->status_kehadiran === 'reschedule')
                                                    <span class="text-[11px] text-status-warning block mt-0.5">
                                                        Reschedule diajukan{{ $att->reschedule_reason ? ': ' . $att->reschedule_reason : '' }} (menunggu dihubungi kembali)
                                                    </span>
                                                @elseif($att->status_kehadiran === 'ditolak' && $att->rejection_reason)
                                                    <span class="text-[11px] text-status-danger block mt-0.5">
                                                        Ditolak member: {{ $att->rejection_reason }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <select name="attendances[{{ $att->id }}][status_kehadiran]"
                                                aria-label="Kehadiran {{ $att->member->name }}"
                                                class="w-full swiss-input text-xs py-2">
                                            <option value="belum_mulai" {{ $att->status_kehadiran === 'belum_mulai' ? 'selected' : '' }}>Belum Mulai</option>
                                            <option value="hadir" {{ $att->status_kehadiran === 'hadir' ? 'selected' : '' }}>Hadir</option>
                                            <option value="izin" {{ $att->status_kehadiran === 'izin' ? 'selected' : '' }}>Izin</option>
                                            <option value="sakit" {{ $att->status_kehadiran === 'sakit' ? 'selected' : '' }}>Sakit</option>
                                            <option value="alpa" {{ $att->status_kehadiran === 'alpa' ? 'selected' : '' }}>Alpa</option>
                                            <option value="reschedule" {{ $att->status_kehadiran === 'reschedule' ? 'selected' : '' }}>Reschedule</option>
                                            <option value="ditolak" {{ $att->status_kehadiran === 'ditolak' ? 'selected' : '' }}>Ditolak Member</option>
                                        </select>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <input type="number"
                                               min="0"
                                               max="100"
                                               aria-label="Nilai {{ $att->member->name }}"
                                               name="attendances[{{ $att->id }}][nilai]"
                                               value="{{ $att->nilai }}"
                                               placeholder="0-100"
                                               class="w-full swiss-input text-xs py-2 text-center font-mono font-semibold tabular-nums">
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <input type="text"
                                               aria-label="Catatan {{ $att->member->name }}"
                                               name="attendances[{{ $att->id }}][catatan]"
                                               value="{{ $att->catatan }}"
                                               placeholder="Catatan keaktifan atau pemahaman materi..."
                                               class="w-full swiss-input text-xs py-2">
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-8 text-ink-muted text-xs">
                                        Belum ada peserta yang terdaftar pada modul ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($training->attendances->count() > 0)
                    <div class="flex justify-end pt-6 border-t border-rule-subtle mt-6">
                        <button type="submit" class="group min-h-[44px] px-6 py-2.5 swiss-btn-primary text-xs sm:text-sm flex items-center gap-2">
                            <x-animated-icon name="check" />
                            <span>Simpan Rekap Absensi & Nilai</span>
                        </button>
                    </div>
                @endif
            </form>
        </div>
    </div>
</x-layouts.app>
