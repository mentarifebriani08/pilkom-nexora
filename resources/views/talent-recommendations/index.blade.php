
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#f5f8f3] px-4 py-8 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl">

        {{-- HEADER --}}
        <div class="mb-8 overflow-hidden rounded-3xl bg-gradient-to-r from-[#123d32] to-[#23684d] p-8 text-white shadow-lg">
            <span class="rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-semibold text-[#d8f27a]">
                SMART CAREER RECOMMENDATION
            </span>

            <h1 class="mt-5 text-3xl font-extrabold">
                Rekomendasi Karier
            </h1>

            <p class="mt-3 max-w-2xl text-sm leading-6 text-green-50/80">
                Temukan peluang karier yang sesuai dengan kompetensi dan kemampuanmu.
                Sistem akan membantu mencocokkan profilmu dengan kebutuhan perusahaan.
            </p>

            <a href="{{ route('job-board.index') }}"
               class="mt-6 inline-flex rounded-xl bg-[#d8f27a] px-5 py-3 text-sm font-bold text-[#123d32] hover:bg-[#c9e96b]">
                Jelajahi Semua Lowongan
            </a>
        </div>

        {{-- STATISTIK --}}
        <div class="mb-8 grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Total Rekomendasi</p>
                <p class="mt-2 text-3xl font-extrabold text-[#123d32]">
                    {{ $recommendations->count() }}
                </p>
            </div>

            <div class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Kompetensi Terdaftar</p>
                <p class="mt-2 text-3xl font-extrabold text-[#123d32]">
                    {{ $talentProfile->competencies->count() }}
                </p>
            </div>
        </div>

        {{-- DAFTAR LOWONGAN --}}
        <div class="mb-5">
            <h2 class="text-xl font-extrabold text-[#123d32]">
                Lowongan yang Cocok Untukmu
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Diurutkan berdasarkan skor kecocokan kompetensi.
            </p>
        </div>

        @forelse ($recommendations as $item)

            @php
                $vacancy = $item['vacancy'];
                $analysis = $item['analysis'];
                $score = (float) ($analysis['score'] ?? 0);

                if ($score >= 80) {
                    $label = 'Sangat Cocok';
                    $color = 'bg-green-100 text-green-700';
                } elseif ($score >= 60) {
                    $label = 'Cocok';
                    $color = 'bg-lime-100 text-lime-700';
                } elseif ($score >= 40) {
                    $label = 'Cukup Cocok';
                    $color = 'bg-yellow-100 text-yellow-700';
                } else {
                    $label = 'Perlu Pengembangan';
                    $color = 'bg-gray-100 text-gray-600';
                }
            @endphp

            <div class="mb-5 rounded-2xl border border-green-100 bg-white p-5 shadow-sm transition hover:shadow-md sm:p-6">

                <div class="flex flex-col justify-between gap-5 md:flex-row">

                    <div class="flex-1">
                        <div class="flex flex-wrap gap-2">
                            <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-[#176044]">
                                {{ ucfirst(str_replace('_', ' ', $vacancy->jenis_pekerjaan)) }}
                            </span>

                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $color }}">
                                {{ $label }}
                            </span>
                        </div>

                        <h3 class="mt-4 text-xl font-bold text-[#123d32]">
                            {{ $vacancy->judul_lowongan }}
                        </h3>

                        <p class="mt-1 text-sm font-semibold text-gray-600">
                            {{ $vacancy->company->nama_perusahaan ?? 'Perusahaan' }}
                        </p>

                        <p class="mt-3 text-sm text-gray-500">
                            Lokasi: {{ $vacancy->lokasi ?: 'Fleksibel' }}
                        </p>

                        @if ($vacancy->batas_lamaran)
                            <p class="mt-1 text-sm text-gray-500">
                                Batas lamaran:
                                {{ $vacancy->batas_lamaran->format('d M Y') }}
                            </p>
                        @endif
                    </div>

                    {{-- MATCH SCORE --}}
                    <div class="flex items-center gap-4 rounded-2xl bg-[#f3f8ef] p-4 md:w-44 md:flex-col md:justify-center">
                        <div class="flex h-20 w-20 items-center justify-center rounded-full border-[7px] border-[#176044]">
                            <span class="text-xl font-extrabold text-[#123d32]">
                                {{ number_format($score, 0) }}%
                            </span>
                        </div>

                        <div class="md:text-center">
                            <p class="text-sm font-bold text-[#123d32]">
                                Match Score
                            </p>
                            <p class="text-xs text-gray-500">
                                Kecocokan kompetensi
                            </p>
                        </div>
                    </div>

                </div>

                {{-- KOMPETENSI LOWONGAN --}}
                <div class="mt-6 border-t border-gray-100 pt-5">
                    <p class="mb-3 text-xs font-bold uppercase tracking-wider text-gray-500">
                        Kompetensi yang Dibutuhkan
                    </p>

                    <div class="flex flex-wrap gap-2">
                        @forelse ($vacancy->competencies as $competency)
                            <span class="rounded-lg border border-green-100 bg-green-50 px-3 py-2 text-xs font-medium text-[#176044]">
                                {{ $competency->nama_kompetensi }}
                            </span>
                        @empty
                            <span class="text-sm text-gray-400">
                                Belum ada kompetensi yang ditentukan.
                            </span>
                        @endforelse
                    </div>
                </div>

                {{-- DETAIL --}}
                <div class="mt-6 flex justify-end">
                    <a href="{{ route('job-board.show', $vacancy->id) }}"
                       class="rounded-xl bg-[#123d32] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#205b46]">
                        Lihat Detail Lowongan →
                    </a>
                </div>

            </div>

        @empty

            <div class="rounded-2xl border border-dashed border-green-200 bg-white p-12 text-center">
                <h3 class="text-lg font-bold text-[#123d32]">
                    Belum Ada Rekomendasi
                </h3>

                <p class="mt-2 text-sm text-gray-500">
                    Belum ada lowongan yang tersedia untuk dicocokkan.
                    Silakan periksa kembali nanti.
                </p>

                <a href="{{ route('job-board.index') }}"
                   class="mt-5 inline-flex rounded-xl bg-[#123d32] px-5 py-3 text-sm font-bold text-white">
                    Cari Lowongan
                </a>
            </div>

        @endforelse

        {{-- INFORMASI ALGORITMA --}}
        <div class="mt-8 rounded-2xl border border-green-100 bg-[#edf5e9] p-5">
            <h3 class="font-bold text-[#123d32]">
                Bagaimana rekomendasi bekerja?
            </h3>
            <p class="mt-2 text-sm leading-6 text-gray-600">
                PILKOM NEXORA membandingkan kompetensi yang kamu miliki
                dengan kompetensi yang dibutuhkan perusahaan. Hasilnya
                ditampilkan dalam bentuk Match Score untuk membantu
                menemukan peluang karier yang relevan.
            </p>
        </div>

    </div>
</div>
@endsection
