<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\BencanaController;
use App\Http\Controllers\VerifikasiController;
use App\Http\Controllers\ListPetugasController;
use App\Http\Controllers\CariPengungsiController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return view('dashboard-masyarakat');
});

Route::get('/maps', function () {
    return view('maps');
});

Route::get('/maps-a', function () {
    return view('maps-a');
});

Route::get('/faq', function () {
    return view('faq');
});

Route::get('/profile', function () {
    return view('profile');
});

Route::get('/verif', function () {
    return view('verifikasi-petugas');
});

Route::get('/navbar', function () {
    return view('navbar');
});

Route::get('/informasi', function () {
    return view('informasi');
});

Route::get('/informasi-a', function () {
    return view('informasi-a');
});

Route::get('/user/login', function () {
    return view('login');
    
});

Route::get('/user/register', function () {
    return view('register');
});

Route::get('/user/dashboard-petugas', function () {
    return view('dashboard-petugas');
});

// manajemen pengungsi

Route::get('/daftarpengungsi', function () {
    return view('daftarpengungsi');
});

Route::get('/biodatapengungsi', function () {
    return view('biodatapengungsi');
});

Route::get('/addpengungsi', function () {
    return view('addpengungsi'); 
});

Route::get('/daftarcamp', function () {
    return view('daftarcamp');
});


// manajemen logistik
Route::get('/daftarlogistik', function () {
    return view('daftarlogistik');
});

Route::get('/addlogistik', function () {
    return view('addlogistik');
});

Route::get('/formdistribusi', function () {
    return view('formdistribusi');
});

Route::get('/daftardistribusi', function () {
    return view('daftardistribusi');
});

Route::get('/stokpercamp', function () {
    return view('stokpercamp');
});

Route::get('/dashboard-p-umum', function () {
    return view('dashboard-p-umum');
});

Route::get('/user/dashboard-admin', function () {
    return view('dashboard-admin');
});

Route::get('/dashboard-a-umum', function () {
    return view('dashboard-a-umum');
});


Route::get('/slug-berita-1', function () {
    return view('slug-berita-1');
});


Route::get('/dashboard-a-umum', function () {
    return view('dashboard-a-umum');
});

Route::get('/laporan', function () {
    return view('editberita');
});

Route::get('/previewlaporan', function () {
    return view('previewlaporan');
});

Route::get('/UpdateBencana', function () {
    return view('create-bencana');
});




Route::get('/bencana/create', [BencanaController::class, 'create'])->name('bencana.create');
Route::post('/bencana/store', [BencanaController::class, 'store'])->name('bencana.store');


// GET route to show the login form
Route::get('/login', function() {
    return view('login'); // Assuming your login form is in 'resources/views/login.blade.php'
})->name('login');

// POST route to handle login submission
Route::post('/login', [AuthController::class, 'login'])->name('login.post');


Route::get('/dashboard-petugas', function() {
    return view('dashboard-petugas'); // This should be the name of your dashboard blade view
})->name('dashboard-petugas');

Route::get('/dashboard-admin', function() {
    return view('dashboard-admin'); // This should be the name of your dashboard blade view
})->name('dashboard-admin');

Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

// In your web.php or api.php
Route::get('/api/bencana', [BencanaController::class, 'index']);

use App\Models\Bencana;
use Illuminate\Http\JsonResponse;

Route::get('/api/bencana', function (): JsonResponse {
    $bencana = Bencana::all(); // Fetch all data from the 'bencana' table
    return response()->json($bencana); // Return data as JSON
});

Route::get('/bencana', [BencanaController::class, 'index'])->name('bencana.index');

// For web routes   

Route::resource('bencana', BencanaController::class)->parameters([
    'bencana' => 'bencana', // This uses the model instance instead of the ID
]);

Route::get('/bencana/json', [BencanaController::class, 'getAllAsJson'])->name('bencana.json');


use App\Http\Controllers\CampController;

// web.php
Route::get('/maps-a', [CampController::class, 'showCampsA']);
Route::get('/maps', [CampController::class, 'showCamps']);


Route::get('/caripengungsi', [CariPengungsiController::class, 'index'])->name('caripengungsi');

Route::get('/list-petugas', [ListPetugasController::class, 'index'])->name('listpetugas');

Route::get('/list-petugas/{id_user}', [ListPetugasController::class, 'show'])->name('profile'); // Tambahkan ini jika belum ada


Route::get('/verif', [VerifikasiController::class, 'index'])->name('verif');

