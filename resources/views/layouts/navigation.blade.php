
@php
    use Illuminate\Support\Facades\Route;
    use Illuminate\Support\Facades\Auth;

    $user = Auth::user();
    $role = $user->role ?? 'talenta';

    $menus = [];

    // ==========================================
    // MENU ADMIN PRODI
    // ==========================================
    if ($role === 'admin_prodi') {
        $menus = [
            [
                'section' => 'MENU UTAMA',
                'items' => [
                    [
                        'label' => 'Dashboard',
                        'route' => 'dashboard',
                        'icon' => 'dashboard',
                    ],
                    [
                        'label' => 'Data Talenta',
                        'route' => 'admin.talents.index',
                        'icon' => 'users',
                    ],
                    [
                        'label' => 'Verifikasi Perusahaan',
                        'route' => 'admin.companies.index',
                        'icon' => 'building',
                    ],
                    [
                        'label' => 'Manajemen Lowongan',
                        'route' => 'admin.vacancies.index',
                        'icon' => 'briefcase',
                    ],
                    [
                        'label' => 'Rekapitulasi Lamaran',
                        'route' => 'admin.applications.index',
                        'icon' => 'clipboard',
                    ],
                    [
                        'label' => 'Feedback & Resource Gap Monitor',
                        'route' => 'feedbacks.index',
                        'icon' => 'message',
                    ],
                ],
            ],
        ];
    }

    // ==========================================
    // MENU PERUSAHAAN
    // ==========================================
    elseif ($role === 'perusahaan') {
        $menus = [
            [
                'section' => 'MENU UTAMA',
                'items' => [
                    [
                        'label' => 'Dashboard',
                        'route' => 'dashboard',
                        'icon' => 'dashboard',
                    ],
                    [
                        'label' => 'Profil Perusahaan',
                        'route' => 'companies.index',
                        'icon' => 'building',
                    ],
                    [
                        'label' => 'Kelola Lowongan',
                        'route' => 'vacancies.index',
                        'icon' => 'briefcase',
                    ],
                    [
                        'label' => 'Manajemen Pelamar',
                        'route' => 'company-applications.index',
                        'icon' => 'clipboard',
                    ],
                    [
                        'label' => 'Talent Matching',
                        'route' => 'talent-matching.index',
                        'icon' => 'target',
                    ],
                    [
                        'label' => 'Kirim Feedback',
                        'route' => 'feedbacks.index',
                        'icon' => 'message',
                    ],
                ],
            ],
        ];
    }

    // ==========================================
    // MENU TALENTA
    // ==========================================
    else {
        $menus = [
            [
                'section' => 'MENU UTAMA',
                'items' => [
                    [
                        'label' => 'Dashboard',
                        'route' => 'dashboard',
                        'icon' => 'dashboard',
                    ],
                    [
                        'label' => 'Profil Saya',
                        'route' => 'talent-profile.index',
                        'icon' => 'user',
                    ],
                    [
                        'label' => 'Kompetensi',
                        'route' => 'competencies.index',
                        'icon' => 'layers',
                    ],
                    [
                        'label' => 'Portofolio',
                        'route' => 'portfolios.index',
                        'icon' => 'folder',
                    ],
                    [
                        'label' => 'Sertifikasi',
                        'route' => 'certifications.index',
                        'icon' => 'award',
                    ],
                    [
                        'label' => 'Kirim Feedback',
                        'route' => 'feedbacks.index',
                        'icon' => 'message',
                    ],
                ],
            ],
            [
                'section' => 'PELUANG KARIER',
                'items' => [
                    [
                        'label' => 'Cari Lowongan',
                        'route' => 'job-board.index',
                        'icon' => 'search',
                    ],
                    [
                        'label' => 'Lamaran Saya',
                        'route' => 'applications.index',
                        'icon' => 'file',
                    ],
                    [
                        'label' => 'Rekomendasi Karier',
                        'route' => 'talent-recommendations.index',
                        'icon' => 'sparkles',
                    ],
                    [
                        'label' => 'Skill Gap Analysis',
                        'route' => 'skill-gap-analysis.index',
                        'icon' => 'chart',
                    ],
                ],
            ],
        ];
    }

    $roleLabel = match ($role) {
        'admin_prodi' => 'Administrator Prodi',
        'perusahaan' => 'Mitra Perusahaan',
        default => 'Talent Member',
    };
@endphp

