
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>PILKOM NEXORA | Talent Platform</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    style="font-family: 'Plus Jakarta Sans', sans-serif;"
    class="antialiased bg-[#f5f8f5] text-[#183d32]"
>
    <div
        class="min-h-screen"
        x-data="{
            open: false,
            sidebarClosed: localStorage.getItem('nexora-sidebar-closed') === 'true',

            toggleSidebar() {
                this.sidebarClosed = !this.sidebarClosed;
                localStorage.setItem('nexora-sidebar-closed', this.sidebarClosed);
            }
        }"
    >

        {{-- NAVIGASI BERDASARKAN STATUS LOGIN --}}
        @auth
            @include('layouts.navigation')
        @else
            @include('layouts.public-navigation')
        @endauth


        {{-- HEADER --}}
        @if (isset($header))
            <header
                class="bg-white border-b border-green-100 transition-all duration-300
                @auth lg:ml-[265px] @endauth"
                @auth
                    :class="sidebarClosed ? 'lg:ml-[84px]' : 'lg:ml-[265px]'"
                @endauth
            >
                <div class="max-w-7xl mx-auto py-5 px-5 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif


        {{-- KONTEN UTAMA --}}
        <main
            class="min-h-screen pt-5 lg:pt-8 transition-all duration-300 ease-in-out
            @auth lg:ml-[265px] @endauth"
            @auth
                :class="sidebarClosed ? 'lg:ml-[84px]' : 'lg:ml-[265px]'"
            @endauth
        >
            {{ $slot ?? '' }}

            @yield('content')
        </main>

    </div>
</body>
</html>
