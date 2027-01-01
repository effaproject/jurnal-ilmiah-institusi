<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel Admin') — Portal Jurnal Ilmiah Institusi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="bg-slate-50 text-slate-900 antialiased"
    x-data="{
        sidebarOpen: false,
        deleteModalOpen: false,
        deleteUrl: '',
        deleteLabel: '',
        openDelete(url, label) {
            this.deleteUrl = url;
            this.deleteLabel = label;
            this.deleteModalOpen = true;
        }
    }"
>
    <div class="min-h-screen flex">
        <!-- Overlay mobile -->
        <div
            x-show="sidebarOpen"
            x-transition.opacity
            @click="sidebarOpen = false"
            class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden"
            style="display: none;"
        ></div>

        <!-- Sidebar -->
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-40 w-64 bg-slate-900 text-slate-100 flex flex-col transition-transform duration-200 ease-in-out lg:static lg:translate-x-0"
        >
            <div class="h-16 px-5 flex items-center justify-between border-b border-slate-800">
                <a href="{{ route('admin.dashboard') }}" class="font-semibold text-base tracking-tight text-white">
                    Panel Admin Jurnal
                </a>
                <button
                    type="button"
                    @click="sidebarOpen = false"
                    class="lg:hidden text-slate-400 hover:text-white p-1"
                    aria-label="Tutup menu"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 text-sm overflow-y-auto">
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}"
                >
                    Dashboard
                </a>

                <div class="pt-4 mt-4 border-t border-slate-800">
                    <p class="px-3 mb-2 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Publikasi
                    </p>
                    <a
                        href="{{ route('admin.journals.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.journals.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}"
                    >
                        Jurnal
                    </a>
                    <a
                        href="{{ route('admin.issues.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.issues.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}"
                    >
                        Edisi
                    </a>
                </div>

                <div class="pt-4 mt-4 border-t border-slate-800">
                    <p class="px-3 mb-2 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Konten Institusi
                    </p>
                    <a
                        href="{{ route('admin.posts.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.posts.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}"
                    >
                        Berita &amp; Pengumuman
                    </a>
                    <a
                        href="{{ route('admin.study-programs.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.study-programs.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}"
                    >
                        Program Studi
                    </a>
                    <a
                        href="{{ route('admin.facilities.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.facilities.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}"
                    >
                        Fasilitas
                    </a>
                </div>

                @if (auth()->user()->isAdmin())
                    <div class="pt-4 mt-4 border-t border-slate-800">
                        <p class="px-3 mb-2 text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Administrasi
                        </p>
                        <a
                            href="{{ route('admin.users.index') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.users.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}"
                        >
                            Manajemen Pengguna
                        </a>
                        <a
                            href="{{ route('admin.settings.edit') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ request()->routeIs('admin.settings.*') ? 'bg-slate-800 text-white font-medium' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}"
                        >
                            Pengaturan Situs
                        </a>
                    </div>
                @endif

                <div class="pt-4 mt-4 border-t border-slate-800">
                    <a
                        href="{{ route('home') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-300 hover:bg-slate-800/60 hover:text-white transition"
                    >
                        Lihat Portal Publik
                    </a>
                </div>
            </nav>

            <div class="p-4 border-t border-slate-800 text-sm">
                <div class="mb-3">
                    <p class="font-medium text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-400 truncate">{{ auth()->user()->email }}</p>
                    <span class="inline-block mt-1.5 px-2 py-0.5 text-xs font-medium rounded bg-slate-800 text-slate-200 uppercase">
                        {{ auth()->user()->role }}
                    </span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="w-full px-3 py-2 rounded-lg text-sm font-medium text-center bg-slate-800 text-slate-100 hover:bg-red-600 transition cursor-pointer"
                    >
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main content -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        class="lg:hidden p-2 -ml-2 rounded-lg text-slate-600 hover:bg-slate-100"
                        aria-label="Buka menu"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h1 class="text-base sm:text-lg font-semibold text-slate-900 truncate">
                        @yield('heading', 'Dashboard')
                    </h1>
                </div>

                <div class="hidden sm:flex items-center gap-2 text-sm text-slate-600">
                    <span>Masuk sebagai</span>
                    <span class="font-medium text-slate-900">{{ auth()->user()->name }}</span>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6">
                @if (session('status'))
                    <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Modal konfirmasi hapus -->
    <div
        x-show="deleteModalOpen"
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4"
        style="display: none;"
        @keydown.escape.window="deleteModalOpen = false"
    >
        <div
            @click.away="deleteModalOpen = false"
            class="w-full max-w-md rounded-xl bg-white p-6 shadow-lg border border-slate-200"
        >
            <h2 class="text-base font-semibold text-slate-900">Konfirmasi Hapus</h2>
            <p class="mt-2 text-sm text-slate-600">
                Yakin ingin menghapus <span class="font-medium text-slate-900" x-text="deleteLabel"></span>? Tindakan ini tidak dapat dibatalkan.
            </p>
            <div class="mt-5 flex items-center justify-end gap-2">
                <button
                    type="button"
                    @click="deleteModalOpen = false"
                    class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 cursor-pointer"
                >
                    Batal
                </button>
                <form method="POST" :action="deleteUrl">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 cursor-pointer"
                    >
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
