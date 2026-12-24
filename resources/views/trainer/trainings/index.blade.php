<x-layouts.app title="Kelola Pelatihan">
    @php
        $inviteCatalog = $inviteMembers->map(fn ($m) => [
            'id' => $m->id,
            'name' => $m->name,
            'email' => $m->email,
            'code_reff' => (string) ($m->profile?->code_reff ?? ''),
            'registered_date' => $m->created_at?->format('Y-m-d') ?? '',
            'registered_label' => $m->created_at?->format('d M Y') ?? '-',
        ])->values()->all();
    @endphp

    <div class="space-y-8"
         x-data="{ showCreateModal: {{ $errors->hasAny(['session_code', 'judul', 'materi', 'tipe', 'tanggal', 'jam_mulai', 'jam_selesai', 'lokasi', 'platform', 'link_meeting', 'attendance_code', 'invite_scope', 'member_ids']) ? 'true' : 'false' }} }"
         @keydown.escape.window="showCreateModal = false">

        <div class="pb-6 border-b border-rule-subtle flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block mb-1.5">
                    Kurikulum Vokasi
                </span>
                <h1 class="font-headline text-2xl sm:text-3xl font-bold tracking-tight text-ink">
                    Kelola Jadwal Pelatihan
                </h1>
                <p class="text-sm text-ink-secondary mt-1.5 max-w-[65ch]">
                    Buat jadwal kelas workshop tatap muka atau webinar daring, undang peserta tertentu, serta input absensi dan nilai.
                </p>
            </div>

            <button type="button"
                    @click="showCreateModal = true"
                    class="min-h-[44px] px-5 py-2.5 swiss-btn-primary text-xs flex items-center gap-2 shrink-0">
                <span class="material-symbols-outlined text-[17px]" aria-hidden="true">add</span>
                <span>Buat Jadwal Baru</span>
            </button>
        </div>

        <form action="{{ route('trainer.trainings.index') }}" method="GET" class="swiss-panel p-4 flex flex-col sm:flex-row items-center gap-3">
            <div class="relative flex-1 w-full">
                <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-ink-muted text-[18px]" aria-hidden="true">search</span>
                <input type="text"
                       name="q"
                       value="{{ $search ?? '' }}"
                       aria-label="Cari tanda sesi (#plth01) atau judul pelatihan"
                       placeholder="Cari tanda sesi (mis: #plth01) atau judul pelatihan..."
                       class="w-full pl-11 pr-4 py-2.5 swiss-input text-xs sm:text-sm">
            </div>
            <button type="submit" class="w-full sm:w-auto min-h-[42px] px-5 py-2 swiss-btn-primary text-xs">Cari Sesi</button>
            @if(!empty($search))
                <a href="{{ route('trainer.trainings.index') }}" class="w-full sm:w-auto min-h-[42px] px-4 py-2 swiss-btn-secondary text-xs flex items-center justify-center">Reset</a>
            @endif
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($trainings as $t)
                <div class="swiss-panel swiss-card-hover p-6 flex flex-col justify-between gap-4">
                    <div>
                        <div class="flex items-center justify-between gap-2 pb-3 border-b border-rule-subtle mb-4">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-lg bg-accent-subtle text-accent-text border border-accent/25">
                                    {{ $t->display_code }}
                                </span>
                                <x-badge-status :status="$t->tipe" />
                                @if($t->is_invite_only)
                                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-surface-subtle text-ink-secondary border border-rule">
                                        Undangan Khusus
                                    </span>
                                @endif
                            </div>
                            <span class="font-mono text-xs tabular-nums text-ink-muted shrink-0">{{ $t->attendances->count() }} Peserta</span>
                        </div>

                        <h3 class="font-headline text-lg font-bold text-ink mb-2 leading-snug">
                            {{ $t->judul }}
                        </h3>
                        <p class="text-xs sm:text-sm text-ink-secondary line-clamp-2 mb-4 leading-relaxed max-w-[60ch]">
                            {{ $t->materi }}
                        </p>

                        <div class="pt-3 border-t border-rule-subtle text-xs space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-ink-muted">Tanggal</span>
                                <span class="font-mono font-semibold tabular-nums text-ink">{{ $t->tanggal->format('d M Y') }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-ink-muted">Waktu</span>
                                <span class="font-mono font-semibold tabular-nums text-ink">{{ substr($t->jam_mulai, 0, 5) }} - {{ substr($t->jam_selesai, 0, 5) }} WIB</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-ink-muted">{{ $t->isOffline() ? 'Lokasi' : 'Platform' }}</span>
                                <span class="text-ink-secondary">{{ $t->isOffline() ? ($t->lokasi ?? 'Workshop Lab') : ($t->platform ?? 'Online Meeting') }}</span>
                            </div>
                            <div class="flex items-center justify-between pt-1.5 border-t border-rule-subtle">
                                <span class="text-ink-muted">Kode Absensi Sesi</span>
                                <span class="font-mono text-[11px] font-semibold text-accent-text">{{ $t->attendance_code_hint ?? 'Aktif' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-rule-subtle flex items-center justify-between">
                        <form action="{{ route('trainer.trainings.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus jadwal pelatihan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-9 h-9 rounded-lg flex items-center justify-center text-status-danger hover:bg-status-danger-subtle transition-colors" title="Hapus Jadwal" aria-label="Hapus jadwal {{ $t->judul }}">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                            </button>
                        </form>

                        <a href="{{ route('trainer.trainings.show', $t->id) }}" class="min-h-[40px] px-4 py-2 swiss-btn-primary text-xs flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">fact_check</span>
                            <span>Absensi &amp; Nilai</span>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-2 text-center py-16 text-ink-muted swiss-panel">
                    <span class="material-symbols-outlined text-4xl mb-2 opacity-50" aria-hidden="true">calendar_month</span>
                    <p class="text-sm font-medium text-ink">Belum ada jadwal pelatihan yang dibuat.</p>
                </div>
            @endforelse
        </div>

        @if($trainings->hasPages())
            <div class="pt-2">
                {{ $trainings->links() }}
            </div>
        @endif

        <!-- Create Training Modal -->
        <div x-show="showCreateModal"
             x-transition.opacity.duration.150ms
             style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70"
             role="dialog"
             aria-modal="true"
             aria-label="Buat Jadwal Pelatihan Baru">
            <div @click.outside="showCreateModal = false" class="w-full max-w-2xl swiss-modal p-6 max-h-[90vh] overflow-y-auto"
                 x-data="trainerSchedulePicker({
                    initialTipe: '{{ old('tipe', 'offline') }}',
                    supportsAllScope: true,
                    initialInviteScope: '{{ old('invite_scope', 'selected') }}',
                    members: @js($inviteCatalog),
                    initialSelectedIds: @js(array_map('intval', old('member_ids', []))),
                    lookupUrl: '{{ route('trainer.members.lookup-nik') }}'
                 })">
                <div class="flex items-center justify-between pb-3 border-b border-rule-subtle mb-4">
                    <h3 class="font-headline text-base font-bold text-ink">Buat Jadwal Pelatihan Baru</h3>
                    <button type="button" @click="showCreateModal = false" class="w-8 h-8 rounded-lg flex items-center justify-center text-ink-muted hover:text-ink hover:bg-surface-subtle transition-colors" aria-label="Tutup">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                    </button>
                </div>

                @if($errors->any())
                    <div class="mb-4 p-3.5 rounded-xl bg-status-danger-subtle border border-status-danger/30 text-status-danger text-xs space-y-1" role="alert">
                        @foreach($errors->all() as $err)
                            <p>{{ $err }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('trainer.trainings.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label for="session_code" class="block text-xs font-semibold text-ink-secondary mb-1.5">Tanda Kelas</label>
                            <input type="text" name="session_code" id="session_code" maxlength="20" value="{{ old('session_code') }}" placeholder="Otomatis (#plth...)" class="w-full swiss-input font-mono lowercase">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="judul" class="block text-xs font-semibold text-ink-secondary mb-1.5">Judul Pelatihan *</label>
                            <input type="text" name="judul" id="judul" required value="{{ old('judul') }}" placeholder="Contoh: Laravel Architecture & API" class="w-full swiss-input">
                        </div>
                    </div>

                    <div>
                        <label for="materi" class="block text-xs font-semibold text-ink-secondary mb-1.5">Ringkasan Materi *</label>
                        <textarea name="materi" id="materi" rows="3" required placeholder="Rincian materi modul yang diajarkan..." class="w-full swiss-input">{{ old('materi') }}</textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="tipe" class="block text-xs font-semibold text-ink-secondary mb-1.5">Metode *</label>
                            <select name="tipe" id="tipe" x-model="tipe" required class="w-full swiss-input">
                                <option value="offline">Offline (Tatap Muka)</option>
                                <option value="online">Online (Virtual Webinar)</option>
                            </select>
                        </div>
                        <div>
                            <label for="tanggal" class="block text-xs font-semibold text-ink-secondary mb-1.5">Tanggal *</label>
                            <input type="date" name="tanggal" id="tanggal" required value="{{ old('tanggal') }}" class="w-full swiss-input font-mono tabular-nums">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="jam_mulai" class="block text-xs font-semibold text-ink-secondary mb-1.5">Jam Mulai *</label>
                            <input type="time" name="jam_mulai" id="jam_mulai" required value="{{ old('jam_mulai', '09:00') }}" class="w-full swiss-input font-mono tabular-nums">
                        </div>
                        <div>
                            <label for="jam_selesai" class="block text-xs font-semibold text-ink-secondary mb-1.5">Jam Selesai *</label>
                            <input type="time" name="jam_selesai" id="jam_selesai" required value="{{ old('jam_selesai', '16:00') }}" class="w-full swiss-input font-mono tabular-nums">
                        </div>
                    </div>

                    <div x-show="tipe === 'offline'">
                        <label for="lokasi" class="block text-xs font-semibold text-ink-secondary mb-1.5">Lokasi / Ruangan</label>
                        <input type="text" name="lokasi" id="lokasi" value="{{ old('lokasi') }}" placeholder="Contoh: Ruang Workshop Lab Komputer 2" class="w-full swiss-input">
                    </div>

                    <div x-show="tipe === 'online'" style="display: none;" class="space-y-3">
                        <div>
                            <label for="platform" class="block text-xs font-semibold text-ink-secondary mb-1.5">Platform Webinar</label>
                            <input type="text" name="platform" id="platform" value="{{ old('platform') }}" placeholder="Contoh: Zoom Workplace / Google Meet" class="w-full swiss-input">
                        </div>
                        <div>
                            <label for="link_meeting" class="block text-xs font-semibold text-ink-secondary mb-1.5">Tautan Link Meeting</label>
                            <input type="url" name="link_meeting" id="link_meeting" value="{{ old('link_meeting') }}" placeholder="https://meet.google.com/xyz" class="w-full swiss-input font-mono">
                        </div>
                    </div>

                    <div>
                        <label for="create_attendance_code" class="block text-xs font-semibold text-ink-secondary mb-1.5">
                            Kode Absensi Sesi <span class="font-normal text-ink-muted">(Opsional: otomatis dibuat acak unik jika dikosongkan)</span>
                        </label>
                        <input type="text"
                               name="attendance_code"
                               id="create_attendance_code"
                               value="{{ old('attendance_code') }}"
                               minlength="4"
                               maxlength="32"
                               pattern="[A-Za-z0-9\-_]+"
                               placeholder="Kosongkan untuk kode acak otomatis"
                               class="w-full swiss-input uppercase font-mono">
                    </div>

                    <!-- Peserta yang Diundang (NIK Batch Lookup + Filter Daftar) -->
                    <x-trainer.member-invite-picker
                        prefix="invite"
                        :supports-all-scope="true"
                        :code-reff-options="$codeReffOptions"
                        :total-count="count($inviteCatalog)"
                        heading="Peserta yang Diundang *"
                        subtitle="Hanya peserta terundang yang melihat sesi ini & menerima notifikasi email. Bisa input 1 atau banyak NIK sekaligus." />

                    <div class="flex justify-end gap-3 pt-4 border-t border-rule-subtle">
                        <button type="button" @click="showCreateModal = false" class="min-h-[40px] px-4 py-2 swiss-btn-secondary text-xs">
                            Batal
                        </button>
                        <button type="submit"
                                :disabled="isSubmitBlocked"
                                class="min-h-[40px] px-5 py-2 swiss-btn-primary text-xs disabled:opacity-50 disabled:cursor-not-allowed">
                            Simpan &amp; Bagikan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
