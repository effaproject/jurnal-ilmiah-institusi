@extends('layouts.public')

@section('title', 'Fasilitas — Portal Jurnal Ilmiah Institusi')

@section('content')
    <!-- Page Header -->
    <section class="bg-surface border-b border-outline">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 md:py-12">
            <div class="max-w-3xl flex flex-col gap-2">
                <span class="text-xs font-semibold uppercase tracking-wider text-accent">
                    Sarana Pendukung Riset
                </span>
                <h1 class="font-headline text-3xl sm:text-4xl font-bold tracking-tight text-on-surface">
                    Fasilitas Publikasi &amp; Penelitian
                </h1>
                <p class="text-sm sm:text-base text-on-surface-variant max-w-prose leading-relaxed">
                    Daftar fasilitas riset, perpustakaan digital, dan ruang layanan pendukung publikasi ilmiah institusi.
                </p>
            </div>
        </div>
    </section>

    <!-- Grid Kartu Fasilitas -->
    <section class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 md:py-12">
        @if ($facilities->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
                @foreach ($facilities as $facility)
                    <article class="bg-surface border border-outline rounded-lg shadow-sm overflow-hidden flex flex-col h-full">
                        <div class="aspect-[16/9] w-full overflow-hidden border-b border-outline bg-gradient-to-br from-primary-container to-slate-100">
                            @if ($facility->image_url)
                                <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full p-6 flex flex-col items-center justify-center text-primary/80">
                                    <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/>
                                    </svg>
                                    <span class="text-xs font-semibold uppercase tracking-wider text-center">
                                        Fasilitas Kampus
                                    </span>
                                </div>
                            @endif
                        </div>
                        <div class="p-6 flex flex-col gap-2 flex-1">
                            <h2 class="font-headline text-xl font-semibold text-on-surface leading-snug">
                                {{ $facility->name }}
                            </h2>
                            <p class="text-sm text-on-surface-variant leading-relaxed">
                                {{ $facility->description }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="bg-surface border border-outline rounded-lg p-10 text-center text-sm text-on-surface-variant">
                Belum ada data fasilitas yang tersedia.
            </div>
        @endif
    </section>
@endsection
