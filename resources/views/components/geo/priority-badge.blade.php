@props([
    'priority',
])

@php
    $meta = \App\Support\GeoUi::priorityMeta((string) $priority);
@endphp

<span {{ $attributes->merge([
    'class' => "inline-flex items-center rounded-md border px-2 py-0.5 text-xs font-medium {$meta['badge']}",
]) }}>
    {{ $meta['label'] }}
</span>
