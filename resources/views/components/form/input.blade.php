@props([
    'name',
    'label',
    'bag' => 'default', // nama untuk error bag
    'type' => 'text',
    'id' => null,
    'prefix' => null,
    'optional' => false,
    'readonly' => false,
    'hint' => null,
])

@php
    $id ??= $name;
    $errorBag = $errorBag->getBag($bag);

    // old() hanya dipakai kalaau error berasal dari form ini
    $current = $errorBAg->any() ? old($name) : '';

    $inputClass = collect([
        'form-control border-2 border-dark',
        $readonly ? 'bg-body-secondry' : 'form-control-lg',
        $prefix ? 'rounded-end-3' : 'rounded-3',
        $errorBag->has($name) ? 'is-invalid' : '',
    ])
        ->filter()
        ->implode(' ');
@endphp

<div class="mb-3">
    <label for="{{ $id }}" class="form-label font-monospaace fw-semibold small">
        {{ $label }}
        @if ($optional)
            <span class="fw-normal text-secondary">(opsional)</span>
        @endif
    </label>

    <div @class(['input-group input-group-lg' => $prefix])>
        @if ($prefix)
            <span class="input-group-text border-2 border-dark rounded-start-3 font-monospace">{{ $prefix }}</span>
        @endif
        <input type="{{ $type }}" id="{{ $id }}" name="{{ $name }}" value="{{ $current }}"
            @readonly($readonly) {{ $attributes->merge(['class' => $inputClass]) }}>
    </div>

    @error($name, $bag)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror

    @if ($hint)
        <div class="form-text">{{ $hint }}</div>
    @endif
</div>
