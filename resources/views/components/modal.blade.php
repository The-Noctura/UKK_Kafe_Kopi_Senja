@props([
    'id',
    'title',
    'action',
    'eyebrow' => null,
    'method' => 'POST',
    'spoof' => null, // 'put', 'patch', 'delete'
    'submit' => 'Simpan',
    'show' => false, // true =  ditandai data-auto-show (buka otomatis saat ada error)
])

<div class="modal fade" id="{{ $id }} @if ($show) data-auto-show @endif">
    <div class="modal-dialog centered">
        <div class="modal-content border border-2 border-dark rounded-4">
            <form action="{{ $action }}" method="{{ $method }}">
                @csrf
                @if ($spoof)
                    @method($spoof)
                @endif

                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <div>
                        @if ($eyebrow)
                            <div class="font-monnospace text-uppercase text-secondary small">{{ $eyebrow }}</div>
                        @endif
                        <h5 class="modal-title fw-bold">{{ $title }}</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body px-4">
                    <hr class="border-dark opacity-100 mt-0 mb-4">
                    {{ $slot }}
                </div>

                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-outline-dark border-2 rounded-3"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dark rounded-3 fw-semibold">{{ $submit }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
