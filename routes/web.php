<?php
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
use App\Http\Controllers\DataTransPenjualanController;
use App\Http\Controllers\InfoRokokController;
use App\Http\Controllers\DataPembelianController;
use App\Http\Controllers\DataReturnCustomerController;
use App\Http\Controllers\DataReturnSupplierController;
use App\Http\Controllers\KtgPembayaranController;
use App\Http\Controllers\StokController;

use App\Http\Controllers\PermintaanKonsumenController;

use App\Http\Controllers\SatuanController;
use App\Http\Controllers\PengelolaanModalController;
use App\Http\Controllers\ReturnCustomerController;
use App\Http\Controllers\ReturnSupplierController;

use App\Http\Controllers\PembelianController;


use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\TempDetailPenjualanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');


Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::resource('tamu_sales', TamuSalesController::class);

Route::get('/tamu-sales-form', [TamuSalesController::class, 'showForm'])
    ->name('tamu_sales.form');

Route::post('/tamu-sales-form', [TamuSalesController::class, 'submitForm'])
    ->name('tamu_sales.form.submit');

Route::resource('pengembangan_usaha', PengembanganUsahaController::class);
Route::resource('kategori-penjualan', KategoriPenjualanController::class);

Route::get('/form',function () {
    return view('template');
});
Route::get('/table', function () {
    return view('table');
});

Route::get('/button', function () {
    return view('button');
});

Route::resource('kategori-barang',KategoriBarangController::class);

Route::resource('satuan', SatuanController::class);

Route::resource('supplier', SuplierController::class);

// Buku Kas Route
Route::get('/buku-kas', [BukuKasController::class, 'index'])->name('buku-kas.index');
Route::get('/buku-kas/cetak', [BukuKasController::class, 'cetak'])->name('buku-kas.cetak');
    // masuk
    Route::get('/buku-kas/masuk/create', [KasMasukController::class, 'create'])->name('kas-masuk.create');
    Route::post('/buku-kas/masuk/store', [KasMasukController::class, 'store'])->name('kas-masuk.store');
    Route::get('/buku-kas/masuk/edit/{id}', [KasMasukController::class, 'edit'])->name('kas-masuk.edit');
    Route::put('/buku-kas/masuk/update/{id}', [KasMasukController::class, 'update'])->name('kas-masuk.update');
    Route::delete('/buku-kas/masuk/destroy/{id}', [KasMasukController::class, 'destroy'])->name('kas-masuk.delete');

    // keluar
    Route::get('/buku-kas/keluar/create', [KasKeluarController::class, 'create'])->name('kas-keluar.create');
    Route::post('/buku-kas/keluar/store', [KasKeluarController::class, 'store'])->name('kas-keluar.store');
    Route::get('/buku-kas/keluar/edit/{id}', [KasKeluarController::class, 'edit'])->name('kas-keluar.edit');
    Route::put('/buku-kas/keluar/update/{id}', [KasKeluarController::class, 'update'])->name('kas-keluar.update');
    Route::delete('/buku-kas/keluar/destroy/{id}', [KasKeluarController::class, 'destroy'])->name('kas-keluar.delete');

Route::resource('detail_users', DetailUserController::class);
Route::resource('users', UserController::class);

// Route::view('/detail_users', 'view.user_details.index')->name('detail_users.index');

Route::view('/templates', 'template')->name('detail_users.template');

Route::resource('biaya-lainnya', BiayaLainnyaController::class);

Route::get('data-member/export', [DataMemberController::class, 'export'])
    ->name('data-member.export');
Route::resource('data-member', DataMemberController::class)->except(['show']);
Route::get('/setting', [SettingController::class, 'index'])->name('setting.index');
Route::post('/setting', [SettingController::class, 'store'])->name('setting.store');

Route::resource('permintaan_konsumens', PermintaanKonsumenController::class);

// Barang Routes
Route::get('barang/kategori-barang', [BarangController::class, 'kategoriBarangSelect2'])
    ->name('barang.kategori-barang');

Route::get('barang/kategori-penjualan', [BarangController::class, 'kategoriPenjualanSelect2'])
    ->name('barang.kategori-penjualan');

Route::get('barang/satuan', [BarangController::class, 'satuanSelect2'])
    ->name('barang.satuan');
Route::get('barang/export-excel', [BarangController::class, 'exportExcel'])
    ->name('barang.export-excel');
