@props([
    'size' => 'md',
])

@php
    $sizeClass = match ($size) {
        'sm' => 'size-8',
        'lg' => 'size-14',
        'xl' => 'size-20',
        default => 'size-10',
    };
@endphp

<img
    src="/images/loon-seal.png"
    alt="Municipality of Loon Official Seal"
    {{ $attributes->merge(['class' => "{$sizeClass} rounded-full object-contain select-none"]) }}
/>
