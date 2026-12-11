
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#f5f8f5] px-4 py-8 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-6xl">

        <a href="{{ route('company-applications.index') }}"
           class="mb-6 inline-flex items-center gap-2 text-sm font-semibold text-green-800 hover:text-green-950">
            ← Kembali ke Daftar Pelamar
        </a>

        @if(session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @php
            $talent = $application->user->talentProfile ?? null;

            $statusLabels = [
                'submitted' => 'Terkirim',
                'reviewed' => 'Ditinjau',
                'shortlisted' => 'Masuk Seleksi',
                'interview' => 'Wawancara',
                'accepted' => 'Diterima',
                'rejected' => 'Ditolak',
            ];
        @endphp

        <div class="mb-8 rounded-2xl bg-gradient-to-r from-[#123d32] to-[#237451] p-7 text-white shadow-sm">
            <p class="text-sm font-medium text-green-100">Detail Kandidat</p>

            <h1 class="mt-2 text-3xl font-bold">
                {{ $application->user->name ?? 'Nama tidak tersedia' }}
            </h1>

            <p class="mt-2 text-green-100">
                {{ $talent->headline ?? 'Profil talenta mahasiswa' }}
            </p>

            <div class="mt-5 flex flex-wrap gap-3 text-sm">
                <span class="rounded-full bg-white/15 px-4 py-2">
                    {{ $application->jobVacancy->judul_lowongan }}
                </span>

                <span class="rounded-full bg-white/15 px-4 py-2">
                    Status: {{ $statusLabels[$application->status] ?? $application->status }}
                </span>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">

            <div class="space-y-6 lg:col-span-2">

                {{-- INFORMASI TALENTA --}}
                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <h2 class="text-lg font-bold text-[#183d32]">
                        Informasi Talenta
                    </h2>

                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <div>
                            <p class="text-xs text-gray-400">Nama</p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $application->user->name ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400">Email</p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $application->user->email ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400">NIM</p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $talent->nim ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400">Program Studi</p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $talent->program_studi ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400">Angkatan</p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $talent->angkatan ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400">Tanggal Melamar</p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $application->tanggal_lamaran?->format('d M Y') ?? '-' }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 border-t border-gray-100 pt-5">
                        <p class="text-xs text-gray-400">Tentang Talenta</p>
                        <p class="mt-2 whitespace-pre-line text-sm leading-7 text-gray-600">
                            {{ $talent->bio ?? 'Belum ada deskripsi profil.' }}
                        </p>
                    </div>

                    <div class="mt-5 flex flex-wrap gap-3">
                        @if($talent?->linkedin_url)
                            <a href="{{ $talent->linkedin_url }}" target="_blank" rel="noopener noreferrer"
                               class="rounded-lg bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-100">
                                LinkedIn ↗
                            </a>
                        @endif

                        @if($talent?->github_url)
                            <a href="{{ $talent->github_url }}" target="_blank" rel="noopener noreferrer"
                               class="rounded-lg bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-200">
                                GitHub ↗
                            </a>
                        @endif
                    </div>
                </section>

                {{-- KOMPETENSI --}}
                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <h2 class="text-lg font-bold text-[#183d32]">Kompetensi</h2>

                    @if($talent && $talent->competencies->count())
                        <div class="mt-5 flex flex-wrap gap-3">
                            @foreach($talent->competencies as $competency)
                                <div class="rounded-xl border border-green-100 bg-green-50 px-4 py-3">
                                    <p class="text-sm font-semibold text-green-900">
                                        {{ $competency->nama_kompetensi ?? $competency->nama ?? $competency->name ?? 'Kompetensi' }}
                                    </p>
                                    <p class="mt-1 text-xs text-green-700">
                                        Level: {{ $competency->pivot->level ?? '-' }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="mt-4 text-sm text-gray-500">
                            Belum ada kompetensi yang ditambahkan.
                        </p>
                    @endif
                </section>

                {{-- PORTOFOLIO --}}
                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <h2 class="text-lg font-bold text-[#183d32]">Portofolio</h2>

                    @forelse($talent?->portfolios ?? [] as $portfolio)
                        <div class="mt-5 border-b border-gray-100 pb-5 last:border-0">
                            <h3 class="font-semibold text-gray-800">
                                {{ $portfolio->judul }}
                            </h3>

                            <p class="mt-1 text-sm text-gray-500">
                                {{ $portfolio->kategori ?? '-' }}
                                @if($portfolio->tahun_pengerjaan)
                                    · {{ $portfolio->tahun_pengerjaan }}
                                @endif
                            </p>

                            <p class="mt-2 text-sm leading-6 text-gray-600">
                                {{ $portfolio->deskripsi }}
                            </p>

                            @if($portfolio->teknologi)
                                <p class="mt-2 text-xs text-green-700">
                                    Teknologi: {{ $portfolio->teknologi }}
                                </p>
                            @endif

                            @if($portfolio->link_proyek)
                                <a href="{{ $portfolio->link_proyek }}" target="_blank" rel="noopener noreferrer"
                                   class="mt-3 inline-block text-sm font-semibold text-green-700 hover:underline">
                                    Lihat Proyek ↗
                                </a>
                            @endif
                        </div>
                    @empty
                        <p class="mt-4 text-sm text-gray-500">
                            Belum ada portofolio.
                        </p>
                    @endforelse
                </section>

                {{-- SERTIFIKASI --}}
                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <h2 class="text-lg font-bold text-[#183d32]">Sertifikasi</h2>

                    @forelse($talent?->certifications ?? [] as $certification)
                        <div class="mt-5 border-b border-gray-100 pb-4 last:border-0">
                            <h3 class="font-semibold text-gray-800">
                                {{ $certification->nama_sertifikat }}
                            </h3>

                            <p class="mt-1 text-sm text-gray-500">
                                Penerbit: {{ $certification->penerbit ?? '-' }}
                            </p>

                            <p class="mt-1 text-xs text-gray-400">
                                Tanggal terbit:
                                {{ $certification->tanggal_terbit ?? '-' }}
                            </p>

                            @if($certification->credential_url)
                                <a href="{{ $certification->credential_url }}" target="_blank" rel="noopener noreferrer"
                                   class="mt-2 inline-block text-sm font-semibold text-green-700 hover:underline">
                                    Lihat Kredensial ↗
                                </a>
                            @endif
                        </div>
                    @empty
                        <p class="mt-4 text-sm text-gray-500">
                            Belum ada sertifikasi.
                        </p>
                    @endforelse
                </section>
            </div>

            <div class="space-y-6">

                {{-- DOKUMEN LAMARAN --}}
                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <h2 class="text-lg font-bold text-[#183d32]">
                        Dokumen Lamaran
                    </h2>

                    @if($application->cv_file)
                        <div class="mt-5 rounded-xl bg-green-50 p-4">
                            <p class="text-sm font-semibold text-green-900">
                                CV Pelamar tersedia
                            </p>

                            <a href="{{ route('applications.cv', $application->id) }}"
                               class="mt-3 inline-flex w-full justify-center rounded-xl bg-[#176044] px-4 py-3 text-sm font-semibold text-white hover:bg-[#123d32]">
                                Buka CV Pelamar
                            </a>
                        </div>
                    @else
                        <p class="mt-4 text-sm text-gray-500">
                            Pelamar belum mengunggah CV.
                        </p>
                    @endif
                </section>

                {{-- KELOLA STATUS SELEKSI --}}
                <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <h2 class="text-lg font-bold text-[#183d32]">
                        Kelola Status Seleksi
                    </h2>

                    <form action="{{ route('company-applications.update', $application->id) }}"
                          method="POST" class="mt-5 space-y-4">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="status" class="mb-2 block text-sm font-semibold text-gray-700">
                                Status Lamaran
                            </label>

                            <select name="status" id="status" required
                                    class="w-full rounded-xl border-gray-200 text-sm focus:border-green-600 focus:ring-green-600">
                                <option value="submitted" @selected(old('status', $application->status) === 'submitted')>Terkirim</option>
                                <option value="reviewed" @selected(old('status', $application->status) === 'reviewed')>Ditinjau</option>
                                <option value="shortlisted" @selected(old('status', $application->status) === 'shortlisted')>Masuk Seleksi</option>
                                <option value="interview" @selected(old('status', $application->status) === 'interview')>Wawancara</option>
                                <option value="accepted" @selected(old('status', $application->status) === 'accepted')>Diterima</option>
                                <option value="rejected" @selected(old('status', $application->status) === 'rejected')>Ditolak</option>
                            </select>

                            @error('status')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="catatan" class="mb-2 block text-sm font-semibold text-gray-700">
                                Catatan untuk Pelamar
                            </label>

                            <textarea name="catatan" id="catatan" rows="5"
                                      class="w-full rounded-xl border-gray-200 text-sm focus:border-green-600 focus:ring-green-600"
                                      placeholder="Tambahkan catatan atau hasil evaluasi...">{{ old('catatan', $application->catatan) }}</textarea>

                            @error('catatan')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                                class="w-full rounded-xl bg-[#176044] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#123d32]">
                            Simpan Perubahan
                        </button>
                    </form>
                </section>
            </div>
        </div>
    </div>
</div>
@endsection
