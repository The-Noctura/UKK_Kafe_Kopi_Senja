@extends('layouts.base')

@section('body-class', 'bg-body-tertiary')

@section('body')
    <div class="min-vh-100 d-flex align-items-center justify-content-center py-4">
        <div class="row w-100 justify-content-center">
            <div class="col-12 col-md-8 col-lg-5">
                @yield('content')
            </div>
        </div>
    </div>
@endsection
