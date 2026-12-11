
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#f5f8f5] px-5 py-8 sm:px-8 lg:px-10">

    <div class="mx-auto max-w-7xl">

        {{-- NAVIGASI --}}
        <a
            href="{{ route('talent-matching.index') }}"
            class="mb-6 inline-flex items-center text-sm font-bold text-[#176044] hover:text-[#123d32]"
        >
            ← Kembali ke daftar lowongan
        </a>

        {{-- HEADER LOWONGAN --}}
        <div class="mb-8 rounded-3xl bg-gradient-to-r from-[#123d32] to-[#237052] p-7 text-white shadow-lg sm:p-9">

            <p class="mb-2 text-xs font-bold uppercase tracking-[0.2em] text-lime-300">
                SMART TALENT ANALYSIS
            </p>

            <h1 class="text-2xl font-extrabold sm:text-3xl">
                {{ $vacancy->judul_lowongan }}
            </h1>

            <p class="mt-3 text-sm text-green-100">
                {{ $vacancy->lokasi ?? 'Lokasi fleksibel' }}
                ·
                {{ ucfirst(str_replace('_', ' ', $vacancy->jenis_pekerjaan)) }}
            </p>

            <div class="mt-6 flex flex-wrap gap-3">

                <div class="rounded-xl bg-white/10 px-4 py-3">
                    <p class="text-xs text-green-100">Total Kandidat</p>
                    <p class="mt-1 text-2xl font-extrabold">
                        {{ $recommendations->count() }}
                    </p>
                </div>

                <div class="rounded-xl bg-white/10 px-4 py-3">
                    <p class="text-xs text-green-100">Persyaratan Kompetensi</p>
                    <p class="mt-1 text-2xl font-extrabold">
                        {{ $vacancy->competencies->count() }}
                    </p>
                </div>

            </div>
        </div>

        {{-- KETERANGAN ALGORITMA --}}
        <div class="mb-7 rounded-2xl border border-green-100 bg-white p-5">

            <h2 class="font-extrabold text-[#123d32]">
                Cara Kerja Penilaian
            </h2>

            <p class="mt-2 text-sm leading-6 text-gray-500">
                Skor kecocokan dihitung berdasarkan 70% cakupan
                kompetensi dan 30% kesesuaian level kemampuan.
                Kompetensi wajib memiliki bobot lebih tinggi
                dibandingkan kompetensi opsional.
            </p>

            <div class="mt-4 flex flex-wrap gap-3 text-xs font-semibold">

                <span class="rounded-full bg-green-50 px-3 py-2 text-green-800">
                    ✓ Sesuai
                </span>

                <span class="rounded-full bg-amber-50 px-3 py-2 text-amber-800">
                    ↗ Perlu Ditingkatkan
                </span>

                <span class="rounded-full bg-red-50 px-3 py-2 text-red-800">
                    × Belum Dimiliki
                </span>

            </div>

        </div>

        {{-- DAFTAR KANDIDAT --}}
        <div class="mb-5">
            <h2 class="text-xl font-extrabold text-[#123d32]">
                Rekomendasi Kandidat
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Kandidat diurutkan berdasarkan skor kecocokan tertinggi.
            </p>
        </div>

        @forelse($recommendations as $index => $item)

            @php
                $profile = $item['profile'];
                $analysis = $item['analysis'];
                $score = $analysis['score'];

                $scoreColor = $score >= 80
                    ? 'text-green-700 bg-green-100'
                    : ($score >= 60
                        ? 'text-yellow-700 bg-yellow-100'
                        : 'text-red-700 bg-red-100');
            @endphp

            <div class="mb-5 rounded-2xl border border-green-100 bg-white p-6 shadow-sm">

                <div class="flex flex-col gap-6 lg:flex-row lg:items-start">

                    {{-- IDENTITAS KANDIDAT --}}
                    <div class="flex flex-1 gap-4">

                        <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-2xl bg-[#e5f2e9] font-extrabold text-[#176044]">
                            {{ $index + 1 }}
                        </div>

                        <div class="min-w-0 flex-1">

                            <h3 class="text-lg font-extrabold text-[#123d32]">
                                {{ $profile->user->name ?? 'Nama tidak tersedia' }}
                            </h3>

                            <p class="mt-1 text-sm text-gray-500">
                                {{ $profile->program_studi ?? 'Program studi belum diisi' }}
                                @if($profile->angkatan)
                                    · Angkatan {{ $profile->angkatan }}
                                @endif
                            </p>

                            <p class="mt-2 text-sm text-gray-600">
                                {{ $profile->headline ?? 'Belum ada headline profil' }}
                            </p>

                            {{-- KOMPETENSI KANDIDAT --}}
                            <div class="mt-4 flex flex-wrap gap-2">

                                @forelse($analysis['matched_competencies'] as $competency)

                                    @if($competency['level_fit'] >= 100)

                                        <span class="rounded-full bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-800">
                                            ✓ {{ $competency['nama'] }} · Sesuai
                                        </span>

                                    @else

                                        <span class="rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-800">
                                            ↗ {{ $competency['nama'] }} · Perlu ditingkatkan
                                        </span>

                                    @endif

                                @empty

                                    <span class="text-xs text-gray-400">
                                        Belum ada kompetensi yang cocok.
                                    </span>

                                @endforelse

                            </div>

                        </div>
                    </div>

                    {{-- SKOR --}}
                    <div class="flex items-center gap-5 lg:w-56 lg:justify-end">

                        <div class="text-right">

                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                Match Score
                            </p>

                            <p class="mt-1 text-3xl font-extrabold text-[#176044]">
                                {{ number_format($score, 2) }}%
                            </p>

                            <span class="mt-2 inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $scoreColor }}">
                                @if($score >= 80)
                                    Sangat Sesuai
                                @elseif($score >= 60)
                                    Cukup Sesuai
                                @else
                                    Perlu Pengembangan
                                @endif
                            </span>

                        </div>

                    </div>

                </div>

                {{-- PROGRESS SCORE --}}
                <div class="mt-6">

                    <div class="mb-2 flex justify-between text-xs font-semibold text-gray-500">
                        <span>Tingkat Kecocokan</span>
                        <span>{{ number_format($score, 2) }}%</span>
                    </div>

                    <div class="h-2.5 overflow-hidden rounded-full bg-gray-100">
                        <div
                            class="h-full rounded-full bg-gradient-to-r from-[#176044] to-lime-400"
                            style="width: {{ min(100, max(0, $score)) }}%"
                        ></div>
                    </div>

                </div>

                {{-- RINCIAN ANALISIS --}}
                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">

                    <div class="rounded-xl bg-[#f5f8f5] p-4">
                        <p class="text-xs text-gray-500">Coverage</p>
                        <p class="mt-2 text-xl font-extrabold text-[#176044]">
                            {{ number_format($analysis['coverage'], 1) }}%
                        </p>
                    </div>

                    <div class="rounded-xl bg-[#f5f8f5] p-4">
                        <p class="text-xs text-gray-500">Level Fit</p>
                        <p class="mt-2 text-xl font-extrabold text-[#176044]">
                            {{ number_format($analysis['level_fit'], 1) }}%
                        </p>
                    </div>

                    <div class="rounded-xl bg-[#f5f8f5] p-4">
                        <p class="text-xs text-gray-500">Kompetensi Terpenuhi</p>
                        <p class="mt-2 text-xl font-extrabold text-[#176044]">
                            {{ $analysis['total_matched'] }}/{{ $analysis['total_required'] }}
                        </p>
                    </div>

                </div>

                {{-- SKILL GAP ANALYSIS --}}
                <div class="mt-6 border-t border-gray-100 pt-5">

                    <h4 class="font-bold text-[#123d32]">
                        Skill Gap Analysis
                    </h4>

                    <p class="mt-1 text-xs text-gray-500">
                        Rincian kompetensi yang belum dimiliki atau masih perlu ditingkatkan.
                    </p>

                    @if(count($analysis['skill_gaps']) > 0)

                        <div class="mt-4 space-y-3">

                            @foreach($analysis['skill_gaps'] as $gap)

                                @if(!empty($gap['talent_level']))

                                    {{-- KOMPETENSI SUDAH DIMILIKI, LEVEL BELUM MEMENUHI --}}
                                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">

                                        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">

                                            <div>
                                                <div class="flex flex-wrap items-center gap-2">

                                                    <p class="text-sm font-bold text-amber-900">
                                                        {{ $gap['nama'] }}
                                                    </p>

                                                    <span class="rounded-full bg-amber-100 px-2.5 py-1 text-[10px] font-bold text-amber-800">
                                                        Perlu Ditingkatkan
                                                    </span>

                                                </div>

                                                <p class="mt-2 text-xs leading-5 text-amber-800">
                                                    Kompetensi sudah dimiliki, tetapi level kemampuan
                                                    belum memenuhi persyaratan lowongan.
                                                </p>
                                            </div>

                                            <div class="flex flex-wrap gap-2 text-xs">

                                                <div class="rounded-lg bg-white px-3 py-2">
                                                    <p class="text-gray-400">Level saat ini</p>
                                                    <p class="mt-1 font-bold text-amber-800">
                                                        {{ ucfirst($gap['talent_level']) }}
                                                    </p>
                                                </div>

                                                <div class="rounded-lg bg-white px-3 py-2">
                                                    <p class="text-gray-400">Level dibutuhkan</p>
                                                    <p class="mt-1 font-bold text-[#176044]">
                                                        {{ ucfirst($gap['required_level']) }}
                                                    </p>
                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                @else

                                    {{-- KOMPETENSI BELUM DIMILIKI --}}
                                    <div class="rounded-xl border border-red-100 bg-red-50 p-4">

                                        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">

                                            <div>
                                                <div class="flex flex-wrap items-center gap-2">

                                                    <p class="text-sm font-bold text-red-900">
                                                        {{ $gap['nama'] }}
                                                    </p>

                                                    <span class="rounded-full bg-red-100 px-2.5 py-1 text-[10px] font-bold text-red-800">
                                                        Belum Dimiliki
                                                    </span>

                                                </div>

                                                <p class="mt-2 text-xs leading-5 text-red-700">
                                                    Kompetensi ini belum tercatat dalam profil talenta.
                                                </p>
                                            </div>

                                            <div class="rounded-lg bg-white px-3 py-2 text-xs">
                                                <p class="text-gray-400">Level dibutuhkan</p>
                                                <p class="mt-1 font-bold text-[#176044]">
                                                    {{ ucfirst($gap['required_level']) }}
                                                </p>
                                            </div>

                                        </div>

                                    </div>

                                @endif

                            @endforeach

                        </div>

                    @else

                        <div class="mt-4 rounded-xl border border-green-100 bg-green-50 p-4">

                            <p class="text-sm font-bold text-green-800">
                                ✓ Seluruh Kompetensi Terpenuhi
                            </p>

                            <p class="mt-1 text-xs text-green-700">
                                Kandidat telah memenuhi seluruh kompetensi dan level
                                yang disyaratkan oleh lowongan ini.
                            </p>

                        </div>

                    @endif

                </div>

                {{-- TOMBOL PROFIL --}}
                <div class="mt-6 flex flex-wrap gap-3">

                    <a
                        href="{{ route('company-applications.index') }}"
                        class="rounded-xl bg-[#176044] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#123d32]"
                    >
                        Lihat Daftar Pelamar
                    </a>

                    @if($profile->linkedin_url)
                        <a
                            href="{{ $profile->linkedin_url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="rounded-xl border border-green-200 px-5 py-3 text-sm font-bold text-[#176044] hover:bg-green-50"
                        >
                            LinkedIn
                        </a>
                    @endif

                    @if($profile->github_url)
                        <a
                            href="{{ $profile->github_url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="rounded-xl border border-green-200 px-5 py-3 text-sm font-bold text-[#176044] hover:bg-green-50"
                        >
                            GitHub
                        </a>
                    @endif

                </div>

            </div>

        @empty

            <div class="rounded-2xl border border-dashed border-green-200 bg-white px-6 py-16 text-center">

                <div class="mb-4 text-5xl">🔎</div>

                <h3 class="text-lg font-bold text-[#123d32]">
                    Belum Ada Profil Talenta
                </h3>

                <p class="mt-2 text-sm text-gray-500">
                    Belum ada mahasiswa yang memiliki profil talenta
                    untuk dianalisis.
                </p>

            </div>

        @endforelse

    </div>
</div>
@endsection
