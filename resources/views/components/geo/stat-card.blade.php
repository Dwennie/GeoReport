@props([
    'label',
    'value',
    'hint' => null,
    'icon' => null,
    'accent' => null,
])

<div {{ $attributes->merge([
    'class' => trim(
        'rounded-lg border border-border bg-card px-4 py-4 text-card-foreground shadow-[0_1px_2px_rgba(15,45,74,0.04)] ' .
        ($accent ? 'border-l-3 border-l-amber-600 dark:border-l-amber-400' : '')
    ),
]) }}>
    <div class="flex items-center justify-between gap-3">
        <p class="text-[13px] font-medium text-muted-foreground">{{ $label }}</p>
        @if ($icon)
            <div class="flex size-8 shrink-0 items-center justify-center rounded-md bg-muted text-primary">
                <x-geo.icon :name="$icon" class="size-4" />
            </div>
        @endif
    </div>
    <p @class([
        'font-display mt-2 text-2xl font-bold tracking-tight tabular-nums sm:text-[28px] sm:leading-tight',
        $accent ?: 'text-foreground',
    ])>
        {{ $value }}
    </p>
    @if ($hint)
        <p class="mt-1 text-[13px] text-muted-foreground">{{ $hint }}</p>
    @endif
</div>
