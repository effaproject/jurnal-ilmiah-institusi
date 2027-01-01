@extends('layouts.public')

@section('title', $issue->title.' — '.$issue->journal->name)

@section('content')
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-8 md:py-12 flex flex-col gap-8">
        <!-- Navigasi Kembali -->
        <div>
            <a href="{{ route('journals.show', $issue->journal->slug) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:text-primary-hover">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6l-6 6 6 6"/>
                </svg>
                <span>Kembali ke {{ $issue->journal->name }}</span>
            </a>
        </div>

        <!-- Detail Edisi -->
        <section class="bg-surface border border-outline rounded-lg shadow-sm p-6 sm:p-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-8 items-start">
                <!-- Sampul Besar -->
                <div class="md:col-span-4">
                    <div class="max-w-[300px] mx-auto md:mx-0 aspect-[3/4] rounded-lg overflow-hidden border border-outline bg-gradient-to-br from-primary to-primary-hover shadow-sm">
                        @if ($issue->cover_url)
                            <img src="{{ $issue->cover_url }}" alt="Sampul {{ $issue->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full p-6 flex flex-col justify-between text-on-primary">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-on-primary/75">
                                        {{ $issue->journal->name }}
                                    </p>
                                    <p class="mt-2 text-sm font-semibold text-accent-container tabular-nums">
                                        Vol. {{ $issue->volume }} &bull; No. {{ $issue->number }} ({{ $issue->year }})
                                    </p>
                                </div>
                                <p class="font-headline text-xl font-semibold leading-snug">
                                    {{ $issue->title }}
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Informasi & Tautan PDF -->
                <div class="md:col-span-8 flex flex-col gap-5">
                    <div class="flex flex-col gap-2">
                        <a href="{{ route('journals.show', $issue->journal->slug) }}" class="text-xs font-semibold uppercase tracking-wider text-accent hover:underline self-start">
                            {{ $issue->journal->name }}
                        </a>
                        <h1 class="font-headline text-2xl sm:text-3xl md:text-4xl font-bold tracking-tight text-on-surface">
                            {{ $issue->title }}
                        </h1>
                    </div>

                    <dl class="grid grid-cols-2 sm:grid-cols-4 gap-4 py-4 border-y border-outline">
                        <div>
                            <dt class="text-xs font-medium text-on-surface-variant">Volume</dt>
                            <dd class="mt-0.5 text-base font-semibold text-on-surface tabular-nums">Vol. {{ $issue->volume }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-on-surface-variant">Nomor</dt>
                            <dd class="mt-0.5 text-base font-semibold text-on-surface tabular-nums">No. {{ $issue->number }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-on-surface-variant">Tahun</dt>
                            <dd class="mt-0.5 text-base font-semibold text-on-surface tabular-nums">{{ $issue->year }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-on-surface-variant">Tanggal Terbit</dt>
                            <dd class="mt-0.5 text-base font-semibold text-on-surface tabular-nums">
                                {{ $issue->published_date ? $issue->published_date->translatedFormat('d M Y') : '-' }}
                            </dd>
                        </div>
                    </dl>

                    @if ($issue->description)
                        <div class="text-sm sm:text-base leading-relaxed text-on-surface-variant space-y-3 max-w-prose">
                            @foreach (preg_split('/\R{2,}/', trim($issue->description)) as $paragraph)
                                @if (trim($paragraph) !== '')
                                    <p>{{ trim($paragraph) }}</p>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    <div class="pt-2 flex flex-wrap items-center gap-3">
                        @if ($issue->pdf_url)
                            <a
                                href="{{ $issue->pdf_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center justify-center gap-2 px-6 min-h-[48px] rounded-lg bg-primary text-on-primary hover:bg-primary-hover text-sm font-semibold transition shadow-sm"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <span>Buka PDF</span>
                            </a>
                        @else
                            <span class="inline-flex items-center px-4 py-2.5 rounded-lg border border-outline bg-background text-sm text-on-surface-variant">
                                Tautan berkas PDF belum tersedia.
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
