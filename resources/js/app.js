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

// Trainer schedule participant picker (supports multi-member selection + batch NIK lookup & verification)
Alpine.data('trainerSchedulePicker', (config = {}) => ({
    tipe: config.initialTipe || 'offline',
    supportsAllScope: Boolean(config.supportsAllScope),
    inviteScope: config.supportsAllScope ? (config.initialInviteScope || 'selected') : 'selected',
    allInviteMembers: [],
    memberById: new Map(),
    selectedMemberIds: Array.isArray(config.initialSelectedIds) ? config.initialSelectedIds.map(Number) : [],
    selectedMap: {},
    lookupUrl: config.lookupUrl || '',

    // Filter & windowed rendering state
    filterName: '',
    filterRegDateFrom: '',
    filterRegDateTo: '',
    filterCodeReff: '',
    displayLimit: 25,

    // Batch NIK lookup & verification state
    nikInput: '',
    nikLoading: false,
    nikError: '',
    nikResult: null,
    nikCheckedIds: [],
    nikDecision: null, // null | 'confirmed'
    lastLookedUpRaw: '',
    confirmedNikMap: {}, // { [userId]: nikString }

    init() {
        const rawMembers = Array.isArray(config.members) ? config.members : [];
        this.allInviteMembers = rawMembers.map((m) => this.normalizeMember(m));
        this.memberById = new Map(this.allInviteMembers.map((m) => [m.id, m]));
        this.rebuildSelectedMap();
    },

    normalizeMember(m) {
        const id = Number(m.id);
        const name = String(m.name || '');
        const email = String(m.email || '');
        const codeReff = String(m.code_reff || '');
        return {
            id,
            name,
            email,
            code_reff: codeReff,
            registered_date: String(m.registered_date || ''),
            registered_label: String(m.registered_label || '-'),
            nameLower: name.toLowerCase(),
            emailLower: email.toLowerCase(),
            codeReffUpper: codeReff.toUpperCase(),
        };
    },

    rebuildSelectedMap() {
        const nextMap = {};
        for (const id of this.selectedMemberIds) {
            nextMap[Number(id)] = true;
        }
        this.selectedMap = nextMap;
    },

    resetDisplayLimit() {
        this.displayLimit = 25;
    },

    showMoreMembers() {
        this.displayLimit += 30;
    },

    get filteredInviteMembers() {
        const q = this.filterName.trim().toLowerCase();
        const dFrom = this.filterRegDateFrom;
        const dTo = this.filterRegDateTo;
        const reff = this.filterCodeReff;
        const reffUpper = reff ? reff.toUpperCase() : '';

        if (!q && !dFrom && !dTo && !reff) {
            return this.allInviteMembers;
        }

        return this.allInviteMembers.filter((m) => {
            if (q && !m.nameLower.includes(q) && !m.emailLower.includes(q)) {
                return false;
            }
            if (dFrom && (!m.registered_date || m.registered_date < dFrom)) {
                return false;
            }
            if (dTo && (!m.registered_date || m.registered_date > dTo)) {
                return false;
            }
            if (reff === '__empty__' && m.code_reff !== '') {
                return false;
            }
            if (reff && reff !== '__empty__' && m.codeReffUpper !== reffUpper) {
                return false;
            }
            return true;
        });
    },

    get visibleInviteMembers() {
        const list = this.filteredInviteMembers;
        return list.length > this.displayLimit ? list.slice(0, this.displayLimit) : list;
    },

    get hasMoreInviteMembers() {
        return this.filteredInviteMembers.length > this.displayLimit;
    },

    get visibleSelectedSummaries() {
        const slice = this.selectedMemberIds.slice(0, 12);
        return slice.map((id) => {
            const numId = Number(id);
            const found = this.memberById.get(numId);
            return {
                id: numId,
                name: found ? found.name : `Peserta #${numId}`,
                nik: this.confirmedNikMap[numId] || '',
            };
        });
    },

    get extraSelectedCount() {
        return Math.max(0, this.selectedMemberIds.length - 12);
    },

    get hasPendingNikCheck() {
        if (this.supportsAllScope && this.inviteScope !== 'selected') {
            return false;
        }
        const trimmed = this.nikInput.trim();
        if (trimmed !== '' && trimmed !== this.lastLookedUpRaw) {
            return true;
        }
        return this.nikResult !== null && this.nikDecision !== 'confirmed';
    },

    get isSubmitBlocked() {
        const needsSpecific = !this.supportsAllScope || this.inviteScope === 'selected';
        if (needsSpecific && this.selectedMemberIds.length === 0) {
            return true;
        }
        return this.hasPendingNikCheck;
    },

    onNikInputChange() {
        if (this.nikInput.trim() !== this.lastLookedUpRaw) {
            this.nikDecision = null;
        }
    },

    toggleInviteMember(id) {
        const numId = Number(id);
        if (this.selectedMap[numId]) {
            this.selectedMemberIds = this.selectedMemberIds.filter((item) => item !== numId);
            const nextMap = { ...this.selectedMap };
            delete nextMap[numId];
            this.selectedMap = nextMap;
        } else {
            this.selectedMemberIds = [...this.selectedMemberIds, numId];
            this.selectedMap = { ...this.selectedMap, [numId]: true };
        }
    },

    toggleNikMatchedRow(id) {
        const numId = Number(id);
        if (this.nikCheckedIds.includes(numId)) {
            this.nikCheckedIds = this.nikCheckedIds.filter((item) => item !== numId);
        } else {
            this.nikCheckedIds = [...this.nikCheckedIds, numId];
        }
        if (this.nikDecision === 'confirmed') {
            this.nikDecision = null;
        }
    },

    selectFilteredMembers() {
        const merged = new Set([...this.selectedMemberIds, ...this.filteredInviteMembers.map((m) => m.id)]);
        this.selectedMemberIds = Array.from(merged);
        this.rebuildSelectedMap();
    },

    clearSelectedMembers() {
        this.selectedMemberIds = [];
        this.selectedMap = {};
    },

    resetInviteFilters() {
        this.filterName = '';
        this.filterRegDateFrom = '';
        this.filterRegDateTo = '';
        this.filterCodeReff = '';
        this.displayLimit = 25;
    },

    async fetchMembersByNik() {
        const raw = this.nikInput.trim();
        this.nikError = '';

        if (!raw) {
            this.nikError = 'Masukkan minimal 1 NIK peserta terlebih dahulu.';
            return;
        }

        if (!this.lookupUrl) {
            this.nikError = 'Endpoint pengecekan NIK tidak tersedia.';
            return;
        }

        this.nikLoading = true;
        this.nikDecision = null;

        try {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const res = await fetch(this.lookupUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({ niks: raw }),
            });

            const data = await res.json();
            if (!res.ok) {
                this.nikError = data.message || 'Gagal mengambil data NIK peserta.';
                this.nikResult = null;
                this.nikCheckedIds = [];
                return;
            }

            this.nikResult = data;
            this.lastLookedUpRaw = raw;
            this.nikCheckedIds = (data.matched || []).map((row) => Number(row.id));

            for (const row of (data.matched || [])) {
                const numId = Number(row.id);
                if (!this.memberById.has(numId)) {
                    const normalized = this.normalizeMember(row);
                    this.allInviteMembers.push(normalized);
                    this.memberById.set(numId, normalized);
                }
            }
        } catch (err) {
            this.nikError = 'Terjadi gangguan jaringan saat mengambil data NIK.';
            this.nikResult = null;
            this.nikCheckedIds = [];
        } finally {
            this.nikLoading = false;
        }
    },

    confirmNikSelection() {
        if (!this.nikResult || this.nikCheckedIds.length === 0) {
            this.nikError = 'Pilih minimal 1 peserta dari hasil pencarian NIK untuk melanjutkan.';
            return;
        }
        this.nikError = '';

        for (const row of (this.nikResult.matched || [])) {
            const id = Number(row.id);
            if (this.nikCheckedIds.includes(id)) {
                this.confirmedNikMap[id] = row.nik;
            }
        }

        const merged = new Set([...this.selectedMemberIds, ...this.nikCheckedIds.map(Number)]);
        this.selectedMemberIds = Array.from(merged);
        this.rebuildSelectedMap();
        this.nikDecision = 'confirmed';
    },

    cancelNikLookup() {
        this.nikInput = '';
        this.nikError = '';
        this.nikResult = null;
        this.nikCheckedIds = [];
        this.nikDecision = null;
        this.lastLookedUpRaw = '';
    },
}));

Alpine.start();
