<?php
namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    // Memastikan hanya talenta dan perusahaan yang dapat mengirim feedback
    private function checkSubmitter(): void
    {
        abort_unless(
            in_array(Auth::user()->role, ['talenta', 'perusahaan']),
            403,
            'Akses hanya untuk Talenta dan Perusahaan.'
        );
    }

    // Memastikan hanya Admin Prodi yang dapat mengelola feedback
    private function checkAdmin(): void
    {
        abort_unless(
            Auth::user()->role === 'admin_prodi',
            403,
            'Akses hanya untuk Admin Prodi.'
        );
    }

    // Menampilkan daftar feedback
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin_prodi') {
            $feedbacks = Feedback::with('user')
                ->latest()
                ->paginate(10);
        } else {
            $this->checkSubmitter();

            $feedbacks = Feedback::where('user_id', $user->id)
                ->latest()
                ->paginate(10);
        }

        return view('feedbacks.index', compact('feedbacks'));
    }

    // Menampilkan formulir feedback
    public function create()
    {
        $this->checkSubmitter();

        return view('feedbacks.create');
    }

    // Menyimpan feedback baru
    public function store(Request $request)
    {
        $this->checkSubmitter();

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'pesan' => ['required', 'string', 'max:3000'],
            'kategori' => [
                'required',
                'in:layanan,lowongan,pengembangan_talenta,kebutuhan_sumber_daya,lainnya'
            ],
        ]);

        Feedback::create([
            'user_id' => Auth::id(),
            'judul' => $validated['judul'],
            'pesan' => $validated['pesan'],
            'kategori' => $validated['kategori'],
            'status' => 'baru',
        ]);

        return redirect()
            ->route('feedbacks.index')
            ->with('success', 'Feedback berhasil dikirim.');
    }

    // Memperbarui status dan catatan feedback
    public function update(Request $request, Feedback $feedback)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'status' => [
                'required',
                'in:baru,ditinjau,ditindaklanjuti,selesai'
            ],
            'catatan_admin' => ['nullable', 'string', 'max:3000'],
        ]);

        $feedback->update($validated);

        return redirect()
            ->route('feedbacks.index')
            ->with('success', 'Feedback berhasil diperbarui.');
    }
}
