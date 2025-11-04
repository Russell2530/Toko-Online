<?php


use App\Http\Controllers\PemesananController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProdukController::class, 'welcome'])->name('welcome');

Route::resource('pemesanan', PemesananController::class);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::get('/produk/{id}/pemesanan', [PemesananController::class, 'create'])->name('produk.pemesanan');
    Route::post('/produk/{id}/pemesanan', [PemesananController::class, 'store'])->name('produk.pemesanan.store');
});

// 🚪 Logout route
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/login'); // arahkan ke halaman login setelah logout
})->name('logout');

// Route::get('/seller', function () {
//     return view('seller.index');
// });

Route::middleware(['auth', 'verified',  'role:seller'])->group(function () {
     Route::resource('seller', SellerController::class);
     Route::resource('seller/produk', ProdukController::class);

     Route::put('/pesanan/{id}/update-status', [PesananController::class, 'updateStatus'])
        ->name('pesanan.updateStatus');

    Route::resource('pesanan', PesananController::class);
});

Route::middleware(['auth', 'verified', 'role:user'])->group(function () {
     Route::resource('pemesanan', PemesananController::class);

     Route::get('/riwayat', [PemesananController::class, 'riwayat'])
     ->name('riwayat');
});







require __DIR__.'/auth.php';
