<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - Absen Kita</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }
        @media print {
            .no-print { display: none !important; }
            .print-full { padding-left: 0 !important; }
        }
    </style>
</head>
<body class="min-h-screen bg-stone-50 text-stone-800 antialiased">
    {{-- Mobile Header --}}
    <header class="no-print sticky top-0 z-30 flex h-14 items-center justify-between border-b border-emerald-950/20 bg-emerald-900 px-4 text-white lg:hidden">
        <div class="flex items-center gap-3">
            <button
                type="button"
                id="mobile-menu-open"
                aria-label="Buka menu navigasi"
                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-emerald-700 bg-emerald-800/60 text-emerald-50 hover:bg-emerald-800"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            <a href="{{ route('admin.events.index') }}" class="text-lg font-bold tracking-tight">
                Absen Kita
            </a>
            <span class="rounded-full bg-emerald-800 px-2 py-0.5 text-[11px] font-semibold text-emerald-100">
                Admin
            </span>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
                type="submit"
                class="rounded-lg border border-emerald-600 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-emerald-800"
            >
                Keluar
            </button>
        </form>
    </header>

    {{-- Mobile Backdrop --}}
    <div id="mobile-backdrop" class="no-print fixed inset-0 z-40 hidden bg-stone-900/50 backdrop-blur-sm lg:hidden"></div>

    {{-- Sidebar (Desktop Fixed + Mobile Drawer) --}}
    <aside
        id="admin-sidebar"
        class="no-print fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col bg-emerald-950 text-white transition-transform duration-200 ease-out lg:translate-x-0"
    >
        {{-- Brand --}}
        <div class="flex h-16 items-center justify-between border-b border-emerald-900 px-5">
            <a href="{{ route('admin.events.index') }}" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-700 text-sm font-extrabold text-white shadow-sm">
                    <img src="{{ asset('images/logo-dashboard.jpg') }}" alt="Logo Absen Kita" class="h-full w-full rounded-[inherit] object-cover">
                </span>
                <div>
                    <p class="text-base font-bold leading-none tracking-tight text-white">Absen Kita</p>
                    <p class="mt-1 text-[11px] font-medium text-emerald-300">Panel Pengurus</p>
                </div>
            </a>
            <button
                type="button"
                id="mobile-menu-close"
                aria-label="Tutup menu"
                class="rounded-lg p-1.5 text-emerald-200 hover:bg-emerald-900 lg:hidden"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 space-y-1.5 overflow-y-auto px-3 py-5">
            <p class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-emerald-400/80">
                Menu Utama
            </p>

            <a
                href="{{ route('admin.events.index') }}"
                class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.events.index') || request()->routeIs('admin.events.edit') || request()->routeIs('admin.events.attendances') ? 'bg-emerald-800/90 text-white shadow-sm' : 'text-emerald-100/80 hover:bg-emerald-900/70 hover:text-white' }}"
            >
                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>Manajemen Kegiatan</span>
            </a>

            <a
                href="{{ route('admin.events.create') }}"
                class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.events.create') ? 'bg-emerald-800/90 text-white shadow-sm' : 'text-emerald-100/80 hover:bg-emerald-900/70 hover:text-white' }}"
            >
                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Buat Kegiatan</span>
            </a>

            @if (Route::has('profile.edit'))
                <div class="pt-4">
                    <p class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-emerald-400/80">
                        Akun
                    </p>
                    <a
                        href="{{ route('profile.edit') }}"
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ request()->routeIs('profile.*') ? 'bg-emerald-800/90 text-white shadow-sm' : 'text-emerald-100/80 hover:bg-emerald-900/70 hover:text-white' }}"
                    >
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                        <span>Profil Pengurus</span>
                    </a>
                </div>
            @endif
        </nav>

        {{-- User Footer --}}
        <div class="border-t border-emerald-900 p-4">
            <div class="flex items-center gap-3 rounded-xl bg-emerald-900/60 p-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-full bg-emerald-700">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Foto admin" class="h-full w-full object-cover">
                </div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold text-white">{{ auth()->user()->name ?? 'Admin' }}</p>
                    <p class="truncate text-xs text-emerald-300">{{ auth()->user()->email ?? '' }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-2.5">
                @csrf
                <button
                    type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-xl border border-emerald-800 bg-emerald-900/40 px-3 py-2 text-xs font-semibold text-emerald-100 transition hover:bg-emerald-800 hover:text-white"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content Wrapper --}}
    <div class="print-full flex min-h-screen flex-col lg:pl-64">
        <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
            {{-- Flash Notifications --}}
            @if (session('success'))
                <div
                    role="alert"
                    class="no-print mb-6 flex items-start justify-between gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm font-medium text-emerald-900 shadow-sm"
                >
                    <div class="flex items-center gap-2.5">
                        <svg class="h-5 w-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-950" aria-label="Tutup notifikasi">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div
                    role="alert"
                    class="no-print mb-6 flex items-start justify-between gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm font-medium text-rose-900 shadow-sm"
                >
                    <div class="flex items-center gap-2.5">
                        <svg class="h-5 w-5 shrink-0 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-700 hover:text-rose-950" aria-label="Tutup notifikasi">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('mobile-backdrop');
            const openBtn = document.getElementById('mobile-menu-open');
            const closeBtn = document.getElementById('mobile-menu-close');

            function openMenu() {
                sidebar?.classList.remove('-translate-x-full');
                backdrop?.classList.remove('hidden');
            }
            function closeMenu() {
                sidebar?.classList.add('-translate-x-full');
                backdrop?.classList.add('hidden');
            }

            openBtn?.addEventListener('click', openMenu);
            closeBtn?.addEventListener('click', closeMenu);
            backdrop?.addEventListener('click', closeMenu);
        })();
    </script>
    @stack('scripts')
</body>
</html>