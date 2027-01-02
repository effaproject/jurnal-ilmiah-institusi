<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $layoutSettings['site_name'] ?? 'Portal Jurnal Ilmiah Institusi')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Serif+4:ital,wght@0,600;0,700;1,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-on-background font-body antialiased overflow-x-hidden" x-data="{ navOpen: false }">
    <div class="min-h-screen flex flex-col">

        <!-- Navbar -->
        <header class="bg-surface border-b border-outline sticky top-0 z-30">
            <div class="max-w-[1200px] mx-auto px-4 sm:px-6 h-16 md:h-20 flex items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 min-w-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded">
                    <div class="w-9 h-9 md:w-10 md:h-10 rounded-lg bg-primary text-on-primary flex items-center justify-center shrink-0">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M12 3L3 7.5L12 12L21 7.5L12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                            <path d="M6 10.5V16.5C6 18.433 8.686 20 12 20C15.314 20 18 18.433 18 16.5V10.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                            <path d="M21 8V14" stroke="#B45309" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-headline text-sm sm:text-base font-bold text-on-surface leading-tight truncate">
                            {{ $layoutSettings['site_name'] ?? 'Portal Jurnal Ilmiah Institusi' }}
                        </span>
                        <span class="text-xs text-on-surface-variant truncate hidden sm:block">
                            Repositori Publikasi Akademik
                        </span>
                    </div>
                </a>

                <!-- Desktop Nav -->
                <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-5 lg:gap-6 shrink-0">
                    <a
                        href="{{ route('home') }}"
                        @if (request()->routeIs('home')) aria-current="page" @endif
                        class="text-sm font-semibold py-1 transition-colors {{ request()->routeIs('home') ? 'text-primary border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary' }}"
                    >
                        Beranda
                    </a>
                    <a
                        href="{{ route('profile') }}"
                        @if (request()->routeIs('profile')) aria-current="page" @endif
                        class="text-sm font-semibold py-1 transition-colors {{ request()->routeIs('profile') ? 'text-primary border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary' }}"
                    >
                        Profil
                    </a>
                    <a
                        href="{{ route('posts.index') }}"
                        @if (request()->routeIs('posts.*')) aria-current="page" @endif
                        class="text-sm font-semibold py-1 transition-colors {{ request()->routeIs('posts.*') ? 'text-primary border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary' }}"
                    >
                        Informasi
                    </a>
                    <a
                        href="{{ route('study-programs.index') }}"
                        @if (request()->routeIs('study-programs.*')) aria-current="page" @endif
                        class="text-sm font-semibold py-1 transition-colors {{ request()->routeIs('study-programs.*') ? 'text-primary border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary' }}"
                    >
                        Program Studi
                    </a>
                    <a
                        href="{{ route('facilities.index') }}"
                        @if (request()->routeIs('facilities.*')) aria-current="page" @endif
                        class="text-sm font-semibold py-1 transition-colors {{ request()->routeIs('facilities.*') ? 'text-primary border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary' }}"
                    >
                        Fasilitas
                    </a>
                    <a
                        href="{{ route('journals.index') }}"
                        @if (request()->routeIs('journals.*', 'issues.*')) aria-current="page" @endif
                        class="text-sm font-semibold py-1 transition-colors {{ request()->routeIs('journals.*', 'issues.*') ? 'text-primary border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary' }}"
                    >
                        Jurnal
                    </a>
                    @auth
                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="inline-flex items-center px-3.5 py-2 rounded-lg bg-primary text-on-primary hover:bg-primary-hover text-sm font-semibold transition-colors"
                        >
                            Dashboard
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex items-center px-3.5 py-2 rounded-lg border border-outline-strong text-primary hover:border-primary hover:bg-primary-container text-sm font-semibold transition-colors"
                        >
                            Masuk
                        </a>
                    @endauth
                </nav>

                <!-- Mobile Hamburger -->
                <button
                    type="button"
                    @click="navOpen = !navOpen"
                    :aria-expanded="navOpen.toString()"
                    aria-controls="mobile-nav-drawer"
                    aria-label="Buka menu navigasi"
                    class="md:hidden inline-flex items-center justify-center w-11 h-11 rounded-lg border border-outline bg-surface text-on-surface hover:border-primary shrink-0"
                >
                    <svg x-show="!navOpen" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="navOpen" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Mobile Drawer -->
            <nav
                id="mobile-nav-drawer"
                x-show="navOpen"
                x-transition.opacity
                aria-label="Navigasi seluler"
                class="md:hidden border-t border-outline bg-surface px-4 py-3 flex flex-col gap-1"
                style="display: none;"
            >
                <a
                    href="{{ route('home') }}"
                    class="flex items-center min-h-[44px] px-3 rounded-lg text-sm font-semibold {{ request()->routeIs('home') ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:bg-background hover:text-primary' }}"
                >
                    Beranda
                </a>
                <a
                    href="{{ route('profile') }}"
                    class="flex items-center min-h-[44px] px-3 rounded-lg text-sm font-semibold {{ request()->routeIs('profile') ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:bg-background hover:text-primary' }}"
                >
                    Profil
                </a>
                <a
                    href="{{ route('posts.index') }}"
                    class="flex items-center min-h-[44px] px-3 rounded-lg text-sm font-semibold {{ request()->routeIs('posts.*') ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:bg-background hover:text-primary' }}"
                >
                    Informasi
                </a>
                <a
                    href="{{ route('study-programs.index') }}"
                    class="flex items-center min-h-[44px] px-3 rounded-lg text-sm font-semibold {{ request()->routeIs('study-programs.*') ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:bg-background hover:text-primary' }}"
                >
                    Program Studi
                </a>
                <a
                    href="{{ route('facilities.index') }}"
                    class="flex items-center min-h-[44px] px-3 rounded-lg text-sm font-semibold {{ request()->routeIs('facilities.*') ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:bg-background hover:text-primary' }}"
                >
                    Fasilitas
                </a>
                <a
                    href="{{ route('journals.index') }}"
                    class="flex items-center min-h-[44px] px-3 rounded-lg text-sm font-semibold {{ request()->routeIs('journals.*', 'issues.*') ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:bg-background hover:text-primary' }}"
                >
                    Jurnal
                </a>
                <div class="pt-2 mt-2 border-t border-outline">
                    @auth
                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="flex items-center justify-center min-h-[44px] px-3 rounded-lg bg-primary text-on-primary text-sm font-semibold"
                        >
                            Dashboard Admin
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="flex items-center justify-center min-h-[44px] px-3 rounded-lg border border-outline-strong text-primary text-sm font-semibold"
                        >
                            Masuk Admin
                        </a>
                    @endauth
                </div>
            </nav>
        </header>

        <main class="flex-1">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-primary text-on-primary">
            <div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-12">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-8 border-b border-on-primary/20">
                    <!-- Identitas -->
                    <div class="md:col-span-5 flex flex-col gap-3">
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-lg bg-surface text-primary flex items-center justify-center shrink-0">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M12 3L3 7.5L12 12L21 7.5L12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                    <path d="M6 10.5V16.5C6 18.433 8.686 20 12 20C15.314 20 18 18.433 18 16.5V10.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                </svg>
                            </div>
                            <span class="font-headline text-lg font-semibold leading-tight">
                                {{ $layoutSettings['site_name'] ?? 'Portal Jurnal Ilmiah Institusi' }}
                            </span>
                        </div>
                        <p class="text-sm text-on-primary/80 max-w-sm leading-relaxed">
                            Pusat informasi resmi publikasi berkala, katalog jurnal ilmiah, dan arsip edisi terbit institusi.
                        </p>
                    </div>

                    <!-- Alamat & Kontak -->
                    <div class="md:col-span-4 flex flex-col gap-3">
                        <h2 class="text-sm font-semibold tracking-wide uppercase text-on-primary">Alamat &amp; Kontak</h2>
                        <ul class="flex flex-col gap-2 text-sm text-on-primary/80">
                            <li class="flex items-start gap-2">
                                <svg class="w-4 h-4 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.686-6-10a6 6 0 1112 0c0 4.314-6 10-6 10z"/>
                                    <circle cx="12" cy="11" r="2.5"/>
                                </svg>
                                <span>{{ $layoutSettings['footer_address'] ?? 'Jl. Bridgen H. Hasan Basri, Kayu Tangi (Kel.Pangeran, Kec.Banjarmasin Utara), Kota Banjarmasin, Kalimantan Selatan.' }}</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <span class="break-all">{{ $layoutSettings['footer_email'] ?? 'latifahemail007@gmail.com' }}</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                <span class="tabular-nums">{{ $layoutSettings['footer_phone'] ?? '(0859) 196147588' }}</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Tautan Penting -->
                    <div class="md:col-span-3 flex flex-col gap-3">
                        <h2 class="text-sm font-semibold tracking-wide uppercase text-on-primary">Tautan Penting</h2>
                        <ul class="grid grid-cols-2 gap-x-4 gap-y-2 text-sm text-on-primary/80">
                            <li><a href="{{ route('home') }}" class="hover:text-on-primary hover:underline underline-offset-4">Beranda</a></li>
                            <li><a href="{{ route('profile') }}" class="hover:text-on-primary hover:underline underline-offset-4">Profil</a></li>
                            <li><a href="{{ route('posts.index') }}" class="hover:text-on-primary hover:underline underline-offset-4">Informasi</a></li>
                            <li><a href="{{ route('study-programs.index') }}" class="hover:text-on-primary hover:underline underline-offset-4">Program Studi</a></li>
                            <li><a href="{{ route('facilities.index') }}" class="hover:text-on-primary hover:underline underline-offset-4">Fasilitas</a></li>
                            <li><a href="{{ route('journals.index') }}" class="hover:text-on-primary hover:underline underline-offset-4">Daftar Jurnal</a></li>
                            <li>
                                @auth
                                    <a href="{{ route('admin.dashboard') }}" class="hover:text-on-primary hover:underline underline-offset-4">Dashboard</a>
                                @else
                                    <a href="{{ route('login') }}" class="hover:text-on-primary hover:underline underline-offset-4">Panel Admin</a>
                                @endauth
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs sm:text-sm text-on-primary/75 text-center sm:text-left">
                <span>{{ $layoutSettings['footer_copyright'] ?? '© 2026 Portal Jurnal Ilmiah Institusi. Seluruh hak cipta dilindungi.' }}</span>
                <span class="font-semibold text-on-primary">Dibuat oleh Siti Nurlatifah (Absen 26)</span>
                <span>Panel Pengelola &middot; <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}" class="underline hover:text-on-primary">{{ auth()->check() ? 'Dashboard Admin' : 'Masuk' }}</a></span>
            </div>
            </div>
        </footer>

    </div>
</body>
</html>
