@extends('layouts.public')

@section('title', 'Informasi — Portal Jurnal Ilmiah Institusi')

@section('content')
    <!-- Page Header -->
    <section class="bg-surface border-b border-outline">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 md:py-12">
            <div class="max-w-3xl flex flex-col gap-2">
                <span class="text-xs font-semibold uppercase tracking-wider text-accent">
                    Pusat Informasi
                </span>
                <h1 class="font-headline text-3xl sm:text-4xl font-bold tracking-tight text-on-surface">
                    Berita &amp; Pengumuman
                </h1>
                <p class="text-sm sm:text-base text-on-surface-variant max-w-prose leading-relaxed">
                    Pembaruan terkini seputar kegiatan akademik, akreditasi jurnal, jadwal terbit, serta pengumuman resmi institusi.
                </p>
            </div>
        </div>
    </section>

    <!-- Filter Jenis & Daftar -->
    <section class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 md:py-12">
        <!-- Filter Tabs -->
        <nav aria-label="Filter jenis informasi" class="grid grid-cols-3 sm:flex sm:flex-wrap sm:items-center sm:gap-2 border-b border-outline mb-8">
            <a
                href="{{ route('posts.index') }}"
                @if ($type === 'all') aria-current="page" @endif
                class="px-2 sm:px-4 py-2.5 text-center text-xs sm:text-sm font-semibold border-b-2 -mb-px transition-colors whitespace-nowrap {{ $type === 'all' ? 'border-primary text-primary' : 'border-transparent text-on-surface-variant hover:text-primary' }}"
            >
                Semua
            </a>
            <a
                href="{{ route('posts.index', ['type' => 'news']) }}"
                @if ($type === 'news') aria-current="page" @endif
                class="px-2 sm:px-4 py-2.5 text-center text-xs sm:text-sm font-semibold border-b-2 -mb-px transition-colors whitespace-nowrap {{ $type === 'news' ? 'border-primary text-primary' : 'border-transparent text-on-surface-variant hover:text-primary' }}"
            >
                <span class="sm:hidden">Berita</span>
                <span class="hidden sm:inline">Berita Akademik</span>
            </a>
            <a
                href="{{ route('posts.index', ['type' => 'announcement']) }}"
                @if ($type === 'announcement') aria-current="page" @endif
                class="px-2 sm:px-4 py-2.5 text-center text-xs sm:text-sm font-semibold border-b-2 -mb-px transition-colors whitespace-nowrap {{ $type === 'announcement' ? 'border-primary text-primary' : 'border-transparent text-on-surface-variant hover:text-primary' }}"
            >
                <span class="sm:hidden">Pengumuman</span>
                <span class="hidden sm:inline">Pengumuman Resmi</span>
            </a>
        </nav>

        @if ($posts->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                @foreach ($posts as $post)
                    <article class="bg-surface border border-outline rounded-lg shadow-sm overflow-hidden flex flex-col h-full">
                        @if ($post->image_url)
                            <a href="{{ route('posts.show', $post->slug) }}" class="aspect-[16/9] w-full overflow-hidden border-b border-outline block bg-primary-container">
                                <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                            </a>
                        @endif
                        <div class="p-5 flex flex-col justify-between gap-4 flex-1">
                            <div class="flex flex-col gap-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-medium text-on-surface-variant tabular-nums">
                                        {{ $post->published_at?->translatedFormat('d M Y') }}
                                    </span>
                                    @if ($post->type === 'news')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-accent-container text-on-accent-container">
                                            Berita
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-primary-container text-on-primary-container">
                                            Pengumuman
                                        </span>
                                    @endif
                                </div>
                                <h2 class="font-headline text-lg sm:text-xl font-semibold text-on-surface leading-snug">
                                    <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-primary transition-colors">
                                        {{ $post->title }}
                                    </a>
                                </h2>
                                <p class="text-sm text-on-surface-variant line-clamp-3 leading-relaxed">
                                    {{ \Illuminate\Support\Str::limit($post->body, 150) }}
                                </p>
                            </div>
                            <footer class="pt-3 border-t border-outline">
                                <a href="{{ route('posts.show', $post->slug) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:text-primary-hover">
                                    <span>Baca Selengkapnya</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/>
                                    </svg>
                                </a>
                            </footer>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($posts->hasPages())
                <div class="mt-10 pt-6 border-t border-outline">
                    {{ $posts->links() }}
                </div>
            @endif
        @else
            <div class="bg-surface border border-outline rounded-lg p-10 text-center text-sm text-on-surface-variant">
                Belum ada informasi yang dipublikasikan untuk kategori ini.
            </div>
        @endif
    </section>
@endsection
