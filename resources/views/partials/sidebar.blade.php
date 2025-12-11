<div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
          <!-- Logo Header -->
          <div class="logo-header" data-background-color="dark">
            <a href="{{ url('/') }}" class="logo">
              <img
                src="{{ asset('assets/img/kaiadmin/logo.png') }}"
                alt="navbar brand"
                class="navbar-brand"
                width="100"
              />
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
              <li class="nav-item active">
                <a
                  data-bs-toggle="collapse"
                  href="#dashboard"
                  class="collapsed"
                  aria-expanded="false"
                >
                  <i class="fas fa-home"></i>
                  <p>Dashboard</p>
                </a>
              </li>
                <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <a data-bs-toggle="collapse" href="#dashboard" class="collapsed" aria-expanded="false">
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
                        <i class="fas fa-layer-group"></i>
                        <p>Barang</p>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('kategori-barang.*') ? 'active' : '' }}">
                    <a href="{{ route('kategori-barang.index') }}">
                        <i class="fas fa-list "></i>
                        <p>Kategori Barang</p>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('kategori-penjualan.*') ? 'active' : '' }}">
                    <a href="{{ route('kategori-penjualan.index') }}">
                        <i class="fas fa-list "></i>
                        <p>Kategori Penjualan</p>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('satuan.*') ? 'active' : '' }}">
                    <a href="{{ route('satuan.index') }}">
                        <i class="fas fa-list"></i>
                        <p>Satuan</p>
                    </a>
                </li>


              <li class="nav-section">
                <span class="sidebar-mini-icon">
                  <i class="fa fa-ellipsis-h"></i>
                </span>
                <h4 class="text-section">Stok & Inventori</h4>
              </li>
              <li class="nav-item">
                <a href="#stok-barang">
                  <i class="fas fa-layer-group"></i>
                  <p>Stok Barang</p>
                </a>
                <a href="#modal">
                  <i class="fas fa-layer-group"></i>
                  <p>Modal</p>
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
                        <i class="fas fa-layer-group"></i>
                        <p>Stok Barang</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#modal">
                        <i class="fas fa-layer-group"></i>
                        <p>Modal</p>
                    </a>
                </li>

              <li class="nav-section">
                <span class="sidebar-mini-icon">
                  <i class="fa fa-ellipsis-h"></i>
                </span>
                <h4 class="text-section">Transaksi</h4>
              </li>
              <li class="nav-item">
                <a href="#permintaan-konsumen">
                  <i class="fas fa-layer-group"></i>
                  <p>Return Konsumen</p>
                </a>
                <a href="{{ route('buku-kas.index') }}">
                  <i class="fas fa-book-open"></i>
                  <p>Buku Kas</p>
                </a>
                <a href="{{ url('/biaya-lainnya') }}">
                  <i class="fas fa-layer-group"></i>
                  <p>Biaya Lainnya</p>
                </a>
              </li>

              <li class="nav-section">
                <span class="sidebar-mini-icon">
                  <i class="fa fa-ellipsis-h"></i>
                </span>
                <h4 class="text-section">Pencatatan</h4>
              </li>
              <li class="nav-item">
                <a href="{{ route('tamu_sales.index') }}">
                  <i class="fas fa-layer-group"></i>
                  <p>Tamu Sales</p>
                </a>
                <a href="{{ route('pengembangan_usaha.index') }}">
                  <i class="fas fa-layer-group"></i>
                  <p>Catatan Pengembangan</p>
                </a>
                <a href="#kritik-saran">
                  <i class="fas fa-layer-group"></i>
                  <p>Kritik &amp; Saran</p>
                </a>
                <a href="{{ route('permintaan_konsumens.index') }}">
                  <i class="fas fa-layer-group"></i>
                  <p>Permintaan Konsumen</p>
                </a>
              </li>

              <li class="nav-section">
                <span class="sidebar-mini-icon">
                  <i class="fa fa-ellipsis-h"></i>
                </span>
                <h4 class="text-section">Lainnya</h4>
              </li>
              <li class="nav-item">
                <a href="/users">
                  <i class="fas fa-user"></i>
                  <p>User</p>
                </a>
                <a href="#backup-data">
                  <i class="fas fa-layer-group"></i>
                  <p>Backup Data</p>
                </a>
                <a href="{{ route('setting.index') }}">
                  <i class="fas fa-layer-group"></i>
                  <p>Setting</p>
                </a>
              </li>
            </ul>
          </div>
        </div>
      </div>
