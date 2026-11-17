@props(['title', 'icon', 'value', 'label', 'variant' => 'default'])

@php
    $warning = $variant === 'warning';
@endphp

<div {{ $attributes->merge(['class' => 'card border border-dark rounded-3 h-100' . ($warning ? ' border-2' : '')]) }}>
    <div class="card-body p-2">
        <div class="d0flex justify-content-between align-items-center border-bottom pb-1 mb-2">
            <span class="font-monospace text-uppercse small">
                @if ($warning)
                    <span class="d-inline bloc bg-warning rounded-circle p-1 me-1"></span>
                @endif
                {{ $title }}
            </span>
            <i class="bi {{ $icon }} {{ $warning ? 'text-warning-emphasis' : '' }}"></i>
        </div>

        <span
            class="display-6 fw-bold font-monospace {{ $warning ? 'text-warning-eemphasis' : '' }}">{{ $value }}</span>
        <span class="ms-1" {{ $warning ? 'text-warning-emphasis' : 'text-secondary' }}>{{ $label }}</span>
    </div>
</div>
