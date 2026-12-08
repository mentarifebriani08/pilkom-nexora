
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
                    Edit Profil Perusahaan
                </h1>
                <p class="text-sm text-gray-500 mt-2">
                    Perbarui informasi perusahaan Anda.
                </p>
            </div>

            <form action="{{ route('companies.update') }}" method="POST"
                  class="bg-white rounded-3xl border border-green-100 shadow-sm p-7 space-y-6">
                @csrf
                @method('PUT')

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
                           value="{{ old('nama_perusahaan', $company->nama_perusahaan) }}"
                           required
                           class="w-full rounded-xl border-gray-200 focus:border-green-700 focus:ring-green-700">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-[#183d32] mb-2">
                        Bidang Industri
                    </label>
                    <input type="text" name="bidang_industri"
                           value="{{ old('bidang_industri', $company->bidang_industri) }}"
                           class="w-full rounded-xl border-gray-200 focus:border-green-700 focus:ring-green-700">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-[#183d32] mb-2">
                        Alamat Perusahaan
                    </label>
                    <input type="text" name="alamat"
                           value="{{ old('alamat', $company->alamat) }}"
                           class="w-full rounded-xl border-gray-200 focus:border-green-700 focus:ring-green-700">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-[#183d32] mb-2">
                        Website Perusahaan
                    </label>
                    <input type="url" name="website"
                           value="{{ old('website', $company->website) }}"
                           class="w-full rounded-xl border-gray-200 focus:border-green-700 focus:ring-green-700">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-[#183d32] mb-2">
                        URL Logo Perusahaan
                    </label>
                    <input type="url" name="logo"
                           value="{{ old('logo', $company->logo) }}"
                           class="w-full rounded-xl border-gray-200 focus:border-green-700 focus:ring-green-700">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-[#183d32] mb-2">
                        Deskripsi Perusahaan
                    </label>
                    <textarea name="deskripsi" rows="5"
                              class="w-full rounded-xl border-gray-200 focus:border-green-700 focus:ring-green-700">{{ old('deskripsi', $company->deskripsi) }}</textarea>
                </div>

                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
                    <p class="text-sm font-semibold text-amber-800">
                        Status Verifikasi
                    </p>
                    <p class="text-sm text-amber-700 mt-1">
                        {{ ucfirst($company->status_verifikasi) }}. Status verifikasi hanya dapat diubah oleh Admin Prodi.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('companies.index') }}"
                       class="px-5 py-3 rounded-xl border border-gray-200 text-gray-600 font-semibold text-center hover:bg-gray-50">
                        Batal
                    </a>

                    <button type="submit"
                            class="px-6 py-3 rounded-xl bg-[#176044] text-white font-semibold hover:bg-[#123d32] transition">
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
