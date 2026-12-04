<x-guest-layout>
    <div class="min-h-screen flex flex-col lg:flex-row bg-white">

        {{-- PANEL KIRI --}}
        <div class="relative lg:w-[53%] min-h-[360px] lg:min-h-screen overflow-hidden
                    bg-gradient-to-br from-[#5420A8] via-[#7028D5] to-[#8739EC]
                    text-white px-8 py-10 lg:px-12 lg:py-12 flex flex-col justify-between">

            {{-- Dekorasi --}}
            <div class="absolute w-64 h-64 rounded-full bg-white/5 top-20 right-10"></div>
            <div class="absolute w-96 h-96 rounded-full bg-white/5 -bottom-48 -right-20"></div>
            <div class="absolute w-52 h-52 rounded-full bg-white/5 bottom-20 left-1/2"></div>

            {{-- Logo --}}
            <a href="{{ url('/') }}" class="relative z-10 flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}"
                     alt="Competition Seeker"
                     class="w-9 h-9 object-contain">
                <span class="text-xl font-bold tracking-tight">
                    Competition Seeker
                </span>
            </a>

            {{-- Konten --}}
            <div class="relative z-10 max-w-xl py-12">
                <h1 class="text-4xl lg:text-5xl font-extrabold leading-tight">
                    Selamat datang<br>
                    kembali.
                </h1>

                <p class="mt-5 text-white/85 text-base leading-relaxed max-w-md">
                    Masuk untuk melanjutkan perjalananmu menemukan lomba
                    dan meraih prestasi.
                </p>

                <div class="mt-8 space-y-5">

                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-white/15 flex items-center justify-center">
                            <span class="text-lg">⌕</span>
                        </div>
                        <p class="text-sm font-medium">
                            Temukan lomba sesuai minat dan bidangmu
                        </p>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-white/15 flex items-center justify-center">
                            <span class="text-lg">♧</span>
                        </div>
                        <p class="text-sm font-medium">
                            Simpan lomba favorit dan jangan lewatkan deadline
                        </p>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-white/15 flex items-center justify-center">
                            <span class="text-lg">✓</span>
                        </div>
                        <p class="text-sm font-medium">
                            Pantau informasi lomba dalam satu tempat
                        </p>
                    </div>

                </div>
            </div>

            {{-- Footer --}}
            <div class="relative z-10 text-xs text-white/70">
                © {{ date('Y') }} Competition Seeker. Platform Kompetisi Indonesia.
            </div>
        </div>

        {{-- PANEL KANAN --}}
        <div class="lg:w-[47%] min-h-screen flex items-center justify-center
                    px-6 py-12 sm:px-12 lg:px-16">

            <div class="w-full max-w-md">

                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-[#211B4B]">
                        Masuk
                    </h2>
                    <p class="mt-2 text-sm text-gray-500">
                        Gunakan akun Competition Seeker kamu.
                    </p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-medium text-[#211B4B] mb-2">
                            Email
                        </label>

                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               autocomplete="username"
                               placeholder="nama@email.com"
                               class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm
                                      focus:border-purple-500 focus:ring-purple-500">

                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="block text-sm font-medium text-[#211B4B] mb-2">
                            Kata sandi
                        </label>

                        <input id="password"
                               type="password"
                               name="password"
                               required
                               autocomplete="current-password"
                               placeholder="Masukkan kata sandi"
                               class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm
                                      focus:border-purple-500 focus:ring-purple-500">

                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    {{-- Remember & Forgot --}}
                    <div class="flex items-center justify-between text-sm">
                        <label for="remember_me" class="flex items-center gap-2 text-gray-600">
                            <input id="remember_me"
                                   type="checkbox"
                                   name="remember"
                                   class="rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                            Ingat saya
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="font-medium text-purple-600 hover:text-purple-800">
                                Lupa kata sandi?
                            </a>
                        @endif
                    </div>

                    {{-- Tombol Login --}}
                    <button type="submit"
                            class="w-full rounded-full bg-[#7135D8] py-3 text-sm font-semibold
                                   text-white hover:bg-[#5E27BC] transition duration-200">
                        Masuk
                    </button>
                </form>

                {{-- Register --}}
                <div class="mt-8 text-center text-sm text-gray-500">
                    Belum punya akun?
                    <a href="{{ route('register') }}"
                       class="font-semibold text-purple-600 hover:text-purple-800">
                        Daftar sekarang
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-guest-layout>