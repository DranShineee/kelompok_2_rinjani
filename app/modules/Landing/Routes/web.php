
<?php

use Illuminate\Support\Facades\Route;
use Modules\Guide\Http\Controllers\GuideCatalogController;
use Modules\Guide\Models\Pemandu;
use Modules\Rental\Models\Peralatan;

// Homepage
Route::get('/', function () {
    // Mengambil 3 pemandu aktif
    $pemanduUnggulan = Pemandu::query()
        ->with(['user', 'rutes'])
        ->where('status', 'active')
        ->orderBy('tarif_harian')
        ->limit(3)
        ->get();

    // Mengambil 4 perlengkapan dari toko rental aktif
    $alatUnggulan = Peralatan::query()
        ->with('toko')
        ->where('jumlah_stok', '>', 0)
        ->whereHas('toko', function ($query) {
            $query->where('status', 'active')
                ->where('aktif', true);
        })
        ->orderByDesc('sorotan')
        ->orderBy('id')
        ->limit(4)
        ->get();

    return view('home', compact(
        'pemanduUnggulan',
        'alatUnggulan'
    ));
})->name('home');

// Katalog dan detail pemandu
Route::get('/guide', [GuideCatalogController::class, 'index'])
    ->name('guide');

Route::get('/guide/{pemandu}', [GuideCatalogController::class, 'show'])
    ->whereNumber('pemandu')
    ->name('guide.detail');

// Informasi layanan
Route::get('/cara-pesan', function () {
    return view('cara-pesan');
})->name('cara-pesan');

Route::get('/jalur-pendakian', function () {
    return view('jalur-pendakian');
})->name('jalur-pendakian');

Route::get('/tentang-kami', function () {
    return view('tentang-kami');
})->name('tentang-kami');

Route::get('/faq', function () {
    return view('faq');
})->name('faq');

Route::get('/syarat-ketentuan', function () {
    return view('syarat-ketentuan');
})->name('syarat-ketentuan');
