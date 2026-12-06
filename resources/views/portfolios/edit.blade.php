
<x-app-layout>
    <div class="min-h-screen bg-[#f3f8f5] py-8">
        <div class="max-w-4xl mx-auto px-5 sm:px-7">

            <a href="{{ route('portfolios.index') }}"
               class="inline-flex items-center text-sm font-semibold text-[#176044] hover:underline mb-6">
                ← Kembali ke Digital Portfolio
            </a>

            <div class="bg-white rounded-2xl shadow-sm border border-green-100 overflow-hidden">

                <div class="bg-gradient-to-r from-[#123d32] to-[#26734f] p-8 text-white">
                    <p class="text-sm font-semibold text-green-200 mb-2">
                        TALENT DEVELOPMENT
                    </p>
                    <h1 class="text-2xl font-bold">
                        Edit Portofolio
                    </h1>
                    <p class="text-green-100 text-sm mt-2">
                        Perbarui informasi proyek atau karya yang sudah kamu tambahkan.
                    </p>
                </div>

                <form action="{{ route('portfolios.update', $portfolio->id) }}"
                      method="POST" class="p-8 space-y-6">

                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Judul Proyek <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="judul"
                               value="{{ old('judul', $portfolio->judul) }}"
                               class="w-full rounded-xl border-gray-300 focus:border-[#176044] focus:ring-[#176044]"
                               required>
                        @error('judul')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Kategori Proyek
                            </label>
                            <select name="kategori"
                                    class="w-full rounded-xl border-gray-300 focus:border-[#176044] focus:ring-[#176044]">
                                <option value="">Pilih kategori</option>
                                @foreach(['Web Development', 'Mobile Development', 'UI/UX Design', 'Data Science', 'Internet of Things', 'Artificial Intelligence', 'Lainnya'] as $kategori)
                                    <option value="{{ $kategori }}"
                                        {{ old('kategori', $portfolio->kategori) == $kategori ? 'selected' : '' }}>
                                        {{ $kategori }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori')
                                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Tahun Pengerjaan
                            </label>
                            <input type="number" name="tahun_pengerjaan"
                                   value="{{ old('tahun_pengerjaan', $portfolio->tahun_pengerjaan) }}"
                                   min="2000" max="{{ date('Y') }}"
                                   class="w-full rounded-xl border-gray-300 focus:border-[#176044] focus:ring-[#176044]">
                            @error('tahun_pengerjaan')
                                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Deskripsi Proyek
                        </label>
                        <textarea name="deskripsi" rows="4"
                                  class="w-full rounded-xl border-gray-300 focus:border-[#176044] focus:ring-[#176044]">{{ old('deskripsi', $portfolio->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Teknologi atau Tools
                        </label>
                        <input type="text" name="teknologi"
                               value="{{ old('teknologi', $portfolio->teknologi) }}"
                               placeholder="Contoh: Laravel, MySQL, Tailwind CSS"
                               class="w-full rounded-xl border-gray-300 focus:border-[#176044] focus:ring-[#176044]">
                        @error('teknologi')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Link Proyek
                        </label>
                        <input type="url" name="link_proyek"
                               value="{{ old('link_proyek', $portfolio->link_proyek) }}"
                               placeholder="https://github.com/username/project"
                               class="w-full rounded-xl border-gray-300 focus:border-[#176044] focus:ring-[#176044]">
                        @error('link_proyek')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Link Gambar Proyek
                        </label>
                        <input type="url" name="image_url"
                               value="{{ old('image_url', $portfolio->image_url) }}"
                               placeholder="https://contoh.com/gambar-proyek.jpg"
                               class="w-full rounded-xl border-gray-300 focus:border-[#176044] focus:ring-[#176044]">
                        @error('image_url')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col sm:flex-row justify-end gap-3 pt-5 border-t border-gray-100">
                        <a href="{{ route('portfolios.index') }}"
                           class="px-6 py-3 text-center rounded-xl border border-gray-300 text-gray-600 font-semibold hover:bg-gray-50">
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
