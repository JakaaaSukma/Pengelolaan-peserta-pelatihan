<x-layouts.app title="Daftar Member">
    <div class="space-y-8">
        <div class="pb-6 border-b border-rule-subtle flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block mb-1.5">
                    Basis Data Kandidat
                </span>
                <h1 class="font-headline text-2xl sm:text-3xl font-bold tracking-tight text-ink">
                    Daftar Member & Monitoring
                </h1>
                <p class="text-sm text-ink-secondary mt-1.5 max-w-[65ch]">
                    Cari, filter berdasarkan tahapan karir, dan pantau perkembangan setiap peserta secara transparan.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('trainer.registration-token.index') }}" class="min-h-[44px] px-4 py-2.5 swiss-btn-secondary text-xs font-semibold inline-flex items-center gap-2">
                    <span class="material-symbols-outlined text-[17px] text-accent-text" aria-hidden="true">vpn_key</span>
                    <span>Kelola Token Pendaftaran</span>
                </a>
                <x-svg-follow-scroll variant="tracker" label="Direktori Member" />
            </div>
        </div>

        <div class="swiss-panel p-4">
            <form action="{{ route('trainer.members.index') }}" method="GET" class="flex flex-col sm:flex-row items-center gap-3">
                <div class="relative flex-1 w-full">
                    <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-ink-muted text-[18px]" aria-hidden="true">search</span>
                    <input type="text"
                           name="q"
                           aria-label="Cari peserta berdasarkan nama, email, jurusan, atau keahlian"
                           value="{{ request('q') }}"
                           placeholder="Cari nama, email, jurusan, atau skill peserta..."
                           class="w-full pl-11 pr-4 py-2.5 swiss-input">
                </div>

                <div class="w-full sm:w-60">
                    <select name="tahap" aria-label="Filter tahapan karir" onchange="this.form.submit()" class="w-full swiss-input py-2.5">
                        <option value="">Semua Tahapan</option>
                        @foreach($stages as $key => $st)
                            <option value="{{ $key }}" {{ request('tahap') == $key ? 'selected' : '' }}>
                                {{ $st['label'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="w-full sm:w-auto min-h-[42px] px-5 py-2.5 swiss-btn-primary text-xs">
                    Terapkan
                </button>

                @if(request('q') || request('tahap'))
                    <a href="{{ route('trainer.members.index') }}" class="w-full sm:w-auto min-h-[42px] px-4 py-2.5 swiss-btn-secondary text-xs flex items-center justify-center">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="swiss-panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-rule text-xs font-semibold text-ink-muted bg-surface-subtle/60">
                            <th class="py-3.5 px-6">Peserta</th>
                            <th class="py-3.5 px-4">Kontak & NIK</th>
                            <th class="py-3.5 px-4">Pendidikan / Jurusan</th>
                            <th class="py-3.5 px-4">Tahap</th>
                            <th class="py-3.5 px-4">Progres</th>
                            <th class="py-3.5 px-4">Penempatan</th>
                            <th class="py-3.5 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rule-subtle text-xs sm:text-sm">
                        @forelse($members as $m)
                            @php
                                $profile = $m->profile;
                                $pct = $profile ? $profile->progress_percentage : 16;
                            @endphp
                            <tr class="hover:bg-surface-subtle/70 transition-colors">
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $m->avatar_url }}" alt="{{ $m->name }}" width="36" height="36" class="w-9 h-9 rounded-xl object-cover border border-rule">
                                        <div>
                                            <a href="{{ route('trainer.members.show', $m->id) }}" class="font-semibold text-ink hover:text-accent-text transition-colors block">
                                                {{ $m->name }}
                                            </a>
                                            <span class="font-mono text-[11px] text-ink-muted">{{ $m->email }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap font-mono tabular-nums text-xs">
                                    <span class="text-ink block">{{ $profile?->no_hp ?? '-' }}</span>
                                    <span class="text-[11px] text-ink-muted">{{ $profile?->nik ? substr($profile->nik, 0, 6) . '******' : '-' }}</span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap text-xs">
                                    <span class="font-medium block text-ink">{{ $profile?->jurusan ?? '-' }}</span>
                                    <span class="text-xs text-ink-muted">{{ $profile?->pendidikan_terakhir ?? 'Belum diisi' }}</span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full border border-accent/25 bg-accent-subtle text-accent-text capitalize">
                                        {{ str_replace('_', ' ', $profile?->tahap_saat_ini ?? 'pendaftaran') }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap w-36">
                                    <div class="flex items-center gap-2">
                                        <div class="w-full bg-rule-subtle h-1.5 rounded-full overflow-hidden">
                                            <div class="bg-accent h-full rounded-full" style="width: {{ $pct }}%"></div>
                                        </div>
                                        <span class="font-mono text-[11px] font-semibold tabular-nums text-ink-secondary">{{ $pct }}%</span>
                                    </div>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <x-badge-status :status="$m->latestPlacement?->status ?? 'proses'" />
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap text-right">
                                    <a href="{{ route('trainer.members.show', $m->id) }}" class="inline-flex items-center px-3.5 py-1.5 swiss-btn-primary text-xs">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-12 text-ink-muted text-xs">
                                    Tidak ada data member yang cocok dengan filter pencarian. Pilih "Reset" untuk menampilkan seluruh peserta.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($members->hasPages())
                <div class="p-4 border-t border-rule-subtle">
                    {{ $members->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
