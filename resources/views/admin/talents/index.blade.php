
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#7c9b88]">
                ADMIN PRODI / MANAJEMEN
            </p>
            <h2 class="text-2xl font-bold text-[#173f35]">
                Data Talenta
            </h2>
            <p class="text-sm text-gray-500">
                Kelola dan pantau data mahasiswa talenta Pendidikan Ilmu Komputer.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#f7f8f2] py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
                <div>
                    <h3 class="text-xl font-bold text-[#173f35]">
                        Manajemen Data Talenta
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Informasi akun dan profil seluruh talenta yang terdaftar.
                    </p>
                </div>

                <div class="rounded-2xl border border-[#dce8d9] bg-white px-5 py-3 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                        Total Talenta
                    </p>
                    <p class="mt-1 text-2xl font-bold text-[#245b45]">
                        {{ $talents->total() }}
                    </p>
                </div>
            </div>

            {{-- SEARCH --}}
            <div class="rounded-2xl border border-[#e5eadf] bg-white p-5 shadow-sm">
                <form action="{{ route('admin.talents.index') }}"
                      method="GET"
                      class="flex flex-col gap-3 sm:flex-row">

                    <div class="relative flex-1">
                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Cari nama, email, NIM, atau program studi..."
                            class="w-full rounded-xl border border-[#dce5d8] bg-[#fbfcf8] px-4 py-3 text-sm text-gray-700 outline-none transition focus:border-[#779b78] focus:ring-2 focus:ring-[#dcebd5]"
                        >
                    </div>

                    <button type="submit"
                        class="rounded-xl bg-[#245b45] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#194634]">
                        Cari Talenta
                    </button>

                    @if($search)
                        <a href="{{ route('admin.talents.index') }}"
                           class="rounded-xl border border-[#dce5d8] px-6 py-3 text-center text-sm font-semibold text-[#45634f] transition hover:bg-[#f3f7ef]">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            {{-- TABLE --}}
            <div class="overflow-hidden rounded-2xl border border-[#e5eadf] bg-white shadow-sm">

                <div class="flex flex-col justify-between gap-2 border-b border-[#edf0e9] px-6 py-5 sm:flex-row sm:items-center">
                    <div>
                        <h4 class="font-bold text-[#173f35]">
                            Daftar Mahasiswa Talenta
                        </h4>
                        <p class="mt-1 text-xs text-gray-400">
                            Data akun dan informasi profil talenta.
                        </p>
                    </div>

                    <span class="w-fit rounded-full bg-[#edf5e8] px-3 py-1 text-xs font-semibold text-[#47704b]">
                        {{ $talents->count() }} data ditampilkan
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1000px] text-left">
                        <thead class="bg-[#f5f7f1]">
                            <tr class="text-xs uppercase tracking-wider text-[#728477]">
                                <th class="px-6 py-4 font-bold">Talenta</th>
                                <th class="px-6 py-4 font-bold">NIM</th>
                                <th class="px-6 py-4 font-bold">Program Studi</th>
                                <th class="px-6 py-4 font-bold">Angkatan</th>
                                <th class="px-6 py-4 font-bold">Status Profil</th>
                                <th class="px-6 py-4 text-center font-bold">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#edf0e9]">

                            @forelse($talents as $talent)
                                @php
                                    $profile = $talent->talentProfile;

                                    $profileComplete = $profile
                                        && $profile->nim
                                        && $profile->program_studi
                                        && $profile->angkatan;
                                @endphp

                                <tr class="transition hover:bg-[#fafbf7]">

                                    {{-- IDENTITAS TALENTA --}}
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#e7f0df] font-bold text-[#356448]">
                                                {{ strtoupper(substr($talent->name, 0, 1)) }}
                                            </div>

                                            <div>
                                                <p class="font-semibold text-[#244638]">
                                                    {{ $talent->name }}
                                                </p>

                                                <p class="mt-1 text-xs text-gray-400">
                                                    {{ $talent->email }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- NIM --}}
                                    <td class="px-6 py-5 text-sm text-gray-600">
                                        {{ $profile->nim ?? '-' }}
                                    </td>

                                    {{-- PROGRAM STUDI --}}
                                    <td class="px-6 py-5 text-sm text-gray-600">
                                        {{ $profile->program_studi ?? '-' }}
                                    </td>

                                    {{-- ANGKATAN --}}
                                    <td class="px-6 py-5 text-sm text-gray-600">
                                        {{ $profile->angkatan ?? '-' }}
                                    </td>

                                    {{-- STATUS PROFIL --}}
                                    <td class="px-6 py-5">
                                        @if($profileComplete)
                                            <span class="inline-flex rounded-full bg-[#e7f4e7] px-3 py-1 text-xs font-semibold text-[#367247]">
                                                Lengkap
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-[#fff3dc] px-3 py-1 text-xs font-semibold text-[#a16b20]">
                                                Belum Lengkap
                                            </span>
                                        @endif
                                    </td>

                                    {{-- AKSI --}}
                                    <td class="px-6 py-5 text-center">
                                        <a
                                            href="{{ route('admin.talents.show', $talent->id) }}"
                                            style="background-color: #245b45; color: #ffffff;"
                                            class="inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-xs font-bold shadow-sm transition hover:opacity-90"
                                        >
                                            <svg
                                                class="h-4 w-4"
                                                fill="none"
                                                stroke="#ffffff"
                                                viewBox="0 0 24 24"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="1.8"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                                                />
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="1.8"
                                                    d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z"
                                                />
                                            </svg>

                                            <span style="color: #ffffff;">
                                                Lihat Detail
                                            </span>
                                        </a>
                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center">

                                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#f0f4eb]">
                                            <svg
                                                class="h-7 w-7 text-[#77947a]"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="1.7"
                                                    d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H4v-2a4 4 0 015-3.87m8-5a4 4 0 11-8 0 4 4 0 018 0zm-9 1a3 3 0 110-6 3 3 0 010 6z"
                                                />
                                            </svg>
                                        </div>

                                        <p class="mt-4 font-semibold text-[#244638]">
                                            Data talenta belum ditemukan
                                        </p>

                                        <p class="mt-1 text-sm text-gray-400">
                                            Coba gunakan kata kunci pencarian yang berbeda.
                                        </p>

                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                @if($talents->hasPages())
                    <div class="border-t border-[#edf0e9] px-6 py-5">
                        {{ $talents->links() }}
                    </div>
                @endif

            </div>

            {{-- INFORMATION --}}
            <div class="rounded-2xl border border-[#dce8d9] bg-[#edf4e8] p-5">
                <div class="flex gap-3">

                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white text-[#47704b]">
                        <svg
                            class="h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                            />
                        </svg>
                    </div>

                    <div>
                        <p class="text-sm font-bold text-[#315c3e]">
                            Informasi Pengelolaan Data
                        </p>

                        <p class="mt-1 text-sm leading-relaxed text-[#607966]">
                            Halaman ini menampilkan akun dengan role Talenta.
                            Status profil dihitung berdasarkan ketersediaan NIM,
                            program studi, dan angkatan. Klik Lihat Detail untuk
                            melihat informasi lengkap setiap talenta.
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
