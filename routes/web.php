<?php

use App\Http\Controllers\BackupController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PengembanganUsahaController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TamuSalesController;
use App\Http\Controllers\KategoriPenjualanController;
use App\Http\Controllers\SuplierController;
use App\Http\Controllers\BukuKasController;
use App\Http\Controllers\KasKeluarController;
use App\Http\Controllers\KasMasukController;
use App\Http\Controllers\DetailUserController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BiayaLainnyaController;
use App\Http\Controllers\DataMemberController;
use App\Http\Controllers\KategoriBarangController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\CicilanController;
use App\Http\Controllers\CicilanPenjualanController;
use App\Http\Controllers\CttKehadiranController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataTransPenjualanController;
use App\Http\Controllers\InfoRokokController;
use App\Http\Controllers\DataPembelianController;
use App\Http\Controllers\DataReturnCustomerController;
use App\Http\Controllers\DataReturnSupplierController;
use App\Http\Controllers\DetailPenjualanController;
use App\Http\Controllers\KritikSaranController;
use App\Http\Controllers\KtgPembayaranController;
use App\Http\Controllers\LaporanHarianKasirController;
use App\Http\Controllers\LaporanLabaRugiController;
use App\Http\Controllers\LaporanMutasiStokController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\PermintaanKonsumenController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\PengelolaanModalController;
use App\Http\Controllers\ReturnCustomerController;
use App\Http\Controllers\ReturnSupplierController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PendapatanController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\Select2Controller;
use App\Http\Controllers\TempDetailPenjualanController;
use App\Http\Controllers\LaporanPembelianController;
use App\Http\Controllers\LaporanPenjualanController;
use App\Http\Controllers\LogActivityController;
use App\Http\Controllers\LogStokController;
use App\Http\Controllers\StokOpnameAdminController;
use App\Http\Controllers\StokOpnameKasirController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NotifikasiController;


// ==================== PUBLIC ROUTES ====================
Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Tamu Sales Form - Public access
Route::get('/tamu-sales-form', [TamuSalesController::class, 'showForm'])
    ->name('tamu_sales.form');
Route::post('/tamu-sales-form', [TamuSalesController::class, 'submitForm'])
    ->name('tamu_sales.form.submit');

// ==================== AUTHENTICATED ROUTES ====================
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Template Routes (for testing/development)
    Route::get('/form', function () {
        return view('template');
    });
    Route::get('/table', function () {
        return view('table');
    });
    Route::get('/button', function () {
        return view('button');
    });
});

// ==================== ADMIN ONLY ROUTES ====================
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', fn () => 'Admin only');

    // Users & Detail Users
    Route::resource('detail_users', DetailUserController::class);
    Route::resource('users', UserController::class);
    Route::view('/templates', 'template')->name('detail_users.template');

    // Barang - admin akses
    Route::get('barang/{barang}/edit', [BarangController::class, 'edit'])->name('barang.edit');
    Route::put('barang/{barang}', [BarangController::class, 'update'])->name('barang.update');
    Route::delete('barang/{barang}', [BarangController::class, 'destroy'])->name('barang.destroy');

    // Kategori Pembayaran
    Route::resource('ktg-pembayaran', KtgPembayaranController::class);

    // Pengelolaan Modal
    Route::resource('pengelolaan_modal', PengelolaanModalController::class)->only(['index', 'edit', 'update', 'destroy']);
    Route::get('pengelolaan-modal/get-user-list', [PengelolaanModalController::class, 'getUserList'])
        ->name('pengelolaan_modal.get-user-list');

    // Pengembangan Usaha
    Route::resource('pengembangan_usaha', PengembanganUsahaController::class);

    // Informasi Rokok - Admin only
    Route::get('/informasi-rokok', [InfoRokokController::class, 'index'])->name('info-rokok.index');
    Route::get('/info-rokok/export-excel', [InfoRokokController::class, 'exportExcel'])->name('info-rokok.excel');
    Route::get('/info-rokok/cetak-pdf', [InfoRokokController::class, 'print'])->name('info-rokok.print');

    // Setting - Admin only
    Route::get('/setting', [SettingController::class, 'index'])->name('setting.index');
    Route::post('/setting', [SettingController::class, 'store'])->name('setting.store');

    // Buku Kas Routes - Admin only
    Route::get('/buku-kas', [BukuKasController::class, 'index'])->name('buku-kas.index');
    Route::get('/buku-kas/cetak', [BukuKasController::class, 'cetak'])->name('buku-kas.cetak');

    // Kas Masuk
    Route::get('/buku-kas/masuk/create', [KasMasukController::class, 'create'])->name('kas-masuk.create');
    Route::post('/buku-kas/masuk/store', [KasMasukController::class, 'store'])->name('kas-masuk.store');
    Route::get('/buku-kas/masuk/edit/{id}', [KasMasukController::class, 'edit'])->name('kas-masuk.edit');
    Route::put('/buku-kas/masuk/update/{id}', [KasMasukController::class, 'update'])->name('kas-masuk.update');
    Route::delete('/buku-kas/masuk/destroy/{id}', [KasMasukController::class, 'destroy'])->name('kas-masuk.delete');

    // Kas Keluar
    Route::get('/buku-kas/keluar/create', [KasKeluarController::class, 'create'])->name('kas-keluar.create');
    Route::post('/buku-kas/keluar/store', [KasKeluarController::class, 'store'])->name('kas-keluar.store');
    Route::get('/buku-kas/keluar/edit/{id}', [KasKeluarController::class, 'edit'])->name('kas-keluar.edit');
    Route::put('/buku-kas/keluar/update/{id}', [KasKeluarController::class, 'update'])->name('kas-keluar.update');
    Route::delete('/buku-kas/keluar/destroy/{id}', [KasKeluarController::class, 'destroy'])->name('kas-keluar.delete');

    // Laporan Pendapatan
    Route::get('/laporan-pendapatan', [PendapatanController::class, 'index'])->name('pendapatan.index');
    Route::get('laporan-pendapatan/cetak', [PendapatanController::class, 'cetak'])->name('pendapatan.cetak');

    // Backup - Admin only
    // Route untuk backup bisa ditambahkan di sini

    // Log Activity - Admin only
    // Route untuk log activity bisa ditambahkan di sini
});

