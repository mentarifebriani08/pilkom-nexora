
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TalentProfileController;
use App\Http\Controllers\CompetencyController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\CertificationController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\JobVacancyController;
use App\Http\Controllers\JobBoardController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\CompanyApplicationController;
use App\Http\Controllers\TalentMatchingController;
use App\Http\Controllers\TalentRecommendationController;
use App\Http\Controllers\SkillGapAnalysisController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// HALAMAN UTAMA
Route::get('/', function () {
    return view('welcome');
});

// DASHBOARD BERDASARKAN ROLE
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role === 'admin_prodi') {
        return view('dashboard.admin');
    }

    if ($user->role === 'perusahaan') {
        return view('dashboard.perusahaan');
    }

    return view('dashboard.talenta');

})->middleware(['auth'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // PROFIL AKUN
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    // PROFIL TALENTA
    Route::resource('talent-profile', TalentProfileController::class)
        ->only(['index', 'create', 'store', 'edit', 'update']);


    // KOMPETENSI TALENTA
    Route::resource('competencies', CompetencyController::class)
        ->except(['show']);


    // PORTOFOLIO
    Route::resource('portfolios', PortfolioController::class)
        ->except(['show']);


    // SERTIFIKASI
    Route::resource('certifications', CertificationController::class)
        ->except(['show']);


    // PROFIL PERUSAHAAN
    Route::resource('companies', CompanyController::class)
        ->except(['show']);


    // KELOLA LOWONGAN
    Route::resource('vacancies', JobVacancyController::class)
        ->except(['show']);


    // MANAJEMEN PELAMAR PERUSAHAAN
    Route::get('/company-applications', [
        CompanyApplicationController::class,
        'index'
    ])->name('company-applications.index');

    Route::get('/company-applications/{id}', [
        CompanyApplicationController::class,
        'show'
    ])->name('company-applications.show');

    Route::put('/company-applications/{id}', [
        CompanyApplicationController::class,
        'update'
    ])->name('company-applications.update');


    // JOB BOARD / CARI LOWONGAN
    Route::get('/job-board', [
        JobBoardController::class,
        'index'
    ])->name('job-board.index');

    Route::get('/job-board/{id}', [
        JobBoardController::class,
        'show'
    ])->name('job-board.show');

    Route::post('/job-board/{id}/apply', [
        JobBoardController::class,
        'apply'
    ])->name('job-board.apply');

    Route::post('/job-board/{id}/upload-cv', [
        JobBoardController::class,
        'uploadCv'
    ])->name('job-board.upload-cv');


    // RIWAYAT LAMARAN TALENTA
    Route::get('/applications', [
        ApplicationController::class,
        'index'
    ])->name('applications.index');


    // SMART TALENT MATCHING - PERUSAHAAN
    Route::get('/talent-matching', [
        TalentMatchingController::class,
        'index'
    ])->name('talent-matching.index');

    Route::get('/talent-matching/{id}', [
        TalentMatchingController::class,
        'show'
    ])->name('talent-matching.show');


    // REKOMENDASI KARIER - TALENTA
    Route::get('/rekomendasi-karier', [
        TalentRecommendationController::class,
        'index'
    ])->name('talent-recommendations.index');


    // SKILL GAP ANALYSIS - TALENTA
    Route::get('/skill-gap-analysis', [
        SkillGapAnalysisController::class,
        'index'
    ])->name('skill-gap-analysis.index');

});


// AUTH ROUTES
require __DIR__ . '/auth.php';
