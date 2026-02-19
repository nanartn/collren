<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/collren', function () {
    return view('customer.home');
});

//ADMIN
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboardAdmin', [AdminController::class, 'viewPeminjaman'])->name('dashboardPinjam');

    Route::get('/dashboardAdmin/add', [AdminController::class, 'viewAddCostume'])->name('admin.viewAddCostume'); // view add
    Route::post('/dashboardAdmin/add', [AdminController::class, 'addCostume'])->name('admin.addCostume'); //add

    Route::get('/dashboardAdmin/listCostume', [AdminController::class, 'view'])->name('admin.listCostume');
    Route::get('/dashboardAdmin/listPengembalian', [AdminController::class, 'dikembalikan'])->name('admin.listPengembalian');

    Route::post('/dashboardAdmin/listCostume/delete/{id}', [AdminController::class, 'delete'])->name('admin.delete'); //delete
    Route::post('/dashboardAdmin/pengembalian/delete/{id}', [AdminController::class, 'selesai'])->name('admin.deleteData'); //delete

    Route::get('/dashboardAdmin/update/{id}', [AdminController::class, 'viewUpdate'])->name('admin.viewItem'); //view update
    Route::post('/dashboardAdmin/update/{id}', [AdminController::class, 'update'])->name('admin.update'); //update

    Route::get('/dashboardAdmin/show/{id}', [AdminController::class, 'showPinjam'])->name('admin.show');
    Route::get('/dashboardAdmin/bukti/{id}', [AdminController::class, 'bukti'])->name('admin.bukti');

});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [CustomerController::class, 'viewAll'])->name('customer.dashboard');

    Route::get('/dashboard/pinjam/{id}', [CustomerController::class, 'detailCostume'])->name('customer.detailCostume'); 
    Route::post('/dashboard/pinjam/{id}', [CustomerController::class, 'pinjam'])->name('customer.pinjam'); //pinjam

    Route::get('/dashboard/pengembalian', [CustomerController::class, 'viewPengembalian'])->name('customer.viewPengembalian');
    Route::post('/dashboard/pengembalian', [CustomerController::class, 'pengembalian'])->name('customer.pengembalian');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
