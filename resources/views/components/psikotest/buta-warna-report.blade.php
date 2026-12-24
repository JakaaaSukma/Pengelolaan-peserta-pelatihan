@props([
    'attempt',
    'classification' => null,
])

@php
    $result = $classification ?? \App\Services\ButaWarnaBank::classify($attempt);
    $badgeClass = match ($result['badge']) {
        'success' => 'bg-status-success-subtle text-status-success border-status-success/30',
        'warning' => 'bg-status-warning-subtle text-status-warning border-status-warning/30',
        default => 'bg-status-danger-subtle text-status-danger border-status-danger/30',
    };
@endphp

<div class="space-y-6">
    <!-- Banner Klasifikasi -->
    <div class="p-5 rounded-xl border bg-surface-subtle/70 border-rule space-y-2">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <span class="text-xs font-semibold uppercase tracking-wider text-ink-muted">Kesimpulan Skrining Ishihara</span>
            <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $badgeClass }}">
                {{ $result['label'] }}
            </span>
        </div>
        <p class="text-xs sm:text-sm text-ink-secondary leading-relaxed">
            {{ $result['summary'] }}
        </p>
    </div>

    <!-- Skor Ringkas -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-4 rounded-xl bg-surface-subtle/70 border border-rule-subtle">
            <span class="text-[11px] text-ink-muted block">Skor Akurasi</span>
            <span class="font-mono text-2xl font-bold text-ink tabular-nums mt-1 block">{{ round((float) $attempt->score_percentage, 2) }}%</span>
        </div>
        <div class="p-4 rounded-xl bg-surface-subtle/70 border border-rule-subtle">
            <span class="text-[11px] text-ink-muted block">Plat Benar</span>
            <span class="font-mono text-2xl font-bold text-status-success tabular-nums mt-1 block">{{ $attempt->correct_count }} / {{ $attempt->total_questions }}</span>
        </div>
        <div class="p-4 rounded-xl bg-surface-subtle/70 border border-rule-subtle">
            <span class="text-[11px] text-ink-muted block">Plat Salah</span>
            <span class="font-mono text-2xl font-bold text-status-danger tabular-nums mt-1 block">{{ $attempt->wrong_count }}</span>
        </div>
        <div class="p-4 rounded-xl bg-surface-subtle/70 border border-rule-subtle">
            <span class="text-[11px] text-ink-muted block">Tidak Dijawab</span>
            <span class="font-mono text-2xl font-bold text-ink-muted tabular-nums mt-1 block">{{ $attempt->unanswered_count }}</span>
        </div>
    </div>

    <!-- Rincian Per Kategori Spektrum -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        @foreach($result['breakdown'] as $groupMeta)
            <div class="p-3.5 rounded-xl bg-surface-subtle/50 border border-rule-subtle flex items-center justify-between gap-2 text-xs">
                <span class="font-medium text-ink-secondary">{{ $groupMeta['label'] }}</span>
                <span class="font-mono font-bold text-ink tabular-nums">{{ $groupMeta['correct'] }} / {{ $groupMeta['total'] }}</span>
            </div>
        @endforeach
    </div>

    <!-- Tabel Jawaban 12 Plat -->
    <div class="overflow-x-auto border border-rule-subtle rounded-xl">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="border-b border-rule bg-surface-subtle/70 text-ink-muted font-semibold">
                    <th class="py-3 px-4">Plat</th>
                    <th class="py-3 px-4">Kategori Spektrum</th>
                    <th class="py-3 px-4">Jawaban Peserta</th>
                    <th class="py-3 px-4">Angka Seharusnya</th>
                    <th class="py-3 px-4 text-right">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-rule-subtle">
                @foreach($attempt->answers as $ans)
                    <tr class="hover:bg-surface-subtle/50">
                        <td class="py-3 px-4 font-mono font-bold text-ink">#{{ $ans->question_order }}</td>
                        <td class="py-3 px-4 text-ink-secondary">{{ \App\Services\ButaWarnaBank::groupLabel($ans->question_group) }}</td>
                        <td class="py-3 px-4 font-mono font-semibold {{ $ans->member_answer !== null ? 'text-ink' : 'text-ink-muted italic' }}">
                            {{ $ans->member_answer ?? 'Kosong' }}
                        </td>
                        <td class="py-3 px-4 font-mono font-semibold text-status-success">
                            {{ $ans->expected_display }}
                        </td>
                        <td class="py-3 px-4 text-right whitespace-nowrap">
                            @if($ans->is_correct === true)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-status-success-subtle text-status-success border border-status-success/25">Benar</span>
                            @elseif($ans->is_correct === false)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-status-danger-subtle text-status-danger border border-status-danger/25">Salah</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-surface-subtle text-ink-muted border border-rule">Tidak Dijawab</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
