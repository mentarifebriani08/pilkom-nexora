
@extends('layouts.app')

@section('content')

@php
    $statusLabels = [
        'submitted' => 'Terkirim',
        'reviewed' => 'Sedang Ditinjau',
        'shortlisted' => 'Masuk Seleksi',
        'interview' => 'Tahap Wawancara',
        'accepted' => 'Diterima',
        'rejected' => 'Belum Berhasil',
    ];

    $statusStyles = [
        'submitted' => 'bg-blue-50 text-blue-700 border-blue-100',
        'reviewed' => 'bg-amber-50 text-amber-700 border-amber-100',
        'shortlisted' => 'bg-purple-50 text-purple-700 border-purple-100',
        'interview' => 'bg-indigo-50 text-indigo-700 border-indigo-100',
        'accepted' => 'bg-green-50 text-green-700 border-green-100',
        'rejected' => 'bg-red-50 text-red-700 border-red-100',
    ];
@endphp

<div class="px-5 sm:px-8 lg:px-10 py-8 max-w-7xl mx-auto">

    {{-- HEADER --}}
    <div class="mb-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">
            <div>
                <p class="text-sm font-semibold text-green-700 mb-2">
                    PELUANG KARIER
                </p>

                <h1 class="text-3xl font-bold text-gray-900">
                    Lamaran Saya
                </h1>

                <p class="text-gray-500 mt-2">
                    Pantau seluruh lamaran pekerjaan yang sudah kamu kirimkan.
                </p>
            </div>

            <a href="{{ route('job-board.index') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-green-800 text-white font-semibold hover:bg-green-900 transition shadow-sm">
                <span>+</span>
                Cari Lowongan
            </a>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">

        <div class="bg-white rounded-2xl border border-green-100 p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">
                        Total Lamaran
                    </p>

                    <h2 class="text-3xl font-bold text-gray-900 mt-2">
                        {{ $totalApplications }}
                    </h2>
                </div>

                <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center text-green-800 text-xl">
                    ↗
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-amber-100 p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">
                        Menunggu Tinjauan
                    </p>

                    <h2 class="text-3xl font-bold text-gray-900 mt-2">
                        {{ $pendingCount }}
                    </h2>
                </div>

                <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-amber-700 text-xl">
                    ◷
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-green-100 p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">
                        Lamaran Diterima
                    </p>

                    <h2 class="text-3xl font-bold text-gray-900 mt-2">
                        {{ $acceptedCount }}
                    </h2>
                </div>

                <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center text-green-700 text-xl">
                    ✓
                </div>
            </div>
        </div>

    </div>

    {{-- DAFTAR LAMARAN --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

        <div class="px-6 py-5 border-b border-gray-100">
            <h2 class="text-lg font-bold text-gray-900">
                Riwayat Lamaran
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Daftar pekerjaan yang pernah kamu lamar.
            </p>
        </div>

        @forelse ($applications as $application)

            @php
                $vacancy = $application->jobVacancy;
                $company = $vacancy?->company;

                $status = $application->status;

                $statusLabel = $statusLabels[$status] ?? ucfirst($status);

                $statusStyle = $statusStyles[$status] ?? 'bg-gray-100 text-gray-700 border-gray-200';
            @endphp

            <div class="px-6 py-6 border-b border-gray-100 last:border-b-0">

                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                    {{-- INFORMASI LOWONGAN --}}
                    <div class="flex items-start gap-4">

                        <div class="w-12 h-12 shrink-0 rounded-xl bg-green-50 flex items-center justify-center text-green-800 font-bold text-lg">
                            {{ strtoupper(substr($company?->nama_perusahaan ?? 'P', 0, 1)) }}
                        </div>

                        <div>
                            <h3 class="font-bold text-gray-900 text-lg">
                                {{ $vacancy?->judul_lowongan ?? 'Lowongan tidak tersedia' }}
                            </h3>

                            <p class="text-sm font-medium text-green-800 mt-1">
                                {{ $company?->nama_perusahaan ?? 'Perusahaan tidak tersedia' }}
                            </p>

                            <div class="flex flex-wrap items-center gap-x-4 gap-y-2 mt-3 text-sm text-gray-500">

                                <span class="inline-flex items-center gap-1">
                                    <span>⌖</span>
                                    {{ $vacancy?->lokasi ?? 'Lokasi tidak dicantumkan' }}
                                </span>

                                <span class="inline-flex items-center gap-1">
                                    <span>▦</span>
                                    @if ($vacancy)
                                        {{ ucfirst(str_replace('_', ' ', $vacancy->jenis_pekerjaan)) }}
                                    @else
                                        Tidak tersedia
                                    @endif
                                </span>

                                <span class="inline-flex items-center gap-1">
                                    <span>◷</span>
                                    Dilamar:
                                    {{ $application->tanggal_lamaran?->format('d M Y') ?? $application->created_at?->format('d M Y') }}
                                </span>

                            </div>
                        </div>

                    </div>

                    {{-- STATUS DAN TOMBOL --}}
                    <div class="flex flex-col sm:flex-row sm:items-center gap-3 lg:justify-end">

                        <span class="inline-flex items-center justify-center px-4 py-2 rounded-full border text-xs font-semibold {{ $statusStyle }}">
                            {{ $statusLabel }}
                        </span>

                        @if ($vacancy)
                            <a href="{{ route('job-board.show', $vacancy->id) }}"
                               class="inline-flex items-center justify-center px-4 py-2 rounded-xl border border-green-200 text-green-800 text-sm font-semibold hover:bg-green-50 transition">
                                Detail Lowongan
                            </a>
                        @endif

                        @if ($application->cv_file)
                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($application->cv_file) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-green-800 text-white text-sm font-semibold hover:bg-green-900 transition">
                                Lihat CV
                            </a>
                        @endif

                    </div>

                </div>

                {{-- CATATAN --}}
                @if ($application->catatan)
                    <div class="mt-5 ml-0 lg:ml-16 p-4 rounded-xl bg-gray-50 border border-gray-100">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">
                            Catatan Lamaran
                        </p>

                        <p class="text-sm text-gray-700">
                            {{ $application->catatan }}
                        </p>
                    </div>
                @endif

            </div>

        @empty

            <div class="px-6 py-16 text-center">

                <div class="w-16 h-16 mx-auto rounded-2xl bg-green-50 flex items-center justify-center text-green-800 text-3xl mb-5">
                    ↗
                </div>

                <h3 class="text-lg font-bold text-gray-900">
                    Belum Ada Lamaran
                </h3>

                <p class="text-sm text-gray-500 mt-2 max-w-md mx-auto">
                    Kamu belum mengirimkan lamaran pekerjaan.
                    Mulai temukan peluang karier yang sesuai dengan kompetensimu.
                </p>

                <a href="{{ route('job-board.index') }}"
                   class="inline-flex items-center justify-center mt-6 px-5 py-3 rounded-xl bg-green-800 text-white font-semibold hover:bg-green-900 transition">
                    Jelajahi Lowongan
                </a>

            </div>

        @endforelse

        {{-- PAGINATION --}}
        @if ($applications->hasPages())
            <div class="px-6 py-5 border-t border-gray-100">
                {{ $applications->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
