
@php
    $user = Auth::user();
    $role = $user->role ?? 'talenta';

    $menus = [];

    if ($role === 'admin_prodi') {
        $menus = [
            [
                'section' => 'MENU UTAMA',
                'items' => [
                    ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'dashboard'],
                ],
            ],
        ];
    } elseif ($role === 'perusahaan') {
        $menus = [
            [
                'section' => 'MENU UTAMA',
                'items' => [
                    ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'dashboard'],
                    ['label' => 'Profil Perusahaan', 'route' => 'companies.index', 'icon' => 'building'],
                    ['label' => 'Kelola Lowongan', 'route' => 'vacancies.index', 'icon' => 'briefcase'],
                    ['label' => 'Manajemen Pelamar', 'route' => 'company-applications.index', 'icon' => 'users'],
                    ['label' => 'Talent Matching', 'route' => 'talent-matching.index', 'icon' => 'target'],
                ],
            ],
        ];
    } else {
        $menus = [
            [
                'section' => 'MENU UTAMA',
                'items' => [
                    ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'dashboard'],
                    ['label' => 'Profil Saya', 'route' => 'talent-profile.index', 'icon' => 'user'],
                    ['label' => 'Kompetensi', 'route' => 'competencies.index', 'icon' => 'layers'],
                    ['label' => 'Portofolio', 'route' => 'portfolios.index', 'icon' => 'folder'],
                    ['label' => 'Sertifikasi', 'route' => 'certifications.index', 'icon' => 'award'],
                ],
            ],
            [
                'section' => 'PELUANG KARIER',
                'items' => [
                    ['label' => 'Cari Lowongan', 'route' => 'job-board.index', 'icon' => 'search'],
                    ['label' => 'Lamaran Saya', 'route' => 'applications.index', 'icon' => 'file'],
                    ['label' => 'Rekomendasi Karier', 'route' => 'talent-recommendations.index', 'icon' => 'sparkles'],
                    ['label' => 'Skill Gap Analysis', 'route' => 'skill-gap-analysis.index', 'icon' => 'chart'],
                ],
            ],
        ];
    }

    $activeClasses = 'bg-lime-300 text-[#123d32] shadow-md';
    $inactiveClasses = 'text-green-100 hover:bg-white/10 hover:text-lime-200';
@endphp

<aside
    x-cloak
    :class="sidebarClosed ? 'w-[84px]' : 'w-[265px]'"
    class="fixed inset-y-0 left-0 z-40 flex flex-col overflow-hidden bg-[#123d32] text-white shadow-xl transition-all duration-300"
