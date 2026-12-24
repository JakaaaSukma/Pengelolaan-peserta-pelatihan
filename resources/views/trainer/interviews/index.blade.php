<x-layouts.app title="Kelola Interview">
    @php
        $interviewCatalog = $members->map(fn ($m) => [
            'id' => $m->id,
            'name' => $m->name,
            'email' => $m->email,
            'code_reff' => (string) ($m->profile?->code_reff ?? ''),
            'registered_date' => $m->created_at?->format('Y-m-d') ?? '',
            'registered_label' => $m->created_at?->format('d M Y') ?? '-',
        ])->values()->all();
    @endphp

    <div class="space-y-8"
         x-data="{
            showCreateModal: {{ $errors->hasAny(['member_id', 'member_ids', 'perusahaan', 'posisi', 'tanggal', 'jam', 'tipe', 'lokasi', 'link']) ? 'true' : 'false' }},
            showResultModal: false,
            selectedInterviewId: null,
            selectedCompany: '',
            selectedCandidate: '',
            currentHasil: 'belum_ada',
            currentFeedback: '',
            openResultModal(id, candidate, company, hasil, feedback) {
                this.selectedInterviewId = id;
                this.selectedCandidate = candidate;
                this.selectedCompany = company;
                this.currentHasil = hasil || 'belum_ada';
                this.currentFeedback = feedback || '';
                this.showResultModal = true;
            }
         }"
         @keydown.escape.window="showCreateModal = false; showResultModal = false">

        <div class="pb-6 border-b border-rule-subtle flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block mb-1.5">
                    Penyaluran Kerja
                </span>
                <h1 class="font-headline text-2xl sm:text-3xl font-bold tracking-tight text-ink">
                    Kelola Jadwal & Hasil Interview
                </h1>
                <p class="text-sm text-ink-secondary mt-1.5 max-w-[65ch]">
                    Jadwalkan wawancara mitra korporat, pantau konfirmasi kehadiran peserta secara langsung, serta catat hasil & feedback seleksi.
                </p>
            </div>

            <button type="button"
                    @click="showCreateModal = true"
                    class="min-h-[44px] px-5 py-2.5 swiss-btn-primary text-xs flex items-center gap-2 shrink-0">
                <span class="material-symbols-outlined text-[17px]" aria-hidden="true">add</span>
                <span>Jadwalkan Interview Baru</span>
            </button>
        </div>

        <div class="swiss-panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-rule text-xs font-semibold text-ink-muted bg-surface-subtle/60">
                            <th class="py-3.5 px-6">Kandidat Member</th>
                            <th class="py-3.5 px-4">Perusahaan & Posisi</th>
                            <th class="py-3.5 px-4">Jadwal & Metode</th>
                            <th class="py-3.5 px-4">Konfirmasi</th>
                            <th class="py-3.5 px-4">Hasil Seleksi</th>
                            <th class="py-3.5 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rule-subtle text-xs sm:text-sm">
                        @forelse($interviews as $inv)
                            <tr class="hover:bg-surface-subtle/70 transition-colors">
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $inv->member->avatar_url }}" alt="{{ $inv->member->name }}" width="34" height="34" class="w-8 h-8 rounded-xl object-cover border border-rule">
                                        <div>
                                            <a href="{{ route('trainer.members.show', $inv->member_id) }}" class="font-semibold text-ink hover:text-accent-text transition-colors block">
                                                {{ $inv->member->name }}
                                            </a>
                                            <span class="text-xs text-ink-muted">{{ $inv->member->profile?->jurusan ?? '-' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="font-semibold text-ink block">{{ $inv->perusahaan }}</span>
                                    <span class="text-xs text-accent-text font-medium">{{ $inv->posisi }}</span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap font-mono text-xs tabular-nums">
                                    <span class="text-ink block mb-1">{{ $inv->tanggal->format('d M Y') }} · {{ substr($inv->jam, 0, 5) }} WIB</span>
                                    <x-badge-status :status="$inv->tipe" />
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <x-badge-status :status="$inv->confirmation?->status ?? 'menunggu'" />
                                    @if($inv->confirmation && $inv->confirmation->alasan)
                                        <span class="block text-[11px] text-ink-muted truncate max-w-[140px] mt-1" title="{{ $inv->confirmation->alasan }}">
                                            "{{ $inv->confirmation->alasan }}"
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <x-badge-status :status="$inv->hasil" />
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap text-right space-x-1">
                                    <button type="button"
                                            @click="openResultModal({{ $inv->id }}, {{ \Illuminate\Support\Js::from($inv->member->name) }}, {{ \Illuminate\Support\Js::from($inv->perusahaan) }}, {{ \Illuminate\Support\Js::from($inv->hasil) }}, {{ \Illuminate\Support\Js::from($inv->feedback ?? '') }})"
                                            class="px-3.5 py-2 swiss-btn-secondary text-xs">
                                        Update Hasil
                                    </button>

                                    <form action="{{ route('trainer.interviews.destroy', $inv->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus jadwal interview ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-9 h-9 rounded-lg inline-flex items-center justify-center text-ink-muted hover:text-status-danger hover:bg-status-danger-subtle transition-colors" title="Hapus" aria-label="Hapus jadwal interview {{ $inv->member->name }}">
                                            <span class="material-symbols-outlined text-[17px]" aria-hidden="true">delete</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-12 text-ink-muted text-xs">
                                    Belum ada agenda interview kerja yang dibuat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($interviews->hasPages())
                <div class="p-4 border-t border-rule-subtle">
                    {{ $interviews->links() }}
                </div>
            @endif
        </div>

        <!-- Create Interview Modal -->
        <div x-show="showCreateModal"
             x-transition.opacity.duration.150ms
             style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70"
             role="dialog"
             aria-modal="true"
             aria-label="Jadwalkan Wawancara Kerja Baru">
            <div @click.outside="showCreateModal = false" class="w-full max-w-2xl swiss-modal p-6 max-h-[90vh] overflow-y-auto"
                 x-data="trainerSchedulePicker({
                    initialTipe: '{{ old('tipe', 'online') }}',
                    supportsAllScope: false,
                    members: @js($interviewCatalog),
                    initialSelectedIds: @js(array_map('intval', old('member_ids', []))),
                    lookupUrl: '{{ route('trainer.members.lookup-nik') }}'
                 })">
                <div class="flex items-center justify-between pb-3 border-b border-rule-subtle mb-4">
                    <h3 class="font-headline text-base font-bold text-ink">Jadwalkan Wawancara Kerja Baru</h3>
                    <button type="button" @click="showCreateModal = false" class="w-8 h-8 rounded-lg flex items-center justify-center text-ink-muted hover:text-ink hover:bg-surface-subtle transition-colors" aria-label="Tutup">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                    </button>
                </div>

                @if($errors->hasAny(['member_id', 'member_ids', 'perusahaan', 'posisi', 'tanggal', 'jam', 'tipe', 'lokasi', 'link']))
                    <div class="mb-4 p-3.5 rounded-xl bg-status-danger-subtle border border-status-danger/30 text-status-danger text-xs space-y-1" role="alert">
                        @foreach($errors->all() as $err)
                            <p>{{ $err }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('trainer.interviews.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <x-trainer.member-invite-picker
                        prefix="interview"
                        :supports-all-scope="false"
                        :code-reff-options="$codeReffOptions ?? []"
                        :total-count="count($interviewCatalog)"
                        heading="Pilih Kandidat Member (Bisa 1 atau Banyak) *"
                        subtitle="Input 1 atau banyak NIK untuk cek Nama & NIK sebelum menjadwalkan, atau pilih beberapa kandidat dari daftar." />

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="perusahaan" class="block text-xs font-semibold text-ink-secondary mb-1.5">Perusahaan Mitra *</label>
                            <input type="text" name="perusahaan" id="perusahaan" required value="{{ old('perusahaan') }}" placeholder="Contoh: PT Astra International" class="w-full swiss-input">
                        </div>
                        <div>
                            <label for="posisi" class="block text-xs font-semibold text-ink-secondary mb-1.5">Posisi / Jabatan *</label>
                            <input type="text" name="posisi" id="posisi" required value="{{ old('posisi') }}" placeholder="Contoh: Junior Developer" class="w-full swiss-input">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="tanggal" class="block text-xs font-semibold text-ink-secondary mb-1.5">Tanggal *</label>
                            <input type="date" name="tanggal" id="tanggal" required value="{{ old('tanggal') }}" class="w-full swiss-input font-mono tabular-nums">
                        </div>
                        <div>
                            <label for="jam" class="block text-xs font-semibold text-ink-secondary mb-1.5">Jam Wawancara *</label>
                            <input type="time" name="jam" id="jam" required value="{{ old('jam', '10:00') }}" class="w-full swiss-input font-mono tabular-nums">
                        </div>
                    </div>

                    <div>
                        <label for="tipe" class="block text-xs font-semibold text-ink-secondary mb-1.5">Tipe Interview *</label>
                        <select name="tipe" id="tipe" x-model="tipe" required class="w-full swiss-input">
                            <option value="online">Online (Google Meet / Zoom)</option>
                            <option value="offline">Offline (Tatap Muka di Lokasi Kantor)</option>
                        </select>
                    </div>

                    <div x-show="tipe === 'online'">
                        <label for="link" class="block text-xs font-semibold text-ink-secondary mb-1.5">Tautan Link Video Conference</label>
                        <input type="url" name="link" id="link" value="{{ old('link') }}" placeholder="https://meet.google.com/xyz" class="w-full swiss-input font-mono">
                    </div>

                    <div x-show="tipe === 'offline'" style="display: none;">
                        <label for="lokasi" class="block text-xs font-semibold text-ink-secondary mb-1.5">Alamat Kantor / Lokasi Interview</label>
                        <input type="text" name="lokasi" id="lokasi" value="{{ old('lokasi') }}" placeholder="Gedung Menara X lt. 10, Jakarta" class="w-full swiss-input">
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-rule-subtle">
                        <button type="button" @click="showCreateModal = false" class="min-h-[40px] px-4 py-2 swiss-btn-secondary text-xs">
                            Batal
                        </button>
                        <button type="submit"
                                :disabled="isSubmitBlocked"
                                class="min-h-[40px] px-5 py-2 swiss-btn-primary text-xs disabled:opacity-50 disabled:cursor-not-allowed">
                            Simpan &amp; Notifikasi
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Update Result Modal -->
        <div x-show="showResultModal"
             x-transition.opacity.duration.150ms
             style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70"
             role="dialog"
             aria-modal="true"
             aria-label="Pembaruan Hasil Interview">
            <div @click.outside="showResultModal = false" class="w-full max-w-md swiss-modal p-6">
                <div class="flex items-center justify-between pb-3 border-b border-rule-subtle mb-4">
                    <h3 class="font-headline text-base font-bold text-ink">Pembaruan Hasil Interview</h3>
                    <button type="button" @click="showResultModal = false" class="w-8 h-8 rounded-lg flex items-center justify-center text-ink-muted hover:text-ink hover:bg-surface-subtle transition-colors" aria-label="Tutup">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                    </button>
                </div>

                <form :action="`/trainer/interviews/${selectedInterviewId}/result`" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <span class="text-xs text-ink-muted block mb-0.5">Kandidat</span>
                        <strong class="text-sm text-ink" x-text="`${selectedCandidate} (${selectedCompany})`"></strong>
                    </div>

                    <div>
                        <label for="hasil" class="block text-xs font-semibold text-ink-secondary mb-1.5">Hasil Seleksi Wawancara *</label>
                        <select name="hasil" id="hasil" x-model="currentHasil" required class="w-full swiss-input">
                            <option value="belum_ada">Belum Ada Keputusan</option>
                            <option value="menunggu_hasil">Sedang Menunggu Hasil</option>
                            <option value="lolos">Lolos (Diterima / Offering)</option>
                            <option value="tidak_lolos">Tidak Lolos</option>
                        </select>
                    </div>

                    <div>
                        <label for="feedback" class="block text-xs font-semibold text-ink-secondary mb-1.5">Feedback Rekruter / Evaluasi</label>
                        <textarea name="feedback" id="feedback" x-model="currentFeedback" rows="4" placeholder="Masukan dan evaluasi wawancara untuk buku saku kandidat..." class="w-full swiss-input"></textarea>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-rule-subtle">
                        <button type="button" @click="showResultModal = false" class="min-h-[40px] px-4 py-2 swiss-btn-secondary text-xs">
                            Batal
                        </button>
                        <button type="submit" class="min-h-[40px] px-5 py-2 swiss-btn-primary text-xs">
                            Simpan Hasil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
