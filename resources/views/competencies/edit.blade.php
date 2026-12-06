
<x-app-layout>
    <div class="min-h-screen bg-[#f3f8f5]">
        <div class="max-w-[1100px] mx-auto px-5 sm:px-7 lg:px-9 py-8">

            <div class="mb-8">
                <a href="{{ route('competencies.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-[#176044] hover:text-[#123d32] mb-5">
                    ← Kembali ke Kompetensi
                </a>

                <p class="text-sm font-semibold text-[#69917d] mb-2">
                    PENGEMBANGAN DIRI
                </p>

                <h1 class="text-2xl md:text-3xl font-bold text-[#183d32]">
                    Edit Kompetensi
                </h1>

                <p class="text-sm text-gray-500 mt-2">
                    Perbarui kompetensi, tingkat penguasaan, dan pengalamanmu.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-[#e4eee7] shadow-sm p-6 sm:p-8">

                <form action="{{ route('competencies.update', $talentCompetency->id) }}"
                      method="POST">
                    @csrf
                    @method('PUT')

                    {{-- NAMA KOMPETENSI --}}
                    <div class="mb-6">
                        <label for="competency_id"
                               class="block text-sm font-semibold text-[#183d32] mb-2">
                            Nama Kompetensi
                        </label>

                        <select name="competency_id"
                                id="competency_id"
                                required
                                class="w-full rounded-xl border-gray-200 focus:border-[#176044] focus:ring-[#176044] text-sm">

                            <option value="">Pilih Kompetensi</option>

                            @foreach($availableCompetencies as $competency)
                                <option value="{{ $competency->id }}"
                                    {{ old('competency_id', $talentCompetency->competency_id) == $competency->id ? 'selected' : '' }}>
                                    {{ $competency->nama_kompetensi }}
                                    — {{ $competency->kategori ?? 'Umum' }}
                                </option>
                            @endforeach

                        </select>

                        @error('competency_id')
                            <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- LEVEL --}}
                    <div class="mb-6">
                        <label for="level"
                               class="block text-sm font-semibold text-[#183d32] mb-2">
                            Tingkat Penguasaan
                        </label>

                        <select name="level"
                                id="level"
                                required
                                class="w-full rounded-xl border-gray-200 focus:border-[#176044] focus:ring-[#176044] text-sm">

                            <option value="beginner" {{ old('level', $talentCompetency->level) == 'beginner' ? 'selected' : '' }}>
                                Beginner — Pemula
                            </option>

                            <option value="intermediate" {{ old('level', $talentCompetency->level) == 'intermediate' ? 'selected' : '' }}>
                                Intermediate — Menengah
                            </option>

                            <option value="advanced" {{ old('level', $talentCompetency->level) == 'advanced' ? 'selected' : '' }}>
                                Advanced — Mahir
                            </option>

                            <option value="expert" {{ old('level', $talentCompetency->level) == 'expert' ? 'selected' : '' }}>
                                Expert — Ahli
                            </option>
                        </select>

                        @error('level')
                            <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- KETERANGAN --}}
                    <div class="mb-8">
                        <label for="keterangan"
                               class="block text-sm font-semibold text-[#183d32] mb-2">
                            Keterangan Pengalaman
                            <span class="font-normal text-gray-400">(Opsional)</span>
                        </label>

                        <textarea name="keterangan"
                                  id="keterangan"
                                  rows="5"
                                  maxlength="2000"
                                  placeholder="Ceritakan pengalamanmu menggunakan kompetensi ini."
                                  class="w-full rounded-xl border-gray-200 focus:border-[#176044] focus:ring-[#176044] text-sm">{{ old('keterangan', $talentCompetency->keterangan) }}</textarea>

                        @error('keterangan')
                            <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 border-t border-gray-100 pt-6">

                        <a href="{{ route('competencies.index') }}"
                           class="px-6 py-3 rounded-xl border border-gray-200 text-gray-600 text-sm font-semibold text-center hover:bg-gray-50 transition">
                            Batal
                        </a>

                        <button type="submit"
                                class="px-6 py-3 rounded-xl bg-[#176044] text-white text-sm font-semibold hover:bg-[#124b35] transition">
                            Simpan Perubahan
                        </button>

                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
