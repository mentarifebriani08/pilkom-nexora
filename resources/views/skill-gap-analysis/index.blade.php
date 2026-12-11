
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#f5f8f5] px-5 py-8 sm:px-8 lg:px-10">
    <div class="mx-auto max-w-7xl">

        {{-- HEADER --}}
        <div class="mb-8 overflow-hidden rounded-3xl bg-gradient-to-r from-[#123d32] to-[#237052] p-7 text-white shadow-lg sm:p-9">
            <p class="mb-2 text-xs font-bold uppercase tracking-[0.2em] text-lime-300">
                NEXORA INTELLIGENCE
            </p>

            <h1 class="text-3xl font-extrabold">
                Skill Gap Analysis
            </h1>

            <p class="mt-3 max-w-2xl text-sm leading-6 text-green-100">
                Kenali kompetensi yang sudah kamu kuasai dan temukan
                kemampuan yang masih perlu dikembangkan berdasarkan
                persyaratan lowongan pekerjaan.
            </p>

            <div class="mt-5 flex flex-wrap gap-3 text-xs font-medium text-green-100">
                <span class="rounded-full border border-white/20 bg-white/10 px-3 py-1.5">
                    Analisis Kompetensi
                </span>
                <span class="rounded-full border border-white/20 bg-white/10 px-3 py-1.5">
                    Skill Matching
                </span>
                <span class="rounded-full border border-white/20 bg-white/10 px-3 py-1.5">
                    Pengembangan Talenta
                </span>
            </div>
        </div>

        {{-- RINGKASAN --}}
        <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-3">

            <div class="rounded-2xl border border-green-100 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold text-gray-500">
                        Lowongan Dianalisis
                    </p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-50 text-lg text-[#176044]">
                        ▤
                    </span>
                </div>

                <h2 class="mt-4 text-3xl font-extrabold text-[#123d32]">
                    {{ $analyses->count() }}
                </h2>

                <p class="mt-2 text-xs leading-5 text-gray-400">
                    Lowongan yang tersedia untuk dianalisis
                </p>
            </div>

            <div class="rounded-2xl border border-green-100 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold text-gray-500">
                        Kebutuhan Kompetensi
                    </p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-50 text-lg text-[#176044]">
                        ◈
                    </span>
                </div>

                <h2 class="mt-4 text-3xl font-extrabold text-[#176044]">
                    {{ $totalRequired }}
                </h2>

                <p class="mt-2 text-xs leading-5 text-gray-400">
                    Total persyaratan kompetensi seluruh lowongan
                </p>
            </div>

            <div class="rounded-2xl border border-amber-100 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-semibold text-gray-500">
                        Persyaratan Belum Terpenuhi
                    </p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-lg text-amber-600">
                        !
                    </span>
                </div>

                <h2 class="mt-4 text-3xl font-extrabold text-amber-600">
                    {{ $totalGaps }}
                </h2>

                <p class="mt-2 text-xs leading-5 text-gray-400">
                    Jumlah kebutuhan kompetensi yang masih menjadi gap
                </p>
            </div>

        </div>

        {{-- INFORMASI PROFIL --}}
        <div class="mb-8 rounded-2xl border border-green-100 bg-white p-6 shadow-sm">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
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
                    Kelola Kompetensi
                    <span class="ml-2">→</span>
                </a>
            </div>
        </div>

        {{-- JUDUL ANALISIS --}}
        <div class="mb-5">
            <p class="text-xs font-bold uppercase tracking-wider text-green-700">
                Hasil Analisis
            </p>

            <h2 class="mt-1 text-xl font-extrabold text-[#123d32]">
                Analisis Kesenjangan Kompetensi
            </h2>

            <p class="mt-2 max-w-3xl text-sm leading-6 text-gray-500">
                Setiap lowongan memiliki persyaratan kompetensi yang berbeda.
                Hasil berikut menunjukkan tingkat kecocokan profilmu,
                kompetensi yang sudah sesuai, serta kemampuan yang masih
                perlu ditingkatkan.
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

                {{-- INFORMASI LOWONGAN --}}
                <div class="border-b border-green-50 p-6">
                    <div class="flex flex-col justify-between gap-5 md:flex-row md:items-center">

                        <div class="flex-1">
                            <div class="mb-3 flex flex-wrap gap-2">
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-800">
                                    {{ ucfirst(str_replace('_', ' ', $vacancy->jenis_pekerjaan)) }}
                                </span>

                                @if(count($gaps) > 0)
                                    <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-800">
                                        {{ count($gaps) }} Persyaratan Belum Terpenuhi
                                    </span>
                                @else
                                    <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-bold text-green-800">
                                        Seluruh Persyaratan Terpenuhi
                                    </span>
                                @endif
                            </div>

                            <h3 class="text-lg font-extrabold text-[#123d32]">
                                {{ $vacancy->judul_lowongan }}
                            </h3>

                            <p class="mt-1 text-sm text-gray-500">
                                {{ $vacancy->company->nama_perusahaan ?? 'Perusahaan' }}
                                <span class="mx-1">·</span>
                                {{ $vacancy->lokasi ?? 'Lokasi fleksibel' }}
                            </p>
                        </div>

                        <div class="min-w-[145px] rounded-2xl bg-[#f2f8f3] px-6 py-4 text-center">
                            <p class="text-xs font-semibold text-gray-500">
                                Match Score
                            </p>

                            <p class="mt-1 text-3xl font-extrabold text-[#176044]">
                                {{ number_format($score, 1) }}%
                            </p>

                            <p class="mt-1 text-[10px] text-gray-400">
                                Tingkat kecocokan
                            </p>
                        </div>

                    </div>
                </div>

                {{-- HASIL KOMPETENSI --}}
                <div class="grid grid-cols-1 gap-6 p-6 lg:grid-cols-2">

                    {{-- KOMPETENSI DIMILIKI --}}
                    <div>
                        <div class="mb-4 flex items-center gap-2">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-green-100 font-bold text-green-700">
                                ✓
                            </span>

                            <div>
                                <h4 class="font-bold text-[#123d32]">
                                    Kompetensi Dimiliki
                                </h4>
                                <p class="text-xs text-gray-400">
                                    Kompetensi yang sudah tercatat pada profil
                                </p>
                            </div>
                        </div>

                        @forelse($matched as $competency)
                            <div class="mb-3 rounded-xl border border-green-100 bg-green-50/50 p-4">

                                <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                                    <div>
                                        <p class="text-sm font-bold text-[#123d32]">
                                            {{ $competency['nama'] }}
                                        </p>

                                        <p class="mt-1 text-xs text-gray-500">
                                            Level saat ini:
                                            <strong>
                                                {{ ucfirst($competency['talent_level']) }}
                                            </strong>
                                        </p>
                                    </div>

                                    @if($competency['level_fit'] >= 100)
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-800">
                                            ✓ Sesuai
                                        </span>
                                    @else
                                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800">
                                            ↗ Perlu Ditingkatkan
                                        </span>
                                    @endif
                                </div>

                                <p class="mt-3 text-xs text-gray-500">
                                    Target level:
                                    <strong>
                                        {{ ucfirst($competency['required_level']) }}
                                    </strong>
                                </p>

                                <div class="mt-3 h-2 overflow-hidden rounded-full bg-gray-200">
                                    <div class="h-full rounded-full bg-[#23845a]"
                                         style="width: {{ min($competency['level_fit'], 100) }}%">
                                    </div>
                                </div>

                                <p class="mt-2 text-right text-[10px] font-semibold text-gray-400">
                                    Kesesuaian level {{ number_format($competency['level_fit'], 0) }}%
                                </p>
                            </div>

                        @empty
                            <div class="rounded-xl border border-dashed border-green-200 p-5 text-center">
                                <p class="text-sm font-semibold text-gray-600">
                                    Belum ada kompetensi yang cocok.
                                </p>
                                <p class="mt-1 text-xs text-gray-400">
                                    Lengkapi kompetensimu agar dapat dianalisis.
                                </p>
                            </div>
                        @endforelse
                    </div>

                    {{-- KOMPETENSI YANG PERLU DIKEMBANGKAN --}}
                    <div>
                        <div class="mb-4 flex items-center gap-2">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-100 font-bold text-amber-700">
                                !
                            </span>

                            <div>
                                <h4 class="font-bold text-[#123d32]">
                                    Kompetensi yang Perlu Dikembangkan
                                </h4>
                                <p class="text-xs text-gray-400">
                                    Persyaratan yang belum terpenuhi
                                </p>
                            </div>
                        </div>

                        @forelse($gaps as $gap)
                            <div class="mb-3 rounded-xl border border-amber-100 bg-amber-50/60 p-4">

                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="text-sm font-bold text-[#123d32]">
                                        {{ $gap['nama'] }}
                                    </p>

                                    <div class="flex flex-wrap gap-2">
                                        @if($gap['is_mandatory'])
                                            <span class="rounded-full bg-red-100 px-2.5 py-1 text-[10px] font-bold text-red-700">
                                                WAJIB
                                            </span>
                                        @else
                                            <span class="rounded-full bg-gray-100 px-2.5 py-1 text-[10px] font-bold text-gray-600">
                                                OPSIONAL
                                            </span>
                                        @endif

                                        @if($gap['talent_level'])
                                            <span class="rounded-full bg-amber-100 px-2.5 py-1 text-[10px] font-bold text-amber-800">
                                                Perlu Ditingkatkan
                                            </span>
                                        @else
                                            <span class="rounded-full bg-red-100 px-2.5 py-1 text-[10px] font-bold text-red-700">
                                                Belum Dimiliki
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="mt-3 rounded-lg bg-white/70 p-3">
                                    @if($gap['talent_level'])
                                        <p class="text-xs text-gray-600">
                                            Level saat ini:
                                            <strong class="text-amber-800">
                                                {{ ucfirst($gap['talent_level']) }}
                                            </strong>
                                        </p>
                                    @else
                                        <p class="text-xs text-gray-600">
                                            Kompetensi ini belum tercatat dalam profilmu.
                                        </p>
                                    @endif

                                    <p class="mt-2 text-xs text-gray-600">
                                        Target level:
                                        <strong class="text-[#176044]">
                                            {{ ucfirst($gap['required_level']) }}
                                        </strong>
                                    </p>
                                </div>

                                <p class="mt-3 text-xs font-medium leading-5 text-amber-800">
                                    {{ $gap['reason'] }}
                                </p>
                            </div>

                        @empty
                            <div class="rounded-xl border border-dashed border-green-200 bg-green-50 p-5 text-center">
                                <p class="text-sm font-bold text-green-800">
                                    Seluruh Persyaratan Terpenuhi!
                                </p>

                                <p class="mt-1 text-xs leading-5 text-green-700">
                                    Semua kompetensi yang dibutuhkan sudah tercatat
                                    pada profilmu dengan level yang sesuai.
                                </p>
                            </div>
                        @endforelse
                    </div>

                </div>

                {{-- FOOTER CARD --}}
                <div class="flex flex-col justify-between gap-3 border-t border-green-50 bg-[#fbfdfb] px-6 py-4 sm:flex-row sm:items-center">
                    <p class="text-xs leading-5 text-gray-500">
                        Hasil analisis berdasarkan kompetensi pada profil
                        dan persyaratan lowongan.
                    </p>

                    <a href="{{ route('job-board.show', $vacancy->id) }}"
                       class="inline-flex items-center justify-center rounded-xl bg-[#176044] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#123d32]">
                        Lihat Detail Lowongan
                        <span class="ml-2">→</span>
                    </a>
                </div>

            </div>

        @empty

            {{-- KONDISI BELUM ADA LOWONGAN --}}
            <div class="rounded-2xl border border-dashed border-green-200 bg-white px-6 py-16 text-center shadow-sm">
                <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-green-50 text-3xl">
                    ◈
                </div>

                <h3 class="text-lg font-bold text-[#123d32]">
                    Belum Ada Data Analisis
                </h3>

                <p class="mx-auto mt-2 max-w-lg text-sm leading-6 text-gray-500">
                    Belum ada lowongan aktif yang dapat dianalisis.
                    Silakan cek kembali nanti atau lengkapi kompetensi
                    pada profilmu.
                </p>

                <a href="{{ route('job-board.index') }}"
                   class="mt-5 inline-flex rounded-xl bg-[#176044] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#123d32]">
                    Cari Lowongan
                    <span class="ml-2">→</span>
                </a>
            </div>

        @endforelse

        {{-- KETERANGAN ANALISIS --}}
        @if($analyses->count() > 0)
            <div class="mt-8 rounded-2xl border border-green-100 bg-white p-5">
                <h3 class="text-sm font-bold text-[#123d32]">
                    Memahami Hasil Analisis
                </h3>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-green-100 text-sm font-bold text-green-700">
                            ✓
                        </span>
                        <div>
                            <p class="text-xs font-bold text-[#123d32]">
                                Sesuai
                            </p>
                            <p class="mt-1 text-xs leading-5 text-gray-500">
                                Kompetensi sudah dimiliki dan levelnya memenuhi kebutuhan lowongan.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-sm font-bold text-amber-700">
                            ↗
                        </span>
                        <div>
                            <p class="text-xs font-bold text-[#123d32]">
                                Perlu Ditingkatkan
                            </p>
                            <p class="mt-1 text-xs leading-5 text-gray-500">
                                Kompetensi sudah dimiliki, tetapi levelnya belum memenuhi target.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-red-100 text-sm font-bold text-red-700">
                            !
                        </span>
                        <div>
                            <p class="text-xs font-bold text-[#123d32]">
                                Belum Dimiliki
                            </p>
                            <p class="mt-1 text-xs leading-5 text-gray-500">
                                Kompetensi yang dibutuhkan belum tercatat pada profil talenta.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[#edf4ef] text-sm font-bold text-[#176044]">
                            %
                        </span>
                        <div>
                            <p class="text-xs font-bold text-[#123d32]">
                                Match Score
                            </p>
                            <p class="mt-1 text-xs leading-5 text-gray-500">
                                Persentase kecocokan kompetensi profil dengan kebutuhan lowongan.
                            </p>
                        </div>
                    </div>
                </div>

                <p class="mt-5 border-t border-gray-100 pt-4 text-[11px] leading-5 text-gray-400">
                    Catatan: Total persyaratan yang belum terpenuhi dihitung
                    berdasarkan setiap kebutuhan kompetensi pada masing-masing
                    lowongan. Satu jenis kompetensi dapat dihitung lebih dari
                    satu kali jika dibutuhkan oleh beberapa lowongan.
                </p>
            </div>
        @endif

    </div>
</div>
@endsection
