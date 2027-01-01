@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-col gap-3">

        <div class="flex gap-2 items-center justify-between sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg border border-outline bg-surface text-on-surface-variant/60 cursor-not-allowed">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg border border-outline bg-surface text-on-surface-variant hover:border-primary hover:text-primary transition-colors">
                    Sebelumnya
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg border border-outline bg-surface text-on-surface-variant hover:border-primary hover:text-primary transition-colors">
                    Berikutnya
                </a>
            @else
                <span class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg border border-outline bg-surface text-on-surface-variant/60 cursor-not-allowed">
                    Berikutnya
                </span>
            @endif
        </div>

        <div class="hidden sm:flex sm:items-center sm:justify-between gap-4">
            <p class="text-sm text-on-surface-variant">
                Menampilkan
                @if ($paginator->firstItem())
                    <span class="font-semibold text-on-surface">{{ $paginator->firstItem() }}</span>
                    &ndash;
                    <span class="font-semibold text-on-surface">{{ $paginator->lastItem() }}</span>
                @else
                    <span class="font-semibold text-on-surface">{{ $paginator->count() }}</span>
                @endif
                dari
                <span class="font-semibold text-on-surface">{{ $paginator->total() }}</span>
                data
            </p>

            <span class="inline-flex items-center gap-1">
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" aria-label="Sebelumnya" class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-outline bg-surface text-on-surface-variant/40 cursor-not-allowed">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Sebelumnya" class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-outline bg-surface text-on-surface-variant hover:border-primary hover:text-primary transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                @endif

                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span aria-disabled="true" class="inline-flex items-center justify-center min-w-9 h-9 px-2 text-sm font-medium text-on-surface-variant">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="inline-flex items-center justify-center min-w-9 h-9 px-3 rounded-lg bg-primary text-on-primary text-sm font-semibold">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" aria-label="Ke halaman {{ $page }}" class="inline-flex items-center justify-center min-w-9 h-9 px-3 rounded-lg border border-outline bg-surface text-sm font-medium text-on-surface-variant hover:border-primary hover:text-primary transition-colors">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Berikutnya" class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-outline bg-surface text-on-surface-variant hover:border-primary hover:text-primary transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                @else
                    <span aria-disabled="true" aria-label="Berikutnya" class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-outline bg-surface text-on-surface-variant/40 cursor-not-allowed">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </span>
                @endif
            </span>
        </div>
    </nav>
@endif