Route::post('/barang/import', [BarangController::class, 'import'])->name('barang.import');
Route::resource('barang',BarangController::class);
// End of Barang Routes

// Stok routes
Route::resource('stok',StokController::class)->except(['create','store','show','edit','update','destroy']);

Route::resource('pengelolaan_modal', PengelolaanModalController::class);
Route::get('pengelolaan-modal/get-user-list', [PengelolaanModalController::class, 'getUserList'])
    ->name('pengelolaan_modal.get-user-list');


Route::get('/kasir/modal/create', [PengelolaanModalController::class, 'kasirCreate'])->name('pengelolaan_modal.kasir_create');
Route::post('/kasir/modal/store', [PengelolaanModalController::class, 'kasirStore'])->name('pengelolaan_modal.kasir_store');


// Return Customer Routes
Route::get('/return/create', [ReturnCustomerController::class, 'create'])->name('return.create');
Route::post('/return/add-item', [ReturnCustomerController::class, 'addItem'])->name('return.addItem');
Route::get('/return/remove-item/{index}', [ReturnCustomerController::class, 'removeItem'])->name('return.removeItem');
Route::get('/return/clear-items', [ReturnCustomerController::class, 'clearItems'])->name('return.clearItems');
Route::post('/return/store', [ReturnCustomerController::class, 'store'])->name('return.store');

// Return Supplier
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

Route::middleware('auth')->prefix('data-return-supplier')->name('data_return_supplier.')->group(function () {
    Route::get('/', [DataReturnSupplierController::class, 'index'])->name('index');
    Route::delete('/{id}', [DataReturnSupplierController::class, 'destroy'])->name('destroy');
    Route::get('/print', [DataReturnSupplierController::class, 'print'])->name('print');
});

Route::resource('data_return_supplier', DataReturnSupplierController::class);

// pembelian


Route::middleware('auth')
    ->prefix('pembelian')
    ->name('pembelian.')
    ->group(function () {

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


Route::middleware('auth')->get('/ajax/barang/lookup', [PembelianController::class, 'ajaxBarangLookup'])
    ->name('ajax.barang.lookup');
Route::middleware('auth')->get('/ajax/barang/search', [PembelianController::class, 'ajaxBarangSearch'])
    ->name('ajax.barang.search');



Route::resource('data-penjualan', DataTransPenjualanController::class);
Route::resource('data_return_customer', DataReturnCustomerController::class);
Route::get('/data-return-customer/print', [DataReturnCustomerController::class, 'print'])->name('data_return_customer.print');

// Return Customer Routes
Route::middleware(['auth'])->group(function () {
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

});

// kategori pembayaran routes
Route::resource('ktg-pembayaran',KtgPembayaranController::class);
//end kategori pembayaran routes

//penjualan routes
Route::resource('penjualan', PenjualanController::class);
//end penjualan routes
// Informasi Rokok Route
Route::get('/informasi-rokok', [InfoRokokController::class, 'index'])->name('info-rokok.index');
Route::get('/info-rokok/export-excel', [InfoRokokController::class, 'exportExcel'])->name('info-rokok.excel');
Route::get('/info-rokok/cetak-pdf', [InfoRokokController::class, 'print'])->name('info-rokok.print');




Route::get('/data-pembelian', [DataPembelianController::class, 'index'])->name('index');
Route::get('/detail-pembelian/{id}', [DataPembelianController::class, 'detail'])->name('pembelian.detail');
Route::delete('/pembelian/{id}', [DataPembelianController::class, 'destroy'])->name('pembelian.destroy');
Route::get('/detail-pembayaran/{id}', [DataPembelianController::class, 'detailPembayaran'])->name('pembayaran.detail');


Route::resource('pembelian.cicilan', CicilanController::class)->only(['create', 'store', 'destroy']);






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
});
Route::get('/select2/barang-kode', [BarangController::class, 'byKode'])->name('select2.barang.kode');
Route::get('/select2/barang-nama', [BarangController::class, 'byNama'])->name('select2.barang.nama');
// End of Temp Detail Penjualan Routes

//     // nanti untuk data transaksi pembelian
//     Route::get('/', [PembelianController::class, 'index'])->name('index');
//     Route::get('/{id}', [PembelianController::class, 'show'])->name('show');
// });
