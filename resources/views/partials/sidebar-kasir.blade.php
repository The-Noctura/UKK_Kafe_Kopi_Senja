<div class="font-monospace text-uppercase text-secondary small mb-2">Menu Utama</div>

<nav class="nav flex-column gap-1">
    {{-- kumpulan link sidebar --}}
    {{-- setiap icon akan diganti asset yang seharusnya --}}
    <a href="{{ route('kasir.dashboard') }}"
        class="nav-link rounded-3 {{ request()->routeIs('kasir.dashboard') ? 'bg-dark text-white' : 'text-dark' }}">
        <i class="bi bi-grid me-2"></i>Beranda
    </a>
    <a href="{{ route('kasir.transaction') }}"
        class="nav-link rounded-3 {{ request()->routeIs('kasir.transaction') ? 'bg-dark text-white' : 'text-dark' }}"><i
            class="bi bi-receipt me-2"></i>Pesanan</a>
    <a href="{{ route('kasir.kasir_menu') }}"
        class="nav-link rounded-3 {{ request()->routeIs('kasir.kasir_menu') ? 'bg-dark text-white' : 'text-dark' }}"><i
            class="bi bi-list-ul me-2"></i>Daftar Menu</a>
    {{-- routeIs memakai tanda * supaya link tetap menyala di route .update --}}
    <a href="{{ route('kasir.customer_password') }}"
        class="nav-link rounded-3 {{ request()->routeIs('kasir.customer_password*') ? 'bg-dark text-white' : 'text-dark' }}"><i
            class="bi bi-key me-2"></i>Reset Password</a>
</nav>
