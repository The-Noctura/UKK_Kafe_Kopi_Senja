@props(['title'])

<div class="d-flex justify-content-between align-items-ceenter pb-3 mb-4 border-bottom border-dark">
    <h1 class="fw-bold">{{ $title }}</h1>

    {{-- slot : tombol-tombol akis di sisi kanan --}}
    <div class="d-flex gap-2">
        {{ $slot }}
    </div>
</div>
