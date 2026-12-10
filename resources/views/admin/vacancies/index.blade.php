
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#7c9b88]">
                ADMIN PRODI / MANAJEMEN
            </p>
            <h2 class="text-2xl font-bold text-[#183f33]">
                Manajemen Lowongan Kerja
            </h2>
            <p class="text-sm text-gray-500">
                Pantau dan kelola informasi lowongan kerja dari perusahaan mitra.
            </p>
        </div>
    </x-slot>

    <div class="space-y-6 py-6">

        {{-- STATISTIK --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-2xl border border-[#e5eadf] bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Total Lowongan</p>
                <div class="mt-3 flex items-end justify-between">
                    <h3 class="text-3xl font-bold text-[#183f33]">
                        {{ $totalVacancies }}
                    </h3>
                    <span class="rounded-xl bg-[#edf4e8] p-3 text-[#477453]">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                  d="M3 8h18v12H3zM8 8V5a2 2 0 012-2h4a2 2 0 012 2v3"/>
                        </svg>
                    </span>
                </div>
            </div>

            <div class="rounded-2xl border border-[#e5eadf] bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Draft</p>
                <div class="mt-3 flex items-end justify-between">
                    <h3 class="text-3xl font-bold text-gray-700">
                        {{ $draftVacancies }}
                    </h3>
                    <span class="rounded-xl bg-gray-100 p-3 text-gray-500">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                  d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                        </svg>
                    </span>
                </div>
            </div>

            <div class="rounded-2xl border border-[#e5eadf] bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Dipublikasikan</p>
                <div class="mt-3 flex items-end justify-between">
                    <h3 class="text-3xl font-bold text-emerald-700">
                        {{ $publishedVacancies }}
                    </h3>
                    <span class="rounded-xl bg-emerald-50 p-3 text-emerald-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                  d="M5 12l4 4L19 6"/>
                        </svg>
                    </span>
                </div>
            </div>

            <div class="rounded-2xl border border-[#e5eadf] bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Ditutup</p>
                <div class="mt-3 flex items-end justify-between">
                    <h3 class="text-3xl font-bold text-rose-600">
                        {{ $closedVacancies }}
                    </h3>
                    <span class="rounded-xl bg-rose-50 p-3 text-rose-500">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                  d="M6 6l12 12M18 6L6 18"/>
                        </svg>
                    </span>
                </div>
            </div>

        </div>

        {{-- TABEL LOWONGAN --}}
        <div class="overflow-hidden rounded-2xl border border-[#e5eadf] bg-white shadow-sm">

            {{-- HEADER DAN PENCARIAN --}}
            <div class="border-b border-[#edf0e9] p-5">
                <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">

                    <div>
                        <h3 class="text-lg font-bold text-[#183f33]">
                            Daftar Lowongan Kerja
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Seluruh lowongan yang terdaftar dalam sistem NEXORA.
                        </p>
                    </div>

                    <form method="GET"
                          action="{{ route('admin.vacancies.index') }}"
                          class="flex flex-col gap-2 sm:flex-row">

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari lowongan atau perusahaan..."
                            class="w-full rounded-xl border-gray-200 text-sm focus:border-[#477453] focus:ring-[#477453] sm:w-64"
                        >

                        <select
                            name="status"
                            class="rounded-xl border-gray-200 text-sm focus:border-[#477453] focus:ring-[#477453]"
                        >
                            <option value="">Semua Status</option>

                            <option value="draft" @selected(request('status') === 'draft')>
                                Draft
                            </option>

                            <option value="published" @selected(request('status') === 'published')>
                                Dipublikasikan
                            </option>

                            <option value="closed" @selected(request('status') === 'closed')>
                                Ditutup
                            </option>
                        </select>

                        <button
                            type="submit"
                            class="rounded-xl bg-[#183f33] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#285b49]"
                        >
                            Cari
                        </button>

                        @if(request()->filled('search') || request()->filled('status'))
                            <a
                                href="{{ route('admin.vacancies.index') }}"
                                class="rounded-xl border border-gray-200 px-4 py-2.5 text-center text-sm font-semibold text-gray-600 hover:bg-gray-50"
                            >
                                Reset
                            </a>
                        @endif

                    </form>
                </div>
            </div>

            {{-- TABEL --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[950px] text-left text-sm">

                    <thead class="bg-[#f5f7f1] text-xs uppercase tracking-wider text-[#6c8272]">
                        <tr>
                            <th class="px-6 py-4">Lowongan</th>
                            <th class="px-6 py-4">Perusahaan</th>
                            <th class="px-6 py-4">Jenis Pekerjaan</th>
                            <th class="px-6 py-4">Lokasi</th>
                            <th class="px-6 py-4">Batas Lamaran</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#edf0e9]">

                        @forelse($vacancies as $vacancy)

                            <tr class="transition hover:bg-[#fafbf8]">

                                {{-- JUDUL LOWONGAN YANG BISA DIKLIK --}}
                                <td class="px-6 py-4">

                                    <a
                                        href="{{ route('admin.vacancies.show', $vacancy->id) }}"
                                        class="font-semibold text-[#183f33] transition hover:text-[#477453] hover:underline"
                                    >
                                        {{ $vacancy->judul_lowongan }}
                                    </a>

                                    <p class="mt-1 text-xs text-gray-400">
                                        ID: #{{ $vacancy->id }}
                                    </p>

                                    <a
                                        href="{{ route('admin.vacancies.show', $vacancy->id) }}"
                                        class="mt-2 inline-block text-xs font-semibold text-[#7c9b88] hover:text-[#183f33]"
                                    >
                                        Lihat Detail &rarr;
                                    </a>

                                </td>

                                {{-- PERUSAHAAN --}}
                                <td class="px-6 py-4">
                                    <p class="font-medium text-gray-700">
                                        {{ $vacancy->company?->nama_perusahaan ?? 'Perusahaan tidak tersedia' }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-400">
                                        {{ $vacancy->company?->bidang_industri ?? 'Industri belum diisi' }}
                                    </p>
                                </td>

                                {{-- JENIS PEKERJAAN --}}
                                <td class="px-6 py-4">
                                    <span class="rounded-lg bg-[#edf4e8] px-3 py-1.5 text-xs font-semibold text-[#477453]">
                                        {{ ucwords(str_replace('_', ' ', $vacancy->jenis_pekerjaan ?? '-')) }}
                                    </span>
                                </td>

                                {{-- LOKASI --}}
                                <td class="px-6 py-4 text-gray-600">
                                    {{ $vacancy->lokasi ?: 'Tidak dicantumkan' }}
                                </td>

                                {{-- BATAS LAMARAN --}}
                                <td class="px-6 py-4 text-gray-600">
                                    {{ $vacancy->batas_lamaran?->format('d M Y') ?? '-' }}
                                </td>

                                {{-- STATUS --}}
                                <td class="px-6 py-4">

                                    @if($vacancy->status === 'published')
                                        <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                                            Dipublikasikan
                                        </span>

                                    @elseif($vacancy->status === 'draft')
                                        <span class="rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700">
                                            Draft
                                        </span>

                                    @else
                                        <span class="rounded-full bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700">
                                            Ditutup
                                        </span>
                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center">

                                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#edf4e8] text-[#477453]">
                                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                                  d="M3 8h18v12H3zM8 8V5a2 2 0 012-2h4a2 2 0 012 2v3"/>
                                        </svg>
                                    </div>

                                    <h4 class="mt-4 font-semibold text-[#183f33]">
                                        Belum Ada Data Lowongan
                                    </h4>

                                    <p class="mt-1 text-sm text-gray-500">
                                        Belum ada lowongan yang sesuai dengan pencarian atau filter.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if($vacancies->hasPages())
                <div class="border-t border-[#edf0e9] px-6 py-4">
                    {{ $vacancies->links() }}
                </div>
            @endif

        </div>

        {{-- INFORMASI --}}
        <div class="rounded-xl border border-[#dce9d9] bg-[#f4f8ef] p-4">
            <p class="text-sm text-[#476b50]">
                <strong>Informasi:</strong>
                Halaman ini digunakan Admin Prodi untuk memantau seluruh lowongan
                kerja yang dibuat oleh perusahaan mitra di NEXORA.
                Klik judul lowongan untuk melihat informasi lengkapnya.
            </p>
        </div>

    </div>
</x-app-layout>
