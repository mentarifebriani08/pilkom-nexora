
<x-app-layout>
    <div class="min-h-screen bg-[#f5f8f5] px-5 py-8 lg:px-10">
        <div class="max-w-4xl mx-auto">

            <a href="{{ route('companies.index') }}"
               class="text-sm text-green-700 font-semibold hover:underline">
                &larr; Kembali ke Profil Perusahaan
            </a>

            <div class="mt-6 mb-8">
                <p class="text-sm font-semibold text-green-700 mb-2">
                    NEXORA / COMPANY / EDIT
                </p>

                <h1 class="text-3xl font-extrabold text-[#183d32]">
                    Edit Profil Perusahaan
                </h1>

                <p class="text-sm text-gray-500 mt-2">
                    Perbarui informasi perusahaan agar tetap relevan dan akurat.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-xl bg-red-50 border border-red-200 text-red-700 px-5 py-4">
                    <p class="font-semibold mb-2">Periksa kembali data berikut:</p>
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-3xl border border-green-100 shadow-sm p-6 md:p-8">

                <form action="{{ route('companies.update', $company->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="space-y-6">

                        <div>
                            <label for="nama_perusahaan"
                                   class="block text-sm font-semibold text-[#183d32] mb-2">
                                Nama Perusahaan <span class="text-red-500">*</span>
                            </label>

                            <input type="text"
                                   id="nama_perusahaan"
                                   name="nama_perusahaan"
                                   value="{{ old('nama_perusahaan', $company->nama_perusahaan) }}"
                                   required
                                   maxlength="255"
                                   class="w-full rounded-xl border-gray-200 focus:border-green-700 focus:ring-green-700">

                            @error('nama_perusahaan')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="bidang_industri"
                                   class="block text-sm font-semibold text-[#183d32] mb-2">
                                Bidang Industri
                            </label>

                            <input type="text"
                                   id="bidang_industri"
                                   name="bidang_industri"
                                   value="{{ old('bidang_industri', $company->bidang_industri) }}"
                                   maxlength="255"
                                   class="w-full rounded-xl border-gray-200 focus:border-green-700 focus:ring-green-700">

                            @error('bidang_industri')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="alamat"
                                   class="block text-sm font-semibold text-[#183d32] mb-2">
                                Alamat Perusahaan
                            </label>

                            <input type="text"
                                   id="alamat"
                                   name="alamat"
                                   value="{{ old('alamat', $company->alamat) }}"
                                   maxlength="255"
                                   class="w-full rounded-xl border-gray-200 focus:border-green-700 focus:ring-green-700">

                            @error('alamat')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="website"
                                   class="block text-sm font-semibold text-[#183d32] mb-2">
                                Website Perusahaan
                            </label>

                            <input type="url"
                                   id="website"
                                   name="website"
                                   value="{{ old('website', $company->website) }}"
                                   maxlength="255"
                                   class="w-full rounded-xl border-gray-200 focus:border-green-700 focus:ring-green-700"
                                   placeholder="https://contoh.com">

                            @error('website')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="logo"
                                   class="block text-sm font-semibold text-[#183d32] mb-2">
                                URL Logo Perusahaan
                            </label>

                            <input type="url"
                                   id="logo"
                                   name="logo"
                                   value="{{ old('logo', $company->logo) }}"
                                   maxlength="255"
                                   class="w-full rounded-xl border-gray-200 focus:border-green-700 focus:ring-green-700"
                                   placeholder="https://contoh.com/logo.png">

                            @error('logo')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="deskripsi"
                                   class="block text-sm font-semibold text-[#183d32] mb-2">
                                Deskripsi Perusahaan
                            </label>

                            <textarea id="deskripsi"
                                      name="deskripsi"
                                      rows="5"
                                      class="w-full rounded-xl border-gray-200 focus:border-green-700 focus:ring-green-700">{{ old('deskripsi', $company->deskripsi) }}</textarea>

                            @error('deskripsi')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- STATUS VERIFIKASI --}}
                        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
                            <p class="text-sm font-semibold text-amber-800">
                                Status Verifikasi
                            </p>

                            <p class="text-sm text-amber-700 mt-1">
                                {{ ucfirst($company->status_verifikasi) }}.
                                Status verifikasi hanya dapat diubah oleh Admin Prodi.
                            </p>
                        </div>

                    </div>

                    <div class="flex flex-col sm:flex-row justify-end gap-3 pt-6 mt-6 border-t border-gray-100">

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
    </div>
</x-app-layout>
