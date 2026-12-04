<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-[#F5EFE5] px-4 py-10">

        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden">

            <!-- Header -->
            <div class="bg-[#382316] text-center py-8 px-6">
                <h1 class="text-3xl font-extrabold text-[#E9B94E]">
                    SIAGA SEKOLAH
                </h1>
                <p class="text-sm text-white/80 mt-2">
                    Sistem Pengaduan Fasilitas Sekolah
                </p>
            </div>

            <div class="p-8">

                <!-- Judul -->
                <div class="text-center mb-7">
                    <h2 class="text-2xl font-bold text-[#382316]">
                        Lupa Password?
                    </h2>
                    <p class="text-gray-500 text-sm mt-2">
                        Jangan khawatir! Masukkan email akun Anda untuk menerima link pengaturan ulang password.
                    </p>
                </div>

                <!-- Notifikasi -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <!-- Form Reset Password -->
                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div>
                        <x-input-label for="email" value="Email" />

                        <x-text-input id="email" class="block mt-2 w-full rounded-lg" type="email" name="email"
                            :value="old('email')" required autofocus autocomplete="username"
                            placeholder="Masukkan email akun Anda" />

                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Tombol Kirim -->
                    <button type="submit"
                        class="w-full mt-7 py-3 rounded-lg bg-[#A45B18] hover:bg-[#854511] text-white font-bold transition">
                        KIRIM LINK RESET PASSWORD
                    </button>
                </form>

                <!-- Kembali ke Login -->
                <p class="text-center text-sm text-gray-500 mt-7">
                    Ingat password Anda?
                    <a href="{{ route('login') }}" class="font-bold text-[#A45B18] hover:underline">
                        Kembali ke Login
                    </a>
                </p>

            </div>
        </div>
    </div>
</x-guest-layout>
