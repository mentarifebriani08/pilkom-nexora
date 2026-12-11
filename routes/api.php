
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PublicApiController;

/*
|--------------------------------------------------------------------------
| API Routes - PILKOM NEXORA
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// API publik lowongan dan kompetensi.
Route::prefix('v1')->group(function () {
    Route::get('/lowongan', [PublicApiController::class, 'vacancies'])
        ->name('api.v1.vacancies');

    Route::get('/lowongan/{id}', [PublicApiController::class, 'vacancyDetail'])
        ->whereNumber('id')
        ->name('api.v1.vacancies.detail');

    Route::get('/kompetensi', [PublicApiController::class, 'competencies'])
        ->name('api.v1.competencies');
});
