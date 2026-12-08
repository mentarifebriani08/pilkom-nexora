
<x-app-layout>
    <div class="min-h-screen bg-[#f5f7f2] py-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="mb-8">
                <p class="text-sm font-semibold tracking-widest text-green-700 uppercase">
                    Career Opportunity
                </p>

                <h1 class="mt-2 text-3xl md:text-4xl font-bold text-[#173f35]">
                    Temukan Peluang Kariermu
                </h1>

                <p class="mt-3 text-gray-600 max-w-2xl">
                    Jelajahi berbagai peluang kerja dan magang yang sesuai
                    dengan kompetensi serta potensi terbaikmu.
                </p>
            </div>

            {{-- NOTIFICATION --}}
            @if(session('success'))
                <div class="mb-6 rounded-xl bg-green-100 border border-green-200 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 rounded-xl bg-red-100 border border-red-200 p-4 text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            {{-- SEARCH --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-8">
                <form action="{{ route('job-board.index') }}" method="GET"
                    class="grid grid-cols-1 md:grid-cols-3 gap-4">

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Cari peluang
                        </label>

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari posisi, perusahaan, atau lokasi..."
                            class="w-full rounded-xl border-gray-200 focus:border-green-600 focus:ring-green-600"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Jenis pekerjaan
                        </label>

                        <select
                            name="jenis_pekerjaan"
                            class="w-full rounded-xl border-gray-200 focus:border-green-600 focus:ring-green-600"
                        >
                            <option value="">Semua jenis</option>
                            <option value="full_time" @selected(request('jenis_pekerjaan') === 'full_time')>
                                Full Time
                            </option>
                            <option value="part_time" @selected(request('jenis_pekerjaan') === 'part_time')>
                                Part Time
                            </option>
                            <option value="internship" @selected(request('jenis_pekerjaan') === 'internship')>
                                Internship
                            </option>
                            <option value="freelance" @selected(request('jenis_pekerjaan') === 'freelance')>
                                Freelance
                            </option>
                        </select>
                    </div>

                    <div class="md:col-span-3 flex flex-wrap gap-3">
                        <button type="submit"
                            class="rounded-xl bg-[#176044] hover:bg-[#124b35] text-white px-6 py-3 font-semibold transition">
                            Cari Lowongan
                        </button>

                        <a href="{{ route('job-board.index') }}"
                            class="rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 font-semibold transition">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            {{-- RESULT HEADER --}}
            <div class="flex flex-wrap justify-between items-center gap-3 mb-5">
                <div>
                    <h2 class="text-xl font-bold text-[#173f35]">
                        Lowongan Tersedia
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        {{ $vacancies->total() }} peluang ditemukan
                    </p>
                </div>
            </div>

            {{-- VACANCY LIST --}}
            @forelse($vacancies as $vacancy)

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition p-6 mb-5">

                    <div class="flex flex-col md:flex-row md:items-start justify-between gap-5">

                        <div class="flex-1">

                            <div class="flex flex-wrap items-center gap-2 mb-3">
                                <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 text-xs font-bold">
                                    {{ [
                                        'full_time' => 'Full Time',
                                        'part_time' => 'Part Time',
                                        'internship' => 'Internship',
                                        'freelance' => 'Freelance'
                                    ][$vacancy->jenis_pekerjaan] ?? ucfirst($vacancy->jenis_pekerjaan) }}
                                </span>

                                <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold">
                                    Published
                                </span>
                            </div>

                            <h3 class="text-xl font-bold text-[#173f35]">
                                {{ $vacancy->judul_lowongan }}
                            </h3>

                            <p class="text-sm font-semibold text-green-700 mt-1">
                                {{ $vacancy->company->nama_perusahaan ?? 'Perusahaan' }}
                            </p>

                            <div class="flex flex-wrap gap-x-5 gap-y-2 text-sm text-gray-500 mt-4">
                                <span>
                                    <i class="mr-1">📍</i>
                                    {{ $vacancy->lokasi ?: 'Lokasi tidak dicantumkan' }}
                                </span>

                                <span>
                                    <i class="mr-1">📅</i>
                                    Dipublikasikan:
                                    {{ $vacancy->tanggal_publikasi
                                        ? $vacancy->tanggal_publikasi->format('d M Y')
                                        : '-' }}
                                </span>

                                <span>
                                    <i class="mr-1">⏳</i>
                                    Batas:
                                    {{ $vacancy->batas_lamaran
                                        ? $vacancy->batas_lamaran->format('d M Y')
                                        : 'Tidak ditentukan' }}
                                </span>
                            </div>

                            <p class="text-gray-600 text-sm mt-4 leading-relaxed">
                                {{ \Illuminate\Support\Str::limit(strip_tags($vacancy->deskripsi), 180) }}
                            </p>

                            {{-- REQUIRED COMPETENCIES --}}
                            @if($vacancy->competencies->count())
                                <div class="mt-5">
                                    <p class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                                        Kompetensi yang dibutuhkan
                                    </p>

                                    <div class="flex flex-wrap gap-2">
                                        @foreach($vacancy->competencies as $competency)
                                            <span class="px-3 py-1 rounded-lg bg-[#edf4ee] text-[#285c46] text-xs font-semibold">
                                                {{ $competency->nama_kompetensi }}
                                                ·
                                                {{ ucfirst($competency->pivot->required_level) }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                        </div>

                        <div class="md:w-44 flex md:flex-col justify-start">
                            <a href="{{ route('job-board.show', $vacancy->id) }}"
                                class="w-full text-center rounded-xl bg-[#176044] hover:bg-[#124b35] text-white px-5 py-3 font-semibold transition">
                                Lihat Detail
                            </a>
                        </div>

                    </div>
                </div>

            @empty

                <div class="bg-white border border-gray-100 rounded-2xl p-12 text-center">
                    <div class="text-5xl mb-4">🔎</div>

                    <h3 class="text-xl font-bold text-[#173f35]">
                        Belum Ada Lowongan
                    </h3>

                    <p class="text-gray-500 mt-2 max-w-md mx-auto">
                        Belum ada peluang yang sesuai dengan pencarianmu.
                        Coba gunakan kata kunci lain atau periksa kembali nanti.
                    </p>

                </div>

            @endforelse

            {{-- PAGINATION --}}
            <div class="mt-8">
                {{ $vacancies->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
