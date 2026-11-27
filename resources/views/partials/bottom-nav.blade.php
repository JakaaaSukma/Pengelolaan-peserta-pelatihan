<nav class="md:hidden fixed bottom-0 left-0 right-0 h-16 bg-surface-elevated border-t border-rule z-40 px-1 flex items-center justify-around" aria-label="Navigasi Bawah Mobile">
    @if(Auth::user()->isMember())
        @php
            $bottomItems = [
                ['route' => 'member.dashboard', 'match' => 'member.dashboard', 'icon' => 'dashboard', 'label' => 'Dashboard'],
                ['route' => 'member.modules.index', 'match' => 'member.modules.*', 'icon' => 'library_books', 'label' => 'Modul'],
                ['route' => 'member.buku-saku', 'match' => 'member.buku-saku', 'icon' => 'menu_book', 'label' => 'Buku Saku'],
                ['route' => 'member.jadwal-pelatihan', 'match' => 'member.jadwal-pelatihan', 'icon' => 'school', 'label' => 'Pelatihan'],
                ['route' => 'member.jadwal-interview', 'match' => 'member.jadwal-interview', 'icon' => 'contact_mail', 'label' => 'Interview'],
                ['route' => 'member.profile', 'match' => 'member.profile', 'icon' => 'person', 'label' => 'Profil'],
            ];
        @endphp
    @else
        @php
            $bottomItems = [
                ['route' => 'trainer.dashboard', 'match' => 'trainer.dashboard', 'icon' => 'dashboard', 'label' => 'Dashboard'],
                ['route' => 'trainer.members.index', 'match' => 'trainer.members.*', 'icon' => 'group', 'label' => 'Member'],
                ['route' => 'trainer.trainings.index', 'match' => 'trainer.trainings.*', 'icon' => 'calendar_month', 'label' => 'Pelatihan'],
                ['route' => 'trainer.modules.index', 'match' => 'trainer.modules.*', 'icon' => 'library_books', 'label' => 'Modul'],
                ['route' => 'trainer.interviews.index', 'match' => 'trainer.interviews.*', 'icon' => 'fact_check', 'label' => 'Interview'],
                ['route' => 'trainer.profile', 'match' => 'trainer.profile', 'icon' => 'person', 'label' => 'Profil'],
            ];
        @endphp
    @endif

    @foreach($bottomItems as $item)
        @php $isActive = request()->routeIs($item['match']); @endphp
        <a href="{{ route($item['route']) }}"
           class="relative h-full flex-1 flex flex-col items-center justify-center gap-1 transition-colors duration-120 ease-swiss {{ $isActive ? 'text-accent-text font-semibold' : 'text-ink-muted hover:text-ink' }}">
            @if($isActive)
                <span class="absolute top-0 left-0 right-0 h-[2px] bg-accent"></span>
            @endif
            <span class="material-symbols-outlined text-[18px]">{{ $item['icon'] }}</span>
            <span class="font-mono text-[9px] uppercase tracking-[0.06em] leading-none">{{ $item['label'] }}</span>
        </a>
    @endforeach
</nav>
