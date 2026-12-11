
<x-app-layout>
    <div class="min-h-screen bg-[#f5f7f2] py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="mb-8">
                <a href="{{ route('admin.vacancies.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-green-700 hover:text-green-900">
                    <span>&larr;</span>
                    Kembali ke Daftar Lowongan
                </a>

                <div class="mt-5 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-widest text-green-700">
                            Admin Prodi / Manajemen Lowongan
                        </p>
                        <h1 class="mt-2 text-3xl font-bold text-gray-800">
                            Detail Lowongan
                        </h1>
                        <p class="mt-2 text-sm text-gray-500">
                            Periksa informasi dan lakukan verifikasi lowongan kerja.
                        </p>
                    </div>
                </div>
            </div>

            {{-- NOTIFIKASI --}}
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                    <p class="font-bold">Terdapat kesalahan:</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                {{-- INFORMASI UTAMA --}}
                <div class="space-y-6 lg:col-span-2">

                    <div class="rounded-2xl border border-green-100 bg-white p-6 shadow-sm">
                        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-green-700">
                                    Informasi Lowongan
                                </p>

                                <h2 class="mt-3 text-2xl font-bold text-gray-800">
                                    {{ $vacancy->judul_lowongan }}
                                </h2>

                                <p class="mt-2 text-sm text-gray-500">
                                    {{ $vacancy->company->nama_perusahaan ?? 'Perusahaan tidak tersedia' }}
                                </p>
                            </div>

                            <div class="flex flex-wrap gap-2">
                                @if ($vacancy->status_verifikasi === 'pending')
                                    <span class="rounded-full bg-yellow-100 px-3 py-1.5 text-xs font-semibold text-yellow-700">
                                        Menunggu Verifikasi
                                    </span>
                                @elseif (in_array($vacancy->status_verifikasi, ['approved', 'verified']))
                                    <span class="rounded-full bg-green-100 px-3 py-1.5 text-xs font-semibold text-green-700">
                                        Terverifikasi
                                    </span>
                                @elseif ($vacancy->status_verifikasi === 'rejected')
                                    <span class="rounded-full bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-700">
                                        Ditolak
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="my-6 border-t border-gray-100"></div>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                            <div>
                                <p class="text-xs font-medium text-gray-400">Jenis Pekerjaan</p>
                                <p class="mt-1 font-semibold text-gray-700">
                                    {{ $vacancy->jenis_pekerjaan ?? '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-medium text-gray-400">Lokasi</p>
                                <p class="mt-1 font-semibold text-gray-700">
                                    {{ $vacancy->lokasi ?? '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-medium text-gray-400">Tanggal Publikasi</p>
                                <p class="mt-1 font-semibold text-gray-700">
                                    {{ $vacancy->tanggal_publikasi ? \Carbon\Carbon::parse($vacancy->tanggal_publikasi)->format('d M Y') : 'Belum dipublikasikan' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-medium text-gray-400">Batas Lamaran</p>
                                <p class="mt-1 font-semibold text-gray-700">
                                    {{ $vacancy->batas_lamaran ? \Carbon\Carbon::parse($vacancy->batas_lamaran)->format('d M Y') : '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-medium text-gray-400">Status Publikasi</p>
                                <p class="mt-1 font-semibold capitalize text-gray-700">
                                    {{ $vacancy->status ?? '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-medium text-gray-400">Jumlah Pelamar</p>
                                <p class="mt-1 font-semibold text-gray-700">
                                    {{ $vacancy->applications->count() }} Pelamar
                                </p>
                            </div>

                        </div>
                    </div>

                    {{-- DESKRIPSI --}}
                    <div class="rounded-2xl border border-green-100 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-bold text-gray-800">
                            Deskripsi Pekerjaan
                        </h3>

                        <div class="mt-4 whitespace-pre-line text-sm leading-7 text-gray-600">{{ $vacancy->deskripsi ?? 'Belum ada deskripsi.' }}</div>
                    </div>

                    {{-- KUALIFIKASI --}}
                    <div class="rounded-2xl border border-green-100 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-bold text-gray-800">
                            Kualifikasi
                        </h3>

                        <div class="mt-4 whitespace-pre-line text-sm leading-7 text-gray-600">{{ $vacancy->kualifikasi ?? 'Belum ada kualifikasi.' }}</div>
                    </div>

                    {{-- KOMPETENSI --}}
                    <div class="rounded-2xl border border-green-100 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-bold text-gray-800">
                            Kompetensi yang Dibutuhkan
                        </h3>

                        @forelse ($vacancy->competencies as $competency)
                            <div class="mt-4 flex flex-col justify-between gap-2 rounded-xl bg-[#f7f9f5] p-4 sm:flex-row sm:items-center">
                                <div>
                                    <p class="font-semibold text-gray-800">
                                        {{ $competency->nama_kompetensi ?? $competency->nama ?? $competency->name ?? 'Kompetensi' }}
                                    </p>

                                    @if ($competency->pivot->is_mandatory ?? false)
                                        <span class="mt-1 inline-block text-xs font-medium text-red-600">
                                            Kompetensi wajib
                                        </span>
                                    @else
                                        <span class="mt-1 inline-block text-xs text-gray-500">
                                            Kompetensi tambahan
                                        </span>
                                    @endif
                                </div>

                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                    Level {{ $competency->pivot->required_level ?? '-' }}
                                </span>
                            </div>
                        @empty
                            <p class="mt-4 text-sm text-gray-500">
                                Belum ada kompetensi yang ditentukan.
                            </p>
                        @endforelse
                    </div>

                </div>

                {{-- SIDEBAR --}}
                <div class="space-y-6">

                    {{-- INFORMASI PERUSAHAAN --}}
                    <div class="rounded-2xl border border-green-100 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-bold text-gray-800">
                            Informasi Perusahaan
                        </h3>

                        <div class="mt-5 space-y-4">
                            <div>
                                <p class="text-xs text-gray-400">Nama Perusahaan</p>
                                <p class="mt-1 font-semibold text-gray-700">
                                    {{ $vacancy->company->nama_perusahaan ?? '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-400">Bidang Industri</p>
                                <p class="mt-1 font-semibold text-gray-700">
                                    {{ $vacancy->company->bidang_industri ?? '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-400">Alamat</p>
                                <p class="mt-1 text-sm leading-6 text-gray-700">
                                    {{ $vacancy->company->alamat ?? '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-400">Website</p>
                                @if ($vacancy->company && $vacancy->company->website)
                                    <a href="{{ $vacancy->company->website }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="mt-1 break-all text-sm font-semibold text-green-700 hover:underline">
                                        {{ $vacancy->company->website }}
                                    </a>
                                @else
                                    <p class="mt-1 text-sm text-gray-700">-</p>
                                @endif
                            </div>

                            <div>
                                <p class="text-xs text-gray-400">Status Perusahaan</p>
                                <p class="mt-1 font-semibold capitalize text-gray-700">
                                    {{ $vacancy->company->status_verifikasi ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- CATATAN VERIFIKASI --}}
                    @if ($vacancy->catatan_verifikasi)
                        <div class="rounded-2xl border border-yellow-200 bg-yellow-50 p-6">
                            <h3 class="font-bold text-gray-800">
                                Catatan Verifikasi
                            </h3>

                            <p class="mt-3 whitespace-pre-line text-sm leading-6 text-gray-600">{{ $vacancy->catatan_verifikasi }}</p>
                        </div>
                    @endif

                </div>
            </div>

            {{-- FORM VERIFIKASI --}}
            @if ($vacancy->status_verifikasi === 'pending')
                <div class="mt-8 rounded-2xl border border-green-200 bg-white p-6 shadow-sm">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-green-700">
                            Tindakan Admin
                        </p>

                        <h3 class="mt-2 text-xl font-bold text-gray-800">
                            Verifikasi Lowongan
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Pastikan informasi lowongan sudah sesuai sebelum memberikan keputusan.
                            Jika menolak lowongan, berikan catatan sebagai alasan penolakan.
                        </p>
                    </div>

                    <form method="POST"
                          action="{{ route('admin.vacancies.verify', $vacancy->id) }}"
                          class="mt-6 space-y-5">

                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="catatan_verifikasi"
                                   class="mb-2 block text-sm font-semibold text-gray-700">
                                Catatan Verifikasi
                            </label>

                            <textarea
                                id="catatan_verifikasi"
                                name="catatan_verifikasi"
                                rows="4"
                                class="w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-green-500 focus:ring-green-500"
                                placeholder="Tuliskan alasan jika lowongan ditolak...">{{ old('catatan_verifikasi') }}</textarea>

                            @error('catatan_verifikasi')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <button
                                type="submit"
                                name="status_verifikasi"
                                value="approved"
                                class="rounded-xl bg-green-700 px-6 py-3 text-sm font-semibold text-white transition hover:bg-green-800">
                                Setujui Lowongan
                            </button>

                            <button
                                type="submit"
                                name="status_verifikasi"
                                value="rejected"
                                class="rounded-xl bg-red-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-red-700">
                                Tolak Lowongan
                            </button>
                        </div>
                    </form>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