// ==================== KASIR ONLY ROUTES ====================
Route::middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/kasir', fn () => 'Kasir only');

    // Pengelolaan Modal - Kasir create
    Route::get('/kasir/modal/create', [PengelolaanModalController::class, 'kasirCreate'])
        ->name('pengelolaan_modal.kasir_create');
    Route::post('/kasir/modal/store', [PengelolaanModalController::class, 'kasirStore'])
        ->name('pengelolaan_modal.kasir_store');

    // Stok Opname - Kasir access (berbeda dengan stok opname admin)
    // Implementasi khusus untuk kasir bisa ditambahkan

    // Laporan Harian Kasir
    // Route untuk laporan harian kasir bisa ditambahkan di sini

    // Backup - Kasir access
    // Route untuk backup kasir bisa ditambahkan di sini
});

// ==================== SPV ONLY ROUTES ====================
Route::middleware(['auth', 'role:spv'])->group(function () {

    // Stok Opname - SPV access (sama dengan kasir)
    // Implementasi khusus untuk SPV

    // Laporan Pembelian - SPV only
    // Route untuk laporan pembelian bisa ditambahkan di sini

    // Laporan Per Karyawan - SPV only
    // Route untuk laporan per karyawan bisa ditambahkan di sini

    // Laporan Harian Kasir - SPV access
    // Route untuk laporan harian kasir (SPV view) bisa ditambahkan di sini

    // Selisih Uang Kasir - SPV only
    // Route untuk selisih uang kasir bisa ditambahkan di sini
});

