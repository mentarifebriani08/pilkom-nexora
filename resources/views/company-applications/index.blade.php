
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#f5f8f5] px-4 py-8 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl">

        <div class="mb-8">
            <p class="text-sm font-semibold uppercase tracking-wider text-green-700">
                Company Workspace
            </p>
            <h1 class="mt-2 text-3xl font-bold text-[#183d32]">
                Manajemen Pelamar
            </h1>
            <p class="mt-2 text-sm text-gray-600">
                Kelola dan tinjau mahasiswa yang melamar lowongan perusahaan.
            </p>
        </div>

        @if(session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-8 grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                <p class="text-sm text-gray-500">Total Pelamar</p>
                <h2 class="mt-2 text-3xl font-bold text-[#183d32]">
                    {{ $totalApplications }}
                </h2>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                <p class="text-sm text-gray-500">Belum Ditinjau</p>
                <h2 class="mt-2 text-3xl font-bold text-amber-600">
                    {{ $pendingCount }}
                </h2>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                <p class="text-sm text-gray-500">Diterima</p>
                <h2 class="mt-2 text-3xl font-bold text-green-700">
                    {{ $acceptedCount }}
                </h2>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-100">
            <div class="border-b border-gray-100 px-6 py-5">
                <h2 class="font-bold text-[#183d32]">Daftar Lamaran Masuk</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Daftar mahasiswa yang mengirimkan lamaran ke lowongan perusahaan.
                </p>
            </div>

            @forelse($applications as $application)
                <div class="flex flex-col gap-4 border-b border-gray-100 p-6 last:border-0 sm:flex-row sm:items-center sm:justify-between">

                    <div class="min-w-0">
                        <h3 class="font-bold text-[#183d32]">
                            {{ $application->user->name ?? 'Nama tidak tersedia' }}
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            {{ $application->user->email ?? '-' }}
                        </p>

                        <p class="mt-2 text-sm font-medium text-green-800">
                            {{ $application->jobVacancy->judul_lowongan ?? 'Lowongan tidak tersedia' }}
                        </p>

                        <p class="mt-1 text-xs text-gray-400">
                            Tanggal melamar:
                            {{ $application->tanggal_lamaran?->format('d M Y') ?? '-' }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        @php
                            $statusStyles = [
                                'submitted' => 'bg-blue-50 text-blue-700',
                                'reviewed' => 'bg-amber-50 text-amber-700',
                                'shortlisted' => 'bg-purple-50 text-purple-700',
                                'interview' => 'bg-indigo-50 text-indigo-700',
                                'accepted' => 'bg-green-50 text-green-700',
                                'rejected' => 'bg-red-50 text-red-700',
                            ];

                            $statusLabels = [
                                'submitted' => 'Terkirim',
                                'reviewed' => 'Ditinjau',
                                'shortlisted' => 'Masuk Seleksi',
                                'interview' => 'Wawancara',
                                'accepted' => 'Diterima',
                                'rejected' => 'Ditolak',
                            ];
                        @endphp

                        <span class="rounded-full px-3 py-1.5 text-xs font-semibold {{ $statusStyles[$application->status] ?? 'bg-gray-100 text-gray-600' }}">
                            {{ $statusLabels[$application->status] ?? $application->status }}
                        </span>

                        <a href="{{ route('company-applications.show', $application->id) }}"
                           class="rounded-xl bg-[#176044] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#123d32]">
                            Detail Pelamar
                        </a>
                    </div>
                </div>
            @empty
                <div class="px-6 py-16 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-green-50 text-green-700">
                        <span class="text-2xl">◎</span>
                    </div>
                    <h3 class="mt-4 font-bold text-[#183d32]">
                        Belum Ada Pelamar
                    </h3>
                    <p class="mt-2 text-sm text-gray-500">
                        Lamaran mahasiswa akan muncul di halaman ini setelah mereka melamar lowongan perusahaan.
                    </p>
                </div>
            @endforelse

            @if($applications->hasPages())
                <div class="border-t border-gray-100 px-6 py-4">
                    {{ $applications->links() }}
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
