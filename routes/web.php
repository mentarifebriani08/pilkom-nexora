
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminCompanyVerificationController;
use App\Http\Controllers\AdminTalentController;
use App\Http\Controllers\AdminVacancyController;
use App\Http\Controllers\AdminApplicationController;
use App\Http\Controllers\TalentProfileController;
use App\Http\Controllers\CompetencyController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\CertificationController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\JobVacancyController;
use App\Http\Controllers\CompanyApplicationController;
use App\Http\Controllers\JobBoardController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\TalentMatchingController;
use App\Http\Controllers\TalentRecommendationController;
use App\Http\Controllers\SkillGapAnalysisController;
use App\Http\Controllers\FeedbackController;

/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});


/*
|--------------------------------------------------------------------------
| JOB BOARD PUBLIK (GUEST & PENGGUNA LOGIN)
|--------------------------------------------------------------------------
*/

// Daftar lowongan dapat dilihat tanpa login.
Route::get('/job-board', [
    JobBoardController::class,
    'index'
])->name('job-board.index');

// Detail lowongan dapat dilihat tanpa login.
Route::get('/job-board/{id}', [
    JobBoardController::class,
    'show'
])->name('job-board.show');


/*
|--------------------------------------------------------------------------
| ROUTE PENGGUNA LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', function () {

        $user = auth()->user();

        if ($user->role === 'admin_prodi') {
            return app(AdminDashboardController::class)->index();
        }

        if ($user->role === 'perusahaan') {
            return view('dashboard.perusahaan');
        }

        return view('dashboard.talenta');

    })->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [
        ProfileController::class,
        'edit'
    ])->name('profile.edit');

    Route::patch('/profile', [
        ProfileController::class,
        'update'
    ])->name('profile.update');

    Route::delete('/profile', [
        ProfileController::class,
        'destroy'
    ])->name('profile.destroy');


    /*
    |--------------------------------------------------------------------------
    | ADMIN PRODI
    |--------------------------------------------------------------------------
    */

    // MANAJEMEN DATA TALENTA
    Route::get('/admin/talenta', [
        AdminTalentController::class,
        'index'
    ])->name('admin.talents.index');

    // DETAIL DATA TALENTA
    Route::get('/admin/talenta/{id}', [
        AdminTalentController::class,
        'show'
    ])->name('admin.talents.show');


    // VERIFIKASI PERUSAHAAN
    Route::get('/admin/perusahaan', [
        AdminCompanyVerificationController::class,
        'index'
    ])->name('admin.companies.index');

    Route::patch('/admin/perusahaan/{company}/verifikasi', [
        AdminCompanyVerificationController::class,
        'update'
    ])->name('admin.companies.update-verification');


    // MANAJEMEN LOWONGAN KERJA
    Route::get('/admin/lowongan', [
        AdminVacancyController::class,
        'index'
    ])->name('admin.vacancies.index');

    // DETAIL LOWONGAN KERJA
    Route::get('/admin/lowongan/{vacancy}', [
        AdminVacancyController::class,
        'show'
    ])->name('admin.vacancies.show');


    // REKAPITULASI LAMARAN
    Route::get('/admin/rekapitulasi-lamaran', [
        AdminApplicationController::class,
        'index'
    ])->name('admin.applications.index');


    /*
    |--------------------------------------------------------------------------
    | PROFIL TALENTA
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'talent-profile',
        TalentProfileController::class
    )->only([
        'index',
        'create',
        'store',
        'edit',
        'update'
    ]);


    /*
    |--------------------------------------------------------------------------
    | KOMPETENSI
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'competencies',
        CompetencyController::class
    )->except(['show']);


    /*
    |--------------------------------------------------------------------------
    | PORTOFOLIO
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'portfolios',
        PortfolioController::class
    )->except(['show']);


    /*
    |--------------------------------------------------------------------------
    | SERTIFIKASI
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'certifications',
        CertificationController::class
    )->except(['show']);


    /*
    |--------------------------------------------------------------------------
    | PERUSAHAAN
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'companies',
        CompanyController::class
    )->except(['show']);


    /*
    |--------------------------------------------------------------------------
    | MANAJEMEN LOWONGAN PERUSAHAAN
    |--------------------------------------------------------------------------
    */

    Route::resource(
        'vacancies',
        JobVacancyController::class
    )->except(['show']);


    /*
    |--------------------------------------------------------------------------
    | LAMARAN PERUSAHAAN
    |--------------------------------------------------------------------------
    */

    Route::get('/company-applications', [
        CompanyApplicationController::class,
        'index'
    ])->name('company-applications.index');

    Route::get('/company-applications/{id}', [
        CompanyApplicationController::class,
        'show'
    ])->name('company-applications.show');

    Route::patch('/company-applications/{id}', [
        CompanyApplicationController::class,
        'update'
    ])->name('company-applications.update');


    /*
    |--------------------------------------------------------------------------
    | JOB BOARD - AKSI KHUSUS PENGGUNA LOGIN
    |--------------------------------------------------------------------------
    */

    // Mengirim lamaran.
    Route::post('/job-board/{id}/apply', [
        JobBoardController::class,
        'apply'
    ])->name('job-board.apply');

    // Mengunggah atau memperbarui CV pada lamaran.
    Route::post('/job-board/{id}/upload-cv', [
        JobBoardController::class,
        'uploadCv'
    ])->name('job-board.upload-cv');


    /*
    |--------------------------------------------------------------------------
    | LAMARAN TALENTA
    |--------------------------------------------------------------------------
    */

    Route::get('/applications', [
        ApplicationController::class,
        'index'
    ])->name('applications.index');


    /*
    |--------------------------------------------------------------------------
    | TALENT MATCHING
    |--------------------------------------------------------------------------
    */

    Route::get('/talent-matching', [
        TalentMatchingController::class,
        'index'
    ])->name('talent-matching.index');

    Route::get('/talent-matching/{id}', [
        TalentMatchingController::class,
        'show'
    ])->name('talent-matching.show');


    /*
    |--------------------------------------------------------------------------
    | REKOMENDASI TALENTA
    |--------------------------------------------------------------------------
    */

    Route::get('/talent-recommendations', [
        TalentRecommendationController::class,
        'index'
    ])->name('talent-recommendations.index');


    /*
    |--------------------------------------------------------------------------
    | SKILL GAP ANALYSIS
    |--------------------------------------------------------------------------
    */

    Route::get('/skill-gap-analysis', [
        SkillGapAnalysisController::class,
        'index'
    ])->name('skill-gap-analysis.index');


    /*
    |--------------------------------------------------------------------------
    | FEEDBACK & RESOURCE GAP MONITOR
    |--------------------------------------------------------------------------
    */

    // Menampilkan feedback.
    Route::get('/feedbacks', [
        FeedbackController::class,
        'index'
    ])->name('feedbacks.index');

    // Formulir pengiriman feedback.
    Route::get('/feedbacks/create', [
        FeedbackController::class,
        'create'
    ])->name('feedbacks.create');

    // Menyimpan feedback.
    Route::post('/feedbacks', [
        FeedbackController::class,
        'store'
    ])->name('feedbacks.store');

    // Memperbarui status dan catatan Admin Prodi.
    Route::patch('/feedbacks/{feedback}', [
        FeedbackController::class,
        'update'
    ])->name('feedbacks.update');

});


/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
