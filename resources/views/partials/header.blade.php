<header class="fixed top-0 left-0 right-0 h-16 bg-surface-elevated border-b border-rule z-40 px-4 sm:px-6 lg:px-8"
        x-data="{ mobileMenu: false }">
    <div class="max-w-[1440px] mx-auto h-full flex items-center justify-between gap-4">

        <!-- Left: Logo Geometris Tegas & Micro-label -->
        <a href="{{ Auth::user()->isTrainer() ? route('trainer.dashboard') : route('member.dashboard') }}"
           class="flex items-center gap-3 py-1 group shrink-0">
            <div class="w-8 h-8 rounded-none bg-accent border border-accent flex items-center justify-center text-accent-fg transition-transform duration-120 ease-swiss group-active:translate-y-[1px]" aria-hidden="true">
                <!-- Geometric Swiss Grid Mark -->
                <svg class="w-4 h-4" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="1" y="10" width="3.5" height="5" fill="currentColor"/>
                    <rect x="6.25" y="6" width="3.5" height="9" fill="currentColor"/>
                    <rect x="11.5" y="1" width="3.5" height="14" fill="currentColor"/>
                </svg>
            </div>
            <div class="flex flex-col border-l border-rule pl-3">
                <span class="text-sm font-semibold tracking-tight text-ink leading-none">TalentTrack</span>
                <span class="font-mono text-[9px] font-semibold text-accent-text tracking-[0.14em] uppercase mt-1 leading-none">Career Monitoring</span>
            </div>
        </a>

        <!-- Center: Top Navigation Bar (Micro-label Uppercase + Hairline Active Rule) -->
        <nav class="hidden md:flex items-center h-full gap-1 lg:gap-3" aria-label="Navigasi Utama">
            @if(Auth::user()->isMember())
                @php
                    $navLinks = [
                        ['route' => 'member.dashboard', 'match' => 'member.dashboard', 'icon' => 'dashboard', 'label' => 'Dashboard'],
                        ['route' => 'member.modules.index', 'match' => 'member.modules.*', 'icon' => 'library_books', 'label' => 'Modul'],
                        ['route' => 'member.buku-saku', 'match' => 'member.buku-saku', 'icon' => 'menu_book', 'label' => 'Buku Saku'],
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
                   class="h-full inline-flex items-center gap-1.5 px-2 lg:px-2.5 font-mono text-[11px] uppercase tracking-[0.08em] border-b-2 transition-colors duration-120 ease-swiss {{ $isActive ? 'border-accent text-ink font-semibold' : 'border-transparent text-ink-secondary hover:text-ink hover:border-rule-strong font-medium' }}">
                    <span class="material-symbols-outlined text-[15px] {{ $isActive ? 'text-accent-text' : 'text-ink-muted' }}">{{ $link['icon'] }}</span>
                    <span>{{ $link['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <!-- Right: Theme Toggle, Notifications, User Menu & Mobile Trigger -->
        <div class="flex items-center gap-2">
            <!-- Theme Toggle -->
            <button @click="$store.theme.toggle()"
                    class="w-9 h-9 rounded-none bg-surface-elevated border border-rule text-ink-secondary hover:text-ink hover:border-rule-strong transition-colors duration-120 ease-swiss flex items-center justify-center"
                    title="Beralih Tema Terang / Gelap"
                    aria-label="Toggle Dark/Light Mode">
                <span class="material-symbols-outlined text-[17px] dark:hidden">dark_mode</span>
                <span class="material-symbols-outlined text-[17px] hidden dark:inline">light_mode</span>
            </button>

            <!-- Notification Bell Dropdown -->
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open"
                        class="relative w-9 h-9 rounded-none bg-surface-elevated border border-rule text-ink-secondary hover:text-ink hover:border-rule-strong transition-colors duration-120 ease-swiss flex items-center justify-center"
                        aria-label="Notifikasi">
                    <span class="material-symbols-outlined text-[17px]">notifications</span>
                    @if(Auth::user()->unreadNotifications->count() > 0)
                        <span class="absolute top-1.5 right-1.5 w-1.5 h-1.5 bg-accent rounded-none"></span>
                    @endif
                </button>

                <!-- Notifications Flyout -->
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
                        <span class="font-mono text-[11px] font-semibold uppercase tracking-[0.08em] text-ink">Notifikasi</span>
                        <span class="font-mono text-[10px] text-accent-text font-semibold uppercase tracking-wider tabular-nums">{{ Auth::user()->unreadNotifications->count() }} Baru</span>
                    </div>
                    <div class="flex flex-col divide-y divide-rule-subtle max-h-72 overflow-y-auto">
                        @forelse(Auth::user()->notifications()->latest()->take(5)->get() as $notif)
                            <div class="py-2.5 first:pt-0 last:pb-0">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="w-1.5 h-1.5 shrink-0 {{ $notif->is_read ? 'bg-ink-muted' : 'bg-accent' }}"></span>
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

            <!-- User Profile Interactive Dropdown -->
            <div class="relative" x-data="{ userMenu: false }">
                <button @click="userMenu = !userMenu"
                        class="flex items-center gap-2.5 pl-2.5 pr-1.5 py-1 border-l border-rule hover:bg-surface-subtle rounded-none transition-colors duration-120 ease-swiss">
                    <img src="{{ Auth::user()->avatar_url }}"
                         alt="{{ Auth::user()->name }}"
                         class="w-7 h-7 rounded-none object-cover border border-rule">
                    <div class="hidden xl:flex flex-col text-left">
                        <span class="text-xs font-semibold text-ink leading-tight max-w-[120px] truncate">
                            {{ Auth::user()->name }}
                        </span>
                        <span class="font-mono text-[9px] uppercase tracking-[0.12em] text-ink-muted">
                            {{ Auth::user()->role === 'trainer' ? 'Trainer' : 'Member' }}
                        </span>
                    </div>
                    <span class="material-symbols-outlined text-ink-muted text-[16px]">expand_more</span>
                </button>

                <!-- User Menu Flyout -->
                <div x-show="userMenu"
                     @click.outside="userMenu = false"
                     x-transition:enter="transition ease-swiss duration-200"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-swiss duration-120"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 translate-y-1"
                     style="display: none;"
                     class="absolute right-0 mt-2 w-56 swiss-modal p-1.5 z-50">
                    <div class="px-3 py-2 border-b border-rule-subtle mb-1">
                        <span class="text-xs font-semibold text-ink block truncate">{{ Auth::user()->name }}</span>
                        <span class="font-mono text-[10px] text-ink-muted block truncate">{{ Auth::user()->email }}</span>
                    </div>

                    <a href="{{ route('profile') }}"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-none text-xs font-medium text-ink-secondary hover:bg-surface-subtle hover:text-ink transition-colors duration-120">
                        <span class="material-symbols-outlined text-[15px] text-ink-muted">manage_accounts</span>
                        <span>Profil Akun Saya</span>
                    </a>

                    @if(Auth::user()->isMember())
                        <a href="{{ route('member.buku-saku') }}"
                           class="flex items-center gap-2.5 px-3 py-2 rounded-none text-xs font-medium text-ink-secondary hover:bg-surface-subtle hover:text-ink transition-colors duration-120">
                            <span class="material-symbols-outlined text-[15px] text-ink-muted">menu_book</span>
                            <span>Buku Saku Digital</span>
                        </a>
                    @endif

                    <div class="my-1 border-t border-rule-subtle"></div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center gap-2.5 px-3 py-2 rounded-none text-xs font-medium text-status-danger hover:bg-status-danger-subtle transition-colors duration-120 text-left">
                            <span class="material-symbols-outlined text-[15px]">logout</span>
                            <span>Keluar Akun</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Mobile Hamburger Button -->
            <button @click="mobileMenu = !mobileMenu"
                    class="md:hidden w-9 h-9 rounded-none bg-surface-elevated border border-rule text-ink flex items-center justify-center"
                    aria-label="Menu Navigasi">
                <span class="material-symbols-outlined text-[20px]" x-text="mobileMenu ? 'close' : 'menu'">menu</span>
            </button>
        </div>
    </div>

    <!-- Mobile Slide-Down Dropdown Menu -->
    <div x-show="mobileMenu"
         x-transition:enter="transition ease-swiss duration-200"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-swiss duration-120"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-1"
         style="display: none;"
         class="md:hidden border-t border-rule bg-surface-elevated px-4 py-3 space-y-1">
        @foreach($navLinks as $link)
            @php $isActive = request()->routeIs($link['match']); @endphp
            <a href="{{ route($link['route']) }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-none font-mono text-[11px] uppercase tracking-[0.08em] border-l-2 {{ $isActive ? 'border-accent bg-accent-subtle text-ink font-semibold' : 'border-transparent text-ink-secondary hover:bg-surface-subtle hover:text-ink font-medium' }}">
                <span class="material-symbols-outlined text-[17px] {{ $isActive ? 'text-accent-text' : 'text-ink-muted' }}">{{ $link['icon'] }}</span>
                <span>{{ $link['label'] }}</span>
            </a>
        @endforeach
    </div>
</header>
