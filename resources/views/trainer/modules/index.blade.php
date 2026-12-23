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
         }"
         @keydown.escape.window="showUploadModal = false; showViewerModal = false">

        <div class="pb-6 border-b border-rule-subtle flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block mb-1.5">
                    Pusat Materi & Sumber Belajar
                </span>
                <h1 class="font-headline text-2xl sm:text-3xl font-bold tracking-tight text-ink">
                    Kelola Modul Pelatihan
                </h1>
                <p class="text-sm text-ink-secondary mt-1.5 max-w-[65ch]">
                    Unggah materi presentasi (PPT/PPTX) dan panduan teknis (PDF) yang dapat dilihat langsung secara interaktif oleh peserta.
                </p>
            </div>

            <button type="button"
                    @click="showUploadModal = true"
                    class="min-h-[44px] px-5 py-2.5 swiss-btn-primary text-xs flex items-center gap-2 shrink-0">
                <span class="material-symbols-outlined text-[17px]" aria-hidden="true">upload_file</span>
                <span>Unggah Modul Baru</span>
            </button>
        </div>

        @if($modules->count() > 0)
            <x-perspective-carousel title="Pratinjau Katalog Materi (3D Deck)"
                                    subtitle="Perspective Carousel · Geser untuk melihat materi terunggah"
                                    :count="$modules->count()">
                @foreach($modules as $modul)
                    <div class="swiper-slide h-auto">
                        <div class="h-full min-h-[230px] p-6 rounded-2xl bg-surface-subtle/80 border border-rule flex flex-col justify-between gap-4">
                            <div class="space-y-3">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{
                                        $modul->isPdf()
                                            ? 'bg-accent-subtle text-accent-text border-accent/25'
                                            : 'bg-status-warning-subtle text-status-warning border-status-warning/25'
                                    }}">
                                        <span class="material-symbols-outlined text-[14px]" aria-hidden="true">{{ $modul->icon }}</span>
                                        <span>{{ strtoupper($modul->file_type) }}</span>
                                    </span>
                                    <span class="font-mono text-[11px] text-ink-muted tabular-nums">{{ $modul->downloads_count }}x unduh</span>
                                </div>
                                <h3 class="font-headline text-base font-bold text-ink leading-snug line-clamp-2">{{ $modul->judul }}</h3>
                                <p class="text-xs text-ink-secondary line-clamp-2">{{ $modul->deskripsi ?? 'Materi siap digunakan pada sesi pelatihan.' }}</p>
                            </div>
                            <div class="pt-3 border-t border-rule-subtle flex items-center justify-between">
                                <span class="text-xs text-ink-muted truncate">{{ $modul->kategori }}</span>
                                <button type="button"
                                        @click="openViewer({
                                            id: {{ $modul->id }},
                                            judul: {{ \Illuminate\Support\Js::from($modul->judul) }},
                                            deskripsi: {{ \Illuminate\Support\Js::from($modul->deskripsi ?? '') }},
                                            kategori: {{ \Illuminate\Support\Js::from($modul->kategori) }},
                                            tipe: {{ \Illuminate\Support\Js::from($modul->file_type) }},
                                            isPdf: {{ $modul->isPdf() ? 'true' : 'false' }},
                                            size: {{ \Illuminate\Support\Js::from($modul->formatted_file_size) }},
                                            trainer: {{ \Illuminate\Support\Js::from($modul->trainer->name) }},
                                            previewUrl: {{ \Illuminate\Support\Js::from(route('trainer.modules.preview', $modul->id)) }},
                                            downloadUrl: {{ \Illuminate\Support\Js::from(route('trainer.modules.download', $modul->id)) }}
                                        })"
                                        class="px-3 py-1.5 swiss-btn-primary text-xs">
                                    Lihat
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </x-perspective-carousel>
        @endif

        <div class="swiss-panel p-4">
            <form action="{{ route('trainer.modules.index') }}" method="GET" class="flex flex-col md:flex-row items-center gap-3">
                <div class="relative w-full md:flex-1">
                    <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-ink-muted text-[18px]" aria-hidden="true">search</span>
                    <input type="text"
                           name="search"
                           aria-label="Cari judul modul atau topik"
                           value="{{ request('search') }}"
                           placeholder="Cari judul modul, materi, atau topik..."
                           class="w-full pl-11 pr-4 py-2.5 swiss-input">
                </div>

                <div class="flex items-center gap-2 w-full md:w-auto">
                    <select name="kategori" aria-label="Filter kategori" class="swiss-input py-2.5 px-3 w-1/2 md:w-auto" onchange="this.form.submit()">
                        <option value="all">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ request('kategori') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>

                    <select name="tipe" aria-label="Filter format" class="swiss-input py-2.5 px-3 w-1/2 md:w-auto" onchange="this.form.submit()">
                        <option value="all" {{ request('tipe') === 'all' ? 'selected' : '' }}>Semua Format</option>
                        <option value="pdf" {{ request('tipe') === 'pdf' ? 'selected' : '' }}>Dokumen PDF (.pdf)</option>
                        <option value="ppt" {{ request('tipe') === 'ppt' ? 'selected' : '' }}>Presentasi (.ppt / .pptx)</option>
                    </select>

                    @if(request()->anyFilled(['search', 'kategori', 'tipe']))
                        <a href="{{ route('trainer.modules.index') }}" class="min-h-[42px] px-3 swiss-btn-secondary flex items-center justify-center" title="Reset Filter" aria-label="Reset Filter">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">refresh</span>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($modules as $modul)
                <div class="swiss-panel swiss-card-hover p-6 flex flex-col justify-between">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between gap-2 pb-3 border-b border-rule-subtle">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{
                                $modul->isPdf()
                                    ? 'bg-accent-subtle text-accent-text border-accent/25'
                                    : 'bg-status-warning-subtle text-status-warning border-status-warning/25'
                            }}">
                                <span class="material-symbols-outlined text-[14px]" aria-hidden="true">{{ $modul->icon }}</span>
                                <span>{{ strtoupper($modul->file_type) }}</span>
                            </span>

                            <span class="text-xs font-medium text-ink-muted">
                                {{ $modul->kategori }}
                            </span>
                        </div>

                        <div>
                            <h3 class="font-headline text-lg font-bold text-ink leading-snug">
                                {{ $modul->judul }}
                            </h3>
                            <p class="text-xs text-ink-secondary mt-2 line-clamp-3 leading-relaxed">
                                {{ $modul->deskripsi ?? 'Tidak ada ringkasan deskripsi materi.' }}
                            </p>
                        </div>

                        @if($modul->training)
                            <div class="p-3 rounded-xl bg-surface-subtle border border-rule-subtle text-xs text-ink-secondary flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px] text-accent-text shrink-0" aria-hidden="true">calendar_month</span>
                                <span class="truncate">Sesi: <strong class="font-mono text-accent-text">{{ $modul->training->display_code }}</strong> <strong class="text-ink">{{ $modul->training->judul }}</strong></span>
                            </div>
                        @endif

                        <div class="pt-3 border-t border-rule-subtle flex items-center justify-between font-mono text-xs text-ink-muted tabular-nums">
                            <span>{{ $modul->formatted_file_size }}</span>
                            <span>{{ $modul->downloads_count }}x diunduh</span>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-t border-rule-subtle flex items-center gap-2">
                        <button type="button"
                                @click="openViewer({
                                    id: {{ $modul->id }},
                                    judul: {{ \Illuminate\Support\Js::from($modul->judul) }},
                                    deskripsi: {{ \Illuminate\Support\Js::from($modul->deskripsi ?? '') }},
                                    kategori: {{ \Illuminate\Support\Js::from($modul->kategori) }},
                                    tipe: {{ \Illuminate\Support\Js::from($modul->file_type) }},
                                    isPdf: {{ $modul->isPdf() ? 'true' : 'false' }},
                                    size: {{ \Illuminate\Support\Js::from($modul->formatted_file_size) }},
                                    trainer: {{ \Illuminate\Support\Js::from($modul->trainer->name) }},
                                    previewUrl: {{ \Illuminate\Support\Js::from(route('trainer.modules.preview', $modul->id)) }},
                                    downloadUrl: {{ \Illuminate\Support\Js::from(route('trainer.modules.download', $modul->id)) }}
                                })"
                                class="flex-1 min-h-[40px] py-2 px-3 swiss-btn-primary text-xs flex items-center justify-center gap-1.5">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">visibility</span>
                            <span>Lihat Modul</span>
                        </button>

                        <a href="{{ route('trainer.modules.download', $modul->id) }}"
                           class="w-10 h-10 swiss-btn-secondary shrink-0 flex items-center justify-center"
                           title="Unduh Berkas"
                           aria-label="Unduh berkas {{ $modul->judul }}">
                            <span class="material-symbols-outlined text-[17px]" aria-hidden="true">download</span>
                        </a>

                        <form action="{{ route('trainer.modules.destroy', $modul->id) }}" method="POST"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus modul ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="w-10 h-10 rounded-xl border border-rule bg-surface-elevated hover:bg-status-danger-subtle hover:border-status-danger text-ink-muted hover:text-status-danger transition-colors shrink-0 flex items-center justify-center"
                                    title="Hapus Modul"
                                    aria-label="Hapus modul {{ $modul->judul }}">
                                <span class="material-symbols-outlined text-[17px]" aria-hidden="true">delete</span>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-16 text-center swiss-panel text-ink-muted">
                    <span class="material-symbols-outlined text-4xl mb-2 opacity-50" aria-hidden="true">folder_open</span>
                    <p class="font-medium text-sm text-ink">Belum ada modul pelatihan yang diunggah.</p>
                    <p class="text-xs text-ink-muted mt-1">Klik tombol "Unggah Modul Baru" untuk menambahkan materi PPT atau PDF.</p>
                </div>
            @endforelse
        </div>

        <div class="pt-2">
            {{ $modules->links() }}
        </div>

        <!-- Direct Reader Modal -->
        <div x-show="showViewerModal"
             x-transition:enter="transition ease-swiss duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-swiss duration-120"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center p-2 sm:p-4 md:p-6 bg-black/70 backdrop-blur-sm"
             role="dialog"
             aria-modal="true"
             aria-label="Pratinjau Modul">

            <div @click.outside="showViewerModal = false"
                 class="w-full max-w-6xl h-[92vh] swiss-modal flex flex-col overflow-hidden">

                <div class="px-5 py-4 bg-surface-elevated border-b border-rule-subtle flex items-center justify-between gap-4 shrink-0">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-9 h-9 rounded-xl border flex items-center justify-center shrink-0"
                              :class="activeModul.isPdf ? 'bg-accent-subtle text-accent-text border-accent/25' : 'bg-status-warning-subtle text-status-warning border-status-warning/25'">
                            <span class="material-symbols-outlined text-[19px]" x-text="activeModul.isPdf ? 'picture_as_pdf' : 'co_present'" aria-hidden="true"></span>
                        </span>
                        <div class="min-w-0">
                            <h3 class="font-headline font-bold text-sm sm:text-base truncate text-ink" x-text="activeModul.judul"></h3>
                            <div class="flex items-center gap-2 text-xs text-ink-muted">
                                <span x-text="activeModul.kategori"></span>
                                <span>·</span>
                                <span x-text="activeModul.trainer"></span>
                                <span>·</span>
                                <span class="font-mono tabular-nums" x-text="activeModul.size"></span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <a :href="activeModul.previewUrl" target="_blank" rel="noopener noreferrer"
                           class="group hidden sm:flex items-center gap-1.5 px-3.5 py-2 swiss-btn-secondary text-xs">
                            <span>Tab Baru</span>
                            <x-animated-icon name="external" />
                        </a>

                        <a :href="activeModul.downloadUrl"
                           class="flex items-center gap-1.5 px-3.5 py-2 swiss-btn-primary text-xs">
                            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">download</span>
                            <span class="hidden sm:inline">Unduh</span>
                        </a>

                        <button type="button" @click="showViewerModal = false"
                                class="w-9 h-9 swiss-btn-secondary flex items-center justify-center"
                                aria-label="Tutup">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
                        </button>
                    </div>
                </div>

                <div class="flex-1 w-full h-full bg-surface overflow-hidden relative flex flex-col">
                    <template x-if="activeModul.isPdf">
                        <iframe :src="activeModul.previewUrl" width="100%" height="100%" class="w-full h-full border-0" title="Pratinjau Modul PDF"></iframe>
                    </template>

                    <template x-if="!activeModul.isPdf">
                        <div class="flex-1 flex flex-col justify-between p-6 md:p-10 overflow-y-auto">
                            <div class="max-w-4xl mx-auto w-full my-auto">
                                <div class="swiss-panel border-t-2 border-t-accent p-6 md:p-8 space-y-6 shadow-lift">
                                    <div class="flex items-center justify-between pb-4 border-b border-rule-subtle">
                                        <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Slide Deck Viewer · Presentasi</span>
                                        <span class="font-mono text-[11px] px-2.5 py-0.5 rounded-full border border-status-warning/30 bg-status-warning-subtle text-status-warning font-semibold uppercase" x-text="activeModul.tipe"></span>
                                    </div>
                                    <div class="space-y-3">
                                        <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block" x-text="activeModul.kategori"></span>
                                        <h2 class="font-headline text-2xl sm:text-3xl font-bold tracking-tight text-ink" x-text="activeModul.judul"></h2>
                                        <p class="text-sm text-ink-secondary max-w-[65ch] leading-relaxed" x-text="activeModul.deskripsi"></p>
                                    </div>
                                    <div class="pt-5 border-t border-rule-subtle flex flex-wrap items-center justify-between gap-4">
                                        <span class="text-xs font-medium text-status-success flex items-center gap-1.5">
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">verified</span>
                                            <span>Siap ditinjau</span>
                                        </span>
                                        <a :href="activeModul.downloadUrl" class="px-4 py-2 swiss-btn-primary text-xs flex items-center gap-1.5">
                                            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">file_download</span>
                                            <span>Unduh File Asli</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- Upload Modal -->
        <div x-show="showUploadModal"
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
             aria-label="Unggah Modul Pelatihan">
            <div @click.outside="showUploadModal = false" class="w-full max-w-lg swiss-modal p-6 md:p-8 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-4 border-b border-rule-subtle mb-5">
                    <div>
                        <h3 class="font-headline text-base font-bold text-ink">Unggah Modul Pelatihan</h3>
                        <p class="font-mono text-[11px] text-ink-muted mt-0.5">Format: PPT / PPTX / PDF (Maks. 25 MB)</p>
                    </div>
                    <button type="button" @click="showUploadModal = false" class="w-8 h-8 rounded-lg flex items-center justify-center text-ink-muted hover:text-ink hover:bg-surface-subtle transition-colors" aria-label="Tutup">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                    </button>
                </div>

                <form action="{{ route('trainer.modules.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label for="judul" class="block text-xs font-semibold text-ink-secondary mb-1.5">Judul Modul *</label>
                        <input type="text" name="judul" id="judul" required placeholder="Contoh: Modul Arsitektur Web & RESTful API" class="w-full swiss-input">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="kategori" class="block text-xs font-semibold text-ink-secondary mb-1.5">Kategori Bidang *</label>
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
                            <label for="training_id" class="block text-xs font-semibold text-ink-secondary mb-1.5">Terkait Sesi (Opsional)</label>
                            <select name="training_id" id="training_id" class="w-full swiss-input">
                                <option value="">Modul Mandiri (Umum)</option>
                                @foreach($trainings as $t)
                                    <option value="{{ $t->id }}">{{ $t->display_code }} · {{ $t->tanggal->format('d/m/Y') }} - {{ $t->judul }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="deskripsi" class="block text-xs font-semibold text-ink-secondary mb-1.5">Deskripsi & Pokok Bahasan</label>
                        <textarea name="deskripsi" id="deskripsi" rows="3" placeholder="Jelaskan ringkasan materi atau tujuan pembelajaran..." class="w-full swiss-input"></textarea>
                    </div>

                    <div class="p-4 rounded-xl bg-surface-subtle border border-dashed border-rule text-center">
                        <label for="modul_file" class="block">
                            <span class="material-symbols-outlined text-3xl text-accent-text mb-1" aria-hidden="true">cloud_upload</span>
                            <span class="block text-xs font-semibold text-ink">Pilih Berkas Modul (PDF / PPT / PPTX)</span>
                            <span class="block font-mono text-[11px] text-ink-muted mt-0.5">Maks. 25 MB</span>
                        </label>
                        <input type="file" name="modul_file" id="modul_file" required accept=".pdf,.ppt,.pptx" class="mt-3 text-xs text-ink-secondary file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-rule file:text-xs file:font-semibold file:bg-surface-elevated file:text-ink hover:file:border-rule-strong">
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-rule-subtle">
                        <button type="button" @click="showUploadModal = false" class="min-h-[40px] px-4 py-2 swiss-btn-secondary text-xs">
                            Batal
                        </button>
                        <button type="submit" class="group min-h-[40px] px-5 py-2 swiss-btn-primary text-xs flex items-center gap-1.5">
                            <x-animated-icon name="check" />
                            <span>Unggah Modul</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
