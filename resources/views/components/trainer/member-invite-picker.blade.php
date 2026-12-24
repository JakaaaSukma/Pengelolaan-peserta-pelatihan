@props([
    'prefix' => 'invite',
    'supportsAllScope' => true,
    'codeReffOptions' => [],
    'totalCount' => 0,
    'heading' => 'Peserta yang Diundang *',
    'subtitle' => 'Pilih dari daftar atau masukkan 1 / beberapa NIK sekaligus untuk dicek sebelum penjadwalan.',
])

<div class="p-4 rounded-2xl bg-surface-subtle/50 border border-rule space-y-3.5">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div>
            <span class="block text-xs font-bold text-ink">{{ $heading }}</span>
            <span class="text-[11px] text-ink-muted">{{ $subtitle }}</span>
        </div>
        <span x-show="!supportsAllScope || inviteScope === 'selected'"
              class="px-2.5 py-0.5 rounded-full bg-accent-subtle text-accent-text border border-accent/25 font-mono text-[11px] font-bold"
              x-text="`${selectedMemberIds.length} Terpilih`"></span>
    </div>

    @if($supportsAllScope)
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
            <label class="p-3 rounded-xl border cursor-pointer transition-colors text-xs"
                   :class="inviteScope === 'selected' ? 'border-accent bg-accent-subtle/40 text-ink' : 'border-rule bg-surface-elevated text-ink-secondary'">
                <input type="radio" name="invite_scope" value="selected" x-model="inviteScope" class="sr-only">
                <span class="font-bold block">Pilih Peserta Tertentu</span>
                <span class="text-[11px] text-ink-muted mt-0.5 block">Input NIK atau saring nama, tgl daftar &amp; code reff</span>
            </label>

            <label class="p-3 rounded-xl border cursor-pointer transition-colors text-xs"
                   :class="inviteScope === 'all' ? 'border-accent bg-accent-subtle/40 text-ink' : 'border-rule bg-surface-elevated text-ink-secondary'">
                <input type="radio" name="invite_scope" value="all" x-model="inviteScope" class="sr-only">
                <span class="font-bold block">Semua Peserta Aktif</span>
                <span class="text-[11px] text-ink-muted mt-0.5 block">Undang seluruh member yang sudah onboarding</span>
            </label>
        </div>
    @endif

    <div x-show="!supportsAllScope || inviteScope === 'selected'" class="space-y-4 pt-1">
        <!-- Blok 1: Input & Verifikasi NIK (1 atau banyak NIK sekaligus) -->
        <div class="p-3.5 rounded-xl bg-surface-elevated border border-rule space-y-3" data-testid="{{ $prefix }}-nik-lookup-box">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <label for="{{ $prefix }}_nik_input" class="text-xs font-bold text-ink flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px] text-accent-text" aria-hidden="true">badge</span>
                    <span>Input &amp; Cek NIK Peserta (Bisa 1 atau Banyak NIK Sekaligus)</span>
                </label>
                <span class="text-[10px] font-mono text-ink-muted">Pisahkan dengan Enter, koma, atau spasi</span>
            </div>

            <textarea id="{{ $prefix }}_nik_input"
                      x-model="nikInput"
                      @input="onNikInputChange()"
                      rows="2"
                      placeholder="Contoh: 3603121405020001, 3603121405020002 (atau satu NIK per baris)"
                      class="w-full swiss-input py-2 px-3 text-xs font-mono"></textarea>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button"
                        @click="fetchMembersByNik()"
                        :disabled="nikLoading || !nikInput.trim()"
                        class="min-h-[36px] px-3.5 py-1.5 swiss-btn-primary text-xs font-semibold inline-flex items-center gap-1.5 disabled:opacity-50 disabled:cursor-not-allowed">
                    <span class="material-symbols-outlined text-[15px]" :class="nikLoading ? 'animate-spin' : ''" x-text="nikLoading ? 'progress_activity' : 'person_search'" aria-hidden="true"></span>
                    <span x-text="nikLoading ? 'Mengambil Data...' : 'Ambil Data Nama & NIK'"></span>
                </button>

                <button type="button"
                        x-show="nikInput.trim() || nikResult"
                        style="display: none;"
                        @click="cancelNikLookup()"
                        class="min-h-[36px] px-3 py-1.5 swiss-btn-secondary text-xs font-medium">
                    Bersihkan / Batal Cek NIK
                </button>
            </div>

            <p x-show="nikError"
               style="display: none;"
               class="text-xs font-medium text-status-danger"
               x-text="nikError"
               role="alert"></p>

            <!-- Hasil Pengecekan Data Nama & NIK untuk Keputusan Trainer -->
            <template x-if="nikResult !== null">
                <div class="p-3.5 rounded-xl border space-y-3"
                     :class="nikDecision === 'confirmed' ? 'bg-status-success-subtle/30 border-status-success/40' : 'bg-surface-subtle border-accent/40'"
                     data-testid="{{ $prefix }}-nik-preview">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs font-bold text-ink">
                            Hasil Pengecekan Data Nama &amp; NIK
                        </span>
                        <div class="flex flex-wrap items-center gap-1.5 text-[11px] font-mono">
                            <span class="px-2 py-0.5 rounded-full bg-status-success-subtle text-status-success font-semibold"
                                  x-text="`${(nikResult.matched || []).length} Ditemukan`"></span>
                            <template x-if="(nikResult.not_found || []).length > 0">
                                <span class="px-2 py-0.5 rounded-full bg-status-danger-subtle text-status-danger font-semibold"
                                      x-text="`${nikResult.not_found.length} Tidak Ditemukan`"></span>
                            </template>
                        </div>
                    </div>

                    <template x-if="(nikResult.matched || []).length > 0">
                        <div class="max-h-44 overflow-y-auto rounded-lg border border-rule divide-y divide-rule-subtle bg-surface-elevated">
                            <template x-for="row in nikResult.matched" :key="'nik-row-' + row.id">
                                <label class="px-3 py-2 flex items-center justify-between gap-3 text-xs cursor-pointer hover:bg-surface-subtle transition-colors">
                                    <span class="flex items-center gap-2.5 min-w-0">
                                        <input type="checkbox"
                                               :checked="nikCheckedIds.includes(Number(row.id))"
                                               @change="toggleNikMatchedRow(row.id)"
                                               class="w-4 h-4 rounded border-rule text-accent focus:ring-accent shrink-0">
                                        <span class="min-w-0">
                                            <span class="font-bold text-ink block truncate" x-text="row.name"></span>
                                            <span class="font-mono text-[11px] text-accent-text block" x-text="`NIK: ${row.nik}`"></span>
                                        </span>
                                    </span>
                                    <span class="text-right shrink-0">
                                        <span class="block text-[10px] font-semibold text-ink-secondary" x-text="row.tahap_label"></span>
                                        <span class="block font-mono text-[10px] text-ink-muted" x-text="row.code_reff || row.email"></span>
                                    </span>
                                </label>
                            </template>
                        </div>
                    </template>

                    <template x-if="(nikResult.not_found || []).length > 0">
                        <div class="p-2.5 rounded-lg bg-status-danger-subtle/60 border border-status-danger/30 text-[11px] text-status-danger space-y-1">
                            <span class="font-semibold block">NIK berikut tidak ditemukan pada data member:</span>
                            <div class="flex flex-wrap gap-1.5 font-mono">
                                <template x-for="missingNik in nikResult.not_found" :key="'missing-' + missingNik">
                                    <span class="px-2 py-0.5 rounded bg-surface-elevated border border-status-danger/30" x-text="missingNik"></span>
                                </template>
                            </div>
                        </div>
                    </template>

                    <!-- Keputusan Trainer setelah mengecek Nama & NIK -->
                    <div class="pt-2 border-t border-rule-subtle flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                        <span class="text-[11px]"
                              :class="nikDecision === 'confirmed' ? 'text-status-success font-semibold' : 'text-ink-secondary'">
                            <template x-if="nikDecision === 'confirmed'">
                                <span>Data sudah dicek &amp; dikonfirmasi. Silakan lanjutkan proses penjadwalan.</span>
                            </template>
                            <template x-if="nikDecision !== 'confirmed'">
                                <span>Periksa Nama &amp; NIK di atas. Lanjutkan penjadwalan dengan peserta terpilih?</span>
                            </template>
                        </span>

                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <button type="button"
                                    x-show="(nikResult.matched || []).length > 0 && nikDecision !== 'confirmed'"
                                    @click="confirmNikSelection()"
                                    class="min-h-[34px] px-3 py-1.5 rounded-lg bg-accent text-accent-fg text-[11px] font-bold hover:opacity-90 transition-opacity inline-flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]" aria-hidden="true">check_circle</span>
                                <span>Lanjutkan Penjadwalan</span>
                            </button>
                            <button type="button"
                                    @click="cancelNikLookup()"
                                    class="min-h-[34px] px-3 py-1.5 swiss-btn-secondary text-[11px] font-semibold">
                                Tidak Lanjut / Batal
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- Ringkasan Kandidat Terpilih -->
        <template x-if="selectedMemberIds.length > 0">
            <div class="p-3 rounded-xl bg-surface-elevated border border-rule space-y-2">
                <div class="flex items-center justify-between text-[11px]">
                    <span class="font-bold text-ink">Kandidat Masuk Jadwal (<span class="font-mono" x-text="selectedMemberIds.length"></span>)</span>
                    <button type="button" @click="clearSelectedMembers()" class="text-status-danger hover:underline font-medium">Kosongkan Semua</button>
                </div>
                <div class="flex flex-wrap gap-1.5 max-h-24 overflow-y-auto">
                    <template x-for="item in visibleSelectedSummaries" :key="'chip-' + item.id">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-accent-subtle text-accent-text border border-accent/25 text-[11px] font-medium">
                            <span x-text="item.nik ? `${item.name} · ${item.nik}` : item.name"></span>
                            <button type="button" @click="toggleInviteMember(item.id)" class="hover:text-ink leading-none" aria-label="Hapus peserta dari pilihan">&times;</button>
                        </span>
                    </template>
                    <span x-show="extraSelectedCount > 0"
                          style="display: none;"
                          class="inline-flex items-center px-2.5 py-1 rounded-full bg-surface-subtle border border-rule text-[11px] font-mono text-ink-secondary"
                          x-text="`+${extraSelectedCount} lainnya`"></span>
                </div>
            </div>
        </template>

        <!-- Blok 2: Pilih dari Daftar & Filter (Nama, Tgl Daftar, Code Reff) -->
        <div class="space-y-3 pt-1">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <div class="sm:col-span-2">
                    <label for="{{ $prefix }}_filter_name" class="block text-[11px] font-semibold text-ink-muted mb-1">Cari Nama / Email di Daftar</label>
                    <input type="text"
                           id="{{ $prefix }}_filter_name"
                           x-model.debounce.120ms="filterName"
                           @input="resetDisplayLimit()"
                           placeholder="Ketik nama atau email peserta..."
                           class="w-full swiss-input py-2 px-3 text-xs">
                </div>

                <div>
                    <label for="{{ $prefix }}_filter_date_from" class="block text-[11px] font-semibold text-ink-muted mb-1">Tgl Daftar Dari</label>
                    <input type="date"
                           id="{{ $prefix }}_filter_date_from"
                           x-model="filterRegDateFrom"
                           @change="resetDisplayLimit()"
                           class="w-full swiss-input py-2 px-3 text-xs font-mono">
                </div>

                <div>
                    <label for="{{ $prefix }}_filter_date_to" class="block text-[11px] font-semibold text-ink-muted mb-1">Tgl Daftar Sampai</label>
                    <input type="date"
                           id="{{ $prefix }}_filter_date_to"
                           x-model="filterRegDateTo"
                           @change="resetDisplayLimit()"
                           class="w-full swiss-input py-2 px-3 text-xs font-mono">
                </div>

                <div class="sm:col-span-2">
                    <label for="{{ $prefix }}_filter_code_reff" class="block text-[11px] font-semibold text-ink-muted mb-1">Filter Code Reff</label>
                    <select id="{{ $prefix }}_filter_code_reff"
                            x-model="filterCodeReff"
                            @change="resetDisplayLimit()"
                            class="w-full swiss-input py-2 px-3 text-xs font-mono">
                        <option value="">Semua Code Reff</option>
                        <option value="__empty__">Belum Ada Code Reff</option>
                        @foreach($codeReffOptions as $reff)
                            <option value="{{ $reff }}">{{ $reff }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 text-[11px]">
                <span class="text-ink-muted">
                    Menampilkan <strong class="font-mono text-ink" x-text="visibleInviteMembers.length"></strong> dari <strong class="font-mono text-ink" x-text="filteredInviteMembers.length"></strong> hasil ({{ $totalCount }} total)
                </span>
                <div class="flex flex-wrap items-center gap-2.5">
                    <button type="button" @click="selectFilteredMembers()" class="font-semibold text-accent-text hover:underline">
                        Pilih Semua Hasil Filter
                    </button>
                    <span class="text-ink-muted">/</span>
                    <button type="button" @click="clearSelectedMembers()" class="font-medium text-ink-muted hover:text-ink">
                        Kosongkan
                    </button>
                    <template x-if="filterName || filterRegDateFrom || filterRegDateTo || filterCodeReff">
                        <span>
                            <span class="text-ink-muted">/</span>
                            <button type="button" @click="resetInviteFilters()" class="font-medium text-ink-muted hover:text-ink">Reset Filter</button>
                        </span>
                    </template>
                </div>
            </div>

            <div class="max-h-48 overflow-y-auto rounded-xl border border-rule divide-y divide-rule-subtle bg-surface-elevated"
                 style="contain: layout paint;"
                 data-testid="{{ $prefix }}-members-list">
                <template x-for="m in visibleInviteMembers" :key="'inv-' + m.id">
                    <label class="px-3 py-2.5 flex items-center justify-between gap-3 cursor-pointer hover:bg-surface-subtle transition-colors text-xs">
                        <span class="flex items-center gap-2.5 min-w-0">
                            <input type="checkbox"
                                   :value="m.id"
                                   :checked="Boolean(selectedMap[m.id])"
                                   @change="toggleInviteMember(m.id)"
                                   class="w-4 h-4 rounded border-rule text-accent focus:ring-accent shrink-0">
                            <span class="min-w-0">
                                <span class="font-semibold text-ink block truncate" x-text="m.name"></span>
                                <span class="font-mono text-[10px] text-ink-muted block truncate" x-text="m.email"></span>
                            </span>
                        </span>
                        <span class="text-right shrink-0 space-y-0.5">
                            <span x-show="m.code_reff"
                                  style="display: none;"
                                  class="inline-block px-1.5 py-0.5 rounded bg-accent-subtle text-accent-text font-mono text-[10px] font-bold"
                                  x-text="m.code_reff"></span>
                            <span class="block font-mono text-[10px] text-ink-muted" x-text="`Daftar: ${m.registered_label}`"></span>
                        </span>
                    </label>
                </template>
                <div x-show="hasMoreInviteMembers" style="display: none;" class="px-3 py-2.5 text-center bg-surface-subtle/50">
                    <button type="button"
                            @click="showMoreMembers()"
                            class="text-xs font-semibold text-accent-text hover:underline">
                        Tampilkan 30 peserta berikutnya (atau gunakan pencarian/NIK agar lebih cepat)
                    </button>
                </div>
                <div x-show="filteredInviteMembers.length === 0" class="px-4 py-5 text-center text-xs text-ink-muted">
                    Tidak ada peserta yang cocok dengan filter nama / tanggal daftar / code reff.
                </div>
            </div>

            <template x-for="id in selectedMemberIds" :key="'hinv-' + id">
                <input type="hidden" name="member_ids[]" :value="id">
            </template>
        </div>

        <p x-show="hasPendingNikCheck"
           style="display: none;"
           class="p-2.5 rounded-lg bg-status-warning-subtle/60 border border-status-warning/40 text-xs font-medium text-ink"
           role="status">
            Selesaikan pengecekan NIK terlebih dahulu: klik <strong>Ambil Data Nama &amp; NIK</strong> lalu pilih <strong>Lanjutkan Penjadwalan</strong> atau <strong>Tidak Lanjut / Batal</strong>.
        </p>
    </div>
</div>
