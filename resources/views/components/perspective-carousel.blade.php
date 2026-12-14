{{--
  Skiper 49 Inverted Perspective Carousel (Laravel Blade + Swiper Coverflow port)
  Attribution: Inspired by @skiper-ui/skiper49 by @gurvinder-singh02 (https://skiper-ui.com)
--}}
@props([
    'title' => null,
    'subtitle' => null,
    'autoplay' => false,
    'loop' => true,
    'count' => 0,
])

<section x-data="perspectiveCarousel({ autoplay: {{ $autoplay ? 'true' : 'false' }}, loop: {{ $loop ? 'true' : 'false' }}, count: {{ (int) $count }} })"
         {{ $attributes->class(['swiss-panel p-5 sm:p-7 overflow-hidden']) }}>
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-5 mb-4 border-b border-rule-subtle">
        <div>
            @if($subtitle)
                <span class="text-xs font-semibold uppercase tracking-wider text-accent-text block mb-1">{{ $subtitle }}</span>
            @endif
            @if($title)
                <h2 class="font-headline text-lg sm:text-xl font-bold tracking-tight text-ink">{{ $title }}</h2>
            @endif
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <span class="font-mono text-xs tabular-nums text-ink-muted mr-2" x-show="totalSlides > 0">
                <span class="text-ink font-semibold" x-text="activeIndex">1</span>
                <span>/</span>
                <span x-text="totalSlides">{{ $count }}</span>
            </span>

            @if($autoplay)
                <button type="button"
                        @click="toggleAutoplay()"
                        :aria-pressed="playing.toString()"
                        aria-label="Jeda atau lanjutkan putar otomatis carousel"
                        class="h-9 px-3 rounded-lg border border-rule bg-surface-subtle hover:border-rule-strong text-xs font-medium text-ink-secondary hover:text-ink transition-colors flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]" x-text="playing ? 'pause' : 'play_arrow'" aria-hidden="true"></span>
                    <span x-text="playing ? 'Jeda' : 'Putar'">Putar</span>
                </button>
            @endif

            <button type="button"
                    x-ref="prev"
                    aria-label="Slide sebelumnya"
                    class="group w-9 h-9 rounded-lg border border-rule bg-surface-elevated hover:border-rule-strong hover:bg-surface-subtle text-ink transition-colors flex items-center justify-center">
                <x-animated-icon name="arrow" direction="left" />
            </button>

            <button type="button"
                    x-ref="next"
                    aria-label="Slide berikutnya"
                    class="group w-9 h-9 rounded-lg border border-rule bg-surface-elevated hover:border-rule-strong hover:bg-surface-subtle text-ink transition-colors flex items-center justify-center">
                <x-animated-icon name="arrow" direction="right" />
            </button>
        </div>
    </div>

    <div class="swiper skiper49-carousel" x-ref="swiper">
        <div class="swiper-wrapper items-stretch">
            {{ $slot }}
        </div>
        <div class="swiper-pagination" x-ref="pagination"></div>
    </div>
</section>
