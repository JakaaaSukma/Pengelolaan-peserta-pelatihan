<x-layouts.app title="Kelola Modul Pelatihan">
    <div class="space-y-8"
         x-data="{
            showUploadModal: false,
            showViewerModal: false,
            activeModul: {
                id: null,
                judul: '',
                deskripsi: '',
                kategori: '',
                tipe: 'pdf',
                isPdf: true,
                size: '',
                trainer: '',
                previewUrl: '',
                downloadUrl: ''
            },
            openViewer(data) {
                this.activeModul = { ...data };
                this.showViewerModal = true;
            }
         }">
        <!-- Header -->
        <div class="pb-6 border-b border-rule flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="font-mono text-[11px] font-semibold uppercase tracking-widest text-accent-text block mb-2">
                    Pusat Materi & Sumber Belajar
                </span>
                <h1 class="text-swiss-display text-ink">
                    Kelola Modul Pelatihan
                </h1>
                <p class="text-swiss-body text-ink-secondary mt-1.5 max-w-[65ch]">
                    Unggah materi presentasi (PPT/PPTX) dan panduan teknis (PDF) yang dapat dilihat langsung secara interaktif oleh peserta.
                </p>
            </div>

            <button type="button"
                    @click="showUploadModal = true"
                    class="px-5 py-2.5 swiss-btn-primary text-xs flex items-center gap-2 shrink-0">
                <span class="material-symbols-outlined text-[16px]">upload_file</span>
                <span>Unggah Modul Baru</span>
            </button>
        </div>

        <!-- Filter & Search Bar -->
        <div class="swiss-panel p-4">
            <form action="{{ route('trainer.modules.index') }}" method="GET" class="flex flex-col md:flex-row items-center gap-3">
                <div class="relative w-full md:flex-1">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-ink-muted text-[18px]">search</span>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari judul modul, materi, atau topik..."
                           class="w-full pl-9 pr-4 py-2 swiss-input">
                </div>

                <div class="flex items-center gap-2 w-full md:w-auto">
                    <select name="kategori" class="swiss-input py-2 px-3 w-1/2 md:w-auto" onchange="this.form.submit()">
                        <option value="all">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ request('kategori') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>

                    <select name="tipe" class="swiss-input py-2 px-3 w-1/2 md:w-auto" onchange="this.form.submit()">
                        <option value="all" {{ request('tipe') === 'all' ? 'selected' : '' }}>Semua Format</option>
                        <option value="pdf" {{ request('tipe') === 'pdf' ? 'selected' : '' }}>Dokumen PDF (.pdf)</option>
                        <option value="ppt" {{ request('tipe') === 'ppt' ? 'selected' : '' }}>Presentasi (.ppt / .pptx)</option>
                    </select>

                    @if(request()->anyFilled(['search', 'kategori', 'tipe']))
                        <a href="{{ route('trainer.modules.index') }}" class="p-2 swiss-btn-secondary" title="Reset Filter">
                            <span class="material-symbols-outlined text-[18px]">refresh</span>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Modules Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($modules as $modul)
                <div class="swiss-panel swiss-card-hover p-6 flex flex-col justify-between">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between gap-2 pb-3 border-b border-rule-subtle">
                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-none border font-mono text-[10px] font-semibold uppercase tracking-wider {{
                                $modul->isPdf()
                                    ? 'bg-accent-subtle text-accent-text border-accent/30'
                                    : 'bg-status-warning-subtle text-status-warning border-status-warning/30'
                            }}">
                                <span class="material-symbols-outlined text-[14px]">{{ $modul->icon }}</span>
                                <span>{{ strtoupper($modul->file_type) }}</span>
                            </span>

                            <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted">
                                {{ $modul->kategori }}
                            </span>
                        </div>

                        <div>
                            <h3 class="text-swiss-h2 text-ink leading-snug">
                                {{ $modul->judul }}
                            </h3>
                            <p class="text-xs text-ink-secondary mt-2 line-clamp-3 leading-relaxed">
                                {{ $modul->deskripsi ?? 'Tidak ada ringkasan deskripsi materi.' }}
                            </p>
                        </div>

                        @if($modul->training)
                            <div class="p-2.5 rounded-none bg-surface-subtle border border-rule-subtle text-[11px] text-ink-secondary flex items-center gap-2">
                                <span class="material-symbols-outlined text-[15px] text-accent-text shrink-0">calendar_month</span>
                                <span class="truncate">Sesi: <strong class="text-ink">{{ $modul->training->judul }}</strong></span>
                            </div>
                        @endif

                        <div class="pt-3 border-t border-rule-subtle flex items-center justify-between font-mono text-[11px] text-ink-muted tabular-nums">
                            <span>{{ $modul->formatted_file_size }}</span>
                            <span>{{ $modul->downloads_count }}x diunduh</span>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-t border-rule-subtle flex items-center gap-2">
                        <button type="button"
                                @click="openViewer({
                                    id: {{ $modul->id }},
                                    judul: '{{ addslashes($modul->judul) }}',
                                    deskripsi: '{{ addslashes($modul->deskripsi ?? '') }}',
                                    kategori: '{{ addslashes($modul->kategori) }}',
                                    tipe: '{{ $modul->file_type }}',
                                    isPdf: {{ $modul->isPdf() ? 'true' : 'false' }},
                                    size: '{{ $modul->formatted_file_size }}',
                                    trainer: '{{ addslashes($modul->trainer->name) }}',
                                    previewUrl: '{{ route('trainer.modules.preview', $modul->id) }}',
                                    downloadUrl: '{{ route('trainer.modules.download', $modul->id) }}'
                                })"
                                class="flex-1 py-2 px-3 swiss-btn-primary text-xs flex items-center justify-center gap-1.5">
                            <span class="material-symbols-outlined text-[16px]">visibility</span>
                            <span>Lihat Modul</span>
                        </button>

                        <a href="{{ route('trainer.modules.download', $modul->id) }}"
                           class="p-2 swiss-btn-secondary shrink-0"
                           title="Unduh Berkas">
                            <span class="material-symbols-outlined text-[17px]">download</span>
                        </a>

                        <form action="{{ route('trainer.modules.destroy', $modul->id) }}" method="POST"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus modul ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="p-2 rounded-none border border-rule bg-surface-elevated hover:bg-status-danger-subtle hover:border-status-danger text-ink-muted hover:text-status-danger transition-colors duration-120 shrink-0"
                                    title="Hapus Modul">
                                <span class="material-symbols-outlined text-[17px]">delete</span>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-16 text-center swiss-panel text-ink-muted">
                    <span class="material-symbols-outlined text-4xl mb-2 opacity-50">folder_open</span>
                    <p class="font-medium text-sm text-ink">Belum ada modul pelatihan yang diunggah.</p>
                    <p class="text-xs text-ink-muted mt-1">Klik tombol "Unggah Modul Baru" untuk menambahkan materi PPT atau PDF.</p>
                </div>
            @endforelse
        </div>

        <div class="pt-4">
            {{ $modules->links() }}
        </div>

        <!-- Direct In-Website Reader / Viewer Modal -->
        <div x-show="showViewerModal"
             x-transition:enter="transition ease-swiss duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-swiss duration-120"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center p-2 sm:p-4 md:p-6 bg-black/75">

            <div @click.outside="showViewerModal = false"
                 class="w-full max-w-6xl h-[92vh] swiss-modal flex flex-col overflow-hidden">

                <div class="px-5 py-3.5 bg-surface-elevated border-b border-rule flex items-center justify-between gap-4 shrink-0">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-8 h-8 rounded-none border flex items-center justify-center shrink-0 font-mono text-xs"
                              :class="activeModul.isPdf ? 'bg-accent-subtle text-accent-text border-accent/30' : 'bg-status-warning-subtle text-status-warning border-status-warning/30'">
                            <span class="material-symbols-outlined text-[18px]" x-text="activeModul.isPdf ? 'picture_as_pdf' : 'co_present'"></span>
                        </span>
                        <div class="min-w-0">
                            <h3 class="font-semibold text-sm sm:text-base truncate text-ink" x-text="activeModul.judul"></h3>
                            <div class="flex items-center gap-2 font-mono text-[11px] text-ink-muted">
                                <span x-text="activeModul.kategori"></span>
                                <span>/</span>
                                <span x-text="activeModul.trainer"></span>
                                <span>/</span>
                                <span x-text="activeModul.size"></span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <a :href="activeModul.previewUrl" target="_blank"
                           class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 swiss-btn-secondary text-xs"
                           title="Buka di Tab Baru">
                            <span class="material-symbols-outlined text-[15px]">open_in_new</span>
                            <span>Tab Baru</span>
                        </a>

                        <a :href="activeModul.downloadUrl"
                           class="flex items-center gap-1.5 px-3 py-1.5 swiss-btn-primary text-xs"
                           title="Unduh Berkas">
                            <span class="material-symbols-outlined text-[15px]">download</span>
                            <span class="hidden sm:inline">Unduh</span>
                        </a>

                        <button @click="showViewerModal = false"
                                class="p-1.5 swiss-btn-secondary ml-1"
                                aria-label="Tutup">
                            <span class="material-symbols-outlined text-[18px]">close</span>
                        </button>
                    </div>
                </div>

                <div class="flex-1 w-full h-full bg-surface overflow-hidden relative flex flex-col">
                    <template x-if="activeModul.isPdf">
                        <iframe :src="activeModul.previewUrl"
                                class="w-full h-full border-0"
                                title="Pratinjau Modul PDF"></iframe>
                    </template>

                    <template x-if="!activeModul.isPdf">
                        <div class="flex-1 flex flex-col justify-between p-6 md:p-10 overflow-y-auto">
                            <div class="max-w-4xl mx-auto w-full my-auto">
                                <div class="swiss-panel border-t-2 border-t-accent p-6 md:p-8 space-y-6">
                                    <div class="flex items-center justify-between pb-4 border-b border-rule-subtle">
                                        <span class="font-mono text-[11px] uppercase tracking-widest text-ink-muted">
                                            Slide Deck Viewer // Presentasi
                                        </span>
                                        <span class="font-mono text-[10px] px-2 py-0.5 rounded-none border border-status-warning/40 bg-status-warning-subtle text-status-warning font-semibold uppercase"
                                              x-text="activeModul.tipe"></span>
                                    </div>

                                    <div class="space-y-3">
                                        <span class="font-mono text-[11px] uppercase tracking-wider text-accent-text block"
                                              x-text="activeModul.kategori"></span>
                                        <h2 class="text-swiss-display text-ink"
                                            x-text="activeModul.judul"></h2>
                                        <p class="text-swiss-body text-ink-secondary max-w-[65ch]"
                                           x-text="activeModul.deskripsi"></p>
                                    </div>

                                    <div class="p-4 rounded-none bg-surface-subtle border border-rule space-y-2 text-xs">
                                        <span class="font-mono text-[10px] uppercase tracking-wider font-semibold text-ink block">
                                            Ringkasan Materi
                                        </span>
                                        <ul class="list-disc list-inside space-y-1 text-ink-secondary">
                                            <li>Disusun oleh instruktur: <strong class="text-ink" x-text="activeModul.trainer"></strong></li>
                                            <li>Format presentasi untuk sesi tatap muka dan daring.</li>
                                            <li>Berisi alur kerja, studi kasus industri, dan panduan praktik.</li>
                                        </ul>
                                    </div>

                                    <div class="pt-5 border-t border-rule-subtle flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                        <span class="font-mono text-[11px] text-status-success flex items-center gap-1.5">
                                            <span class="material-symbols-outlined text-[15px]">verified</span>
                                            <span>Siap ditinjau</span>
                                        </span>
                                        <div class="flex flex-wrap items-center gap-2.5">
                                            <a :href="`https://docs.google.com/viewer?url=${encodeURIComponent(window.location.origin + activeModul.previewUrl)}&embedded=true`"
                                               target="_blank"
                                               class="px-4 py-2 swiss-btn-secondary text-xs flex items-center gap-1.5">
                                                <span class="material-symbols-outlined text-[15px]">slideshow</span>
                                                <span>Buka Google Slide Viewer</span>
                                            </a>
                                            <a :href="activeModul.downloadUrl"
                                               class="px-4 py-2 swiss-btn-primary text-xs flex items-center gap-1.5">
                                                <span class="material-symbols-outlined text-[15px]">file_download</span>
                                                <span>Unduh File Asli</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- Upload Module Modal (Trainer) -->
        <div x-show="showUploadModal"
             x-transition:enter="transition ease-swiss duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-swiss duration-120"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60">
            <div @click.outside="showUploadModal = false" class="w-full max-w-lg swiss-modal p-6 md:p-8 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-4 border-b border-rule-subtle mb-5">
                    <div>
                        <h3 class="text-swiss-h3 text-ink">Unggah Modul Pelatihan</h3>
                        <p class="font-mono text-[11px] text-ink-muted mt-0.5">Format: PPT / PPTX / PDF (Maks. 25 MB)</p>
                    </div>
                    <button @click="showUploadModal = false" class="text-ink-muted hover:text-ink transition-colors" aria-label="Tutup">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>

                <form action="{{ route('trainer.modules.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label for="judul" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Judul Modul *</label>
                        <input type="text" name="judul" id="judul" required placeholder="Contoh: Modul Arsitektur Web & RESTful API" class="w-full swiss-input">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="kategori" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Kategori Bidang *</label>
                            <input type="text" name="kategori" id="kategori" required list="kategori-list" placeholder="Pilih / ketik kategori..." class="w-full swiss-input">
                            <datalist id="kategori-list">
                                <option value="Web Development">
                                <option value="UI/UX Design">
                                <option value="Persiapan Karir">
                                <option value="Soft Skill & Komunikasi">
                                <option value="Manajemen Proyek">
                                <option value="Database & Cloud">
                            </datalist>
                        </div>

                        <div>
                            <label for="training_id" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Terkait Sesi (Opsional)</label>
                            <select name="training_id" id="training_id" class="w-full swiss-input">
                                <option value="">-- Modul Mandiri (Umum) --</option>
                                @foreach($trainings as $t)
                                    <option value="{{ $t->id }}">{{ $t->tanggal->format('d/m/Y') }} - {{ $t->judul }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="deskripsi" class="block font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-secondary mb-1.5">Deskripsi & Pokok Bahasan</label>
                        <textarea name="deskripsi" id="deskripsi" rows="3" placeholder="Jelaskan ringkasan materi atau tujuan pembelajaran..." class="w-full swiss-input"></textarea>
                    </div>

                    <div class="p-4 rounded-none bg-surface-subtle border border-dashed border-rule-strong/40 text-center">
                        <label for="modul_file" class="cursor-pointer block">
                            <span class="material-symbols-outlined text-3xl text-accent-text mb-1">cloud_upload</span>
                            <span class="block text-xs font-semibold text-ink">Pilih Berkas Modul (PDF / PPT / PPTX)</span>
                            <span class="block font-mono text-[10px] text-ink-muted mt-0.5">Maks. 25 MB</span>
                        </label>
                        <input type="file" name="modul_file" id="modul_file" required accept=".pdf,.ppt,.pptx" class="mt-3 text-xs text-ink-secondary file:mr-2 file:py-1.5 file:px-3 file:rounded-none file:border file:border-rule file:text-xs file:font-semibold file:bg-surface-elevated file:text-ink hover:file:border-rule-strong cursor-pointer">
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-rule-subtle">
                        <button type="button" @click="showUploadModal = false" class="px-4 py-2 swiss-btn-secondary text-xs">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 swiss-btn-primary text-xs flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[15px]">check</span>
                            <span>Unggah Modul</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
