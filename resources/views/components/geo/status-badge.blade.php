@props([
    'status',
    'dot' => true,
])

@php
    $meta = \App\Support\GeoUi::statusMeta((string) $status);
@endphp

<span {{ $attributes->merge([
    'class' => "inline-flex items-center gap-1.5 rounded-md border px-2 py-0.5 text-xs font-medium {$meta['badge']}",
]) }}>
    @if ($dot)
        <span class="size-1.5 shrink-0 rounded-full {{ $meta['dot'] }}"></span>
    @endif
    {{ $meta['label'] }}
</span>
