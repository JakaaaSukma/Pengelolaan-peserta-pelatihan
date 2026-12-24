<!DOCTYPE html>
<html lang="id" class="dark" x-data :class="{ 'dark': $store.theme.dark }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="view-transition" content="same-origin">
    <title>{{ $title ?? 'Dashboard' }} | {{ config('app.name', 'Monitoring Pelatihan Kerja') }}</title>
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
<body class="bg-surface text-ink font-sans antialiased min-h-screen relative overflow-x-hidden pb-20 md:pb-0">
    <a href="#main-content"
       x-data
       :inert="$store.examLock.locked"
       x-show="!$store.examLock.locked"
       class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2 focus:rounded-lg focus:bg-accent focus:text-accent-fg focus:text-xs focus:font-semibold">
        Lewati ke konten utama
    </a>

    @include('partials.header')

    {{-- Skiper 19 SVG Follow Scroll Ambient Kinetic Path --}}
    <x-svg-follow-scroll variant="ribbon" />

    <div class="flex flex-col min-h-screen relative z-10">
        <main id="main-content" class="w-full max-w-[1400px] mx-auto pt-20 md:pt-24 px-4 sm:px-6 lg:px-8 pb-14 flex-1">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-transition.duration.200ms class="mb-6 p-4 rounded-xl bg-surface-elevated border border-status-success/30 text-ink shadow-subtle flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-status-success-subtle text-status-success flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span>
                        </span>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                    </div>
                    <button type="button" @click="show = false" class="w-8 h-8 rounded-lg flex items-center justify-center text-ink-muted hover:text-ink hover:bg-surface-subtle transition-colors" aria-label="Tutup pesan">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-transition.duration.200ms class="mb-6 p-4 rounded-xl bg-surface-elevated border border-status-danger/30 text-ink shadow-subtle flex items-center justify-between gap-3" role="alert">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-status-danger-subtle text-status-danger flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">error</span>
                        </span>
                        <span class="text-sm font-medium">{{ session('error') }}</span>
                    </div>
                    <button type="button" @click="show = false" class="w-8 h-8 rounded-lg flex items-center justify-center text-ink-muted hover:text-ink hover:bg-surface-subtle transition-colors" aria-label="Tutup pesan">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
                    </button>
                </div>
            @endif

            @if(session('warning'))
                <div x-data="{ show: true }" x-show="show" x-transition.duration.200ms class="mb-6 p-4 rounded-xl bg-surface-elevated border border-status-warning/40 text-ink shadow-subtle flex items-center justify-between gap-3" role="alert">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-status-warning-subtle text-status-warning flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">warning</span>
                        </span>
                        <span class="text-sm font-medium">{{ session('warning') }}</span>
                    </div>
                    <button type="button" @click="show = false" class="w-8 h-8 rounded-lg flex items-center justify-center text-ink-muted hover:text-ink hover:bg-surface-subtle transition-colors" aria-label="Tutup pesan">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
                    </button>
                </div>
            @endif

            @if(session('info'))
                <div x-data="{ show: true }" x-show="show" x-transition.duration.200ms class="mb-6 p-4 rounded-xl bg-surface-elevated border border-accent/30 text-ink shadow-subtle flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-accent-subtle text-accent-text flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">info</span>
                        </span>
                        <span class="text-sm font-medium">{{ session('info') }}</span>
                    </div>
                    <button type="button" @click="show = false" class="w-8 h-8 rounded-lg flex items-center justify-center text-ink-muted hover:text-ink hover:bg-surface-subtle transition-colors" aria-label="Tutup pesan">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div x-data="{ show: true }" x-show="show" x-transition.duration.200ms class="mb-6 p-4 rounded-xl bg-surface-elevated border border-status-danger/30 text-ink shadow-subtle flex items-start justify-between gap-4" role="alert">
                    <div class="flex items-start gap-3">
                        <span class="w-8 h-8 rounded-lg bg-status-danger-subtle text-status-danger flex items-center justify-center shrink-0 mt-0.5">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">error</span>
                        </span>
                        <div class="text-xs sm:text-sm space-y-1">
                            <p class="font-semibold text-status-danger">Terdapat kesalahan pada input:</p>
                            <ul class="list-disc list-inside space-y-0.5 text-ink-secondary">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <button type="button" @click="show = false" class="w-8 h-8 rounded-lg flex items-center justify-center text-ink-muted hover:text-ink hover:bg-surface-subtle transition-colors shrink-0" aria-label="Tutup pesan">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
                    </button>
                </div>
            @endif

            {{ $slot }}
        </main>

        <footer class="w-full border-t border-rule-subtle bg-surface transition-opacity duration-200"
                x-data
                :inert="$store.examLock.locked"
                :class="$store.examLock.locked ? 'pointer-events-none opacity-45 select-none' : ''">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs text-ink-muted">
                <div class="flex items-center gap-2.5">
                    <span class="font-headline font-semibold text-ink">TalentTrack</span>
                    <span>·</span>
                    <span>Sistem Monitoring Member Pelatihan Kerja</span>
                </div>
                <div class="flex items-center gap-4">
                    <x-skiper40 variant="000" href="{{ route('modules') }}" class="text-xs font-medium text-ink-secondary hover:text-ink">
                        Katalog Modul
                    </x-skiper40>
                    <x-skiper40 variant="000" href="{{ route('profile') }}" class="text-xs font-medium text-ink-secondary hover:text-ink">
                        Profil Akun
                    </x-skiper40>
                    <span class="font-mono text-[11px] tabular-nums">&copy; {{ date('Y') }}</span>
                </div>
            </div>
        </footer>
    </div>

    @include('partials.bottom-nav')
    @include('components.toast')
</body>
</html>
