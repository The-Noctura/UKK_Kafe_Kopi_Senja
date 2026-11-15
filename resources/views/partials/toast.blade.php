{{-- muncul otomatis kalau controller mengirim ->with('success','...') --}}
@if (@session('success'))
    <div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3">
        <div class="toast-border border-2 border-dark rounded-3 bg-white" data-bs-delay="3000">
            <div class="d-flex align-items-center">
                <div class="toast-body fw-semibold text-center">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                </div>
            </div>
        </div>
    </div>
@endif
