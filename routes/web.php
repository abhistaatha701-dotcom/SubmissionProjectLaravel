<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\PeminjamanController;


// 1. Route Dasar

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sapa', function () {
    return 'Selamat datang di Aplikasi Perpustakaan Kampus!';
});

Route::get('/tanggal', fn () => now()->translatedFormat('l, d F Y'));

Route::get('/info', fn () => [
    'aplikasi' => 'Perpustakaan Kampus',
    'versi' => '1.0',
    'framework' => 'Laravel 13',
]);


// 2. Route Parameter

Route::get('/anggota/{nama}', function (string $nama) {
    return "Anggota perpustakaan: {$nama}";
});

Route::get('/rak/{genre?}', function (?string $genre = 'umum') {
    return "Menampilkan rak buku genre: {$genre}";
});

Route::get('/buku/{kategori}/tahun/{tahun}', function (string $kategori, int $tahun) {
    return "Buku kategori {$kategori} terbitan tahun {$tahun}";
});


// 3. Route Constraint

Route::get('/peminjaman/{id}', function (int $id) {
    return "Detail peminjaman nomor {$id}";
})->whereNumber('id');

Route::get('/penulis/{nama}', function (string $nama) {
    return "Penulis: {$nama}";
})->whereAlpha('nama');

Route::get('/isbn/{isbn}', function (string $isbn) {
    return "ISBN: {$isbn}";
})->where('isbn', '[0-9]{13}');

Route::get('/status/{status}', function (string $status) {
    return "Status peminjaman: {$status}";
})->whereIn('status', [
    'dipinjam',
    'dikembalikan',
    'terlambat'
]);


// 4. Named Route dan View Route

Route::view('/layanan', 'layanan')->name('layanan');

Route::get('/bantuan', function () {
    return view('bantuan', [
        'telepon' => '(024) 1234567'
    ]);
})->name('bantuan');


// 5. Route Group dan Prefix

Route::prefix('petugas')->name('petugas.')->group(function () {

    Route::get('/beranda', fn () => 'Beranda Petugas')
        ->name('beranda');

    Route::get('/laporan', fn () => 'Laporan Peminjaman')
        ->name('laporan');

    Route::get('/anggota/{id}', fn (int $id) => "Anggota dengan ID: {$id}")
        ->name('anggota');

});


// 6. Redirect dan Fallback

Route::redirect('/home', '/');

Route::permanentRedirect('/katalog-lama', '/info');


// 7. Route Controller Produk

Route::get('/produk', [ProdukController::class, 'index'])
    ->name('produk.index');

Route::get('/produk/{id}', [ProdukController::class, 'show'])
    ->whereNumber('id')
    ->name('produk.show');


// 8. Route Controller Mahasiswa

Route::get('/profil', [MahasiswaController::class, 'profil'])
    ->name('mahasiswa.profil');

Route::get('/mahasiswa', [MahasiswaController::class, 'daftar'])
    ->name('mahasiswa.daftar');

Route::get('/mahasiswa/{nim}', [MahasiswaController::class, 'detail'])
    ->name('mahasiswa.detail');


// 9. Route Menuju Controller Product

Route::get('/product', [ProductController::class, 'index'])
    ->name('product.index');

Route::get('/products/{id}',function ($id) {
    return 'Produk #' . $id;
});

Route::get('/products/{id}',[ProductController::class,'show']);

// 10. Route Controller Jurusan

Route::get('/jurusan', [JurusanController::class, 'index'])
    ->name('jurusan.index');

Route::get('/jurusan/create', [JurusanController::class, 'create'])
    ->name('jurusan.create');

Route::post('/jurusan', [JurusanController::class, 'store'])
    ->name('jurusan.store');

Route::get('/jurusan/{id}', [JurusanController::class, 'show'])
    ->whereNumber('id')
    ->name('jurusan.show');
    
Route::get('/jurusan/{jurusan}/edit',
    [JurusanController::class, 'edit'])
    ->name('jurusan.edit');

Route::put('/jurusan/{jurusan}',
    [JurusanController::class, 'update'])
    ->name('jurusan.update');

Route::get('/matakuliah', [MatakuliahController::class, 'index'])
    ->name('matakuliah.index');

Route::get('/matakuliah/create', [MatakuliahController::class, 'create'])
    ->name('matakuliah.create');

Route::post('/matakuliah', [MatakuliahController::class, 'store'])
    ->name('matakuliah.store');

Route::get('/matakuliah/{id}', [MatakuliahController::class, 'show'])
    ->name('matakuliah.show');

Route::get('/berita', [BeritaController::class, 'index'])
    ->name('berita.index');

Route::get('/berita/create', [BeritaController::class, 'create'])
    ->name('berita.create');

Route::post('/berita', [BeritaController::class, 'store'])
    ->name('berita.store');

Route::get('/', function () {
    return redirect('/inner');
});

Route::controller(PeminjamanController::class)->group(function () {
    Route::get('/inner', 'inner');
    Route::get('/left', 'left');
    Route::get('/relasi', 'relasi');
    Route::get('/aktif', 'aktif');
    Route::get('/jumlah', 'jumlah');
});

    //Fallback
    Route::fallback(function () {
    return response(
        'Maaf, halaman yang Anda cari tidak tersedia.',
        404
    );
});