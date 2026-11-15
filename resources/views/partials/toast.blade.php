{{-- muncul otomatis kalau controller mengirim ->with('success','...') --}}
@if (@session('success'))
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div class="toast-border border-2 border-dark rounded-3 bg-white">
            <div class="d-flex align-items-center">
                <div class="toast-body fw-semibold">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                </div>
                <button type="button" class="btn-close me-3 ms-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>
@endif
