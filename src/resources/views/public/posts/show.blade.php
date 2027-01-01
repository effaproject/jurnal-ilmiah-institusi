@extends('layouts.public')

@section('title', $post->title.' — Informasi')

@section('content')
    <article class="max-w-[1200px] mx-auto px-4 sm:px-6 py-8 md:py-12">
        <div class="mb-6">
            <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:text-primary-hover">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6l-6 6 6 6"/>
                </svg>
                <span>Kembali ke Berita &amp; Pengumuman</span>
            </a>
        </div>

        <div class="bg-surface border border-outline rounded-lg shadow-sm p-6 sm:p-8 max-w-4xl">
            <header class="flex flex-col gap-3 mb-6">
                <div class="flex flex-wrap items-center gap-2.5">
                    @if ($post->type === 'news')
                        <span class="inline-flex items-center px-2.5 py-1 rounded text-xs font-semibold bg-accent-container text-on-accent-container">
                            Berita Akademik
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-1 rounded text-xs font-semibold bg-primary-container text-on-primary-container">
                            Pengumuman Resmi
                        </span>
                    @endif
                    <span class="text-sm text-on-surface-variant tabular-nums">
                        {{ $post->published_at?->translatedFormat('d F Y') }}
                    </span>
                </div>

                <h1 class="font-headline text-2xl sm:text-3xl md:text-4xl font-bold tracking-tight text-on-surface leading-tight">
                    {{ $post->title }}
                </h1>
            </header>

            @if ($post->image_url)
                <figure class="mb-8">
                    <div class="aspect-[16/9] w-full rounded-lg overflow-hidden border border-outline bg-primary-container">
                        <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                    </div>
                </figure>
            @endif

            <div class="text-sm sm:text-base leading-relaxed text-on-surface-variant space-y-4 max-w-prose">
                @foreach (preg_split('/\R{2,}/', trim($post->body)) as $paragraph)
                    @if (trim($paragraph) !== '')
                        <p>{{ trim($paragraph) }}</p>
                    @endif
                @endforeach
            </div>
        </div>
    </article>
@endsection
