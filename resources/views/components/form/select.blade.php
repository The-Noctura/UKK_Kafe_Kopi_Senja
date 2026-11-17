@props([
    'name',
    'label',
    'options', // array nilai
    'bag' => 'default',
    'id' => null,
    'placeholder' => 'Pilihan',
])

<div class="mb-3">
    <label for="{{ $id }}" class="form-label font-monospace fw-semibold small">{{ $label }}</label>

    <select name="{{ $name }}" id="{{ $id }}"
        {{ $attributes->merge(['class' => 'form-select form-select-lg border-2 border-dark rounded-3' . ($errorBag->has($name) ? 'is-invalid' : '')]) }}>

        <option value="" disabled @selected(!$currennt)>{{ $placeholder }}</option>
        @foreach ($options as $option)
            <option value="{{ $option }}" @selected($current === $option)>{{ $option }}</option>
        @endforeach
    </select>

    @error($name, $bag)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
