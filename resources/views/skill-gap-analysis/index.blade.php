
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#f5f8f5] px-5 py-8 sm:px-8 lg:px-10">
    <div class="mx-auto max-w-7xl">

        {{-- HEADER --}}
        <div class="mb-8 rounded-3xl bg-gradient-to-r from-[#123d32] to-[#237052] p-7 text-white shadow-lg sm:p-9">
            <p class="mb-2 text-xs font-bold uppercase tracking-[0.2em] text-lime-300">
                NEXORA INTELLIGENCE
            </p>

            <h1 class="text-3xl font-extrabold">
                Skill Gap Analysis
            </h1>

            <p class="mt-3 max-w-2xl text-sm leading-6 text-green-100">
                Kenali kompetensi yang sudah kamu miliki dan temukan
                kemampuan yang perlu dikembangkan agar lebih sesuai
                dengan kebutuhan dunia kerja.
            </p>
        </div>

        {{-- RINGKASAN --}}
        <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-3">

            <div class="rounded-2xl border border-green-100 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-gray-500">
                    Total Lowongan Dianalisis
                </p>
                <h2 class="mt-3 text-3xl font-extrabold text-[#123d32]">
                    {{ $analyses->count() }}
                </h2>
                <p class="mt-2 text-xs text-gray-400">
                    Lowongan aktif yang tersedia
                </p>
            </div>

            <div class="rounded-2xl border border-green-100 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-gray-500">
                    Total Kebutuhan Kompetensi
                </p>
                <h2 class="mt-3 text-3xl font-extrabold text-[#176044]">
                    {{ $totalRequired }}
                </h2>
                <p class="mt-2 text-xs text-gray-400">
                    Seluruh persyaratan kompetensi lowongan
                </p>
            </div>

            <div class="rounded-2xl border border-amber-100 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-gray-500">
                    Total Skill Gap
                </p>
                <h2 class="mt-3 text-3xl font-extrabold text-amber-600">
                    {{ $totalGaps }}
                </h2>
                <p class="mt-2 text-xs text-gray-400">
                    Kompetensi yang perlu dikembangkan
                </p>
            </div>

        </div>

        {{-- INFORMASI PROFIL --}}
        <div class="mb-8 rounded-2xl border border-green-100 bg-white p-6 shadow-sm">
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-green-700">
                        Profil Talenta
                    </p>
                    <h2 class="mt-2 text-lg font-extrabold text-[#123d32]">
                        {{ $talentProfile->user->name ?? 'Mahasiswa' }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ $talentProfile->program_studi ?? 'Program studi belum diisi' }}
                        @if($talentProfile->angkatan)
                            · Angkatan {{ $talentProfile->angkatan }}
                        @endif
                    </p>
                </div>

                <a href="{{ route('competencies.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-green-200 px-5 py-3 text-sm font-bold text-[#176044] transition hover:bg-green-50">
                    Kelola Kompetensi →
                </a>
            </div>
        </div>

        {{-- DAFTAR ANALISIS --}}
        <div class="mb-5">
            <h2 class="text-xl font-extrabold text-[#123d32]">
                Analisis Kesenjangan Kompetensi
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Pilih lowongan untuk melihat kompetensi yang sudah sesuai
                dan kompetensi yang masih perlu ditingkatkan.
            </p>
        </div>

        @forelse($analyses as $item)

            @php
                $vacancy = $item['vacancy'];
                $analysis = $item['analysis'];
                $gaps = $analysis['skill_gaps'];
                $matched = $analysis['matched_competencies'];
                $score = $analysis['score'];
            @endphp

            <div class="mb-6 overflow-hidden rounded-2xl border border-green-100 bg-white shadow-sm">

                {{-- LOWONGAN --}}
                <div class="border-b border-green-50 p-6">
                    <div class="flex flex-col justify-between gap-5 md:flex-row md:items-center">

                        <div class="flex-1">
                            <div class="mb-3 flex flex-wrap gap-2">
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-800">
                                    {{ ucfirst(str_replace('_', ' ', $vacancy->jenis_pekerjaan)) }}
                                </span>

                                <span class="rounded-full bg-lime-50 px-3 py-1 text-xs font-semibold text-lime-800">
                                    {{ $gaps ? count($gaps).' Skill Gap' : 'Semua kompetensi tercatat dimiliki' }}
                                </span>
                            </div>

                            <h3 class="text-lg font-extrabold text-[#123d32]">
                                {{ $vacancy->judul_lowongan }}
                            </h3>

                            <p class="mt-1 text-sm text-gray-500">
                                {{ $vacancy->company->nama_perusahaan ?? 'Perusahaan' }}
                                ·
                                {{ $vacancy->lokasi ?? 'Lokasi fleksibel' }}
                            </p>
                        </div>

                        <div class="rounded-2xl bg-[#f2f8f3] px-6 py-4 text-center">
                            <p class="text-xs font-semibold text-gray-500">
                                Match Score
                            </p>
                            <p class="mt-1 text-3xl font-extrabold text-[#176044]">
                                {{ number_format($score, 1) }}%
                            </p>
                        </div>

                    </div>
                </div>

                {{-- HASIL KOMPETENSI --}}
                <div class="grid grid-cols-1 gap-6 p-6 lg:grid-cols-2">

                    {{-- KOMPETENSI DIMILIKI --}}
                    <div>
                        <div class="mb-4 flex items-center gap-2">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-green-100 text-green-700">
                                ✓
                            </span>
                            <h4 class="font-bold text-[#123d32]">
                                Kompetensi Dimiliki
                            </h4>
                        </div>

                        @forelse($matched as $competency)
                            <div class="mb-3 rounded-xl border border-green-100 bg-green-50/50 p-4">
                                <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                                    <div>
                                        <p class="text-sm font-bold text-[#123d32]">
                                            {{ $competency['nama'] }}
                                        </p>
                                        <p class="mt-1 text-xs text-gray-500">
                                            Level kamu:
                                            {{ ucfirst($competency['talent_level']) }}
                                        </p>
                                    </div>

                                    <span class="rounded-full px-3 py-1 text-xs font-bold
                                        {{ $competency['level_fit'] >= 100
                                            ? 'bg-green-100 text-green-800'
                                            : 'bg-amber-100 text-amber-800' }}">
                                        {{ $competency['level_fit'] >= 100 ? 'Sesuai' : 'Perlu ditingkatkan' }}
                                    </span>
                                </div>

                                <p class="mt-2 text-xs text-gray-500">
                                    Level dibutuhkan:
                                    {{ ucfirst($competency['required_level']) }}
                                </p>

                                <div class="mt-3 h-2 overflow-hidden rounded-full bg-gray-200">
                                    <div class="h-full rounded-full bg-[#23845a]"
                                         style="width: {{ min($competency['level_fit'], 100) }}%">
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="rounded-xl border border-dashed border-green-200 p-5 text-center text-sm text-gray-500">
                                Belum ada kompetensi yang cocok dengan kebutuhan lowongan ini.
                            </div>
                        @endforelse
                    </div>

                    {{-- SKILL GAP --}}
                    <div>
                        <div class="mb-4 flex items-center gap-2">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-100 text-amber-700">
                                !
                            </span>
                            <h4 class="font-bold text-[#123d32]">
                                Kompetensi yang Perlu Dikembangkan
                            </h4>
                        </div>

                        @forelse($gaps as $gap)
                            <div class="mb-3 rounded-xl border border-amber-100 bg-amber-50/60 p-4">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="text-sm font-bold text-[#123d32]">
                                        {{ $gap['nama'] }}
                                    </p>

                                    @if($gap['is_mandatory'])
                                        <span class="rounded-full bg-red-100 px-2.5 py-1 text-[10px] font-bold text-red-700">
                                            WAJIB
                                        </span>
                                    @else
                                        <span class="rounded-full bg-gray-100 px-2.5 py-1 text-[10px] font-bold text-gray-600">
                                            OPSIONAL
                                        </span>
                                    @endif
                                </div>

                                <p class="mt-2 text-xs text-gray-600">
                                    @if($gap['talent_level'])
                                        Level saat ini:
                                        <strong>{{ ucfirst($gap['talent_level']) }}</strong>
                                    @else
                                        Belum tercatat dalam profil kompetensi.
                                    @endif
                                </p>

                                <p class="mt-1 text-xs text-gray-600">
                                    Target level:
                                    <strong>{{ ucfirst($gap['required_level']) }}</strong>
                                </p>

                                <p class="mt-2 text-xs font-medium text-amber-800">
                                    {{ $gap['reason'] }}
                                </p>
                            </div>
                        @empty
                            <div class="rounded-xl border border-dashed border-green-200 bg-green-50 p-5 text-center">
                                <p class="text-sm font-bold text-green-800">
                                    Tidak ada skill gap!
                                </p>
                                <p class="mt-1 text-xs text-green-700">
                                    Semua kompetensi yang dibutuhkan sudah tercatat pada profilmu dengan level yang sesuai.
                                </p>
                            </div>
                        @endforelse
                    </div>

                </div>

                {{-- FOOTER CARD --}}
                <div class="flex flex-col justify-between gap-3 border-t border-green-50 bg-[#fbfdfb] px-6 py-4 sm:flex-row sm:items-center">
                    <p class="text-xs text-gray-500">
                        Analisis berdasarkan kompetensi pada profil dan persyaratan lowongan.
                    </p>

                    <a href="{{ route('job-board.show', $vacancy->id) }}"
                       class="inline-flex items-center justify-center rounded-xl bg-[#176044] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#123d32]">
                        Lihat Detail Lowongan →
                    </a>
                </div>

            </div>

        @empty

            <div class="rounded-2xl border border-dashed border-green-200 bg-white px-6 py-16 text-center">
                <div class="mb-4 text-5xl">📊</div>

                <h3 class="text-lg font-bold text-[#123d32]">
                    Belum Ada Data Analisis
                </h3>

                <p class="mx-auto mt-2 max-w-lg text-sm leading-6 text-gray-500">
                    Belum ada lowongan aktif yang dapat dianalisis.
                    Silakan cek kembali nanti atau lengkapi kompetensi pada profilmu.
                </p>

                <a href="{{ route('job-board.index') }}"
                   class="mt-5 inline-flex rounded-xl bg-[#176044] px-5 py-3 text-sm font-bold text-white hover:bg-[#123d32]">
                    Cari Lowongan
                </a>
            </div>

        @endforelse

    </div>
</div>
@endsection