<aside
    class="fixed inset-y-0 left-0 z-40 flex h-screen flex-col border-r border-white/10 bg-[#123d32] text-white shadow-xl transition-all duration-300"
    :class="sidebarClosed ? 'w-[76px]' : 'w-[265px]'"
>
    {{-- BRAND --}}
    <div class="flex h-[82px] shrink-0 items-center justify-between border-b border-white/10 px-5">
        <a href="{{ route('dashboard') }}"
           class="flex min-w-0 items-center gap-3"
           title="NEXORA">

            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#c8e6a0] text-lg font-black text-[#123d32]">
                N
            </div>

            <div x-show="!sidebarClosed"
                 x-transition.opacity
                 class="min-w-0">
                <p class="text-lg font-extrabold tracking-[0.12em]">
                    NEXORA
                </p>
                <p class="text-[9px] font-medium tracking-[0.2em] text-[#b8d5bd]">
                    DIGITAL TALENT ECOSYSTEM
                </p>
            </div>
        </a>

        <button
            type="button"
            @click="sidebarClosed = !sidebarClosed"
            class="ml-2 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-[#c8e6a0] transition hover:bg-white/10"
            title="Ciutkan atau lebarkan sidebar"
        >
            <svg class="h-5 w-5 transition-transform duration-300"
                 :class="sidebarClosed ? 'rotate-180' : ''"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                      stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>
    </div>

    {{-- USER PROFILE --}}
    <div class="mx-3 mt-5 rounded-xl border border-white/10 bg-white/5 p-3">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#c8e6a0] font-bold text-[#123d32]">
                {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
            </div>

            <div x-show="!sidebarClosed"
                 x-transition.opacity
                 class="min-w-0 flex-1">
                <p class="truncate text-sm font-semibold">
                    {{ $user->name ?? 'Pengguna' }}
                </p>
                <p class="mt-0.5 truncate text-[11px] text-[#b8d5bd]">
                    {{ $roleLabel }}
                </p>
            </div>
        </div>
    </div>

    {{-- NAVIGATION --}}
    <nav class="mt-6 flex-1 space-y-6 overflow-y-auto overflow-x-hidden px-3 pb-5">
        @foreach ($menus as $group)
            <div>
                <p
                    x-show="!sidebarClosed"
                    x-transition.opacity
                    class="mb-3 px-3 text-[10px] font-bold tracking-[0.18em] text-[#91b5a0]"
                >
                    {{ $group['section'] }}
                </p>

                @if ($group['section'] && isset($group['items']))
                    <div class="space-y-1.5">
                        @foreach ($group['items'] as $menu)
                            @php
                                $routeExists = Route::has($menu['route']);

                                $active = $routeExists
                                    && request()->routeIs($menu['route']);
                            @endphp

                            @if ($routeExists)
                                <a
                                    href="{{ route($menu['route']) }}"
                                    title="{{ $menu['label'] }}"
                                    class="group flex min-h-[46px] items-center gap-3 rounded-xl px-3 py-3 text-sm transition duration-200"
                                    :class="{{ $active ? 'true' : 'false' }}
                                        ? 'bg-[#c8e6a0] font-semibold text-[#123d32] shadow-sm'
                                        : 'text-[#d5e5d9] hover:bg-white/10 hover:text-white'"
                                >
                                    <span class="flex h-5 w-5 shrink-0 items-center justify-center">

                                        @switch($menu['icon'])

                                            @case('dashboard')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                                          d="M3 13h8V3H3v10zm10 8h8V11h-8v10zM3 21h8v-6H3v6zm10-12h8V3h-8v6z"/>
                                                </svg>
                                                @break

                                            @case('users')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                                          d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M14 3.13a4 4 0 010 7.75M14 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                                </svg>
                                                @break

                                            @case('building')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                                          d="M3 21h18M5 21V5l7-3 7 3v16M9 9h1m4 0h1m-6 4h1m4 0h1m-5 8v-4h4v4"/>
                                                </svg>
                                                @break

                                            @case('briefcase')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                                          d="M3 8h18v12H3zM8 8V5a2 2 0 012-2h4a2 2 0 012 2v3m-13 5h18m-11-2v4"/>
                                                </svg>
                                                @break

                                            @case('clipboard')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                                          d="M9 5H7a2 2 0 00-2 2v13h14V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2m-6 0a2 2 0 012-2h2a2 2 0 012 2m-5 7h6m-6 4h6"/>
                                                </svg>
                                                @break

                                            @case('message')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                                          d="M8 10h8M8 14h5m8-2a9 9 0 01-9 9 9.5 9.5 0 01-4-.9L3 21l1.9-4A9 9 0 1121 12z"/>
                                                </svg>
                                                @break

                                            @case('target')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <circle cx="12" cy="12" r="9" stroke-width="1.8"/>
                                                    <circle cx="12" cy="12" r="5" stroke-width="1.8"/>
                                                    <circle cx="12" cy="12" r="1.5" fill="currentColor"/>
                                                </svg>
                                                @break

                                            @case('user')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                                          d="M20 21a8 8 0 00-16 0m8-10a4 4 0 100-8 4 4 0 000 8z"/>
                                                </svg>
                                                @break

                                            @case('layers')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                                          d="M12 3L3 8l9 5 9-5-9-5zm-9 9l9 5 9-5m-18 5l9 5 9-5"/>
                                                </svg>
                                                @break

                                            @case('folder')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                                          d="M3 6a2 2 0 012-2h5l2 2h7a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V6z"/>
                                                </svg>
                                                @break

                                            @case('award')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <circle cx="12" cy="8" r="6" stroke-width="1.8"/>
                                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                                          d="M8.2 13l-1 8 4.8-2 4.8 2-1-8"/>
                                                </svg>
                                                @break

                                            @case('search')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <circle cx="10.5" cy="10.5" r="6.5" stroke-width="1.8"/>
                                                    <path stroke-width="1.8" stroke-linecap="round" d="M16 16l5 5"/>
                                                </svg>
                                                @break

                                            @case('file')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                                          d="M7 3h7l5 5v13H7a2 2 0 01-2-2V5a2 2 0 012-2zm7 0v5h5M9 13h6m-6 4h6"/>
                                                </svg>
                                                @break

                                            @case('sparkles')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                                          d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3zm7 12l1 2.5 2.5 1-2.5 1L19 22l-1-2.5-2.5-1 2.5-1 1-2.5z"/>
                                                </svg>
                                                @break

                                            @case('chart')
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                                          d="M4 19V5m0 14h17M8 16v-4m5 4V8m5 8v-7"/>
                                                </svg>
                                                @break

                                        @endswitch
                                    </span>

                                    <span
                                        x-show="!sidebarClosed"
                                        x-transition.opacity
                                        class="truncate"
                                    >
                                        {{ $menu['label'] }}
                                    </span>
                                </a>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </nav>

    {{-- BOTTOM MENU --}}
    <div class="shrink-0 border-t border-white/10 p-3">
        <a
            href="{{ route('profile.edit') }}"
            title="Pengaturan Akun"
            class="mb-2 flex min-h-[44px] items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-[#d5e5d9] transition hover:bg-white/10 hover:text-white"
        >
            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                      d="M12 15.5a3.5 3.5 0 100-7 3.5 3.5 0 000 7zM19.4 15a1.7 1.7 0 00.34 1.88l.06.06-1.7 2.94-.08-.03a1.7 1.7 0 00-1.8.33l-.06.05h-3.4l-.05-.08a1.7 1.7 0 00-1.5-.9 1.7 1.7 0 00-.9.25l-.07.04-2.94-1.7.03-.08a1.7 1.7 0 00-.33-1.8l-.05-.06v-3.4l.08-.05a1.7 1.7 0 00.65-2.4l-.04-.07 1.7-2.94.08.03a1.7 1.7 0 001.8-.33l.06-.05h3.4l.05.08a1.7 1.7 0 002.4.65l.07-.04 2.94 1.7-.03.08a1.7 1.7 0 00.33 1.8l.05.06v3.4z"/>
            </svg>

            <span x-show="!sidebarClosed" x-transition.opacity>
                Pengaturan Akun
            </span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button
                type="submit"
                title="Keluar"
                class="flex min-h-[44px] w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-[#f3c5b9] transition hover:bg-red-400/10 hover:text-red-200"
            >
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                          d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 012 2v14a2 2 0 01-2 2h-6"/>
                </svg>

                <span x-show="!sidebarClosed" x-transition.opacity>
                    Keluar
                </span>
            </button>
        </form>

        <p
            x-show="!sidebarClosed"
            class="mt-4 text-center text-[10px] text-[#91b5a0]"
        >
            &copy; {{ date('Y') }} NEXORA
        </p>
    </div>
</aside>
