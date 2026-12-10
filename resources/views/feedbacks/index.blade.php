
<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#7c9b88]">
                NEXORA MANAGEMENT
            </p>
            <h2 class="mt-1 text-2xl font-extrabold text-[#263d32]">
                Feedback & Resource Gap Monitor
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Pantau masukan pengguna dan kebutuhan pengembangan ekosistem talenta.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-5 py-3 text-sm font-medium text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-5 py-3 text-sm text-red-700">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @php
                $isAdmin = auth()->user()->role === 'admin_prodi';
                $totalFeedback = $feedbacks->total();
                $newFeedback = $feedbacks->getCollection()->where('status', 'baru')->count();
                $completedFeedback = $feedbacks->getCollection()->where('status', 'selesai')->count();
            @endphp

            <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h3 class="text-lg font-bold text-[#263d32]">
                        {{ $isAdmin ? 'Monitoring Masukan Pengguna' : 'Feedback Saya' }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ $isAdmin
                            ? 'Kelola masukan dari talenta dan perusahaan.'
                            : 'Lihat riwayat dan perkembangan feedback yang kamu kirim.' }}
                    </p>
                </div>

                @unless ($isAdmin)
                    <a href="{{ route('feedbacks.create') }}"
                       class="inline-flex items-center justify-center rounded-xl bg-[#315b45] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#244735]">
                        + Kirim Feedback
                    </a>
                @endunless
            </div>

            @if ($isAdmin)
                <div class="mb-7 grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div class="rounded-2xl border border-[#e5e9e3] bg-white p-5 shadow-sm">
                        <p class="text-sm text-gray-500">Total Feedback</p>
                        <p class="mt-2 text-3xl font-extrabold text-[#315b45]">
                            {{ $totalFeedback }}
                        </p>
                    </div>

                    <div class="rounded-2xl border border-[#e5e9e3] bg-white p-5 shadow-sm">
                        <p class="text-sm text-gray-500">Feedback Baru di Halaman Ini</p>
                        <p class="mt-2 text-3xl font-extrabold text-amber-600">
                            {{ $newFeedback }}
                        </p>
                    </div>

                    <div class="rounded-2xl border border-[#e5e9e3] bg-white p-5 shadow-sm">
                        <p class="text-sm text-gray-500">Selesai di Halaman Ini</p>
                        <p class="mt-2 text-3xl font-extrabold text-emerald-600">
                            {{ $completedFeedback }}
                        </p>
                    </div>
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl border border-[#e5e9e3] bg-white shadow-sm">
                <div class="border-b border-[#edf0eb] px-6 py-5">
                    <h3 class="font-bold text-[#263d32]">
                        {{ $isAdmin ? 'Daftar Seluruh Feedback' : 'Riwayat Feedback' }}
                    </h3>
                </div>

                @forelse ($feedbacks as $feedback)
                    <div class="border-b border-[#edf0eb] p-6 last:border-0">
                        <div class="flex flex-col justify-between gap-4 lg:flex-row">
                            <div class="min-w-0 flex-1">
                                <div class="mb-3 flex flex-wrap items-center gap-2">
                                    <span class="rounded-full bg-[#edf4ee] px-3 py-1 text-xs font-semibold text-[#315b45]">
                                        {{ ucwords(str_replace('_', ' ', $feedback->kategori)) }}
                                    </span>

                                    @php
                                        $statusColors = [
                                            'baru' => 'bg-amber-50 text-amber-700',
                                            'ditinjau' => 'bg-blue-50 text-blue-700',
                                            'ditindaklanjuti' => 'bg-purple-50 text-purple-700',
                                            'selesai' => 'bg-emerald-50 text-emerald-700',
                                        ];
                                    @endphp

                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusColors[$feedback->status] ?? 'bg-gray-100 text-gray-600' }}">
                                        {{ ucfirst(str_replace('_', ' ', $feedback->status)) }}
                                    </span>
                                </div>

                                <h4 class="text-base font-bold text-[#263d32]">
                                    {{ $feedback->judul }}
                                </h4>

                                <p class="mt-2 whitespace-pre-line text-sm leading-6 text-gray-600">
                                    {{ $feedback->pesan }}
                                </p>

                                @if ($isAdmin)
                                    <div class="mt-4 rounded-xl bg-[#f7f8f5] p-4">
                                        <p class="text-xs font-bold uppercase tracking-wider text-gray-500">
                                            Informasi Pengirim
                                        </p>
                                        <p class="mt-1 text-sm font-semibold text-[#315b45]">
                                            {{ $feedback->user->name ?? 'Pengguna tidak tersedia' }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            {{ $feedback->user->role ?? '-' }}
                                            ·
                                            {{ $feedback->user->email ?? '-' }}
                                        </p>
                                    </div>
                                @endif

                                @if ($feedback->catatan_admin)
                                    <div class="mt-4 rounded-xl border border-[#e4eadf] bg-[#f7f8f5] p-4">
                                        <p class="text-xs font-bold uppercase tracking-wider text-[#7c9b88]">
                                            Catatan Admin Prodi
                                        </p>
                                        <p class="mt-2 text-sm leading-6 text-gray-600">
                                            {{ $feedback->catatan_admin }}
                                        </p>
                                    </div>
                                @endif

                                <p class="mt-4 text-xs text-gray-400">
                                    Dikirim pada {{ $feedback->created_at->format('d M Y, H:i') }}
                                </p>
                            </div>

                            @if ($isAdmin)
                                <div class="w-full lg:max-w-xs">
                                    <form action="{{ route('feedbacks.update', $feedback) }}"
                                          method="POST"
                                          class="space-y-3 rounded-xl border border-[#edf0eb] p-4">
                                        @csrf
                                        @method('PATCH')

                                        <div>
                                            <label class="mb-1 block text-xs font-bold text-gray-600">
                                                Status Tindak Lanjut
                                            </label>

                                            <select name="status"
                                                    required
                                                    class="w-full rounded-lg border-gray-200 text-sm focus:border-[#315b45] focus:ring-[#315b45]">
                                                <option value="baru" @selected($feedback->status === 'baru')>Baru</option>
                                                <option value="ditinjau" @selected($feedback->status === 'ditinjau')>Ditinjau</option>
                                                <option value="ditindaklanjuti" @selected($feedback->status === 'ditindaklanjuti')>Ditindaklanjuti</option>
                                                <option value="selesai" @selected($feedback->status === 'selesai')>Selesai</option>
                                            </select>
                                        </div>

                                        <div>
                                            <label class="mb-1 block text-xs font-bold text-gray-600">
                                                Catatan Admin
                                            </label>

                                            <textarea name="catatan_admin"
                                                      rows="3"
                                                      maxlength="3000"
                                                      class="w-full rounded-lg border-gray-200 text-sm focus:border-[#315b45] focus:ring-[#315b45]"
                                                      placeholder="Tuliskan tindak lanjut atau evaluasi...">{{ $feedback->catatan_admin }}</textarea>
                                        </div>

                                        <button type="submit"
                                                class="w-full rounded-lg bg-[#315b45] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#244735]">
                                            Simpan Perubahan
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-16 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#edf4ee] text-2xl text-[#315b45]">
                            ✦
                        </div>
                        <h4 class="mt-4 font-bold text-[#263d32]">
                            Belum Ada Feedback
                        </h4>
                        <p class="mt-2 text-sm text-gray-500">
                            {{ $isAdmin
                                ? 'Feedback yang dikirim pengguna akan muncul di sini.'
                                : 'Kamu belum mengirimkan feedback.' }}
                        </p>

                        @unless ($isAdmin)
                            <a href="{{ route('feedbacks.create') }}"
                               class="mt-5 inline-flex rounded-xl bg-[#315b45] px-5 py-3 text-sm font-semibold text-white hover:bg-[#244735]">
                                Kirim Feedback Pertama
                            </a>
                        @endunless
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $feedbacks->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
