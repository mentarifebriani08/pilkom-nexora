
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TalentProfileController;
use App\Http\Controllers\CompetencyController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\CertificationController;

/*
|--------------------------------------------------------------------------
| Halaman Utama
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    $user = auth()->user();

    return match ($user->role) {
        'admin_prodi' => view('dashboard.admin'),
        'perusahaan' => view('dashboard.perusahaan'),
        default => view('dashboard.talenta'),
    };
})->middleware(['auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Route Pengguna yang Sudah Login
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    | Profile Akun
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    /*
    | Profil Talenta
    */

    Route::resource('talent-profile', TalentProfileController::class)
        ->only(['index', 'create', 'store', 'edit', 'update']);


    /*
    | Competency Mapping
    */

    Route::resource('competencies', CompetencyController::class)
        ->except(['show']);


    /*
    | Digital Portfolio
    */

    Route::resource('portfolios', PortfolioController::class)
        ->except(['show']);


    /*
    | Certifications
    */

    Route::resource('certifications', CertificationController::class)
        ->except(['show']);

});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
