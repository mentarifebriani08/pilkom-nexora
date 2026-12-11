<?php
namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    /**
     * Menampilkan riwayat lamaran milik talenta yang sedang login.
     */
    public function index()
    {
        abort_unless(Auth::user()->role === 'talenta', 403);

        $userId = Auth::id();

        $applications = Application::with([
            'jobVacancy.company'
        ])
        ->where('user_id', $userId)
        ->latest()
        ->paginate(10);

        $totalApplications = Application::where(
            'user_id',
            $userId
        )->count();

        $pendingCount = Application::where('user_id', $userId)
            ->where('status', 'submitted')
            ->count();

        $acceptedCount = Application::where('user_id', $userId)
            ->where('status', 'accepted')
            ->count();

        return view('applications.index', compact(
            'applications',
            'totalApplications',
            'pendingCount',
            'acceptedCount'
        ));
    }

    /**
     * Mengunduh CV dengan pemeriksaan hak akses.
     */
    public function downloadCv(int $id)
    {
        $application = Application::with([
            'jobVacancy.company'
        ])->findOrFail($id);

        $user = Auth::user();

        // Talenta hanya boleh mengakses CV milik lamarannya sendiri.
        $isOwner = $user->role === 'talenta'
            && (int) $application->user_id === (int) $user->id;

        // Perusahaan hanya boleh mengakses CV pelamar lowongan miliknya.
        $isCompanyOwner = $user->role === 'perusahaan'
            && $application->jobVacancy
            && $application->jobVacancy->company
            && (int) $application->jobVacancy->company->user_id === (int) $user->id;

        abort_unless($isOwner || $isCompanyOwner, 403);

        abort_unless($application->cv_file, 404);

        abort_unless(
            Storage::disk('local')->exists($application->cv_file),
            404,
            'File CV tidak ditemukan.'
        );

        return Storage::disk('local')->download(
            $application->cv_file,
            'CV-Pelamar-' . $application->user_id . '.pdf'
        );
    }
}
