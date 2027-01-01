@extends('layouts.public')

@section('title', ($siteSettings['site_name'] ?? 'Portal Jurnal Ilmiah Institusi'))

@section('content')
    <!-- 1. HERO -->
    <section class="bg-surface border-b border-outline">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-12 md:py-16">
            <div class="max-w-3xl flex flex-col gap-6">
                <div class="flex flex-col gap-4">
                    <span class="inline-flex items-center self-start px-2.5 py-1 rounded text-xs font-semibold bg-accent-container text-on-accent-container">
                        Repositori Publikasi Resmi Perguruan Tinggi
                    </span>

                    <h1 class="font-headline text-3xl sm:text-4xl md:text-[40px] md:leading-[48px] font-bold tracking-tight text-on-surface">
                        {{ $siteSettings['hero_title'] ?? 'Portal Jurnal Ilmiah Institusi' }}
                    </h1>

                    <p class="text-base leading-relaxed text-on-surface-variant max-w-prose">
                        {{ $siteSettings['hero_subtitle'] ?? 'Temukan katalog jurnal ilmiah, arsip edisi terbit lengkap dengan informasi ISSN, serta berita dan pengumuman akademik terbaru.' }}
                    </p>
                </div>

                <!-- Kolom Pencarian & CTA -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-1">
                    <form
                        method="GET"
                        action="{{ route('journals.index') }}"
                        role="search"
                        class="flex-1 flex items-center bg-background border border-outline-strong rounded-lg p-1 focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20 transition"
                    >
                        <svg class="w-5 h-5 text-on-surface-variant ml-2.5 mr-1 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"/>
                            <path stroke-linecap="round" d="M20 20l-3.5-3.5"/>
                        </svg>
                        <label for="hero-journal-search" class="sr-only">Cari jurnal ilmiah</label>
                        <input
                            id="hero-journal-search"
                            name="q"
                            type="search"
                            placeholder="Cari judul jurnal atau nomor ISSN..."
                            class="w-full min-w-0 border-0 bg-transparent text-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none py-2 px-2 min-h-[40px]"
                        >
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center px-4 min-h-[40px] rounded-md bg-primary text-on-primary hover:bg-primary-hover text-sm font-semibold transition shrink-0 cursor-pointer"
                        >
                            Cari
                        </button>
                    </form>

                    <a
                        href="{{ route('journals.index') }}"
                        class="inline-flex items-center justify-center gap-2 px-5 min-h-[48px] rounded-lg bg-primary text-on-primary hover:bg-primary-hover text-sm font-semibold transition shadow-sm shrink-0"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        <span>{{ $siteSettings['hero_cta_label'] ?? 'Jelajahi Jurnal' }}</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. SAMBUTAN PIMPINAN -->
    <section class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 md:py-12">
        <div class="bg-surface border border-outline rounded-lg shadow-sm p-6 sm:p-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-8 items-center">
                <div class="md:col-span-3 flex justify-center md:justify-start">
                    <div class="w-28 md:w-full max-w-[200px] aspect-[3/4] rounded-lg border border-outline bg-gradient-to-br from-primary-container to-slate-100 flex flex-col items-center justify-center p-4 text-primary">
                        <svg class="w-12 h-12 mb-2 opacity-80" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3L3 7.5L12 12L21 7.5L12 3Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 10.5V16.5C6 18.433 8.686 20 12 20C15.314 20 18 18.433 18 16.5V10.5"/>
                        </svg>
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-center text-primary/80">
                            Publikasi Institusi
                        </span>
                    </div>
                </div>
                <div class="md:col-span-9 flex flex-col gap-3">
                    <span class="text-xs font-semibold uppercase tracking-wider text-accent">
                        {{ $siteSettings['welcome_title'] ?? 'Sambutan Pimpinan' }}
                    </span>
                    <h2 class="font-headline text-2xl font-semibold text-on-surface">
                        Mendorong Publikasi Ilmiah yang Terbuka dan Berdampak
                    </h2>
                    <div class="text-sm sm:text-base leading-relaxed text-on-surface-variant space-y-3 max-w-prose">
                        @foreach (preg_split('/\R{2,}/', trim($siteSettings['welcome_message'] ?? 'Selamat datang di Portal Jurnal Ilmiah Institusi.')) as $paragraph)
                            @if (trim($paragraph) !== '')
                                <p>{{ trim($paragraph) }}</p>
                            @endif
                        @endforeach
                    </div>
                    <div class="pt-3 border-t border-outline">
                        <a href="{{ route('profile') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:text-primary-hover">
                            <span>Baca Profil, Visi &amp; Misi</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. JURNAL UNGGULAN (3 Jurnal Aktif) -->
    <section class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 md:py-12">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
            <div>
                <h2 class="font-headline text-2xl sm:text-3xl font-bold text-on-surface">Jurnal Unggulan</h2>
                <p class="mt-1 text-sm text-on-surface-variant">
                    Katalog jurnal ilmiah aktif yang dikelola oleh unit publikasi institusi.
                </p>
            </div>
            <a href="{{ route('journals.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:text-primary-hover shrink-0">
                <span>Lihat Semua Jurnal</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
            @forelse ($featuredJournals as $journal)
                <article class="bg-surface border border-outline rounded-lg shadow-sm overflow-hidden flex flex-col h-full">
                    <a href="{{ route('journals.show', $journal->slug) }}" class="aspect-[4/3] w-full overflow-hidden border-b border-outline bg-gradient-to-br from-primary to-primary-hover block">
                        @if ($journal->cover_url)
                            <img src="{{ $journal->cover_url }}" alt="Sampul {{ $journal->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full p-6 flex flex-col justify-between text-on-primary">
                                <span class="text-xs font-semibold uppercase tracking-wider text-on-primary/75">
                                    {{ $journal->issn ? 'ISSN '.$journal->issn : 'Jurnal Ilmiah' }}
                                </span>
                                <span class="font-headline text-lg font-semibold leading-snug line-clamp-3">
                                    {{ $journal->name }}
                                </span>
                            </div>
                        @endif
                    </a>
                    <div class="p-5 flex flex-col justify-between gap-4 flex-1">
                        <div class="flex flex-col gap-1.5">
                            @if ($journal->issn)
                                <span class="text-xs font-semibold text-accent tabular-nums">ISSN {{ $journal->issn }}</span>
                            @elseif ($journal->e_issn)
                                <span class="text-xs font-semibold text-accent tabular-nums">e-ISSN {{ $journal->e_issn }}</span>
                            @endif
                            <h3 class="font-headline text-lg font-semibold text-on-surface leading-snug">
                                <a href="{{ route('journals.show', $journal->slug) }}" class="hover:text-primary transition-colors">
                                    {{ $journal->name }}
                                </a>
                            </h3>
                            <p class="text-sm text-on-surface-variant line-clamp-2">
                                {{ $journal->description }}
                            </p>
                        </div>
                        <div class="pt-3 border-t border-outline flex items-center justify-between gap-2 text-xs text-on-surface-variant">
                            <span class="truncate">{{ $journal->frequency }}</span>
                            <a href="{{ route('journals.show', $journal->slug) }}" class="font-semibold text-primary hover:text-primary-hover shrink-0">
                                Detail &rarr;
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="md:col-span-3 bg-surface border border-outline rounded-lg p-8 text-center text-sm text-on-surface-variant">
                    Belum ada jurnal aktif yang tersedia.
                </div>
            @endforelse
        </div>
    </section>

    <!-- 4. EDISI TERBARU (3 Edisi Terbit dari Jurnal Aktif) -->
    <section class="bg-surface border-y border-outline">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 md:py-12">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
                <div>
                    <h2 class="font-headline text-2xl sm:text-3xl font-bold text-on-surface">Edisi Terbaru</h2>
                    <p class="mt-1 text-sm text-on-surface-variant">
                        Terbitan terkini yang telah dipublikasikan dari jurnal aktif.
                    </p>
                </div>
                <a href="{{ route('journals.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:text-primary-hover shrink-0">
                    <span>Jelajahi Arsip</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/>
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
                @forelse ($latestIssues as $issue)
                    <article class="bg-background border border-outline rounded-lg shadow-sm overflow-hidden flex flex-col h-full">
                        <div class="p-5 flex gap-4 flex-1">
                            <a href="{{ route('issues.show', $issue->slug) }}" class="w-20 sm:w-24 aspect-[3/4] rounded overflow-hidden border border-outline shrink-0 bg-gradient-to-b from-primary-container to-slate-200 flex flex-col items-center justify-center p-2 text-center">
                                @if ($issue->cover_url)
                                    <img src="{{ $issue->cover_url }}" alt="Sampul {{ $issue->title }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-[10px] font-bold uppercase text-primary">Vol. {{ $issue->volume }}</span>
                                    <span class="text-[10px] font-semibold text-on-surface-variant">No. {{ $issue->number }}</span>
                                    <span class="mt-1 text-xs font-bold text-accent tabular-nums">{{ $issue->year }}</span>
                                @endif
                            </a>
                            <div class="flex flex-col gap-1.5 min-w-0">
                                <span class="text-xs font-semibold text-accent tabular-nums">
                                    Vol. {{ $issue->volume }}, No. {{ $issue->number }} &bull; {{ $issue->year }}
                                </span>
                                <h3 class="font-headline text-base font-semibold text-on-surface leading-snug">
                                    <a href="{{ route('issues.show', $issue->slug) }}" class="hover:text-primary transition-colors">
                                        {{ $issue->title }}
                                    </a>
                                </h3>
                                <p class="text-xs text-on-surface-variant truncate">
                                    {{ $issue->journal->name }}
                                </p>
                            </div>
                        </div>
                        <footer class="px-5 py-3 bg-surface border-t border-outline flex items-center justify-between gap-2">
                            <span class="text-xs font-medium text-on-surface-variant tabular-nums">
                                {{ $issue->published_date ? $issue->published_date->translatedFormat('d M Y') : $issue->year }}
                            </span>
                            <a href="{{ route('issues.show', $issue->slug) }}" class="inline-flex items-center gap-1 text-sm font-semibold text-primary hover:text-primary-hover">
                                <span>Baca Edisi</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/>
                                </svg>
                            </a>
                        </footer>
                    </article>
                @empty
                    <div class="md:col-span-3 bg-background border border-outline rounded-lg p-8 text-center text-sm text-on-surface-variant">
                        Belum ada edisi terbit yang tersedia.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 5. BERITA DAN PENGUMUMAN (3 Berita & 3 Pengumuman Terbit) -->
    <section class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 md:py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Berita -->
            <div class="flex flex-col gap-4">
                <div class="flex items-center justify-between border-b border-outline pb-2.5">
                    <h2 class="font-headline text-2xl font-semibold text-on-surface">Berita Akademik</h2>
                    <a href="{{ route('posts.index', ['type' => 'news']) }}" class="text-sm font-semibold text-primary hover:text-primary-hover">
                        Semua Berita
                    </a>
                </div>
                <div class="flex flex-col gap-4">
                    @forelse ($latestNews as $post)
                        <article class="bg-surface border border-outline rounded-lg p-5 shadow-sm flex flex-col gap-1.5">
                            <span class="text-xs font-medium text-on-surface-variant tabular-nums">
                                {{ $post->published_at?->translatedFormat('d M Y') }}
                            </span>
                            <h3 class="text-base font-semibold text-on-surface leading-snug">
                                <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-primary transition-colors">
                                    {{ $post->title }}
                                </a>
                            </h3>
                            <p class="text-sm text-on-surface-variant line-clamp-2">
                                {{ \Illuminate\Support\Str::limit($post->body, 140) }}
                            </p>
                        </article>
                    @empty
                        <div class="bg-surface border border-outline rounded-lg p-6 text-sm text-on-surface-variant">
                            Belum ada berita terbaru.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Pengumuman -->
            <div class="flex flex-col gap-4">
                <div class="flex items-center justify-between border-b border-outline pb-2.5">
                    <h2 class="font-headline text-2xl font-semibold text-on-surface">Pengumuman Resmi</h2>
                    <a href="{{ route('posts.index', ['type' => 'announcement']) }}" class="text-sm font-semibold text-primary hover:text-primary-hover">
                        Semua Pengumuman
                    </a>
                </div>
                <div class="flex flex-col gap-4">
                    @forelse ($latestAnnouncements as $post)
                        <article class="bg-surface border border-outline rounded-lg p-5 shadow-sm flex flex-col gap-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-medium text-on-surface-variant tabular-nums">
                                    {{ $post->published_at?->translatedFormat('d M Y') }}
                                </span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-primary-container text-on-primary-container">
                                    Pengumuman
                                </span>
                            </div>
                            <h3 class="text-base font-semibold text-on-surface leading-snug">
                                <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-primary transition-colors">
                                    {{ $post->title }}
                                </a>
                            </h3>
                            <p class="text-sm text-on-surface-variant line-clamp-2">
                                {{ \Illuminate\Support\Str::limit($post->body, 140) }}
                            </p>
                        </article>
                    @empty
                        <div class="bg-surface border border-outline rounded-lg p-6 text-sm text-on-surface-variant">
                            Belum ada pengumuman terbaru.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <!-- 6. RINGKASAN PROGRAM STUDI DAN FASILITAS -->
    <section class="bg-surface border-t border-outline">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 md:py-12">
            <div class="mb-6">
                <h2 class="font-headline text-2xl sm:text-3xl font-bold text-on-surface">Program Studi &amp; Fasilitas Riset</h2>
                <p class="mt-1 text-sm text-on-surface-variant">
                    Ekosistem akademik dan sarana penunjang penelitian di lingkungan institusi.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
                <!-- Program Studi -->
                <a href="{{ route('study-programs.index') }}" class="group bg-background border border-outline hover:border-primary rounded-lg shadow-sm p-6 flex flex-col gap-4 transition-colors">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-accent">Program Studi</span>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded bg-primary-container text-on-primary-container tabular-nums">
                            {{ $studyProgramCount }} Prodi
                        </span>
                    </div>
                    <h3 class="font-headline text-xl font-semibold text-on-surface group-hover:text-primary transition-colors">
                        Program Studi Penyelenggara Pendidikan &amp; Riset
                    </h3>
                    @if ($studyPrograms->isNotEmpty())
                        <ul class="space-y-1.5 text-sm text-on-surface-variant">
                            @foreach ($studyPrograms as $program)
                                <li class="flex items-center gap-2">
                                    <span class="inline-flex px-1.5 py-0.5 rounded bg-surface border border-outline text-[11px] font-semibold text-primary">{{ $program->level }}</span>
                                    <span class="truncate">{{ $program->name }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-sm text-on-surface-variant">Lihat daftar lengkap program studi institusi.</p>
                    @endif
                    <span class="mt-auto text-sm font-semibold text-primary">Lihat semua program studi &rarr;</span>
                </a>

                <!-- Fasilitas -->
                <a href="{{ route('facilities.index') }}" class="group bg-background border border-outline hover:border-primary rounded-lg shadow-sm p-6 flex flex-col gap-4 transition-colors">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-accent">Fasilitas</span>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded bg-primary-container text-on-primary-container tabular-nums">
                            {{ $facilityCount }} Fasilitas
                        </span>
                    </div>
                    <h3 class="font-headline text-xl font-semibold text-on-surface group-hover:text-primary transition-colors">
                        Sarana Penunjang Penelitian &amp; Publikasi Ilmiah
                    </h3>
                    @if ($facilities->isNotEmpty())
                        <ul class="space-y-1.5 text-sm text-on-surface-variant">
                            @foreach ($facilities as $facility)
                                <li class="flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 rounded-full bg-accent shrink-0"></span>
                                    <span class="truncate">{{ $facility->name }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-sm text-on-surface-variant">Lihat daftar lengkap fasilitas kampus dan laboratorium.</p>
                    @endif
                    <span class="mt-auto text-sm font-semibold text-primary">Lihat semua fasilitas &rarr;</span>
                </a>
            </div>
        </div>
    </section>
@endsection
