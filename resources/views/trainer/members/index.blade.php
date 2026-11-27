<x-layouts.app title="Daftar Member">
    <div class="space-y-8">
        <!-- Header -->
        <div class="pb-6 border-b border-rule">
            <span class="font-mono text-[11px] font-semibold uppercase tracking-widest text-accent-text block mb-2">
                Basis Data Kandidat
            </span>
            <h1 class="text-swiss-display text-ink">
                Daftar Member & Monitoring
            </h1>
            <p class="text-swiss-body text-ink-secondary mt-1.5 max-w-[65ch]">
                Cari, filter berdasarkan tahapan karir, dan pantau perkembangan setiap peserta secara transparan.
            </p>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="swiss-panel p-4">
            <form action="{{ route('trainer.members.index') }}" method="GET" class="flex flex-col sm:flex-row items-center gap-3">
                <div class="relative flex-1 w-full">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-ink-muted text-[18px]">search</span>
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Cari nama, email, jurusan, atau skill peserta..."
                           class="w-full pl-9 pr-4 py-2 swiss-input">
                </div>

                <div class="w-full sm:w-60">
                    <select name="tahap" onchange="this.form.submit()" class="w-full swiss-input py-2">
                        <option value="">-- Semua Tahapan --</option>
                        @foreach($stages as $key => $st)
                            <option value="{{ $key }}" {{ request('tahap') == $key ? 'selected' : '' }}>
                                {{ $st['label'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="w-full sm:w-auto px-5 py-2.5 swiss-btn-primary text-xs">
                    Terapkan
                </button>

                @if(request('q') || request('tahap'))
                    <a href="{{ route('trainer.members.index') }}" class="w-full sm:w-auto px-4 py-2.5 swiss-btn-secondary text-xs text-center">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Members Table -->
        <div class="swiss-panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-rule font-mono text-[11px] uppercase tracking-wider text-ink-muted bg-surface-subtle">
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
                            <tr class="hover:bg-surface-subtle transition-colors duration-120">
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $m->avatar_url }}" alt="{{ $m->name }}" class="w-9 h-9 rounded-none object-cover border border-rule">
                                        <div>
                                            <a href="{{ route('trainer.members.show', $m->id) }}" class="font-semibold text-ink hover:text-accent-text transition-colors block">
                                                {{ $m->name }}
                                            </a>
                                            <span class="font-mono text-[11px] text-ink-muted">{{ $m->email }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap font-mono tabular-nums text-xs">
                                    <span class="text-ink block">{{ $profile?->no_hp ?? '—' }}</span>
                                    <span class="text-[11px] text-ink-muted">{{ $profile?->nik ? substr($profile->nik, 0, 6) . '******' : '—' }}</span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap text-xs">
                                    <span class="font-medium block text-ink">{{ $profile?->jurusan ?? '—' }}</span>
                                    <span class="font-mono text-[11px] text-ink-muted">{{ $profile?->pendidikan_terakhir ?? 'Belum isi' }}</span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="font-mono text-[10px] uppercase tracking-wider font-semibold px-2 py-0.5 rounded-none border border-accent/30 bg-accent-subtle text-accent-text">
                                        {{ str_replace('_', ' ', $profile?->tahap_saat_ini ?? 'pendaftaran') }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap w-36">
                                    <div class="flex items-center gap-2">
                                        <div class="w-full bg-rule h-[2px] overflow-hidden">
                                            <div class="bg-accent h-full" style="width: {{ $pct }}%"></div>
                                        </div>
                                        <span class="font-mono text-[11px] font-semibold tabular-nums text-ink-secondary">{{ $pct }}%</span>
                                    </div>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <x-badge-status :status="$m->latestPlacement?->status ?? 'proses'" />
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap text-right">
                                    <a href="{{ route('trainer.members.show', $m->id) }}" class="px-3.5 py-1.5 swiss-btn-primary text-xs">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-12 text-ink-muted text-xs">
                                    Tidak ada data member yang cocok dengan filter pencarian.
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
