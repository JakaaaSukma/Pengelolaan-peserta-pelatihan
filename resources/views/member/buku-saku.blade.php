<x-layouts.app title="Buku Saku Digital">
    <div class="space-y-8">
        <!-- Header -->
        <div class="pb-6 border-b border-rule-subtle flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block mb-1.5">
                    Rekam Jejak Kompetensi
                </span>
                <h1 class="font-headline text-2xl sm:text-3xl font-bold tracking-tight text-ink">
                    Buku Saku Digital
                </h1>
                <p class="text-sm text-ink-secondary mt-1.5 max-w-[65ch]">
                    Dokumentasi riwayat pelatihan, akumulasi nilai evaluasi teknis, serta arsip wawancara kerja yang telah Anda lalui.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <x-svg-follow-scroll variant="tracker" label="Progres Rapor" />
                <button type="button" onclick="window.print()" class="min-h-[42px] px-4 py-2 swiss-btn-secondary text-xs flex items-center gap-2">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">print</span>
                    <span>Cetak Rapor Digital</span>
                </button>
            </div>
        </div>

        <!-- 4 KPI Counters -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            <x-stat-card title="Pelatihan Diikuti" :value="$totalTrainingsAttended" subtitle="Sesi" icon="school" />
            <x-stat-card title="Total Interview" :value="$totalInterviews" subtitle="Mitra" icon="contact_mail" />
            <x-stat-card title="Wawancara Lolos" :value="$passedInterviews" subtitle="Penawaran" icon="celebration" badge="Prestasi" badgeType="success" />
            <x-stat-card title="Rata-rata Nilai" :value="round($averageScore ?: 0)" subtitle="/100" icon="grade" badge="Evaluasi" />
        </div>

        <!-- Achievement Badges -->
        <div class="swiss-panel p-6 md:p-8">
            <div class="pb-4 border-b border-rule-subtle mb-6">
                <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted block mb-1">01 · Pencapaian</span>
                <h2 class="font-headline text-xl font-bold text-ink">Lencana Kompetensi</h2>
                <p class="text-xs text-ink-secondary mt-1">
                    Indikator pencapaian objektif berdasarkan kehadiran dan seleksi industri.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($badges as $b)
                    <div class="p-5 rounded-2xl border transition-all duration-200 {{
                        $b['unlocked']
                            ? 'bg-surface-elevated border-rule border-t-2 border-t-accent shadow-subtle'
                            : 'bg-surface-subtle/60 border-rule-subtle opacity-65'
                    }}">
                        <div class="flex items-center justify-between mb-4">
                            <span class="w-10 h-10 rounded-xl flex items-center justify-center {{ $b['unlocked'] ? 'bg-accent-subtle text-accent-text' : 'bg-surface-elevated text-ink-muted' }}" aria-hidden="true">
                                <span class="material-symbols-outlined text-[22px]">{{ $b['icon'] }}</span>
                            </span>
                            <span class="text-[10px] uppercase tracking-wider font-semibold px-2.5 py-0.5 rounded-full border {{ $b['unlocked'] ? 'border-accent/30 bg-accent-subtle text-accent-text' : 'border-rule bg-surface-elevated text-ink-muted' }}">
                                {{ $b['unlocked'] ? 'Terbuka' : 'Terkunci' }}
                            </span>
                        </div>
                        <h3 class="font-headline text-sm font-bold text-ink">{{ $b['title'] }}</h3>
                        <p class="text-xs text-ink-secondary mt-1 leading-relaxed">{{ $b['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Section 1: Riwayat Pelatihan & Nilai -->
        <div class="swiss-panel p-6 md:p-8">
            <div class="pb-4 border-b border-rule-subtle mb-6">
                <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted block mb-1">02 · Pelatihan Vokasi</span>
                <h2 class="font-headline text-xl font-bold text-ink">Riwayat Kehadiran & Evaluasi Nilai</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-rule text-xs font-semibold text-ink-muted">
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4">Materi Pelatihan</th>
                            <th class="py-3 px-4">Instruktur</th>
                            <th class="py-3 px-4">Kehadiran</th>
                            <th class="py-3 px-4">Nilai</th>
                            <th class="py-3 px-4">Catatan Evaluasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rule-subtle text-xs sm:text-sm">
                        @forelse($attendances as $att)
                            <tr class="hover:bg-surface-subtle/70 transition-colors">
                                <td class="py-4 px-4 whitespace-nowrap font-mono tabular-nums text-xs">
                                    <span class="text-ink font-medium block">{{ $att->training->tanggal->format('d M Y') }}</span>
                                    <span class="text-[11px] text-ink-muted">{{ substr($att->training->jam_mulai, 0, 5) }} - {{ substr($att->training->jam_selesai, 0, 5) }} WIB</span>
                                </td>
                                <td class="py-4 px-4 max-w-xs">
                                    <span class="font-semibold text-ink block">{{ $att->training->judul }}</span>
                                    <span class="text-xs text-ink-secondary line-clamp-1">{{ $att->training->materi }}</span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap text-xs text-ink-secondary">
                                    {{ $att->training->trainer->name }}
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <x-badge-status :status="$att->status_kehadiran" />
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap font-mono tabular-nums">
                                    @if($att->nilai !== null)
                                        <span class="font-semibold text-sm {{ $att->nilai >= 85 ? 'text-status-success' : 'text-accent-text' }}">
                                            {{ $att->nilai }}<span class="text-ink-muted text-xs">/100</span>
                                        </span>
                                    @else
                                        <span class="text-ink-muted text-xs">-</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-xs text-ink-secondary max-w-xs">
                                    {{ $att->catatan ?? 'Belum ada catatan khusus.' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-8 text-ink-muted text-xs">
                                    Belum ada catatan kehadiran pelatihan. Ikuti sesi kelas terdekat untuk mulai mencatat evaluasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section 2: Riwayat Interview & Feedback -->
        <div class="swiss-panel p-6 md:p-8">
            <div class="pb-4 border-b border-rule-subtle mb-6">
                <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted block mb-1">03 · Rekrutmen Industri</span>
                <h2 class="font-headline text-xl font-bold text-ink">Riwayat Wawancara & Feedback Mitra</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-rule text-xs font-semibold text-ink-muted">
                            <th class="py-3 px-4">Perusahaan & Posisi</th>
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4">Metode</th>
                            <th class="py-3 px-4">Konfirmasi</th>
                            <th class="py-3 px-4">Hasil</th>
                            <th class="py-3 px-4">Feedback</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rule-subtle text-xs sm:text-sm">
                        @forelse($interviews as $inv)
                            <tr class="hover:bg-surface-subtle/70 transition-colors">
                                <td class="py-4 px-4 max-w-xs">
                                    <span class="font-semibold text-ink block">{{ $inv->perusahaan }}</span>
                                    <span class="text-xs text-accent-text font-medium">{{ $inv->posisi }}</span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap font-mono tabular-nums text-xs">
                                    <span class="text-ink block">{{ $inv->tanggal->format('d M Y') }}</span>
                                    <span class="text-[11px] text-ink-muted">{{ substr($inv->jam, 0, 5) }} WIB</span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <x-badge-status :status="$inv->tipe" />
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <x-badge-status :status="$inv->confirmation?->status ?? 'menunggu'" />
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <x-badge-status :status="$inv->hasil" />
                                </td>
                                <td class="py-4 px-4 text-xs text-ink-secondary max-w-xs">
                                    {{ $inv->feedback ?? 'Feedback dalam proses review mitra.' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-8 text-ink-muted text-xs">
                                    Belum ada data wawancara kerja yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section 3: Catatan Perkembangan -->
        <div class="swiss-panel p-6 md:p-8">
            <div class="pb-4 border-b border-rule-subtle mb-6">
                <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted block mb-1">04 · Mentoring</span>
                <h2 class="font-headline text-xl font-bold text-ink">Catatan Perkembangan Instruktur</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse($progressNotes as $pn)
                    <div class="p-5 rounded-2xl bg-surface-subtle/70 border border-rule-subtle space-y-3">
                        <div class="flex items-center justify-between pb-2.5 border-b border-rule-subtle">
                            <div>
                                <span class="font-semibold text-xs text-ink block">{{ $pn->trainer->name }}</span>
                                <span class="text-[11px] text-ink-muted">Instruktur Vokasi</span>
                            </div>
                            <span class="font-mono text-[11px] tabular-nums text-ink-muted">{{ $pn->created_at->format('d M Y') }}</span>
                        </div>
                        <p class="text-sm text-ink-secondary leading-relaxed">
                            "{{ $pn->catatan }}"
                        </p>
                    </div>
                @empty
                    <div class="col-span-2 text-center py-8 text-ink-muted text-xs">
                        Belum ada catatan evaluasi khusus dari instruktur.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.app>
