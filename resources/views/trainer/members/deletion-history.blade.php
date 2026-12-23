<x-layouts.app title="Riwayat Penghapusan Member">
    <div class="space-y-8"
         x-data="{
            selectedSnapshot: null,
            openSnapshot(item) {
                this.selectedSnapshot = item;
            }
         }"
         @keydown.escape.window="selectedSnapshot = null">

        <div class="pb-6 border-b border-rule-subtle flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <a href="{{ route('trainer.members.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-ink-secondary hover:text-ink mb-2 transition-colors">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Daftar Member</span>
                </a>
                <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block mb-1.5">
                    Audit Log Penghapusan Akun
                </span>
                <h1 class="font-headline text-2xl sm:text-3xl font-bold tracking-tight text-ink">
                    Riwayat Penghapusan Member
                </h1>
                <p class="text-sm text-ink-secondary mt-1.5 max-w-[68ch]">
                    Catatan permanen seluruh data peserta yang telah dihapus beserta tanggal penghapusan, pelaku penghapusan (Instruktur atau Sistem), dan alamat IP tercatat.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('trainer.members.index') }}" class="min-h-[44px] px-4 py-2.5 swiss-btn-secondary text-xs font-semibold inline-flex items-center gap-2">
                    <span class="material-symbols-outlined text-[17px] text-accent-text" aria-hidden="true">group</span>
                    <span>Daftar Member Aktif</span>
                </a>
                <x-svg-follow-scroll variant="tracker" label="Riwayat Penghapusan" />
            </div>
        </div>

        <!-- Ringkasan Audit -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="swiss-panel p-5">
                <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted block">Total Penghapusan</span>
                <p class="font-mono text-2xl font-bold text-ink tabular-nums mt-1">{{ $stats['total'] }}</p>
            </div>
            <div class="swiss-panel p-5">
                <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted block">Oleh Instruktur</span>
                <p class="font-mono text-2xl font-bold text-accent-text tabular-nums mt-1">{{ $stats['instruktur'] }}</p>
            </div>
            <div class="swiss-panel p-5">
                <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted block">Oleh Sistem</span>
                <p class="font-mono text-2xl font-bold text-ink tabular-nums mt-1">{{ $stats['sistem'] }}</p>
            </div>
        </div>

        <!-- Pencarian & Filter Pelaku -->
        <form method="GET" action="{{ route('trainer.members.deletion-history') }}" class="swiss-panel p-4 sm:p-5 flex flex-col lg:flex-row gap-3 items-stretch lg:items-center">
            <div class="flex-1 relative">
                <span class="material-symbols-outlined text-[18px] text-ink-muted absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Cari nama member, email, code reff, nama instruktur, atau alamat IP..."
                       class="w-full swiss-input pl-10 text-xs sm:text-sm">
            </div>
            <select name="actor_type" aria-label="Filter pelaku penghapusan" class="swiss-input lg:w-56 text-xs sm:text-sm">
                <option value="">Semua Pelaku (Instruktur &amp; Sistem)</option>
                <option value="instruktur" {{ $actorType === 'instruktur' ? 'selected' : '' }}>Instruktur</option>
                <option value="sistem" {{ $actorType === 'sistem' ? 'selected' : '' }}>Sistem</option>
            </select>
            <div class="flex items-center gap-2 shrink-0">
                <button type="submit" class="min-h-[42px] px-5 py-2 swiss-btn-primary text-xs">
                    Filter
                </button>
                @if($search !== '' || $actorType !== '')
                    <a href="{{ route('trainer.members.deletion-history') }}" class="min-h-[42px] px-4 py-2 swiss-btn-secondary text-xs inline-flex items-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Tabel Riwayat Penghapusan -->
        <div class="swiss-panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-rule text-xs font-semibold text-ink-muted bg-surface-subtle/60">
                            <th class="py-3.5 px-5">Data Member</th>
                            <th class="py-3.5 px-4">Code Reff &amp; Profil Terakhir</th>
                            <th class="py-3.5 px-4">Tanggal Penghapusan</th>
                            <th class="py-3.5 px-4">Dihapus Oleh</th>
                            <th class="py-3.5 px-4">Alamat IP</th>
                            <th class="py-3.5 px-4">Alasan</th>
                            <th class="py-3.5 px-5 text-right">Snapshot Data</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rule-subtle text-xs sm:text-sm">
                        @forelse($histories as $item)
                            @php
                                $snapshotPayload = [
                                    'member_name' => $item->member_name,
                                    'member_email' => $item->member_email,
                                    'code_reff' => $item->code_reff,
                                    'no_hp' => $item->no_hp,
                                    'nik' => $item->nik,
                                    'alamat' => $item->alamat,
                                    'pendidikan' => $item->pendidikan,
                                    'tahap_terakhir' => str_replace('_', ' ', $item->tahap_terakhir ?? '-'),
                                    'status_penempatan' => strtoupper($item->status_penempatan ?? 'proses'),
                                    'member_registered_at' => $item->member_registered_at?->format('d M Y, H:i') ?? '-',
                                    'deleted_at' => $item->deleted_at?->format('d M Y, H:i:s') ?? '-',
                                    'deleted_by_type' => $item->deleted_by_type === 'sistem' ? 'Sistem' : 'Instruktur',
                                    'deleted_by_name' => $item->deleted_by_name,
                                    'ip_address' => $item->ip_address,
                                    'user_agent' => $item->user_agent,
                                    'alasan' => $item->alasan,
                                    'snapshot' => $item->member_snapshot ?? [],
                                ];
                            @endphp
                            <tr class="hover:bg-surface-subtle/70 transition-colors align-top">
                                <td class="py-4 px-5">
                                    <p class="font-semibold text-ink">{{ $item->member_name }}</p>
                                    <p class="font-mono text-[11px] text-ink-muted">{{ $item->member_email }}</p>
                                    @if($item->no_hp || $item->nik)
                                        <p class="font-mono text-[11px] text-ink-secondary mt-1">
                                            {{ $item->no_hp ?? '-' }} · NIK: {{ $item->nik ? substr($item->nik, 0, 6) . '******' : '-' }}
                                        </p>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-xs">
                                    <div class="flex flex-wrap items-center gap-1.5 mb-1">
                                        @if(filled($item->code_reff))
                                            <span class="px-2 py-0.5 rounded bg-accent-subtle text-accent-text border border-accent/25 font-mono text-[11px] font-bold">
                                                {{ $item->code_reff }}
                                            </span>
                                        @endif
                                        <span class="px-2 py-0.5 rounded-full border border-rule bg-surface-subtle text-[11px] text-ink-secondary capitalize">
                                            {{ str_replace('_', ' ', $item->tahap_terakhir ?? 'pendaftaran') }}
                                        </span>
                                    </div>
                                    <p class="text-ink-secondary truncate max-w-[260px]" title="{{ $item->pendidikan ?? '-' }}">
                                        {{ $item->pendidikan ?? 'Pendidikan belum diisi' }}
                                    </p>
                                    <p class="text-[11px] text-ink-muted truncate max-w-[260px]" title="{{ $item->alamat ?? '-' }}">
                                        {{ $item->alamat ?? 'Alamat belum diisi' }}
                                    </p>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap font-mono tabular-nums text-xs">
                                    <span class="text-ink font-semibold block">{{ $item->deleted_at?->format('d M Y') ?? '-' }}</span>
                                    <span class="text-[11px] text-ink-muted">{{ $item->deleted_at?->format('H:i:s') ?? '-' }}</span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    @if($item->isSystemDeletion())
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold border border-rule bg-surface-subtle text-ink">
                                            <span class="material-symbols-outlined text-[14px] text-ink-muted" aria-hidden="true">dns</span>
                                            <span>Sistem</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold border border-accent/30 bg-accent-subtle text-accent-text">
                                            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">badge</span>
                                            <span>Instruktur</span>
                                        </span>
                                        <span class="block text-xs text-ink mt-1 font-medium">{{ $item->deleted_by_name }}</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border border-rule bg-surface-subtle font-mono text-xs text-ink">
                                        <span class="material-symbols-outlined text-[14px] text-ink-muted" aria-hidden="true">lan</span>
                                        <span>{{ $item->ip_address }}</span>
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-xs text-ink-secondary max-w-[220px]">
                                    {{ $item->alasan ?: '-' }}
                                </td>
                                <td class="py-4 px-5 whitespace-nowrap text-right">
                                    <button type="button"
                                            @click='openSnapshot(@json($snapshotPayload))'
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 swiss-btn-secondary text-xs">
                                        <span class="material-symbols-outlined text-[15px] text-accent-text" aria-hidden="true">description</span>
                                        <span>Detail</span>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-12 text-ink-muted text-xs">
                                    Belum ada riwayat penghapusan member yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($histories->hasPages())
                <div class="p-4 border-t border-rule-subtle">
                    {{ $histories->links() }}
                </div>
            @endif
        </div>

        <!-- Modal Snapshot Detail Member Terhapus -->
        <div x-show="selectedSnapshot !== null"
             style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
             role="dialog"
             aria-modal="true"
             aria-labelledby="snapshot-modal-title">
            <div @click.outside="selectedSnapshot = null"
                 class="swiss-panel border-t-2 border-t-accent w-full max-w-2xl max-h-[90vh] overflow-y-auto p-6 sm:p-7 space-y-5">
                <div class="flex items-start justify-between gap-4 pb-4 border-b border-rule-subtle">
                    <div>
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-accent-text block">Arsip Data Member</span>
                        <h2 id="snapshot-modal-title" class="font-headline text-xl font-bold text-ink mt-0.5" x-text="selectedSnapshot?.member_name"></h2>
                        <p class="font-mono text-xs text-ink-muted mt-0.5" x-text="selectedSnapshot?.member_email"></p>
                    </div>
                    <button type="button" @click="selectedSnapshot = null" class="p-1.5 rounded-lg text-ink-muted hover:text-ink hover:bg-surface-subtle transition-colors" aria-label="Tutup modal detail">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div class="p-3 rounded-lg bg-surface-subtle border border-rule-subtle">
                        <span class="text-ink-muted block mb-0.5">Waktu Penghapusan</span>
                        <span class="font-mono font-semibold text-ink" x-text="selectedSnapshot?.deleted_at"></span>
                    </div>
                    <div class="p-3 rounded-lg bg-surface-subtle border border-rule-subtle">
                        <span class="text-ink-muted block mb-0.5">Dihapus Oleh</span>
                        <span class="font-semibold text-ink" x-text="`${selectedSnapshot?.deleted_by_type ?? ''} (${selectedSnapshot?.deleted_by_name ?? ''})`"></span>
                    </div>
                    <div class="p-3 rounded-lg bg-surface-subtle border border-rule-subtle">
                        <span class="text-ink-muted block mb-0.5">Alamat IP Tercatat</span>
                        <span class="font-mono font-semibold text-ink" x-text="selectedSnapshot?.ip_address"></span>
                    </div>
                    <div class="p-3 rounded-lg bg-surface-subtle border border-rule-subtle">
                        <span class="text-ink-muted block mb-0.5">Code Reff / Tanggal Daftar</span>
                        <span class="font-mono font-semibold text-ink" x-text="`${selectedSnapshot?.code_reff || '-'} | ${selectedSnapshot?.member_registered_at || '-'}`"></span>
                    </div>
                </div>

                <div class="space-y-2.5 text-xs border-t border-rule-subtle pt-4">
                    <h3 class="font-semibold text-ink uppercase tracking-wider text-[11px]">Ringkasan Biodata Tersimpan</h3>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-2.5">
                        <div>
                            <dt class="text-ink-muted">No. HP / WhatsApp</dt>
                            <dd class="font-mono text-ink font-medium" x-text="selectedSnapshot?.no_hp || '-'"></dd>
                        </div>
                        <div>
                            <dt class="text-ink-muted">NIK</dt>
                            <dd class="font-mono text-ink font-medium" x-text="selectedSnapshot?.nik || '-'"></dd>
                        </div>
                        <div>
                            <dt class="text-ink-muted">Pendidikan / Jurusan</dt>
                            <dd class="text-ink font-medium" x-text="selectedSnapshot?.pendidikan || '-'"></dd>
                        </div>
                        <div>
                            <dt class="text-ink-muted">Tahap &amp; Penempatan Terakhir</dt>
                            <dd class="text-ink font-medium capitalize" x-text="`${selectedSnapshot?.tahap_terakhir || '-'} / ${selectedSnapshot?.status_penempatan || '-'}`"></dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-ink-muted">Alamat</dt>
                            <dd class="text-ink" x-text="selectedSnapshot?.alamat || '-'"></dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-ink-muted">Alasan Penghapusan</dt>
                            <dd class="text-ink" x-text="selectedSnapshot?.alasan || '-'"></dd>
                        </div>
                        <template x-if="selectedSnapshot?.user_agent">
                            <div class="sm:col-span-2">
                                <dt class="text-ink-muted">User Agent</dt>
                                <dd class="font-mono text-[11px] text-ink-muted break-all" x-text="selectedSnapshot.user_agent"></dd>
                            </div>
                        </template>
                    </dl>
                </div>

                <div class="pt-3 border-t border-rule-subtle flex justify-end">
                    <button type="button" @click="selectedSnapshot = null" class="min-h-[40px] px-4 py-2 swiss-btn-primary text-xs">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
