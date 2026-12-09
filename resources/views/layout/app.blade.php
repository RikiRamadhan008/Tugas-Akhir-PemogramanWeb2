<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Dashboard') — MyLaundry Web</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('ikon/logo.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/mylaundry.css') }}">
    @stack('styles')
</head>
<body>
<div class="app-shell">
    {{-- Top Navbar --}}
    <header class="navbar">
        <div class="navbar-kiri">
            <button type="button" id="btnMenuMobile" class="btn-menu-mobile" aria-label="Buka Menu">&#9776;</button>
            <a href="{{ route('dashboard') }}" class="brand-link">
                <img src="{{ asset('ikon/logo.svg') }}" alt="Logo MyLaundry">
                <span class="brand-nama">MyLaundry</span>
                <span class="brand-versi">Web v1.0</span>
            </a>
        </div>

        <div class="navbar-kanan">
            @auth
                <div class="user-info">
                    <span class="user-nama">{{ auth()->user()->nama_lengkap }}</span>
                    <span class="badge-role {{ auth()->user()->isAdmin() ? 'badge-role-admin' : 'badge-role-kasir' }}">
                        {{ strtoupper(auth()->user()->role) }}
                    </span>
                </div>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit"
                            class="btn btn-bahaya btn-sm"
                            data-judul="Konfirmasi Logout"
                            data-konfirmasi="Apakah Anda yakin ingin logout dari MyLaundry Web?">
                        Logout
                    </button>
                </form>
            @endauth
        </div>
    </header>

    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    <div class="app-body">
        {{-- Sidebar Navigasi --}}
        <aside id="sidebarNav" class="sidebar" aria-label="Menu Utama">
            <div class="sidebar-judul">Navigasi</div>
            <ul class="nav-daftar">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                       class="{{ request()->routeIs('dashboard') ? 'aktif' : '' }}">
                        <span class="nav-label">@include('komponen.ikon', ['nama' => 'dashboard', 'ukuran' => 17]) Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('pelanggan.index') }}"
                       class="{{ request()->routeIs('pelanggan.*') ? 'aktif' : '' }}">
                        <span class="nav-label">@include('komponen.ikon', ['nama' => 'pelanggan', 'ukuran' => 17]) Pelanggan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('layanan.index') }}"
                       class="{{ request()->routeIs('layanan.*') ? 'aktif' : '' }}">
                        <span class="nav-label">@include('komponen.ikon', ['nama' => 'layanan', 'ukuran' => 17]) Layanan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('transaksi.index') }}"
                       class="{{ request()->routeIs('transaksi.*') ? 'aktif' : '' }}">
                        <span class="nav-label">@include('komponen.ikon', ['nama' => 'transaksi', 'ukuran' => 17]) Transaksi</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('pembayaran.index') }}"
                       class="{{ request()->routeIs('pembayaran.*') ? 'aktif' : '' }}">
                        <span class="nav-label">@include('komponen.ikon', ['nama' => 'pembayaran', 'ukuran' => 17]) Pembayaran</span>
                    </a>
                </li>
                @if (auth()->check() && auth()->user()->isAdmin())
                    <li class="nav-item">
                        <a href="{{ route('laporan.index') }}"
                           class="{{ request()->routeIs('laporan.*') ? 'aktif' : '' }}">
                            <span class="nav-label">@include('komponen.ikon', ['nama' => 'laporan', 'ukuran' => 17]) Laporan</span>
                        </a>
                    </li>
                @endif
            </ul>

            <div class="sidebar-bawah">
                MyLaundry Web v1.0<br>
                Riki Ramadhan (2026)
            </div>
        </aside>

        {{-- Konten Utama --}}
        <main class="main-content">
            @include('komponen.notifikasi')
            @yield('konten')
        </main>
    </div>

    {{-- Status Bar Bawah --}}
    <footer class="statusbar">
        <div class="status-db">&#9679; Terhubung ke database. </div>
        <div id="statusJam" class="status-jam"></div>
    </footer>
</div>

@include('komponen.modal-konfirmasi')

<script src="{{ asset('js/mylaundry.js') }}"></script>
@stack('scripts')
</body>
</html>
