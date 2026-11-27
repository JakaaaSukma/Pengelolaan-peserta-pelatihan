@props(['stages', 'currentStage' => 'pendaftaran'])

@php
    $stagesList = is_array($stages) ? $stages : [];
    $completedCount = 0;
    foreach ($stagesList as $st) {
        if (($st['status'] ?? '') === 'selesai') $completedCount++;
    }
    $scaleRatio = count($stagesList) > 1 ? min(1, $completedCount / (count($stagesList) - 1)) : 0;
@endphp

<div class="w-full overflow-x-auto pb-2 pt-1">
    <div class="min-w-[740px] grid grid-cols-6 relative">
        <!-- Precision 1px Hairline Track -->
        <div class="absolute left-4 right-[16.66%] top-4 h-[1px] bg-rule z-0"></div>

        <!-- Precision 2px Active Rule (Transform-only GPU animation) -->
        <div class="absolute left-4 right-[16.66%] top-[15px] h-[2px] bg-accent z-0 origin-left transition-transform duration-320 ease-swiss"
             x-data="{ ratio: 0 }"
             x-init="setTimeout(() => ratio = {{ $scaleRatio }}, 120)"
             :style="`transform: scaleX(${ratio})`"></div>

        @foreach($stagesList as $index => $stage)
            @php
                $status = $stage['status'] ?? 'belum_mulai';
                $isCurrent = $stage['is_current'] ?? false;
            @endphp
            <div class="flex flex-col items-start relative z-10 pr-4">
                <!-- Minimalist Square Status Marker -->
                <div class="w-8 h-8 rounded-none flex items-center justify-center transition-colors duration-200 ease-swiss {{
                    $status === 'selesai'
                        ? 'bg-accent text-accent-fg border border-accent'
                        : ($isCurrent
                            ? 'bg-surface-elevated text-accent-text border-2 border-accent'
                            : 'bg-surface-subtle text-ink-muted border border-rule')
                }}">
                    @if($status === 'selesai')
                        <span class="material-symbols-outlined text-[16px]">check</span>
                    @elseif($isCurrent)
                        <span class="w-2.5 h-2.5 bg-accent rounded-none"></span>
                    @else
                        <span class="font-mono text-[10px] font-semibold tabular-nums">0{{ $index + 1 }}</span>
                    @endif
                </div>

                <!-- Left-Aligned Swiss Stage Metadata -->
                <div class="flex flex-col items-start mt-3 w-full border-t border-rule-subtle pt-2.5">
                    <div class="flex items-center justify-between w-full gap-1 mb-1">
                        <span class="font-mono text-[10px] text-ink-muted tabular-nums">TAHAP 0{{ $index + 1 }}</span>
                        <span class="font-mono text-[9px] uppercase tracking-[0.08em] px-1.5 py-0.5 rounded-none border {{
                            $status === 'selesai'
                                ? 'border-status-success/40 bg-status-success-subtle text-status-success font-semibold'
                                : ($isCurrent
                                    ? 'border-accent/50 bg-accent-subtle text-accent-text font-semibold'
                                    : 'border-rule-subtle bg-surface-subtle text-ink-muted')
                        }}">
                            {{ $status === 'selesai' ? 'SELESAI' : ($isCurrent ? 'AKTIF' : 'TUNDA') }}
                        </span>
                    </div>
                    <span class="text-xs leading-snug {{ $isCurrent ? 'text-ink font-semibold' : ($status === 'selesai' ? 'text-ink font-medium' : 'text-ink-muted') }}">
                        {{ $stage['label'] }}
                    </span>
                </div>
            </div>
        @endforeach
    </div>
</div>
