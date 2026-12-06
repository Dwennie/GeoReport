@props([
    'paginator',
])

@if ($paginator->hasPages())
    <div class="flex flex-col items-center justify-between gap-3 border-t border-border pt-4 sm:flex-row">
        <p class="text-[13px] text-muted-foreground tabular-nums">
            Showing {{ number_format($paginator->firstItem() ?? 0) }}–{{ number_format($paginator->lastItem() ?? 0) }} of {{ number_format($paginator->total()) }}
        </p>

        <div class="flex items-center gap-2">
            @if ($paginator->onFirstPage())
                <span class="inline-flex h-8 items-center gap-1.5 rounded-md border border-input bg-card px-3 text-sm font-medium text-foreground opacity-50">
                    <x-geo.icon name="chevron-left" class="size-4" />
                    Previous
                </span>
            @else
                <a
                    href="{{ $paginator->previousPageUrl() }}"
                    class="inline-flex h-8 items-center gap-1.5 rounded-md border border-input bg-card px-3 text-sm font-medium text-foreground shadow-xs transition-colors hover:bg-muted"
                >
                    <x-geo.icon name="chevron-left" class="size-4" />
                    Previous
                </a>
            @endif

            <span class="px-2 text-[13px] font-medium text-muted-foreground tabular-nums">
                Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}
            </span>

            @if ($paginator->hasMorePages())
                <a
                    href="{{ $paginator->nextPageUrl() }}"
                    class="inline-flex h-8 items-center gap-1.5 rounded-md border border-input bg-card px-3 text-sm font-medium text-foreground shadow-xs transition-colors hover:bg-muted"
                >
                    Next
                    <x-geo.icon name="chevron-right" class="size-4" />
                </a>
            @else
                <span class="inline-flex h-8 items-center gap-1.5 rounded-md border border-input bg-card px-3 text-sm font-medium text-foreground opacity-50">
                    Next
                    <x-geo.icon name="chevron-right" class="size-4" />
                </span>
            @endif
        </div>
    </div>
@endif
