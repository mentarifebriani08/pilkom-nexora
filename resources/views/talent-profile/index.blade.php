
<x-app-layout>
    <div class="min-h-screen bg-[#f3f8f5]">
        <div class="max-w-[1400px] mx-auto px-5 sm:px-7 lg:px-9 py-8">

            <div class="mb-8">
                <p class="text-sm font-bold text-emerald-600">
                    PILKOM NEXORA / TALENT SPACE
                </p>
                <h1 class="text-3xl font-extrabold text-[#183d32] mt-2">
                    My Talent Profile
                </h1>
                <p class="text-sm text-gray-500 mt-2">
                    Kelola informasi diri dan identitas profesionalmu.
                </p>
            </div>

            @if (session('success'))
                <div class="mb-6 rounded-xl bg-green-100 border border-green-200 px-5 py-4 text-green-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (!$profile)
                <div class="bg-white rounded-3xl border border-green-100 shadow-sm p-8 md:p-12 text-center">
                    <div class="w-20 h-20 mx-auto rounded-3xl bg-green-50 flex items-center justify-center text-emerald-700">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>

                    <h2 class="text-xl font-bold text-[#183d32] mt-5">
                        Profil Talenta Belum Dibuat
                    </h2>

                    <p class="text-sm text-gray-500 mt-2 max-w-md mx-auto">
                        Lengkapi profilmu agar informasi akademik dan profesional dapat ditampilkan dalam platform NEXORA.
                    </p>
                    

                    
<div class="mt-8 flex justify-center">
    <a href="{{ route('talent-profile.create') }}"
        class="inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-xl bg-gradient-to-r from-[#176044] to-[#21805d] hover:from-[#123d32] hover:to-[#176044] text-white text-sm font-bold shadow-lg shadow-emerald-900/15 transition duration-300 hover:-translate-y-1">

        <svg xmlns="http://www.w3.org/2000/svg"
            class="w-5 h-5" fill="none" viewBox="0 0 24 24"
            stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M12 4v16m8-8H4" />
        </svg>

        Buat Profil Sekarang
    </a>
</div>

                
            @else
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    <div class="lg:col-span-1 bg-gradient-to-br from-[#123d32] to-[#21805d] rounded-3xl p-7 text-white shadow-lg">
                        <div class="w-16 h-16 rounded-2xl bg-white/15 flex items-center justify-center text-2xl font-extrabold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>

                        <h2 class="text-xl font-extrabold mt-5">
                            {{ auth()->user()->name }}
                        </h2>

                        <p class="text-sm text-green-100 mt-1">
                            {{ $profile->headline ?: 'Talent Member' }}
                        </p>

                        <div class="mt-7 pt-5 border-t border-white/20">
                            <p class="text-xs text-green-100">Email</p>
                            <p class="text-sm font-semibold mt-1 break-words">
                                {{ auth()->user()->email }}
                            </p>
                        </div>

                        <a href="{{ route('talent-profile.edit', $profile->id) }}"
                            class="block text-center mt-7 bg-lime-300 hover:bg-lime-200 text-[#123d32] font-bold text-sm py-3 rounded-xl transition">
                            Edit Profil
                        </a>
                    </div>

                    <div class="lg:col-span-2 bg-white rounded-3xl border border-green-100 shadow-sm p-7">
                        <div class="flex items-center justify-between gap-3 mb-7">
                            <div>
                                <h3 class="text-lg font-extrabold text-[#183d32]">
                                    Informasi Talenta
                                </h3>
                                <p class="text-sm text-gray-400 mt-1">
                                    Data akademik dan informasi profesional.
                                </p>
                            </div>
                            <span class="text-xs font-bold bg-green-50 text-green-700 px-3 py-2 rounded-full">
                                Profil Tersimpan
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-6">
                            <div>
                                <p class="text-xs text-gray-400 font-semibold">NIM</p>
                                <p class="text-sm font-bold text-gray-700 mt-2">{{ $profile->nim ?: '-' }}</p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-400 font-semibold">Program Studi</p>
                                <p class="text-sm font-bold text-gray-700 mt-2">{{ $profile->program_studi ?: '-' }}</p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-400 font-semibold">Angkatan</p>
                                <p class="text-sm font-bold text-gray-700 mt-2">{{ $profile->angkatan ?: '-' }}</p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-400 font-semibold">Headline</p>
                                <p class="text-sm font-bold text-gray-700 mt-2">{{ $profile->headline ?: '-' }}</p>
                            </div>
                        </div>

                        <div class="mt-8 pt-6 border-t border-gray-100">
                            <p class="text-xs text-gray-400 font-semibold">Tentang Saya</p>
                            <p class="text-sm text-gray-600 leading-relaxed mt-3 whitespace-pre-line">
                                {{ $profile->bio ?: 'Belum ada deskripsi diri.' }}
                            </p>
                        </div>

                        <div class="mt-8 pt-6 border-t border-gray-100">
                            <h4 class="text-sm font-bold text-[#183d32] mb-4">
                                Tautan Profesional
                            </h4>

                            <div class="flex flex-col sm:flex-row gap-4">
                                @if ($profile->linkedin_url)
                                    <a href="{{ $profile->linkedin_url }}" target="_blank" rel="noopener noreferrer"
                                        class="text-sm font-semibold text-emerald-700 hover:underline">
                                        LinkedIn ↗
                                    </a>
                                @endif

                                @if ($profile->github_url)
                                    <a href="{{ $profile->github_url }}" target="_blank" rel="noopener noreferrer"
                                        class="text-sm font-semibold text-emerald-700 hover:underline">
                                        GitHub ↗
                                    </a>
                                @endif

                                @if (!$profile->linkedin_url && !$profile->github_url)
                                    <p class="text-sm text-gray-400">Belum ada tautan profesional.</p>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>
            @endif

        </div>
    </div>
</x-app-layout>
