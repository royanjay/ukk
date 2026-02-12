<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BookController;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Authenticated User
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /*
    | Dashboard (User & Admin Redirect)
    */
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return app(UserDashboardController::class)->index();
    })->name('dashboard');

    /*
    | Profile
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    | User - Peminjaman
    */
    Route::post('/pinjam/{book}', [PeminjamanController::class, 'store'])
        ->name('pinjam');

    /*
    | User - Pengembalian (LIST)
    */
    Route::get('/pengembalian', [PeminjamanController::class, 'indexPengembalian'])
        ->name('pengembalian.index');

    /*
    | User - Proses Kembalikan
    */
    Route::post('/pengembalian/{peminjaman}', [PeminjamanController::class, 'kembali'])
        ->name('pengembalian.kembali');
});


/*
|--------------------------------------------------------------------------
| Admin Area
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('/books', BookController::class);

        Route::get('/peminjaman', [DashboardController::class, 'peminjaman'])
            ->name('peminjaman');

        Route::post('/peminjaman/{peminjaman}/kembali',
            [PeminjamanController::class, 'kembali']
        )->name('peminjaman.kembali');

        Route::post('/peminjaman/{peminjaman}/approve',
            [PeminjamanController::class, 'approve']
        )->name('peminjaman.approve');

        Route::post('/peminjaman/{peminjaman}/kembalikan',
            [PeminjamanController::class, 'kembalikan']
        )->name('peminjaman.kembalikan');
    });
require __DIR__ . '/auth.php';