// ==================== ADMIN & KASIR ROUTES ====================
Route::middleware(['auth', 'role:admin,kasir'])->group(function () {

    Route::get('barang/kategori-barang', [Select2Controller::class, 'kategoriBarangSelect2'])
        ->name('barang.kategori-barang');
    Route::get('barang/kategori-penjualan', [Select2Controller::class, 'kategoriPenjualanSelect2'])
        ->name('barang.kategori-penjualan');
    Route::get('barang/satuan', [Select2Controller::class, 'satuanSelect2'])
        ->name('barang.satuan');
    Route::get('barang/export-excel', [BarangController::class, 'exportExcel'])
        ->name('barang.export-excel');
    Route::get('barang/create', [BarangController::class, 'create'])
        ->name('barang.create');
    Route::post('barang', [BarangController::class, 'store'])->name('barang.store');
    Route::post('/barang/import', [BarangController::class, 'import'])->name('barang.import');

    // Kategori Barang
    Route::resource('kategori-barang', KategoriBarangController::class);

    // Satuan
    Route::resource('satuan', SatuanController::class);

    // Kategori Penjualan
    Route::resource('kategori-penjualan', KategoriPenjualanController::class);

    // Permintaan Konsumen
    Route::resource('permintaan_konsumens', PermintaanKonsumenController::class);

    // Biaya Lainnya
    Route::resource('biaya-lainnya', BiayaLainnyaController::class);

    // Kritik dan Saran
    Route::resource('kritik-saran', KritikSaranController::class);

    // Tamu Sales
    Route::resource('tamu_sales', TamuSalesController::class);

    // Transaksi Penjualan
    Route::get('/penjualan/{id}/cicilan', [CicilanPenjualanController::class, 'index'])->name('penjualan.cicilan.index');
    Route::post('/penjualan/{id}/cicilan', [CicilanPenjualanController::class, 'store'])->name('penjualan.cicilan.store');

    Route::resource('data-penjualan', DataTransPenjualanController::class);
    Route::delete('/detail-penjualan/{id}', [DetailPenjualanController::class, 'destroy'])->name('detail-penjualan.destroy');

    Route::get('/penjualan/{id_penjualan}/print', [PenjualanController::class, 'print'])
    ->name('penjualan.print');
    Route::resource('penjualan', PenjualanController::class)->except(['show','edit','update','destroy']);

    // Transaksi Pembelian
    Route::prefix('pembelian')->name('pembelian.')->group(function () {
        Route::get('/data-pembelian', [DataPembelianController::class, 'index'])->name('index');
        Route::get('/create', [PembelianController::class, 'create'])->name('create');
        Route::post('/cart/add', [PembelianController::class, 'cartAdd'])->name('cart.add');
        Route::post('/cart/remove', [PembelianController::class, 'cartRemove'])->name('cart.remove');
        Route::post('/cart/clear', [PembelianController::class, 'cartClear'])->name('cart.clear');
        Route::post('/store', [PembelianController::class, 'store'])->name('store');
        Route::get('/{id}', [PembelianController::class, 'show'])->name('show');
        Route::post('/session/supplier', [PembelianController::class, 'setSupplierSession'])
            ->name('session.supplier');
    });

    Route::get('/data-pembelian', [DataPembelianController::class, 'index'])->name('index');
    Route::get('/detail-pembelian/{id}', [DataPembelianController::class, 'detail'])->name('pembelian.detail');
    Route::delete('/pembelian/{id}', [DataPembelianController::class, 'destroy'])->name('pembelian.destroy');
    Route::get('/detail-pembayaran/{id}', [DataPembelianController::class, 'detailPembayaran'])->name('pembayaran.detail');
    Route::resource('pembelian.cicilan', CicilanController::class)->only(['create', 'store', 'destroy']);

    // Transaksi Return Supplier
    Route::prefix('return-supplier')->name('return_supplier.')->group(function () {
        Route::get('/', [ReturnSupplierController::class, 'index'])->name('index');
        Route::get('/create', [ReturnSupplierController::class, 'create'])->name('create');
        Route::get('/pembelian/search', [ReturnSupplierController::class, 'searchPembelian'])->name('pembelian.search');
        Route::get('/pembelian/info', [ReturnSupplierController::class, 'pembelianInfo'])->name('pembelian.info');
        Route::get('/pembelian/by-nota', [ReturnSupplierController::class, 'getPembelianByNota'])->name('pembelian.by_nota');
        Route::get('/pembelian/barang', [ReturnSupplierController::class, 'listBarangByPembelian'])->name('pembelian.barang');
        Route::get('/barang/search', [ReturnSupplierController::class, 'searchBarangByPembelian'])->name('barang.search');
        Route::post('/cart/add', [ReturnSupplierController::class, 'cartAdd'])->name('cart.add');
        Route::post('/cart/remove', [ReturnSupplierController::class, 'cartRemove'])->name('cart.remove');
        Route::post('/cart/clear', [ReturnSupplierController::class, 'cartClear'])->name('cart.clear');
        Route::post('/store', [ReturnSupplierController::class, 'store'])->name('store');
        Route::post('/cancel', [ReturnSupplierController::class, 'cancel'])->name('cancel');
        Route::get('/supplier/search', [ReturnSupplierController::class, 'searchSupplier'])->name('supplier.search');
        Route::get('/{id}', [ReturnSupplierController::class, 'show'])->whereNumber('id')->name('show');
    });

    Route::prefix('data-return-supplier')->name('data_return_supplier.')->group(function () {
        Route::get('/', [DataReturnSupplierController::class, 'index'])->name('index');
        Route::get('/{id}', [DataReturnSupplierController::class, 'show'])->name('show');
        Route::delete('/{id}', [DataReturnSupplierController::class, 'destroy'])->name('destroy');
        Route::get('/print', [DataReturnSupplierController::class, 'print'])->name('print');
    });

    // Transaksi Return Customer
    Route::get('/return', [ReturnCustomerController::class, 'create'])->name('return.create');
    Route::post('/return/get-barang', [ReturnCustomerController::class, 'getBarang'])->name('return.getBarang');
    Route::post('/return/add-item', [ReturnCustomerController::class, 'addItem'])->name('return.addItem');
    Route::get('/return/remove-item/{index}', [ReturnCustomerController::class, 'removeItem'])->name('return.removeItem');
    Route::get('/return/clear-items', [ReturnCustomerController::class, 'clearItems'])->name('return.clearItems');
    Route::post('/return/store', [ReturnCustomerController::class, 'store'])->name('return.store');
    Route::get('/return/search-barang', [ReturnCustomerController::class, 'searchBarang'])->name('return.searchBarang');
    Route::get('/return/search-nota', [ReturnCustomerController::class, 'searchNota'])->name('return.searchNota');
    Route::post('/return/set-penjualan', [ReturnCustomerController::class, 'setPenjualan'])->name('return.setPenjualan');
    Route::get('/return/search-barang-penjualan', [ReturnCustomerController::class, 'searchBarangFromPenjualan'])->name('return.searchBarangFromPenjualan');
    Route::post('/return/get-barang-penjualan', [ReturnCustomerController::class, 'getBarangFromPenjualan'])->name('return.getBarangFromPenjualan');
    Route::resource('data_return_customer', DataReturnCustomerController::class);
    Route::get('/data-return-customer/print', [DataReturnCustomerController::class, 'print'])->name('data_return_customer.print');

    // Ajax Routes for Barang
    Route::get('/ajax/barang/lookup', [PembelianController::class, 'ajaxBarangLookup'])
        ->name('ajax.barang.lookup');
    Route::get('/ajax/barang/search', [PembelianController::class, 'ajaxBarangSearch'])
        ->name('ajax.barang.search');

    // Temp Detail Penjualan Routes
    Route::prefix('temp-detail-penjualan')->group(function () {
        Route::post('/add-item', [TempDetailPenjualanController::class, 'addItem'])
            ->name('temp-detail-penjualan.addItem');

        Route::post('/remove-item', [TempDetailPenjualanController::class, 'removeItem'])
            ->name('temp-detail-penjualan.removeItem');

        Route::post('/clear', [TempDetailPenjualanController::class, 'clear'])
            ->name('temp-detail-penjualan.clear');

        Route::get('/items', [TempDetailPenjualanController::class, 'items'])
            ->name('temp-detail-penjualan.items');

        Route::post('/nota', [PenjualanController::class, 'previewNota'])
        ->name('trigger-nota');
})->middleware('auth');
        Route::get('/select2/barang-kode', [Select2Controller::class, 'byKode'])->name('select2.barang.kode');
        Route::get('/select2/barang-nama', [Select2Controller::class, 'byNama'])->name('select2.barang.nama');
Route::get('/select2/member', [Select2Controller::class, 'member'])->name('select2.member');
Route::get('/select2/pembayaran', [Select2Controller::class, 'pembayaran'])->name('select2.pembayaran');

    Route::middleware(['auth'])->group(function () {
        Route::get('/laporan/pembelian', [LaporanPembelianController::class, 'index'])->name('laporan.pembelian.index');
        Route::get('/laporan/pembelian/detail', [LaporanPembelianController::class, 'detail'])->name('laporan.pembelian.detail');
        Route::post('/laporan/pembelian/validasi', [LaporanPembelianController::class, 'updateValidasi'])->name('laporan.pembelian.validasi');
        Route::get('/laporan/pembelian/pdf', [LaporanPembelianController::class, 'pdf'])->name('laporan.pembelian.pdf');
        Route::get('/laporan/penjualan', [LaporanPenjualanController::class, 'index'])->name('laporan.penjualan.index');
        Route::get('/laporan-penjualan/pdf', [LaporanPenjualanController::class, 'cetakPdf'])->name('laporan.penjualan.pdf');

        Route::get('/laporan-mutasi-stok', [LaporanMutasiStokController::class, 'index'])
             ->name('laporan-mutasi-stok.index');
        Route::get('/laporan-mutasi-stok/cetak-pdf', [LaporanMutasiStokController::class, 'cetakPdf'])
             ->name('laporan-mutasi-stok.cetak-pdf');
    });
});


    // ==================== ADMIN, KASIR & SPV ROUTES ====================
    Route::middleware(['auth', 'role:admin,kasir,spv'])->group(function () {

        // Barang
        Route::get('barang', [BarangController::class, 'index'])->name('barang.index');
        Route::get('barang/{barang}', [BarangController::class, 'show'])->name('barang.show');

        // Stok
        Route::resource('stok', StokController::class)->except(['create', 'store', 'show', 'edit', 'update', 'destroy']);

        // Supplier
        Route::resource('supplier', SuplierController::class);

        // Member
        Route::get('data-member/export', [DataMemberController::class, 'export'])
            ->name('data-member.export');
        Route::resource('data-member', DataMemberController::class)->except(['show']);
        // Route untuk send pesan bisa ditambahkan di sini

        Route::get('/select2/kasir', [Select2Controller::class, 'kasir'])->name('select2.kasir');

        Route::prefix('catatan-kehadiran')->name('catatan_kehadiran.')->group(function () {
            Route::get('/', [CttKehadiranController::class, 'index'])->name('index');

            // create HARUS di atas /{id}
            Route::get('/create', [CttKehadiranController::class, 'create'])->name('create');
            Route::post('/', [CttKehadiranController::class, 'store'])->name('store');

            Route::get('/{id}', [CttKehadiranController::class, 'show'])->name('show');
            Route::delete('/{id}', [CttKehadiranController::class, 'destroy'])->name('destroy');
        });

        //STOK OPNAME
        Route::get('/select2/barang', [Select2Controller::class, 'barang'])->name('select2.barang');
        // KASIR
        Route::middleware(['role:kasir'])->prefix('stok-opname')->name('stok_opname.kasir.')->group(function () {
            Route::get('/', [StokOpnameKasirController::class, 'index'])->name('index');
            Route::get('/datatable', [StokOpnameKasirController::class, 'datatable'])->name('datatable');

            Route::get('/{id_barang}/create', [StokOpnameKasirController::class, 'create'])->name('create');
            Route::post('/{id_barang}', [StokOpnameKasirController::class, 'store'])->name('store');
        });

        // ADMIN / SPV
        Route::middleware(['role:admin,spv'])->prefix('stok-opname-admin')
        ->name('stok_opname.admin.')->group(function () {
            Route::get('/', [StokOpnameAdminController::class, 'index'])->name('index');
            Route::get('/datatable', [StokOpnameAdminController::class, 'datatable'])->name('datatable');
            Route::get('/tanggal/{tanggal}/user/{id_user}', [StokOpnameAdminController::class, 'showTanggalUser'])
                ->name('show_tanggal_user');
            Route::get('/{id}', [StokOpnameAdminController::class, 'show'])->name('show');
            // Route::post('/{id}/approve', [StokOpnameAdminController::class, 'approve'])->name('approve');
            // Route::post('/{id}/reject', [StokOpnameAdminController::class, 'reject'])->name('reject');
            Route::delete('/detail/{id_detail}', [StokOpnameAdminController::class, 'destroyDetail'])->name('detail.destroy');
        });
});


