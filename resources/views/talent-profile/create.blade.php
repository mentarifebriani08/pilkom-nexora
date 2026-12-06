
<x-app-layout>
    <div class="min-h-screen bg-[#f3f8f5]">
        <div class="max-w-5xl mx-auto px-5 sm:px-7 py-8">

            <div class="mb-8">
                <a href="{{ route('talent-profile.index') }}"
                    class="text-sm font-semibold text-emerald-700 hover:underline">
                    ← Kembali ke Profil
                </a>

                <p class="text-sm font-bold text-emerald-600 mt-6">
                    TALENT SPACE / CREATE PROFILE
                </p>

                <h1 class="text-3xl font-extrabold text-[#183d32] mt-2">
                    Create Your Profile
                </h1>

                <p class="text-sm text-gray-500 mt-2">
                    Lengkapi informasi berikut untuk membangun identitas profesionalmu.
                </p>
            </div>

            <form action="{{ route('talent-profile.store') }}" method="POST"
                class="bg-white rounded-3xl border border-green-100 shadow-sm p-6 md:p-9">
                @csrf

                @if ($errors->any())
                    <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4 text-sm text-red-700">
                        <p class="font-bold mb-2">Periksa kembali data yang kamu masukkan:</p>
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-8">
                    <h2 class="text-lg font-extrabold text-[#183d32]">Informasi Akademik</h2>
                    <p class="text-sm text-gray-400 mt-1">Identitas perkuliahan dan program studi.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">NIM</label>
                        <input type="text" name="nim" value="{{ old('nim') }}"
                            placeholder="Masukkan NIM"
                            class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                        @error('nim') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Program Studi</label>
                        <input type="text" name="program_studi" value="{{ old('program_studi') }}"
                            placeholder="Contoh: Pendidikan Ilmu Komputer"
                            class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                        @error('program_studi') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Angkatan</label>
                        <input type="number" name="angkatan" value="{{ old('angkatan') }}"
                            placeholder="Contoh: 2025"
                            class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                        @error('angkatan') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="border-t border-gray-100 my-9"></div>

                <div class="mb-6">
                    <h2 class="text-lg font-extrabold text-[#183d32]">Informasi Profesional</h2>
                    <p class="text-sm text-gray-400 mt-1">Ceritakan minat dan identitas profesionalmu.</p>
                </div>

                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Headline</label>
                        <input type="text" name="headline" value="{{ old('headline') }}"
                            placeholder="Contoh: UI/UX Designer | Web Developer"
                            class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                        @error('headline') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Tentang Saya</label>
                        <textarea name="bio" rows="5"
                            placeholder="Ceritakan dirimu, minat, pengalaman, dan tujuan karier..."
                            class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 text-sm">{{ old('bio') }}</textarea>
                        @error('bio') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="border-t border-gray-100 my-9"></div>

                <div class="mb-6">
                    <h2 class="text-lg font-extrabold text-[#183d32]">Tautan Profesional</h2>
                    <p class="text-sm text-gray-400 mt-1">Tambahkan akun profesional jika tersedia.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">LinkedIn URL</label>
                        <input type="url" name="linkedin_url" value="{{ old('linkedin_url') }}"
                            placeholder="https://linkedin.com/in/username"
                            class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                        @error('linkedin_url') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">GitHub URL</label>
                        <input type="url" name="github_url" value="{{ old('github_url') }}"
                            placeholder="https://github.com/username"
                            class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                        @error('github_url') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                
<div class="flex flex-col-reverse sm:flex-row sm:justify-end items-center gap-3 mt-10 pt-6 border-t border-gray-100">

    <a href="{{ route('talent-profile.index') }}"
        class="w-full sm:w-auto px-7 py-3 rounded-xl border border-gray-200 text-gray-600 text-sm font-bold text-center hover:bg-gray-50 transition">
        Batal
    </a>

    <button type="submit"
        class="w-full sm:w-auto px-8 py-3 rounded-xl bg-[#176044] hover:bg-[#123d32] text-white text-sm font-bold shadow-md transition">
        Simpan Profil
    </button>

</div>

            </form>

        </div>
    </div>
</x-app-layout>
