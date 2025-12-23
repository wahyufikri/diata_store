<div class="sidebar" data-background-color="dark">
    <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark">
            <a href="{{ url('/') }}" class="logo">
                <img src="{{ asset('assets/img/kaiadmin/logo.png') }}" alt="navbar brand" class="navbar-brand"
                    width="100" />
            </a>
            <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                    <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                    <i class="gg-menu-left"></i>
                </button>
            </div>
            <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
            </button>
        </div>
        <!-- End Logo Header -->
    </div>
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-secondary">

                <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Master Data</h4>
                </li>
                <li class="nav-item {{ request()->routeIs('barang.*') ? 'active' : '' }}">
                    <a href="{{ route('barang.index') }}">
                        <i class="fas fa-box    "></i>
                        <p>Barang</p>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('kategori-barang.*') ? 'active' : '' }}">
                    <a href="{{ route('kategori-barang.index') }}">
                        <i class="fas fa-tags "></i>
                        <p>Kategori Barang</p>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('kategori-penjualan.*') ? 'active' : '' }}">
                    <a href="{{ route('kategori-penjualan.index') }}">
                        <i class="fas fa-receipt "></i>
                        <p>Kategori Penjualan</p>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('satuan.*') ? 'active' : '' }}">
                    <a href="{{ route('satuan.index') }}">
                        <i class="fas fa-weight-hanging"></i>
                        <p>Satuan</p>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('supplier.*') ? 'active' : '' }}">
                    <a href="/supplier">
                        <i class="fas fa-truck-loading"></i>
                        <p>Supplier</p>
                    </a>
                </li>

                <li class="nav-item {{ request()->routeIs('data-member.*') ? 'active' : '' }}">
                    <a href="/data-member">
                        <i class="fas fa-user-friends"></i>
                        <p>Data Member</p>
                    </a>
                </li>

                {{-- <li class="nav-item">
                    <a href="{{ route('kategori-pembayaran.index') }}"
                        class="{{ request()->routeIs('ktg-pembayaran.*') ? 'active' : '' }}">
                        <i class="fas fa-money-check"></i>
                        <p>Kategori Pembayaran</p>
                    </a>
                </li> --}}

                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Data Transaksi</h4>
                </li>

                <li class="nav-item {{ request()->routeIs('data-penjualan.*') ? 'active' : '' }}">
                    <a href="/data-penjualan">
                        <i class="fas fa-file-invoice"></i>
                        <p>Data Penjualan</p>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('data-pembelian.*') ? 'active' : '' }}">
                    <a href="{{ url('/data-pembelian') }}">
                        <i class="fas fa-coins"></i>
                        <p>Data Pembelian</p>
                    </a>
                </li>

                <li class="nav-item {{ request()->routeIs('data_return_customer.*') ? 'active' : '' }}">
                    <a href="/data_return_customer">
                        <i class="fas fa-undo-alt"></i>
                        <p>Data Return Customer</p>
                    </a>
                </li>

                <li class="nav-item {{ request()->routeIs('return_supplier.*') ? 'active' : '' }}">
                    <a href="{{ route('data_return_supplier.index') }}">
                        <i class="fas fa-redo-alt"></i>
                        <p>Data Return Supplier</p>
                    </a>
                </li>

                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Stok & Inventori</h4>
                </li>
                <li class="nav-item {{ request()->routeIs('stok.*') ? 'active' : '' }}">
                    <a href="{{ route('stok.index') }}">
                        <i class="fas fa-warehouse"></i>
                        <p>Stok Barang</p>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('pengelolaan_modal.*') ? 'active' : '' }}">
                    <a href="/pengelolaan_modal">
                        <i class="fas fa-money-bill-wave"></i>
                        <p>Modal</p>
                    </a>
                </li>

                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Transaksi</h4>
                </li>
                {{-- <li class="nav-item {{ request()->routeIs('penjualan.create') ? 'active' : '' }}">
                    <a href="{{ route('penjualan.create') }}">
                        <i class="fas fa-shopping-cart"></i>
                        <p>Penjualan</p>
                    </a>
                </li> --}}
                {{-- <li class="nav-item {{ request()->routeIs('return.*') ? 'active' : '' }}">
                    <a href="{{ route('return.create') }}">
                        <i class="fas fa-undo-alt"></i>
                        <p>Return Customer</p>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('pembelian.index') ? 'active' : '' }}">
                    <a href="{{ route('pembelian.index') }}">
                        <i class="fas fa-undo-alt"></i>
                        <p>Pembelian</p>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('data_return_supplier.*') ? 'active' : '' }}">
                    <a href="{{ route('data_return_supplier.index') }}">
                        <i class="fas fa-undo-alt"></i>
                        <p>Return Supplier</p>
                    </a>
                </li>
                </li> --}}
                <li class="nav-item {{ request()->routeIs('buku-kas.*') ? 'active' : '' }}">
                    <a href="{{ route('buku-kas.index') }}">
                        <i class="fas fa-book-open"></i>
                        <p>Buku Kas</p>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('biaya-lainnya.*') ? 'active' : '' }}">
                    <a href="{{ url('/biaya-lainnya') }}">
                        <i class="fas fa-coins"></i>
                        <p>Biaya Lainnya</p>
                    </a>
                </li>



                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Pencatatan</h4>
                </li>
                <li class="nav-item {{ request()->routeIs('tamu_sales.*') ? 'active' : '' }}">
                    <a href="{{ route('tamu_sales.index') }}">
                        <i class="fas fa-user-tie"></i>
                        <p>Tamu Sales</p>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('pengembangan_usaha.*') ? 'active' : '' }}">
                    <a href="{{ route('pengembangan_usaha.index') }}">
                        <i class="fas fa-chart-line"></i>
                        <p>Catatan Pengembangan</p>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('info-rokok.index.*') ? 'active' : '' }}">
                    <a href="{{ route('info-rokok.index') }}">
                        <i class="fas fa-smoking"></i>
                        <p>Info Rokok</p>
                    </a>
                </li>
                {{-- <li class="nav-item">
                <a href="#kritik-saran">
                    <i class="fas fa-comments"></i>
                    <p>Kritik &amp; Saran</p>
                </a>
            </li> --}}
                <li class="nav-item {{ request()->routeIs('permintaan_konsumens.*') ? 'active' : '' }}">
                    <a href="{{ route('permintaan_konsumens.index') }}">
                        <i class="fas fa-clipboard-list"></i>
                        <p>Permintaan Konsumen</p>
                    </a>
                </li>

                <li class="nav-item {{ request()->routeIs('kritik-saran.*') ? 'active' : '' }}">
                    <a href="{{ route('kritik-saran.index') }}">
                        <i class="fas fa-comment-dots"></i>
                        <p>Kritik & Saran</p>
                    </a>
                </li>


                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Lainnya</h4>
                </li>
                <li class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <a href="/users">
                        <i class="fas fa-user"></i>
                        <p>User</p>
                    </a>
                </li>
                {{-- <li class="nav-item">
                <a href="#backup-data">
                    <i class="fas fa-database"></i>
                    <p>Backup Data</p>
                </a>
            </li> --}}
                <li class="nav-item {{ request()->routeIs('setting.*') ? 'active' : '' }}">
                    <a href="{{ route('setting.index') }}">
                        <i class="fas fa-cog"></i>
                        <p>Setting</p>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
