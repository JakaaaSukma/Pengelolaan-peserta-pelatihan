<!DOCTYPE html>
<html lang="id" class="dark" x-data :class="{ 'dark': $store.theme.dark }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="view-transition" content="same-origin">
    <title>{{ $title ?? 'Masuk' }} — {{ config('app.name', 'Monitoring Pelatihan Kerja') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400..700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20,400..600,0..1,0&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        if (localStorage.getItem('theme') === 'light' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: light)').matches)) {
            document.documentElement.classList.remove('dark');
        } else {
            document.documentElement.classList.add('dark');
        }
    </script>
</head>
<body class="bg-surface text-ink font-sans antialiased min-h-screen relative overflow-x-hidden flex flex-col justify-between">

    <!-- Header / Brand Geometris Tegas & Theme Switcher -->
    <header class="w-full border-b border-rule bg-surface-elevated">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('login') }}" class="flex items-center gap-3 group">
                <div class="w-8 h-8 rounded-none bg-accent border border-accent flex items-center justify-center text-accent-fg transition-transform duration-120 ease-swiss group-active:translate-y-[1px]" aria-hidden="true">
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

            <button @click="$store.theme.toggle()"
                    class="w-9 h-9 rounded-none bg-surface-elevated border border-rule text-ink-secondary hover:text-ink hover:border-rule-strong transition-colors duration-120 ease-swiss flex items-center justify-center"
                    title="Beralih Tema Terang / Gelap"
                    aria-label="Toggle Dark/Light Mode">
                <span class="material-symbols-outlined text-[17px] dark:hidden">dark_mode</span>
                <span class="material-symbols-outlined text-[17px] hidden dark:inline">light_mode</span>
            </button>
        </div>
    </header>

    <!-- Main Container -->
    <main class="w-full flex-1 flex items-center justify-center p-4 sm:p-6 lg:p-8">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="w-full border-t border-rule-subtle py-4 px-4 sm:px-6 lg:px-8">
        <div class="max-w-[1440px] mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 font-mono text-[10px] uppercase tracking-[0.1em] text-ink-muted">
            <span>TalentTrack // Sistem Monitoring Member Pelatihan Kerja</span>
            <span class="tabular-nums">&copy; {{ date('Y') }}</span>
        </div>
    </footer>

    <!-- Global Toast Component -->
    @include('components.toast')

</body>
</html>
