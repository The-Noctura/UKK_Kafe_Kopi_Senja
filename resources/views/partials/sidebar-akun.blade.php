<div class="mt-auto pt-3 border-top border-dark">
    <div class="font-monospace text-uppercase text-secondary small mb-2">Akun &amp; keamanan</div>

    <nav class="nav-flex-column gap-1">
        <a href="#" class="nav-link text-dark" data-bs-toggle="modal" data-bs-target="#modalGantiPassword"><i
                class="bi bi-key me-2"></i>Ganti Password</a>
    </nav>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="nav-link text-dark w-100 text-start"><i
                class="bi bi-box-arrow-left me-2"></i>Keluar</button>
    </form>
</div>
