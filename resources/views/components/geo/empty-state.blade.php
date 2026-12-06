@props([
    'title',
    'description' => null,
    'icon' => 'inbox',
])

<div class="flex flex-col items-center justify-center gap-3 rounded-lg border border-dashed border-border bg-muted/30 px-6 py-12 text-center">
    @if ($icon)
        <div class="flex size-10 items-center justify-center rounded-md border border-border bg-card text-primary">
            <x-geo.icon :name="$icon" class="size-5" />
        </div>
    @endif
    <div class="space-y-1">
        <p class="text-sm font-semibold text-foreground">{{ $title }}</p>
        @if ($description)
            <p class="mx-auto max-w-sm text-sm text-muted-foreground">{{ $description }}</p>
        @endif
    </div>
    @if ($slot->isNotEmpty())
        <div class="mt-1">{{ $slot }}</div>
    @endif
</div>
