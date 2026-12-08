
<x-app-layout>
    <div class="min-h-screen bg-[#f3f8f5]">
        <div class="max-w-[1400px] mx-auto px-5 sm:px-7 lg:px-9 py-8">

            {{-- HEADER --}}
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
                <div>
                    <p class="text-sm font-bold text-emerald-600">
                        COMPANY WORKSPACE
                    </p>
                    <h1 class="text-3xl font-extrabold text-[#183d32] mt-2">
                        Lowongan Pekerjaan
                    </h1>
                    <p class="text-sm text-gray-500 mt-2">
                        Kelola dan pantau peluang karier yang dibuka perusahaan.
                    </p>
                </div>

                @if($company)
                    <a href="{{ route('vacancies.create') }}"
                       class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-[#176044] text-white text-sm font-bold hover:bg-[#123d32] transition">
                        + Tambah Lowongan
                    </a>
                @else
                    <a href="{{ route('companies.create') }}"
                       class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-[#176044] text-white text-sm font-bold">
                        Buat Profil Perusahaan
                    </a>
                @endif
            </div>

            {{-- ALERT --}}
            @if(session('success'))
                <div class="mb-5 rounded-xl bg-green-100 border border-green-200 text-green-800 px-5 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 rounded-xl bg-red-100 border border-red-200 text-red-800 px-5 py-3 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            {{-- STATISTICS --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-7">
                <div class="bg-white rounded-2xl p-5 border border-green-100 shadow-sm">
                    <p class="text-sm text-gray-500">Total Lowongan</p>
                    <h2 class="text-3xl font-extrabold text-[#183d32] mt-2">
                        {{ $vacancies->count() }}
                    </h2>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-green-100 shadow-sm">
                    <p class="text-sm text-gray-500">Dipublikasikan</p>
                    <h2 class="text-3xl font-extrabold text-emerald-600 mt-2">
                        {{ $vacancies->where('status', 'published')->count() }}
                    </h2>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-green-100 shadow-sm">
                    <p class="text-sm text-gray-500">Draft / Ditutup</p>
                    <h2 class="text-3xl font-extrabold text-amber-600 mt-2">
                        {{ $vacancies->whereIn('status', ['draft', 'closed'])->count() }}
                    </h2>
                </div>
            </div>

            {{-- VACANCY LIST --}}
            <div class="bg-white rounded-2xl border border-green-100 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-green-100">
                    <h2 class="text-lg font-extrabold text-[#183d32]">
                        Daftar Lowongan
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Semua lowongan yang dikelola perusahaanmu.
                    </p>
                </div>

                @forelse($vacancies as $vacancy)
                    <div class="p-6 border-b border-gray-100 last:border-0 hover:bg-green-50/40 transition">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                            <div class="flex-1">
                                <div class="flex flex-wrap items-center gap-2 mb-2">
                                    <h3 class="text-lg font-bold text-[#183d32]">
                                        {{ $vacancy->judul_lowongan }}
                                    </h3>

                                    @if($vacancy->status === 'published')
                                        <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700 font-bold">
                                            Published
                                        </span>
                                    @elseif($vacancy->status === 'closed')
                                        <span class="px-3 py-1 text-xs rounded-full bg-gray-100 text-gray-600 font-bold">
                                            Closed
                                        </span>
                                    @else
                                        <span class="px-3 py-1 text-xs rounded-full bg-amber-100 text-amber-700 font-bold">
                                            Draft
                                        </span>
                                    @endif
                                </div>

                                <div class="flex flex-wrap gap-x-5 gap-y-2 text-sm text-gray-500">
                                    <span>
                                        {{ ucfirst(str_replace('_', ' ', $vacancy->jenis_pekerjaan)) }}
                                    </span>

                                    <span>
                                        {{ $vacancy->lokasi ?: 'Lokasi fleksibel' }}
                                    </span>

                                    <span>
                                        Batas:
                                        {{ $vacancy->batas_lamaran ? $vacancy->batas_lamaran->format('d M Y') : 'Belum ditentukan' }}
                                    </span>
                                </div>

                                <p class="text-sm text-gray-500 mt-3 line-clamp-2">
                                    {{ $vacancy->deskripsi }}
                                </p>
                            </div>

                            <div class="flex items-center gap-2">
                                <a href="{{ route('vacancies.edit', $vacancy->id) }}"
                                   class="px-4 py-2 rounded-lg bg-green-50 text-green-800 text-sm font-bold hover:bg-green-100">
                                    Edit
                                </a>

                                <form action="{{ route('vacancies.destroy', $vacancy->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus lowongan ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="px-4 py-2 rounded-lg bg-red-50 text-red-700 text-sm font-bold hover:bg-red-100">
                                        Hapus
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="py-16 px-6 text-center">
                        <div class="text-5xl mb-4">💼</div>
                        <h3 class="text-lg font-bold text-[#183d32]">
                            Belum Ada Lowongan
                        </h3>
                        <p class="text-sm text-gray-500 mt-2">
                            Mulai buat lowongan pertama untuk menemukan talenta terbaik.
                        </p>

                        @if($company)
                            <a href="{{ route('vacancies.create') }}"
                               class="inline-flex mt-5 px-5 py-3 rounded-xl bg-[#176044] text-white text-sm font-bold">
                                Buat Lowongan Pertama
                            </a>
                        @endif
                    </div>
                @endforelse

                @if(method_exists($vacancies, 'links'))
                    <div class="p-5">
                        {{ $vacancies->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
