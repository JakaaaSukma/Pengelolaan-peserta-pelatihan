{{--
  Animated Icons (Laravel Blade + Tailwind/Alpine port inspired by Skiper UI Animated Icons)
  Variants: arrow | menu | bell | theme | external | check
--}}
@props([
    'name' => 'arrow',
    'direction' => 'right',
    'openExpr' => 'false',
    'unread' => false,
    'unreadExpr' => null,
])

@if($name === 'arrow')
    <span {{ $attributes->class(['relative inline-flex items-center justify-center w-5 h-5 shrink-0']) }} aria-hidden="true">
        @if($direction === 'left')
            <svg class="w-4 h-4 transition-transform duration-300 ease-kinetic group-hover:-translate-x-0.5 motion-reduce:transition-none"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m15 18-6-6 6-6" />
            </svg>
            <span class="absolute left-[7px] h-[2px] w-3 origin-left scale-x-0 rounded-full bg-current transition-all duration-300 ease-kinetic group-hover:left-[5px] group-hover:scale-x-100 motion-reduce:transition-none"></span>
        @else
            <svg class="w-4 h-4 transition-transform duration-300 ease-kinetic group-hover:translate-x-0.5 motion-reduce:transition-none"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m9 18 6-6-6-6" />
            </svg>
            <span class="absolute right-[7px] h-[2px] w-3 origin-right scale-x-0 rounded-full bg-current transition-all duration-300 ease-kinetic group-hover:right-[5px] group-hover:scale-x-100 motion-reduce:transition-none"></span>
        @endif
    </span>
@elseif($name === 'menu')
    <span {{ $attributes->class(['relative grid w-4 h-4 place-items-center shrink-0']) }} aria-hidden="true">
        <span class="absolute h-[1.75px] w-full rounded-full bg-current transition-transform duration-200 ease-kinetic motion-reduce:transition-none"
              :class="{{ $openExpr }} ? 'translate-y-0 rotate-45' : '-translate-y-[5px] rotate-0'"></span>
        <span class="absolute h-[1.75px] w-full rounded-full bg-current transition-opacity duration-120 motion-reduce:transition-none"
              :class="{{ $openExpr }} ? 'opacity-0' : 'opacity-100'"></span>
        <span class="absolute h-[1.75px] w-full rounded-full bg-current transition-transform duration-200 ease-kinetic motion-reduce:transition-none"
              :class="{{ $openExpr }} ? 'translate-y-0 -rotate-45' : 'translate-y-[5px] rotate-0'"></span>
    </span>
@elseif($name === 'bell')
    <span {{ $attributes->class(['relative inline-flex items-center justify-center w-5 h-5 shrink-0']) }} aria-hidden="true">
        <svg class="w-[18px] h-[18px] origin-top group-hover:animate-bell-ring motion-reduce:animate-none"
             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9" />
            <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0" />
        </svg>
        @if($unreadExpr)
            <span x-show="{{ $unreadExpr }}"
                  @if(! $unread) style="display: none;" @endif
                  data-testid="bell-unread-dot"
                  class="absolute -top-0.5 -right-0.5 w-2 h-2 rounded-full bg-accent ring-2 ring-surface-elevated"></span>
        @elseif($unread)
            <span data-testid="bell-unread-dot"
                  class="absolute -top-0.5 -right-0.5 w-2 h-2 rounded-full bg-accent ring-2 ring-surface-elevated"></span>
        @endif
    </span>
@elseif($name === 'theme')
    <span {{ $attributes->class(['relative inline-flex items-center justify-center w-5 h-5 shrink-0']) }} aria-hidden="true">
        <svg class="w-[18px] h-[18px] transition-transform duration-300 ease-kinetic dark:scale-0 dark:-rotate-90 scale-100 rotate-0 motion-reduce:transition-none"
             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
        </svg>
        <svg class="w-[18px] h-[18px] absolute transition-transform duration-300 ease-kinetic scale-0 rotate-90 dark:scale-100 dark:rotate-0 motion-reduce:transition-none"
             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="4" />
            <path d="M12 2v2" /><path d="M12 20v2" /><path d="m4.93 4.93 1.41 1.41" /><path d="m17.66 17.66 1.41 1.41" /><path d="M2 12h2" /><path d="M20 12h2" /><path d="m6.34 17.66-1.41 1.41" /><path d="m19.07 4.93-1.41 1.41" />
        </svg>
    </span>
@elseif($name === 'external')
    <span {{ $attributes->class(['relative inline-flex items-center justify-center w-4 h-4 shrink-0']) }} aria-hidden="true">
        <svg class="w-3.5 h-3.5 transition-transform duration-200 ease-kinetic group-hover:translate-x-0.5 group-hover:-translate-y-0.5 motion-reduce:transition-none"
             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M7 17 17 7" /><path d="M7 7h10v10" />
        </svg>
    </span>
@elseif($name === 'check')
    <span {{ $attributes->class(['relative inline-flex items-center justify-center w-4 h-4 shrink-0']) }} aria-hidden="true">
        <svg class="w-3.5 h-3.5 transition-transform duration-200 ease-kinetic group-hover:scale-110 motion-reduce:transition-none"
             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 6 9 17l-5-5" />
        </svg>
    </span>
@endif
