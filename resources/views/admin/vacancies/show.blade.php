
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#7c9b88]">
                ADMIN PRODI / MANAJEMEN LOWONGAN
            </p>
            <h2 class="text-2xl font-bold text-[#243c30]">
                Detail Lowongan Kerja
            </h2>
            <p class="text-sm text-gray-500">
                Informasi lengkap lowongan kerja yang terdaftar di NEXORA.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#f7f8f3] py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- NAVIGASI --}}
            <a href="{{ route('admin.vacancies.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-[#557762] transition hover:text-[#243c30]">
                <span>&larr;</span>
                Kembali ke Manajemen Lowongan
            </a>

            {{-- HEADER LOWONGAN --}}
            <div class="overflow-hidden rounded-3xl border border-[#e4eae1] bg-white shadow-sm">
                <div class="h-2 bg-[#456b53]"></div>

                <div class="p-6 md:p-8">
                    <div class="flex flex-col justify-between gap-5 md:flex-row md:items-start">
                        <div class="space-y-3">
                            <div class="flex flex-wrap items-center gap-2">
                                @if($vacancy->status === 'published')
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-700">
                                        Published
                                    </span>
                                @elseif($vacancy->status === 'draft')
                                    <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-bold text-yellow-700">
                                        Draft
                                    </span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-bold text-gray-600">
                                        Closed
                                    </span>
                                @endif

                                <span class="rounded-full bg-[#edf3ed] px-3 py-1 text-xs font-semibold text-[#557762]">
                                    {{ str_replace('_', ' ', ucfirst($vacancy->jenis_pekerjaan ?? '-')) }}
                                </span>
                            </div>

                            <h1 class="text-2xl font-bold text-[#243c30] md:text-3xl">
                                {{ $vacancy->judul_lowongan }}
                            </h1>

                            <p class="text-sm font-medium text-gray-500">
                                {{ $vacancy->company->nama_perusahaan ?? 'Perusahaan tidak tersedia' }}
                            </p>
                        </div>

                        <div class="rounded-2xl bg-[#f2f6f0] p-5 md:min-w-52">
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Total Pelamar
                            </p>
                            <p class="mt-2 text-3xl font-bold text-[#355b43]">
                                {{ $vacancy->applications->count() }}
                            </p>
                            <p class="mt-1 text-xs text-gray-500">
                                Lamaran terdaftar
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- INFORMASI UTAMA --}}
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                {{-- DETAIL LOWONGAN --}}
                <div class="space-y-6 lg:col-span-2">

                    <div class="rounded-3xl border border-[#e4eae1] bg-white p-6 shadow-sm">
                        <h3 class="mb-5 text-lg font-bold text-[#243c30]">
                            Informasi Lowongan
                        </h3>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                    Posisi
                                </p>
                                <p class="mt-2 font-semibold text-gray-700">
                                    {{ $vacancy->judul_lowongan }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                    Jenis Pekerjaan
                                </p>
                                <p class="mt-2 font-semibold text-gray-700">
                                    {{ str_replace('_', ' ', ucfirst($vacancy->jenis_pekerjaan ?? '-')) }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                    Lokasi
                                </p>
                                <p class="mt-2 font-semibold text-gray-700">
                                    {{ $vacancy->lokasi ?? 'Tidak dicantumkan' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                    Tanggal Publikasi
                                </p>
                                <p class="mt-2 font-semibold text-gray-700">
                                    {{ $vacancy->tanggal_publikasi?->format('d M Y') ?? 'Belum dipublikasikan' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                    Batas Lamaran
                                </p>
                                <p class="mt-2 font-semibold text-gray-700">
                                    {{ $vacancy->batas_lamaran?->format('d M Y') ?? 'Tidak ditentukan' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                    Status
                                </p>
                                <p class="mt-2 font-semibold text-gray-700">
                                    {{ ucfirst($vacancy->status) }}
                                </p>
                            </div>

                        </div>
                    </div>

                    {{-- DESKRIPSI --}}
                    <div class="rounded-3xl border border-[#e4eae1] bg-white p-6 shadow-sm">
                        <h3 class="mb-4 text-lg font-bold text-[#243c30]">
                            Deskripsi Pekerjaan
                        </h3>

                        <div class="whitespace-pre-line text-sm leading-7 text-gray-600">
                            {{ $vacancy->deskripsi ?: 'Belum ada deskripsi pekerjaan.' }}
                        </div>
                    </div>

                    {{-- KUALIFIKASI --}}
                    <div class="rounded-3xl border border-[#e4eae1] bg-white p-6 shadow-sm">
                        <h3 class="mb-4 text-lg font-bold text-[#243c30]">
                            Kualifikasi
                        </h3>

                        <div class="whitespace-pre-line text-sm leading-7 text-gray-600">
                            {{ $vacancy->kualifikasi ?: 'Belum ada informasi kualifikasi.' }}
                        </div>
                    </div>

                    {{-- KOMPETENSI --}}
                    <div class="rounded-3xl border border-[#e4eae1] bg-white p-6 shadow-sm">
                        <div class="mb-5 flex items-center justify-between">
                            <h3 class="text-lg font-bold text-[#243c30]">
                                Kompetensi yang Dibutuhkan
                            </h3>

                            <span class="rounded-full bg-[#edf3ed] px-3 py-1 text-xs font-bold text-[#557762]">
                                {{ $vacancy->competencies->count() }} Kompetensi
                            </span>
                        </div>

                        @forelse($vacancy->competencies as $competency)
                            <div class="mb-3 flex flex-col justify-between gap-3 rounded-2xl border border-[#edf0eb] bg-[#fafbf8] p-4 sm:flex-row sm:items-center">
                                <div>
                                    <p class="font-semibold text-gray-700">
                                        {{ $competency->nama_kompetensi ?? $competency->nama ?? 'Kompetensi' }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-500">
                                        Tingkat:
                                        {{ $competency->pivot->required_level ?? 'Tidak ditentukan' }}
                                    </p>
                                </div>

                                @if($competency->pivot->is_mandatory ?? false)
                                    <span class="w-fit rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-600">
                                        Wajib
                                    </span>
                                @else
                                    <span class="w-fit rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-600">
                                        Opsional
                                    </span>
                                @endif
                            </div>
                        @empty
                            <div class="rounded-2xl bg-[#f7f8f3] p-5 text-center text-sm text-gray-500">
                                Belum ada kompetensi yang ditentukan untuk lowongan ini.
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- INFORMASI PERUSAHAAN --}}
                <div class="space-y-6">

                    <div class="rounded-3xl border border-[#e4eae1] bg-white p-6 shadow-sm">
                        <h3 class="mb-5 text-lg font-bold text-[#243c30]">
                            Informasi Perusahaan
                        </h3>

                        <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#edf3ed] text-xl font-bold text-[#456b53]">
                            {{ strtoupper(substr($vacancy->company->nama_perusahaan ?? 'P', 0, 1)) }}
                        </div>

                        <h4 class="text-lg font-bold text-[#355b43]">
                            {{ $vacancy->company->nama_perusahaan ?? 'Perusahaan tidak tersedia' }}
                        </h4>

                        <div class="mt-5 space-y-4">

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                    Bidang Industri
                                </p>
                                <p class="mt-1 text-sm text-gray-700">
                                    {{ $vacancy->company->bidang_industri ?? 'Tidak dicantumkan' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                    Email Perusahaan
                                </p>
                                <p class="mt-1 break-words text-sm text-gray-700">
                                    {{ $vacancy->company->email ?? 'Tidak dicantumkan' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                    Alamat
                                </p>
                                <p class="mt-1 text-sm leading-6 text-gray-700">
                                    {{ $vacancy->company->alamat ?? 'Tidak dicantumkan' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                    Website
                                </p>
                                @if($vacancy->company?->website)
                                    <a href="{{ $vacancy->company->website }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="mt-1 block break-words text-sm font-semibold text-[#557762] hover:underline">
                                        {{ $vacancy->company->website }}
                                    </a>
                                @else
                                    <p class="mt-1 text-sm text-gray-700">
                                        Tidak dicantumkan
                                    </p>
                                @endif
                            </div>

                        </div>
                    </div>

                    {{-- INFORMASI SISTEM --}}
                    <div class="rounded-3xl border border-[#e4eae1] bg-[#edf3ed] p-6">
                        <h3 class="font-bold text-[#355b43]">
                            Informasi Sistem
                        </h3>

                        <div class="mt-4 space-y-3 text-sm text-gray-600">
                            <div class="flex justify-between gap-3">
                                <span>ID Lowongan</span>
                                <span class="font-semibold text-[#355b43]">
                                    #{{ $vacancy->id }}
                                </span>
                            </div>

                            <div class="flex justify-between gap-3">
                                <span>Dibuat</span>
                                <span class="font-semibold text-[#355b43]">
                                    {{ $vacancy->created_at?->format('d M Y') ?? '-' }}
                                </span>
                            </div>

                            <div class="flex justify-between gap-3">
                                <span>Diperbarui</span>
                                <span class="font-semibold text-[#355b43]">
                                    {{ $vacancy->updated_at?->format('d M Y') ?? '-' }}
                                </span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
