@php
    $words = explode(' ', trim($setting->nama_perusahaan));
    $inisial = '';
    foreach ($words as $w) {
        $inisial .= $w !== '' ? mb_substr($w, 0, 1) : '';
    }
    $isAdmin = auth()->user()->level == 1;
@endphp

<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <!-- Brand -->
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}" class="brand-link">
            <img src="{{ url($setting->path_logo) }}" alt="Logo" class="brand-image opacity-75 shadow">
            <span class="brand-text fw-light">{{ $setting->nama_perusahaan }}</span>
        </a>
    </div>

    <!-- Menu -->
    <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="Main navigation">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false"
                id="navigation">

                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                        class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer2"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-header">MASTER</li>
                @if ($isAdmin)
                    <li class="nav-item">
                        <a href="{{ route('kategori.index') }}"
                            class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-boxes"></i>
                            <p>Kategori Layanan Laundry</p>
                        </a>
                    </li>
                @endif
                <li class="nav-item">
                    <a href="{{ route('customer.index') }}"
                        class="nav-link {{ request()->routeIs('customer.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-person-vcard"></i>
                        <p>Customer</p>
                    </a>
                </li>

                <li class="nav-header">TRANSAKSI</li>
                <li class="nav-item">
                    <a href="{{ route('transaksi.baru') }}"
                        class="nav-link {{ request()->routeIs('transaksi.baru', 'transaksi.selesai', 'transaksi.simpan') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-cash-coin"></i>
                        <p>Transaksi Baru</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('daftarpaket.index') }}"
                        class="nav-link {{ request()->routeIs('daftarpaket.*', 'paketbaru.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-box-seam"></i>
                        <p>Daftar Transaksi Aktif</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('riwayat.index') }}"
                        class="nav-link {{ request()->routeIs('riwayat.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-clock-history"></i>
                        <p>Riwayat Transaksi</p>
                    </a>
                </li>

                @if ($isAdmin)
                    <li class="nav-header">REPORT</li>
                    <li class="nav-item">
                        <a href="{{ route('laporan.index') }}"
                            class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-file-earmark-pdf"></i>
                            <p>Laporan Pendapatan</p>
                        </a>
                    </li>

                    <li class="nav-header">SYSTEM</li>
                    <li class="nav-item">
                        <a href="{{ route('user.index') }}"
                            class="nav-link {{ request()->routeIs('user.index', 'user.store', 'user.update', 'user.destroy', 'user.data', 'user.show') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-people"></i>
                            <p>Manajemen Users</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('landing_setting.index') }}"
                            class="nav-link {{ request()->routeIs('landing_setting.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-palette"></i>
                            <p>Tampilan Website</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('setting.index') }}"
                            class="nav-link {{ request()->routeIs('setting.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-gear"></i>
                            <p>Settings</p>
                        </a>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
</aside>
