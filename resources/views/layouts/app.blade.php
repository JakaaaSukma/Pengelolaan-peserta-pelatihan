<!DOCTYPE html>
<html lang="id" class="dark" x-data :class="{ 'dark': $store.theme.dark }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="view-transition" content="same-origin">
    <title>{{ $title ?? 'Dashboard' }} — {{ config('app.name', 'Monitoring Pelatihan Kerja') }}</title>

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
<body class="bg-surface text-ink font-sans antialiased min-h-screen relative overflow-x-hidden pb-20 md:pb-0">
    <!-- Accessible Skip Link -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:px-4 focus:py-2 focus:bg-accent focus:text-accent-fg focus:font-mono focus:text-xs focus:uppercase focus:tracking-wider">
        Lewati ke konten utama
    </a>

    <!-- Top Navigation Bar (Header) -->
    @include('partials.header')

    <!-- Main Content Area -->
    <div class="flex flex-col min-h-screen">
        <!-- Page Main Container: 12-Col Swiss Grid Discipline -->
        <main id="main-content" class="w-full max-w-[1440px] mx-auto pt-20 md:pt-24 px-4 sm:px-6 lg:px-8 pb-12 flex-1">
            <!-- Flash Message Alerts -->
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-transition.duration.200ms class="mb-6 p-4 rounded-none bg-surface-elevated border border-rule border-l-2 border-l-status-success text-ink flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-status-success text-[18px]">check_circle</span>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                    </div>
                    <button @click="show = false" class="text-ink-muted hover:text-ink transition-colors duration-120" aria-label="Tutup pesan">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-transition.duration.200ms class="mb-6 p-4 rounded-none bg-surface-elevated border border-rule border-l-2 border-l-status-danger text-ink flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-status-danger text-[18px]">error</span>
                        <span class="text-sm font-medium">{{ session('error') }}</span>
                    </div>
                    <button @click="show = false" class="text-ink-muted hover:text-ink transition-colors duration-120" aria-label="Tutup pesan">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>
            @endif

            @if(session('info'))
                <div x-data="{ show: true }" x-show="show" x-transition.duration.200ms class="mb-6 p-4 rounded-none bg-surface-elevated border border-rule border-l-2 border-l-accent text-ink flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-accent-text text-[18px]">info</span>
                        <span class="text-sm font-medium">{{ session('info') }}</span>
                    </div>
                    <button @click="show = false" class="text-ink-muted hover:text-ink transition-colors duration-120" aria-label="Tutup pesan">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div x-data="{ show: true }" x-show="show" x-transition.duration.200ms class="mb-6 p-4 rounded-none bg-surface-elevated border border-rule border-l-2 border-l-status-danger text-ink flex items-start justify-between gap-4" role="alert">
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-status-danger text-[18px] mt-0.5 shrink-0">error</span>
                        <div class="text-xs sm:text-sm space-y-1">
                            <p class="font-semibold text-status-danger uppercase font-mono text-[11px] tracking-wider">Terdapat kesalahan pada input:</p>
                            <ul class="list-disc list-inside space-y-0.5 text-ink-secondary">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <button @click="show = false" class="text-ink-muted hover:text-ink transition-colors duration-120 shrink-0" aria-label="Tutup pesan">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>
            @endif

            <!-- Slot Page Content -->
            {{ $slot }}
        </main>

        <!-- Minimal Swiss Hairline Footer -->
        <footer class="w-full border-t border-rule-subtle bg-surface">
            <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 font-mono text-[10px] uppercase tracking-[0.1em] text-ink-muted">
                <span>TalentTrack // Sistem Monitoring Pelatihan Kerja</span>
                <span class="tabular-nums">&copy; {{ date('Y') }}</span>
            </div>
        </footer>
    </div>

    <!-- Mobile Bottom Navigation -->
    @include('partials.bottom-nav')

    <!-- Global Toast Component -->
    @include('components.toast')

</body>
</html>
