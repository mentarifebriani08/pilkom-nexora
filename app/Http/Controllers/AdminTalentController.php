<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminTalentController extends Controller
{
    /**
     * Menampilkan daftar seluruh talenta.
     */
    public function index(Request $request)
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin_prodi',
            403,
            'Akses hanya untuk Admin Prodi.'
        );

        $search = $request->input('search');

        $talents = User::with('talentProfile')
            ->where('role', 'talenta')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhereHas('talentProfile', function ($profile) use ($search) {
                            $profile->where('nim', 'like', "%{$search}%")
                                ->orWhere('program_studi', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.talents.index', compact(
            'talents',
            'search'
        ));
    }

    /**
     * Menampilkan detail satu talenta.
     */
    public function show($id)
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin_prodi',
            403,
            'Akses hanya untuk Admin Prodi.'
        );

        $talent = User::where('role', 'talenta')
            ->with([
                'talentProfile.portfolios',
                'talentProfile.certifications',
                'talentProfile.talentCompetencies.competency',
            ])
            ->findOrFail($id);

        return view('admin.talents.show', compact('talent'));
    }
}
