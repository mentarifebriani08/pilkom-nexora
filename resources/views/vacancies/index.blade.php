
<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#7c9b88]">
                COMPANY WORKSPACE
            </p>
            <h2 class="mt-1 text-2xl font-bold text-[#203b2e]">
                Kelola Lowongan
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Kelola dan pantau lowongan pekerjaan milik perusahaan Anda.
            </p>
        </div>
    </x-slot>

    <div class="space-y-6">

        {{-- HEADER --}}
        <div class="relative overflow-hidden rounded-3xl bg-[#234735] p-7 text-white shadow-sm">
            <div class="relative z-10 max-w-2xl">
                <p class="mb-2 text-xs font-bold uppercase tracking-[0.2em] text-[#c6dbc9]">
                    NEXORA COMPANY CENTER
                </p>

                <h3 class="text-2xl font-bold">
                    Manajemen Lowongan Kerja
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-[#d8e7dc]">
                    Pantau status publikasi, perbarui informasi pekerjaan,
                    dan temukan talenta yang sesuai dengan kebutuhan perusahaan.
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

        {{-- STATUS VERIFIKASI PERUSAHAAN --}}
        @if ($company && $company->status_verifikasi !== 'verified')
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
                <p class="font-bold text-amber-800">
                    Verifikasi Perusahaan Belum Selesai
                </p>
                <p class="mt-1 text-sm leading-relaxed text-amber-700">
                    Anda dapat melihat lowongan yang sudah ada, tetapi belum dapat
                    menambahkan atau mengedit lowongan sampai perusahaan diverifikasi
                    oleh Admin Prodi.
                </p>
                <a href="{{ route('companies.index') }}"
                   class="mt-3 inline-flex text-sm font-bold text-amber-800 underline">
                    Lihat Profil Perusahaan
                </a>
            </div>
        @endif

        {{-- STATISTIK --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-2xl border border-[#e7e9df] bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Total Lowongan</p>
                <h3 class="mt-4 text-3xl font-bold text-[#234735]">
                    {{ $totalVacancies }}
                </h3>
                <p class="mt-1 text-xs text-gray-400">Lowongan perusahaan Anda</p>
            </div>

            <div class="rounded-2xl border border-[#e7e9df] bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Draft</p>
                <h3 class="mt-4 text-3xl font-bold text-amber-600">
                    {{ $draftVacancies }}
                </h3>
                <p class="mt-1 text-xs text-gray-400">Belum dipublikasikan</p>
            </div>

            <div class="rounded-2xl border border-[#e7e9df] bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Published</p>
                <h3 class="mt-4 text-3xl font-bold text-green-700">
                    {{ $publishedVacancies }}
                </h3>
                <p class="mt-1 text-xs text-gray-400">Sudah dipublikasikan</p>
            </div>

            <div class="rounded-2xl border border-[#e7e9df] bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Closed</p>
                <h3 class="mt-4 text-3xl font-bold text-gray-600">
                    {{ $closedVacancies }}
                </h3>
                <p class="mt-1 text-xs text-gray-400">Lowongan ditutup</p>
            </div>

        </div>

        {{-- DAFTAR LOWONGAN --}}
        <div class="overflow-hidden rounded-3xl border border-[#e7e9df] bg-white shadow-sm">

            <div class="flex flex-col justify-between gap-4 border-b border-[#edf0e9] p-6 sm:flex-row sm:items-center">
                <div>
                    <h3 class="text-lg font-bold text-[#234735]">
                        Daftar Lowongan Saya
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Daftar pekerjaan yang dibuat oleh perusahaan Anda.
                    </p>
                </div>

                @if ($company && $company->status_verifikasi === 'verified')
                    <a href="{{ route('vacancies.create') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#176044] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#123d32]">
                        <span class="text-lg leading-none">+</span>
                        Tambah Lowongan
                    </a>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[1050px] text-left">
                    <thead class="bg-[#f7f8f3]">
                        <tr class="text-xs font-bold uppercase tracking-wider text-gray-500">
                            <th class="px-6 py-4">Lowongan</th>
                            <th class="px-6 py-4">Jenis Pekerjaan</th>
                            <th class="px-6 py-4">Lokasi</th>
                            <th class="px-6 py-4">Batas Lamaran</th>
                            <th class="px-6 py-4">Status Lowongan</th>
                            <th class="px-6 py-4">Verifikasi</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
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

                                <td class="px-6 py-5 text-sm text-gray-600">
                                    @php
                                        $jobTypes = [
                                            'full_time' => 'Full Time',
                                            'part_time' => 'Part Time',
                                            'internship' => 'Internship',
                                            'freelance' => 'Freelance',
                                        ];
                                    @endphp

                                    {{ $jobTypes[$vacancy->jenis_pekerjaan] ?? $vacancy->jenis_pekerjaan }}
                                </td>

                                <td class="px-6 py-5 text-sm text-gray-600">
                                    {{ $vacancy->lokasi ?: 'Tidak ditentukan' }}
                                </td>

                                <td class="px-6 py-5 text-sm text-gray-600">
                                    {{ $vacancy->batas_lamaran?->format('d M Y') ?? 'Tidak ditentukan' }}
                                </td>

                                {{-- STATUS LOWONGAN --}}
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

                                {{-- STATUS VERIFIKASI --}}
                                <td class="px-6 py-5">
                                    @if ($vacancy->status_verifikasi === 'approved')
                                        <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                            Disetujui
                                        </span>
                                    @elseif ($vacancy->status_verifikasi === 'pending')
                                        <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                                            Menunggu
                                        </span>
                                    @elseif ($vacancy->status_verifikasi === 'rejected')
                                        <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="text-xs text-gray-500">
                                            -
                                        </span>
                                    @endif

                                    @if ($vacancy->status_verifikasi === 'rejected' && $vacancy->catatan_verifikasi)
                                        <p class="mt-2 max-w-[180px] text-xs leading-relaxed text-red-600">
                                            Catatan: {{ $vacancy->catatan_verifikasi }}
                                        </p>
                                    @endif
                                </td>

                                {{-- AKSI --}}
                                <td class="px-6 py-5">
                                    <div class="flex items-center justify-center gap-2">

                                        @if ($company && $company->status_verifikasi === 'verified')
                                            <a href="{{ route('vacancies.edit', $vacancy->id) }}"
                                               class="rounded-lg border border-emerald-200 px-3 py-2 text-xs font-bold text-emerald-700 transition hover:bg-emerald-50">
                                                Edit
                                            </a>

                                            <form action="{{ route('vacancies.destroy', $vacancy->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus lowongan ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="rounded-lg border border-red-200 px-3 py-2 text-xs font-bold text-red-600 transition hover:bg-red-50">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-gray-400">
                                                Tidak tersedia
                                            </span>
                                        @endif

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-16 text-center">
                                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#edf4ef] text-[#47775a]">
                                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                  d="M3 8h18v12H3zM8 8V5a2 2 0 012-2h4a2 2 0 012 2v3"/>
                                        </svg>
                                    </div>

                                    <h4 class="mt-4 font-bold text-[#234735]">
                                        Belum Ada Lowongan
                                    </h4>

                                    <p class="mt-1 text-sm text-gray-500">
                                        Lowongan yang dibuat perusahaan Anda akan muncul di sini.
                                    </p>

                                    @if ($company && $company->status_verifikasi === 'verified')
                                        <a href="{{ route('vacancies.create') }}"
                                           class="mt-4 inline-flex rounded-xl bg-[#176044] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#123d32]">
                                            Buat Lowongan Pertama
                                        </a>
                                    @endif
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

        {{-- INFORMASI --}}
        <div class="rounded-2xl border border-[#e7e9df] bg-[#f7f8f3] p-5">
            <p class="text-sm font-semibold text-[#234735]">
                Informasi Pengelolaan Lowongan
            </p>
            <p class="mt-1 text-sm leading-relaxed text-gray-500">
                Lowongan baru dan lowongan yang diperbarui akan dikirim kembali
                kepada Admin Prodi untuk proses verifikasi. Lowongan hanya dapat
                dipublikasikan setelah mendapatkan persetujuan.
            </p>
        </div>

    </div>
</x-app-layout>
