@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex flex-wrap items-center justify-between gap-4 text-sm">
        <p class="text-[var(--text-muted)]">
            {{ __('Showing') }} <span class="tabular-nums">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</span>
            {{ __('of') }} <span class="tabular-nums">{{ $paginator->total() }}</span> {{ __('results') }}
        </p>
        <div class="flex flex-wrap gap-1.5">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="inline-flex min-h-11 items-center px-3 text-[var(--text-muted)]">{{ __('pagination.previous') }}</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="ui-press inline-flex min-h-11 items-center rounded-lg border border-[var(--border-strong)] px-3">{{ __('pagination.previous') }}</a>
            @endif
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="hidden sm:inline-flex min-h-11 items-center px-2" aria-hidden="true">{{ $element }}</span>
                @else
                    @foreach ($element as $page => $url)
                        @if ($page === $paginator->currentPage())
                            <span aria-current="page" class="hidden sm:inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg bg-[var(--text-primary)] text-[var(--surface-card)] tabular-nums">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" aria-label="{{ __('Go to page :page', ['page' => $page]) }}" class="ui-press hidden sm:inline-flex min-h-11 min-w-11 items-center justify-center rounded-lg border border-[var(--border-strong)] tabular-nums">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="ui-press inline-flex min-h-11 items-center rounded-lg border border-[var(--border-strong)] px-3">{{ __('pagination.next') }}</a>
            @else
                <span aria-disabled="true" class="inline-flex min-h-11 items-center px-3 text-[var(--text-muted)]">{{ __('pagination.next') }}</span>
            @endif
        </div>
    </nav>
@endif
