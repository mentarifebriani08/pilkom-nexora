
<nav class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-green-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">

            {{-- LOGO --}}
            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                <div class="w-11 h-11 rounded-2xl bg-[#174c3c] flex items-center justify-center shadow-md group-hover:bg-[#22634e] transition">
                    <span class="text-white font-extrabold text-xl">N</span>
                </div>

                <div>
                    <h1 class="text-xl font-extrabold tracking-tight text-[#174c3c]">
                        NEXORA
                    </h1>
                    <p class="text-[10px] font-semibold tracking-[0.18em] text-[#8a9b8d] uppercase">
                        Digital Talent Ecosystem
                    </p>
                </div>
            </a>


            {{-- MENU DESKTOP --}}
            <div class="hidden md:flex items-center gap-8">

                <a
                    href="{{ url('/') }}"
                    class="text-sm font-semibold text-[#315b49] hover:text-[#82a66d] transition"
                >
                    Beranda
                </a>

                <a
                    href="{{ route('job-board.index') }}"
                    class="text-sm font-semibold text-[#315b49] hover:text-[#82a66d] transition"
                >
                    Cari Lowongan
                </a>

            </div>


            {{-- AUTH BUTTON DESKTOP --}}
            <div class="hidden md:flex items-center gap-3">

                <a
                    href="{{ route('login') }}"
                    class="px-5 py-2.5 rounded-xl text-sm font-bold text-[#174c3c] border border-[#174c3c] hover:bg-[#edf4ed] transition"
                >
                    Masuk
                </a>

                <a
                    href="{{ route('register') }}"
                    class="px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-[#174c3c] hover:bg-[#22634e] shadow-md shadow-green-900/10 transition"
                >
                    Daftar Sekarang
                </a>

            </div>


            {{-- MOBILE MENU BUTTON --}}
            <button
                type="button"
                @click="open = !open"
                class="md:hidden w-11 h-11 rounded-xl border border-green-100 text-[#174c3c] flex items-center justify-center hover:bg-green-50 transition"
                aria-label="Buka menu navigasi"
            >
                <svg
                    x-show="!open"
                    xmlns="http://www.w3.org/2000/svg"
                    class="w-6 h-6"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>

                <svg
                    x-show="open"
                    x-cloak
                    xmlns="http://www.w3.org/2000/svg"
                    class="w-6 h-6"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

        </div>


        {{-- MENU MOBILE --}}
        <div
            x-show="open"
            x-cloak
            x-transition
            class="md:hidden border-t border-green-100 py-5 space-y-3"
        >

            <a
                href="{{ url('/') }}"
                class="block px-4 py-3 rounded-xl text-sm font-semibold text-[#315b49] hover:bg-green-50"
            >
                Beranda
            </a>

            <a
                href="{{ route('job-board.index') }}"
                class="block px-4 py-3 rounded-xl text-sm font-semibold text-[#315b49] hover:bg-green-50"
            >
                Cari Lowongan
            </a>

            <div class="grid grid-cols-2 gap-3 pt-3">

                <a
                    href="{{ route('login') }}"
                    class="text-center px-4 py-3 rounded-xl text-sm font-bold text-[#174c3c] border border-[#174c3c]"
                >
                    Masuk
                </a>

                <a
                    href="{{ route('register') }}"
                    class="text-center px-4 py-3 rounded-xl text-sm font-bold text-white bg-[#174c3c]"
                >
                    Daftar
                </a>

            </div>

        </div>
    </div>
</nav>