Route::get('verif/profile/{id_user}', [ListPetugasController::class, 'show'])->name('profile');

Route::post('/verif/verify/{id_user}', [VerifikasiController::class, 'verify'])->name('verif.verify'); // Verification route

Route::post('/verif/{id_user}/reject', [VerifikasiController::class, 'reject'])->name('verif.reject');

Route::resource('berita', BeritaController::class)->parameters(['berita' => 'slug']);
Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');
Route::get('/search', [BeritaController::class, 'search'])->name('berita.search');
Route::get('berita/{slug}/edit', [BeritaController::class, 'edit'])->name('berita.edit');
Route::delete('/berita/{slug}', [BeritaController::class, 'destroy'])->name('berita.destroy');
Route::get('/berita-m', [BeritaController::class, 'indexa'])->name('berita-m.index');
Route::get('/berita-m/{slug}', [BeritaController::class, 'showa'])->name('berita-m.show');


Route::resource('laporan', LaporanController::class);
Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
Route::get('/laporan/{laporan}/edit', [LaporanController::class, 'edit'])->name('laporan.edit');
Route::get('/laporan-p', [LaporanController::class, 'indexp'])->name('laporan-p.index');
Route::get('/laporan-p/{laporan}', [LaporanController::class, 'showp'])->name('laporan-p.show');



use App\Http\Controllers\PengungsiController;

// Route untuk pengungsi
Route::get('/addpengungsi', [PengungsiController::class, 'create'])->name('pengungsi.create');
Route::post('/addpengungsi', [PengungsiController::class, 'store'])->name('pengungsi.store');
Route::get('/daftarpengungsi', [PengungsiController::class, 'index'])->name('pengungsi.index');
Route::get('/camps/{bencana_id}', [PengungsiController::class, 'getCampsByBencana']);
Route::delete('/pengungsi/{id_pengungsi}', [PengungsiController::class, 'destroy'])->name('pengungsi.destroy');
Route::get('/pengungsi/{id_pengungsi}/edit', [PengungsiController::class, 'edit'])->name('pengungsi.edit');
Route::put('/pengungsi/{id_pengungsi}', [PengungsiController::class, 'update'])->name('pengungsi.update');
Route::get('/daftarcamp', [PengungsiController::class, 'daftarCamp'])->name('daftarcamp');
// Route untuk biodata pengungsi
Route::get('/pengungsi/{id_pengungsi}', [PengungsiController::class, 'show'])->name('pengungsi.show');



use App\Http\Controllers\LogistikController;
use App\Models\MasterLogistik;
Route::get('addlogistik', [LogistikController::class, 'create'])->name('logistik.create');
Route::post('/addlogistik', [LogistikController::class, 'store'])->name('logistik.store');
Route::get('/daftarlogistik', [LogistikController::class, 'index'])->name('logistik.index');
Route::put('/daftarlogistik/{id}/update-quantity', [LogistikController::class, 'updateQuantity'])->name('logistik.updateQuantity');
Route::delete('/daftarlogistik/{id}', [LogistikController::class, 'destroy'])->name('logistik.destroy');


// Route untuk distribusi
Route::get('/formdistribusi', [LogistikController::class, 'createDistribusi'])->name('formdistribusi.create');
Route::post('/formdistribusi', [LogistikController::class, 'storeDistribusi'])->name('transaksi.store');
Route::get('/daftardistribusi', [LogistikController::class, 'indexDistribusi'])->name('distribusi.index');
Route::get('/distribusi/{id}', [LogistikController::class, 'showDetailDistribusi'])->name('distribusi.detail');
Route::post('/daftarlogistik/{id}/update-status', [LogistikController::class, 'updateStatusDistribusi'])->name('distribusi.update.status');
Route::delete('/distribusi/{id}', [LogistikController::class, 'destroyDistribusi'])->name('distribusi.destroy');


// Route untuk stok per camp
Route::get('/stokpercamp', [LogistikController::class, 'indexStokPerCamp'])->name('stokpercamp.index');
Route::delete('/stokpercamp/{camp_id_camp}/{logistikpusat_id_stok_pusat}', [LogistikController::class, 'destroyStokPerCamp'])->name('stokpercamp.destroy');
Route::get('/stokpercamp', [LogistikController::class, 'stokPerCamp'])->name('stok.percamp');
Route::post('/stokpercamp/{camp_id_camp}/{logistikpusat_id_stok_pusat}/update', [LogistikController::class, 'updateStokPerCamp']);


