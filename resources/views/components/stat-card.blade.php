@props([
    'title',
    'value',
    'subtitle' => null,
    'icon' => 'analytics',
    'badge' => null,
    'badgeType' => 'info',
])

@php
    $badgeClass = match($badgeType) {
        'success' => 'text-status-success bg-status-success-subtle border-status-success/30',
        'warning' => 'text-status-warning bg-status-warning-subtle border-status-warning/30',
        default => 'text-accent-text bg-accent-subtle border-accent/30',
    };
    $iconWrapClass = match($badgeType) {
        'success' => 'bg-status-success-subtle text-status-success',
        'warning' => 'bg-status-warning-subtle text-status-warning',
        default => 'bg-accent-subtle text-accent-text',
    };
@endphp

<div class="group bg-surface-elevated border border-rule-subtle rounded-2xl swiss-card-hover p-4 sm:p-5 flex flex-col justify-between gap-4 min-w-0">
    <div class="flex flex-wrap items-center justify-between gap-1.5 min-w-0">
        <span class="text-xs font-medium text-ink-secondary truncate">{{ $title }}</span>
        @if($badge)
            <span class="inline-flex items-center text-[10px] sm:text-[11px] font-semibold px-2 py-0.5 rounded-full border {{ $badgeClass }} shrink-0">
                {{ $badge }}
            </span>
        @else
            <span class="w-8 h-8 rounded-lg {{ $iconWrapClass }} flex items-center justify-center transition-transform duration-200 ease-kinetic group-hover:scale-105 shrink-0" aria-hidden="true">
                <span class="material-symbols-outlined text-[17px]">{{ $icon }}</span>
            </span>
        @endif
    </div>

    <div class="flex items-end justify-between gap-3"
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
            <span class="font-mono text-3xl leading-none tracking-tight font-bold tabular-nums text-ink" x-text="count">
                {{ $value }}
            </span>
            @if($subtitle)
                <span class="text-xs font-medium text-ink-muted">{{ $subtitle }}</span>
            @endif
        </div>
        @if($badge)
            <span class="w-8 h-8 rounded-lg bg-surface-subtle text-ink-muted flex items-center justify-center transition-colors duration-200 group-hover:text-ink" aria-hidden="true">
                <span class="material-symbols-outlined text-[17px]">{{ $icon }}</span>
            </span>
        @endif
    </div>
</div>
