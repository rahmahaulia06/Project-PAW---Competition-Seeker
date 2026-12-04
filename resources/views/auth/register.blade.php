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
                    Mulai perjalanan<br>
                    prestasimu.
                </h1>

                <p class="mt-5 text-white/85 text-base leading-relaxed max-w-md">
                    Bergabunglah dengan Competition Seeker dan temukan
                    berbagai kesempatan untuk mengembangkan potensimu.
                </p>

                <div class="mt-8 space-y-5">

                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-white/15 flex items-center justify-center">
                            <span class="text-lg">⌕</span>
                        </div>
                        <p class="text-sm font-medium">
                            Jelajahi berbagai informasi kompetisi
                        </p>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-white/15 flex items-center justify-center">
                            <span class="text-lg">♧</span>
                        </div>
                        <p class="text-sm font-medium">
                            Simpan kompetisi yang menarik bagimu
                        </p>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-white/15 flex items-center justify-center">
                            <span class="text-lg">✓</span>
                        </div>
                        <p class="text-sm font-medium">
                            Temukan peluang untuk meraih prestasi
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

                <div class="mb-7">
                    <h2 class="text-3xl font-bold text-[#211B4B]">
                        Daftar
                    </h2>
                    <p class="mt-2 text-sm text-gray-500">
                        Buat akun Competition Seeker untuk memulai.
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    {{-- Nama --}}
                    <div>
                        <label for="name" class="block text-sm font-medium text-[#211B4B] mb-2">
                            Nama lengkap
                        </label>

                        <input id="name"
                               type="text"
                               name="name"
                               value="{{ old('name') }}"
                               required
                               autofocus
                               autocomplete="name"
                               placeholder="Masukkan nama lengkap"
                               class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm
                                      focus:border-purple-500 focus:ring-purple-500">

                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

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
                               autocomplete="new-password"
                               placeholder="Buat kata sandi"
                               class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm
                                      focus:border-purple-500 focus:ring-purple-500">

                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div>
                        <label for="password_confirmation"
                               class="block text-sm font-medium text-[#211B4B] mb-2">
                            Konfirmasi kata sandi
                        </label>

                        <input id="password_confirmation"
                               type="password"
                               name="password_confirmation"
                               required
                               autocomplete="new-password"
                               placeholder="Ulangi kata sandi"
                               class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm
                                      focus:border-purple-500 focus:ring-purple-500">

                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    {{-- Tombol Register --}}
                    <button type="submit"
                            class="w-full rounded-full bg-[#7135D8] py-3 text-sm font-semibold
                                   text-white hover:bg-[#5E27BC] transition duration-200 mt-2">
                        Daftar sekarang
                    </button>
                </form>

                {{-- Login --}}
                <div class="mt-7 text-center text-sm text-gray-500">
                    Sudah punya akun?
                    <a href="{{ route('login') }}"
                       class="font-semibold text-purple-600 hover:text-purple-800">
                        Masuk
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-guest-layout>