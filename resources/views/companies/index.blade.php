
<x-app-layout>
    <div class="min-h-screen bg-[#f5f8f5] px-5 py-8 lg:px-10">
        <div class="max-w-6xl mx-auto">

            {{-- HEADER --}}
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
                <div>
                    <p class="text-sm font-semibold text-green-700 mb-2">
                        NEXORA / COMPANY
                    </p>
                    <h1 class="text-3xl font-extrabold text-[#183d32]">
                        Profil Perusahaan
                    </h1>
                    <p class="text-sm text-gray-500 mt-2">
                        Kelola informasi perusahaan dan identitas bisnis Anda.
                    </p>
                </div>

                @if (!$company)
                    <a href="{{ route('companies.create') }}"
                       class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-[#176044] text-white font-semibold hover:bg-[#123d32] transition">
                        + Buat Profil Perusahaan
                    </a>
                @else
                    <a href="{{ route('companies.edit', $company->id) }}"
                       class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-[#176044] text-white font-semibold hover:bg-[#123d32] transition">
                        Edit Profil
                    </a>
                @endif
            </div>

            {{-- NOTIFIKASI --}}
            @foreach (['success' => 'green', 'error' => 'red', 'info' => 'blue'] as $type => $color)
                @if (session($type))
                    <div class="mb-5 rounded-xl bg-{{ $color }}-100 border border-{{ $color }}-200 text-{{ $color }}-800 px-5 py-3">
                        {{ session($type) }}
                    </div>
                @endif
            @endforeach

            @if ($errors->any())
                <div class="mb-5 rounded-xl bg-red-50 border border-red-200 text-red-700 px-5 py-3">
                    <p class="font-semibold mb-2">Terjadi kesalahan:</p>
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (!$company)

                {{-- PROFIL BELUM ADA --}}
                <div class="bg-white rounded-3xl border border-green-100 p-10 text-center shadow-sm">
                    <div class="w-20 h-20 mx-auto rounded-2xl bg-green-50 flex items-center justify-center mb-5">
                        <svg class="w-10 h-10 text-[#176044]" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.7"
                                  d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01M15 14v.01M15 17v.01"/>
                        </svg>
                    </div>

                    <h2 class="text-xl font-bold text-[#183d32]">
                        Profil Perusahaan Belum Dibuat
                    </h2>

                    <p class="text-gray-500 text-sm mt-2 max-w-md mx-auto">
                        Lengkapi profil perusahaan agar dapat memperkenalkan perusahaan dan membuka peluang karier bagi talenta.
                    </p>

                    <a href="{{ route('companies.create') }}"
                       class="inline-flex mt-6 px-6 py-3 rounded-xl bg-[#176044] text-white font-semibold hover:bg-[#123d32] transition">
                        Buat Profil Sekarang
                    </a>
                </div>

            @else

                {{-- PROFIL PERUSAHAAN --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    <div class="lg:col-span-2 bg-white rounded-3xl border border-green-100 shadow-sm p-7">

                        <div class="flex flex-col sm:flex-row gap-5 items-start">

                            <div class="w-20 h-20 rounded-2xl bg-green-50 flex items-center justify-center overflow-hidden shrink-0">
                                @if ($company->logo)
                                    <img src="{{ $company->logo }}"
                                         alt="Logo perusahaan"
                                         class="w-full h-full object-cover">
                                @else
                                    <span class="text-3xl font-extrabold text-[#176044]">
                                        {{ strtoupper(substr($company->nama_perusahaan, 0, 1)) }}
                                    </span>
                                @endif
                            </div>

                            <div class="flex-1">
                                <h2 class="text-2xl font-extrabold text-[#183d32]">
                                    {{ $company->nama_perusahaan }}
                                </h2>

                                <p class="text-gray-500 mt-1">
                                    {{ $company->bidang_industri ?? 'Industri belum ditentukan' }}
                                </p>

                                <div class="mt-4">
                                    @if ($company->status_verifikasi === 'verified')
                                        <span class="px-3 py-1.5 rounded-full bg-green-100 text-green-800 text-xs font-bold">
                                            Terverifikasi
                                        </span>
                                    @elseif ($company->status_verifikasi === 'rejected')
                                        <span class="px-3 py-1.5 rounded-full bg-red-100 text-red-800 text-xs font-bold">
                                            Verifikasi Ditolak
                                        </span>
                                    @else
                                        <span class="px-3 py-1.5 rounded-full bg-amber-100 text-amber-800 text-xs font-bold">
                                            Menunggu Verifikasi
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-gray-100 my-7"></div>

                        <h3 class="font-bold text-[#183d32] mb-3">
                            Tentang Perusahaan
                        </h3>

                        <p class="text-sm text-gray-600 leading-7 whitespace-pre-line">
                            {{ $company->deskripsi ?: 'Belum ada deskripsi perusahaan.' }}
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-7">

                            <div>
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">
                                    Alamat
                                </p>
                                <p class="text-sm text-[#183d32] mt-2">
                                    {{ $company->alamat ?: 'Belum diisi' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">
                                    Website
                                </p>

                                @if ($company->website)
                                    <a href="{{ $company->website }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="text-sm text-green-700 hover:underline mt-2 inline-block">
                                        {{ $company->website }}
                                    </a>
                                @else
                                    <p class="text-sm text-gray-500 mt-2">
                                        Belum diisi
                                    </p>
                                @endif
                            </div>

                        </div>
                    </div>

                    {{-- SIDEBAR --}}
                    <div class="bg-[#123d32] rounded-3xl p-7 text-white shadow-sm">
                        <p class="text-sm text-green-200 font-semibold">
                            COMPANY PROFILE
                        </p>

                        <h3 class="text-2xl font-extrabold mt-3">
                            Bangun koneksi dengan talenta terbaik.
                        </h3>

                        <p class="text-sm text-green-100 leading-6 mt-4">
                            Profil perusahaan menjadi identitas awal untuk memperkenalkan organisasi Anda di ekosistem NEXORA.
                        </p>

                        <div class="mt-7 pt-5 border-t border-white/20">
                            <p class="text-xs text-green-200">
                                Terdaftar sejak
                            </p>
                            <p class="font-semibold mt-1">
                                {{ $company->created_at->format('d F Y') }}
                            </p>
                        </div>
                    </div>

                </div>

                {{-- KELOLA PROFIL --}}
                <div class="mt-6 bg-white border border-green-100 rounded-2xl p-5 flex flex-col sm:flex-row justify-between gap-4 items-start sm:items-center">
                    <div>
                        <h3 class="font-bold text-[#183d32]">
                            Kelola Profil
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Perbarui informasi perusahaan jika terdapat perubahan.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-3">

                        <a href="{{ route('companies.edit', $company->id) }}"
                           class="px-4 py-2.5 rounded-xl bg-[#176044] text-white text-sm font-semibold hover:bg-[#123d32]">
                            Edit Profil
                        </a>

                        <form action="{{ route('companies.destroy', $company->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus profil perusahaan?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="px-4 py-2.5 rounded-xl border border-red-200 text-red-600 text-sm font-semibold hover:bg-red-50">
                                Hapus Profil
                            </button>
                        </form>

                    </div>
                </div>

            @endif

        </div>
    </div>
</x-app-layout>
