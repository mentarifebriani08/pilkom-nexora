
<x-app-layout>
    <div class="min-h-screen bg-[#f3f8f5] py-8">
        <div class="max-w-7xl mx-auto px-5 sm:px-7">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                <div>
                    <p class="text-sm font-semibold text-[#176044] mb-2">
                        TALENT DEVELOPMENT
                    </p>
                    <h1 class="text-3xl font-bold text-[#183d32]">
                        Digital Portfolio
                    </h1>
                    <p class="text-gray-500 mt-2">
                        Kelola dan tampilkan karya serta pengalaman proyek terbaikmu.
                    </p>
                </div>

                <a href="{{ route('portfolios.create') }}"
                   class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-[#176044] text-white font-semibold hover:bg-[#123d32] transition">
                    + Tambah Portofolio
                </a>
            </div>

            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-green-100 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 rounded-xl bg-red-100 text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @if($portfolios->isEmpty())
                <div class="bg-white rounded-2xl border border-green-100 p-12 text-center shadow-sm">
                    <div class="text-5xl mb-4">📁</div>
                    <h2 class="text-xl font-bold text-[#183d32]">
                        Belum Ada Portofolio
                    </h2>
                    <p class="text-gray-500 mt-2 mb-6">
                        Mulai tambahkan proyek atau karya yang pernah kamu kerjakan.
                    </p>
                    <a href="{{ route('portfolios.create') }}"
                       class="inline-block px-5 py-3 rounded-xl bg-[#176044] text-white font-semibold hover:bg-[#123d32]">
                        Tambahkan Karya Pertama
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach($portfolios as $portfolio)
                        <div class="bg-white rounded-2xl overflow-hidden border border-green-100 shadow-sm hover:shadow-md transition">

                            @if($portfolio->image_url)
                                <img src="{{ $portfolio->image_url }}"
                                     alt="{{ $portfolio->judul }}"
                                     class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gradient-to-br from-[#dcefe3] to-[#b9d8c4] flex items-center justify-center">
                                    <span class="text-5xl">💻</span>
                                </div>
                            @endif

                            <div class="p-6">
                                <div class="flex items-center justify-between gap-3 mb-3">
                                    <span class="text-xs font-bold px-3 py-1 rounded-full bg-green-100 text-[#176044]">
                                        {{ $portfolio->kategori ?? 'Proyek' }}
                                    </span>

                                    @if($portfolio->tahun_pengerjaan)
                                        <span class="text-xs text-gray-400">
                                            {{ $portfolio->tahun_pengerjaan }}
                                        </span>
                                    @endif
                                </div>

                                <h2 class="text-xl font-bold text-[#183d32] mb-2">
                                    {{ $portfolio->judul }}
                                </h2>

                                <p class="text-sm text-gray-500 leading-relaxed">
                                    {{ Str::limit($portfolio->deskripsi, 110) }}
                                </p>

                                @if($portfolio->teknologi)
                                    <div class="mt-4">
                                        <p class="text-xs font-semibold text-gray-400 mb-1">
                                            TEKNOLOGI
                                        </p>
                                        <p class="text-sm text-[#176044]">
                                            {{ $portfolio->teknologi }}
                                        </p>
                                    </div>
                                @endif

                                <div class="flex flex-wrap items-center gap-3 mt-6 pt-4 border-t border-gray-100">
                                    @if($portfolio->link_proyek)
                                        <a href="{{ $portfolio->link_proyek }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="text-sm font-semibold text-[#176044] hover:underline">
                                            Lihat Proyek ↗
                                        </a>
                                    @endif

                                    <a href="{{ route('portfolios.edit', $portfolio->id) }}"
                                       class="text-sm font-semibold text-blue-600 hover:underline">
                                        Edit
                                    </a>

                                    <form action="{{ route('portfolios.destroy', $portfolio->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus portofolio ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-sm font-semibold text-red-500 hover:underline">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
