
<x-app-layout>
    <div class="min-h-screen bg-[#f3f8f5]">
        <div class="max-w-5xl mx-auto px-5 sm:px-7 py-8">

            {{-- HEADER --}}
            <div class="mb-7">
                <a href="{{ route('vacancies.index') }}"
                   class="text-sm font-semibold text-emerald-700 hover:text-emerald-900">
                    &larr; Kembali ke Lowongan
                </a>

                <p class="text-sm font-bold text-emerald-600 mt-5 tracking-wider">
                    COMPANY WORKSPACE
                </p>

                <h1 class="text-3xl font-extrabold text-[#183d32] mt-2">
                    Tambah Lowongan
                </h1>

                <p class="text-sm text-gray-500 mt-2">
                    Isi informasi pekerjaan dan kompetensi yang dibutuhkan.
                </p>
            </div>

            {{-- INFORMASI VERIFIKASI --}}
            <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 p-5">
                <h3 class="font-bold text-amber-900">
                    Lowongan akan melalui proses verifikasi
                </h3>
                <p class="text-sm text-amber-800 leading-6 mt-1">
                    Setelah dikirim, lowongan akan diperiksa oleh Admin Prodi.
                    Lowongan baru dapat ditampilkan kepada publik setelah disetujui.
                </p>
            </div>

            {{-- ERROR VALIDASI --}}
            @if ($errors->any())
                <div class="mb-6 p-5 rounded-xl bg-red-50 border border-red-200 text-red-700">
                    <p class="font-bold mb-2">Periksa kembali data berikut:</p>
                    <ul class="list-disc pl-5 text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- FORM --}}
            <form action="{{ route('vacancies.store') }}"
                  method="POST"
                  class="space-y-6">
                @csrf

                {{-- INFORMASI PEKERJAAN --}}
                <div class="bg-white rounded-2xl border border-[#e3ebe5] shadow-sm p-6 md:p-8">
                    <div class="mb-6">
                        <h2 class="text-lg font-bold text-[#183d32]">
                            Informasi Pekerjaan
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Masukkan informasi dasar posisi yang ditawarkan.
                        </p>
                    </div>

                    <div class="space-y-5">

                        {{-- JUDUL --}}
                        <div>
                            <label for="judul_lowongan"
                                   class="block text-sm font-semibold text-gray-700 mb-2">
                                Judul Lowongan *
                            </label>
                            <input type="text"
                                   id="judul_lowongan"
                                   name="judul_lowongan"
                                   value="{{ old('judul_lowongan') }}"
                                   required
                                   placeholder="Contoh: Junior Web Developer"
                                   class="w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">

                            @error('judul_lowongan')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- JENIS PEKERJAAN --}}
                        <div>
                            <label for="jenis_pekerjaan"
                                   class="block text-sm font-semibold text-gray-700 mb-2">
                                Jenis Pekerjaan *
                            </label>

                            <select id="jenis_pekerjaan"
                                    name="jenis_pekerjaan"
                                    required
                                    class="w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">
                                <option value="">Pilih jenis pekerjaan</option>
                                <option value="full_time" @selected(old('jenis_pekerjaan') == 'full_time')>
                                    Full Time
                                </option>
                                <option value="part_time" @selected(old('jenis_pekerjaan') == 'part_time')>
                                    Part Time
                                </option>
                                <option value="internship" @selected(old('jenis_pekerjaan') == 'internship')>
                                    Internship / Magang
                                </option>
                                <option value="freelance" @selected(old('jenis_pekerjaan') == 'freelance')>
                                    Freelance
                                </option>
                            </select>

                            @error('jenis_pekerjaan')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- LOKASI --}}
                        <div>
                            <label for="lokasi"
                                   class="block text-sm font-semibold text-gray-700 mb-2">
                                Lokasi Pekerjaan *
                            </label>

                            <input type="text"
                                   id="lokasi"
                                   name="lokasi"
                                   value="{{ old('lokasi') }}"
                                   required
                                   placeholder="Contoh: Bandung / Remote"
                                   class="w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">

                            @error('lokasi')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- DESKRIPSI --}}
                        <div>
                            <label for="deskripsi"
                                   class="block text-sm font-semibold text-gray-700 mb-2">
                                Deskripsi Pekerjaan *
                            </label>

                            <textarea id="deskripsi"
                                      name="deskripsi"
                                      rows="5"
                                      required
                                      placeholder="Jelaskan tanggung jawab dan gambaran pekerjaan..."
                                      class="w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">{{ old('deskripsi') }}</textarea>

                            @error('deskripsi')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- KUALIFIKASI --}}
                        <div>
                            <label for="kualifikasi"
                                   class="block text-sm font-semibold text-gray-700 mb-2">
                                Kualifikasi *
                            </label>

                            <textarea id="kualifikasi"
                                      name="kualifikasi"
                                      rows="5"
                                      required
                                      placeholder="Tuliskan persyaratan kandidat..."
                                      class="w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">{{ old('kualifikasi') }}</textarea>

                            @error('kualifikasi')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- BATAS LAMARAN --}}
                        <div>
                            <label for="batas_lamaran"
                                   class="block text-sm font-semibold text-gray-700 mb-2">
                                Batas Akhir Lamaran *
                            </label>

                            <input type="date"
                                   id="batas_lamaran"
                                   name="batas_lamaran"
                                   value="{{ old('batas_lamaran') }}"
                                   min="{{ date('Y-m-d') }}"
                                   required
                                   class="w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">

                            @error('batas_lamaran')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- KOMPETENSI --}}
                <div class="bg-white rounded-2xl border border-[#e3ebe5] shadow-sm p-6 md:p-8">
                    <div class="mb-5">
                        <h2 class="text-lg font-bold text-[#183d32]">
                            Kompetensi yang Dibutuhkan
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Pilih kompetensi, tingkat kemampuan minimum, dan status wajib.
                        </p>
                    </div>

                    @if(isset($competencies) && $competencies->count() > 0)
                        <div class="space-y-4">
                            @foreach($competencies as $index => $competency)
                                <div class="rounded-xl border border-gray-200 p-4">

                                    {{-- PILIH KOMPETENSI --}}
                                    <label class="flex items-center gap-3 mb-4">
                                        <input type="checkbox"
                                               name="competencies[{{ $index }}][id]"
                                               value="{{ $competency->id }}"
                                               @checked(old("competencies.$index.id") == $competency->id)
                                               class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">

                                        <span class="font-semibold text-gray-800">
                                            {{ $competency->nama_kompetensi }}
                                        </span>
                                    </label>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 ml-7">

                                        {{-- LEVEL --}}
                                        <div>
                                            <label class="block text-sm font-medium text-gray-600 mb-2">
                                                Tingkat Minimum
                                            </label>

                                            <select name="competencies[{{ $index }}][level]"
                                                    class="w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">
                                                <option value="beginner" @selected(old("competencies.$index.level", 'beginner') == 'beginner')>
                                                    Beginner
                                                </option>
                                                <option value="intermediate" @selected(old("competencies.$index.level") == 'intermediate')>
                                                    Intermediate
                                                </option>
                                                <option value="advanced" @selected(old("competencies.$index.level") == 'advanced')>
                                                    Advanced
                                                </option>
                                                <option value="expert" @selected(old("competencies.$index.level") == 'expert')>
                                                    Expert
                                                </option>
                                            </select>
                                        </div>

                                        {{-- STATUS KOMPETENSI --}}
                                        <div>
                                            <label class="block text-sm font-medium text-gray-600 mb-2">
                                                Status Kompetensi
                                            </label>

                                            <select name="competencies[{{ $index }}][mandatory]"
                                                    class="w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">
                                                <option value="1" @selected(old("competencies.$index.mandatory", '1') == '1')>
                                                    Wajib
                                                </option>
                                                <option value="0" @selected(old("competencies.$index.mandatory") == '0')>
                                                    Diutamakan
                                                </option>
                                            </select>
                                        </div>

                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-500 bg-gray-50 border border-gray-200 rounded-xl p-4">
                            Belum ada data kompetensi yang tersedia.
                        </p>
                    @endif

                    @error('competencies')
                        <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- TOMBOL --}}
                <div class="flex flex-col-reverse sm:flex-row justify-end gap-3">
                    <a href="{{ route('vacancies.index') }}"
                       class="px-6 py-3 rounded-xl border border-gray-200 bg-white text-gray-600 text-sm font-bold text-center hover:bg-gray-50">
                        Batal
                    </a>

                    <button type="submit"
                            class="px-6 py-3 rounded-xl bg-emerald-700 text-white text-sm font-bold hover:bg-emerald-800 transition shadow-sm">
                        Kirim untuk Verifikasi
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
