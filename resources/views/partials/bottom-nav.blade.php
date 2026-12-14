<nav class="md:hidden fixed bottom-0 left-0 right-0 h-16 bg-surface-elevated/95 backdrop-blur-md border-t border-rule-subtle z-40 px-2 flex items-center justify-around transition-opacity duration-200"
     x-data
     :inert="$store.examLock.locked"
     :class="$store.examLock.locked ? 'pointer-events-none opacity-45 select-none' : ''"
     aria-label="Navigasi Bawah Mobile">
    @if(Auth::user()->isMember())
        @php
            $bottomItems = [
                ['route' => 'member.dashboard', 'match' => 'member.dashboard', 'icon' => 'dashboard', 'label' => 'Dashboard'],
                ['route' => 'member.modules.index', 'match' => 'member.modules.*', 'icon' => 'library_books', 'label' => 'Modul'],
                ['route' => 'member.psikotest.index', 'match' => 'member.psikotest.*', 'icon' => 'psychology', 'label' => 'Psikotest'],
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
           class="relative min-h-[44px] flex-1 flex flex-col items-center justify-center gap-0.5 rounded-lg transition-colors duration-150 {{ $isActive ? 'text-accent-text font-semibold' : 'text-ink-muted hover:text-ink' }}">
            @if($isActive)
                <span class="w-5 h-0.5 rounded-full bg-accent mb-0.5" aria-hidden="true"></span>
            @endif
            <span class="material-symbols-outlined text-[19px]" aria-hidden="true">{{ $item['icon'] }}</span>
            <span class="text-[10px] leading-none">{{ $item['label'] }}</span>
        </a>
    @endforeach
</nav>
