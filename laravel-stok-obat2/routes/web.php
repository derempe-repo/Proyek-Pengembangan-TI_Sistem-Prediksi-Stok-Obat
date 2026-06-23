<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrediksiController;
use App\Models\Obat;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminAuthController;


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

Route::middleware('guest')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('login.store');
});

Route::post('/logout', [AdminAuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    // URL untuk mengeksekusi prediksi berdasarkan ID Obat
    Route::get('/prediksi/{id}', [PrediksiController::class, 'prediksiStok']);

    // Route BARU untuk menampilkan Halaman Web Dashboard Prediksi
    Route::get('/dashboard-prediksi/{id}', function ($id) {
        // Ambil data obat untuk ditampilkan namanya di judul halaman
        $obat = Obat::findOrFail($id);
        return view('prediksi_dashboard', compact('obat'));
    });

    // Route untuk menampilkan halaman stok obat
    Route::get('/stok-obat', [ObatController::class, 'index']);

    // Route untuk fitur Kasir (POS)
    Route::get('/kasir', [TransaksiController::class, 'index']);
    Route::post('/kasir/simpan', [TransaksiController::class, 'simpan']);
    // Route untuk mengimpor data CSV ke dalam sistem
    Route::post('/kasir/import', [TransaksiController::class, 'importCsv']);

    // Route untuk fitur Barang Masuk (Restock)
    Route::get('/barang-masuk', [BarangMasukController::class, 'index']);
    Route::post('/barang-masuk/simpan', [BarangMasukController::class, 'simpan']);

    // Route untuk fitur Supplier
    Route::get('/supplier', [SupplierController::class, 'index']);
    Route::post('/supplier/simpan', [SupplierController::class, 'simpan']);

    // Route untuk menyimpan log prediksi ke database
    Route::post('/prediksi/simpan-log', [\App\Http\Controllers\PrediksiController::class, 'simpanLog']);
    // Route untuk menghapus log prediksi (Buka Kunci)
    Route::post('/prediksi/hapus-log', [\App\Http\Controllers\PrediksiController::class, 'hapusLog']);

    // Jadikan Dashboard sebagai halaman utama (Root)
    Route::get('/', [DashboardController::class, 'index']);
    // Endpoint API untuk data grafik di Dashboard
    Route::get('/api/chart-penjualan', [DashboardController::class, 'chartData']);
});
