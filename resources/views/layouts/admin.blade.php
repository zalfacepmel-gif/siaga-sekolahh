<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAGA SEKOLAH - Admin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F5EFE5]">

    <div class="min-h-screen flex">

        {{-- SIDEBAR --}}
        <aside class="w-64 bg-[#382316] text-white min-h-screen hidden md:flex flex-col">

            <div class="px-6 py-7 border-b border-[#674A32]">
                <h1 class="text-2xl font-extrabold tracking-wide">
                    <span class="text-[#E9B94E]">SIAGA</span> SEKOLAH
                </h1>
                <p class="text-xs text-[#D6C2A7] mt-1">
                    Sistem Pengaduan Fasilitas
                </p>
            </div>

            <div class="px-5 py-6 flex-1">


                <p class="text-xs text-[#C6A77D] font-semibold mb-4">
                    MENU UTAMA
                </p>

                {{-- Dashboard --}}
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2
    {{ request()->routeIs('admin.dashboard')
        ? 'bg-[#78512E] text-[#FFE5A6] font-semibold'
        : 'text-[#E8D8C3] hover:bg-[#553923]' }}">
                    <span>▦</span> Dashboard
                </a>

                {{-- Data Pengaduan --}}
                <a href="{{ route('admin.complaints.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2
    {{ request()->routeIs('admin.complaints.*')
        ? 'bg-[#78512E] text-[#FFE5A6] font-semibold'
        : 'text-[#E8D8C3] hover:bg-[#553923]' }}">
                    <span>☷</span> Data Pengaduan
                </a>

                {{-- Fasilitas --}}
                <a href="{{ route('admin.facilities.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2
    {{ request()->routeIs('admin.facilities.*')
        ? 'bg-[#78512E] text-[#FFE5A6] font-semibold'
        : 'text-[#E8D8C3] hover:bg-[#553923]' }}">
                    <span>▣</span> Fasilitas
                </a>

                {{-- Kategori --}}
                <a href="{{ route('admin.categories.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2
    {{ request()->routeIs('admin.categories.*')
        ? 'bg-[#78512E] text-[#FFE5A6] font-semibold'
        : 'text-[#E8D8C3] hover:bg-[#553923]' }}">
                    <span>◇</span> Kategori
                </a>

                {{-- Pengguna (belum tersedia) --}}
                {{-- Pengguna --}}
                <a href="{{ route('admin.users.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2
    {{ request()->routeIs('admin.users.*')
        ? 'bg-[#78512E] text-[#FFE5A6] font-semibold'
        : 'text-[#E8D8C3] hover:bg-[#553923]' }}">
                    <span>♙</span> Pengguna
                </a>

                {{-- Laporan --}}
                <a href="{{ route('admin.reports.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl mb-2
    {{ request()->routeIs('admin.reports.*')
        ? 'bg-[#78512E] text-[#FFE5A6] font-semibold'
        : 'text-[#E8D8C3] hover:bg-[#553923]' }}">
                    <span>▤</span> Laporan
                </a>


            </div>

            <div class="p-5 border-t border-[#674A32]">
                <p class="text-sm font-semibold text-[#FFE5A6]">
                    SIAGA SEKOLAH
                </p>
                <p class="text-xs text-[#C6A77D] mt-1">
                    © {{ date('Y') }} All rights reserved.
                </p>
            </div>

        </aside>

        {{-- KONTEN --}}
        <div class="flex-1 min-w-0">

            <header class="bg-white border-b border-[#E8DCCB] px-6 py-5 flex justify-between items-center">

                <div>
                    <p class="text-xs text-[#A17A4A]">ADMIN ROOM</p>
                    <h2 class="font-bold text-[#382316]">
                        SIAGA SEKOLAH
                    </h2>
                </div>

                <div class="flex items-center gap-4">
                    <span class="text-sm font-semibold text-[#553923]">
                        {{ Auth::user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-sm text-red-600 hover:text-red-800 font-semibold">
                            Keluar
                        </button>
                    </form>
                </div>

            </header>

            <main class="p-6 md:p-8">
                @yield('content')
            </main>

        </div>

    </div>

</body>

</html>
