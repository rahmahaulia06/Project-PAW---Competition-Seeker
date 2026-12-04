<x-app-layout>
    <div class="min-h-screen bg-[#F7F6FC] pb-12">

        {{-- PROFILE HEADER --}}
        <div class="bg-gradient-to-r from-[#5420A8] via-[#7135D8] to-[#8B50E8]">
            <div class="max-w-7xl mx-auto px-6 py-12">

                <div class="flex flex-col md:flex-row md:items-center gap-6">

                    {{-- Avatar --}}
                    <div class="w-24 h-24 rounded-full bg-white/20 border-4 border-white/40
                                flex items-center justify-center text-white text-3xl font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    {{-- User Information --}}
                    <div class="text-white">
                        <p class="text-sm text-white/75 mb-1">Profil Pengguna</p>

                        <h1 class="text-3xl font-bold">
                            {{ auth()->user()->name }}
                        </h1>

                        <p class="text-white/80 mt-1">
                            {{ auth()->user()->email }}
                        </p>

                        <div class="flex flex-wrap gap-3 mt-3 text-sm text-white/85">
                            <span>🎓 {{ auth()->user()->university ?: 'Universitas belum diisi' }}</span>
                            <span>•</span>
                            <span>{{ auth()->user()->major ?: 'Jurusan belum diisi' }}</span>
                        </div>
                    </div>

                </div>

            </div>
        </div>

        {{-- MAIN CONTENT --}}
        <div class="w-full max-w-6xl mx-auto px-4 sm:px-6 mt-8">

            {{-- Navigation Tabs --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100
                        p-2 flex flex-wrap gap-2 mb-8">

                <a href="{{ route('profile.edit') }}"
                   class="px-5 py-3 rounded-xl bg-[#7135D8] text-white text-sm font-semibold">
                    Informasi Pribadi
                </a>

                <span class="px-5 py-3 rounded-xl text-gray-400 text-sm cursor-not-allowed">
                    Riwayat Lomba
                </span>

                <span class="px-5 py-3 rounded-xl text-gray-400 text-sm cursor-not-allowed">
                    Prestasi
                </span>

                <span class="px-5 py-3 rounded-xl text-gray-400 text-sm cursor-not-allowed">
                    Pengaturan Akun
                </span>

            </div>

            {{-- PERSONAL INFORMATION --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">

                <div class="mb-7">
                    <h2 class="text-xl font-bold text-[#211B4B]">
                        Informasi Pribadi
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Kelola informasi pribadi akun Competition Seeker kamu.
                    </p>
                </div>

                {{-- Success Message --}}
                @if (session('status') === 'profile-updated')
                    <div class="mb-5 p-4 rounded-xl bg-green-50 text-green-700 text-sm">
                        Profil berhasil diperbarui!
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        {{-- Name --}}
                        <div>
                            <label class="block text-sm font-semibold text-[#211B4B] mb-2"
                                   for="name">
                                Nama Lengkap
                            </label>

                            <input id="name"
                                   type="text"
                                   name="name"
                                   value="{{ old('name', $user->name) }}"
                                   required
                                   class="w-full rounded-xl border-gray-200 px-4 py-3 text-sm
                                          focus:border-purple-500 focus:ring-purple-500">

                            @error('name')
                                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div>
                            <label class="block text-sm font-semibold text-[#211B4B] mb-2"
                                   for="email">
                                Email
                            </label>

                            <input id="email"
                                   type="email"
                                   name="email"
                                   value="{{ old('email', $user->email) }}"
                                   required
                                   class="w-full rounded-xl border-gray-200 px-4 py-3 text-sm
                                          focus:border-purple-500 focus:ring-purple-500">

                            @error('email')
                                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- University --}}
                        <div>
                            <label class="block text-sm font-semibold text-[#211B4B] mb-2"
                                   for="university">
                                Universitas
                            </label>

                            <input id="university"
                                   type="text"
                                   name="university"
                                   value="{{ old('university', $user->university) }}"
                                   placeholder="Contoh: Universitas Brawijaya"
                                   class="w-full rounded-xl border-gray-200 px-4 py-3 text-sm
                                          focus:border-purple-500 focus:ring-purple-500">

                            @error('university')
                                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Major --}}
                        <div>
                            <label class="block text-sm font-semibold text-[#211B4B] mb-2"
                                   for="major">
                                Program Studi
                            </label>

                            <input id="major"
                                   type="text"
                                   name="major"
                                   value="{{ old('major', $user->major) }}"
                                   placeholder="Contoh: Teknologi Informasi"
                                   class="w-full rounded-xl border-gray-200 px-4 py-3 text-sm
                                          focus:border-purple-500 focus:ring-purple-500">

                            @error('major')
                                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Phone --}}
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-[#211B4B] mb-2"
                                   for="phone">
                                Nomor Telepon
                            </label>

                            <input id="phone"
                                   type="text"
                                   name="phone"
                                   value="{{ old('phone', $user->phone) }}"
                                   placeholder="Contoh: 08xxxxxxxxxx"
                                   class="w-full rounded-xl border-gray-200 px-4 py-3 text-sm
                                          focus:border-purple-500 focus:ring-purple-500">

                            @error('phone')
                                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    {{-- Submit --}}
                    <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end">
                        <button type="submit"
                                class="px-7 py-3 rounded-xl bg-[#7135D8] text-white
                                       text-sm font-semibold hover:bg-[#5E27BC] transition">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>

            </div>

            {{-- ACCOUNT SETTINGS --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100
                        p-6 md:p-8 mt-6">

                <h2 class="text-xl font-bold text-[#211B4B]">
                    Pengaturan Akun
                </h2>

                <p class="text-sm text-gray-500 mt-1 mb-5">
                    Kelola keamanan akun Competition Seeker kamu.
                </p>

                <div class="space-y-6">
                    <div>
                        @include('profile.partials.update-password-form')
                    </div>

                    <div class="pt-6 border-t border-gray-100">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
