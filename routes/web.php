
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
})->name('home');


/*
|--------------------------------------------------------------------------
| JOB BOARD PUBLIK
|--------------------------------------------------------------------------
*/

Route::get('/job-board', [
    JobBoardController::class,
    'index'
])->name('job-board.index');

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

    Route::middleware(['role:admin_prodi,talenta,perusahaan'])
        ->get('/dashboard', function () {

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
    | PROFILE AKUN - SEMUA ROLE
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

    Route::middleware(['role:admin_prodi'])->group(function () {

        Route::get('/admin/talenta', [
            AdminTalentController::class,
            'index'
        ])->name('admin.talents.index');

        Route::get('/admin/talenta/{id}', [
            AdminTalentController::class,
            'show'
        ])->name('admin.talents.show');


        Route::get('/admin/perusahaan', [
            AdminCompanyVerificationController::class,
            'index'
        ])->name('admin.companies.index');

        Route::patch('/admin/perusahaan/{company}/verifikasi', [
            AdminCompanyVerificationController::class,
            'update'
        ])->name('admin.companies.update-verification');


        Route::get('/admin/lowongan', [
            AdminVacancyController::class,
            'index'
        ])->name('admin.vacancies.index');

        Route::get('/admin/lowongan/{vacancy}', [
            AdminVacancyController::class,
            'show'
        ])->name('admin.vacancies.show');

        Route::patch('/admin/lowongan/{vacancy}/verifikasi', [
            AdminVacancyController::class,
            'verify'
        ])->name('admin.vacancies.verify');


        Route::get('/admin/rekapitulasi-lamaran', [
            AdminApplicationController::class,
            'index'
        ])->name('admin.applications.index');


        // Admin hanya mengubah status dan catatan feedback.
        Route::patch('/feedbacks/{feedback}', [
            FeedbackController::class,
            'update'
        ])->name('feedbacks.update');

    });


    /*
    |--------------------------------------------------------------------------
    | TALENTA
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:talenta'])->group(function () {

        /*
        | Profil Talenta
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
        | Kompetensi
        */

        Route::resource(
            'competencies',
            CompetencyController::class
        )->except(['show']);


        /*
        | Portofolio
        */

        Route::resource(
            'portfolios',
            PortfolioController::class
        )->except(['show']);


        /*
        | Sertifikasi
        */

        Route::resource(
            'certifications',
            CertificationController::class
        )->except(['show']);

        Route::get(
    'certifications/{certification}/file',
    [CertificationController::class, 'downloadFile']
)->name('certifications.file');


        /*
        | Aksi Melamar Lowongan
        */

        Route::post('/job-board/{id}/apply', [
            JobBoardController::class,
            'apply'
        ])->name('job-board.apply');

        Route::post('/job-board/{id}/upload-cv', [
            JobBoardController::class,
            'uploadCv'
        ])->name('job-board.upload-cv');


        /*
        | Lamaran Saya
        */

        Route::get('/applications', [
            ApplicationController::class,
            'index'
        ])->name('applications.index');


        /*
        | Rekomendasi Karier
        */

        Route::get('/talent-recommendations', [
            TalentRecommendationController::class,
            'index'
        ])->name('talent-recommendations.index');


        /*
        | Skill Gap Analysis
        */

        Route::get('/skill-gap-analysis', [
            SkillGapAnalysisController::class,
            'index'
        ])->name('skill-gap-analysis.index');

    });


    /*
    |--------------------------------------------------------------------------
    | PERUSAHAAN
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:perusahaan'])->group(function () {

        /*
        | Profil Perusahaan
        */

        Route::resource(
            'companies',
            CompanyController::class
        )->except(['show']);


        /*
        | Manajemen Lowongan
        */

        Route::resource(
            'vacancies',
            JobVacancyController::class
        )->except(['show']);


        /*
        | Lamaran Masuk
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
        | Smart Talent Matching
        */

        Route::get('/talent-matching', [
            TalentMatchingController::class,
            'index'
        ])->name('talent-matching.index');

        Route::get('/talent-matching/{id}', [
            TalentMatchingController::class,
            'show'
        ])->name('talent-matching.show');

    });


    /*
    |--------------------------------------------------------------------------
    | FEEDBACK
    |--------------------------------------------------------------------------
    */

    // Admin, talenta, dan perusahaan dapat melihat daftar
    // sesuai pembatasan data di FeedbackController.
    Route::middleware([
        'role:admin_prodi,talenta,perusahaan'
    ])->get('/feedbacks', [
        FeedbackController::class,
        'index'
    ])->name('feedbacks.index');


    // Talenta dan perusahaan dapat mengirim feedback.
    Route::middleware([
        'role:talenta,perusahaan'
    ])->group(function () {

        Route::get('/feedbacks/create', [
            FeedbackController::class,
            'create'
        ])->name('feedbacks.create');

        Route::post('/feedbacks', [
            FeedbackController::class,
            'store'
        ])->name('feedbacks.store');

    });


    /*
    |--------------------------------------------------------------------------
    | UNDUH CV - PEMERIKSAAN KEPEMILIKAN DI CONTROLLER
    |--------------------------------------------------------------------------
    */

    Route::get('/applications/{id}/cv', [
        ApplicationController::class,
        'downloadCv'
    ])->name('applications.cv');

});


/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
