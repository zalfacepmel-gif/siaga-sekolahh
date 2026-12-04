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
                        Buat Akun Baru!
                    </h2>
                    <p class="text-gray-500 text-sm mt-2">
                        Daftar untuk mulai menggunakan SIAGA SEKOLAH
                    </p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Nama -->
                    <div>
                        <x-input-label for="name" value="Nama Lengkap" />

                        <x-text-input id="name" class="block mt-2 w-full rounded-lg" type="text" name="name"
                            :value="old('name')" required autofocus autocomplete="name"
                            placeholder="Masukkan nama lengkap" />

                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- Email -->
                    <div class="mt-5">
                        <x-input-label for="email" value="Email" />

                        <x-text-input id="email" class="block mt-2 w-full rounded-lg" type="email" name="email"
                            :value="old('email')" required autocomplete="username" placeholder="Masukkan email Anda" />

                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div class="mt-5">
                        <x-input-label for="password" value="Password" />

                        <div class="relative mt-2">
                            <x-text-input id="password" class="block w-full rounded-lg pr-20" type="password"
                                name="password" required autocomplete="new-password" placeholder="Buat password" />

                            <button type="button" onclick="togglePassword('password', this)"
                                class="absolute inset-y-0 right-3 text-sm font-semibold text-[#A45B18]">
                                Lihat
                            </button>
                        </div>

                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="mt-5">
                        <x-input-label for="password_confirmation" value="Konfirmasi Password" />

                        <div class="relative mt-2">
                            <x-text-input id="password_confirmation" class="block w-full rounded-lg pr-20"
                                type="password" name="password_confirmation" required autocomplete="new-password"
                                placeholder="Ulangi password Anda" />

                            <button type="button" onclick="togglePassword('password_confirmation', this)"
                                class="absolute inset-y-0 right-3 text-sm font-semibold text-[#A45B18]">
                                Lihat
                            </button>
                        </div>

                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <!-- Tombol Daftar -->
                    <button type="submit"
                        class="w-full mt-7 py-3 rounded-lg bg-[#A45B18] hover:bg-[#854511] text-white font-bold transition">
                        DAFTAR SEKARANG
                    </button>

                </form>

                <!-- Link Login -->
                <p class="text-center text-sm text-gray-500 mt-7">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-bold text-[#A45B18] hover:underline">
                        Masuk Sekarang
                    </a>
                </p>

            </div>
        </div>
    </div>

    <!-- Script Lihat Password -->
    <script>
        function togglePassword(fieldId, button) {
            const password = document.getElementById(fieldId);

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
