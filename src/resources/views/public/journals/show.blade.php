@extends('layouts.public')

@section('title', $journal->name.' — Katalog Jurnal')

@section('content')
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-8 md:py-12 flex flex-col gap-8">
        <!-- Navigasi Kembali -->
        <div>
            <a href="{{ route('journals.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:text-primary-hover">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6l-6 6 6 6"/>
                </svg>
                <span>Kembali ke Katalog Jurnal</span>
            </a>
        </div>

        <!-- Identitas Jurnal -->
        <section class="bg-surface border border-outline rounded-lg shadow-sm p-6 sm:p-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-8 items-start">
                <div class="md:col-span-3">
                    <div class="max-w-[240px] mx-auto md:mx-0 aspect-[3/4] rounded-lg overflow-hidden border border-outline bg-gradient-to-br from-primary to-primary-hover shadow-sm">
                        @if ($journal->cover_url)
                            <img src="{{ $journal->cover_url }}" alt="Sampul {{ $journal->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full p-5 flex flex-col justify-between text-on-primary">
                                <span class="text-xs font-semibold uppercase tracking-wider text-on-primary/75">
                                    Jurnal Ilmiah
                                </span>
                                <span class="font-headline text-lg font-semibold leading-snug">
                                    {{ $journal->name }}
                                </span>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="md:col-span-9 flex flex-col gap-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center px-2.5 py-1 rounded text-xs font-semibold bg-accent-container text-on-accent-container">
                            Jurnal Aktif
                        </span>
                    </div>

                    <h1 class="font-headline text-2xl sm:text-3xl md:text-4xl font-bold tracking-tight text-on-surface">
                        {{ $journal->name }}
                    </h1>

                    <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 py-4 border-y border-outline">
                        <div>
                            <dt class="text-xs font-medium text-on-surface-variant">ISSN (Cetak)</dt>
                            <dd class="mt-0.5 text-sm font-semibold text-on-surface tabular-nums">{{ $journal->issn ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-on-surface-variant">e-ISSN (Elektronik)</dt>
                            <dd class="mt-0.5 text-sm font-semibold text-on-surface tabular-nums">{{ $journal->e_issn ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-on-surface-variant">Ketua Penyunting</dt>
                            <dd class="mt-0.5 text-sm font-semibold text-on-surface">{{ $journal->editor_in_chief }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-on-surface-variant">Frekuensi Terbit</dt>
                            <dd class="mt-0.5 text-sm font-semibold text-on-surface">{{ $journal->frequency }}</dd>
                        </div>
                    </dl>

                    <div class="text-sm sm:text-base leading-relaxed text-on-surface-variant space-y-3 max-w-prose">
                        @foreach (preg_split('/\R{2,}/', trim($journal->description)) as $paragraph)
                            @if (trim($paragraph) !== '')
                                <p>{{ trim($paragraph) }}</p>
                            @endif
                        @endforeach
                    </div>

                    @if ($journal->website_url)
                        <div class="pt-1">
                            <a
                                href="{{ $journal->website_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-outline-strong bg-surface text-primary hover:border-primary hover:bg-primary-container text-sm font-semibold transition"
                            >
                                <span>Kunjungi Situs Jurnal</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <!-- Daftar Edisi Jurnal -->
        <section class="flex flex-col gap-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <h2 class="font-headline text-2xl sm:text-3xl font-bold text-on-surface">
                    Daftar Edisi Terbit
                </h2>

                @if ($availableYears->isNotEmpty())
                    <form method="GET" action="{{ route('journals.show', $journal->slug) }}" class="flex items-center gap-2">
                        <label for="year-filter" class="text-sm font-semibold text-on-surface-variant shrink-0">
                            Filter Tahun:
                        </label>
                        <select
                            id="year-filter"
                            name="year"
                            onchange="this.form.submit()"
                            class="rounded-lg border border-outline-strong bg-surface text-sm text-on-surface py-2 px-3 min-h-[40px] focus:outline-none focus:ring-2 focus:ring-primary"
                        >
                            <option value="">Semua Tahun</option>
                            @foreach ($availableYears as $year)
                                <option value="{{ $year }}" @selected($selectedYear === (int) $year)>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                        @if ($selectedYear !== null)
                            <a href="{{ route('journals.show', $journal->slug) }}" class="text-xs font-semibold text-primary hover:underline shrink-0">
                                Reset
                            </a>
                        @endif
                    </form>
                @endif
            </div>

            @if ($issues->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
                    @foreach ($issues as $issue)
                        <article class="bg-surface border border-outline rounded-lg shadow-sm p-5 flex gap-4 items-start">
                            <a href="{{ route('issues.show', $issue->slug) }}" class="w-20 sm:w-24 aspect-[3/4] rounded overflow-hidden border border-outline shrink-0 bg-gradient-to-b from-primary-container to-slate-200 flex flex-col items-center justify-center p-2 text-center">
                                @if ($issue->cover_url)
                                    <img src="{{ $issue->cover_url }}" alt="Sampul {{ $issue->title }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-[10px] font-bold uppercase text-primary">Vol. {{ $issue->volume }}</span>
                                    <span class="text-[10px] font-semibold text-on-surface-variant">No. {{ $issue->number }}</span>
                                    <span class="mt-1 text-xs font-bold text-accent tabular-nums">{{ $issue->year }}</span>
                                @endif
                            </a>
                            <div class="flex flex-col justify-between gap-2 flex-1 min-w-0">
                                <div class="flex flex-col gap-1">
                                    <span class="text-xs font-semibold text-accent tabular-nums">
                                        Vol. {{ $issue->volume }}, No. {{ $issue->number }} &bull; {{ $issue->year }}
                                        @if ($issue->published_date)
                                            &bull; {{ $issue->published_date->translatedFormat('d M Y') }}
                                        @endif
                                    </span>
                                    <h3 class="font-headline text-lg font-semibold text-on-surface leading-snug">
                                        <a href="{{ route('issues.show', $issue->slug) }}" class="hover:text-primary transition-colors">
                                            {{ $issue->title }}
                                        </a>
                                    </h3>
                                    @if ($issue->description)
                                        <p class="text-sm text-on-surface-variant line-clamp-2">
                                            {{ $issue->description }}
                                        </p>
                                    @endif
                                </div>
                                <div class="pt-1">
                                    <a href="{{ route('issues.show', $issue->slug) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:text-primary-hover">
                                        <span>Buka Detail Edisi</span>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="bg-surface border border-outline rounded-lg p-8 text-center text-sm text-on-surface-variant">
                    @if ($selectedYear !== null)
                        Tidak ada edisi terbit untuk tahun {{ $selectedYear }}.
                    @else
                        Belum ada edisi terbit untuk jurnal ini.
                    @endif
                </div>
            @endif
        </section>
    </div>
@endsection
