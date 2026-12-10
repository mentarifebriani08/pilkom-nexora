
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#7c9b88]">
                ADMIN PRODI / MANAJEMEN
            </p>
            <h2 class="text-2xl font-extrabold text-[#183f34]">
                Rekapitulasi Lamaran
            </h2>
            <p class="text-sm text-gray-500">
                Pantau dan kelola seluruh aktivitas lamaran kerja talenta NEXORA.
            </p>
        </div>
    </x-slot>

    <div class="space-y-6 py-6">

        {{-- HEADER --}}
        <div class="relative overflow-hidden rounded-3xl bg-[#123d32] p-7 text-white shadow-lg">
            <div class="relative z-10 max-w-2xl">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#c8e6a0]">
                    APPLICATION MANAGEMENT
                </p>
                <h1 class="mt-3 text-2xl font-extrabold md:text-3xl">
                    Rekapitulasi Lamaran Kerja
                </h1>
                <p class="mt-3 text-sm leading-6 text-[#d5e5d9]">
                    Lihat perkembangan proses rekrutmen, pantau status lamaran,
                    dan temukan informasi pelamar berdasarkan lowongan yang tersedia.
                </p>
            </div>

            <div class="pointer-events-none absolute -right-10 -top-16 h-64 w-64 rounded-full border-[35px] border-white/5"></div>
            <div class="pointer-events-none absolute -bottom-24 right-40 h-48 w-48 rounded-full bg-[#c8e6a0]/10 blur-2xl"></div>
        </div>

        {{-- STATISTIK --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

            <div class="rounded-2xl border border-[#e5ebe4] bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Total Lamaran</p>
                <div class="mt-3 flex items-end justify-between">
                    <h3 class="text-3xl font-extrabold text-[#183f34]">
                        {{ $totalLamaran }}
                    </h3>
                    <div class="rounded-xl bg-[#eaf3e8] p-3 text-[#47775a]">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                  d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-2 text-xs text-gray-400">Seluruh data lamaran</p>
            </div>

            <div class="rounded-2xl border border-[#e5ebe4] bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Sedang Ditinjau</p>
                <div class="mt-3 flex items-end justify-between">
                    <h3 class="text-3xl font-extrabold text-blue-700">
                        {{ $statusLamaran['reviewed'] ?? 0 }}
                    </h3>
                    <div class="rounded-xl bg-blue-50 p-3 text-blue-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-2 text-xs text-gray-400">Lamaran dalam peninjauan</p>
            </div>

            <div class="rounded-2xl border border-[#e5ebe4] bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Kandidat Terpilih</p>
                <div class="mt-3 flex items-end justify-between">
                    <h3 class="text-3xl font-extrabold text-amber-600">
                        {{ $statusLamaran['shortlisted'] ?? 0 }}
                    </h3>
                    <div class="rounded-xl bg-amber-50 p-3 text-amber-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                  d="M5 3h14v18l-7-4-7 4V3z"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-2 text-xs text-gray-400">Kandidat yang lolos seleksi awal</p>
            </div>

            <div class="rounded-2xl border border-[#e5ebe4] bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Diterima</p>
                <div class="mt-3 flex items-end justify-between">
                    <h3 class="text-3xl font-extrabold text-emerald-700">
                        {{ $statusLamaran['accepted'] ?? 0 }}
                    </h3>
                    <div class="rounded-xl bg-emerald-50 p-3 text-emerald-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                  d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-2 text-xs text-gray-400">Pelamar yang diterima</p>
            </div>

        </div>

        {{-- TABEL LAMARAN --}}
        <div class="overflow-hidden rounded-2xl border border-[#e5ebe4] bg-white shadow-sm">

            <div class="border-b border-[#edf1eb] p-6">
                <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                    <div>
                        <h3 class="text-lg font-bold text-[#183f34]">
                            Data Seluruh Lamaran
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Daftar lamaran kerja yang masuk ke sistem NEXORA.
                        </p>
                    </div>

                    <span class="w-fit rounded-full bg-[#edf4e9] px-4 py-2 text-xs font-semibold text-[#47775a]">
                        {{ $lamaran->total() }} Data Lamaran
                    </span>
                </div>

                {{-- SEARCH DAN FILTER --}}
                <form method="GET" action="{{ route('admin.applications.index') }}"
                      class="mt-5 grid grid-cols-1 gap-3 md:grid-cols-3">

                    <div class="md:col-span-2">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari nama talenta, lowongan, atau perusahaan..."
                            class="w-full rounded-xl border-[#e1e8df] text-sm focus:border-[#47775a] focus:ring-[#47775a]"
                        >
                    </div>

                    <div class="flex gap-2">
                        <select
                            name="status"
                            class="min-w-0 flex-1 rounded-xl border-[#e1e8df] text-sm focus:border-[#47775a] focus:ring-[#47775a]"
                        >
                            <option value="">Semua Status</option>
                            <option value="submitted" @selected(request('status') === 'submitted')>Terkirim</option>
                            <option value="reviewed" @selected(request('status') === 'reviewed')>Ditinjau</option>
                            <option value="shortlisted" @selected(request('status') === 'shortlisted')>Kandidat Terpilih</option>
                            <option value="interview" @selected(request('status') === 'interview')>Wawancara</option>
                            <option value="accepted" @selected(request('status') === 'accepted')>Diterima</option>
                            <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
                        </select>

                        <button type="submit"
                                class="rounded-xl bg-[#123d32] px-5 py-2 text-sm font-semibold text-white transition hover:bg-[#1b5545]">
                            Cari
                        </button>
                    </div>
                </form>
            </div>

            {{-- TABEL --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] text-left text-sm">
                    <thead class="bg-[#f5f8f3] text-xs uppercase tracking-wider text-[#668071]">
                        <tr>
                            <th class="px-6 py-4">Talenta</th>
                            <th class="px-6 py-4">Lowongan</th>
                            <th class="px-6 py-4">Perusahaan</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#edf1eb]">
                        @forelse ($lamaran as $item)
                            @php
                                $statusLabel = [
                                    'submitted' => 'Terkirim',
                                    'reviewed' => 'Ditinjau',
                                    'shortlisted' => 'Kandidat Terpilih',
                                    'interview' => 'Wawancara',
                                    'accepted' => 'Diterima',
                                    'rejected' => 'Ditolak',
                                ];

                                $statusClass = [
                                    'submitted' => 'bg-gray-100 text-gray-700',
                                    'reviewed' => 'bg-blue-100 text-blue-700',
                                    'shortlisted' => 'bg-amber-100 text-amber-700',
                                    'interview' => 'bg-purple-100 text-purple-700',
                                    'accepted' => 'bg-emerald-100 text-emerald-700',
                                    'rejected' => 'bg-red-100 text-red-700',
                                ];
                            @endphp

                            <tr class="transition hover:bg-[#fafcf9]">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-[#234b3c]">
                                        {{ $item->nama_talenta }}
                                    </p>
                                    <p class="mt-1 text-xs text-gray-400">
                                        {{ $item->email_talenta }}
                                    </p>
                                    <p class="mt-1 text-[11px] text-gray-400">
                                        ID Lamaran #{{ $item->id }}
                                    </p>
                                </td>

                                <td class="px-6 py-4 font-medium text-gray-700">
                                    {{ $item->judul_lowongan }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $item->nama_perusahaan }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $item->tanggal_lamaran
                                        ? \Carbon\Carbon::parse($item->tanggal_lamaran)->format('d M Y')
                                        : '-' }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-semibold {{ $statusClass[$item->status] ?? 'bg-gray-100 text-gray-600' }}">
                                        {{ $statusLabel[$item->status] ?? ucfirst($item->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-16 text-center">
                                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#edf4e9] text-[#47775a]">
                                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                                  d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                                        </svg>
                                    </div>
                                    <p class="mt-4 font-semibold text-[#234b3c]">
                                        Belum ada data lamaran
                                    </p>
                                    <p class="mt-1 text-sm text-gray-400">
                                        Data lamaran akan muncul di sini.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if ($lamaran->hasPages())
                <div class="border-t border-[#edf1eb] px-6 py-4">
                    {{ $lamaran->links() }}
                </div>
            @endif

        </div>

        <div class="text-center text-xs text-gray-400">
            PILKOM NEXORA &middot; Digital Talent Ecosystem
        </div>

    </div>
</x-app-layout>
