
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAGA SEKOLAH - Siswa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-amber-50 text-gray-800">

    <div class="flex min-h-screen flex-col md:flex-row">

        <!-- SIDEBAR -->
        <aside class="w-full shrink-0 bg-[#382316] text-white md:min-h-screen md:w-64">

            <!-- Logo -->
            <div class="border-b border-white/10 px-6 py-6">
                <h1 class="text-xl font-extrabold tracking-wide text-amber-400">
                    SIAGA SEKOLAH
                </h1>
                <p class="mt-1 text-xs text-amber-100/70">
                    SMKN 1 DUKUHTURI
                </p>
            </div>

            <!-- Menu Navigasi -->
            <nav class="grid grid-cols-2 gap-2 p-4 md:block md:space-y-2">

                <!-- Dashboard -->
                <a href="{{ route('siswa.dashboard') }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
                   {{ request()->routeIs('siswa.dashboard') ? 'bg-amber-400 text-[#382316]' : 'text-amber-50 hover:bg-white/10' }}">
                    <span>🏠</span>
                    Dashboard
                </a>

                <!-- Pengaduan Saya -->
                <a href="{{ route('siswa.complaints.index') }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
                   {{ request()->routeIs('siswa.complaints.index', 'siswa.complaints.show') ? 'bg-amber-400 text-[#382316]' : 'text-amber-50 hover:bg-white/10' }}">
                    <span>📋</span>
                    Pengaduan Saya
                </a>

                <!-- Buat Pengaduan -->
                <a href="{{ route('siswa.complaints.create') }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
                   {{ request()->routeIs('siswa.complaints.create') ? 'bg-amber-400 text-[#382316]' : 'text-amber-50 hover:bg-white/10' }}">
                    <span>➕</span>
                    Buat Pengaduan
                </a>

                <!-- Profil -->
                <a href="{{ route('profile.edit') }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
                   {{ request()->routeIs('profile.edit') ? 'bg-amber-400 text-[#382316]' : 'text-amber-50 hover:bg-white/10' }}">
                    <span>👤</span>
                    Profil
                </a>

            </nav>

            <!-- Informasi Sidebar -->
            <div class="mx-4 mt-4 hidden rounded-xl border border-white/10 bg-white/5 p-4 md:block">
                <p class="text-xs font-semibold text-amber-400">
                    PEDULI FASILITAS SEKOLAH
                </p>
                <p class="mt-2 text-xs leading-relaxed text-amber-50/70">
                    Bersama menjaga fasilitas sekolah agar tetap nyaman digunakan.
                </p>
            </div>

        </aside>


        <!-- AREA KONTEN -->
        <div class="flex min-w-0 flex-1 flex-col">

            <!-- TOPBAR -->
            <header class="flex items-center justify-between border-b border-amber-100 bg-white px-6 py-4 shadow-sm">

                <div>
                    <p class="text-xs text-gray-500">
                        STUDENT PORTAL
                    </p>
                    <h2 class="mt-1 font-semibold text-amber-950">
                        Selamat Datang!
                    </h2>
                </div>

                <div class="flex items-center gap-4">

                    <span class="hidden text-sm font-medium text-gray-700 sm:block">
                        {{ Auth::user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            class="rounded-lg bg-amber-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-amber-900">
                            Logout
                        </button>
                    </form>

                </div>
            </header>


            <!-- KONTEN HALAMAN -->
            <main class="w-full flex-1 px-6 py-8">
                @yield('content')
            </main>


            <!-- FOOTER -->
            <footer class="border-t border-amber-100 bg-white px-6 py-5 text-center text-sm text-gray-500">
                &copy; {{ date('Y') }} SIAGA SEKOLAH - SMKN 1 DUKUHTURI
            </footer>

        </div>

    </div>

</body>
</html>
