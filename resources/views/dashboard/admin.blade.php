
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#7c9b88]">
                NEXORA MANAGEMENT
            </p>
            <h2 class="text-2xl font-extrabold text-[#173e32]">
                Dashboard Admin Prodi
            </h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#f5f8f5] px-4 py-7 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-7">

            {{-- WELCOME --}}
            <div class="relative overflow-hidden rounded-[28px] bg-gradient-to-r from-[#123d32] to-[#247454] p-7 text-white shadow-lg sm:p-9">
                <div class="relative z-10 max-w-2xl">
                    <p class="mb-3 text-sm font-semibold tracking-wide text-[#c9e5d1]">
                        ADMINISTRATION CENTER
                    </p>

                    <h1 class="text-2xl font-extrabold leading-tight sm:text-3xl">
                        Selamat datang, {{ auth()->user()->name }}!
                    </h1>

                    <p class="mt-3 max-w-xl text-sm leading-6 text-green-50">
                        Pantau perkembangan ekosistem talenta, perusahaan,
                        peluang karier, dan aktivitas rekrutmen mahasiswa
                        melalui PILKOM NEXORA.
                    </p>

                    <div class="mt-6 inline-flex items-center gap-2 rounded-full bg-white/15 px-4 py-2 text-xs font-semibold">
                        <span class="h-2 w-2 rounded-full bg-[#b6e58b]"></span>
                        Admin Prodi PILKOM
                    </div>
                </div>

                <div class="pointer-events-none absolute -right-12 -top-20 h-72 w-72 rounded-full border-[35px] border-white/10"></div>
                <div class="pointer-events-none absolute -bottom-32 right-36 h-64 w-64 rounded-full bg-[#b5d58b]/10"></div>
            </div>

            {{-- STATISTIK UTAMA --}}
            <section>
                <div class="mb-4">
                    <h3 class="text-lg font-extrabold text-[#173e32]">
                        Ringkasan Platform
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Gambaran data PILKOM NEXORA saat ini.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                    {{-- TALENTA --}}
                    <div class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div class="rounded-xl bg-[#e8f3eb] p-3 text-[#176044]">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a4 4 0 00-5.5-3.7M17 20H7m10 0v-2c0-.7-.2-1.4-.5-2M7 20H2v-2a4 4 0 015.5-3.7M7 20v-2c0-.7.2-1.4.5-2m0 0a5 5 0 019 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm5 3a2 2 0 11-4 0 2 2 0 014 0zM8 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-[#176044]">TALENTA</span>
                        </div>

                        <p class="mt-5 text-sm font-medium text-gray-500">Total Talenta</p>
                        <h4 class="mt-1 text-3xl font-extrabold text-[#173e32]">
                            {{ number_format($totalTalenta) }}
                        </h4>
                        <p class="mt-2 text-xs text-gray-400">Akun mahasiswa terdaftar</p>
                    </div>

                    {{-- PERUSAHAAN --}}
                    <div class="rounded-2xl border border-amber-100 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div class="rounded-xl bg-[#f8f0dc] p-3 text-[#94702e]">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21h18M5 21V5l7-3v19m0-13h7v13M8 7h1m-1 4h1m-1 4h1m7-4h1m-1 4h1"/>
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-[#94702e]">MITRA</span>
                        </div>

                        <p class="mt-5 text-sm font-medium text-gray-500">Total Perusahaan</p>
                        <h4 class="mt-1 text-3xl font-extrabold text-[#173e32]">
                            {{ number_format($totalPerusahaan) }}
                        </h4>
                        <p class="mt-2 text-xs text-gray-400">Perusahaan terdaftar</p>
                    </div>

                    {{-- LOWONGAN --}}
                    <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div class="rounded-xl bg-[#e9f1f7] p-3 text-[#376b8d]">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7h-9m9 0v10m0-10L9 18l-5-5"/>
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-[#376b8d]">KARIER</span>
                        </div>

                        <p class="mt-5 text-sm font-medium text-gray-500">Lowongan Aktif</p>
                        <h4 class="mt-1 text-3xl font-extrabold text-[#173e32]">
                            {{ number_format($lowonganAktif) }}
                        </h4>
                        <p class="mt-2 text-xs text-gray-400">
                            Dari {{ number_format($totalLowongan) }} total lowongan
                        </p>
                    </div>

                    {{-- LAMARAN --}}
                    <div class="rounded-2xl border border-purple-100 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div class="rounded-xl bg-[#f0ebf8] p-3 text-[#78569b]">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7h8m-8 4h8m-8 4h5M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-[#78569b]">REKRUTMEN</span>
                        </div>

                        <p class="mt-5 text-sm font-medium text-gray-500">Total Lamaran</p>
                        <h4 class="mt-1 text-3xl font-extrabold text-[#173e32]">
                            {{ number_format($totalLamaran) }}
                        </h4>
                        <p class="mt-2 text-xs text-gray-400">Seluruh lamaran masuk</p>
                    </div>

                </div>
            </section>

            {{-- MONITORING PERUSAHAAN --}}
            <section>
                <div class="mb-4">
                    <h3 class="text-lg font-extrabold text-[#173e32]">
                        Monitoring Perusahaan
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Ringkasan status verifikasi mitra perusahaan.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

                    <div class="rounded-2xl border border-amber-100 bg-white p-5 shadow-sm">
                        <p class="text-sm font-medium text-gray-500">Menunggu Verifikasi</p>
                        <div class="mt-3 flex items-end justify-between">
                            <h4 class="text-3xl font-extrabold text-amber-600">
                                {{ number_format($perusahaanPending) }}
                            </h4>
                            <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700">Pending</span>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm">
                        <p class="text-sm font-medium text-gray-500">Terverifikasi</p>
                        <div class="mt-3 flex items-end justify-between">
                            <h4 class="text-3xl font-extrabold text-green-700">
                                {{ number_format($perusahaanVerified) }}
                            </h4>
                            <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-bold text-green-700">Verified</span>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-red-100 bg-white p-5 shadow-sm">
                        <p class="text-sm font-medium text-gray-500">Ditolak</p>
                        <div class="mt-3 flex items-end justify-between">
                            <h4 class="text-3xl font-extrabold text-red-600">
                                {{ number_format($perusahaanRejected) }}
                            </h4>
                            <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-700">Rejected</span>
                        </div>
                    </div>

                </div>
            </section>

            {{-- STATUS LAMARAN --}}
            <section class="rounded-2xl border border-green-100 bg-white p-5 shadow-sm sm:p-6">
                <div class="mb-5">
                    <h3 class="text-lg font-extrabold text-[#173e32]">
                        Status Lamaran
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Distribusi proses rekrutmen mahasiswa.
                    </p>
                </div>

                @php
                    $statusLabels = [
                        'submitted' => 'Terkirim',
                        'reviewed' => 'Ditinjau',
                        'shortlisted' => 'Kandidat Terpilih',
                        'interview' => 'Wawancara',
                        'accepted' => 'Diterima',
                        'rejected' => 'Ditolak',
                    ];

                    $statusColors = [
                        'submitted' => 'bg-blue-500',
                        'reviewed' => 'bg-amber-500',
                        'shortlisted' => 'bg-purple-500',
                        'interview' => 'bg-indigo-500',
                        'accepted' => 'bg-green-600',
                        'rejected' => 'bg-red-500',
                    ];
                @endphp

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($statusLabels as $key => $label)
                        @php
                            $jumlah = $statusLamaran[$key] ?? 0;
                            $persentase = $totalLamaran > 0
                                ? ($jumlah / $totalLamaran) * 100
                                : 0;
                        @endphp

                        <div class="rounded-xl bg-[#f7faf7] p-4">
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-sm font-semibold text-gray-600">
                                    {{ $label }}
                                </span>
                                <span class="text-lg font-extrabold text-[#173e32]">
                                    {{ number_format($jumlah) }}
                                </span>
                            </div>

                            <div class="mt-3 h-2 overflow-hidden rounded-full bg-gray-200">
                                <div
                                    class="{{ $statusColors[$key] }} h-full rounded-full"
                                    style="width: {{ $persentase }}%">
                                </div>
                            </div>

                            <p class="mt-2 text-xs text-gray-400">
                                {{ number_format($persentase, 1) }}% dari seluruh lamaran
                            </p>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- DATA TERBARU --}}
            <section class="grid grid-cols-1 gap-6 xl:grid-cols-2">

                {{-- PERUSAHAAN TERBARU --}}
                <div class="overflow-hidden rounded-2xl border border-green-100 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-green-50 p-5">
                        <div>
                            <h3 class="font-extrabold text-[#173e32]">Perusahaan Terbaru</h3>
                            <p class="mt-1 text-xs text-gray-500">Mitra yang baru mendaftar</p>
                        </div>
                        <span class="rounded-full bg-[#e8f3eb] px-3 py-1 text-xs font-bold text-[#176044]">
                            {{ $perusahaanTerbaru->count() }} Data
                        </span>
                    </div>

                    <div class="divide-y divide-gray-100">
                        @forelse ($perusahaanTerbaru as $perusahaan)
                            <div class="flex items-center justify-between gap-4 p-5">
                                <div class="min-w-0">
                                    <p class="truncate font-bold text-[#173e32]">
                                        {{ $perusahaan->nama_perusahaan }}
                                    </p>
                                    <p class="mt-1 text-xs text-gray-500">
                                        {{ $perusahaan->bidang_industri ?: 'Bidang industri belum diisi' }}
                                    </p>
                                </div>

                                @php
                                    $badge = [
                                        'pending' => 'bg-amber-50 text-amber-700',
                                        'verified' => 'bg-green-50 text-green-700',
                                        'rejected' => 'bg-red-50 text-red-700',
                                    ];
                                @endphp

                                <span class="shrink-0 rounded-full px-3 py-1 text-xs font-bold {{ $badge[$perusahaan->status_verifikasi] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ ucfirst($perusahaan->status_verifikasi) }}
                                </span>
                            </div>
                        @empty
                            <div class="p-8 text-center text-sm text-gray-400">
                                Belum ada perusahaan terdaftar.
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- LOWONGAN TERBARU --}}
                <div class="overflow-hidden rounded-2xl border border-green-100 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-green-50 p-5">
                        <div>
                            <h3 class="font-extrabold text-[#173e32]">Lowongan Terbaru</h3>
                            <p class="mt-1 text-xs text-gray-500">Peluang karier yang baru dibuat</p>
                        </div>
                        <span class="rounded-full bg-[#e8f3eb] px-3 py-1 text-xs font-bold text-[#176044]">
                            {{ $lowonganTerbaru->count() }} Data
                        </span>
                    </div>

                    <div class="divide-y divide-gray-100">
                        @forelse ($lowonganTerbaru as $lowongan)
                            <div class="p-5">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="font-bold text-[#173e32]">
                                            {{ $lowongan->judul_lowongan }}
                                        </p>
                                        <p class="mt-1 text-xs text-gray-500">
                                            {{ $lowongan->nama_perusahaan }}
                                        </p>
                                    </div>

                                    <span class="shrink-0 rounded-full px-3 py-1 text-xs font-bold
                                        {{ $lowongan->status === 'published'
                                            ? 'bg-green-50 text-green-700'
                                            : ($lowongan->status === 'closed'
                                                ? 'bg-red-50 text-red-700'
                                                : 'bg-amber-50 text-amber-700') }}">
                                        {{ ucfirst($lowongan->status) }}
                                    </span>
                                </div>

                                <p class="mt-2 text-xs text-gray-400">
                                    {{ $lowongan->lokasi ?: 'Lokasi tidak dicantumkan' }}
                                </p>
                            </div>
                        @empty
                            <div class="p-8 text-center text-sm text-gray-400">
                                Belum ada lowongan terdaftar.
                            </div>
                        @endforelse
                    </div>
                </div>

            </section>

            {{-- REKAPITULASI LAMARAN TERBARU --}}
            <section class="overflow-hidden rounded-2xl border border-green-100 bg-white shadow-sm">

                <div class="flex flex-col gap-3 border-b border-green-50 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="font-extrabold text-[#173e32]">
                            Rekapitulasi Lamaran Terbaru
                        </h3>
                        <p class="mt-1 text-xs text-gray-500">
                            Lima aktivitas lamaran terbaru dari seluruh talenta.
                        </p>
                    </div>

                    <span class="w-fit rounded-full bg-[#e8f3eb] px-3 py-1 text-xs font-bold text-[#176044]">
                        {{ $lamaranTerbaru->count() }} Lamaran
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-[#f7faf7]">
                            <tr>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                    Talenta
                                </th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                    Lowongan
                                </th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                    Perusahaan
                                </th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                    Tanggal
                                </th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                    Status
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse ($lamaranTerbaru as $lamaran)
                                @php
                                    $statusLamaranBadge = [
                                        'submitted' => 'bg-blue-50 text-blue-700',
                                        'reviewed' => 'bg-amber-50 text-amber-700',
                                        'shortlisted' => 'bg-purple-50 text-purple-700',
                                        'interview' => 'bg-indigo-50 text-indigo-700',
                                        'accepted' => 'bg-green-50 text-green-700',
                                        'rejected' => 'bg-red-50 text-red-700',
                                    ];

                                    $statusLamaranLabel = [
                                        'submitted' => 'Terkirim',
                                        'reviewed' => 'Ditinjau',
                                        'shortlisted' => 'Kandidat Terpilih',
                                        'interview' => 'Wawancara',
                                        'accepted' => 'Diterima',
                                        'rejected' => 'Ditolak',
                                    ];
                                @endphp

                                <tr class="transition hover:bg-[#f9fbf9]">
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <p class="text-sm font-bold text-[#173e32]">
                                            {{ $lamaran->nama_talenta }}
                                        </p>
                                        <p class="mt-1 text-xs text-gray-400">
                                            Lamaran #{{ $lamaran->id }}
                                        </p>
                                    </td>

                                    <td class="min-w-[180px] px-5 py-4">
                                        <p class="text-sm font-semibold text-gray-700">
                                            {{ $lamaran->judul_lowongan }}
                                        </p>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                        {{ $lamaran->nama_perusahaan }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                        {{ \Carbon\Carbon::parse($lamaran->tanggal_lamaran)->format('d M Y') }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $statusLamaranBadge[$lamaran->status] ?? 'bg-gray-100 text-gray-600' }}">
                                            {{ $statusLamaranLabel[$lamaran->status] ?? ucfirst($lamaran->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-10 text-center">
                                        <p class="text-sm font-semibold text-gray-500">
                                            Belum ada lamaran masuk.
                                        </p>
                                        <p class="mt-1 text-xs text-gray-400">
                                            Data lamaran akan muncul setelah talenta mengirimkan lamaran.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-green-50 bg-[#fbfdfb] px-5 py-3">
                    <p class="text-xs text-gray-400">
                        Data diperbarui secara otomatis berdasarkan isi database.
                    </p>
                </div>

            </section>

            {{-- FOOTER --}}
            <div class="border-t border-green-100 py-5 text-center">
                <p class="text-xs font-medium text-gray-400">
                    PILKOM NEXORA &middot; Digital Talent Ecosystem
                </p>
            </div>

        </div>
    </div>
</x-app-layout>
