
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#7c9b88]">
                ADMIN PRODI / MANAJEMEN
            </p>
            <h2 class="text-2xl font-bold text-[#203b2e]">
                Manajemen Lowongan Kerja
            </h2>
            <p class="text-sm text-gray-500">
                Pantau dan kelola informasi lowongan kerja dari seluruh perusahaan.
            </p>
        </div>
    </x-slot>

    <div class="space-y-6">

        {{-- HEADER --}}
        <div class="relative overflow-hidden rounded-3xl bg-[#234735] p-7 text-white shadow-sm">
            <div class="relative z-10 max-w-2xl">
                <p class="mb-2 text-xs font-bold uppercase tracking-[0.2em] text-[#c6dbc9]">
                    NEXORA ADMIN CENTER
                </p>

                <h3 class="text-2xl font-bold">
                    Monitoring Lowongan Kerja
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-[#d8e7dc]">
                    Kelola pemantauan lowongan kerja untuk memastikan informasi
                    peluang karier yang tersedia dapat dipantau oleh program studi.
                </p>
            </div>

            <div class="pointer-events-none absolute -right-10 -top-20 h-64 w-64 rounded-full border-[35px] border-white/5"></div>
            <div class="pointer-events-none absolute -bottom-24 right-28 h-52 w-52 rounded-full bg-white/5"></div>
        </div>

        {{-- FLASH MESSAGE --}}
        @if (session('success'))
            <div class="rounded-2xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- STATISTIK --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-2xl border border-[#e7e9df] bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Total Lowongan</p>
                    <span class="rounded-xl bg-[#edf4ef] p-2 text-[#47775a]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </span>
                </div>
                <h3 class="mt-4 text-3xl font-bold text-[#234735]">
                    {{ $totalVacancies }}
                </h3>
                <p class="mt-1 text-xs text-gray-400">Seluruh data lowongan</p>
            </div>

            <div class="rounded-2xl border border-[#e7e9df] bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Draft</p>
                    <span class="rounded-xl bg-amber-50 p-2 text-amber-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                </div>
                <h3 class="mt-4 text-3xl font-bold text-amber-600">
                    {{ $draftVacancies }}
                </h3>
                <p class="mt-1 text-xs text-gray-400">Belum dipublikasikan</p>
            </div>

            <div class="rounded-2xl border border-[#e7e9df] bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Published</p>
                    <span class="rounded-xl bg-green-50 p-2 text-green-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 13l4 4L19 7"/>
                        </svg>
                    </span>
                </div>
                <h3 class="mt-4 text-3xl font-bold text-green-700">
                    {{ $publishedVacancies }}
                </h3>
                <p class="mt-1 text-xs text-gray-400">Sudah dipublikasikan</p>
            </div>

            <div class="rounded-2xl border border-[#e7e9df] bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Closed</p>
                    <span class="rounded-xl bg-gray-100 p-2 text-gray-500">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </span>
                </div>
                <h3 class="mt-4 text-3xl font-bold text-gray-600">
                    {{ $closedVacancies }}
                </h3>
                <p class="mt-1 text-xs text-gray-400">Lowongan ditutup</p>
            </div>

        </div>

        {{-- TABEL LOWONGAN --}}
        <div class="overflow-hidden rounded-3xl border border-[#e7e9df] bg-white shadow-sm">

            <div class="border-b border-[#edf0e9] p-6">
                <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                    <div>
                        <h3 class="text-lg font-bold text-[#234735]">
                            Daftar Seluruh Lowongan
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Data lowongan yang dibuat oleh perusahaan terdaftar.
                        </p>
                    </div>

                    <form method="GET" action="{{ route('admin.vacancies.index') }}"
                          class="flex flex-col gap-2 sm:flex-row">

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari lowongan/perusahaan..."
                            class="w-full rounded-xl border-[#e2e8e2] text-sm focus:border-[#47775a] focus:ring-[#47775a] sm:w-64"
                        >

                        <select
                            name="status"
                            class="rounded-xl border-[#e2e8e2] text-sm focus:border-[#47775a] focus:ring-[#47775a]">
                            <option value="">Semua Status</option>
                            <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                            <option value="published" @selected(request('status') === 'published')>Published</option>
                            <option value="closed" @selected(request('status') === 'closed')>Closed</option>
                        </select>

                        <button type="submit"
                                class="rounded-xl bg-[#234735] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#315c43]">
                            Cari
                        </button>

                        @if(request()->filled('search') || request()->filled('status'))
                            <a href="{{ route('admin.vacancies.index') }}"
                               class="rounded-xl border border-gray-200 px-4 py-2.5 text-center text-sm font-semibold text-gray-600 hover:bg-gray-50">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] text-left">
                    <thead class="bg-[#f7f8f3]">
                        <tr class="text-xs font-bold uppercase tracking-wider text-gray-500">
                            <th class="px-6 py-4">Lowongan</th>
                            <th class="px-6 py-4">Perusahaan</th>
                            <th class="px-6 py-4">Jenis Pekerjaan</th>
                            <th class="px-6 py-4">Lokasi</th>
                            <th class="px-6 py-4">Batas Lamaran</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#edf0e9]">

                        @forelse ($vacancies as $vacancy)
                            <tr class="transition hover:bg-[#fafbf8]">

                                <td class="px-6 py-5">
                                    <p class="font-semibold text-[#234735]">
                                        {{ $vacancy->judul_lowongan }}
                                    </p>
                                    <p class="mt-1 text-xs text-gray-400">
                                        Dibuat {{ $vacancy->created_at?->format('d M Y') ?? '-' }}
                                    </p>
                                </td>

                                <td class="px-6 py-5">
                                    <p class="font-medium text-gray-700">
                                        {{ $vacancy->company?->nama_perusahaan ?? 'Perusahaan tidak tersedia' }}
                                    </p>
                                    <p class="mt-1 text-xs text-gray-400">
                                        {{ $vacancy->company?->bidang_industri ?? 'Bidang tidak tersedia' }}
                                    </p>
                                </td>

                                <td class="px-6 py-5">
                                    @php
                                        $jobTypes = [
                                            'full_time' => 'Full Time',
                                            'part_time' => 'Part Time',
                                            'internship' => 'Internship',
                                            'freelance' => 'Freelance',
                                        ];
                                    @endphp

                                    <span class="text-sm text-gray-600">
                                        {{ $jobTypes[$vacancy->jenis_pekerjaan] ?? $vacancy->jenis_pekerjaan }}
                                    </span>
                                </td>

                                <td class="px-6 py-5 text-sm text-gray-600">
                                    {{ $vacancy->lokasi ?: 'Tidak ditentukan' }}
                                </td>

                                <td class="px-6 py-5 text-sm text-gray-600">
                                    {{ $vacancy->batas_lamaran?->format('d M Y') ?? 'Tidak ditentukan' }}
                                </td>

                                <td class="px-6 py-5">
                                    @if ($vacancy->status === 'published')
                                        <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                            Published
                                        </span>
                                    @elseif ($vacancy->status === 'draft')
                                        <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                                            Draft
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                            Closed
                                        </span>
                                    @endif
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center">
                                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#edf4ef] text-[#47775a]">
                                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                        </svg>
                                    </div>

                                    <h4 class="mt-4 font-bold text-[#234735]">
                                        Belum Ada Data Lowongan
                                    </h4>

                                    <p class="mt-1 text-sm text-gray-500">
                                        Data lowongan akan muncul setelah perusahaan membuat lowongan kerja.
                                    </p>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            @if ($vacancies->hasPages())
                <div class="border-t border-[#edf0e9] px-6 py-4">
                    {{ $vacancies->links() }}
                </div>
            @endif

        </div>

        <div class="rounded-2xl border border-[#e7e9df] bg-[#f7f8f3] p-5">
            <p class="text-sm font-semibold text-[#234735]">
                Informasi Monitoring
            </p>
            <p class="mt-1 text-sm leading-relaxed text-gray-500">
                Halaman ini berfungsi untuk memantau seluruh lowongan kerja.
                Perubahan status dan pengelolaan lowongan oleh perusahaan tetap
                dilakukan melalui akun perusahaan masing-masing.
            </p>
        </div>

    </div>
</x-app-layout>
