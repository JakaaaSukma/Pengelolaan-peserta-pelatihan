<x-layouts.app title="Kelola Pelatihan">
    <div class="space-y-8" x-data="{ showCreateModal: false }">
        <!-- Header -->
        <div class="pb-6 border-b border-rule flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="font-mono text-[11px] font-semibold uppercase tracking-widest text-accent-text block mb-2">
                    Kurikulum Vokasi
                </span>
                <h1 class="text-swiss-display text-ink">
                    Kelola Jadwal Pelatihan
                </h1>
                <p class="text-swiss-body text-ink-secondary mt-1.5 max-w-[65ch]">
                    Buat jadwal kelas workshop tatap muka atau webinar daring, serta input absensi dan nilai peserta.
                </p>
            </div>

            <button type="button"
                    @click="showCreateModal = true"
                    class="px-5 py-2.5 swiss-btn-primary text-xs flex items-center gap-2 shrink-0">
                <span class="material-symbols-outlined text-[16px]">add</span>
                <span>Buat Jadwal Baru</span>
            </button>
        </div>

        <!-- Trainings Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($trainings as $t)
                <div class="swiss-panel swiss-card-hover p-6 flex flex-col justify-between gap-4">
                    <div>
                        <div class="flex items-center justify-between pb-3 border-b border-rule-subtle mb-4">
                            <x-badge-status :status="$t->tipe" />
                            <span class="font-mono text-[11px] tabular-nums text-ink-muted">{{ $t->attendances->count() }} Peserta</span>
                        </div>

                        <h3 class="text-swiss-h2 text-ink mb-2">
                            {{ $t->judul }}
                        </h3>
                        <p class="text-xs text-ink-secondary line-clamp-2 mb-4 leading-relaxed max-w-[60ch]">
                            {{ $t->materi }}
                        </p>

                        <div class="pt-3 border-t border-rule-subtle text-xs space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted">Tanggal</span>
                                <span class="font-mono font-medium tabular-nums text-ink">{{ $t->tanggal->format('d M Y') }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted">Waktu</span>
                                <span class="font-mono font-medium tabular-nums text-ink">{{ substr($t->jam_mulai, 0, 5) }}–{{ substr($t->jam_selesai, 0, 5) }} WIB</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted">{{ $t->isOffline() ? 'Lokasi' : 'Platform' }}</span>
                                <span class="text-ink-secondary">{{ $t->isOffline() ? ($t->lokasi ?? 'Workshop Lab') : ($t->platform ?? 'Online Meeting') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-rule-subtle flex items-center justify-between">
                        <form action="{{ route('trainer.trainings.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus jadwal pelatihan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 rounded-none text-status-danger hover:bg-status-danger-subtle transition-colors" title="Hapus Jadwal">
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                            </button>
                        </form>

                        <a href="{{ route('trainer.trainings.show', $t->id) }}" class="px-4 py-2 swiss-btn-primary text-xs flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[15px]">fact_check</span>
                            <span>Absensi & Nilai</span>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-2 text-center py-16 text-ink-muted swiss-panel">
                    <span class="material-symbols-outlined text-4xl mb-2 opacity-50">calendar_month</span>
                    <p class="text-sm font-medium">Belum ada jadwal pelatihan yang dibuat.</p>
                </div>
            @endforelse
        </div>

        @if($trainings->hasPages())
            <div class="pt-4">
                {{ $trainings->links() }}
            </div>
        @endif

        <!-- Create Training Modal -->
        <div x-show="showCreateModal"
             x-transition:enter="transition ease-swiss duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-swiss duration-120"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60">
            <div @click.outside="showCreateModal = false" class="w-full max-w-lg swiss-modal p-6 max-h-[90vh] overflow-y-auto"
                 x-data="{ tipe: 'offline' }">
                <div class="flex items-center justify-between pb-3 border-b border-rule-subtle mb-4">
                    <h3 class="text-swiss-h3 text-ink">Buat Jadwal Pelatihan Baru</h3>
                    <button @click="showCreateModal = false" class="text-ink-muted hover:text-ink transition-colors" aria-label="Tutup">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>

                <form action="{{ route('trainer.trainings.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="judul" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Judul Pelatihan *</label>
                        <input type="text" name="judul" id="judul" required placeholder="Contoh: Laravel Architecture & API" class="w-full swiss-input">
                    </div>

                    <div>
                        <label for="materi" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Ringkasan Materi *</label>
                        <textarea name="materi" id="materi" rows="3" required placeholder="Rincian materi modul yang diajarkan..." class="w-full swiss-input"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="tipe" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Metode *</label>
                            <select name="tipe" id="tipe" x-model="tipe" required class="w-full swiss-input">
                                <option value="offline">Offline (Tatap Muka)</option>
                                <option value="online">Online (Virtual Webinar)</option>
                            </select>
                        </div>
                        <div>
                            <label for="tanggal" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Tanggal *</label>
                            <input type="date" name="tanggal" id="tanggal" required class="w-full swiss-input font-mono tabular-nums">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="jam_mulai" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Jam Mulai *</label>
                            <input type="time" name="jam_mulai" id="jam_mulai" required value="09:00" class="w-full swiss-input font-mono tabular-nums">
                        </div>
                        <div>
                            <label for="jam_selesai" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Jam Selesai *</label>
                            <input type="time" name="jam_selesai" id="jam_selesai" required value="16:00" class="w-full swiss-input font-mono tabular-nums">
                        </div>
                    </div>

                    <div x-show="tipe === 'offline'">
                        <label for="lokasi" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Lokasi / Ruangan</label>
                        <input type="text" name="lokasi" id="lokasi" placeholder="Contoh: Ruang Workshop Lab Komputer 2" class="w-full swiss-input">
                    </div>

                    <div x-show="tipe === 'online'" style="display: none;" class="space-y-3">
                        <div>
                            <label for="platform" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Platform Webinar</label>
                            <input type="text" name="platform" id="platform" placeholder="Contoh: Zoom Workplace / Google Meet" class="w-full swiss-input">
                        </div>
                        <div>
                            <label for="link_meeting" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Tautan Link Meeting</label>
                            <input type="url" name="link_meeting" id="link_meeting" placeholder="https://meet.google.com/xyz" class="w-full swiss-input font-mono">
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-rule-subtle">
                        <button type="button" @click="showCreateModal = false" class="px-4 py-2 swiss-btn-secondary text-xs">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 swiss-btn-primary text-xs">
                            Simpan & Bagikan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
