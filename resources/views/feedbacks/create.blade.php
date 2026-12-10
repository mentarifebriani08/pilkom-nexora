
<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#7c9b88]">
                NEXORA USER EXPERIENCE
            </p>
            <h2 class="mt-1 text-2xl font-extrabold text-[#263d32]">
                Kirim Feedback
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Sampaikan masukan untuk membantu pengembangan ekosistem talenta NEXORA.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <div class="mb-6 rounded-2xl border border-[#dfe9dc] bg-[#f1f6ef] p-5">
                <h3 class="font-bold text-[#315b45]">
                    Suara Kamu Berarti untuk NEXORA
                </h3>
                <p class="mt-2 text-sm leading-6 text-gray-600">
                    Feedback yang kamu berikan akan menjadi bahan evaluasi
                    untuk meningkatkan kualitas layanan, peluang karier,
                    dan pengembangan kompetensi talenta.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="mb-2 font-bold">Ada data yang perlu diperbaiki:</p>
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="rounded-2xl border border-[#e5e9e3] bg-white p-6 shadow-sm sm:p-8">

                <form action="{{ route('feedbacks.store') }}" method="POST">
                    @csrf

                    <div class="mb-6">
                        <label for="judul" class="mb-2 block text-sm font-bold text-[#263d32]">
                            Judul Feedback
                        </label>

                        <input
                            type="text"
                            id="judul"
                            name="judul"
                            value="{{ old('judul') }}"
                            maxlength="255"
                            required
                            placeholder="Contoh: Saran peningkatan informasi lowongan"
                            class="w-full rounded-xl border-gray-200 px-4 py-3 text-sm focus:border-[#315b45] focus:ring-[#315b45]"
                        >

                        @error('judul')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="kategori" class="mb-2 block text-sm font-bold text-[#263d32]">
                            Kategori Feedback
                        </label>

                        <select
                            id="kategori"
                            name="kategori"
                            required
                            class="w-full rounded-xl border-gray-200 px-4 py-3 text-sm focus:border-[#315b45] focus:ring-[#315b45]"
                        >
                            <option value="">Pilih kategori feedback</option>

                            <option value="layanan" @selected(old('kategori') === 'layanan')>
                                Kualitas Layanan
                            </option>

                            <option value="lowongan" @selected(old('kategori') === 'lowongan')>
                                Informasi Lowongan
                            </option>

                            <option value="pengembangan_talenta" @selected(old('kategori') === 'pengembangan_talenta')>
                                Pengembangan Talenta
                            </option>

                            <option value="kebutuhan_sumber_daya" @selected(old('kategori') === 'kebutuhan_sumber_daya')>
                                Kebutuhan Sumber Daya
                            </option>

                            <option value="lainnya" @selected(old('kategori') === 'lainnya')>
                                Lainnya
                            </option>
                        </select>

                        @error('kategori')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-8">
                        <label for="pesan" class="mb-2 block text-sm font-bold text-[#263d32]">
                            Isi Feedback
                        </label>

                        <textarea
                            id="pesan"
                            name="pesan"
                            rows="7"
                            maxlength="3000"
                            required
                            placeholder="Tuliskan pengalaman, masukan, kendala, atau kebutuhan pengembangan yang ingin disampaikan..."
                            class="w-full rounded-xl border-gray-200 px-4 py-3 text-sm leading-6 focus:border-[#315b45] focus:ring-[#315b45]"
                        >{{ old('pesan') }}</textarea>

                        <div class="mt-2 flex justify-between gap-3">
                            <p class="text-xs text-gray-400">
                                Sampaikan masukan secara jelas dan konstruktif.
                            </p>
                            <p class="text-xs text-gray-400">
                                Maksimal 3.000 karakter
                            </p>
                        </div>

                        @error('pesan')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col-reverse justify-between gap-3 sm:flex-row">
                        <a
                            href="{{ route('feedbacks.index') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-gray-200 px-5 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50"
                        >
                            Kembali
                        </a>

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-xl bg-[#315b45] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#244735]"
                        >
                            Kirim Feedback
                        </button>
                    </div>

                </form>
            </div>

            <p class="mt-5 text-center text-xs text-gray-400">
                Feedback akan diteruskan kepada Admin Prodi untuk ditinjau.
            </p>

        </div>
    </div>
</x-app-layout>
