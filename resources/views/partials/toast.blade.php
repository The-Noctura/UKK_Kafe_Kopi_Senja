{{-- toast untuk pesan succes dan error --}}
@if (session('success') || session('error'))
    <div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3">

        @if (session('success'))
            <div class="toast border border-2 border-dark rounded-3 bg-white" data-bs-delay="3000">
                <div class="toast-body fw-semibold text-center">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="toast border border-2 border-danger rounded-3 bg-white text-danger" data-bs-delay="3000">
                <div class="toast-body fw-semibold text-center">
                    <i class="bi bi-x-circle me-2"></i>{{ session('error') }}
                </div>
            </div>
        @endif
    </div>
@endif
