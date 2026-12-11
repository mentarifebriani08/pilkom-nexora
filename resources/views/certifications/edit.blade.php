
<x-app-layout>
    <div class="min-h-screen bg-[#f3f8f5]">
        <div class="max-w-4xl mx-auto px-5 sm:px-7 py-8">

            {{-- Navigasi Kembali --}}
            <a href="{{ route('certifications.index') }}"
               class="text-sm font-semibold text-[#176044] hover:underline">
                ← Kembali ke Sertifikasi Saya
            </a>

            {{-- Header --}}
            <div class="mt-6 mb-8">
                <p class="text-sm font-semibold text-[#6b8b7d] mb-2">
                    PENGEMBANGAN TALENTA
                </p>

                <h1 class="text-3xl font-bold text-[#183d32]">
                    Edit Sertifikat
                </h1>

                <p class="text-sm text-gray-500 mt-2">
                    Perbarui informasi sertifikat yang sudah kamu tambahkan.
                </p>
            </div>

            {{-- Form Edit --}}
            <form action="{{ route('certifications.update', $certification->id) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="bg-white rounded-2xl border border-[#e1ebe5] shadow-sm p-6 sm:p-8 space-y-6">

                @csrf
                @method('PUT')

                {{-- Pesan Validasi --}}
                @if ($errors->any())
                    <div class="p-4 rounded-xl bg-red-50 text-red-700 text-sm">
                        <p class="font-semibold mb-2">
                            Periksa kembali data berikut:
                        </p>

                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Nama Sertifikat --}}
                <div>
                    <label class="block text-sm font-semibold text-[#183d32] mb-2">
                        Nama Sertifikat <span class="text-red-500">*</span>
                    </label>

                    <input type="text"
                           name="nama_sertifikat"
                           value="{{ old('nama_sertifikat', $certification->nama_sertifikat) }}"
                           required
                           class="w-full rounded-xl border-gray-200 focus:border-[#176044] focus:ring-[#176044]">
                </div>

                {{-- Penerbit --}}
                <div>
                    <label class="block text-sm font-semibold text-[#183d32] mb-2">
                        Penerbit Sertifikat
                    </label>

                    <input type="text"
                           name="penerbit"
                           value="{{ old('penerbit', $certification->penerbit) }}"
                           placeholder="Contoh: Dicoding, Coursera, Google"
                           class="w-full rounded-xl border-gray-200 focus:border-[#176044] focus:ring-[#176044]">
                </div>

                {{-- Tanggal --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-semibold text-[#183d32] mb-2">
                            Tanggal Terbit
                        </label>

                        <input type="date"
                               name="tanggal_terbit"
                               value="{{ old('tanggal_terbit', $certification->tanggal_terbit?->format('Y-m-d')) }}"
                               class="w-full rounded-xl border-gray-200 focus:border-[#176044] focus:ring-[#176044]">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-[#183d32] mb-2">
                            Tanggal Kedaluwarsa
                        </label>

                        <input type="date"
                               name="tanggal_kedaluwarsa"
                               value="{{ old('tanggal_kedaluwarsa', $certification->tanggal_kedaluwarsa?->format('Y-m-d')) }}"
                               class="w-full rounded-xl border-gray-200 focus:border-[#176044] focus:ring-[#176044]">

                        <p class="text-xs text-gray-400 mt-1">
                            Kosongkan jika sertifikat tidak memiliki masa berlaku.
                        </p>
                    </div>

                </div>

                {{-- Informasi Kredensial --}}
                <div class="border-t border-gray-100 pt-6">

                    <h2 class="font-bold text-[#183d32] mb-4">
                        Informasi Kredensial
                    </h2>

                    <div class="space-y-5">

                        <div>
                            <label class="block text-sm font-semibold text-[#183d32] mb-2">
                                ID Kredensial
                            </label>

                            <input type="text"
                                   name="credential_id"
                                   value="{{ old('credential_id', $certification->credential_id) }}"
                                   class="w-full rounded-xl border-gray-200 focus:border-[#176044] focus:ring-[#176044]">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-[#183d32] mb-2">
                                URL Verifikasi Sertifikat
                            </label>

                            <input type="url"
                                   name="credential_url"
                                   value="{{ old('credential_url', $certification->credential_url) }}"
                                   placeholder="https://..."
                                   class="w-full rounded-xl border-gray-200 focus:border-[#176044] focus:ring-[#176044]">
                        </div>

                    </div>
                </div>

                {{-- File Sertifikat --}}
                <div class="border-t border-gray-100 pt-6">

                    <label class="block text-sm font-semibold text-[#183d32] mb-2">
                        Ganti File Sertifikat
                    </label>

                    @if ($certification->file_sertifikat)
                        <div class="mb-4 p-4 rounded-xl bg-[#f3f8f5] border border-[#e1ebe5]">

                            <p class="text-sm text-gray-500 mb-2">
                                File sertifikat saat ini:
                            </p>

                            <a href="{{ route('certifications.file', $certification->id) }}"
                               class="inline-flex items-center gap-2 text-sm text-[#176044] font-semibold hover:underline">
                                <span>Unduh file sertifikat</span>
                                <span>↓</span>
                            </a>

                        </div>
                    @endif

                    <input type="file"
                           name="file_sertifikat"
                           accept=".pdf,.jpg,.jpeg,.png"
                           class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#e9f4ed] file:text-[#176044] file:font-semibold hover:file:bg-[#dcebe0]">

                    <p class="text-xs text-gray-400 mt-2">
                        Format PDF, JPG, JPEG, atau PNG. Maksimal 5 MB.
                        Kosongkan jika tidak ingin mengganti file.
                    </p>

                </div>

                {{-- Tombol --}}
                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 border-t border-gray-100 pt-6">

                    <a href="{{ route('certifications.index') }}"
                       class="px-5 py-3 rounded-xl border border-gray-200 text-gray-600 text-sm font-semibold text-center hover:bg-gray-50">
                        Batal
                    </a>

                    <button type="submit"
                            class="px-6 py-3 rounded-xl bg-[#176044] text-white text-sm font-semibold hover:bg-[#124b36] transition shadow-sm">
                        Simpan Perubahan
                    </button>

                </div>

            </form>
        </div>
    </div>
</x-app-layout>
