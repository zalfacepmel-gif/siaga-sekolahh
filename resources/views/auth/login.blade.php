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

                <div class="text-center mb-7">
                    <h2 class="text-2xl font-bold text-[#382316]">
                        Selamat Datang!
                    </h2>
                    <p class="text-gray-500 text-sm mt-2">
                        Silakan masuk ke akun Anda
                    </p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div>
                        <x-input-label for="email" value="Email" />

                        <x-text-input id="email" class="block mt-2 w-full rounded-lg" type="email" name="email"
                            :value="old('email')" required autofocus autocomplete="username"
                            placeholder="Masukkan email Anda" />

                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div class="mt-5">
                        <x-input-label for="password" value="Password" />

                        <div class="relative mt-2">
                            <x-text-input id="password" class="block w-full rounded-lg pr-16" type="password"
                                name="password" required autocomplete="current-password"
                                placeholder="Masukkan password" />

                            <button type="button" onclick="togglePassword()"
                                class="absolute inset-y-0 right-3 text-sm font-semibold text-[#A45B18]">
                                Lihat
                            </button>
                        </div>

                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Remember and Forgot -->
                    <div class="flex items-center justify-between mt-5">
                        <label class="flex items-center gap-2 text-sm text-gray-600">
                            <input type="checkbox" name="remember"
                                class="rounded border-gray-300 text-[#A45B18] focus:ring-[#A45B18]">
                            Ingat saya
                        </label>

                        <a href="{{ route('password.request') }}"
                            class="text-sm font-semibold text-[#A45B18] hover:underline">
                            Lupa Password?
                        </a>
                    </div>

                    <!-- Login Button -->
                    <button type="submit"
                        class="w-full mt-7 py-3 rounded-lg bg-[#A45B18] hover:bg-[#854511] text-white font-bold transition">
                        MASUK
                    </button>
                </form>

                <!-- Google Login -->
                <div class="flex items-center gap-3 my-6">
                    <div class="flex-1 border-t"></div>
                    <span class="text-xs text-gray-400">ATAU</span>
                    <div class="flex-1 border-t"></div>
                </div>

                <a href="#" onclick="alert('Login Google belum dikonfigurasi.'); return false;"
                    class="w-full flex justify-center items-center gap-3 border border-gray-300 rounded-lg py-3 font-semibold text-gray-700 hover:bg-gray-50">
                    <span class="font-bold text-lg">G</span>
                    Masuk dengan Google
                </a>

                <!-- Register -->
                <p class="text-center text-sm text-gray-500 mt-7">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-bold text-[#A45B18] hover:underline">
                        Daftar Sekarang
                    </a>
                </p>

            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const button = event.currentTarget;

            if (password.type === 'password') {
                password.type = 'text';
                button.textContent = 'Sembunyikan';
            } else {
                password.type = 'password';
                button.textContent = 'Lihat';
            }
        }
    </script>
</x-guest-layout>
