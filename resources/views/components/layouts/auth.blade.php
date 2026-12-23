<!DOCTYPE html>
<html lang="id" class="dark" x-data :class="{ 'dark': $store.theme.dark }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="view-transition" content="same-origin">
    <title>{{ $title ?? 'Masuk' }} | {{ config('app.name', 'Monitoring Pelatihan Kerja') }}</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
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
    <header class="sticky top-0 z-30 w-full border-b border-rule-subtle bg-surface-elevated/85 backdrop-blur-md">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('login') }}" class="flex items-center gap-3 group">
                <div class="w-9 h-9 rounded-xl bg-accent flex items-center justify-center text-accent-fg shadow-subtle transition-transform duration-150 group-hover:scale-[1.03]" aria-hidden="true">
                    <svg class="w-4 h-4" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="1" y="10" width="3.5" height="5" rx="0.75" fill="currentColor"/>
                        <rect x="6.25" y="6" width="3.5" height="9" rx="0.75" fill="currentColor"/>
                        <rect x="11.5" y="1" width="3.5" height="14" rx="0.75" fill="currentColor"/>
                    </svg>
                </div>
                <div class="flex flex-col">
                    <span class="font-headline text-sm font-bold tracking-tight text-ink leading-none">TalentTrack</span>
                    <span class="text-[11px] font-medium text-accent-text mt-1 leading-none">Career Monitoring</span>
                </div>
            </a>

            <button type="button"
                    @click="$store.theme.toggle()"
                    class="w-10 h-10 rounded-xl bg-surface-elevated border border-rule text-ink-secondary hover:text-ink hover:border-rule-strong transition-colors flex items-center justify-center"
                    title="Beralih Tema Terang / Gelap"
                    aria-label="Toggle Dark/Light Mode">
                <x-animated-icon name="theme" />
            </button>
        </div>
    </header>

    <main id="main-content" class="w-full flex-1 flex items-center justify-center p-4 sm:p-6 lg:p-10">
        {{ $slot }}
    </main>

    <footer class="w-full border-t border-rule-subtle py-4 px-4 sm:px-6 lg:px-8">
        <div class="max-w-[1400px] mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-ink-muted">
            <span>TalentTrack · Sistem Monitoring Member Pelatihan Kerja</span>
            <span class="font-mono text-[11px] tabular-nums">&copy; {{ date('Y') }}</span>
        </div>
    </footer>

    @include('components.toast')
</body>
</html>
