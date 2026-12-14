{{--
  Skiper 40 Animated Link (Laravel Blade + Tailwind CSS v3 port of @skiper-ui/skiper40)
  Variants: 000 | 001 | 002 | 003 | 004 | 005
  Original concept & CSS motion by @gurvinder-singh02 (Skiper UI - https://skiper-ui.com).
--}}
@props([
    'href' => '#',
    'variant' => '001',
    'external' => false,
    'arrow' => null,
])

@php
    $normalized = preg_replace('/^link[-_]?/i', '', trim((string) $variant));
    if ($normalized === '') {
        $normalized = '001';
    }

    $variants = [
        '000' => [
            'link' => "group relative inline-flex items-center before:pointer-events-none before:absolute before:bottom-0 before:left-0 before:h-[0.05em] before:w-full before:bg-current before:content-[''] before:origin-right before:scale-x-0 before:transition-transform before:duration-300 before:ease-[cubic-bezier(0.4,0,0.2,1)] hover:before:origin-left hover:before:scale-x-100 before:motion-reduce:transition-none",
            'svg' => '',
            'defaultArrow' => false,
        ],
        '001' => [
            'link' => "group relative inline-flex items-center before:pointer-events-none before:absolute before:left-0 before:bottom-[-2px] before:h-[0.05em] before:w-full before:bg-current before:content-[''] before:origin-right before:scale-x-0 before:transition-transform before:duration-300 before:ease-[cubic-bezier(0.4,0,0.2,1)] hover:before:origin-left hover:before:scale-x-100 before:motion-reduce:transition-none",
            'svg' => 'ml-[0.3em] size-[0.55em] translate-y-1 opacity-0 transition-all duration-300 motion-reduce:transition-none group-hover:translate-y-0 group-hover:opacity-100',
            'defaultArrow' => true,
        ],
        '002' => [
            'link' => "group relative inline-flex items-center before:pointer-events-none before:absolute before:left-0 before:bottom-[-2px] before:h-[0.05em] before:w-full before:bg-current before:content-[''] before:origin-left before:scale-x-0 before:transition-transform before:duration-300 before:ease-[cubic-bezier(0.4,0,0.2,1)] hover:before:origin-right hover:before:scale-x-100 before:motion-reduce:transition-none",
            'svg' => 'ml-[0.3em] size-[0.55em] translate-y-1 opacity-0 transition-all duration-300 motion-reduce:transition-none group-hover:translate-y-0 group-hover:opacity-100',
            'defaultArrow' => true,
        ],
        '003' => [
            'link' => "group relative inline-flex items-center before:pointer-events-none before:absolute before:left-0 before:bottom-[-2px] before:h-[0.05em] before:w-full before:bg-current before:content-[''] before:origin-center before:scale-x-0 before:transition-transform before:duration-300 before:ease-[cubic-bezier(0.4,0,0.2,1)] hover:before:scale-x-100 before:motion-reduce:transition-none",
            'svg' => 'ml-[0.3em] size-[0.55em] translate-y-1 opacity-0 transition-all duration-300 motion-reduce:transition-none group-hover:translate-y-0 group-hover:opacity-100',
            'defaultArrow' => true,
        ],
        '004' => [
            'link' => "group relative inline-flex items-center px-2 before:pointer-events-none before:absolute before:left-0 before:bottom-0 before:z-[1] before:h-0 before:w-full before:bg-white before:mix-blend-difference before:content-[''] before:transition-all before:duration-300 before:ease-[cubic-bezier(0.4,0,0.2,1)] hover:before:h-[1.4em] before:motion-reduce:transition-none",
            'svg' => 'z-0 ml-[0.6em] size-[0.55em] translate-y-1 opacity-0 transition-all duration-300 motion-reduce:transition-none group-hover:translate-y-0 group-hover:rotate-45 group-hover:opacity-100',
            'defaultArrow' => true,
        ],
        '005' => [
            'link' => "group relative inline-flex items-center px-2 before:pointer-events-none before:absolute before:left-0 before:top-0 before:z-[1] before:h-full before:w-full before:bg-white before:mix-blend-difference before:content-[''] before:origin-left before:scale-x-0 before:transition-all before:duration-300 before:ease-[cubic-bezier(0.4,0,0.2,1)] hover:before:scale-x-100 before:motion-reduce:transition-none",
            'svg' => 'z-0 ml-[0.6em] size-[0.55em] -translate-x-1 rotate-45 opacity-0 transition-all duration-300 motion-reduce:transition-none group-hover:translate-x-0 group-hover:opacity-100',
            'defaultArrow' => true,
        ],
    ];

    $preset = $variants[$normalized] ?? $variants['001'];
    $showArrow = is_null($arrow) ? $preset['defaultArrow'] : (bool) $arrow;
@endphp

<a href="{{ $href }}"
   @if($external) target="_blank" rel="noopener noreferrer" @endif
   {{ $attributes->class([$preset['link']]) }}>
    {{ $slot }}

    @if($showArrow)
        <svg class="{{ $preset['svg'] ?: 'ml-[0.3em] size-[0.55em] translate-y-1 opacity-0 transition-all duration-300 motion-reduce:transition-none group-hover:translate-y-0 group-hover:opacity-100' }}"
             fill="none"
             viewBox="0 0 10 10"
             xmlns="http://www.w3.org/2000/svg"
             aria-hidden="true">
            <path d="M1.004 9.166 9.337.833m0 0v8.333m0-8.333H1.004"
                  stroke="currentColor"
                  stroke-width="1.25"
                  stroke-linecap="round"
                  stroke-linejoin="round" />
        </svg>
    @endif
</a>
