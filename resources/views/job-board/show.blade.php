
@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-[#f5f7f2] py-8 md:py-10">
    <div class="max-w-5xl mx-auto px-5 sm:px-6 lg:px-8">

        {{-- TOMBOL KEMBALI --}}
        <a href="{{ route('job-board.index') }}"
           class="inline-flex items-center gap-2 text-sm font-semibold text-[#176044] hover:text-[#123d32] mb-7 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali ke Daftar Lowongan
        </a>

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="mb-6 rounded-xl bg-green-100 border border-green-200 p-4 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 rounded-xl bg-red-100 border border-red-200 p-4 text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- ERROR VALIDASI --}}
        @if($errors->any())
            <div class="mb-6 rounded-xl bg-red-50 border border-red-200 p-4 text-red-700">
                <p class="font-bold mb-2">
                    Periksa kembali data yang kamu masukkan:
                </p>

                <ul class="list-disc pl-5 text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- KARTU UTAMA --}}
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

            {{-- HEADER LOWONGAN --}}
            <div class="bg-gradient-to-br from-[#123d32] to-[#176044] p-7 md:p-10 text-white">

                <div class="flex flex-wrap gap-2 mb-5">
                    <span class="px-3 py-1 rounded-full bg-lime-300 text-[#123d32] text-xs font-bold">
                        {{
                            [
                                'full_time' => 'Full Time',
                                'part_time' => 'Part Time',
                                'internship' => 'Internship',
                                'freelance' => 'Freelance'
                            ][$vacancy->jenis_pekerjaan] ?? ucfirst($vacancy->jenis_pekerjaan)
                        }}
                    </span>

                    <span class="px-3 py-1 rounded-full bg-white/15 text-white text-xs font-semibold">
                        Published
                    </span>
                </div>

                <h1 class="text-3xl md:text-4xl font-extrabold leading-tight">
                    {{ $vacancy->judul_lowongan }}
                </h1>

                <p class="text-lime-200 font-semibold text-lg mt-3">
                    {{ $vacancy->company->nama_perusahaan ?? 'Perusahaan' }}
                </p>

                <div class="flex flex-wrap gap-x-6 gap-y-3 mt-7 text-sm text-white/80">

                    <span class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 21s8-5 8-11a8 8 0 1 0-16 0c0 6 8 11 8 11z"/>
                            <circle cx="12" cy="10" r="2.5"/>
                        </svg>
                        {{ $vacancy->lokasi ?: 'Lokasi tidak dicantumkan' }}
                    </span>

                    <span class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 0 1 1 1v14H4V6a1 1 0 0 1 1-1z"/>
                        </svg>
                        {{ $vacancy->tanggal_publikasi
                            ? $vacancy->tanggal_publikasi->format('d M Y')
                            : '-' }}
                    </span>

                </div>
            </div>

            {{-- ISI DETAIL --}}
            <div class="p-7 md:p-10">

                {{-- DESKRIPSI --}}
                <section class="mb-9">
                    <h2 class="text-xl font-extrabold text-[#173f35] mb-4">
                        Deskripsi Pekerjaan
                    </h2>

                    <div class="text-gray-600 leading-8 whitespace-pre-line">
                        {{ $vacancy->deskripsi }}
                    </div>
                </section>

                <div class="border-t border-gray-100 my-8"></div>

                {{-- KUALIFIKASI --}}
                <section class="mb-9">
                    <h2 class="text-xl font-extrabold text-[#173f35] mb-4">
                        Kualifikasi
                    </h2>

                    @if($vacancy->kualifikasi)
                        <div class="text-gray-600 leading-8 whitespace-pre-line">
                            {{ $vacancy->kualifikasi }}
                        </div>
                    @else
                        <p class="text-gray-400 italic">
                            Belum ada kualifikasi khusus yang dicantumkan.
                        </p>
                    @endif
                </section>

                <div class="border-t border-gray-100 my-8"></div>

                {{-- KOMPETENSI --}}
                <section class="mb-9">
                    <h2 class="text-xl font-extrabold text-[#173f35] mb-2">
                        Kompetensi yang Dibutuhkan
                    </h2>

                    <p class="text-sm text-gray-500 mb-5">
                        Kompetensi berikut menjadi kebutuhan perusahaan untuk posisi ini.
                    </p>

                    @forelse($vacancy->competencies as $competency)
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 mb-3 rounded-xl bg-[#f5f8f4] border border-[#e5eee5]">

                            <div>
                                <p class="font-bold text-[#173f35]">
                                    {{ $competency->nama_kompetensi }}
                                </p>

                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $competency->kategori ?? 'Kompetensi' }}
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-3 py-1 rounded-full bg-white text-[#176044] text-xs font-bold border border-green-100">
                                    {{ ucfirst($competency->pivot->required_level) }}
                                </span>

                                @if($competency->pivot->is_mandatory)
                                    <span class="px-3 py-1 rounded-full bg-red-50 text-red-600 text-xs font-bold">
                                        Wajib
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-600 text-xs font-bold">
                                        Opsional
                                    </span>
                                @endif
                            </div>

                        </div>
                    @empty
                        <p class="text-gray-400 italic">
                            Belum ada kompetensi khusus yang dicantumkan.
                        </p>
                    @endforelse
                </section>

                <div class="border-t border-gray-100 my-8"></div>

                {{-- INFORMASI LAMARAN --}}
                <section class="mb-9">
                    <h2 class="text-xl font-extrabold text-[#173f35] mb-4">
                        Informasi Lamaran
                    </h2>

                    <div class="rounded-xl bg-[#f5f8f4] p-5">
                        <p class="text-sm text-gray-500">
                            Batas akhir pengajuan lamaran
                        </p>

                        <p class="text-lg font-extrabold text-[#176044] mt-1">
                            {{ $vacancy->batas_lamaran
                                ? $vacancy->batas_lamaran->format('d F Y')
                                : 'Tidak ditentukan' }}
                        </p>
                    </div>
                </section>

                <div class="border-t border-gray-100 my-8"></div>

                {{-- BAGIAN LAMARAN --}}
                <section class="rounded-2xl border border-[#dce9df] bg-[#f8faf6] p-6 md:p-8">

                    @guest

                        {{-- KHUSUS GUEST --}}
                        <div class="text-center max-w-xl mx-auto">

                            <div class="w-16 h-16 rounded-2xl bg-green-100 text-[#176044] flex items-center justify-center mx-auto mb-5">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m16-13a4 4 0 1 1-8 0 4 4 0 0 1 8 0zm2 5a4 4 0 0 1 2 3.5V19"/>
                                </svg>
                            </div>

                            <h2 class="text-2xl font-extrabold text-[#173f35]">
                                Tertarik dengan Posisi Ini?
                            </h2>

                            <p class="text-sm text-gray-500 leading-7 mt-3 mb-7">
                                Masuk atau buat akun NEXORA sebagai talenta untuk mengirim lamaran dan mengembangkan peluang kariermu.
                            </p>

                            <div class="flex flex-col sm:flex-row justify-center gap-3">

                                <a href="{{ route('login') }}"
                                   class="px-8 py-3.5 rounded-xl bg-[#176044] hover:bg-[#123d32] text-white font-bold transition shadow-sm">
                                    Masuk untuk Melamar
                                </a>

                                <a href="{{ route('register') }}"
                                   class="px-8 py-3.5 rounded-xl border border-[#176044] text-[#176044] hover:bg-green-50 font-bold transition">
                                    Daftar Akun
                                </a>

                            </div>
                        </div>

                    @else

                        @if(auth()->user()->role === 'talenta')

                            @if($hasApplied)

                                {{-- SUDAH MELAMAR --}}
                                <div class="mb-6">
                                    <div class="flex items-center gap-3 mb-3">

                                        <div class="w-11 h-11 rounded-xl bg-green-100 text-green-700 flex items-center justify-center">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </div>

                                        <div>
                                            <h3 class="text-xl font-extrabold text-[#173f35]">
                                                Kamu Sudah Melamar
                                            </h3>

                                            <p class="text-sm text-gray-500">
                                                Status:
                                                {{
                                                    [
                                                        'submitted' => 'Terkirim',
                                                        'reviewed' => 'Sedang Ditinjau',
                                                        'shortlisted' => 'Masuk Seleksi',
                                                        'interview' => 'Tahap Wawancara',
                                                        'accepted' => 'Diterima',
                                                        'rejected' => 'Belum Berhasil'
                                                    ][$application->status] ?? ucfirst($application->status)
                                                }}
                                            </p>
                                        </div>

                                    </div>

                                    <p class="text-sm text-gray-500">
                                        Lamaranmu sudah tercatat. Kamu masih bisa melengkapi atau mengganti CV.
                                    </p>
                                </div>

                                {{-- STATUS CV --}}
                                @if($application->cv_file)
                                    <div class="rounded-xl bg-green-50 border border-green-200 p-4 mb-6">
                                        <p class="text-sm font-bold text-green-800 mb-2">
                                            CV sudah terlampir
                                        </p>

                                        {{-- AKSES CV PRIVAT --}}
                                        <a href="{{ route('applications.cv', $application->id) }}"
                                           class="text-sm font-semibold text-[#176044] underline">
                                            Lihat CV yang diunggah
                                        </a>
                                    </div>
                                @else
                                    <div class="rounded-xl bg-amber-50 border border-amber-200 p-4 mb-6">
                                        <p class="text-sm font-bold text-amber-800">
                                            CV belum diunggah
                                        </p>

                                        <p class="text-sm text-amber-700 mt-1">
                                            Lengkapi lamaranmu dengan mengunggah CV dalam format PDF.
                                        </p>
                                    </div>
                                @endif

                                {{-- FORM UPLOAD CV SUSULAN --}}
                                <form action="{{ route('job-board.upload-cv', $vacancy->id) }}"
                                      method="POST"
                                      enctype="multipart/form-data">
                                    @csrf

                                    <div class="mb-5">
                                        <label for="cv_file"
                                               class="block text-sm font-bold text-gray-700 mb-2">
                                            {{ $application->cv_file ? 'Ganti CV' : 'Upload CV' }} (PDF)
                                        </label>

                                        <input
                                            type="file"
                                            name="cv_file"
                                            id="cv_file"
                                            accept=".pdf,application/pdf"
                                            required
                                            class="w-full rounded-xl border border-gray-200 bg-white p-3 text-sm"
                                        >

                                        @error('cv_file')
                                            <p class="text-red-600 text-sm mt-2">
                                                {{ $message }}
                                            </p>
                                        @enderror

                                        <p class="text-xs text-gray-400 mt-2">
                                            Format PDF, maksimal 2 MB.
                                        </p>
                                    </div>

                                    <button type="submit"
                                            class="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-[#176044] hover:bg-[#123d32] text-white font-bold transition shadow-sm">
                                        {{ $application->cv_file ? 'Perbarui CV' : 'Upload CV Sekarang' }}
                                    </button>
                                </form>

                            @else

                                {{-- BELUM MELAMAR --}}
                                <h2 class="text-xl font-extrabold text-[#173f35]">
                                    Tertarik dengan Posisi Ini?
                                </h2>

                                <p class="text-sm text-gray-500 mt-2 mb-6">
                                    Kirim lamaranmu dan tunjukkan kompetensi terbaikmu kepada perusahaan.
                                </p>

                                <form action="{{ route('job-board.apply', $vacancy->id) }}"
                                      method="POST"
                                      enctype="multipart/form-data">
                                    @csrf

                                    <div class="mb-5">
                                        <label for="cv_file"
                                               class="block text-sm font-bold text-gray-700 mb-2">
                                            Upload CV (PDF)
                                            <span class="text-gray-400 font-normal">- Opsional</span>
                                        </label>

                                        <input
                                            type="file"
                                            name="cv_file"
                                            id="cv_file"
                                            accept=".pdf,application/pdf"
                                            class="w-full rounded-xl border border-gray-200 bg-white p-3 text-sm"
                                        >

                                        @error('cv_file')
                                            <p class="text-red-600 text-sm mt-2">
                                                {{ $message }}
                                            </p>
                                        @enderror

                                        <p class="text-xs text-gray-400 mt-2">
                                            Format PDF, maksimal 2 MB.
                                        </p>
                                    </div>

                                    <button type="submit"
                                            onclick="return confirm('Apakah kamu yakin ingin mengirim lamaran ini?')"
                                            class="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-[#176044] hover:bg-[#123d32] text-white font-bold transition shadow-sm">
                                        Lamar Sekarang
                                    </button>
                                </form>

                            @endif

                        @else

                            {{-- KHUSUS PERUSAHAAN DAN ADMIN PRODI --}}
                            <div class="text-center py-4">
                                <h3 class="text-lg font-extrabold text-[#173f35]">
                                    Informasi Lowongan
                                </h3>

                                <p class="text-sm text-gray-500 mt-2">
                                    Fitur pengajuan lamaran hanya tersedia untuk akun Talenta.
                                </p>
                            </div>

                        @endif

                    @endguest

                </section>

            </div>
        </div>

    </div>
</div>

@endsection
