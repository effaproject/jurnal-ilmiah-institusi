@extends('layouts.public')

@section('title', 'Program Studi — Portal Jurnal Ilmiah Institusi')

@section('content')
    <!-- Page Header -->
    <section class="bg-surface border-b border-outline">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 md:py-12">
            <div class="max-w-3xl flex flex-col gap-2">
                <span class="text-xs font-semibold uppercase tracking-wider text-accent">
                    Unit Pengelola Publikasi
                </span>
                <h1 class="font-headline text-3xl sm:text-4xl font-bold tracking-tight text-on-surface">
                    Program Studi
                </h1>
                <p class="text-sm sm:text-base text-on-surface-variant max-w-prose leading-relaxed">
                    Daftar program studi penyelenggara kegiatan akademik dan riset di lingkungan institusi.
                </p>
            </div>
        </div>
    </section>

    <!-- Grid Kartu Program Studi -->
    <section class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 md:py-12">
        @if ($studyPrograms->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                @foreach ($studyPrograms as $program)
                    <article class="bg-surface border border-outline rounded-lg shadow-sm overflow-hidden flex flex-col h-full">
                        <div class="aspect-[16/9] w-full overflow-hidden border-b border-outline bg-gradient-to-br from-primary-container to-slate-100">
                            @if ($program->image_url)
                                <img src="{{ $program->image_url }}" alt="Program Studi {{ $program->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full p-6 flex flex-col justify-between text-primary">
                                    <span class="inline-flex self-start px-2.5 py-0.5 rounded bg-surface border border-outline text-xs font-bold">
                                        {{ $program->level }}
                                    </span>
                                    <span class="font-headline text-lg font-semibold leading-snug line-clamp-2">
                                        {{ $program->name }}
                                    </span>
                                </div>
                            @endif
                        </div>
                        <div class="p-5 flex flex-col gap-2 flex-1">
                            <span class="inline-flex self-start items-center px-2 py-0.5 rounded text-xs font-semibold bg-primary-container text-on-primary-container">
                                Jenjang {{ $program->level }}
                            </span>
                            <h2 class="font-headline text-xl font-semibold text-on-surface leading-snug">
                                {{ $program->name }}
                            </h2>
                            <p class="text-sm text-on-surface-variant leading-relaxed">
                                {{ $program->description }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="bg-surface border border-outline rounded-lg p-10 text-center text-sm text-on-surface-variant">
                Belum ada data program studi yang tersedia.
            </div>
        @endif
    </section>
@endsection
