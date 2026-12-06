
<x-app-layout>
    <div class="min-h-screen bg-[#f3f8f5]">
        <div class="max-w-[1400px] mx-auto px-5 sm:px-7 lg:px-9 py-8">

            {{-- HEADER --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                <div>
                    <p class="text-sm font-semibold text-[#69917d] mb-2">
                        PENGEMBANGAN DIRI
                    </p>
                    <h1 class="text-2xl md:text-3xl font-bold text-[#183d32]">
                        Competency Mapping
                    </h1>
                    <p class="text-sm text-gray-500 mt-2">
                        Kelola dan tunjukkan kemampuan yang kamu miliki.
                    </p>
                </div>

                <a href="{{ route('competencies.create') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#176044] text-white text-sm font-semibold hover:bg-[#124b35] transition">
                    <span class="text-lg">+</span>
                    Tambah Kompetensi
                </a>
            </div>

            {{-- SUCCESS MESSAGE --}}
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- SUMMARY --}}
            <div class="bg-white rounded-2xl p-6 border border-[#e4eee7] shadow-sm mb-7">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm text-gray-500">
                            Total Kompetensi
                        </p>
                        <h2 class="text-3xl font-bold text-[#183d32] mt-2">
                            {{ $competencies->count() }}
                        </h2>
                        <p class="text-xs text-gray-400 mt-1">
                            Kompetensi yang sudah kamu tambahkan
                        </p>
                    </div>

                    <div class="w-14 h-14 rounded-2xl bg-[#e9f4ed] flex items-center justify-center text-2xl">
                        ✦
                    </div>
                </div>
            </div>

            {{-- COMPETENCY LIST --}}
            <div class="mb-4">
                <h2 class="text-lg font-bold text-[#183d32]">
                    Daftar Kompetensi Saya
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Tingkat penguasaan kemampuan yang tercatat pada profilmu.
                </p>
            </div>

            @forelse($competencies as $item)
                <div class="bg-white border border-[#e4eee7] rounded-2xl p-5 sm:p-6 mb-4 shadow-sm">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-5">

                        <div class="flex-1">
                            <div class="flex flex-wrap items-center gap-2 mb-3">
                                <span class="px-3 py-1 rounded-full bg-[#edf5ef] text-[#176044] text-xs font-semibold">
                                    {{ $item->kategori ?? 'Umum' }}
                                </span>

                                <span class="px-3 py-1 rounded-full bg-[#f3f5f4] text-gray-600 text-xs font-semibold">
                                    {{ ucfirst($item->pivot->level) }}
                                </span>
                            </div>

                            <h3 class="text-lg font-bold text-[#183d32]">
                                {{ $item->nama_kompetensi }}
                            </h3>

                            <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                                {{ $item->deskripsi ?? 'Belum ada deskripsi kompetensi.' }}
                            </p>

                            @if($item->pivot->keterangan)
                                <div class="mt-4 p-4 rounded-xl bg-[#f7faf8]">
                                    <p class="text-xs font-semibold text-[#176044] mb-1">
                                        KETERANGAN PENGALAMAN
                                    </p>
                                    <p class="text-sm text-gray-600 leading-relaxed">
                                        {{ $item->pivot->keterangan }}
                                    </p>
                                </div>
                            @endif
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('competencies.edit', $item->pivot->id) }}"
                               class="px-4 py-2 rounded-lg border border-[#dce9df] text-[#176044] text-sm font-semibold hover:bg-[#edf5ef] transition">
                                Edit
                            </a>

                            <form action="{{ route('competencies.destroy', $item->pivot->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus kompetensi ini dari profilmu?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="px-4 py-2 rounded-lg border border-red-100 text-red-600 text-sm font-semibold hover:bg-red-50 transition">
                                    Hapus
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            @empty
                <div class="bg-white border border-dashed border-[#cbded0] rounded-2xl p-10 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-[#edf5ef] flex items-center justify-center mx-auto mb-4 text-2xl">
                        ✦
                    </div>

                    <h3 class="text-lg font-bold text-[#183d32]">
                        Belum Ada Kompetensi
                    </h3>

                    <p class="text-sm text-gray-500 mt-2 max-w-md mx-auto">
                        Tambahkan kemampuan yang kamu kuasai agar perusahaan dapat mengenali potensi dan keahlianmu.
                    </p>

                    <a href="{{ route('competencies.create') }}"
                       class="inline-flex mt-5 px-5 py-3 rounded-xl bg-[#176044] text-white text-sm font-semibold hover:bg-[#124b35] transition">
                        Tambahkan Kompetensi Pertama
                    </a>
                </div>
            @endforelse

        </div>
    </div>
</x-app-layout>
