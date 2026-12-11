
<x-app-layout>
    <div class="min-h-screen bg-[#f3f8f5]">
        <div class="max-w-[1400px] mx-auto px-5 sm:px-7 lg:px-9 py-8">

            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                <div>
                    <p class="text-sm font-semibold text-[#6b8b7d] mb-2">
                        PENGEMBANGAN TALENTA
                    </p>

                    <h1 class="text-3xl font-bold text-[#183d32]">
                        Sertifikasi Saya
                    </h1>

                    <p class="text-sm text-gray-500 mt-2">
                        Kelola sertifikat dan pencapaian profesional yang kamu miliki.
                    </p>
                </div>

                <a href="{{ route('certifications.create') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#176044] text-white font-semibold text-sm hover:bg-[#124b36] transition shadow-sm">
                    <span class="text-lg">+</span>
                    Tambah Sertifikat
                </a>
            </div>

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="mb-6 p-4 rounded-xl bg-green-100 text-green-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 p-4 rounded-xl bg-red-100 text-red-700 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Daftar Sertifikat --}}
            <div class="bg-white rounded-2xl border border-[#e1ebe5] shadow-sm overflow-hidden">

                <div class="px-6 py-5 border-b border-[#edf2ee]">
                    <h2 class="font-bold text-[#183d32] text-lg">
                        Daftar Sertifikat
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Sertifikat yang telah kamu tambahkan ke profil.
                    </p>
                </div>

                @forelse ($certifications as $certification)
                    <div class="p-6 border-b border-[#edf2ee] last:border-0">

                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                            {{-- Informasi Sertifikat --}}
                            <div class="flex gap-4">

                                <div class="w-12 h-12 shrink-0 rounded-xl bg-[#e9f4ed] flex items-center justify-center text-2xl">
                                    🏅
                                </div>

                                <div>
                                    <h3 class="font-bold text-[#183d32] text-base">
                                        {{ $certification->nama_sertifikat }}
                                    </h3>

                                    <p class="text-sm text-gray-500 mt-1">
                                        {{ $certification->penerbit ?: 'Penerbit tidak dicantumkan' }}
                                    </p>

                                    {{-- Tanggal --}}
                                    <div class="flex flex-wrap gap-x-5 gap-y-2 mt-3 text-xs text-gray-500">

                                        @if ($certification->tanggal_terbit)
                                            <span>
                                                Diterbitkan:
                                                {{ $certification->tanggal_terbit->format('d M Y') }}
                                            </span>
                                        @endif

                                        @if ($certification->tanggal_kedaluwarsa)
                                            <span>
                                                Kedaluwarsa:
                                                {{ $certification->tanggal_kedaluwarsa->format('d M Y') }}
                                            </span>
                                        @endif

                                    </div>

                                    {{-- ID Kredensial --}}
                                    @if ($certification->credential_id)
                                        <p class="text-xs text-gray-500 mt-2">
                                            ID Kredensial:
                                            {{ $certification->credential_id }}
                                        </p>
                                    @endif

                                    {{-- URL Kredensial --}}
                                    @if ($certification->credential_url)
                                        <a href="{{ $certification->credential_url }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="inline-block text-xs font-semibold text-[#176044] hover:underline mt-2">
                                            Lihat Kredensial →
                                        </a>
                                    @endif

                                    {{-- File Sertifikat Privat --}}
                                    @if ($certification->file_sertifikat)
                                        <a href="{{ route('certifications.file', $certification->id) }}"
                                           class="inline-flex items-center gap-1 text-xs font-semibold text-[#176044] hover:underline mt-2 ml-3">
                                            <span>Unduh File Sertifikat</span>
                                            <span>↓</span>
                                        </a>
                                    @endif

                                </div>
                            </div>

                            {{-- Tombol Aksi --}}
                            <div class="flex items-center gap-2 lg:shrink-0">

                                <a href="{{ route('certifications.edit', $certification->id) }}"
                                   class="px-4 py-2 rounded-lg bg-[#edf5ef] text-[#176044] text-sm font-semibold hover:bg-[#dcebe0] transition">
                                    Edit
                                </a>

                                <form action="{{ route('certifications.destroy', $certification->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus sertifikat ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="px-4 py-2 rounded-lg bg-red-50 text-red-600 text-sm font-semibold hover:bg-red-100 transition">
                                        Hapus
                                    </button>

                                </form>
                            </div>

                        </div>
                    </div>

                @empty

                    {{-- Kondisi Belum Ada Sertifikat --}}
                    <div class="px-6 py-16 text-center">

                        <div class="text-5xl mb-4">
                            📜
                        </div>

                        <h3 class="text-lg font-bold text-[#183d32]">
                            Belum Ada Sertifikat
                        </h3>

                        <p class="text-sm text-gray-500 mt-2 max-w-md mx-auto">
                            Tambahkan sertifikat yang pernah kamu peroleh untuk memperkuat profil dan menunjukkan kompetensimu.
                        </p>

                        <a href="{{ route('certifications.create') }}"
                           class="inline-flex mt-6 px-5 py-3 rounded-xl bg-[#176044] text-white text-sm font-semibold hover:bg-[#124b36] transition">
                            Tambahkan Sertifikat
                        </a>

                    </div>

                @endforelse

            </div>
        </div>
    </div>
</x-app-layout>