
<x-app-layout>
    <div class="min-h-screen bg-[#f3f8f5]">
        <div class="max-w-[1500px] mx-auto px-5 sm:px-7 lg:px-9 py-8">

            {{-- HEADER --}}
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5 mb-8">
                <div>
                    <p class="text-sm font-semibold text-emerald-600">
                        PILKOM NEXORA / COMPANY SPACE
                    </p>

                    <h1 class="text-2xl md:text-3xl font-extrabold text-[#183d32] mt-2">
                        Dashboard Perusahaan
                    </h1>

                    <p class="text-sm text-gray-500 mt-2">
                        Selamat datang, {{ auth()->user()->name }}!
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <div class="bg-white border border-green-100 rounded-2xl px-4 py-3 shadow-sm">
                        <p class="text-xs text-gray-400">Account Type</p>
                        <p class="text-sm font-bold text-emerald-800">
                            Company Partner
                        </p>
                    </div>

                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-500 to-lime-400 flex items-center justify-center text-white font-bold text-lg shadow-md">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>
            </div>

            {{-- WELCOME BANNER --}}
            <div class="relative overflow-hidden rounded-3xl p-7 md:p-9 mb-8"
                 style="background:linear-gradient(120deg,#123d2c,#246849);">

                <div class="relative z-10 max-w-2xl">
                    <p class="text-xs font-bold tracking-widest text-lime-300 mb-3">
                        NEXORA BUSINESS PARTNER
                    </p>

                    <h2 class="text-2xl md:text-3xl font-extrabold text-white leading-tight">
                        Temukan Talenta Terbaik untuk Masa Depan Perusahaan.
                    </h2>

                    <p class="text-sm text-green-100 mt-3 leading-relaxed">
                        Kelola profil perusahaan, publikasikan peluang karier,
                        pantau pelamar, dan temukan mahasiswa dengan kompetensi
                        yang sesuai kebutuhan perusahaan.
                    </p>

                    <a href="{{ route('companies.index') }}"
                       class="inline-flex items-center mt-6 px-5 py-3 rounded-xl bg-lime-300 text-green-950 text-sm font-bold hover:bg-lime-200 transition">
                        Kelola Profil Perusahaan
                        <span class="ml-2">&rarr;</span>
                    </a>
                </div>

                <div class="absolute -right-12 -bottom-28 w-72 h-72 rounded-full border border-lime-200/20"></div>
                <div class="absolute -right-2 -bottom-20 w-52 h-52 rounded-full border border-lime-200/20"></div>
            </div>

            {{-- QUICK ACCESS --}}
            <div class="mb-6">
                <h2 class="text-lg font-extrabold text-[#183d32]">
                    Company Workspace
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Akses dan kelola seluruh aktivitas perusahaan melalui NEXORA.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

                {{-- COMPANY PROFILE --}}
                <a href="{{ route('companies.index') }}"
                   class="group bg-white rounded-2xl border border-green-100 p-6 shadow-sm hover:shadow-lg hover:-translate-y-1 transition">

                    <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center text-2xl mb-5">
                        🏢
                    </div>

                    <h3 class="font-extrabold text-[#183d32] text-lg">
                        Profil Perusahaan
                    </h3>

                    <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                        Kelola informasi perusahaan, bidang industri,
                        alamat, dan identitas perusahaan.
                    </p>

                    <p class="text-sm font-bold text-emerald-700 mt-5">
                        Buka Profil &rarr;
                    </p>
                </a>

                {{-- VACANCY --}}
                <a href="{{ route('vacancies.index') }}"
                   class="group bg-white rounded-2xl border border-green-100 p-6 shadow-sm hover:shadow-lg hover:-translate-y-1 transition">

                    <div class="w-12 h-12 rounded-xl bg-lime-50 flex items-center justify-center text-2xl mb-5">
                        💼
                    </div>

                    <h3 class="font-extrabold text-[#183d32] text-lg">
                        Kelola Lowongan
                    </h3>

                    <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                        Buat dan kelola lowongan kerja, pantau status
                        verifikasi, serta atur peluang karier perusahaan.
                    </p>

                    <p class="text-sm font-bold text-emerald-700 mt-5">
                        Kelola Lowongan &rarr;
                    </p>
                </a>

                {{-- TALENT MATCHING --}}
                <a href="{{ route('talent-matching.index') }}"
                   class="group bg-white rounded-2xl border border-green-100 p-6 shadow-sm hover:shadow-lg hover:-translate-y-1 transition">

                    <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-2xl mb-5">
                        ✨
                    </div>

                    <h3 class="font-extrabold text-[#183d32] text-lg">
                        Smart Talent Matching
                    </h3>

                    <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                        Lihat rekomendasi kandidat berdasarkan kecocokan
                        kompetensi dengan kebutuhan lowongan perusahaan.
                    </p>

                    <p class="text-sm font-bold text-emerald-700 mt-5">
                        Temukan Talenta &rarr;
                    </p>
                </a>

            </div>

            {{-- FOOTER INFO --}}
            <div class="mt-8 rounded-2xl border border-green-100 bg-white p-5">
                <p class="text-sm font-bold text-[#183d32]">
                    Tentang NEXORA
                </p>

                <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                    NEXORA menghubungkan perusahaan dengan talenta
                    mahasiswa Pendidikan Ilmu Komputer melalui
                    pemetaan kompetensi, rekomendasi kandidat,
                    dan peluang karier.
                </p>
            </div>

        </div>
    </div>
</x-app-layout>
