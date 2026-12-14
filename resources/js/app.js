import './bootstrap';
import Alpine from 'alpinejs';
import Swiper from 'swiper';
import { Autoplay, EffectCoverflow, Keyboard, Navigation, Pagination } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/effect-coverflow';
import 'swiper/css/pagination';
import 'swiper/css/navigation';
import { createPauliEngine } from './psikotest/pauli-engine.ts';
import { createTrainerKraepelinReport } from './psikotest/trainer-kraepelin-report.ts';

window.Alpine = Alpine;
window.createPauliEngine = createPauliEngine;
window.createTrainerKraepelinReport = createTrainerKraepelinReport;

// Theme store for Dark/Light mode persistence
Alpine.store('theme', {
    dark: localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches),
    toggle() {
        this.dark = !this.dark;
        localStorage.setItem('theme', this.dark ? 'dark' : 'light');
        this.apply();
    },
    apply() {
        if (this.dark) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    },
    init() {
        this.apply();
    }
});

// Toast notification store
Alpine.store('toast', {
    show: false,
    message: '',
    type: 'success',
    notify(msg, type = 'success') {
        this.message = msg;
        this.type = type;
        this.show = true;
        setTimeout(() => {
            this.show = false;
        }, 4000);
    }
});

// Exam UI lock store: disables navigation/outside links during active psikotest
Alpine.store('examLock', {
    locked: false,
    set(val) {
        this.locked = Boolean(val);
    }
});

// Skiper 19: SVG Path Follow Scroll Progress
Alpine.data('svgFollowScroll', (initialRatio = 0.08) => ({
    progress: initialRatio,
    pathTotal: 1,
    reducedMotion: false,
    _raf: null,
    init() {
        this.reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const path = this.$refs.path;
        if (path && typeof path.getTotalLength === 'function') {
            this.pathTotal = path.getTotalLength() || 1;
        }
        if (this.reducedMotion) {
            this.progress = 1;
            return;
        }
        const update = () => {
            const doc = document.documentElement;
            const maxScroll = Math.max(1, doc.scrollHeight - window.innerHeight);
            const raw = doc.scrollHeight <= window.innerHeight + 24
                ? 1
                : Math.min(1, Math.max(0, window.scrollY / maxScroll));
            this.progress = initialRatio + raw * (1 - initialRatio);
            this._raf = null;
        };
        const onScroll = () => {
            if (!this._raf) {
                this._raf = window.requestAnimationFrame(update);
            }
        };
        update();
        window.addEventListener('scroll', onScroll, { passive: true });
        window.addEventListener('resize', onScroll, { passive: true });
    },
    get dashOffset() {
        return Math.max(0, this.pathTotal * (1 - this.progress));
    },
    get percent() {
        return Math.round(this.progress * 100);
    }
}));

// Skiper 49: Inverted Perspective Coverflow Carousel
Alpine.data('perspectiveCarousel', (options = {}) => ({
    swiper: null,
    playing: Boolean(options.autoplay) && !window.matchMedia('(prefers-reduced-motion: reduce)').matches,
    activeIndex: 1,
    totalSlides: options.count || 0,
    init() {
        const container = this.$refs.swiper;
        if (!container) return;

        const slideCount = container.querySelectorAll('.swiper-slide').length;
        this.totalSlides = slideCount;
        const enableLoop = Boolean(options.loop) && slideCount >= 3;
        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        this.swiper = new Swiper(container, {
            modules: [EffectCoverflow, Autoplay, Pagination, Navigation, Keyboard],
            effect: 'coverflow',
            grabCursor: true,
            centeredSlides: true,
            slidesPerView: 'auto',
            loop: enableLoop,
            initialSlide: slideCount >= 3 ? 1 : 0,
            speed: reduced ? 0 : 480,
            keyboard: {
                enabled: true,
                onlyInViewport: true,
            },
            coverflowEffect: {
                rotate: 36,
                stretch: 0,
                depth: 110,
                modifier: 1,
                slideShadows: false,
            },
            autoplay: this.playing
                ? {
                    delay: options.delay || 3600,
                    disableOnInteraction: true,
                    pauseOnMouseEnter: true,
                }
                : false,
            pagination: this.$refs.pagination
                ? {
                    el: this.$refs.pagination,
                    clickable: true,
                }
                : false,
            navigation: {
                nextEl: this.$refs.next,
                prevEl: this.$refs.prev,
            },
            on: {
                slideChange: (sw) => {
                    this.activeIndex = (sw.realIndex ?? sw.activeIndex) + 1;
                },
                autoplayStop: () => {
                    this.playing = false;
                },
            },
        });
    },
    toggleAutoplay() {
        if (!this.swiper || !this.swiper.autoplay) return;
        if (this.playing) {
            this.swiper.autoplay.stop();
            this.playing = false;
        } else {
            this.swiper.params.autoplay = {
                delay: 3600,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            };
            this.swiper.autoplay.start();
            this.playing = true;
        }
    }
}));

Alpine.start();
