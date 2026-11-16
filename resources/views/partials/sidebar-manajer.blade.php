<div class="font-monospace text-uppercase text-secondary small mb-2">Menu Utama</div>

<nav class="nav flex-column gap-1">
    {{-- kumpulan link sidebar --}}
    {{-- setiap icon akan diganti asset yang seharusnya --}}
    <a href="{{ route('manajer.dashboard') }}"
        class="nav-link rounded-3 {{ request()->routeIs('manajer.dashboard') ? 'bg-dark text-white' : 'text-dark' }}">
        <i class="bi bi-grid me-2"></i>Beranda
    </a>
    <a href="{{ route('manajer.menu') }}"
        class="nav-link rounded-3 {{ request()->routeIs('manajer.menu') ? 'bg-dark text-white' : 'text-dark' }}"><i
            class="bi bi-cup-hot me-2"></i>Menu</a>
    <a href="#" class="nav-link text-dark"><i class="bi bi-eye-slash me-2"></i>Menu Nonaktif</a>
    <a href="{{ route('manajer.ingredient') }}"
        class="nav-link rounded-3 {{ request()->routeIs('manajer.ingredient') ? 'bg-dark text-white' : 'text-dark' }}"><i
            class="bi bi-box-seam me-2"></i>Bahan</a>
    <a href="#" class="nav-link text-dark"><i class="bi bi-dash-circle me-2"></i>Bahan Nonaktif</a>
    <a href="{{ route('manajer.recipe') }}"
        class="nav-link rounded-3 {{ request()->routeIs('manajer.recipe') ? 'bg-dark text-white' : 'text-dark' }}"><i
            class="bi bi-book me-2"></i>Resep</a>
    <a href="#" class="nav-link text-dark"><i class="bi bi-bookmark me-2"></i>Resep Nonaktif</a>
    <a href="{{ route('manajer.stock') }}"
        class="nav-link rounded-3 {{ request()->routeIs('manajer.stock') ? 'bg-dark text-white' : 'text-dark' }}"><i
            class="bi bi-archive me-2"></i>Stock</a>
    <a href="{{ route('manajer.report') }}"
        class="nav-link rounded-3 {{ request()->routeIs('manajer.report') ? 'bg-dark text-white' : 'text-dark' }}"><i
            class="bi bi-bar-chart me-2"></i>Laporan</a>
</nav>
