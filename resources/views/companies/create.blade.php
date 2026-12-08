
<x-app-layout>
    <div class="min-h-screen bg-[#f5f8f5] px-5 py-8 lg:px-10">
        <div class="max-w-4xl mx-auto">

            <a href="{{ route('companies.index') }}"
               class="text-sm text-green-700 font-semibold hover:underline">
                ← Kembali ke Profil Perusahaan
            </a>

            <div class="mt-6 mb-8">
                <p class="text-sm font-semibold text-green-700">NEXORA / COMPANY</p>
                <h1 class="text-3xl font-extrabold text-[#183d32] mt-2">
                    Buat Profil Perusahaan
                </h1>
                <p class="text-sm text-gray-500 mt-2">
                    Isi informasi dasar perusahaan untuk membangun identitas di NEXORA.
                </p>
            </div>

            <form action="{{ route('companies.store') }}" method="POST"
                  class="bg-white rounded-3xl border border-green-100 shadow-sm p-7 space-y-6">
                @csrf

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-sm text-red-700">
                        <p class="font-bold mb-2">Periksa kembali isian berikut:</p>
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <label class="block text-sm font-semibold text-[#183d32] mb-2">
                        Nama Perusahaan *
                    </label>
                    <input type="text" name="nama_perusahaan"
                           value="{{ old('nama_perusahaan') }}" required
                           class="w-full rounded-xl border-gray-200 focus:border-green-700 focus:ring-green-700"
                           placeholder="Contoh: PT Teknologi Nusantara">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-[#183d32] mb-2">
                        Bidang Industri
                    </label>
                    <input type="text" name="bidang_industri"
                           value="{{ old('bidang_industri') }}"
                           class="w-full rounded-xl border-gray-200 focus:border-green-700 focus:ring-green-700"
                           placeholder="Contoh: Teknologi Informasi">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-[#183d32] mb-2">
                        Alamat Perusahaan
                    </label>
                    <input type="text" name="alamat" value="{{ old('alamat') }}"
                           class="w-full rounded-xl border-gray-200 focus:border-green-700 focus:ring-green-700"
                           placeholder="Alamat kantor perusahaan">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-[#183d32] mb-2">
                        Website Perusahaan
                    </label>
                    <input type="url" name="website" value="{{ old('website') }}"
                           class="w-full rounded-xl border-gray-200 focus:border-green-700 focus:ring-green-700"
                           placeholder="https://perusahaan.com">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-[#183d32] mb-2">
                        URL Logo Perusahaan
                    </label>
                    <input type="url" name="logo" value="{{ old('logo') }}"
                           class="w-full rounded-xl border-gray-200 focus:border-green-700 focus:ring-green-700"
                           placeholder="https://contoh.com/logo.png">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-[#183d32] mb-2">
                        Deskripsi Perusahaan
                    </label>
                    <textarea name="deskripsi" rows="5"
                              class="w-full rounded-xl border-gray-200 focus:border-green-700 focus:ring-green-700"
                              placeholder="Ceritakan profil dan bidang usaha perusahaan...">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('companies.index') }}"
                       class="px-5 py-3 rounded-xl border border-gray-200 text-gray-600 font-semibold text-center hover:bg-gray-50">
                        Batal
                    </a>

                    <button type="submit"
                            class="px-6 py-3 rounded-xl bg-[#176044] text-white font-semibold hover:bg-[#123d32] transition">
                        Simpan Profil
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
