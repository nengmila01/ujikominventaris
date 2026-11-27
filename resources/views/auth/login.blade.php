
<x-guest-layout>

    <div class="w-full max-w-sm sm:max-w-md mx-auto"
         x-data="{ isFlipped: false }">

        {{-- Kartu Utama --}}
        <div class="relative w-full transition-transform duration-700 transform-style-3d shadow-2xl rounded-2xl sm:rounded-3xl bg-white border border-blue-100"
             :class="isFlipped ? 'rotate-y-180' : ''">

            {{-- ================= LOGIN ================= --}}
            <div class="w-full p-6 sm:p-8 backface-hidden">

                <div class="mb-6 text-center">

                    <div class="inline-flex items-center justify-center w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-800 text-white rounded-2xl shadow-lg shadow-blue-500/30 mb-3">
                        <i class="fa-solid fa-boxes-stacked text-2xl"></i>
                    </div>

                    <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">
                        Masuk ke Sistem
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        Sistem Informasi Inventaris SMAKNIS
                    </p>

                    <div class="w-16 h-1 bg-blue-600 rounded-full mx-auto mt-4"></div>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    {{-- Username --}}
                    <div>
                        <label for="login" class="block text-xs font-bold text-slate-700 uppercase mb-1">
                            Username atau Email
                        </label>

                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-blue-500">
                                <i class="fa-solid fa-user text-sm"></i>
                            </div>

                            <input
                                id="login"
                                type="text"
                                name="login"
                                value="{{ old('login') }}"
                                required
                                autofocus
                                autocomplete="username"
                                class="w-full pl-10 pr-4 py-3 bg-blue-50/50 border border-blue-100 text-slate-800 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                placeholder="Masukkan username atau email"
                            >
                        </div>

                        <x-input-error :messages="$errors->get('login')" class="mt-1" />
                    </div>

                    {{-- Password --}}
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="password" class="block text-xs font-bold text-slate-700 uppercase">
                                Kata Sandi
                            </label>

                            @if (Route::has('password.request'))
                                <a class="text-xs text-blue-600 hover:text-blue-800 font-semibold hover:underline"
                                   href="{{ route('password.request') }}">
                                    Lupa kata sandi?
                                </a>
                            @endif
                        </div>

                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-blue-500">
                                <i class="fa-solid fa-lock text-sm"></i>
                            </div>

                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                class="w-full pl-10 pr-11 py-3 bg-blue-50/50 border border-blue-100 text-slate-800 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                placeholder="Masukkan password"
                            >

                            <button
                                type="button"
                                onclick="togglePassword('password', 'icon_password_login', this)"
                                aria-label="Tampilkan kata sandi"
                                title="Tampilkan kata sandi"
                                aria-pressed="false"
                                class="absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-400 hover:text-blue-600"
                            >
                                <i id="icon_password_login" class="fa-solid fa-eye text-sm"></i>
                            </button>
                        </div>

                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    {{-- Remember Me --}}
                    <div class="flex items-center pt-1">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer">
                            <input
                                id="remember_me"
                                type="checkbox"
                                name="remember"
                                class="w-4 h-4 rounded border-blue-300 text-blue-600 focus:ring-blue-500"
                            >

                            <span class="ms-2 text-sm text-slate-600">
                                Ingat Saya
                            </span>
                        </label>
                    </div>

                    {{-- Tombol Login --}}
                    <button
                        type="submit"
                        class="w-full py-3 px-4 bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 text-white font-bold text-sm rounded-xl shadow-lg shadow-blue-500/25 transition duration-200 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        Masuk Sekarang
                    </button>

                    {{-- Register --}}
                    <div class="text-center pt-4 border-t border-blue-100">
                        <p class="text-sm text-slate-500">
                            Belum punya akun?

                            <button
                                type="button"
                                @click="isFlipped = true"
                                class="font-bold text-blue-600 hover:text-blue-800 hover:underline">
                                Daftar di sini
                            </button>
                        </p>
                    </div>

                </form>
            </div>

            {{-- ================= REGISTER ================= --}}
            <div class="w-full p-6 sm:p-8 backface-hidden rotate-y-180 absolute top-0 left-0 bg-white rounded-2xl sm:rounded-3xl h-full flex flex-col justify-between overflow-y-auto">

                <div>
                    <div class="mb-5 text-center">

                        <div class="inline-flex items-center justify-center w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-800 text-white rounded-2xl shadow-lg shadow-blue-500/30 mb-2">
                            <i class="fa-solid fa-user-plus text-2xl"></i>
                        </div>

                        <h2 class="text-2xl font-extrabold text-slate-800">
                            Buat Akun Baru
                        </h2>

                        <p class="text-sm text-slate-500 mt-1">
                            Registrasi Akun Inventaris SMAKNIS
                        </p>
                    </div>

                    <form method="POST" action="{{ route('register') }}" class="space-y-3.5">
                        @csrf

                        {{-- Nama --}}
                        <div>
                            <label for="nama_lengkap" class="block text-xs font-bold text-slate-700 uppercase mb-1">
                                Nama Lengkap
                            </label>

                            <input
                                id="nama_lengkap"
                                type="text"
                                name="nama_lengkap"
                                value="{{ old('nama_lengkap') }}"
                                required
                                autocomplete="name"
                                class="w-full px-4 py-2.5 bg-blue-50/50 border border-blue-100 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Masukkan nama lengkap"
                            >

                            <x-input-error :messages="$errors->get('nama_lengkap')" class="mt-1" />
                        </div>

                        {{-- Username --}}
                        <div>
                            <label for="username" class="block text-xs font-bold text-slate-700 uppercase mb-1">
                                Username
                            </label>

                            <input
                                id="username"
                                type="text"
                                name="username"
                                value="{{ old('username') }}"
                                required
                                autocomplete="username"
                                class="w-full px-4 py-2.5 bg-blue-50/50 border border-blue-100 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Masukkan username"
                            >

                            <x-input-error :messages="$errors->get('username')" class="mt-1" />
                        </div>

                        {{-- Email --}}
                        <div>
                            <label for="email" class="block text-xs font-bold text-slate-700 uppercase mb-1">
                                Email
                            </label>

                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="email"
                                class="w-full px-4 py-2.5 bg-blue-50/50 border border-blue-100 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Masukkan email"
                            >

                            <x-input-error :messages="$errors->get('email')" class="mt-1" />
                        </div>

                        {{-- Password --}}
                        <div>
                            <label for="password_reg" class="block text-xs font-bold text-slate-700 uppercase mb-1">
                                Kata Sandi
                            </label>

                            <div class="relative">
                                <input
                                    id="password_reg"
                                    type="password"
                                    name="password"
                                    required
                                    minlength="8"
                                    autocomplete="new-password"
                                    class="w-full px-4 pr-11 py-2.5 bg-blue-50/50 border border-blue-100 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Minimal 8 karakter"
                                >

                                <button
                                    type="button"
                                    onclick="togglePassword('password_reg', 'icon_password_reg', this)"
                                    aria-label="Tampilkan kata sandi"
                                    title="Tampilkan kata sandi"
                                    aria-pressed="false"
                                    class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-blue-600">
                                    <i id="icon_password_reg" class="fa-solid fa-eye text-sm"></i>
                                </button>
                            </div>

                            <x-input-error :messages="$errors->get('password')" class="mt-1" />
                        </div>

                        {{-- Konfirmasi Password --}}
                        <div>
                            <label for="password_confirmation" class="block text-xs font-bold text-slate-700 uppercase mb-1">
                                Konfirmasi Kata Sandi
                            </label>

                            <div class="relative">
                                <input
                                    id="password_confirmation"
                                    type="password"
                                    name="password_confirmation"
                                    required
                                    minlength="8"
                                    autocomplete="new-password"
                                    class="w-full px-4 pr-11 py-2.5 bg-blue-50/50 border border-blue-100 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Ulangi password"
                                >

                                <button
                                    type="button"
                                    onclick="togglePassword('password_confirmation', 'icon_password_confirmation', this)"
                                    aria-label="Tampilkan konfirmasi kata sandi"
                                    title="Tampilkan konfirmasi kata sandi"
                                    aria-pressed="false"
                                    class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-blue-600">
                                    <i id="icon_password_confirmation" class="fa-solid fa-eye text-sm"></i>
                                </button>
                            </div>

                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                        </div>

                        {{-- Tombol Daftar --}}
                        <button
                            type="submit"
                            class="w-full py-3 px-4 bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 text-white font-bold text-sm rounded-xl shadow-lg shadow-blue-500/25 transition flex items-center justify-center gap-2 mt-3">
                            <i class="fa-solid fa-user-plus"></i>
                            Daftar Akun
                        </button>

                    </form>
                </div>

                {{-- Kembali ke Login --}}
                <div class="text-center pt-3 pb-2 border-t border-blue-100 mt-4">
                    <p class="text-sm text-slate-500">
                        Sudah punya akun?

                        <button
                            type="button"
                            @click="isFlipped = false"
                            class="font-bold text-blue-600 hover:text-blue-800 hover:underline">
                            Masuk di sini
                        </button>
                    </p>
                </div>

            </div>

        </div>
    </div>

    {{-- Script Password --}}
    <script>
        function togglePassword(inputId, iconId, button) {
            const passwordInput = document.getElementById(inputId);
            const passwordIcon = document.getElementById(iconId);

            if (!passwordInput || !passwordIcon) return;

            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';

            passwordIcon.classList.toggle('fa-eye', !isHidden);
            passwordIcon.classList.toggle('fa-eye-slash', isHidden);

            const label = isHidden
                ? 'Sembunyikan kata sandi'
                : 'Tampilkan kata sandi';

            button.setAttribute('aria-label', label);
            button.setAttribute('title', label);
            button.setAttribute('aria-pressed', String(isHidden));
        }
    </script>

</x-guest-layout>
