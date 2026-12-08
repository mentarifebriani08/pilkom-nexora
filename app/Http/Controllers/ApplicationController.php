<?php
namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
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

        $totalApplications = Application::where('user_id', $userId)
            ->count();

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
}
