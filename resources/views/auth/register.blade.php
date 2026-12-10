
<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-extrabold text-[#174735]">
            Bergabung dengan NEXORA
        </h2>
        <p class="mt-2 text-sm text-gray-500">
            Buat akun untuk mengakses ekosistem talenta dan peluang karier.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Jenis Akun -->
        <div>
            <x-input-label for="jenis_akun" value="Daftar sebagai" />

            <select
                id="jenis_akun"
                name="jenis_akun"
                required
                class="block mt-2 w-full rounded-xl border-gray-300 focus:border-[#176044] focus:ring-[#176044]"
            >
                <option value="">Pilih jenis akun</option>
                <option value="talenta" {{ old('jenis_akun') == 'talenta' ? 'selected' : '' }}>
                    Talenta (Mahasiswa)
                </option>
                <option value="perusahaan" {{ old('jenis_akun') == 'perusahaan' ? 'selected' : '' }}>
                    Perusahaan
                </option>
            </select>

            <x-input-error :messages="$errors->get('jenis_akun')" class="mt-2" />
        </div>

        <!-- Nama -->
        <div class="mt-4">
            <x-input-label for="name" value="Nama Pengguna" />
            <x-text-input
                id="name"
                class="block mt-1 w-full"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name"
            />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email -->
        <div class="mt-4">
            <x-input-label for="email" value="Email" />
            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="username"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" value="Password" />
            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autocomplete="new-password"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Konfirmasi Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Konfirmasi Password" />
            <x-text-input
                id="password_confirmation"
                class="block mt-1 w-full"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
            />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Tombol -->
        <div class="flex items-center justify-between mt-6">
            <a
                class="text-sm text-[#176044] underline hover:text-[#123d32]"
                href="{{ route('login') }}"
            >
                Sudah punya akun?
            </a>

            <x-primary-button class="bg-[#176044] hover:bg-[#123d32]">
                Daftar Sekarang
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
