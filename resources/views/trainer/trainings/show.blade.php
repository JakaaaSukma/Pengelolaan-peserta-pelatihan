<x-layouts.app title="Absensi Pelatihan - {{ $training->judul }}">
    <div class="space-y-8">
        <!-- Back Navigation -->
        <div class="flex items-center gap-2 font-mono text-[11px] uppercase tracking-wider text-ink-muted">
            <a href="{{ route('trainer.trainings.index') }}" class="swiss-link hover:text-ink flex items-center gap-1">
                <span class="material-symbols-outlined text-[15px]">arrow_back</span>
                <span>Daftar Pelatihan</span>
            </a>
            <span>/</span>
            <span class="text-ink font-semibold truncate">{{ $training->judul }}</span>
        </div>

        <!-- Training Header Info -->
        <div class="swiss-panel border-t-2 border-t-accent p-6 md:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="flex flex-wrap items-center gap-2">
                    <x-badge-status :status="$training->tipe" />
                    <span class="font-mono text-[11px] text-ink-secondary">Instruktur: <strong class="text-ink">{{ $training->trainer->name }}</strong></span>
                </div>
                <h1 class="text-swiss-h1 md:text-swiss-display text-ink">
                    {{ $training->judul }}
                </h1>
                <p class="text-swiss-body text-ink-secondary max-w-[65ch]">
                    {{ $training->materi }}
                </p>
                <div class="flex flex-wrap items-center gap-4 pt-2 font-mono text-xs text-ink-secondary tabular-nums">
                    <span>{{ $training->tanggal->format('d M Y') }}</span>
                    <span>&bull;</span>
                    <span>{{ substr($training->jam_mulai, 0, 5) }}–{{ substr($training->jam_selesai, 0, 5) }} WIB</span>
                    <span>&bull;</span>
                    <span>{{ $training->isOffline() ? ($training->lokasi ?? 'Lab') : ($training->platform ?? 'Meeting') }}</span>
                </div>
            </div>

            <div class="p-4 rounded-none bg-surface-subtle border border-rule text-center shrink-0 min-w-[140px]">
                <span class="font-mono text-3xl font-semibold tabular-nums text-ink block">
                    {{ $training->attendances->count() }}
                </span>
                <span class="font-mono text-[10px] text-ink-muted font-semibold uppercase tracking-widest mt-1 block">Total Peserta</span>
            </div>
        </div>

        <!-- Attached Training Modules (PPT / PDF) -->
        @if($training->modules->count() > 0)
            <div class="swiss-panel p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-rule-subtle">
                    <h3 class="text-swiss-h3 text-ink font-mono uppercase tracking-wider text-xs">
                        Modul Terlampir ({{ $training->modules->count() }})
                    </h3>
                    <a href="{{ route('trainer.modules.index') }}" class="swiss-link font-mono text-[11px] font-semibold uppercase text-accent-text">
                        Kelola Semua Modul &rarr;
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                    @foreach($training->modules as $m)
                        <div class="p-3.5 rounded-none bg-surface-subtle border border-rule flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5 truncate">
                                <span class="material-symbols-outlined text-[18px] {{ $m->isPdf() ? 'text-accent-text' : 'text-status-warning' }}">{{ $m->icon }}</span>
                                <div class="truncate">
                                    <span class="font-semibold text-xs text-ink block truncate">{{ $m->judul }}</span>
                                    <span class="font-mono text-[10px] text-ink-muted uppercase">{{ $m->file_type }} &bull; {{ $m->formatted_file_size }}</span>
                                </div>
                            </div>
                            <a href="{{ route('trainer.modules.download', $m->id) }}" class="p-1.5 swiss-btn-secondary shrink-0" title="Unduh Modul">
                                <span class="material-symbols-outlined text-[16px]">download</span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Attendance & Scoring Mass Form -->
        <div class="swiss-panel p-6 md:p-8">
            <div class="pb-4 border-b border-rule-subtle mb-6">
                <span class="font-mono text-[10px] font-semibold uppercase tracking-widest text-ink-muted block mb-1">01 // Penilaian & Kehadiran</span>
                <h2 class="text-swiss-h1 text-ink">Absensi & Nilai Evaluasi Peserta</h2>
                <p class="text-xs text-ink-secondary mt-1">
                    Perbarui kehadiran, berikan nilai (0–100), dan masukan catatan perkembangan untuk buku saku digital peserta.
                </p>
            </div>

            <form action="{{ route('trainer.trainings.update-attendance', $training->id) }}" method="POST">
                @csrf
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-rule font-mono text-[11px] uppercase tracking-wider text-ink-muted">
                                <th class="py-3 px-4">Nama Peserta</th>
                                <th class="py-3 px-4 w-44">Kehadiran</th>
                                <th class="py-3 px-4 w-28">Nilai (0-100)</th>
                                <th class="py-3 px-4">Catatan Evaluasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-rule-subtle text-xs sm:text-sm">
                            @forelse($training->attendances as $att)
                                <tr class="hover:bg-surface-subtle transition-colors duration-120">
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $att->member->avatar_url }}" alt="{{ $att->member->name }}" class="w-8 h-8 rounded-none object-cover border border-rule">
                                            <div>
                                                <span class="font-semibold text-ink block">{{ $att->member->name }}</span>
                                                <span class="font-mono text-[11px] text-ink-muted">{{ $att->member->profile?->jurusan ?? 'Peserta' }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <select name="attendances[{{ $att->id }}][status_kehadiran]" class="w-full swiss-input text-xs py-1.5">
                                            <option value="belum_mulai" {{ $att->status_kehadiran === 'belum_mulai' ? 'selected' : '' }}>Belum Mulai</option>
                                            <option value="hadir" {{ $att->status_kehadiran === 'hadir' ? 'selected' : '' }}>Hadir</option>
                                            <option value="izin" {{ $att->status_kehadiran === 'izin' ? 'selected' : '' }}>Izin</option>
                                            <option value="sakit" {{ $att->status_kehadiran === 'sakit' ? 'selected' : '' }}>Sakit</option>
                                            <option value="alpa" {{ $att->status_kehadiran === 'alpa' ? 'selected' : '' }}>Alpa</option>
                                        </select>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <input type="number"
                                               min="0"
                                               max="100"
                                               name="attendances[{{ $att->id }}][nilai]"
                                               value="{{ $att->nilai }}"
                                               placeholder="0-100"
                                               class="w-full swiss-input text-xs py-1.5 text-center font-mono font-semibold tabular-nums">
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <input type="text"
                                               name="attendances[{{ $att->id }}][catatan]"
                                               value="{{ $att->catatan }}"
                                               placeholder="Catatan keaktifan atau pemahaman materi..."
                                               class="w-full swiss-input text-xs py-1.5">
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
                        <button type="submit" class="px-6 py-2.5 swiss-btn-primary text-xs sm:text-sm flex items-center gap-2">
                            <span class="material-symbols-outlined text-[16px]">save</span>
                            <span>Simpan Rekap Absensi & Nilai</span>
                        </button>
                    </div>
                @endif
            </form>
        </div>
    </div>
</x-layouts.app>
