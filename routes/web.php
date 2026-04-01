<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ALatController;
use App\Http\Controllers\KategoriController;
use App\Models\LogAktifitas;
use App\Models\LogAktivitas;

use App\Http\Controllers\DataPeminjamanController;
use App\Http\Controllers\PelangganController;
use App\Models\DataPeminjaman;
use App\Models\pelanggan;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    
    $log = LogAktifitas::latest()->get();
    return view('dashboard', compact('log'));
    })->middleware(['auth', 'verified'])->name('dashboard');
    
    Route::get('/Log', function (){
        $lg = LogAktivitas::latest()->get();
        return view('logAktivitas.index', compact('lg'));
    })->middleware(['auth', 'verified'])->name('log.index');

    Route::get('/Logpelanggan', function (){
        $Lp = LogAktivitas::latest()->get();
        return view('pelanggan.LogAktivitas', compact('Lp'));
    });


    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
    
    Route::get('/pelanggan/create', [PelangganController::class, 'create'])->name('pelanggan.create');
    Route::post('/pelanggan', [PelangganController::class, 'store'])->name('pelanggan.store');

    Route::get('/pelanggan/show', [PelangganController::class, 'show'])->name('pelanggan.show');

    Route::get('pelanggan/edit/{id}', [PelangganController::class, 'edit'])->name('pelanggan.edit');
    Route::put('pelanggan/{id}', [PelangganController::class, 'update'])->name('pelanggan.update');

    Route::delete('/pelanggan/{id}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');

    Route::middleware('auth')->group(function () {
//todo ROUTE ALAT
Route::get('/alat', [AlatController::class, 'index'])->name('alat.index');

Route::get('/alat/create', [AlatController::class, 'create'])->name('alat.create');
Route::post('/alat', [AlatController::class, 'store'])->name('alat.store');

Route::get('alat/{id}', [AlatController::class, 'show'])->name('alat.show');

Route::put('alat/{id}', [AlatController::class, 'update'])->name('alat.update');
Route::get('alat/edit/{id}', [AlatController::class, 'edit'])->name('alat.edit');

Route::delete('alat/{id}', [AlatController::class, 'destroy'])->name('alat.destroy');

//todo ROUTE KATEGORI

Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');

Route::get('/kategori/create', [KategoriController::class, 'create'])->name('kategori.create');
Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');

Route::get('/kategori/{id}', [KategoriController::class, 'show'])->name('kategori.show');

Route::put('/kategori/{id}', [KategoriController::class, 'update'])->name('kategori.update');
Route::get('/kategori/edit/{id}', [KategoriController::class, 'edit'])->name('kategori.edit');

Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');


//todo PEMMINJAMAN

Route::get('/pinjaman', [DataPeminjamanController::class, 'index'])->name('p.index');

Route::get('/pinjaman/create', [DataPeminjamanController::class, 'create'])->name('p.create');
Route::post('/pinjaman', [DataPeminjamanController::class, 'store'])->name('p.store');

Route::get('/pinjaman/{id}', [DataPeminjamanController::class, 'show'])->name('p.show');

Route::put('/pinjaman/{id}', [DataPeminjamanController::class, 'update'])->name('p.update');
Route::get('/pinjaman/edit/{id}', [DataPeminjamanController::class, 'edit'])->name('p.edit');

Route::delete('/pinjaman/{id}', [DataPeminjamanController::class, 'destroy'])->name('p.destroy');


//todo LOG AKTIVITAS
Route::get('/log-aktivitas', function () {
    return view('logAktivitas.index');
})->name('log.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
