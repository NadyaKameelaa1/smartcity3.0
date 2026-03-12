<?php

use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\Api\V1\HomeController;
// use App\Http\Controllers\BeritaController;
// use App\Http\Controllers\WisataController;
// use App\Http\Controllers\PengumumanController;
// use App\Http\Controllers\StatistikController;

/*
|--------------------------------------------------------------------------
| Web Routes - Portal Informasi Purbalingga
|--------------------------------------------------------------------------
*/

// Halaman Utama
Route::get('/', function () {
    return view('pages.home');
});
// Route::get('/', [HomeController::class, 'index'])->name('home');

// // Profil Kota
// Route::prefix('profil')->name('profil.')->group(function () {
//     Route::get('/tentang', [HomeController::class, 'tentang'])->name('tentang');
//     Route::get('/sejarah', [HomeController::class, 'sejarah'])->name('sejarah');
//     Route::get('/visimisi', [HomeController::class, 'visimisi'])->name('visimisi');
//     Route::get('/pejabat', [HomeController::class, 'pejabat'])->name('pejabat');
// });

// // Wisata
// // Route::prefix('wisata')->name('wisata.')->group(function () {
// //     Route::get('/', [WisataController::class, 'index'])->name('index');
// //     Route::get('/{slug}', [WisataController::class, 'show'])->name('show');
// //     Route::post('/{id}/tiket', [WisataController::class, 'beliTiket'])->name('tiket');
// // });

// // // Berita
// // Route::prefix('berita')->name('berita.')->group(function () {
// //     Route::get('/', [BeritaController::class, 'index'])->name('index');
// //     Route::get('/kecamatan', [BeritaController::class, 'kecamatan'])->name('kecamatan');
// //     Route::get('/desa', [BeritaController::class, 'desa'])->name('desa');
// //     Route::get('/{slug}', [BeritaController::class, 'show'])->name('show');
// // });

// // // Pengumuman
// // Route::prefix('pengumuman')->name('pengumuman.')->group(function () {
// //     Route::get('/', [PengumumanController::class, 'index'])->name('index');
// //     Route::get('/{id}', [PengumumanController::class, 'show'])->name('show');
// // });

// // // Statistik
// // Route::get('/statistik', [StatistikController::class, 'index'])->name('statistik');

// // Pelayanan Publik (redirect ke layanan eksternal)
// Route::get('/pelayanan/{layanan}', function ($layanan) {
//     $urls = [
//         'lpse'      => 'https://lpse.purbalinggakab.go.id',
//         'opendata'  => 'https://data.purbalinggakab.go.id',
//         'ppid'      => 'https://ppid.purbalinggakab.go.id',
//         'lapor'     => 'https://lapor.go.id',
//         'jdih'      => 'https://jdih.purbalinggakab.go.id',
//         'sipd'      => 'https://sipd.kemendagri.go.id',
//         'oss'       => 'https://oss.go.id',
//         'sakip'     => 'https://sakip.purbalinggakab.go.id',
//     ];
//     return redirect()->away($urls[$layanan] ?? route('home'));
// })->name('pelayanan');

// // Event / Agenda
// Route::get('/event', function () {
//     return redirect()->route('home', ['#event']);
// })->name('event');

// // // API Routes untuk data dinamis (AJAX)
// // Route::prefix('api')->group(function () {
// //     Route::get('/berita', [BeritaController::class, 'apiIndex']);
// //     Route::get('/pengumuman', [PengumumanController::class, 'apiIndex']);
// //     Route::get('/statistik', [StatistikController::class, 'apiData']);
// //     Route::get('/search', [HomeController::class, 'search']);
// // });
