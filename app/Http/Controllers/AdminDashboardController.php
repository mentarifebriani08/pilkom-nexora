<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin_prodi',
            403,
            'Akses hanya untuk Admin Prodi.'
        );

        // STATISTIK UTAMA
        $totalTalenta = DB::table('users')
            ->where('role', 'talenta')
            ->count();

        $totalPerusahaan = DB::table('companies')->count();

        $totalLowongan = DB::table('job_vacancies')->count();

        $lowonganAktif = DB::table('job_vacancies')
            ->where('status', 'published')
            ->where(function ($query) {
                $query->whereNull('batas_lamaran')
                    ->orWhereDate('batas_lamaran', '>=', now()->toDateString());
            })
            ->count();

        $totalLamaran = DB::table('applications')->count();

        // STATUS VERIFIKASI PERUSAHAAN
        $perusahaanPending = DB::table('companies')
            ->where('status_verifikasi', 'pending')
            ->count();

        $perusahaanVerified = DB::table('companies')
            ->where('status_verifikasi', 'verified')
            ->count();

        $perusahaanRejected = DB::table('companies')
            ->where('status_verifikasi', 'rejected')
            ->count();

        // STATUS LAMARAN
        $statusLamaran = DB::table('applications')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        // LAMARAN TERBARU
        $lamaranTerbaru = DB::table('applications')
            ->join('users', 'applications.user_id', '=', 'users.id')
            ->join('job_vacancies', 'applications.job_vacancy_id', '=', 'job_vacancies.id')
            ->join('companies', 'job_vacancies.company_id', '=', 'companies.id')
            ->select(
                'applications.id',
                'applications.tanggal_lamaran',
                'applications.status',
                'users.name as nama_talenta',
                'job_vacancies.judul_lowongan',
                'companies.nama_perusahaan'
            )
            ->orderByDesc('applications.tanggal_lamaran')
            ->orderByDesc('applications.created_at')
            ->limit(5)
            ->get();

        // PERUSAHAAN TERBARU
        $perusahaanTerbaru = DB::table('companies')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        // LOWONGAN TERBARU
        $lowonganTerbaru = DB::table('job_vacancies')
            ->join('companies', 'job_vacancies.company_id', '=', 'companies.id')
            ->select(
                'job_vacancies.*',
                'companies.nama_perusahaan'
            )
            ->orderByDesc('job_vacancies.created_at')
            ->limit(5)
            ->get();

        return view('dashboard.admin', compact(
            'totalTalenta',
            'totalPerusahaan',
            'totalLowongan',
            'lowonganAktif',
            'totalLamaran',
            'perusahaanPending',
            'perusahaanVerified',
            'perusahaanRejected',
            'statusLamaran',
            'lamaranTerbaru',
            'perusahaanTerbaru',
            'lowonganTerbaru'
        ));
    }
}
