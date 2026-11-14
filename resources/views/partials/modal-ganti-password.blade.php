<div class="modal fade" id="modalGantiPassword">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border border-2 border-dark rounded-4">
            <form action="{{ route('gantipassword.update') }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <div>
                        <div class="font-monospace text-uppercase text-secondary small">Akun dan Keamanan</div>
                        <h5 class="modal-title fw-bold">Ganti Password</h5>
                    </div>
                    <button type="button" class="btn-close"data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body px-4">
                    <hr class="border-dark opacity-100 mt-0 mb-4">

                    {{-- password lama --}}
                    <div class="mb-3">
                        <label for="current_password" class="form-label font-monospace fw-semibold small">Password
                            Lama</label>
                        <div class="position-relative">

                            <input type="password" id="current_password" name="current_password"
                                class="form-control form-control-lg border-2 border-dark rounded-3 pe-5 @error('current_password')
                                    invalid-feedback
                                  @enderror"
                                placeholder="Masukan password lama" required>
                            <button type="button" data-toggle-password="current_password"
                                class="btn border-0 position-absolute top-50 end-0 translate-middle-y me-1">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- password baru --}}
                    <div class="mb-3">
                        <label for="password" class="form-label font-monospace fw-semibold small">Password
                            Baru</label>
                        <div class="position-relative">

                            <input type="password" id="password" name="password"
                                class="form-control form-control-lg border-2 border-dark rounded-3 pe-5 @error('password')
                                    invalid-feedback
                                  @enderror"
                                placeholder="Masukan password baru" required>
                            <button type="button" data-toggle-password="password"
                                class="btn border-0 position-absolute top-50 end-0 translate-middle-y me-1">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- konfirmasi --}}
                    <div class="mb-2">
                        <label for="password_confirmation"
                            class="form-label font-monoscope fw-semibold small">Konfirmasi Password Baru
                        </label>
                        <div class="position-relative">
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="form-control form-control-lg border-2 border-dark rounded-3 pe-5"
                                placeholder="Ulangi password baru" required>
                            <button type="button" data-toggle-password="password_confirmation"
                                class="btn border-0 position-absolute top-50 end-0 translate-middle-y me-1">
                                <i class="bi bi-eye"></i></button>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-outline-dark border-2 rounded-3"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dark rounded-3 fw-semibold">Simpan Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if ($errors->has('current_password') || $errors->has('password'))
    @push('scripts')
        <script>
            new bootstrap.Modal(document.getElementById('modalGantiPassword').show();)
        </script>
    @endpush
@endif
