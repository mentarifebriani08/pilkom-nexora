<?php
namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CompanyApplicationController extends Controller
{
    private function getCompany(): Company
    {
        abort_unless(Auth::user()->role === 'perusahaan', 403);

        return Company::where('user_id', Auth::id())->firstOrFail();
    }

    public function index()
    {
        $company = $this->getCompany();

        $applications = Application::with([
            'user.talentProfile',
            'jobVacancy',
        ])
            ->whereHas('jobVacancy', function ($query) use ($company) {
                $query->where('company_id', $company->id);
            })
            ->latest()
            ->paginate(10);

        $totalApplications = Application::whereHas(
            'jobVacancy',
            fn ($query) => $query->where('company_id', $company->id)
        )->count();

        $pendingCount = Application::whereHas(
            'jobVacancy',
            fn ($query) => $query->where('company_id', $company->id)
        )->where('status', 'submitted')->count();

        $acceptedCount = Application::whereHas(
            'jobVacancy',
            fn ($query) => $query->where('company_id', $company->id)
        )->where('status', 'accepted')->count();

        return view('company-applications.index', compact(
            'applications',
            'totalApplications',
            'pendingCount',
            'acceptedCount'
        ));
    }

    public function show($id)
    {
        $company = $this->getCompany();

        $application = Application::with([
            'user.talentProfile.competencies',
            'user.talentProfile.portfolios',
            'user.talentProfile.certifications',
            'jobVacancy',
        ])
            ->whereHas('jobVacancy', function ($query) use ($company) {
                $query->where('company_id', $company->id);
            })
            ->findOrFail($id);

        return view('company-applications.show', compact('application'));
    }

    public function update(Request $request, $id)
    {
        $company = $this->getCompany();

        $application = Application::whereHas(
            'jobVacancy',
            function ($query) use ($company) {
                $query->where('company_id', $company->id);
            }
        )->findOrFail($id);

        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'submitted',
                    'reviewed',
                    'shortlisted',
                    'interview',
                    'accepted',
                    'rejected',
                ]),
            ],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ]);

        $application->update($validated);

        return redirect()
            ->route('company-applications.show', $application->id)
            ->with('success', 'Status lamaran berhasil diperbarui.');
    }
}
