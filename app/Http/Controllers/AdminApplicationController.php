<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminApplicationController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin_prodi',
            403,
            'Akses hanya untuk Admin Prodi.'
        );

        // REKAP JUMLAH LAMARAN
        $totalLamaran = DB::table('applications')->count();

        $statusLamaran = DB::table('applications')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        // DATA LAMARAN
        $query = DB::table('applications')
            ->join('users', 'applications.user_id', '=', 'users.id')
            ->join('job_vacancies', 'applications.job_vacancy_id', '=', 'job_vacancies.id')
            ->join('companies', 'job_vacancies.company_id', '=', 'companies.id')
            ->select(
                'applications.id',
                'applications.tanggal_lamaran',
                'applications.status',
                'applications.catatan',
                'users.name as nama_talenta',
                'users.email as email_talenta',
                'job_vacancies.judul_lowongan',
                'companies.nama_perusahaan'
            );

        // FILTER STATUS
        if ($request->filled('status')) {
            $query->where('applications.status', $request->status);
        }

        // PENCARIAN
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('users.name', 'like', "%{$search}%")
                    ->orWhere('job_vacancies.judul_lowongan', 'like', "%{$search}%")
                    ->orWhere('companies.nama_perusahaan', 'like', "%{$search}%");
            });
        }

        $lamaran = $query
            ->orderByDesc('applications.created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.applications.index', compact(
            'totalLamaran',
            'statusLamaran',
            'lamaran'
        ));
    }
}
