@extends('layouts.public')

@section('title', 'Katalog Jurnal — Portal Jurnal Ilmiah Institusi')

@section('content')
    <!-- Header & Pencarian -->
    <section class="bg-surface border-b border-outline">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 md:py-12">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div class="max-w-2xl flex flex-col gap-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-accent">
                        Direktori Terbitan Berkala
                    </span>
                    <h1 class="font-headline text-3xl sm:text-4xl font-bold tracking-tight text-on-surface">
                        Katalog Jurnal Ilmiah
                    </h1>
                    <p class="text-sm sm:text-base text-on-surface-variant max-w-prose">
                        Temukan jurnal ilmiah aktif berdasarkan nama jurnal atau nomor ISSN / e-ISSN.
                    </p>
                </div>

                <form
                    method="GET"
                    action="{{ route('journals.index') }}"
                    role="search"
                    class="w-full md:w-[400px] flex items-center bg-background border border-outline-strong rounded-lg p-1 focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20 shrink-0"
                >
                    <svg class="w-5 h-5 text-on-surface-variant ml-2.5 mr-1 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/>
                        <path stroke-linecap="round" d="M20 20l-3.5-3.5"/>
                    </svg>
                    <label for="catalog-search-input" class="sr-only">Cari berdasarkan nama jurnal atau ISSN</label>
                    <input
                        id="catalog-search-input"
                        name="q"
                        type="search"
                        value="{{ $search }}"
                        placeholder="Cari nama jurnal atau ISSN..."
                        class="w-full min-w-0 border-0 bg-transparent text-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none py-2 px-2 min-h-[40px]"
                    >
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center px-4 min-h-[40px] rounded-md bg-primary text-on-primary hover:bg-primary-hover text-sm font-semibold transition shrink-0 cursor-pointer"
                    >
                        Cari
                    </button>
                </form>
            </div>

            @if ($search !== '')
                <div class="mt-4 flex flex-wrap items-center gap-2 text-sm text-on-surface-variant">
                    <span>Hasil pencarian untuk <strong class="text-on-surface">"{{ $search }}"</strong> ({{ $journals->total() }} jurnal).</span>
                    <a href="{{ route('journals.index') }}" class="font-semibold text-primary hover:underline">
                        Reset pencarian
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- Grid Katalog Jurnal -->
    <section class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 md:py-12">
        @if ($journals->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                @foreach ($journals as $journal)
                    <article class="bg-surface border border-outline rounded-lg shadow-sm overflow-hidden flex flex-col h-full">
                        <a href="{{ route('journals.show', $journal->slug) }}" class="aspect-[4/3] w-full overflow-hidden border-b border-outline bg-gradient-to-br from-primary to-primary-hover block">
                            @if ($journal->cover_url)
                                <img src="{{ $journal->cover_url }}" alt="Sampul {{ $journal->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full p-6 flex flex-col justify-between text-on-primary">
                                    <span class="text-xs font-semibold uppercase tracking-wider text-on-primary/75 tabular-nums">
                                        {{ $journal->issn ? 'ISSN '.$journal->issn : ($journal->e_issn ? 'e-ISSN '.$journal->e_issn : 'Jurnal Ilmiah') }}
                                    </span>
                                    <span class="font-headline text-lg font-semibold leading-snug line-clamp-3">
                                        {{ $journal->name }}
                                    </span>
                                </div>
                            @endif
                        </a>
                        <div class="p-5 flex flex-col justify-between gap-4 flex-1">
                            <div class="flex flex-col gap-1.5">
                                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs font-semibold text-accent tabular-nums">
                                    @if ($journal->issn)
                                        <span>ISSN {{ $journal->issn }}</span>
                                    @endif
                                    @if ($journal->e_issn)
                                        <span>e-ISSN {{ $journal->e_issn }}</span>
                                    @endif
                                </div>
                                <h2 class="font-headline text-xl font-semibold text-on-surface leading-snug">
                                    <a href="{{ route('journals.show', $journal->slug) }}" class="hover:text-primary transition-colors">
                                        {{ $journal->name }}
                                    </a>
                                </h2>
                                <p class="text-sm text-on-surface-variant line-clamp-3">
                                    {{ $journal->description }}
                                </p>
                            </div>
                            <footer class="pt-3 border-t border-outline flex items-center justify-between gap-2">
                                <span class="text-xs text-on-surface-variant tabular-nums">
                                    {{ $journal->issues_count }} edisi terbit
                                </span>
                                <a href="{{ route('journals.show', $journal->slug) }}" class="inline-flex items-center gap-1 text-sm font-semibold text-primary hover:text-primary-hover">
                                    <span>Lihat Detail</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/>
                                    </svg>
                                </a>
                            </footer>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($journals->hasPages())
                <div class="mt-10 pt-6 border-t border-outline">
                    {{ $journals->links() }}
                </div>
            @endif
        @else
            <div class="bg-surface border border-outline rounded-lg p-10 text-center flex flex-col items-center gap-3">
                <svg class="w-10 h-10 text-on-surface-variant" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"/>
                    <path stroke-linecap="round" d="M20 20l-3.5-3.5"/>
                </svg>
                <h2 class="font-headline text-xl font-semibold text-on-surface">Jurnal Tidak Ditemukan</h2>
                <p class="text-sm text-on-surface-variant max-w-md">
                    Tidak ada jurnal aktif yang cocok dengan kata kunci atau nomor ISSN tersebut.
                </p>
                @if ($search !== '')
                    <a href="{{ route('journals.index') }}" class="mt-2 inline-flex items-center px-4 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-primary-hover">
                        Tampilkan Semua Jurnal
                    </a>
                @endif
            </div>
        @endif
    </section>
@endsection