>

    {{-- LOGO --}}
    <div class="flex h-20 flex-shrink-0 items-center border-b border-white/10 px-5">
        <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-3">
            <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl bg-lime-300 text-lg font-black text-[#123d32]">
                N
            </div>

            <div x-show="!sidebarClosed" x-transition.opacity class="min-w-0">
                <h1 class="text-lg font-extrabold tracking-wide">NEXORA</h1>
                <p class="whitespace-nowrap text-[9px] font-semibold uppercase tracking-[0.18em] text-green-200">
                    Digital Talent Ecosystem
                </p>
            </div>
        </a>
    </div>

    {{-- COLLAPSE BUTTON --}}
    <div class="flex flex-shrink-0 justify-end px-4 pt-4">
        <button
            type="button"
            @click="toggleSidebar()"
            class="flex h-9 w-9 items-center justify-center rounded-xl text-green-100 transition hover:bg-white/10 hover:text-lime-300"
            title="Tutup atau buka sidebar"
        >
            <svg
                x-show="!sidebarClosed"
                xmlns="http://www.w3.org/2000/svg"
                class="h-5 w-5"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="1.8"
            >
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>

            <svg
                x-show="sidebarClosed"
                x-cloak
                xmlns="http://www.w3.org/2000/svg"
                class="h-5 w-5"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="1.8"
            >
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
    </div>

    {{-- USER INFORMATION --}}
    <div class="mx-4 mt-3 flex-shrink-0 rounded-2xl border border-white/10 bg-white/5 p-3">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl bg-lime-300 font-bold text-[#123d32]">
                {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
            </div>

            <div x-show="!sidebarClosed" x-transition.opacity class="min-w-0 flex-1">
                <p class="truncate text-sm font-bold text-white">
                    {{ $user->name ?? 'Pengguna' }}
                </p>

                <p class="mt-0.5 truncate text-[11px] text-green-200">
                    @if($role === 'admin_prodi')
                        Admin Program Studi
                    @elseif($role === 'perusahaan')
                        Akun Perusahaan
                    @else
                        Mahasiswa / Talenta
                    @endif
                </p>
            </div>
        </div>
    </div>

    {{-- MENU NAVIGATION --}}
    <nav class="mt-5 flex-1 space-y-6 overflow-y-auto overflow-x-hidden px-3 pb-5">

        @foreach($menus as $group)
            <div>
                <p
                    x-show="!sidebarClosed"
                    x-transition.opacity
                    class="mb-3 whitespace-nowrap px-3 text-[10px] font-extrabold uppercase tracking-[0.18em] text-green-300/70"
                >
                    {{ $group['section'] }}
                </p>

                @foreach($group['items'] as $menu)

                    @php
                        $routeExists = Route::has($menu['route']);

                        $activePatterns = [
                            'job-board.index' => ['job-board.index', 'job-board.show'],
                            'vacancies.index' => ['vacancies.*'],
                            'companies.index' => ['companies.*'],
                            'talent-profile.index' => ['talent-profile.*'],
                            'competencies.index' => ['competencies.*'],
                            'portfolios.index' => ['portfolios.*'],
                            'certifications.index' => ['certifications.*'],
                            'applications.index' => ['applications.*'],
                            'company-applications.index' => ['company-applications.*'],
                            'talent-matching.index' => ['talent-matching.*'],
                            'talent-recommendations.index' => ['talent-recommendations.*'],
                            'skill-gap-analysis.index' => ['skill-gap-analysis.*'],
                        ];

                        $patterns = $activePatterns[$menu['route']] ?? [$menu['route']];

                        $isActive = false;

                        foreach ($patterns as $pattern) {
                            if (request()->routeIs($pattern)) {
                                $isActive = true;
                                break;
                            }
                        }
                    @endphp

                    <a
                        @if($routeExists)
                            href="{{ route($menu['route']) }}"
                        @else
                            href="#"
                            onclick="return false;"
                        @endif

                        @if($isActive)
                            aria-current="page"
                        @endif

                        :class="sidebarClosed ? 'justify-center px-0' : 'px-3'"
                        class="group mb-1 flex min-h-[46px] items-center gap-3 rounded-xl text-sm font-medium transition-all duration-200 {{ $isActive ? $activeClasses : $inactiveClasses }}"
                        title="{{ $menu['label'] }}"
                    >

                        {{-- ICON --}}
                        <span class="flex h-6 w-6 flex-shrink-0 items-center justify-center">

                            @if($menu['icon'] === 'dashboard')
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                                    <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                                    <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                                    <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                                </svg>

                            @elseif($menu['icon'] === 'building')
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V5l7-3v19M19 21V9l-7-3"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h1m-1 4h1m-1 4h1m8-2h1m-1 4h1"/>
                                </svg>

                            @elseif($menu['icon'] === 'briefcase')
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="7" width="18" height="14" rx="2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2M3 12h18m-11 0v2h4v-2"/>
                                </svg>

                            @elseif($menu['icon'] === 'users')
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8zm10 10v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                                </svg>

                            @elseif($menu['icon'] === 'target')
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="12" r="9"/>
                                    <circle cx="12" cy="12" r="5"/>
                                    <circle cx="12" cy="12" r="1"/>
                                </svg>

                            @elseif($menu['icon'] === 'user')
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="8" r="4"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 21a8 8 0 0116 0"/>
                                </svg>

                            @elseif($menu['icon'] === 'layers')
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3L3 8l9 5 9-5-9-5z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9 5 9-5M3 16l9 5 9-5"/>
                                </svg>

                            @elseif($menu['icon'] === 'folder')
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 6a2 2 0 012-2h5l2 2h7a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V6z"/>
                                </svg>

                            @elseif($menu['icon'] === 'award')
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="8" r="6"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.2 13l-1.2 8 5-3 5 3-1.2-8"/>
                                </svg>

                            @elseif($menu['icon'] === 'search')
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="10.5" cy="10.5" r="6.5"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 16l5 5"/>
                                </svg>

                            @elseif($menu['icon'] === 'file')
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 3h8l5 5v13H6a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 3v5h5M8 13h8M8 17h8"/>
                                </svg>

                            @elseif($menu['icon'] === 'sparkles')
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3zM19 16l1 2.5 2.5 1-2.5 1-1 2.5-1-2.5-2.5-1 2.5-1 1-2.5z"/>
                                </svg>

                            @elseif($menu['icon'] === 'chart')
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5m0 14h17M8 15l4-4 3 2 5-6"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 7h3v3"/>
                                </svg>
                            @endif

                        </span>

                        {{-- LABEL --}}
                        <span
                            x-show="!sidebarClosed"
                            x-transition.opacity
                            class="whitespace-nowrap truncate"
                        >
                            {{ $menu['label'] }}
                        </span>

                    </a>

                @endforeach
            </div>
        @endforeach

    </nav>

    {{-- FOOTER --}}
    <div class="flex-shrink-0 border-t border-white/10 p-4">

        @if(Route::has('profile.edit'))
            <a
                href="{{ route('profile.edit') }}"
                :class="sidebarClosed ? 'justify-center px-0' : 'px-3'"
                class="mb-2 flex min-h-[44px] items-center gap-3 rounded-xl text-sm font-medium text-green-100 transition hover:bg-white/10 hover:text-lime-200"
                title="Pengaturan Akun"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="3"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.4 15l.34 1.88.06.06-1.7 2.94-.08-.02a1.7 1.7 0 00-1.77.72l-.05.08h-3.4l-.05-.08a1.7 1.7 0 00-1.77-.72l-.08.02-1.7-2.94.06-.06A1.7 1.7 0 009.6 15l-.1-.04v-3.4l.1-.04a1.7 1.7 0 00-.34-1.88l-.06-.06 1.7-2.94.08.02a1.7 1.7 0 001.77-.72l.05-.08h3.4l.05.08a1.7 1.7 0 001.77.72l.08-.02 1.7 2.94-.06.06a1.7 1.7 0 00-.34 1.88l.1.04v3.4z"/>
                </svg>

                <span x-show="!sidebarClosed" x-transition.opacity>
                    Pengaturan Akun
                </span>
            </a>
        @endif

        {{-- LOGOUT --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button
                type="submit"
                :class="sidebarClosed ? 'justify-center px-0' : 'px-3'"
                class="flex min-h-[44px] w-full items-center gap-3 rounded-xl text-sm font-semibold text-red-200 transition hover:bg-red-500/10 hover:text-red-100"
                title="Keluar"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 012 2v14a2 2 0 01-2 2h-6"/>
                </svg>

                <span x-show="!sidebarClosed" x-transition.opacity>
                    Keluar
                </span>
            </button>
        </form>

        <p
            x-show="!sidebarClosed"
            x-transition.opacity
            class="mt-4 text-center text-[10px] text-green-200/50"
        >
            &copy; {{ date('Y') }} NEXORA
        </p>

    </div>

</aside>
