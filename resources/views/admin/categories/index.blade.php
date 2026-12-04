<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori | Competition Seeker</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F7F6FC] text-[#252044]">

<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="w-64 min-h-screen bg-[#211B4B] text-white px-5 py-7 hidden md:flex flex-col">

        <div class="mb-12">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-white rounded-lg p-1 shrink-0">
                    <img src="{{ asset('images/logo.png') }}"
                         alt="Competition Seeker"
                         class="w-full h-full object-contain">
                </div>

                <h1 class="text-lg font-bold leading-tight">
                    Competition Seeker
                </h1>
            </div>

            <p class="text-xs text-purple-300 mt-3 ml-1">
                ADMIN PANEL
            </p>
        </div>

        <p class="text-xs text-purple-300 uppercase mb-4">Menu Utama</p>

        <a href="{{ route('admin.dashboard') }}"
           class="px-4 py-3 rounded-xl text-purple-100 hover:bg-[#352B69]">
            ▦ Dashboard
        </a>

        <a href="{{ route('home') }}"
           class="px-4 py-3 rounded-xl text-purple-100 hover:bg-[#352B69] mt-2">
            ♧ Lihat Website
        </a>

        <p class="text-xs text-purple-300 uppercase mt-9 mb-4">
            Pengelolaan
        </p>

        <a href="{{ route('admin.dashboard') }}"
           class="px-4 py-3 rounded-xl text-purple-100 hover:bg-[#352B69]">
            ▤ Kelola Lomba
        </a>

        <a href="{{ route('admin.categories.index') }}"
           class="px-4 py-3 rounded-xl bg-[#7135D8] font-semibold mt-2">
            ◇ Kategori
        </a>

        <div class="mt-auto">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="px-4 py-3 text-purple-100 hover:text-white">
                    ↪ Keluar
                </button>
            </form>
        </div>
    </aside>


    <!-- MAIN CONTENT -->
    <main class="flex-1 p-6 md:p-10">

        <div class="mb-8">
            <h1 class="text-2xl font-bold">Kelola Kategori</h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola kategori kompetisi di Competition Seeker.
            </p>
        </div>

        <!-- NOTIFICATION -->
        @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-6">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-6">
                <ul class="list-disc ml-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <!-- FORM TAMBAH KATEGORI -->
        <div class="bg-white rounded-2xl shadow-sm p-6 mb-7">
            <h2 class="text-lg font-bold mb-5">Tambah Kategori</h2>

            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Nama Kategori *
                        </label>

                        <input type="text" name="name"
                               value="{{ old('name') }}"
                               placeholder="Contoh: Teknologi"
                               required
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-300">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Deskripsi
                        </label>

                        <input type="text" name="description"
                               value="{{ old('description') }}"
                               placeholder="Deskripsi kategori"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-300">
                    </div>

                </div>

                <div class="mt-5">
                    <button type="submit"
                            class="px-6 py-3 rounded-full bg-[#7135D8] text-white font-semibold hover:bg-[#5B27B5] transition">
                        + Tambah Kategori
                    </button>
                </div>
            </form>
        </div>


        <!-- DAFTAR KATEGORI -->
        <div class="bg-white rounded-2xl shadow-sm p-6">

            <div class="mb-6">
                <h2 class="text-lg font-bold">Daftar Kategori</h2>
                <p class="text-sm text-gray-500 mt-1">
                    Total {{ $categories->count() }} kategori tersedia.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">

                    <thead>
                        <tr class="text-gray-400 border-b">
                            <th class="py-4 pr-4">No.</th>
                            <th class="py-4 pr-4">Nama Kategori</th>
                            <th class="py-4 pr-4">Deskripsi</th>
                            <th class="py-4 pr-4">Jumlah Lomba</th>
                            <th class="py-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($categories as $index => $category)
                            <tr class="border-b border-gray-100">

                                <td class="py-5 pr-4">
                                    {{ $index + 1 }}
                                </td>

                                <td class="py-5 pr-4 font-semibold">
                                    {{ $category->name }}
                                </td>

                                <td class="py-5 pr-4 text-gray-500">
                                    {{ $category->description ?: '-' }}
                                </td>

                                <td class="py-5 pr-4">
                                    <span class="bg-purple-50 text-purple-700 px-3 py-1 rounded-full">
                                        {{ $category->competitions_count }} lomba
                                    </span>
                                </td>

                                <td class="py-5">
                                    <div class="flex items-center gap-3">

                                        <a href="{{ route('admin.categories.edit', $category->id) }}"
                                           class="text-purple-600 font-semibold hover:text-purple-800">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.categories.destroy', $category->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="text-red-500 font-semibold hover:text-red-700">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="5"
                                    class="text-center py-10 text-gray-400">
                                    Belum ada kategori tersedia.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>

    </main>
</div>

</body>
</html>