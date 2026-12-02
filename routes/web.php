
<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard berdasarkan role pengguna
Route::get('/dashboard', function () {
    $user = auth()->user();

    return match ($user->role) {
        'admin_prodi' => view('dashboard.admin'),
        'perusahaan' => view('dashboard.perusahaan'),
        default => view('dashboard.talenta'),
    };
})->middleware('auth')->name('dashboard');

// Pengaturan profil pengguna
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
