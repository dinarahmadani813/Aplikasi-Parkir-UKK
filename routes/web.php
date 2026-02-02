<?php

use App\Http\Controllers\AreaParkirController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\logAktivitasController;
use App\Http\Controllers\Tarifparkircontroller;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UsersController;
use App\Models\Kendaraan;
use Illuminate\Support\Facades\Route;

Route::get('dashboard',[DashboardController::class, 'index'])->middleware(['auth'])->name('dashboard');

Route::get('/', function () {
    return view('welcome');
})->name('home');



    Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.')->group(function(){
    Route::prefix('tarif-parkir')->name('tarif-parkir.')->group(function () {
         Route::get('/',[Tarifparkircontroller::class,'index'])->name('index');
         Route::get('/create',[TarifParkirController::class,'create'])->name('create');
         Route::post('/',[TarifParkirController::class,'store'])->name('store');
         Route::get('/{edit}/edit',[Tarifparkircontroller::class,'edit'])->name('edit');
         Route::put('/{id}',[Tarifparkircontroller::class,'update'])->name('update');
         Route::delete('/{id}',[Tarifparkircontroller::class,'destroy'])->name('destroy');
        });

        Route::resource('users', UsersController::class);
        Route::resource('area-parkir', AreaParkirController::class);
        Route::resource('kendaraan', KendaraanController::class);
        Route::resource('log-aktivitas', logAktivitasController::class)->only(['index','destroy']);
    });

    Route::middleware('auth','role:petugas')->prefix('petugas')->name('petugas.')->group(function(){
        Route::resource('transaksi',TransaksiController::class);
        Route:: get('cetak-struk/{id}',[TransaksiController::class,'cetakStruk'])->name('transaksi.cetak-struk');
    });
     
    Route::middleware(['auth','role:owner'])->group(function(){
        Route::get('dashboard/cetak-rekap-transaksi',[dashboardController::class,'cetakRekapTransaksi'])->name('dashboard.cetak-rekap-transaksi');
    });
require __DIR__.'/settings.php';
