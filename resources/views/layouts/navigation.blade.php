
@php
    $role = auth()->user()->role ?? 'talenta';
    $userName = auth()->user()->name ?? 'Pengguna';
@endphp

<nav class="relative z-50">

    <!-- SIDEBAR DESKTOP -->
    <aside
        class="hidden lg:flex fixed inset-y-0 left-0 w-[265px] flex-col
        bg-[#123d32] text-white shadow-2xl
        transition-transform duration-300 ease-in-out"
        :class="sidebarClosed ? '-translate-x-full' : 'translate-x-0'">

        <!-- BRAND -->
        <div class="h-[88px] px-6 flex items-center gap-3 border-b border-white/10 shrink-0">

            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-lime-300 to-lime-500
                        flex items-center justify-center text-[#123d32]
                        font-extrabold text-xl shadow-lg shrink-0">
                N
            </div>

            <div class="min-w-0">
                <h1 class="text-xl font-extrabold tracking-[2px] text-white">
                    NEXORA
                </h1>
                <p class="text-[10px] font-bold tracking-[2.5px] text-lime-300">
                    TALENT PLATFORM
                </p>
            </div>

            <button
                @click="toggleSidebar()"
                type="button"
                title="Tutup sidebar"
                class="ml-auto w-9 h-9 rounded-xl flex items-center justify-center
                       text-white/80 hover:text-white hover:bg-white/10 transition">

                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>
        </div>

        <!-- MENU -->
        <div class="flex-1 overflow-y-auto overflow-x-hidden px-4 py-7">

            <p class="px-3 mb-4 text-[10px] font-extrabold
                      tracking-[2px] text-lime-300/90 uppercase">
                Navigasi Utama
            </p>

            <a href="{{ route('dashboard') }}"
               class="group flex items-center gap-3 px-4 py-3.5 mb-2 rounded-xl
                      text-sm font-bold text-white
                      bg-white/10 border border-white/10
                      hover:bg-white/15 transition">

                <svg class="w-5 h-5 text-lime-300 shrink-0" fill="none"
                     stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M3 10.5L12 3l9 7.5M5 9v11h14V9M9 20v-7h6v7"/>
                </svg>

                <span>Dashboard</span>
            </a>

            <p class="px-3 mt-8 mb-4 text-[10px] font-extrabold
                      tracking-[2px] text-lime-300/90 uppercase">
                Pengelolaan Akun
            </p>

            <a href="{{ route('profile.edit') }}"
               class="group flex items-center gap-3 px-4 py-3.5 rounded-xl
                      text-sm font-semibold text-white/80
                      hover:text-white hover:bg-white/10 transition">

                <svg class="w-5 h-5 text-lime-300 shrink-0" fill="none"
                     stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M20 21a8 8 0 00-16 0M12 13a5 5 0 100-10 5 5 0 000 10z"/>
                </svg>

                <span>Pengaturan Profil</span>
            </a>
        </div>

        <!-- USER PROFILE -->
        <div class="p-4 border-t border-white/10 shrink-0">

            <div class="flex items-center gap-3 p-3 rounded-xl bg-white/5">

                <div class="w-10 h-10 rounded-xl bg-gradient-to-br
                            from-lime-300 to-lime-500 text-[#123d32]
                            flex items-center justify-center font-extrabold shrink-0">
                    {{ strtoupper(substr($userName, 0, 1)) }}
                </div>

                <div class="min-w-0">
                    <p class="text-sm font-bold text-white truncate">
                        {{ $userName }}
                    </p>

                    <p class="text-[11px] font-semibold text-lime-300 capitalize">
                        {{ str_replace('_', ' ', $role) }}
                    </p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf

                <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl
                               text-sm font-bold text-white/75
                               hover:bg-red-500/15 hover:text-red-200 transition">

                    <svg class="w-5 h-5 shrink-0" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="1.8"
                              d="M10 17l5-5-5-5m5 5H3m9-9h7a2 2 0 012 2v14a2 2 0 01-2 2h-7"/>
                    </svg>

                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- TOMBOL BUKA SIDEBAR DESKTOP -->
    <button
        x-show="sidebarClosed"
        x-transition
        @click="toggleSidebar()"
        type="button"
        title="Buka sidebar"
        class="hidden lg:flex fixed top-5 left-5 z-[60]
               w-11 h-11 rounded-xl items-center justify-center
               bg-[#123d32] text-white shadow-lg
               hover:bg-[#176044] transition">

        <svg class="w-6 h-6" fill="none" stroke="currentColor"
             viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
                  stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>

    <!-- HEADER DESKTOP -->
    <header
        class="hidden lg:flex fixed top-0 right-0 h-[88px]
               bg-white/95 backdrop-blur-md border-b border-[#e3eee6]
               items-center justify-between px-8 z-40
               transition-all duration-300 ease-in-out"
        :class="sidebarClosed ? 'left-0' : 'left-[265px]'">

        <div>
            <p class="text-[11px] font-extrabold tracking-[2px]
                      text-[#7a9587] uppercase">
                Talent Management System
            </p>

            <h2 class="text-lg font-extrabold text-[#123d32] mt-1">
                Welcome to NEXORA
            </h2>
        </div>

        <div class="flex items-center gap-3">
            <div class="text-right">
                <p class="text-sm font-extrabold text-[#183d32]">
                    {{ $userName }}
                </p>
                <p class="text-[11px] font-semibold text-[#789184] capitalize">
                    {{ str_replace('_', ' ', $role) }}
                </p>
            </div>

            <div class="w-10 h-10 rounded-xl bg-[#e7f1e9]
                        text-[#176044] flex items-center justify-center
                        font-extrabold">
                {{ strtoupper(substr($userName, 0, 1)) }}
            </div>
        </div>
    </header>

    <!-- HEADER MOBILE -->
    <div class="lg:hidden flex items-center justify-between
                bg-[#123d32] text-white px-5 py-4">

        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-lime-400 text-[#123d32]
                        flex items-center justify-center font-extrabold">
                N
            </div>

            <div>
                <p class="font-extrabold tracking-[2px]">NEXORA</p>
                <p class="text-[9px] text-lime-300 tracking-[2px]">
                    TALENT PLATFORM
                </p>
            </div>
        </div>

        <button @click="open = true"
                type="button"
                class="w-10 h-10 rounded-xl flex items-center justify-center
                       hover:bg-white/10">

            <svg class="w-6 h-6" fill="none" stroke="currentColor"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </div>

    <!-- MOBILE MENU -->
    <div
        x-show="open"
        x-transition
        class="lg:hidden fixed inset-0 z-[70] bg-[#123d32] text-white p-6"
        style="display: none;">

        <div class="flex justify-between items-center mb-10">
            <div>
                <h2 class="font-extrabold text-xl tracking-[2px]">NEXORA</h2>
                <p class="text-[10px] text-lime-300 tracking-[2px]">
                    TALENT PLATFORM
                </p>
            </div>

            <button @click="open = false"
                    type="button"
                    class="w-10 h-10 rounded-xl bg-white/10
                           flex items-center justify-center">

                <svg class="w-6 h-6" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 py-4 border-b border-white/10
                  font-bold text-white">
            <span>Dashboard</span>
        </a>

        <a href="{{ route('profile.edit') }}"
           class="flex items-center gap-3 py-4 border-b border-white/10
                  font-semibold text-white/80">
            <span>Pengaturan Profil</span>
        </a>

        <form method="POST" action="{{ route('logout') }}" class="mt-8">
            @csrf

            <button type="submit"
                    class="font-bold text-red-200">
                Keluar
            </button>
        </form>
    </div>

</nav>