// laporan laba rugi
Route::get('/laporan-laba-rugi', [LaporanLabaRugiController::class, 'index'])->name('laba_rugi.index');
Route::get('laporan-laba-rugi/cetak', [LaporanLabaRugiController::class, 'cetak'])->name('laba_rugi.cetak');
Route::get('/log-activity', [LogActivityController::class, 'index']) ->name('logactivity.index');

Route::get('/laporan-harian-kasir', [LaporanHarianKasirController::class, 'index'])
    ->name('laporan_harian_kasir.index');

Route::post('/laporan-harian-kasir', [LaporanHarianKasirController::class, 'store'])
    ->name('laporan_harian_kasir.store');

Route::get('/laporan-harian-kasir/get-data', [LaporanHarianKasirController::class, 'getDataByDate'])
    ->name('laporan_harian_kasir.get-data');

Route::post('/laporan-harian-kasir/{id}/penyesuaian', [LaporanHarianKasirController::class, 'penyesuaian'])
    ->name('laporan_harian_kasir.penyesuaian');

Route::post(
    '/laporan-harian-kasir/{idLaporan}/penyesuaian',
    [LaporanHarianKasirController::class, 'penyesuaian']
)->name('laporan_harian_kasir.penyesuaian');

// notif
Route::get('/notif/low-stock/count', [NotifikasiController::class, 'countLowStock']);
Route::get('/notif/low-stock/list',  [NotifikasiController::class, 'listLowStock']);

Route::get('/backup', [BackupController::class, 'index'])->name('backup.index');
Route::post('/backup/process', [BackupController::class, 'backup'])->name('backup.process');

