@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi Halaman" class="flex flex-col gap-3">
        {{-- Mobile (< sm): tombol minimal 44px (min-h-11) untuk target sentuh nyaman --}}
        <div class="flex gap-3 items-center justify-between sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center justify-center min-h-11 px-4 py-2 font-label text-label-lg text-on-surface-variant/60 bg-surface-variant border border-outline-variant rounded-lg cursor-not-allowed">
                    {!! __('pagination.previous') !!}
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center justify-center min-h-11 px-4 py-2 font-label text-label-lg text-primary bg-surface border border-outline-variant rounded-lg hover:bg-surface-variant focus-visible:outline-2 focus-visible:outline-primary transition-colors">
                    {!! __('pagination.previous') !!}
                </a>
            @endif

            <span class="font-mono text-label-sm text-on-surface-variant">
                {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
            </span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center justify-center min-h-11 px-4 py-2 font-label text-label-lg text-primary bg-surface border border-outline-variant rounded-lg hover:bg-surface-variant focus-visible:outline-2 focus-visible:outline-primary transition-colors">
                    {!! __('pagination.next') !!}
                </a>
            @else
                <span class="inline-flex items-center justify-center min-h-11 px-4 py-2 font-label text-label-lg text-on-surface-variant/60 bg-surface-variant border border-outline-variant rounded-lg cursor-not-allowed">
                    {!! __('pagination.next') !!}
                </span>
            @endif
        </div>

        {{-- Desktop (>= sm) --}}
        <div class="hidden sm:flex sm:items-center sm:justify-between gap-4">
            <p class="font-body text-body-md text-on-surface-variant">
                Menampilkan
                @if ($paginator->firstItem())
                    <span class="font-mono font-semibold text-on-surface">{{ $paginator->firstItem() }}</span>
                    sampai
                    <span class="font-mono font-semibold text-on-surface">{{ $paginator->lastItem() }}</span>
                @else
                    <span class="font-mono font-semibold text-on-surface">{{ $paginator->count() }}</span>
                @endif
                dari
                <span class="font-mono font-semibold text-on-surface">{{ $paginator->total() }}</span>
                hasil
            </p>

            <div class="inline-flex items-center gap-1">
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}" class="inline-flex items-center justify-center min-w-11 min-h-11 px-3 rounded-lg border border-outline-variant bg-surface-variant text-on-surface-variant/50 cursor-not-allowed">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('pagination.previous') }}" class="inline-flex items-center justify-center min-w-11 min-h-11 px-3 rounded-lg border border-outline-variant bg-surface text-on-surface hover:bg-surface-variant focus-visible:outline-2 focus-visible:outline-primary transition-colors">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span>
                    </a>
                @endif

                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span aria-disabled="true" class="inline-flex items-center justify-center min-w-11 min-h-11 px-3 font-mono text-body-md text-on-surface-variant">
                            {{ $element }}
                        </span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="inline-flex items-center justify-center min-w-11 min-h-11 px-3 rounded-lg bg-primary text-on-primary font-mono text-body-md font-semibold">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" aria-label="Halaman {{ $page }}" class="inline-flex items-center justify-center min-w-11 min-h-11 px-3 rounded-lg border border-outline-variant bg-surface text-on-surface font-mono text-body-md hover:bg-surface-variant focus-visible:outline-2 focus-visible:outline-primary transition-colors">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('pagination.next') }}" class="inline-flex items-center justify-center min-w-11 min-h-11 px-3 rounded-lg border border-outline-variant bg-surface text-on-surface hover:bg-surface-variant focus-visible:outline-2 focus-visible:outline-primary transition-colors">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span>
                    </a>
                @else
                    <span aria-disabled="true" aria-label="{{ __('pagination.next') }}" class="inline-flex items-center justify-center min-w-11 min-h-11 px-3 rounded-lg border border-outline-variant bg-surface-variant text-on-surface-variant/50 cursor-not-allowed">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span>
                    </span>
                @endif
            </div>
        </div>
    </nav>
@endif
