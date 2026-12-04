
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Lomba | Competition Seeker</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F7F6FC] text-[#252044]">

<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="w-64 min-h-screen bg-[#211B4B] text-white px-5 py-7 hidden md:flex flex-col">
      
    <div class="mb-12">
    <div class="flex items-center gap-3">

        <div class="w-14 h-14 bg-white rounded-lg flex items-center justify-center shrink-0 p-1">
            <img src="{{ asset('images/logo.png') }}"
                 alt="Competition Seeker Logo"
                 class="w-full h-full object-contain">
        </div>

        <h1 class="text-lg font-bold text-white leading-tight">
            Competition Seeker
        </h1>

    </div>

    <p class="text-xs text-purple-300 mt-3 ml-1 tracking-wide">
        ADMIN PANEL
    </p>
    </div>


        <p class="text-xs text-purple-300 uppercase mb-4">Menu Utama</p>

        <a href="{{ route('admin.dashboard') }}"
           class="px-4 py-3 rounded-xl text-purple-100 hover:bg-[#352B69]">
            ▦ Dashboard
        </a>

        <p class="text-xs text-purple-300 uppercase mt-9 mb-4">Pengelolaan</p>

        <a href="{{ route('admin.competitions.create') }}"
           class="px-4 py-3 rounded-xl bg-[#7135D8] font-semibold">
            + Tambah Lomba
        </a>

        <div class="mt-auto">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="px-4 py-3 text-purple-100 hover:text-white">
                    ↪ Keluar
                </button>
            </form>
        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="flex-1 p-6 md:p-10">

        <div class="mb-8">
            <a href="{{ route('admin.dashboard') }}"
               class="text-sm text-purple-600 hover:underline">
                ← Kembali ke Dashboard
            </a>

            <h1 class="text-2xl font-bold mt-4">Tambah Kompetisi</h1>

            <p class="text-sm text-gray-500 mt-1">
                Masukkan informasi kompetisi yang akan dipublikasikan.
            </p>
        </div>


        <!-- FORM -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 max-w-4xl">

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-600 rounded-xl p-4 mb-6">
                    <p class="font-semibold mb-2">Terdapat kesalahan:</p>
                    <ul class="list-disc ml-5 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.competitions.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="space-y-6">

                    <!-- JUDUL -->
                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Nama Kompetisi *
                        </label>
                        <input type="text" name="title"
                               value="{{ old('title') }}"
                               required
                               placeholder="Contoh: Hackathon Nasional 2026"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-300">
                    </div>

                    <!-- KATEGORI -->
                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Kategori *
                        </label>
                        <select name="category_id" required
                                class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-300">
                            <option value="">Pilih kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- PENYELENGGARA -->
                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Penyelenggara *
                        </label>
                        <input type="text" name="organizer"
                               value="{{ old('organizer') }}"
                               required
                               placeholder="Nama penyelenggara"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3">
                    </div>

                    <!-- DESKRIPSI -->
                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Deskripsi Kompetisi *
                        </label>
                        <textarea name="description" rows="4" required
                                  placeholder="Jelaskan informasi kompetisi..."
                                  class="w-full border border-gray-200 rounded-xl px-4 py-3">{{ old('description') }}</textarea>
                    </div>

                    <!-- PERSYARATAN -->
                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Persyaratan Peserta
                        </label>
                        <textarea name="requirements" rows="3"
                                  placeholder="Tuliskan persyaratan peserta..."
                                  class="w-full border border-gray-200 rounded-xl px-4 py-3">{{ old('requirements') }}</textarea>
                    </div>

                    <!-- HADIAH -->
                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Hadiah
                        </label>
                        <input type="text" name="prize"
                               value="{{ old('prize') }}"
                               placeholder="Contoh: Total hadiah Rp10.000.000"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3">
                    </div>

                    <!-- TANGGAL -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-sm font-semibold mb-2">
                                Tanggal Mulai *
                            </label>
                            <input type="date" name="start_date"
                                   value="{{ old('start_date') }}"
                                   required
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">
                                Deadline Pendaftaran *
                            </label>
                            <input type="date" name="deadline"
                                   value="{{ old('deadline') }}"
                                   required
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3">
                        </div>

                    </div>

                    <!-- LINK -->
                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Link Pendaftaran *
                        </label>
                        <input type="url" name="registration_link"
                               value="{{ old('registration_link') }}"
                               required
                               placeholder="https://..."
                               class="w-full border border-gray-200 rounded-xl px-4 py-3">
                    </div>

                    <!-- POSTER -->
                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Poster Kompetisi
                        </label>
                        <input type="file" name="image" accept="image/png,image/jpeg,image/webp"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3">
                        <p class="text-xs text-gray-400 mt-2">
                            Format JPG, PNG, atau WEBP. Maksimal 2 MB.
                        </p>
                    </div>

                </div>

                <!-- BUTTON -->
                <div class="flex flex-wrap justify-end gap-3 mt-9 pt-6 border-t">

                    <a href="{{ route('admin.dashboard') }}"
                       class="px-6 py-3 rounded-full border border-gray-200 text-gray-600 hover:bg-gray-50">
                        Batal
                    </a>

                    <button type="submit"
                            class="px-6 py-3 rounded-full bg-[#7135D8] text-white font-semibold hover:bg-[#5B27B5] transition">
                        Simpan Kompetisi
                    </button>

                </div>

            </form>

        </div>

    </main>

</div>

</body>
</html>
