@props(['stages', 'currentStage' => 'pendaftaran'])

@php
    $stagesList = is_array($stages) ? $stages : [];
    $completedCount = 0;
    foreach ($stagesList as $st) {
        if (($st['status'] ?? '') === 'selesai') $completedCount++;
    }
    $scaleRatio = count($stagesList) > 1 ? min(1, $completedCount / (count($stagesList) - 1)) : 0;
@endphp

<div class="w-full overflow-x-auto pb-2 pt-2">
    <div class="min-w-[740px] grid grid-cols-6 relative gap-2">
        <!-- Base Track -->
        <div class="absolute left-5 right-[16.66%] top-5 h-[2px] rounded-full bg-rule-subtle z-0"></div>

        <!-- Animated Active Track -->
        <div class="absolute left-5 right-[16.66%] top-[19px] h-[3px] rounded-full bg-accent z-0 origin-left transition-transform duration-320 ease-kinetic"
             x-data="{ ratio: 0 }"
             x-init="setTimeout(() => ratio = {{ $scaleRatio }}, 120)"
             :style="`transform: scaleX(${ratio})`"></div>

        @foreach($stagesList as $index => $stage)
            @php
                $status = $stage['status'] ?? 'belum_mulai';
                $isCurrent = $stage['is_current'] ?? false;
            @endphp
            <div class="group flex flex-col items-start relative z-10 pr-2">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center transition-all duration-200 ease-kinetic group-hover:-translate-y-0.5 {{
                    $status === 'selesai'
                        ? 'bg-accent text-accent-fg shadow-subtle'
                        : ($isCurrent
                            ? 'bg-surface-elevated text-accent-text border-2 border-accent shadow-lift'
                            : 'bg-surface-subtle text-ink-muted border border-rule')
                }}">
                    @if($status === 'selesai')
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check</span>
                    @elseif($isCurrent)
                        <span class="w-2.5 h-2.5 rounded-full bg-accent"></span>
                    @else
                        <span class="font-mono text-xs font-semibold tabular-nums">0{{ $index + 1 }}</span>
                    @endif
                </div>

                <div class="flex flex-col items-start mt-3 w-full pt-2">
                    <div class="flex items-center justify-between w-full gap-1 mb-1">
                        <span class="font-mono text-[10px] font-medium text-ink-muted tabular-nums">Tahap 0{{ $index + 1 }}</span>
                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full border {{
                            $status === 'selesai'
                                ? 'border-status-success/30 bg-status-success-subtle text-status-success'
                                : ($isCurrent
                                    ? 'border-accent/40 bg-accent-subtle text-accent-text'
                                    : 'border-rule-subtle bg-surface-subtle text-ink-muted')
                        }}">
                            {{ $status === 'selesai' ? 'Selesai' : ($isCurrent ? 'Aktif' : 'Tunda') }}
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
