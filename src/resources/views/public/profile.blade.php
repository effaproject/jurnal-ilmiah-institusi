@extends('layouts.public')

@section('title', 'Profil — '.($siteSettings['site_name'] ?? 'Portal Jurnal Ilmiah Institusi'))

@section('content')
    <!-- Page Header -->
    <section class="bg-surface border-b border-outline">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 md:py-12">
            <div class="max-w-3xl flex flex-col gap-2">
                <span class="text-xs font-semibold uppercase tracking-wider text-accent">
                    Tentang Institusi
                </span>
                <h1 class="font-headline text-3xl sm:text-4xl font-bold tracking-tight text-on-surface">
                    Profil Lembaga Publikasi Ilmiah
                </h1>
                <p class="text-sm sm:text-base text-on-surface-variant max-w-prose leading-relaxed">
                    Mengenal sambutan pimpinan, arah kebijakan, serta visi dan misi pengelolaan terbitan berkala institusi.
                </p>
            </div>
        </div>
    </section>

    <!-- Sambutan Lengkap -->
    <section class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 md:py-12">
        <div class="bg-surface border border-outline rounded-lg shadow-sm p-6 sm:p-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-8 items-start">
                <div class="md:col-span-4 flex flex-col gap-3">
                    <div class="max-w-[260px] mx-auto md:mx-0 w-full aspect-[3/4] rounded-lg border border-outline bg-gradient-to-br from-primary-container to-slate-100 flex flex-col items-center justify-center p-6 text-primary">
                        <svg class="w-14 h-14 mb-3 opacity-80" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3L3 7.5L12 12L21 7.5L12 3Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 10.5V16.5C6 18.433 8.686 20 12 20C15.314 20 18 18.433 18 16.5V10.5"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8V14" stroke="#B45309"/>
                        </svg>
                        <span class="text-xs font-semibold uppercase tracking-wider text-center text-primary/80">
                            {{ $siteSettings['site_name'] ?? 'Portal Jurnal Ilmiah Institusi' }}
                        </span>
                    </div>
                </div>

                <div class="md:col-span-8 flex flex-col gap-4">
                    <div class="flex flex-col gap-1">
                        <span class="text-xs font-semibold uppercase tracking-wider text-accent">
                            {{ $siteSettings['welcome_title'] ?? 'Sambutan Pimpinan' }}
                        </span>
                        <h2 class="font-headline text-2xl sm:text-3xl font-bold text-on-surface">
                            Menjaga Mutu Keilmuan Melalui Publikasi Terbuka
                        </h2>
                    </div>

                    <div class="text-sm sm:text-base leading-relaxed text-on-surface-variant space-y-4 max-w-prose">
                        @foreach (preg_split('/\R{2,}/', trim($siteSettings['welcome_message'] ?? 'Selamat datang di Portal Jurnal Ilmiah Institusi.')) as $paragraph)
                            @if (trim($paragraph) !== '')
                                <p>{{ trim($paragraph) }}</p>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Visi dan Misi -->
    <section class="bg-surface border-t border-outline">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 md:py-12">
            <div class="mb-6">
                <h2 class="font-headline text-2xl sm:text-3xl font-bold text-on-surface">Visi &amp; Misi</h2>
                <p class="mt-1 text-sm text-on-surface-variant">
                    Landasan strategis pengembangan portal publikasi ilmiah perguruan tinggi.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-stretch">
                <!-- Visi -->
                <article class="md:col-span-5 bg-primary text-on-primary rounded-lg p-6 sm:p-8 flex flex-col justify-between gap-6 shadow-sm">
                    <div class="flex flex-col gap-4">
                        <span class="inline-flex items-center gap-1.5 self-start px-2.5 py-1 rounded text-xs font-semibold bg-on-primary/15">
                            Visi Institusi
                        </span>
                        <p class="font-headline text-xl sm:text-2xl font-semibold leading-snug text-on-primary">
                            {{ $siteSettings['vision'] ?? 'Menjadi pusat publikasi ilmiah yang kredibel, terbuka, dan bereputasi.' }}
                        </p>
                    </div>
                    <p class="text-xs sm:text-sm text-on-primary/80 border-t border-on-primary/20 pt-4">
                        {{ $siteSettings['site_name'] ?? 'Portal Jurnal Ilmiah Institusi' }}
                    </p>
                </article>

                <!-- Misi -->
                <article class="md:col-span-7 bg-background border border-outline rounded-lg p-6 sm:p-8 flex flex-col gap-4 shadow-sm">
                    <h3 class="font-headline text-xl sm:text-2xl font-semibold text-on-surface">
                        Misi Pengelolaan Jurnal
                    </h3>

                    @php
                        $missionLines = collect(preg_split('/\R+/', trim($siteSettings['mission'] ?? '')))
                            ->map(fn ($line) => trim($line))
                            ->filter()
                            ->values();
                    @endphp

                    @if ($missionLines->isNotEmpty())
                        <ul class="space-y-3 text-sm sm:text-base text-on-surface-variant leading-relaxed">
                            @foreach ($missionLines as $line)
                                <li class="flex items-start gap-3">
                                    <span class="w-2 h-2 mt-2 rounded-full bg-accent shrink-0"></span>
                                    <span>{{ $line }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-sm text-on-surface-variant">
                            Informasi misi belum tersedia.
                        </p>
                    @endif
                </article>
            </div>
        </div>
    </section>
@endsection
