<?php
namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobVacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class JobBoardController extends Controller
{
    private function checkTalentRole(): void
    {
        abort_unless(
            Auth::user()->role === 'talenta',
            403,
            'Fitur ini hanya dapat diakses oleh akun talenta.'
        );
    }

    public function index(Request $request)
    {
        $this->checkTalentRole();

        $query = JobVacancy::with([
            'company',
            'competencies',
        ])
        ->where('status', 'published')
        ->where(function ($query) {
            $query->whereNull('batas_lamaran')
                ->orWhereDate('batas_lamaran', '>=', today());
        });

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('judul_lowongan', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%")
                    ->orWhereHas('company', function ($companyQuery) use ($search) {
                        $companyQuery->where(
                            'nama_perusahaan',
                            'like',
                            "%{$search}%"
                        );
                    });
            });
        }

        if ($request->filled('jenis_pekerjaan')) {
            $query->where(
                'jenis_pekerjaan',
                $request->jenis_pekerjaan
            );
        }

        $vacancies = $query
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('job-board.index', compact('vacancies'));
    }

    public function show(int $id)
    {
        $this->checkTalentRole();

        $vacancy = JobVacancy::with([
            'company',
            'competencies',
        ])
        ->where('status', 'published')
        ->where(function ($query) {
            $query->whereNull('batas_lamaran')
                ->orWhereDate('batas_lamaran', '>=', today());
        })
        ->findOrFail($id);

        $application = Application::where(
            'job_vacancy_id',
            $vacancy->id
        )
        ->where('user_id', Auth::id())
        ->first();

        $hasApplied = $application !== null;

        return view('job-board.show', compact(
            'vacancy',
            'application',
            'hasApplied'
        ));
    }

    public function apply(Request $request, int $id)
    {
        $this->checkTalentRole();

        $vacancy = JobVacancy::where('status', 'published')
            ->where(function ($query) {
                $query->whereNull('batas_lamaran')
                    ->orWhereDate('batas_lamaran', '>=', today());
            })
            ->findOrFail($id);

        $alreadyApplied = Application::where(
            'job_vacancy_id',
            $vacancy->id
        )
        ->where('user_id', Auth::id())
        ->exists();

        if ($alreadyApplied) {
            return redirect()
                ->route('job-board.show', $vacancy->id)
                ->with('error', 'Kamu sudah pernah melamar lowongan ini.');
        }

        $validated = $request->validate([
            'cv_file' => [
                'nullable',
                'file',
                'mimes:pdf',
                'max:2048',
            ],
        ]);

        $cvPath = null;

        if ($request->hasFile('cv_file')) {
            $cvPath = $request->file('cv_file')
                ->store('cv-applications', 'public');
        }

        Application::create([
            'job_vacancy_id' => $vacancy->id,
            'user_id' => Auth::id(),
            'tanggal_lamaran' => today(),
            'status' => 'submitted',
            'cv_file' => $cvPath,
        ]);

        return redirect()
            ->route('applications.index')
            ->with('success', 'Lamaran berhasil dikirim!');
    }

    public function uploadCv(Request $request, int $id)
    {
        $this->checkTalentRole();

        // Pastikan lamaran benar-benar milik pengguna yang sedang login.
        $application = Application::where(
            'job_vacancy_id',
            $id
        )
        ->where('user_id', Auth::id())
        ->firstOrFail();

        $request->validate([
            'cv_file' => [
                'required',
                'file',
                'mimes:pdf',
                'max:2048',
            ],
        ], [
            'cv_file.required' => 'Silakan pilih file CV terlebih dahulu.',
            'cv_file.mimes' => 'File CV harus berformat PDF.',
            'cv_file.max' => 'Ukuran CV maksimal 2 MB.',
        ]);

        // Simpan file baru terlebih dahulu.
        $newCvPath = $request->file('cv_file')
            ->store('cv-applications', 'public');

        // Hapus CV lama jika sebelumnya sudah ada.
        if ($application->cv_file) {
            Storage::disk('public')->delete(
                $application->cv_file
            );
        }

        // Perbarui kolom CV pada lamaran yang sama.
        $application->update([
            'cv_file' => $newCvPath,
        ]);

        return redirect()
            ->route('job-board.show', $id)
            ->with('success', 'CV berhasil diunggah dan terhubung dengan lamaranmu.');
    }
}
