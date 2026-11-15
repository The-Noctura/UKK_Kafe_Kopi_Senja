@extends('layouts.base')

@section('body-class', 'vh-100 overflow-hidden')

@section('body')
    <div class="d-flex h-100">
        {{-- kolon kiri: logo + sidebar (tetap) --}}
        <div class="col-2 d-flex flex-column border-end border-dark">
            {{-- header sidebar --}}
            <div class="d-flex align-items-center gap-2 p-3 border-bottoom border-dark">
                <span class="border border-2 border-dark rounded-3 px-2 py-1">
                    {{-- nanti di ganti --}}
                    <i class="bi bi-cup-hot"></i>
                </span>
                <div class="fw-bold lh-1">Kopi Senja</div>
                <div class="font-monospace- text-uppercase text-secondary small">
                    Portal {{ auth()->user()->role }}
                </div>
            </div>
            {{-- sidebar sesuai role --}}
            <div class="flex-grow-1 d-flex flex-column p-3">
                @include('partials.sidebar-' . auth()->user()->role)
                @include('partials.sidebar-akun')
            </div>
        </div>

        {{-- kolom kanan: header + body (body yang scroll) --}}
        <div class="col-10 d-flex flex-column">
            @include('partials.topbar')

            <main class="flex-grow-1 overflow-y-auto p-4">
                @yield('content')
            </main>
        </div>
    </div>


    @include('partials.modal-ganti-password')
    @include('partials.toast')
@endsection
