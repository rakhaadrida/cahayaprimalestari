<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\Models\AccReceivable;
use App\Models\StokBarang;

Route::get('test', function() {
    $items = AccReceivable::query()
        ->whereIn('id_so', ['IV26060414', 'IV26060415'])
        ->get();

    foreach($items as $item) {
        $item->delete();
    }

    $items = StokBarang::query()
        ->where('id_barang', 'BRG0372')
        ->where('id_gudang', 'GDG08')
        ->get();

    foreach($items as $item) {
        $item->stok = 0;
        $item->save();
    }
});

Route::get('cancel-order', 'PatchController@cancelOrder')->name('cancel-order');
Route::get('export-cancelled-order', 'PatchController@cancelledOrder')->name('cancelled-order');
Route::get('restore-order', 'PatchController@restoreOrder')->name('restore-order');
Route::get('remove-receivable', 'PatchController@removeReceivable')->name('remove-receivable');

Route::middleware(['auth', 'admin', 'roles'])->group(function() {
    Route::get('/', 'HomeController@index')->name('home');
    Route::get('/dashboard', 'DashboardController@index')->name('dashboard');
    Route::get('password', 'UserController@change')->name('user-change');
    Route::post('password/process', 'UserController@process')->name('user-process');

    Route::group(['roles' => ['ADMIN', 'SUPER']], function() {
        Route::get('index-print-receipt', 'PatchController@indexPrintReceipt')->name('index-print-receipt');
        Route::get('print-receipt', 'PatchController@printReceipt')->name('print-receipt');
        Route::get('update-print-receipt/{start}/{end}', 'PatchController@updatePrintReceipt')->name('update-print-receipt');

        Route::resource('supplier', 'SupplierController');
        Route::resource('sales', 'SalesController');
        Route::resource('customer', 'CustomerController');
        Route::resource('jenis', 'JenisBarangController');
        Route::resource('subjenis', 'SubjenisController');
        Route::resource('barang', 'BarangController');
        Route::resource('gudang', 'GudangController');
        Route::resource('harga', 'HargaController');

        Route::get('supplier/trash/all', 'SupplierController@trash')->name('sup-trash');
        Route::get('supplier/restore/{id}', 'SupplierController@restore')->name('sup-restore');
        Route::get('supplier/restore-all/all', 'SupplierController@restoreAll')
            ->name('sup-restoreAll');
        Route::get('supplier/hapus/{id}', 'SupplierController@hapus')->name('sup-hapus');
        Route::get('supplier/hapus-all/all', 'SupplierController@hapusAll')
            ->name('sup-hapusAll');
        Route::get('supplier/excel/all', 'SupplierController@excel')->name('sup-excel');

        // Soft Deletes Sales
        Route::get('sales/trash/all', 'SalesController@trash')->name('sales-trash');
        Route::get('sales/restore/{id}', 'SalesController@restore')->name('sales-restore');
        Route::get('sales/restore-all/all', 'SalesController@restoreAll')
            ->name('sales-restoreAll');
        Route::get('sales/hapus/{id}', 'SalesController@hapus')->name('sales-hapus');
        Route::get('sales/hapus-all/all', 'SalesController@hapusAll')
            ->name('sales-hapusAll');
        Route::get('sales/excel/all', 'SalesController@excel')->name('sales-excel');

        // Soft Deletes Customer
        Route::get('customer/trash/all', 'CustomerController@trash')->name('cus-trash');
        Route::get('customer/restore/{id}', 'CustomerController@restore')->name('cus-restore');
        Route::get('customer/restore-all/all', 'CustomerController@restoreAll')
            ->name('cus-restoreAll');
        Route::get('customer/hapus/{id}', 'CustomerController@hapus')->name('cus-hapus');
        Route::get('customer/hapus-all/all', 'CustomerController@hapusAll')
            ->name('cus-hapusAll');
        Route::get('customer/excel/all', 'CustomerController@excel')->name('cus-excel');

        // Soft Deletes Jenis Barang
        Route::get('jenisbarang/trash/all', 'JenisBarangController@trash')->name('jb-trash');
        Route::get('jenisbarang/restore/{id}', 'JenisBarangController@restore')
            ->name('jb-restore');
        Route::get('jenisbarang/restore-all/all', 'JenisBarangController@restoreAll')
            ->name('jb-restoreAll');
        Route::get('jenisbarang/hapus/{id}', 'JenisBarangController@hapus')->name('jb-hapus');
        Route::get('jenisbarang/hapus-all/all', 'JenisBarangController@hapusAll')
            ->name('jb-hapusAll');
        Route::get('jenisbarang/excel/all', 'JenisBarangController@excel')->name('jb-excel');

        // Soft Deletes Sub Jenis Barang
        Route::get('subjenis/trash/all', 'SubjenisController@trash')->name('sub-trash');
        Route::get('subjenis/restore/{id}', 'SubjenisController@restore')
            ->name('sub-restore');
        Route::get('subjenis/restore-all/all', 'SubjenisController@restoreAll')
            ->name('sub-restoreAll');
        Route::get('subjenis/hapus/{id}', 'SubjenisController@hapus')->name('sub-hapus');
        Route::get('subjenis/hapus-all/all', 'SubjenisController@hapusAll')
            ->name('sub-hapusAll');
        Route::get('subjenis/excel/all', 'SubjenisController@excel')->name('sub-excel');

        // Soft Deletes Barang
        Route::get('barang/trash/all', 'BarangController@trash')->name('barang-trash');
        Route::get('barang/restore/{id}', 'BarangController@restore')->name('barang-restore');
        Route::get('barang/restore-all/all', 'BarangController@restoreAll')->name('barang-restoreAll');
        Route::get('barang/hapus/{id}', 'BarangController@hapus')->name('barang-hapus');
        Route::get('barang/hapus-all/all', 'BarangController@hapusAll')->name('barang-hapusAll');
        Route::get('barang/excel/all', 'BarangController@excel')->name('barang-excel');

        // Soft Deletes Harga
        Route::get('harga/trash/all', 'HargaController@trash')->name('harga-trash');
        Route::get('harga/restore/{id}', 'HargaController@restore')->name('harga-restore');
        Route::get('harga/restore-all/all', 'HargaController@restoreAll')
            ->name('harga-restoreAll');
        Route::get('harga/hapus/{id}', 'HargaController@hapus')->name('harga-hapus');
        Route::get('harga/hapus-all/all', 'HargaController@hapusAll')
            ->name('harga-hapusAll');

        // Soft Deletes Gudang
        Route::get('gudang/trash/all', 'GudangController@trash')->name('gudang-trash');
        Route::get('gudang/restore/{id}', 'GudangController@restore')->name('gudang-restore');
        Route::get('gudang/restore-all/all', 'GudangController@restoreAll')
            ->name('gudang-restoreAll');
        Route::get('gudang/hapus/{id}', 'GudangController@hapus')->name('gudang-hapus');
        Route::get('gudang/hapus-all/all', 'GudangController@hapusAll')
            ->name('gudang-hapusAll');
        Route::get('gudang/excel/all', 'GudangController@excel')->name('gudang-excel');

        // Detail Barang
        // Route::get('barang/detail/{id}', 'BarangController@detail')->name('detailBarang');

        // Harga Barang
        Route::get('/barang/harga/{id}', 'BarangController@harga')->name('hargaBarang');
        Route::post('/barang/storeHarga', 'BarangController@storeHarga')->name('storeHarga');

        // Stok Barang
        Route::get('/barang/stok/{id}', 'BarangController@stok')->name('stokBarang');
        Route::post('/barang/storeStok', 'BarangController@storeStok')->name('storeStok');

        // Purchase Order
        Route::get('/po', 'PurchaseController@index')->name('po');
        Route::post('/po/create/{id}', 'PurchaseController@create')->name('po-create');
        Route::post('/po/process/{id}', 'PurchaseController@process')->name('po-process');
        Route::post('/po/update', 'PurchaseController@update')->name('po-update');
        Route::get('/po/remove/{po}/{barang}', 'PurchaseController@remove')->name('po-remove');

        // Barang Masuk
        Route::get('/barangmasuk/index/{status}', 'BarangMasukController@index')
            ->name('barangMasuk');
        Route::post('/barangmasuk/create/{id}', 'BarangMasukController@create')
            ->name('bm-create');
        Route::post('/barangmasuk/process/{id}/{status}','BarangMasukController@process')
            ->name('bm-process');
        Route::get('/barangmasuk/cetak/{id}', 'BarangMasukController@cetak')->name('bm-cetak');
        Route::get('/barangmasuk/afterPrint/{id}', 'BarangMasukController@afterPrint')
            ->name('bm-after-print');
        Route::post('/barangmasuk/update/{bm}/{barang}/{id}', 'BarangMasukController@update')
            ->name('bm-update');
        Route::get('/barangmasuk/remove/{bm}/{barang}', 'BarangMasukController@remove')
            ->name('bm-remove');
        Route::get('/barangmasuk/reset/{bm}', 'BarangMasukController@reset')->name('bm-reset');
        Route::get('/barangmasuk/change', 'BarangMasukController@change')->name('bm-change');
        Route::get('/barangmasuk/change/show', 'BarangMasukController@show')
            ->name('bm-show');
        Route::post('/barangmasuk/change/status/{id}', 'BarangMasukController@status')
            ->name('bm-status');
        Route::post('/barangmasuk/change/edit/{id}', 'BarangMasukController@edit')
            ->name('bm-edit');
        Route::post('/barangmasuk/change/update', 'BarangMasukController@update')
            ->name('bm-update');

        // Cetak Barang Masuk
        Route::get('/cetak-bm/{status}/{awal}/{akhir}', 'CetakBMController@index')
            ->name('cetak-bm');
        Route::post('/cetak-bm/detail/{id}', 'CetakBMController@detail')
            ->name('cetak-bm-detail');
        Route::post('/cetak-bm/process', 'CetakBMController@process')
            ->name('cetak-bm-process');
        Route::get('/cetak-bm-all/{awal}/{akhir}', 'CetakBMController@cetak')
            ->name('cetak-bm-all');
        Route::get('/cetak-bm-update/{awal}/{akhir}', 'CetakBMController@update')
            ->name('cetak-bm-update');

        // Barang Masuk Harian
        Route::get('/bm-harian', 'BMHarianController@index')->name('bm-harian');
        Route::get('/bm-harian/show', 'BMHarianController@show')->name('bm-harian-show');
        Route::post('/bm-harian/detail/{id}', 'BMHarianController@detail')->name('bm-harian-detail');
        Route::post('/bm-harian/excelNow', 'BMHarianController@excelNow')->name('bm-harian-excel-now');
        Route::post('/bm-harian/excel', 'BMHarianController@excel')->name('bm-harian-excel');

        // Transfer Barang
        Route::post('/transfer/create/{id}', 'TransferBarangController@create')
            ->name('tb-create');
        Route::get('/transfer/remove/{id}/{barang}/{asal}/{tujuan}','TransferBarangController@remove')
            ->name('tb-remove');

        // Sales Order
        Route::get('/so/index/{status}', 'SalesOrderController@index')->name('so');
        Route::post('/so/create/{id}', 'SalesOrderController@create')->name('so-create');
        Route::post('/so/process/{id}/{status}', 'SalesOrderController@process')
            ->name('so-process');
        Route::get('/so/cetak/{id}', 'SalesOrderController@cetak')->name('so-cetak');
        Route::get('/so/cetak-ttr/{id}', 'SalesOrderController@tandaterima')->name('so-ttr');
        Route::get('/so/afterPrint/{id}', 'SalesOrderController@afterPrint')
            ->name('so-after-print');
        Route::get('/so/remove/{id}/{barang}','SalesOrderController@remove')->name('so-remove');
        Route::post('/so/change/status/{id}', 'SalesOrderController@status')->name('so-status');
        Route::post('/so/change/edit/{id}', 'SalesOrderController@edit')->name('so-edit');
        Route::post('/so/change/update', 'SalesOrderController@update')->name('so-update');
        Route::post('/so/check/stock/{code}', 'SalesOrderController@getStok')->name('so-stock');

        Route::get('/so/index-mitra/{status}', 'CianjurController@salesOrderMitra')->name('so-mitra');
        Route::post('/so/change/edit-mitra/{id}', 'CianjurController@editSalesOrderMitra')->name('so-edit-mitra');
        Route::post('/so/check/stock-mitra/{code}', 'CianjurController@getStokMitra')->name('so-stock-mitra');

        // Tanda Terima
        Route::get('/tandaterima', 'TandaTerimaController@index')->name('ttr');
        Route::post('/tandaterima/show', 'TandaTerimaController@show')->name('ttr-show');
        Route::post('/tandaterima/detail/{id}', 'TandaTerimaController@detail')
            ->name('ttr-detail');
        Route::get('/tandaterima/cetak/{status}/{awal}/{akhir}',
            'TandaTerimaController@indexCetak')->name('ttr-index-cetak');
        Route::post('/tandaterima/process', 'TandaTerimaController@process')
            ->name('ttr-process');
        Route::get('/tandaterima/cetak-ttr/{awal}/{akhir}', 'TandaTerimaController@cetak')
            ->name('ttr-cetak');
        Route::get('/tandaterima/cetak-update/{awal}/{akhir}', 'TandaTerimaController@update')
            ->name('ttr-update');

        // Cetak Faktur
        Route::get('/cetak-ttr/{awal}/{akhir}', 'CetakFakturController@tandaterima')
            ->name('cetak-ttr');

        // Surat Jalan
        Route::get('/sj', 'SuratJalanController@index')->name('sj');
        Route::post('/sj/show', 'SuratJalanController@show')->name('sj-show');
        Route::post('/sj/process/{id}', 'SuratJalanController@process')->name('sj-process');

        // Price List
        Route::post('price/pdf', 'RekapPriceController@cetak_pdf')->name('price-pdf');
        Route::post('price/excel', 'RekapPriceController@cetak_excel')->name('price-excel');

        // Penjualan Extrana
        Route::get('extrana', 'ExtranaController@index')->name('extrana');
        Route::post('extrana/show', 'ExtranaController@show')->name('extrana-show');
        Route::post('extrana/excel', 'ExtranaController@excel')->name('extrana-excel');

        // Barang Masuk
        Route::get('bmk', 'RekapBMKController@index')->name('bmk');
        Route::post('bmk/show', 'RekapBMKController@show')->name('bmk-show');
        Route::post('bmk/excel', 'RekapBMKController@excel')->name('bmk-excel');

        // Barang Keluar
        Route::get('bk', 'RekapBKController@index')->name('bk');
        Route::post('bk/show', 'RekapBKController@show')->name('bk-show');
        Route::post('bk/excel', 'RekapBKController@excel')->name('bk-excel');

        // Rekap Stok
        Route::get('rekap/cetak', 'RekapStokController@cetak')->name('rs-cetak');
        Route::post('rekap/excel', 'RekapStokController@cetak_excel')->name('rs-excel');
        Route::post('rekap/excel/filter', 'RekapStokController@excel_filter')->name('rs-excel-filter');

        // Rekap Value
        Route::get('value', 'RekapValueController@index')->name('value');
        Route::post('value/pdf', 'RekapValueController@cetak_pdf')->name('val-pdf');
        Route::post('value/excel', 'RekapValueController@cetak_excel')->name('val-excel');

        // Laporan Keuangan
        Route::post('keuangan/excel', 'LapKeuController@excel')->name('lap-keu-excel');
        Route::post('keuangan/excel-admin', 'LapKeuController@excelAdmin')->name('lap-keu-excel-admin');
        Route::post('keuangan/store-index', 'LapKeuController@storeIndex')->name('lap-keu-store-index');
        Route::post('keuangan/store-show/{tahun}/{bulan}', 'LapKeuController@storeShow')->name('lap-keu-store-show');

        // Rekap Qty Penjualan
        Route::get('qty-sales', 'RekapSalesPrimeController@index')->name('qty-sales');
        Route::post('qty-sales/show', 'RekapSalesPrimeController@show')->name('qs-show');
    });

    Route::group(['roles' => ['ADMIN', 'SUPER', 'KENARI']], function() {
        Route::get('/transfer/{status}', 'TransferBarangController@index')->name('tb');
        Route::post('/transfer/stok', 'TransferBarangController@cekStok')->name('tb-stok');
        Route::post('/transfer/process/{id}/{status}', 'TransferBarangController@process')
            ->name('tb-process');
        Route::get('/transfer/cetak/{id}', 'TransferBarangController@cetak')->name('tb-cetak');
        Route::get('/transfer/afterPrint/{id}', 'TransferBarangController@afterPrint')
            ->name('tb-after-print');
        Route::get('/tb/index', 'TransferBarangController@indexTab')
            ->name('tb-index');
        Route::post('/tb/detail/{id}', 'TransferBarangController@detail')
            ->name('tb-detail');
        Route::post('/tb/change/status/{id}', 'TransferBarangController@status')->name('tb-status');

        // Cetak Transfer Barang
        Route::get('/cetak-tb/{status}/{awal}/{akhir}', 'CetakTBController@index')
            ->name('cetak-tb');
        Route::post('/cetak-tb/process', 'CetakTBController@process')
            ->name('cetak-tb-process');
        Route::get('/cetak-tb-all/{awal}/{akhir}', 'CetakTBController@cetak')
            ->name('cetak-tb-all');
        Route::get('/cetak-tb-update/{awal}/{akhir}', 'CetakTBController@update')
            ->name('cetak-tb-update');
    });

    Route::group(['roles' => ['ADMIN', 'SUPER', 'AR', 'CIANJUR']], function() {
        Route::get('/transaksi', 'TransaksiController@index')->name('trans');
        Route::post('/transaksi', 'TransaksiController@index')->name('trans-home');
        Route::get('/transaksi/show', 'TransaksiController@show')->name('trans-show');

        Route::get('/cetak-faktur/{status}/{awal}/{akhir}', 'CetakFakturController@index')
            ->name('cetak-faktur');
        Route::post('/cetak-faktur/process', 'CetakFakturController@process')
            ->name('cetak-process');
        Route::get('/cetak/{awal}/{akhir}', 'CetakFakturController@cetak')
            ->name('cetak-all');
        Route::get('/cetak-update/{awal}/{akhir}', 'CetakFakturController@update')
            ->name('cetak-update');

        Route::get('price', 'RekapPriceController@index')->name('price');

        Route::get('kartu', 'KartuStokController@index')->name('kartu');
        Route::post('kartu/show', 'KartuStokController@show')->name('ks-show');
        Route::post('kartu/excel', 'KartuStokController@cetak_excel')->name('ks-excel');

        Route::get('rekap', 'RekapStokController@index')->name('rekap');
        Route::post('rekap/show', 'RekapStokController@show')->name('rs-show');
        Route::post('rekap/pdf', 'RekapStokController@cetak_pdf')->name('rs-pdf');
        Route::post('rekap/pdf/filter', 'RekapStokController@pdf_filter')->name('rs-pdf-filter');

        Route::get('ar', 'AccReceivableController@index')->name('ar');
        Route::post('ar', 'AccReceivableController@index')->name('ar-home');
        Route::get('ar/show', 'AccReceivableController@show')->name('ar-show');
    });

    Route::group(['roles' => 'SUPER'], function() {
        // Approval
        Route::get('approval', 'ApprovalController@index')->name('approval');
        Route::get('approval/show/{id}', 'ApprovalController@show')->name('app-show');
        Route::post('approval/process/{id}', 'ApprovalController@process')->name('app-process');
        Route::post('approval/batal/{id}/{kode}', 'ApprovalController@batal')->name('app-batal');
        Route::get('approval/histori', 'ApprovalController@histori')->name('app-histori');
        Route::get('approval/histori/{id}', 'ApprovalController@detail')->name('app-detail');

        // Master User
        Route::resource('user', 'UserController');

        // Soft Deletes User
        Route::get('user/trash/all', 'UserController@trash')->name('user-trash');
        Route::get('user/restore/{id}', 'UserController@restore')->name('user-restore');
        Route::get('user/restore-all/all', 'UserController@restoreAll')
            ->name('user-restoreAll');
        Route::get('user/hapus/{id}', 'UserController@hapus')->name('user-hapus');
        Route::get('user/hapus-all/all', 'UserController@hapusAll')
            ->name('user-hapusAll');

        // Sales Prime
        // Route::get('sales-prime', 'RekapSalesPrimeController@index')->name('prime');

        // Komisi Sales
        Route::get('komisi', 'KomisiSalesController@index')->name('komisi');
        Route::post('komisi', 'KomisiSalesController@index')->name('komisi-home');
        Route::get('komisi/show', 'KomisiSalesController@show')->name('komisi-show');
        Route::post('komisi/excel', 'KomisiSalesController@excel')->name('komisi-excel');
        Route::post('komisi/excel-filter', 'KomisiSalesController@excelFilter')->name('komisi-excel-filter');
        Route::get('komisi/upload', 'KomisiSalesController@upload')->name('komisi-upload');
        Route::post('komisi/upload/store', 'KomisiSalesController@storeUpload')->name('komisi-store-upload');
        Route::get('komisi/download/{path}', 'KomisiSalesController@download')->name('komisi-download');

        // Rekap Qty Penjualan
        Route::get('prime', 'ProgramPrimeController@index')->name('prime');
        Route::post('prime/show', 'ProgramPrimeController@show')->name('prime-show');
        Route::post('prime/excel', 'ProgramPrimeController@excel')->name('prime-excel');
        Route::post('prime/excel-filter', 'ProgramPrimeController@excelFilter')->name('prime-excel-filter');

        Route::get('tax', 'TaxController@index')->name('tax');
        Route::get('tax/{id}', 'TaxController@edit')->name('tax-edit');
        Route::put('tax/update/{id}', 'TaxController@update')->name('tax-update');
        
        Route::get('excel-tax/{startDate}/{endDate}', 'TaxController@excel')->name('tax-excel');
        Route::post('import-tax', 'TaxController@import')->name('tax-import');

        Route::get('print-tax', 'TaxController@indexPrint')->name('tax-index-print');
        Route::post('print-tax/print', 'TaxController@print')->name('tax-print');
        Route::get('print-tax/{awal}/{akhir}', 'TaxController@printAll')->name('tax-print-all');
    });

    Route::group(['roles' => ['ADMIN', 'AR']], function() {
        // Notif
        Route::get('notif', 'NotifController@index')->name('notif');
        Route::get('notif/show/{id}', 'NotifController@show')->name('notif-show');
        Route::get('notif/read/{id}', 'NotifController@markAsRead')->name('notif-read');
        Route::get('notif/read-all', 'NotifController@markAsReadAll')->name('notif-read-all');
        Route::get('notif/afterPrint/{id}/{kode}', 'NotifController@afterPrint')->name('notif-after-print');
    });

    Route::group(['roles' => ['AR', 'SUPER', 'OFFICE02']], function() {
        // Account Receivable
        Route::post('ar/process', 'AccReceivableController@process')->name('ar-process');
        Route::post('ar/batal', 'AccReceivableController@batalCicil')->name('ar-batal-cicil');
        Route::post('ar/retur', 'AccReceivableController@retur')->name('ar-retur');
    });

    Route::group(['roles' => ['AR', 'SUPER']], function() {
        // Account Receivable
        Route::get('ar/retur/{id}', 'AccReceivableController@createRetur')->name('ar-retur-create');
        Route::get('ar/cicil/{id}', 'AccReceivableController@createCicil')->name('ar-cicil-create');
        Route::post('ar/excel/{status}', 'AccReceivableController@excel')->name('ar-excel');
        Route::post('ar/excelNow/{status}', 'AccReceivableController@excelNow')->name('ar-excel-now');
        Route::post('ar/double-data', 'AccReceivableController@deleteDoubleData')->name('ar-double-data');
    });

    Route::group(['roles' => ['AP', 'SUPER']], function() {
        // Account Payable
        Route::get('ap', 'AccPayableController@index')->name('ap');
        Route::post('ap', 'AccPayableController@index')->name('ap-home');
        Route::get('ap/show', 'AccPayableController@show')->name('ap-show');
        Route::post('ap/detail/{id}', 'AccPayableController@detail')->where('id', '(.*)')->name('ap-detail');
        Route::post('ap/process', 'AccPayableController@process')->name('ap-process');
        Route::post('ap/transfer', 'AccPayableController@transfer')->name('ap-transfer');
        Route::post('ap/retur', 'AccPayableController@retur')->name('ap-retur');
        Route::get('ap/retur/{id}', 'AccPayableController@createRetur')->where('id', '(.*)')->name('ap-retur-create');
        Route::post('ap/retur/show/{id}', 'AccPayableController@showRetur')->name('ap-retur-show');
        Route::post('ap/retur/update/{id}', 'AccPayableController@updateRetur')->name('ap-retur-update');
        Route::post('ap/retur/batal/{id}', 'AccPayableController@batalRetur')->name('ap-retur-batal');
        Route::get('ap/transfer/{id}', 'AccPayableController@createTransfer')->where('id', '(.*)')->name('ap-transfer-create');
    });

    Route::group(['roles' => ['ADMIN', 'SUPER', 'AR']], function() {
        // Ubah dan Cek Faktur
        Route::get('/so/change', 'SalesOrderController@change')->name('so-change');
        Route::get('/so/change/show', 'SalesOrderController@show')->name('so-show');
    });

    Route::group(['roles' => ['ADMIN', 'SUPER', 'AR', 'CIANJUR']], function() {
        Route::post('ar/cetak/{status}', 'AccReceivableController@cetak')->name('ar-cetak');
        Route::post('ar/cetakNow/{status}', 'AccReceivableController@cetakNow')->name('ar-cetak-now');
    });

    Route::group(['roles' => ['ADMIN', 'SUPER', 'AR', 'KENARI', 'OFFICE02']], function() {
        Route::get('barang/detail/{id}', 'BarangController@detail')->name('detailBarang');
    });

    Route::group(['roles' => ['ADMIN', 'SUPER', 'AR', 'KENARI', 'OFFICE02', 'CIANJUR']], function() {
        Route::post('/transaksi/detail/{id}', 'TransaksiController@detail')->name('trans-detail');
    });

    Route::group(['roles' => ['ADMIN', 'SUPER', 'GUDANG']], function() {
        Route::get('/retur/stok', 'ReturController@index')->name('retur-stok');
    });

    Route::group(['roles' => ['ADMIN', 'GUDANG', 'SUPER', 'AR', 'CIANJUR']], function() {
        // Retur
        Route::get('/retur/index-jual', 'ReturController@createPenjualan')
            ->name('ret-index-jual');
        Route::post('/retur/index-jual/detail', 'ReturController@showCreateJual')
            ->name('ret-detail-jual');
        Route::post('/retur/index-jual/process/{id}', 'ReturController@storeJual')
            ->name('ret-process-jual');
        Route::get('retur/penjualan/index/{status}/{id}', 'ReturController@dataReturJual')
            ->name('retur-jual');
        Route::post('retur/penjualan/index/{status}/{id}', 'ReturController@dataReturJual')
            ->name('home-jual');
        Route::post('retur/penjualan/show', 'ReturController@showReturJual')
            ->name('retur-jual-show');
        Route::get('retur/penjualan/create/{id}', 'ReturController@createReturJual')->name('retur-jual-create');
        Route::post('retur/penjualan/kirim', 'ReturController@storeKirimJual')
            ->name('retur-jual-process');
        Route::get('/retur/penjualan/cetak/{id}', 'ReturController@cetakKirimJual')
            ->name('retur-jual-cetak');
        Route::get('/retur/penjualan/cetak-ttr/{id}', 'ReturController@ttrKirimJual')
            ->name('retur-jual-cetak');
        Route::post('retur/penjualan/batal/{id}', 'ReturController@batalReturJual')->name('retur-jual-batal');
    });

    Route::group(['roles' => ['ADMIN', 'GUDANG', 'SUPER', 'AP']], function() {
        // Retur Pembelian
        Route::get('/retur/index-beli', 'ReturController@createPembelian')
            ->name('ret-index-beli');
        Route::post('/retur/index-beli/detail', 'ReturController@showCreateBeli')
            ->name('ret-detail-beli');
        Route::post('/retur/index-beli/process/{id}', 'ReturController@storeBeli')
            ->name('ret-process-beli');
        Route::get('retur/pembelian/index/{status}/{id}', 'ReturController@dataReturBeli')
            ->name('retur-beli');
        Route::post('retur/pembelian/index/{status}/{id}', 'ReturController@dataReturBeli')
            ->name('home-beli');
        Route::post('retur/pembelian/show', 'ReturController@showReturBeli')
            ->name('retur-beli-show');
        Route::get('retur/pembelian/create/{id}', 'ReturController@createReturBeli')->name('retur-beli-create');
        Route::post('retur/pembelian/terima', 'ReturController@storeTerimaBeli')
            ->name('retur-beli-process');
        Route::get('/retur/pembelian/selesai/{id}', 'ReturController@selesaiReturBeli')
            ->name('retur-selesai-beli');
        Route::get('/retur/pembelian/tagihan/{id}', 'ReturController@potongTagihanBeli')
            ->name('retur-potong-beli');
        Route::get('/retur/pembelian/cetak/{id}', 'ReturController@cetakTerimaBeli')
            ->name('retur-beli-cetak');
        Route::post('retur/pembelian/batal/{id}', 'ReturController@batalReturBeli')->name('retur-beli-batal');
    });

    Route::group(['roles' => ['OFFICE02', 'GUDANG', 'AR']], function() {
        // Account Payable
        Route::get('stok/index', 'BarangController@index')->name('stok-office');
    });

    Route::group(['roles' => ['ADMIN', 'SUPER', 'OFFICE02']], function() {
        // Laporan Keuangan
        Route::get('keuangan', 'LapKeuController@index')->name('lap-keu');
        Route::get('keuangan/show/{tah}/{mo}', 'LapKeuController@show')->name('lap-keu-show');
        Route::post('keuangan/show/{tah}/{mo}', 'LapKeuController@show')->name('lap-keu-show-post');
        Route::post('keuangan/detailHpp/{jenis}/{sales}', 'LapKeuController@indexHpp')
            ->name('lap-keu-index-hpp');
    });

    Route::group(['roles' => 'KENARI'], function() {
        // Notif
        Route::get('kenari/notif', 'KenariController@indexNotif')->name('notif-kenari');
        Route::get('kenari/notif/show/{id}', 'KenariController@showNotif')->name('notif-show-kenari');
        Route::get('kenari/notif/read/{id}', 'KenariController@markAsRead')->name('notif-read-kenari');

        // Stok Kenari
        Route::get('kenari/stok/index', 'KenariController@index')->name('stok-kenari');

        // Faktur
        Route::get('kenari/so/index/{status}', 'KenariController@so')->name('so-kenari');
        Route::post('kenari/so/process/{id}/{status}', 'KenariController@process')->name('so-process-kenari');
        Route::get('kenari/so/cetak/{id}', 'KenariController@cetak')->name('so-cetak-kenari');
        Route::get('kenari/so/afterPrint/{id}', 'KenariController@afterPrint')->name('so-after-print-kenari');
        Route::get('kenari/so/change', 'KenariController@change')->name('so-change-kenari');
        Route::get('kenari/so/change/show', 'KenariController@show')->name('so-show-kenari');
        Route::post('kenari/so/change/status/{id}', 'KenariController@status')->name('so-status-kenari');
        Route::post('kenari/so/change/edit/{id}', 'KenariController@edit')->name('so-edit-kenari');
        Route::post('kenari/so/change/update', 'KenariController@update')->name('so-update-kenari');

        // Cetak Faktur
        Route::get('kenari/cetak-faktur/{status}/{awal}/{akhir}', 'KenariController@indexCetak')
            ->name('cetak-faktur-kenari');
        Route::post('kenari/cetak-faktur/process', 'KenariController@processFaktur')->name('cetak-process-kenari');
        Route::get('kenari/cetak/{awal}/{akhir}', 'KenariController@cetakFaktur')->name('cetak-all-kenari');
        Route::get('kenari/cetak-update/{awal}/{akhir}', 'KenariController@updateFaktur')->name('cetak-update-kenari');

        // Transaksi Harian
        Route::get('kenari/transaksi', 'KenariController@indexTrans')->name('trans-kenari');
        Route::get('kenari/transaksi/show', 'KenariController@showTrans')->name('trans-show-kenari');
    });

    Route::group(['roles' => 'CIANJUR'], function() {
        Route::get('cianjur/barang', 'CianjurController@indexBarang')->name('barang-cianjur');
        Route::get('cianjur/show-barang/{id}', 'CianjurController@showBarang')->name('show-barang-cianjur');
        Route::get('cianjur/create-barang', 'CianjurController@createBarang')->name('create-barang-cianjur');
        Route::post('cianjur/store-barang', 'CianjurController@storeBarang')->name('store-barang-cianjur');
        Route::get('cianjur/barang/{id}', 'CianjurController@editBarang')->name('edit-barang-cianjur');
        Route::put('cianjur/update-barang/{id}', 'CianjurController@updateBarang')->name('update-barang-cianjur');
        Route::delete('cianjur/delete-barang/{id}', 'CianjurController@deleteBarang')->name('delete-barang-cianjur');

        Route::get('cianjur/create-harga-barang/{id}', 'CianjurController@createHargaBarang')->name('create-harga-barang-cianjur');
        Route::post('cianjur/store-harga-barang', 'CianjurController@storeHargaBarang')->name('store-harga-barang-cianjur');
        Route::get('cianjur/create-stok-barang/{id}', 'CianjurController@createStokBarang')->name('create-stok-barang-cianjur');
        Route::post('cianjur/store-stok-barang', 'CianjurController@storeStokBarang')->name('store-stok-barang-cianjur');

        Route::get('cianjur/index-barang-hapus', 'CianjurController@indexDeletedBarang')->name('deleted-barang-cianjur');
        Route::get('cianjur/restore-barang/{id}', 'CianjurController@restoreBarang')->name('restore-barang-cianjur');
        Route::get('cianjur/destroy-barang/{id}', 'CianjurController@destroyBarang')->name('destroy-barang-cianjur');
        
        Route::get('cianjur/excel-barang', 'CianjurController@excelBarang')->name('excel-barang-cianjur');
        Route::get('cianjur/excel-harga', 'CianjurController@excelHarga')->name('excel-harga-cianjur');
        Route::get('cianjur/excel-stok', 'CianjurController@excelStok')->name('excel-stok-cianjur');

        Route::post('cianjur/import-harga', 'CianjurController@importHarga')->name('import-harga-cianjur');
        Route::post('cianjur/import-stok', 'CianjurController@importStok')->name('import-stok-cianjur');

        // Faktur
        Route::get('cianjur/so/index', 'CianjurController@so')->name('so-cianjur');
        Route::post('cianjur/so/process/{id}', 'CianjurController@process')->name('so-process-cianjur');

        Route::get('cianjur/transaksi', 'CianjurController@indexTransaction')->name('trans-cianjur');
        Route::get('cianjur/transaksi/{id}', 'CianjurController@showTransaction')->name('trans-show-cianjur');
        Route::post('cianjur/cetak-transaksi', 'CianjurController@printTransaction')->name('trans-print-cianjur');
    });
});

Auth::routes(['verify' => true]);
