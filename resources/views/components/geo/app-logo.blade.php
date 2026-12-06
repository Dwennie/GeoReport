@props([
    'inverted' => false,
])

<div {{ $attributes->merge(['class' => 'flex items-center gap-2.5']) }}>
    <x-geo.civic-seal size="sm" class="shrink-0" />
    <div class="grid flex-1 text-left">
        <span @class([
            'font-display truncate text-sm font-semibold leading-tight tracking-[-0.015em]',
            'text-white' => $inverted,
            'text-foreground' => ! $inverted,
        ])>
            GeoReport Loon
        </span>
        <span @class([
            'truncate text-xs leading-tight',
            'text-sidebar-foreground/75' => $inverted,
            'text-muted-foreground' => ! $inverted,
        ])>
            Municipality of Loon, Bohol
        </span>
    </div>
</div>
