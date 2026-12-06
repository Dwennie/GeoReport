@props([
    'category' => null,
])

<span {{ $attributes->merge([
    'class' => 'inline-flex items-center gap-1.5 rounded-md border border-border/80 px-2 py-0.5 text-xs font-normal text-muted-foreground',
]) }}>
    <span
        class="size-2 shrink-0 rounded-full"
        style="background-color: {{ $category['color'] ?? 'currentColor' }};"
    ></span>
    {{ $category['name'] ?? 'Uncategorized' }}
</span>
