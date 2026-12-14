<header class="fixed top-0 left-0 right-0 h-16 bg-surface-elevated/85 backdrop-blur-md border-b border-rule-subtle z-40 px-3 sm:px-6 lg:px-8 transition-opacity duration-200"
        x-data="{ mobileMenu: false }"
        :inert="$store.examLock.locked"
        :class="$store.examLock.locked ? 'pointer-events-none opacity-45 select-none' : ''"
        @keydown.escape.window="mobileMenu = false">
    <div class="max-w-[1400px] mx-auto h-full flex items-center justify-between gap-2 sm:gap-4">

        <!-- Brand Identity -->
        <a href="{{ Auth::user()->isTrainer() ? route('trainer.dashboard') : route('member.dashboard') }}"
           class="flex items-center gap-2.5 sm:gap-3 py-1 group min-w-0 shrink">
            <div class="w-9 h-9 rounded-xl bg-accent flex items-center justify-center text-accent-fg shadow-subtle transition-transform duration-150 group-hover:scale-[1.03] shrink-0" aria-hidden="true">
                <svg class="w-4 h-4" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="1" y="10" width="3.5" height="5" rx="0.75" fill="currentColor"/>
                    <rect x="6.25" y="6" width="3.5" height="9" rx="0.75" fill="currentColor"/>
                    <rect x="11.5" y="1" width="3.5" height="14" rx="0.75" fill="currentColor"/>
                </svg>
            </div>
            <div class="flex flex-col min-w-0">
                <span class="font-headline text-sm font-bold tracking-tight text-ink leading-none truncate">TalentTrack</span>
                <span class="hidden sm:block text-[11px] font-medium text-accent-text mt-1 leading-none">Career Monitoring</span>
            </div>
        </a>

        <!-- Desktop Navigation Pill Rail -->
        <nav class="hidden md:flex items-center gap-1 p-1 rounded-xl bg-surface-subtle/80 border border-rule-subtle" aria-label="Navigasi Utama">
            @if(Auth::user()->isMember())
                @php
                    $navLinks = [
                        ['route' => 'member.dashboard', 'match' => 'member.dashboard', 'icon' => 'dashboard', 'label' => 'Dashboard'],
                        ['route' => 'member.modules.index', 'match' => 'member.modules.*', 'icon' => 'library_books', 'label' => 'Modul'],
                        ['route' => 'member.buku-saku', 'match' => 'member.buku-saku', 'icon' => 'menu_book', 'label' => 'Buku Saku'],
                        ['route' => 'member.psikotest.index', 'match' => 'member.psikotest.*', 'icon' => 'psychology', 'label' => 'Psikotest'],
                        ['route' => 'member.jadwal-pelatihan', 'match' => 'member.jadwal-pelatihan', 'icon' => 'school', 'label' => 'Pelatihan'],
                        ['route' => 'member.jadwal-interview', 'match' => 'member.jadwal-interview', 'icon' => 'contact_mail', 'label' => 'Interview'],
                        ['route' => 'member.profile', 'match' => 'member.profile', 'icon' => 'manage_accounts', 'label' => 'Profil'],
                    ];
                @endphp
            @else
                @php
                    $navLinks = [
                        ['route' => 'trainer.dashboard', 'match' => 'trainer.dashboard', 'icon' => 'dashboard', 'label' => 'Dashboard'],
                        ['route' => 'trainer.members.index', 'match' => 'trainer.members.*', 'icon' => 'group', 'label' => 'Member'],
                        ['route' => 'trainer.trainings.index', 'match' => 'trainer.trainings.*', 'icon' => 'calendar_month', 'label' => 'Pelatihan'],
                        ['route' => 'trainer.modules.index', 'match' => 'trainer.modules.*', 'icon' => 'library_books', 'label' => 'Modul'],
                        ['route' => 'trainer.interviews.index', 'match' => 'trainer.interviews.*', 'icon' => 'fact_check', 'label' => 'Interview'],
                        ['route' => 'trainer.profile', 'match' => 'trainer.profile', 'icon' => 'manage_accounts', 'label' => 'Profil'],
                    ];
                @endphp
            @endif

            @foreach($navLinks as $link)
                @php $isActive = request()->routeIs($link['match']); @endphp
                <a href="{{ route($link['route']) }}"
                   class="group relative inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs transition-all duration-150 {{ $isActive ? 'bg-surface-elevated text-ink font-semibold shadow-subtle' : 'text-ink-secondary hover:text-ink font-medium' }}">
                    <span class="material-symbols-outlined text-[15px] {{ $isActive ? 'text-accent-text' : 'text-ink-muted group-hover:text-ink' }}" aria-hidden="true">{{ $link['icon'] }}</span>
                    <span>{{ $link['label'] }}</span>
                    @if($isActive)
                        <span class="w-1.5 h-1.5 rounded-full bg-accent ml-0.5" aria-hidden="true"></span>
                    @endif
                </a>
            @endforeach
        </nav>

        <!-- Action Controls -->
        <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
            <!-- Theme Toggle (Animated Moon/Sun) -->
            <button type="button"
                    @click="$store.theme.toggle()"
                    class="w-10 h-10 sm:w-10 sm:h-10 rounded-xl bg-surface-elevated border border-rule text-ink-secondary hover:text-ink hover:border-rule-strong transition-colors flex items-center justify-center"
                    title="Beralih Tema Terang / Gelap"
                    aria-label="Toggle Dark/Light Mode">
                <x-animated-icon name="theme" />
            </button>

            <!-- Notifications (Animated Bell) -->
            <div class="relative" x-data="{ open: false }" @keydown.escape.window="open = false">
                <button type="button"
                        @click="open = !open"
                        :aria-expanded="open.toString()"
                        class="group relative w-10 h-10 rounded-xl bg-surface-elevated border border-rule text-ink-secondary hover:text-ink hover:border-rule-strong transition-colors flex items-center justify-center"
                        aria-label="Notifikasi">
                    <x-animated-icon name="bell" :unread="Auth::user()->unreadNotifications->count() > 0" />
                </button>

                <div x-show="open"
                     @click.outside="open = false"
                     x-transition:enter="transition ease-swiss duration-200"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-swiss duration-120"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 translate-y-1"
                     style="display: none;"
                     class="absolute right-0 mt-2 w-80 md:w-96 swiss-modal p-4 z-50">
                    <div class="flex items-center justify-between pb-3 border-b border-rule-subtle mb-3">
                        <span class="font-headline text-xs font-bold text-ink">Notifikasi</span>
                        <span class="text-[11px] font-semibold text-accent-text bg-accent-subtle px-2 py-0.5 rounded-full tabular-nums">
                            {{ Auth::user()->unreadNotifications->count() }} Baru
                        </span>
                    </div>
                    <div class="flex flex-col divide-y divide-rule-subtle max-h-72 overflow-y-auto">
                        @forelse(Auth::user()->notifications()->latest()->take(5)->get() as $notif)
                            <div class="py-2.5 first:pt-0 last:pb-0">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="w-2 h-2 rounded-full shrink-0 {{ $notif->is_read ? 'bg-ink-muted/40' : 'bg-accent' }}" aria-hidden="true"></span>
                                    <span class="font-medium text-xs text-ink truncate">{{ $notif->judul }}</span>
                                    <span class="font-mono text-[10px] text-ink-muted ml-auto shrink-0 tabular-nums">{{ $notif->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-xs text-ink-secondary leading-relaxed">{{ $notif->pesan }}</p>
                            </div>
                        @empty
                            <div class="text-center py-6 text-ink-muted text-xs">
                                Tidak ada notifikasi baru saat ini.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- User Dropdown -->
            <div class="relative" x-data="{ userMenu: false }" @keydown.escape.window="userMenu = false">
                <button type="button"
                        @click="userMenu = !userMenu"
                        :aria-expanded="userMenu.toString()"
                        class="flex items-center gap-2.5 pl-2 pr-2.5 py-1.5 rounded-xl border border-rule bg-surface-elevated hover:border-rule-strong transition-colors">
                    <img src="{{ Auth::user()->avatar_url }}"
                         alt="{{ Auth::user()->name }}"
                         width="28"
                         height="28"
                         class="w-7 h-7 rounded-lg object-cover border border-rule-subtle shrink-0">
                    <div class="hidden xl:flex flex-col text-left">
                        <span class="text-xs font-semibold text-ink leading-tight max-w-[120px] truncate">
                            {{ Auth::user()->name }}
                        </span>
                        <span class="text-[10px] font-medium text-ink-muted">
                            {{ Auth::user()->role === 'trainer' ? 'Instruktur' : 'Peserta' }}
                        </span>
                    </div>
                    <span class="material-symbols-outlined text-ink-muted text-[16px]" aria-hidden="true">expand_more</span>
                </button>

                <div x-show="userMenu"
                     @click.outside="userMenu = false"
                     x-transition:enter="transition ease-swiss duration-200"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-swiss duration-120"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 translate-y-1"
                     style="display: none;"
                     class="absolute right-0 mt-2 w-60 swiss-modal p-2 z-50">
                    <div class="px-3 py-2.5 border-b border-rule-subtle mb-1.5">
                        <span class="text-xs font-semibold text-ink block truncate">{{ Auth::user()->name }}</span>
                        <span class="font-mono text-[11px] text-ink-muted block truncate">{{ Auth::user()->email }}</span>
                    </div>

                    <a href="{{ route('profile') }}"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium text-ink-secondary hover:bg-surface-subtle hover:text-ink transition-colors">
                        <span class="material-symbols-outlined text-[16px] text-ink-muted" aria-hidden="true">manage_accounts</span>
                        <span>Profil Akun Saya</span>
                    </a>

                    @if(Auth::user()->isMember())
                        <a href="{{ route('member.buku-saku') }}"
                           class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium text-ink-secondary hover:bg-surface-subtle hover:text-ink transition-colors">
                            <span class="material-symbols-outlined text-[16px] text-ink-muted" aria-hidden="true">menu_book</span>
                            <span>Buku Saku Digital</span>
                        </a>
                    @else
                        <a href="{{ route('trainer.registration-token.index') }}"
                           class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium text-ink-secondary hover:bg-surface-subtle hover:text-ink transition-colors">
                            <span class="material-symbols-outlined text-[16px] text-accent-text" aria-hidden="true">vpn_key</span>
                            <span>Token Pendaftaran</span>
                        </a>
                    @endif

                    <div class="my-1.5 border-t border-rule-subtle"></div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium text-status-danger hover:bg-status-danger-subtle transition-colors text-left">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">logout</span>
                            <span>Keluar Akun</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Mobile Animated Menu Toggle (Skiper99 MenuIcon) -->
            <button type="button"
                    @click="mobileMenu = !mobileMenu"
                    :aria-expanded="mobileMenu.toString()"
                    class="md:hidden w-10 h-10 rounded-xl bg-surface-elevated border border-rule text-ink flex items-center justify-center"
                    aria-label="Menu Navigasi">
                <x-animated-icon name="menu" openExpr="mobileMenu" />
            </button>
        </div>
    </div>

    <!-- Mobile Dropdown Drawer -->
    <div x-show="mobileMenu"
         @click.outside="mobileMenu = false"
         x-transition:enter="transition ease-swiss duration-200"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-swiss duration-120"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-1"
         style="display: none;"
         class="md:hidden border-t border-rule-subtle bg-surface-elevated px-4 py-3 space-y-1 shadow-lift rounded-b-2xl">
        @foreach($navLinks as $link)
            @php $isActive = request()->routeIs($link['match']); @endphp
            <a href="{{ route($link['route']) }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs transition-colors {{ $isActive ? 'bg-accent-subtle text-ink font-semibold' : 'text-ink-secondary hover:bg-surface-subtle hover:text-ink font-medium' }}">
                <span class="material-symbols-outlined text-[18px] {{ $isActive ? 'text-accent-text' : 'text-ink-muted' }}" aria-hidden="true">{{ $link['icon'] }}</span>
                <span>{{ $link['label'] }}</span>
            </a>
        @endforeach
    </div>
</header>
