<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Competition Seeker</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F7F6FC] text-[#252044]">

<div class="min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="w-64 min-h-screen bg-[#211B4B] text-white flex flex-col px-5 py-7">
   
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

        <p class="text-xs text-purple-300 uppercase tracking-wider mb-4">
            Menu Utama
        </p>

        <nav class="space-y-2">

            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl bg-[#7135D8] text-white font-semibold">
                <span>▦</span>
                Dashboard
            </a>

            <a href="{{ route('competitions.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-purple-100 hover:bg-[#352B69] transition">
                <span>♧</span>
                Lihat Website
            </a>

        </nav>

        <p class="text-xs text-purple-300 uppercase tracking-wider mt-9 mb-4">
            Pengelolaan
        </p>

        <nav class="space-y-2">
            <a href="{{ route('competitions.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-purple-100 hover:bg-[#352B69] transition">
                <span>▤</span>
                Kelola Lomba
            </a>

            <a href="{{ route('admin.categories.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl text-purple-100 hover:bg-[#352B69] transition">
            <span>◇</span>
            Kategori
            </a>

        </nav>

        <div class="mt-auto pt-10">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-purple-100 hover:bg-[#352B69] transition">
                    <span>↪</span>
                    Keluar
                </button>
            </form>
        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="flex-1 min-w-0 p-6 md:p-9">

        <!-- HEADER -->
        <div class="flex flex-wrap justify-between items-center gap-4 mb-9">

            <div>
                <h2 class="text-2xl font-bold">
                    Dashboard Admin
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Kelola informasi kompetisi di Competition Seeker.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-purple-100 text-purple-700 flex items-center justify-center font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div>
                    <p class="text-sm font-semibold">
                        {{ auth()->user()->name }}
                    </p>
                    <p class="text-xs text-gray-400">Administrator</p>
                </div>
            </div>

        </div>


        <!-- STATISTIC CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 mb-8">

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <p class="text-sm text-gray-500">Total Kompetisi</p>
                <h3 class="text-3xl font-bold mt-3">
                    {{ $totalCompetitions }}
                </h3>
                <p class="text-xs text-gray-400 mt-2">
                    Kompetisi terdaftar
                </p>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <p class="text-sm text-gray-500">Total Kategori</p>
                <h3 class="text-3xl font-bold mt-3">
                    {{ $totalCategories }}
                </h3>
                <p class="text-xs text-gray-400 mt-2">
                    Kategori tersedia
                </p>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <p class="text-sm text-gray-500">Total Pengguna</p>
                <h3 class="text-3xl font-bold mt-3">
                    {{ $totalUsers }}
                </h3>
                <p class="text-xs text-gray-400 mt-2">
                    Pengguna terdaftar
                </p>
            </div>

        </div>


        <!-- COMPETITION MANAGEMENT -->
        <section class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

            <div class="flex flex-wrap justify-between items-center gap-4 mb-7">

                <div>
                    <h3 class="font-bold text-lg">
                        Pengelolaan Kompetisi
                    </h3>
                    <p class="text-sm text-gray-400 mt-1">
                        Daftar kompetisi yang tersedia di website.
                    </p>
                </div>

                <a href="{{ route('admin.competitions.create') }}"
                   class="bg-[#7135D8] hover:bg-[#5B27B5] text-white text-sm font-semibold px-5 py-3 rounded-full transition">
                    + Tambah Lomba
                </a>

            </div>


            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead>
                        <tr class="text-gray-400 border-b border-gray-100">
                            <th class="py-4 pr-4">Nama Kompetisi</th>
                            <th class="py-4 pr-4">Kategori</th>
                            <th class="py-4 pr-4">Penyelenggara</th>
                            <th class="py-4 pr-4">Deadline</th>
                            <th class="py-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($latestCompetitions as $competition)

                            <tr class="border-b border-gray-100 last:border-0">

                                <td class="py-5 pr-4 font-semibold text-[#29234D]">
                                    {{ $competition->title }}
                                </td>

                                <td class="py-5 pr-4">
                                    <span class="px-3 py-1 rounded-full bg-purple-50 text-purple-700 text-xs">
                                        {{ $competition->category->name ?? '-' }}
                                    </span>
                                </td>

                                <td class="py-5 pr-4 text-gray-500">
                                    {{ $competition->organizer }}
                                </td>

                                <td class="py-5 pr-4 text-gray-500">
                                    {{ $competition->deadline }}
                                </td>
                              
            <td class="py-5">
                <div class="flex items-center gap-3">
                    
                    <a href="{{ route('competitions.show', $competition->id) }}"
                    class="text-blue-600 hover:text-blue-800 font-semibold">
                        Detail
                    </a>

                    <a href="{{ route('admin.competitions.edit', $competition->id) }}"
                    class="text-purple-600 hover:text-purple-800 font-semibold">
                        Edit
                    </a>

                    <form action="{{ route('admin.competitions.destroy', $competition->id) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus kompetisi ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="text-red-500 hover:text-red-700 font-semibold">
                            Hapus
                        </button>
                    </form>

                </div>
            </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="py-12 text-center text-gray-400">
                                    Belum ada kompetisi yang ditambahkan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-5 text-xs text-gray-400">
                Menampilkan maksimal 5 kompetisi terbaru.
            </div>

        </section>

    </main>

</div>

</body>
</html>
