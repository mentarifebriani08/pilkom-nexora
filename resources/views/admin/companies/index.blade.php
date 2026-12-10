
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#7c9b88]">
                ADMIN PRODI / MANAJEMEN
            </p>
            <h2 class="text-2xl font-bold text-[#183d32]">
                Verifikasi Perusahaan
            </h2>
            <p class="text-sm text-gray-500">
                Kelola pendaftaran dan validasi akun perusahaan NEXORA.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#f7f8f2] py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-semibold text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- JUDUL --}}
            <div class="mb-7 flex flex-col justify-between gap-4 md:flex-row md:items-center">
                <div>
                    <h3 class="text-xl font-bold text-[#183d32]">
                        Daftar Perusahaan
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Periksa identitas dan informasi perusahaan sebelum memberikan persetujuan.
                    </p>
                </div>

                <a href="{{ route('dashboard') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-[#dce5dc] bg-white px-5 py-3 text-sm font-semibold text-[#315c49] transition hover:bg-[#edf3eb]">
                    Kembali ke Dashboard
                </a>
            </div>

            {{-- RINGKASAN STATUS --}}
            <div class="mb-7 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                <div class="rounded-2xl border border-[#e8e9df] bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Total Perusahaan</p>
                    <p class="mt-2 text-3xl font-bold text-[#183d32]">
                        {{ $totalCompanies }}
                    </p>
                    <p class="mt-1 text-xs text-gray-400">Seluruh pendaftar</p>
                </div>

                <div class="rounded-2xl border border-amber-100 bg-amber-50 p-5">
                    <p class="text-sm font-medium text-amber-700">Menunggu Verifikasi</p>
                    <p class="mt-2 text-3xl font-bold text-amber-800">
                        {{ $pendingCompanies }}
                    </p>
                    <p class="mt-1 text-xs text-amber-700">Perlu ditinjau</p>
                </div>

                <div class="rounded-2xl border border-green-100 bg-green-50 p-5">
                    <p class="text-sm font-medium text-green-700">Terverifikasi</p>
                    <p class="mt-2 text-3xl font-bold text-green-800">
                        {{ $verifiedCompanies }}
                    </p>
                    <p class="mt-1 text-xs text-green-700">Perusahaan disetujui</p>
                </div>

                <div class="rounded-2xl border border-red-100 bg-red-50 p-5">
                    <p class="text-sm font-medium text-red-700">Ditolak</p>
                    <p class="mt-2 text-3xl font-bold text-red-800">
                        {{ $rejectedCompanies }}
                    </p>
                    <p class="mt-1 text-xs text-red-700">Pendaftaran ditolak</p>
                </div>

            </div>

            {{-- DAFTAR PERUSAHAAN --}}
            <div class="overflow-hidden rounded-2xl border border-[#e8e9df] bg-white shadow-sm">

                <div class="border-b border-[#edf0e9] px-6 py-5">
                    <h3 class="font-bold text-[#183d32]">
                        Data Pendaftaran Perusahaan
                    </h3>
                    <p class="mt-1 text-xs text-gray-500">
                        Pendaftar yang menunggu verifikasi ditampilkan terlebih dahulu.
                    </p>
                </div>

                @forelse ($companies as $company)

                    <div class="border-b border-[#edf0e9] p-6 last:border-b-0">

                        <div class="flex flex-col justify-between gap-6 lg:flex-row">

                            {{-- IDENTITAS PERUSAHAAN --}}
                            <div class="flex min-w-0 gap-4">

                                {{-- LOGO --}}
                                <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-[#e8e9df] bg-[#edf3eb]">

                                    @if ($company->logo)
                                        <img
                                            src="{{ $company->logo }}"
                                            alt="Logo {{ $company->nama_perusahaan }}"
                                            class="h-full w-full object-contain p-1"
                                            loading="lazy"
                                        >
                                    @else
                                        <span class="text-2xl font-bold text-[#315c49]">
                                            {{ strtoupper(substr($company->nama_perusahaan, 0, 1)) }}
                                        </span>
                                    @endif

                                </div>

                                {{-- INFORMASI --}}
                                <div class="min-w-0 flex-1">

                                    <h4 class="text-lg font-bold text-[#183d32]">
                                        {{ $company->nama_perusahaan }}
                                    </h4>

                                    <p class="mt-1 text-sm font-medium text-[#66816f]">
                                        {{ $company->bidang_industri ?: 'Bidang industri belum diisi' }}
                                    </p>

                                    <div class="mt-4 grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">

                                        <div>
                                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                                Email Pendaftar
                                            </p>
                                            <p class="mt-1 break-all font-medium text-gray-700">
                                                {{ $company->user?->email ?? 'Email tidak tersedia' }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                                Tanggal Pendaftaran
                                            </p>
                                            <p class="mt-1 font-medium text-gray-700">
                                                {{ $company->created_at?->format('d M Y') ?? '-' }}
                                            </p>
                                        </div>

                                        <div class="sm:col-span-2">
                                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                                Alamat Perusahaan
                                            </p>
                                            <p class="mt-1 text-gray-700">
                                                {{ $company->alamat ?: 'Alamat belum diisi' }}
                                            </p>
                                        </div>

                                        <div class="sm:col-span-2">
                                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                                Website
                                            </p>

                                            @if ($company->website)
                                                <a href="{{ $company->website }}"
                                                   target="_blank"
                                                   rel="noopener noreferrer"
                                                   class="mt-1 inline-block break-all font-medium text-[#39765a] hover:underline">
                                                    {{ $company->website }}
                                                </a>
                                            @else
                                                <p class="mt-1 text-gray-500">Belum tersedia</p>
                                            @endif
                                        </div>

                                    </div>

                                    @if ($company->deskripsi)
                                        <div class="mt-4 rounded-xl bg-[#f7f8f2] p-4">
                                            <p class="text-xs font-bold uppercase tracking-wide text-gray-400">
                                                Deskripsi Perusahaan
                                            </p>
                                            <p class="mt-2 text-sm leading-relaxed text-gray-600">
                                                {{ $company->deskripsi }}
                                            </p>
                                        </div>
                                    @endif

                                </div>
                            </div>

                            {{-- STATUS DAN AKSI --}}
                            <div class="flex shrink-0 flex-col gap-4 lg:w-44 lg:items-end">

                                <div>
                                    @if ($company->status_verifikasi === 'verified')
                                        <span class="inline-flex rounded-full bg-green-100 px-4 py-2 text-xs font-bold text-green-700">
                                            Terverifikasi
                                        </span>
                                    @elseif ($company->status_verifikasi === 'rejected')
                                        <span class="inline-flex rounded-full bg-red-100 px-4 py-2 text-xs font-bold text-red-700">
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-amber-100 px-4 py-2 text-xs font-bold text-amber-700">
                                            Menunggu Verifikasi
                                        </span>
                                    @endif
                                </div>

                                <div class="flex flex-wrap gap-2 lg:flex-col lg:w-full">

                                    @if ($company->status_verifikasi !== 'verified')
                                        <form
                                            action="{{ route('admin.companies.update-verification', $company->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menyetujui perusahaan ini?')"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden"
                                                   name="status_verifikasi"
                                                   value="verified">

                                            <button
                                                type="submit"
                                                class="w-full rounded-xl bg-[#245c43] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#174631]"
                                            >
                                                Verifikasi
                                            </button>
                                        </form>
                                    @endif

                                    @if ($company->status_verifikasi !== 'rejected')
                                        <form
                                            action="{{ route('admin.companies.update-verification', $company->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menolak perusahaan ini?')"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden"
                                                   name="status_verifikasi"
                                                   value="rejected">

                                            <button
                                                type="submit"
                                                class="w-full rounded-xl border border-red-200 bg-white px-4 py-2.5 text-xs font-bold text-red-600 transition hover:bg-red-50"
                                            >
                                                Tolak
                                            </button>
                                        </form>
                                    @endif

                                </div>

                            </div>

                        </div>
                    </div>

                @empty

                    <div class="px-6 py-16 text-center">
                        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-[#edf3eb] text-2xl">
                            🏢
                        </div>

                        <h4 class="font-bold text-[#183d32]">
                            Belum Ada Perusahaan
                        </h4>

                        <p class="mt-2 text-sm text-gray-500">
                            Data perusahaan yang mendaftar akan muncul di halaman ini.
                        </p>
                    </div>

                @endforelse

                {{-- PAGINATION --}}
                @if ($companies->hasPages())
                    <div class="border-t border-[#edf0e9] px-6 py-5">
                        {{ $companies->links() }}
                    </div>
                @endif

            </div>

            <p class="mt-5 text-center text-xs text-gray-400">
                NEXORA · Admin Prodi Management
            </p>

        </div>
    </div>
</x-app-layout>
