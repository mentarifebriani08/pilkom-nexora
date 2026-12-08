<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TalentProfileController;
use App\Http\Controllers\CompetencyController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\CertificationController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\JobVacancyController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();

    return match ($user->role) {
        'admin_prodi' => view('dashboard.admin'),
        'perusahaan' => view('dashboard.perusahaan'),
        default => view('dashboard.talenta'),
    };
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // TALENT PROFILE
    Route::resource('talent-profile', TalentProfileController::class)
        ->only(['index', 'create', 'store', 'edit', 'update']);

    // COMPETENCIES
    Route::resource('competencies', CompetencyController::class)
        ->except(['show']);

    // PORTFOLIOS
    Route::resource('portfolios', PortfolioController::class)
        ->except(['show']);

    // CERTIFICATIONS
    Route::resource('certifications', CertificationController::class)
        ->except(['show']);

    // COMPANIES
    Route::get('/companies', [CompanyController::class, 'index'])
        ->name('companies.index');

    Route::get('/companies/create', [CompanyController::class, 'create'])
        ->name('companies.create');

    Route::post('/companies', [CompanyController::class, 'store'])
        ->name('companies.store');

    Route::get('/companies/edit', [CompanyController::class, 'edit'])
        ->name('companies.edit');

    Route::put('/companies', [CompanyController::class, 'update'])
        ->name('companies.update');

    Route::delete('/companies', [CompanyController::class, 'destroy'])
        ->name('companies.destroy');

    // JOB VACANCIES
    Route::resource('vacancies', JobVacancyController::class)
        ->except(['show']);
});

require __DIR__ . '/auth.php';
