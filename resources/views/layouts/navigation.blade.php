
@php
    $role = auth()->user()->role ?? 'talenta';
    $userName = auth()->user()->name ?? 'Pengguna';

    $menus = [
        'talenta' => [
            [
                'section' => 'MENU UTAMA',
                'items' => [
                    ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'dashboard'],
                ],
            ],
            [
                'section' => 'PENGEMBANGAN TALENTA',
                'items' => [
                    ['label' => 'Profil Talenta', 'icon' => 'user', 'route' => 'talent-profile.index'],
                    ['label' => 'Competency Mapping', 'icon' => 'target', 'route' => 'competencies.index'],
                    ['label' => 'Digital Portfolio', 'icon' => 'folder', 'route' => 'portfolios.index'],
                    ['label' => 'Sertifikasi Saya', 'icon' => 'award', 'route' => 'certifications.index'],
                ],
            ],
            [
                'section' => 'PELUANG KARIER',
                'items' => [
                    ['label' => 'Smart Talent Matching', 'icon' => 'sparkles', 'route' => null],
                    ['label' => 'Skill Gap Analyzer', 'icon' => 'chart', 'route' => null],
                    ['label' => 'Lowongan Pekerjaan', 'icon' => 'briefcase', 'route' => null],
                    ['label' => 'Lamaran Saya', 'icon' => 'send', 'route' => null],
                ],
            ],
        ],

        'perusahaan' => [
            [
                'section' => 'MENU UTAMA',
                'items' => [
                    ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'dashboard'],
                    ['label' => 'Profil Perusahaan', 'icon' => 'building', 'route' => null],
                    ['label' => 'Kelola Lowongan', 'icon' => 'briefcase', 'route' => null],
                    ['label' => 'Pelamar', 'icon' => 'users', 'route' => null],
                    ['label' => 'Talent Matching', 'icon' => 'target', 'route' => null],
                ],
            ],
        ],

        'admin_prodi' => [
            [
                'section' => 'MENU UTAMA',
                'items' => [
                    ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'dashboard'],
                    ['label' => 'Data Talenta', 'icon' => 'users', 'route' => null],
                    ['label' => 'Data Perusahaan', 'icon' => 'building', 'route' => null],
                    ['label' => 'Data Lowongan', 'icon' => 'briefcase', 'route' => null],
                    ['label' => 'Talent Matching', 'icon' => 'target', 'route' => null],
                    ['label' => 'Laporan', 'icon' => 'chart', 'route' => null],
                ],
            ],
        ],
    ];

    $currentMenus = $menus[$role] ?? $menus['talenta'];

    $icons = [
        'home' => 'M3 10.5L12 3l9 7.5M5 9v11h14V9M9 20v-7h6v7',
        'user' => 'M20 21a8 8 0 0 0-16 0M12 13a5 5 0 1 0 0-10 5 5 0 0 0 0 10z',
        'target' => 'M12 2v4m0 12v4M2 12h4m12 0h4M12 17a5 5 0 1 0 0-10 5 5 0 0 0 0 10z',
        'folder' => 'M3 7a2 2 0 0 1 2-2h5l2 2h7a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z',
        'award' => 'M12 15a6 6 0 1 0 0-12 6 6 0 0 0 0 12zM8.5 14.5 7 22l5-3 5 3-1.5-7.5',
        'sparkles' => 'm12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3zM19 16l1 2 2 1-2 1-1 2-1-2-2-1 2-1 1-2z',
        'chart' => 'M3 3v18h18M8 15l4-4 4 3 5-7',
        'briefcase' => 'M3 7h18v13H3zM8 7V4h8v3M3 12h18M10 12v2h4v-2',
        'send' => 'm22 2-7 20-4-9-9-4 20-7zM22 2 11 13',
        'building' => 'M4 21V4l8-2 8 2v17M2 21h20M8 7h1m6 0h1M8 11h1m6 0h1M10 21v-5h4v5',
        'users' => 'M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM20 8v6m3-3h-6',
    ];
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
                <h1 class="text-xl font-extrabold tracking-[2px] text-white">NEXORA</h1>
                <p class="text-[10px] font-bold tracking-[2.5px] text-lime-300">
                    TALENT PLATFORM
                </p>
            </div>

            <button @click="toggleSidebar()" type="button"
                    title="Tutup sidebar"
                    class="ml-auto w-9 h-9 rounded-xl flex items-center justify-center
                           text-white/80 hover:text-white hover:bg-white/10 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>
        </div>

        <!-- NAVIGATION -->
        <div class="flex-1 overflow-y-auto overflow-x-hidden px-4 py-7">

            @foreach ($currentMenus as $group)
                <p class="px-3 mb-4 mt-5 first:mt-0 text-[10px] font-extrabold
                          tracking-[2px] text-lime-300/90 uppercase">
                    {{ $group['section'] }}
                </p>

                <div class="space-y-2">
                    @foreach ($group['items'] as $item)
                        @php
                            $active = $item['route'] && request()->routeIs($item['route']);
                        @endphp

                        @if ($item['route'] && \Illuminate\Support\Facades\Route::has($item['route']))
                            <a href="{{ route($item['route']) }}"
                               class="group flex items-center gap-3 px-4 py-3.5 rounded-xl
                                      text-sm transition
                                      {{ $active
                                          ? 'bg-white/15 border border-white/10 text-white font-bold shadow-sm'
                                          : 'text-white/75 hover:text-white hover:bg-white/10 font-semibold' }}">

                                <svg class="w-5 h-5 shrink-0 {{ $active ? 'text-lime-300' : 'text-white/65 group-hover:text-lime-300' }}"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="1.8"
                                          d="{{ $icons[$item['icon']] ?? $icons['home'] }}"/>
                                </svg>

                                <span>{{ $item['label'] }}</span>
                            </a>
                        @else
                            <div class="flex items-center justify-between gap-2 px-4 py-3.5 rounded-xl
                                        text-sm font-semibold text-white/45 cursor-not-allowed">
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5 shrink-0" fill="none"
                                         stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              stroke-width="1.8"
                                              d="{{ $icons[$item['icon']] ?? $icons['home'] }}"/>
                                    </svg>
                                    <span>{{ $item['label'] }}</span>
                                </div>
                                <span class="text-[9px] uppercase tracking-wider text-lime-300/70">
                                    Soon
                                </span>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endforeach

        </div>

        <!-- USER PROFILE -->
        <div class="p-4 border-t border-white/10 shrink-0">
            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-3 p-3 rounded-xl bg-white/5
                      hover:bg-white/10 transition">

                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-lime-300 to-lime-500
                            text-[#123d32] flex items-center justify-center font-extrabold shrink-0">
                    {{ strtoupper(substr($userName, 0, 1)) }}
                </div>

                <div class="min-w-0 flex-1">
                    <p class="text-sm font-bold text-white truncate">{{ $userName }}</p>
                    <p class="text-[11px] font-semibold text-lime-300 capitalize">
                        {{ str_replace('_', ' ', $role) }}
                    </p>
                </div>
            </a>

            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl
                               text-sm font-bold text-white/75
                               hover:bg-red-500/15 hover:text-red-200 transition">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="1.8"
                              d="M10 17l5-5-5-5m5 5H3m9-9h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- OPEN SIDEBAR BUTTON -->
    <button x-show="sidebarClosed" x-transition
            @click="toggleSidebar()" type="button"
            title="Buka sidebar"
            class="hidden lg:flex fixed top-5 left-5 z-[60]
                   w-11 h-11 rounded-xl items-center justify-center
                   bg-[#123d32] text-white shadow-lg hover:bg-[#176044] transition">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
                  stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>

    <!-- DESKTOP HEADER -->
    <header
        class="hidden lg:flex fixed top-0 right-0 h-[88px]
               bg-white/95 backdrop-blur-md border-b border-[#e3eee6]
               items-center justify-between px-8 z-40
               transition-all duration-300 ease-in-out"
        :class="sidebarClosed ? 'left-0' : 'left-[265px]'">

        <div>
            <p class="text-[11px] font-extrabold tracking-[2px] text-[#7a9587] uppercase">
                Talent Management System
            </p>
            <h2 class="text-lg font-extrabold text-[#123d32] mt-1">
                Welcome to NEXORA
            </h2>
        </div>

        <div class="flex items-center gap-3">
            <div class="text-right">
                <p class="text-sm font-extrabold text-[#183d32]">{{ $userName }}</p>
                <p class="text-[11px] font-semibold text-[#789184] capitalize">
                    {{ str_replace('_', ' ', $role) }}
                </p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-[#e7f1e9] text-[#176044]
                        flex items-center justify-center font-extrabold">
                {{ strtoupper(substr($userName, 0, 1)) }}
            </div>
        </div>
    </header>

    <!-- MOBILE HEADER -->
    <div class="lg:hidden flex items-center justify-between
                bg-[#123d32] text-white px-5 py-4">

        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-lime-400 text-[#123d32]
                        flex items-center justify-center font-extrabold">
                N
            </div>
            <div>
                <p class="font-extrabold tracking-[2px]">NEXORA</p>
                <p class="text-[9px] text-lime-300 tracking-[2px]">TALENT PLATFORM</p>
            </div>
        </div>

        <button @click="open = true" type="button"
                class="w-10 h-10 rounded-xl flex items-center justify-center hover:bg-white/10">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </div>

    <!-- MOBILE MENU -->
    <div x-show="open" x-transition
         class="lg:hidden fixed inset-0 z-[70] bg-[#123d32] text-white p-6 overflow-y-auto"
         style="display: none;">

        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="font-extrabold text-xl tracking-[2px]">NEXORA</h2>
                <p class="text-[10px] text-lime-300 tracking-[2px]">TALENT PLATFORM</p>
            </div>
            <button @click="open = false" type="button"
                    class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        @foreach ($currentMenus as $group)
            <p class="text-[10px] font-extrabold tracking-[2px] text-lime-300 mb-3 mt-7">
                {{ $group['section'] }}
            </p>

            @foreach ($group['items'] as $item)
                @if ($item['route'] && \Illuminate\Support\Facades\Route::has($item['route']))
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center gap-3 py-4 border-b border-white/10 font-semibold text-white">
                        {{ $item['label'] }}
                    </a>
                @else
                    <div class="flex items-center justify-between py-4 border-b border-white/10
                                text-white/50 font-semibold">
                        <span>{{ $item['label'] }}</span>
                        <span class="text-[9px] text-lime-300/70">Soon</span>
                    </div>
                @endif
            @endforeach
        @endforeach

        <a href="{{ route('profile.edit') }}"
           class="block py-4 mt-5 border-b border-white/10 font-semibold">
            Pengaturan Profil
        </a>

        <form method="POST" action="{{ route('logout') }}" class="mt-6">
            @csrf
            <button type="submit" class="font-bold text-red-200 py-3">
                Keluar
            </button>
        </form>
    </div>

</nav>
