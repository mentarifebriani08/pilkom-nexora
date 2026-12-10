<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Models\Company;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'jenis_akun' => ['required', 'in:talenta,perusahaan'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $role = $validated['jenis_akun'];

        $user = User::create([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'password' => Hash::make($validated['password']),
            'role' => $role,
            'jenis_talenta' => null,
        ]);

        // Membuat data awal perusahaan
        if ($role === 'perusahaan') {
            Company::create([
                'user_id' => $user->id,
                'nama_perusahaan' => $validated['name'],
                'status_verifikasi' => 'pending',
            ]);
        }

        event(new Registered($user));

        Auth::login($user);

        if ($role === 'perusahaan') {
            return redirect()
                ->route('companies.index')
                ->with('success', 'Akun berhasil dibuat. Silakan lengkapi profil perusahaan.');
        }

        return redirect(RouteServiceProvider::HOME);
    }
}
