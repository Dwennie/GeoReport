@props([
    'title',
    'description' => null,
])

<div class="flex flex-col gap-4 border-b border-border pb-5 sm:flex-row sm:items-end sm:justify-between">
    <div class="space-y-1.5">
        <h1 class="font-display text-2xl font-bold tracking-[-0.025em] text-foreground sm:text-[28px] sm:leading-tight">
            {{ $title }}
        </h1>
        @if ($description)
            <p class="max-w-2xl text-sm leading-relaxed text-muted-foreground">
                {{ $description }}
            </p>
        @endif
    </div>

    @if (isset($actions) && $actions->isNotEmpty())
        <div class="flex shrink-0 flex-wrap items-center gap-2">
            {{ $actions }}
        </div>
    @elseif ($slot->isNotEmpty())
        <div class="flex shrink-0 flex-wrap items-center gap-2">
            {{ $slot }}
        </div>
    @endif
</div>
