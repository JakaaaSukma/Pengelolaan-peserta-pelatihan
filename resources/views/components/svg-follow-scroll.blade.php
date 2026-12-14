{{--
  Skiper 19 SVG Follow Scroll (Laravel Blade + Alpine port)
  Draws a continuous kinetic SVG stroke driven by document scroll progress.
--}}
@props([
    'variant' => 'ribbon', // ribbon | tracker
    'label' => 'Progres Gulir',
])

@if($variant === 'tracker')
    <div x-data="svgFollowScroll(0.05)"
         class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-full bg-surface-elevated border border-rule text-xs font-mono tabular-nums text-ink-secondary shadow-subtle">
        <svg width="26" height="26" viewBox="0 0 28 28" fill="none" class="shrink-0" aria-hidden="true">
            <circle cx="14" cy="14" r="10.5" stroke="var(--border-default)" stroke-width="2.25" />
            <path x-ref="path"
                  d="M14 3.5 A10.5 10.5 0 1 1 13.99 3.5"
                  stroke="var(--accent)"
                  stroke-width="2.25"
                  stroke-linecap="round"
                  :stroke-dasharray="pathTotal"
                  :stroke-dashoffset="dashOffset" />
        </svg>
        <span class="text-[11px] font-medium text-ink-muted">{{ $label }}</span>
        <span class="text-[11px] font-semibold text-ink" x-text="`${percent}%`">100%</span>
    </div>
@else
    <div x-data="svgFollowScroll(0.08)"
         class="hidden xl:block pointer-events-none fixed right-5 top-24 bottom-8 w-16 z-0 opacity-45 dark:opacity-55 select-none"
         aria-hidden="true">
        <svg viewBox="0 0 80 760" fill="none" preserveAspectRatio="none" class="w-full h-full overflow-visible">
            <path d="M48 8 C 68 85, 16 140, 44 218 C 72 296, 12 360, 46 438 C 74 502, 22 580, 46 658 C 58 698, 46 732, 46 752"
                  stroke="var(--border-default)"
                  stroke-width="2"
                  stroke-linecap="round" />
            <path x-ref="path"
                  d="M48 8 C 68 85, 16 140, 44 218 C 72 296, 12 360, 46 438 C 74 502, 22 580, 46 658 C 58 698, 46 732, 46 752"
                  stroke="var(--accent)"
                  stroke-width="2.5"
                  stroke-linecap="round"
                  :stroke-dasharray="pathTotal"
                  :stroke-dashoffset="dashOffset" />
        </svg>
    </div>
@endif
