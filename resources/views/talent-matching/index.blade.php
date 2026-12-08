
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#f5f8f5] px-5 py-8 sm:px-8 lg:px-10">

    <div class="mx-auto max-w-7xl">

        {{-- HEADER --}}
        <div class="mb-8 rounded-3xl bg-gradient-to-r from-[#123d32] to-[#237052] p-7 text-white shadow-lg sm:p-9">
            <div class="flex flex-col justify-between gap-5 md:flex-row md:items-center">
                <div>
                    <p class="mb-2 text-xs font-bold uppercase tracking-[0.2em] text-lime-300">
                        NEXORA INTELLIGENCE
                    </p>

                    <h1 class="text-3xl font-extrabold">
                        Smart Talent Matching
                    </h1>

                    <p class="mt-3 max-w-2xl text-sm leading-6 text-green-100">
                        Temukan kandidat mahasiswa yang paling sesuai
                        dengan kebutuhan kompetensi perusahaan melalui
                        sistem pencocokan talenta.
                    </p>
                </div>

                <div class="flex h-20 w-20 items-center justify-center rounded-3xl bg-white/10 text-4xl">
                    ✦
                </div>
            </div>
        </div>

        {{-- STATISTIK --}}
        <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div class="rounded-2xl border border-green-100 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-gray-500">
                    Total Lowongan Aktif
                </p>

                <h2 class="mt-3 text-3xl font-extrabold text-[#123d32]">
                    {{ $vacancies->count() }}
                </h2>

                <p class="mt-2 text-xs text-gray-400">
                    Lowongan berstatus published
                </p>
            </div>

            <div class="rounded-2xl border border-green-100 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-gray-500">
                    Lowongan Siap Dicocokkan
                </p>

                <h2 class="mt-3 text-3xl font-extrabold text-[#176044]">
                    {{ $vacancies->count() }}
                </h2>

                <p class="mt-2 text-xs text-gray-400">
                    Pilih lowongan untuk melihat rekomendasi talenta
                </p>
            </div>
        </div>

        {{-- DAFTAR LOWONGAN --}}
        <div class="mb-5">
            <h2 class="text-xl font-extrabold text-[#123d32]">
                Pilih Lowongan
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Sistem akan mencocokkan persyaratan kompetensi
                lowongan dengan profil mahasiswa.
            </p>
        </div>

        @forelse($vacancies as $vacancy)

            <div class="mb-5 rounded-2xl border border-green-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                <div class="flex flex-col justify-between gap-5 md:flex-row md:items-center">

                    <div class="flex-1">

                        <div class="mb-3 flex flex-wrap items-center gap-2">

                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-800">
                                Published
                            </span>

                            <span class="rounded-full bg-lime-50 px-3 py-1 text-xs font-semibold text-lime-800">
                                {{ ucfirst(str_replace('_', ' ', $vacancy->jenis_pekerjaan)) }}
                            </span>

                        </div>

                        <h3 class="text-lg font-extrabold text-[#123d32]">
                            {{ $vacancy->judul_lowongan }}
                        </h3>

                        <div class="mt-3 flex flex-wrap gap-x-5 gap-y-2 text-sm text-gray-500">

                            <span>
                                📍 {{ $vacancy->lokasi ?? 'Lokasi fleksibel' }}
                            </span>

                            <span>
                                👥 {{ $vacancy->applications_count }} Pelamar
                            </span>

                            <span>
                                📅
                                {{ $vacancy->batas_lamaran
                                    ? \Carbon\Carbon::parse($vacancy->batas_lamaran)->format('d M Y')
                                    : 'Tanpa batas tanggal' }}
                            </span>

                        </div>

                        <p class="mt-4 text-sm leading-6 text-gray-500">
                            {{ \Illuminate\Support\Str::limit($vacancy->deskripsi, 180) }}
                        </p>

                    </div>

                    <div class="flex-shrink-0">

                        <a
                            href="{{ route('talent-matching.show', $vacancy->id) }}"
                            class="inline-flex items-center justify-center rounded-xl bg-[#176044] px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#123d32]"
                        >
                            Analisis Talenta
                            <span class="ml-2">→</span>
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="rounded-2xl border border-dashed border-green-200 bg-white px-6 py-16 text-center">

                <div class="mb-4 text-5xl">📋</div>

                <h3 class="text-lg font-bold text-[#123d32]">
                    Belum Ada Lowongan Aktif
                </h3>

                <p class="mt-2 text-sm text-gray-500">
                    Publikasikan lowongan terlebih dahulu untuk
                    menggunakan fitur Smart Talent Matching.
                </p>

                <a
                    href="{{ route('vacancies.index') }}"
                    class="mt-5 inline-flex rounded-xl bg-[#176044] px-5 py-3 text-sm font-bold text-white hover:bg-[#123d32]"
                >
                    Kelola Lowongan
                </a>

            </div>

        @endforelse

    </div>
</div>
@endsection
