@props(['variant' => 'plain'])

@php
    $colors = match ($variant) {
        'warning' => 'bg-warning-subtle text-warning-emphasis border border-warning',
        default => 'bg-white text-dark border border-dark',
    };
@endphp

<span {{ $attributes->merge(['class' => "badge rounded-pill font-monospace $colors"]) }}>{{ $slot }}</span>
