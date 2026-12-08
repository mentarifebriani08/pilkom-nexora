
<x-app-layout>
    <div class="min-h-screen bg-[#f3f8f5]">
        <div class="max-w-5xl mx-auto px-5 sm:px-7 py-8">

            {{-- HEADER --}}
            <div class="mb-7">
                <a href="{{ route('vacancies.index') }}"
                   class="text-sm font-semibold text-emerald-700 hover:text-emerald-900">
                    &larr; Kembali ke Lowongan
                </a>

                <p class="text-sm font-bold text-emerald-600 mt-5">
                    COMPANY WORKSPACE
                </p>

                <h1 class="text-3xl font-extrabold text-[#183d32] mt-2">
                    Tambah Lowongan
                </h1>

                <p class="text-sm text-gray-500 mt-2">
                    Isi informasi pekerjaan dan kompetensi yang dibutuhkan.
                </p>
            </div>

            {{-- VALIDATION ERRORS --}}
            @if($errors->any())
                <div class="mb-6 p-5 rounded-xl bg-red-50 border border-red-200 text-red-700">
                    <p class="font-bold mb-2">Periksa kembali data berikut:</p>
                    <ul class="list-disc pl-5 text-sm space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('vacancies.store') }}" method="POST" class="space-y-6">
                @csrf

                {{-- INFORMASI LOWONGAN --}}
                <div class="bg-white rounded-2xl border border-green-100 shadow-sm p-6 md:p-8">
                    <h2 class="text-lg font-extrabold text-[#183d32]">
                        Informasi Lowongan
                    </h2>

                    <p class="text-sm text-gray-500 mt-1 mb-6">
                        Informasi dasar mengenai posisi pekerjaan.
                    </p>

                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Judul Lowongan *
                            </label>
                            <input type="text" name="judul_lowongan"
                                   value="{{ old('judul_lowongan') }}"
                                   required maxlength="255"
                                   placeholder="Contoh: Junior Web Developer"
                                   class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    Jenis Pekerjaan *
                                </label>
                                <select name="jenis_pekerjaan" required
                                        class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                                    <option value="full_time" @selected(old('jenis_pekerjaan') === 'full_time')>Full Time</option>
                                    <option value="part_time" @selected(old('jenis_pekerjaan') === 'part_time')>Part Time</option>
                                    <option value="internship" @selected(old('jenis_pekerjaan') === 'internship')>Internship</option>
                                    <option value="freelance" @selected(old('jenis_pekerjaan') === 'freelance')>Freelance</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">
                                    Lokasi
                                </label>
                                <input type="text" name="lokasi"
                                       value="{{ old('lokasi') }}"
                                       placeholder="Contoh: Bandung / Remote"
                                       class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Deskripsi Pekerjaan *
                            </label>
                            <textarea name="deskripsi" rows="5" required
                                      placeholder="Jelaskan tanggung jawab dan gambaran pekerjaan..."
                                      class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">{{ old('deskripsi') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Kualifikasi
                            </label>
                            <textarea name="kualifikasi" rows="4"
                                      placeholder="Tuliskan kualifikasi umum kandidat..."
                                      class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">{{ old('kualifikasi') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- TANGGAL DAN STATUS --}}
                <div class="bg-white rounded-2xl border border-green-100 shadow-sm p-6 md:p-8">
                    <h2 class="text-lg font-extrabold text-[#183d32]">
                        Publikasi Lowongan
                    </h2>

                    <p class="text-sm text-gray-500 mt-1 mb-6">
                        Atur jadwal dan status lowongan.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Tanggal Publikasi
                            </label>
                            <input type="date" name="tanggal_publikasi"
                                   value="{{ old('tanggal_publikasi') }}"
                                   class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Batas Lamaran
                            </label>
                            <input type="date" name="batas_lamaran"
                                   min="{{ now()->toDateString() }}"
                                   value="{{ old('batas_lamaran') }}"
                                   class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Status *
                            </label>
                            <select name="status" required
                                    class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500">
                                <option value="draft" @selected(old('status', 'draft') === 'draft')>Draft</option>
                                <option value="published" @selected(old('status') === 'published')>Published</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- KOMPETENSI --}}
                <div class="bg-white rounded-2xl border border-green-100 shadow-sm p-6 md:p-8">
                    <h2 class="text-lg font-extrabold text-[#183d32]">
                        Kompetensi yang Dibutuhkan
                    </h2>

                    <p class="text-sm text-gray-500 mt-1 mb-6">
                        Pilih kompetensi agar sistem dapat melakukan Smart Talent Matching.
                    </p>

                    @if($competencies->isEmpty())
                        <p class="text-sm text-amber-700 bg-amber-50 rounded-xl p-4">
                            Belum ada data kompetensi. Tambahkan data kompetensi terlebih dahulu.
                        </p>
                    @else
                        <div class="space-y-4">
                            @foreach($competencies as $competency)
                                <div class="p-4 rounded-xl border border-gray-200 hover:border-emerald-300 transition">
                                    <label class="flex items-start gap-3">
                                        <input type="checkbox"
                                               name="competencies[{{ $competency->id }}][id]"
                                               value="{{ $competency->id }}"
                                               @checked(old('competencies.' . $competency->id . '.id')) 
                                               class="mt-1 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">

                                        <span>
                                            <span class="block font-bold text-[#183d32]">
                                                {{ $competency->nama_kompetensi }}
                                            </span>
                                            <span class="block text-xs text-gray-500 mt-1">
                                                {{ $competency->kategori ?? 'Kompetensi umum' }}
                                            </span>
                                        </span>
                                    </label>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4 ml-7">
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-500 mb-2">
                                                Tingkat Keahlian
                                            </label>
                                            <select name="competencies[{{ $competency->id }}][level]"
                                                    class="w-full rounded-lg border-gray-200 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                                                <option value="beginner" @selected(old('competencies.' . $competency->id . '.level') === 'beginner')>Beginner</option>
                                                <option value="intermediate" @selected(old('competencies.' . $competency->id . '.level', 'intermediate') === 'intermediate')>Intermediate</option>
                                                <option value="advanced" @selected(old('competencies.' . $competency->id . '.level') === 'advanced')>Advanced</option>
                                                <option value="expert" @selected(old('competencies.' . $competency->id . '.level') === 'expert')>Expert</option>
                                            </select>
                                        </div>

                                        <div class="flex items-center pt-5">
                                            <label class="flex items-center gap-2 text-sm text-gray-600">
                                                <input type="checkbox"
                                                       name="competencies[{{ $competency->id }}][mandatory]"
                                                       value="1"
                                                       @checked(old('competencies.' . $competency->id . '.mandatory', '1') == '1')
                                                       class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                                                Wajib dimiliki
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- ACTION --}}
                <div class="flex flex-col-reverse sm:flex-row justify-end gap-3">
                    <a href="{{ route('vacancies.index') }}"
                       class="px-6 py-3 rounded-xl border border-gray-200 bg-white text-gray-600 text-sm font-bold text-center hover:bg-gray-50">
                        Batal
                    </a>

                    <button type="submit"
                            class="px-7 py-3 rounded-xl bg-[#176044] text-white text-sm font-bold hover:bg-[#123d32] transition">
                        Simpan Lowongan
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
