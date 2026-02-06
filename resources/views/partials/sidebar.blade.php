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

                {{-- ================= DASHBOARD (ALL) ================= --}}
                <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                {{-- ================= MASTER DATA (ADMIN & KASIR) ================= --}}

                <li
                    class="nav-item submenu {{ request()->routeIs(['barang.*', 'kategori-barang.*', 'kategori-penjualan.*', 'satuan.*', 'supplier.*', 'data-member.*']) ? 'active' : '' }}">
                    <a data-bs-toggle="collapse" href="#masterData" class="collapsed" aria-expanded="false">
                        <i class="fas fa-database"></i>
                        <p>Master Data</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse {{ request()->routeIs(['barang.*', 'kategori-barang.*', 'kategori-penjualan.*', 'satuan.*', 'supplier.*', 'data-member.*']) ? 'show' : '' }}"
                        id="masterData">
                        <ul class="nav nav-collapse">
                            @if (hasRole(['admin', 'kasir', 'spv']))
                                <li class="{{ request()->routeIs('barang.*') ? 'active' : '' }}">
                                    <a href="{{ route('barang.index') }}">
                                        <span class="sub-item">Barang</span>
                                    </a>
                                </li>
                            @endif

                            @if (hasRole(['admin', 'kasir']))
                                <li class="{{ request()->routeIs('kategori-barang.*') ? 'active' : '' }}">
                                    <a href="{{ route('kategori-barang.index') }}">
                                        <span class="sub-item">Kategori Barang</span>
                                    </a>
                                </li>

                                <li class="{{ request()->routeIs('kategori-penjualan.*') ? 'active' : '' }}">
                                    <a href="{{ route('kategori-penjualan.index') }}">
                                        <span class="sub-item">Kategori Penjualan</span>
                                    </a>
                                </li>

                                <li class="{{ request()->routeIs('satuan.*') ? 'active' : '' }}">
                                    <a href="{{ route('satuan.index') }}">
                                        <span class="sub-item">Satuan</span>
                                    </a>
                                </li>
                            @endif

                            @if (hasRole(['admin', 'kasir', 'spv']))
                                <li class="{{ request()->routeIs('supplier.*') ? 'active' : '' }}">
                                    <a href="/supplier">
                                        <span class="sub-item">Supplier</span>
                                    </a>
                                </li>
                            @endif

                            @if (hasRole(['admin', 'kasir', 'spv']))
                                <li class="{{ request()->routeIs('data-member.*') ? 'active' : '' }}">
                                    <a href="/data-member">
                                        <span class="sub-item">Data Member</span>
                                    </a>
                                </li>
                            @endif

                            @if (hasRole(['admin', 'kasir']))
                                <li class="{{ request()->routeIs('ktg-pembayaran.*') ? 'active' : '' }}">
                                    <a href="/ktg-pembayaran">
                                        <span class="sub-item">Kategori Pembayaran</span>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </li>

                {{-- ================= DATA TRANSAKSI ================= --}}

                @if (hasRole(['admin', 'kasir', 'spv']))
                    <li
                        class="nav-item submenu {{ request()->is('data-penjualan*', 'data-pembelian*', 'data_return_customer*', 'data_return_supplier*')
                            ? 'active'
                            : '' }}">

                        <a data-bs-toggle="collapse" href="#dataTransaksi"
                            class="{{ request()->is('data-penjualan*', 'data-pembelian*', 'data_return_customer*', 'data_return_supplier*')
                                ? ''
                                : 'collapsed' }}"
                            aria-expanded="{{ request()->is('data-penjualan*', 'data-pembelian*', 'data_return_customer*', 'data_return_supplier*')
                                ? 'true'
                                : 'false' }}">

                            <i class="fas fa-exchange-alt"></i>
                            <p>Data Transaksi</p>
                            <span class="caret"></span>
                        </a>

                        <div class="collapse {{ request()->is('data-penjualan*', 'data-pembelian*', 'data_return_customer*', 'data_return_supplier*')
                            ? 'show'
                            : '' }}"
                            id="dataTransaksi">

                            <ul class="nav nav-collapse">

                                {{-- ================= ADMIN & KASIR ================= --}}
                                @if (hasRole(['admin', 'kasir']))
                                    <li class="{{ request()->is('data-penjualan*') ? 'active' : '' }}">
                                        <a href="/data-penjualan">
                                            <span class="sub-item">Data Penjualan</span>
                                        </a>
                                    </li>

                                    <li class="{{ request()->is('data_return_customer*') ? 'active' : '' }}">
                                        <a href="/data_return_customer">
                                            <span class="sub-item">Data Return Customer</span>
                                        </a>
                                    </li>

                                    <li class="{{ request()->is('data_return_supplier*') ? 'active' : '' }}">
                                        <a href="{{ route('data_return_supplier.index') }}">
                                            <span class="sub-item">Data Return Supplier</span>
                                        </a>
                                    </li>

                                    <li class="{{ request()->is('biaya-lainnya*') ? 'active' : '' }}">
                                        <a href="{{ route('biaya-lainnya.index') }}">
                                            <span class="sub-item">Data Biaya Lainnya</span>
                                        </a>
                                    </li>
                                @endif

                                {{-- ================= ADMIN, KASIR, SPV ================= --}}
                                @if (hasRole(['admin', 'kasir', 'spv']))
                                    <li class="{{ request()->is('data-pembelian*') ? 'active' : '' }}">
                                        <a href="/data-pembelian">
                                            <span class="sub-item">Data Pembelian</span>
                                        </a>
                                    </li>
                                @endif

                            </ul>
                        </div>
                    </li>
                @endif


                {{-- ================= TRANSAKSI (ADMIN & KASIR) ================= --}}

                @if (hasRole(['admin', 'kasir']))
                    <li
                        class="nav-item submenu {{ request()->routeIs('penjualan.*', 'penjualan.*', 'pembelian.*', 'return.*', 'return_supplier.*') ? 'active' : '' }}">
                        <a data-bs-toggle="collapse" href="#transaksiMenu"
                            class="{{ request()->routeIs('penjualan.*', 'pembelian.*', 'return.*', 'return_supplier.*') ? '' : 'collapsed' }}"
                            aria-expanded="{{ request()->routeIs('penjualan.*', 'pembelian.*', 'return.*', 'return_supplier.*') ? 'true' : 'false' }}">
                            <i class="fas fa-coins"></i>
                            <p>Transaksi</p>
                            <span class="caret"></span>
                        </a>

                        <div class="collapse {{ request()->routeIs('penjualan.*', 'pembelian.*', 'return.*', 'return_supplier.*') ? 'show' : '' }}"
                            id="transaksiMenu">
                            <ul class="nav nav-collapse">
                                <li class="{{ request()->routeIs('penjualan.*') ? 'active' : '' }}">
                                    <a href="{{ route('penjualan.create') }}">
                                        <span class="sub-item">Penjualan</span>
                                    </a>
                                </li>

                                <li class="{{ request()->routeIs('pembelian.*') ? 'active' : '' }}">
                                    <a href="{{ route('pembelian.create') }}">
                                        <span class="sub-item">Pembelian</span>
                                    </a>
                                </li>

                                <li class="{{ request()->routeIs('return.*') ? 'active' : '' }}">
                                    <a href="{{ route('return.create') }}">
                                        <span class="sub-item">Return Customer</span>
                                    </a>
                                </li>

                                <li class="{{ request()->routeIs('return_supplier.*') ? 'active' : '' }}">
                                    <a href="{{ route('return_supplier.create') }}">
                                        <span class="sub-item">Return Supplier</span>
                                    </a>
                                </li>
                                <li class="{{ request()->routeIs('biaya-lainnya.*') ? 'active' : '' }}">
                                    <a href="{{ route('biaya-lainnya.create') }}">
                                        <span class="sub-item">Biaya Lainnya</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endif

                {{-- ================= LAPORAN ================= --}}

                @if (hasRole(['admin', 'kasir', 'spv']))
                    <li
                        class="nav-item submenu {{ request()->is(
                            'laporan/penjualan*',
                            'laporan-pendapatan*',
                            'laporan/pembelian*',
                            'laporan-mutasi-stok*',
                            'laporan-laba-rugi*',
                            'laporan_harian_kasir*',
                        )
                            ? 'active'
                            : '' }}">

                        <a data-bs-toggle="collapse" href="#laporanMenu"
                            class="{{ request()->is(
                                'laporan/penjualan*',
                                'laporan-pendapatan*',
                                'laporan/pembelian*',
                                'laporan-mutasi-stok*',
                                'laporan-laba-rugi*',
                                'laporan_harian_kasir*',
                            )
                                ? ''
                                : 'collapsed' }}"
                            aria-expanded="{{ request()->is(
                                'laporan/penjualan*',
                                'laporan-pendapatan*',
                                'laporan/pembelian*',
                                'laporan-mutasi-stok*',
                                'laporan-laba-rugi*',
                                'laporan_harian_kasir*',
                            )
                                ? 'true'
                                : 'false' }}">

                            <i class="fas fa-file-invoice"></i>
                            <p>Laporan</p>
                            <span class="caret"></span>
                        </a>

                        <div class="collapse {{ request()->is(
                            'laporan/penjualan*',
                            'laporan-pendapatan*',
                            'laporan/pembelian*',
                            'laporan-mutasi-stok*',
                            'laporan-laba-rugi*',
                            'laporan_harian_kasir*',
                        )
                            ? 'show'
                            : '' }}"
                            id="laporanMenu">

                            <ul class="nav nav-collapse">

                                {{-- ================= ADMIN ONLY ================= --}}
                                @if (hasRole(['admin']))
                                    <li class="{{ request()->is('laporan/penjualan*') ? 'active' : '' }}">
                                        <a href="/laporan/penjualan">
                                            <span class="sub-item">Laporan Penjualan</span>
                                        </a>
                                    </li>

                                    <li class="{{ request()->is('laporan-pendapatan*') ? 'active' : '' }}">
                                        <a href="/laporan-pendapatan">
                                            <span class="sub-item">Laporan Pendapatan</span>
                                        </a>
                                    </li>

                                    <li class="{{ request()->is('laporan/pembelian*') ? 'active' : '' }}">
                                        <a href="{{ route('laporan.pembelian.index') }}">
                                            <span class="sub-item">Laporan Pembelian</span>
                                        </a>
                                    </li>

                                    <li class="{{ request()->is('laporan-mutasi-stok*') ? 'active' : '' }}">
                                        <a href="{{ route('laporan-mutasi-stok.index') }}">
                                            <span class="sub-item">Laporan Mutasi Stok</span>
                                        </a>
                                    </li>

                                    <li class="{{ request()->is('laporan-laba-rugi*') ? 'active' : '' }}">
                                        <a href="/laporan-laba-rugi">
                                            <span class="sub-item">Laporan Laba Rugi</span>
                                        </a>
                                    </li>
                                @endif

                                {{-- ================= KASIR & SPV ONLY ================= --}}
                                @if (hasRole(['kasir', 'spv']))
                                    <li class="{{ request()->routeIs('laporan_harian_kasir.*') ? 'active' : '' }}">
                                        <a href="{{ route('laporan_harian_kasir.index') }}">
                                            <span class="sub-item">Laporan Harian Kasir</span>
                                        </a>
                                    </li>
                                @endif

                            </ul>
                        </div>
                    </li>
                @endif



                {{-- ================= STOK & INVENTORI ================= --}}

                @if (hasRole(['admin', 'spv']))
                    <li
                        class="nav-item submenu {{ request()->is('stok*', 'pengelolaan_modal*') || request()->routeIs('stok.*', 'pengelolaan_modal.*')
                            ? 'active'
                            : '' }}">

                        <a data-bs-toggle="collapse" href="#stokInventoriMenu"
                            class="{{ request()->is('stok*', 'pengelolaan_modal*') || request()->routeIs('stok.*', 'pengelolaan_modal.*')
                                ? ''
                                : 'collapsed' }}"
                            aria-expanded="{{ request()->is('stok*', 'pengelolaan_modal*') || request()->routeIs('stok.*', 'pengelolaan_modal.*')
                                ? 'true'
                                : 'false' }}">

                            <i class="fas fa-warehouse"></i>
                            <p>Stok & Inventori</p>
                            <span class="caret"></span>
                        </a>

                        <div class="collapse {{ request()->is('stok*', 'pengelolaan_modal*') || request()->routeIs('stok.*', 'pengelolaan_modal.*')
                            ? 'show'
                            : '' }}"
                            id="stokInventoriMenu">

                            <ul class="nav nav-collapse">

                                {{-- STOK BARANG (ADMIN & SPV) --}}
                                <li
                                    class="{{ request()->is('stok*') || request()->routeIs('stok.*') ? 'active' : '' }}">
                                    <a href="{{ route('stok.index') }}">
                                        <span class="sub-item">Stok Barang</span>
                                    </a>
                                </li>

                                {{-- MODAL (ADMIN SAJA) --}}
                                @if (hasRole(['admin']))
                                    <li
                                        class="{{ request()->is('pengelolaan_modal*') || request()->routeIs('pengelolaan_modal.*') ? 'active' : '' }}">
                                        <a href="/pengelolaan_modal">
                                            <span class="sub-item">Modal</span>
                                        </a>
                                    </li>
                                @endif

                            </ul>
                        </div>
                    </li>
                @endif


                {{-- ================= PENCATATAN (ADMIN & SPV) ================= --}}

                @if (hasRole(['admin', 'kasir', 'spv']))
                    <li
                        class="nav-item submenu {{ request()->routeIs(['tamu_sales.*', 'permintaan_konsumens.*', 'pengembangan_usaha.*', 'info-rokok.*', 'catatan_kehadiran.*', 'kritik-saran.*']) ? 'active' : '' }}">
                        <a data-bs-toggle="collapse"
                            href="#pencatatanMenu"class="{{ request()->routeIs(['tamu_sales.*', 'permintaan_konsumens.*', 'pengembangan_usaha.*', 'info-rokok.*', 'catatan_kehadiran.*', 'kritik-saran.*']) ? '' : 'collapsed' }}"
                            aria-expanded="{{ request()->routeIs(['tamu_sales.*', 'permintaan_konsumens.*', 'pengembangan_usaha.*', 'info-rokok.*', 'catatan_kehadiran.*', 'kritik-saran.*']) ? 'true' : 'false' }}">
                            <i class="fas fa-clipboard-list"></i>
                            <p>Pencatatan</p>
                            <span class="caret"></span>
                        </a>

                        <div class="collapse {{ request()->routeIs(['tamu_sales.*', 'permintaan_konsumens.*', 'pengembangan_usaha.*', 'info-rokok.*', 'catatan_kehadiran.*', 'kritik-saran.*']) ? 'show' : '' }}"
                            id="pencatatanMenu">
                            <ul class="nav nav-collapse">
                                @if (hasRole(['admin', 'kasir']))
                                    <li class="{{ request()->routeIs('tamu_sales.*') ? 'active' : '' }}">
                                        <a href="{{ route('tamu_sales.index') }}">
                                            <span class="sub-item">Tamu Sales</span>
                                        </a>
                                    </li>
                                @endif

                                @if (hasRole(['admin', 'kasir']))
                                    <li class="{{ request()->routeIs('permintaan_konsumens.*') ? 'active' : '' }}">
                                        <a href="{{ route('permintaan_konsumens.index') }}">
                                            <span class="sub-item">Permintaan Konsumen</span>
                                        </a>
                                    </li>
                                @endif

                                @if (hasRole(['spv']))
                                    <li class="{{ request()->routeIs('selisih_uang_kasir.*') ? 'active' : '' }}">
                                        <a href="{{ route('selisih_uang_kasir.index') }}">
                                            <span class="sub-item">Selisih Uang Kasir</span>
                                        </a>
                                    </li>
                                @endif

                                @if (hasRole(['admin']))
                                    <li class="{{ request()->routeIs('pengembangan_usaha.*') ? 'active' : '' }}">
                                        <a href="{{ route('pengembangan_usaha.index') }}">
                                            <span class="sub-item">Catatan Pengembangan</span>
                                        </a>
                                    </li>

                                    <li class="{{ request()->routeIs('info-rokok.*') ? 'active' : '' }}">
                                        <a href="{{ route('info-rokok.index') }}">
                                            <span class="sub-item">Info Rokok</span>
                                        </a>
                                    </li>
                                @endif

                                @if (hasRole(['admin', 'kasir', 'spv']))
                                    <li
                                        class="nav-item {{ request()->routeIs('catatan_kehadiran.*') ? 'active' : '' }}">
                                        <a href="{{ route('catatan_kehadiran.index') }}">
                                            <span class="sub-item">Catatan Kehadiran</span>
                                        </a>
                                    </li>
                                @endif

                                @if (hasRole(['admin', 'kasir']))
                                    <li class="{{ request()->routeIs('kritik-saran.*') ? 'active' : '' }}">
                                        <a href="{{ route('kritik-saran.index') }}">
                                            <span class="sub-item">Kritik & Saran</span>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </li>
                @endif

                @if (hasRole(['kasir']))
                    <li class="nav-item {{ request()->routeIs('stok_opname.kasir.*') ? 'active' : '' }}">
                        <a href="{{ route('stok_opname.kasir.index') }}">
                            <i class="fas fa-clipboard-check"></i>
                            <p>Stok Opname (SO)</p>
                        </a>
                    </li>
                @endif

                @if (hasRole(['admin', 'spv']))
                    <li class="nav-item {{ request()->routeIs('stok_opname.admin.*') ? 'active' : '' }}">
                        <a href="{{ route('stok_opname.admin.index') }}">
                            <i class="fas fa-clipboard-check"></i>
                            <p>Stok Opname (SO)</p>
                        </a>
                    </li>
                @endif


                @if (hasRole(['admin']))
                    <li class="nav-item {{ request()->routeIs('buku-kas.*') ? 'active' : '' }}">
                        <a href="{{ route('buku-kas.index') }}"><i class="fas fa-book-open"></i>
                            <p>Buku Kas</p>
                        </a>
                    </li>
                @endif



                @if (hasRole('admin'))
                    <li class="nav-section">
                        <h4 class="text-section">Lainnya</h4>
                    </li>

                    <li class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <a href="/users"><i class="fas fa-user"></i>
                            <p>User</p>
                        </a>
                    </li>

                    <li class="nav-item {{ request()->routeIs('setting.*') ? 'active' : '' }}">
                        <a href="{{ route('setting.index') }}"><i class="fas fa-cog"></i>
                            <p>Setting</p>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('logactivities.*') ? 'active' : '' }}">
                        <a href="/log-activity"><i class="fas fa-user"></i>
                            <p>Log Activities</p>
                        </a>
                    </li>
                @endif
                @if (hasRole('kasir'))
                    <li class="nav-item {{ request()->routeIs('backup.*') ? 'active' : '' }}">
                        <a href="/backup" target="_blank" rel="noopener noreferrer">
                            <i class="fas fa-database"></i>
                            <p>Backup</p>
                        </a>
                    </li>
                @endif

            </ul>

        </div>
    </div>
</div>
