@props([
    'title',
    'value',
    'subtitle' => null,
    'icon' => 'analytics',
    'badge' => null,
    'badgeType' => 'info', // success, info, warning
    'color' => 'primary'   // primary, secondary, tertiary, emerald
])

@php
    $badgeClass = match($badgeType) {
        'success' => 'text-status-success bg-status-success-subtle border-status-success/40',
        'warning' => 'text-status-warning bg-status-warning-subtle border-status-warning/40',
        default => 'text-accent-text bg-accent-subtle border-accent/40',
    };
    $accentRule = match($badgeType) {
        'success' => 'border-t-2 border-t-status-success',
        'warning' => 'border-t-2 border-t-status-warning',
        default => 'border-t-2 border-t-rule-strong',
    };
@endphp

<div class="bg-surface-elevated border border-rule {{ $accentRule }} rounded-none swiss-card-hover flex flex-col justify-between">
    <!-- Top Data Header Rule -->
    <div class="px-5 py-3 border-b border-rule-subtle flex items-center justify-between gap-2">
        <span class="font-mono text-[10px] font-semibold uppercase tracking-[0.1em] text-ink-muted leading-none">{{ $title }}</span>
        @if($badge)
            <span class="inline-flex items-center font-mono text-[9px] font-semibold uppercase tracking-[0.08em] px-1.5 py-0.5 rounded-none border {{ $badgeClass }}">
                {{ $badge }}
            </span>
        @else
            <span class="material-symbols-outlined text-[16px] text-ink-muted">{{ $icon }}</span>
        @endif
    </div>

    <!-- Bottom Tabular Metric Readout -->
    <div class="p-5 flex items-end justify-between gap-3"
         x-data="{ count: 0, target: {{ (int)$value }} }"
         x-init="
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || target === 0) {
                count = target;
            } else {
                let current = 0;
                let step = Math.max(1, Math.floor(target / 15));
                let timer = setInterval(() => {
                    current += step;
                    if (current >= target) {
                        count = target;
                        clearInterval(timer);
                    } else {
                        count = current;
                    }
                }, 16);
            }
         ">
        <div class="flex items-baseline gap-2">
            <span class="font-mono text-[2rem] leading-none tracking-[-0.04em] font-semibold tabular-nums text-ink" x-text="count">
                {{ $value }}
            </span>
            @if($subtitle)
                <span class="font-mono text-[11px] uppercase tracking-wider text-ink-muted">{{ $subtitle }}</span>
            @endif
        </div>
        <span class="material-symbols-outlined text-[18px] text-ink-muted/50">{{ $icon }}</span>
    </div>
</div>
