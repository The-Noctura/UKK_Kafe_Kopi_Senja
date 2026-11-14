@php
    $labelRole = [
        'manajer' => 'Manajer Cabang',
        'kasir' => 'Kasir',
    ];
@endphp

<header class="d-flex justify-content-end align-items-center gap-3 px-4 py-3 border-bottom border-dark">
    <div class="text-end">
        <div class="fw-semibold lh-1">{{ auth()->user()->name }}</div>
        <div class="font-monospace text-uppercase text-secondary small">
            {{ $labelRole[auth()->user()->name] ?? auth()->user()->role }}
        </div>
    </div>
    <div class="bg-dark text-white rounded-circle d-inline-flex align-items-center justify-contetn-center p-2">
        {{-- nanti ganti --}}
        <i class="bi bi-person-fill fs-5"></i>
    </div>
</header>
