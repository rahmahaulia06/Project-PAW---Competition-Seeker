<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kompetisi Tersimpan - Competition Seeker</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#FAF8FF] text-[#1E1B4B] font-sans">

    <!-- NAVBAR -->
    <nav class="bg-white border-b border-gray-100 px-8 py-5">
        <div class="max-w-7xl mx-auto flex items-center justify-between">

            <a href="{{ route('home') }}"
               class="flex items-center gap-3 font-bold text-lg">
                <img src="{{ asset('images/logo.png') }}"
                     class="w-8 h-8 object-contain"
                     alt="Logo">
                Competition Seeker
            </a>

            <div class="flex items-center gap-6 text-sm">
                <a href="{{ route('home') }}"
                   class="text-gray-500 hover:text-purple-600">
                    Beranda
                </a>

                <a href="{{ route('competitions.index') }}"
                   class="text-gray-500 hover:text-purple-600">
                    Daftar Lomba
                </a>

                <a href="{{ route('saved.index') }}"
                   class="text-purple-600 font-semibold">
                    Tersimpan
                </a>
            </div>

        </div>
    </nav>


    <!-- CONTENT -->
    <main class="max-w-7xl mx-auto px-8 py-10">

        <!-- BREADCRUMB -->
        <div class="text-sm text-gray-400 mb-4">
            <a href="{{ route('home') }}"
               class="hover:text-purple-600">
                Beranda
            </a>
            /
            <span class="text-purple-600">Tersimpan</span>
        </div>


        <!-- HEADER -->
        <div class="mb-8">

            <h1 class="text-3xl font-bold mb-3">
                Kompetisi Tersimpan
            </h1>

            <p class="text-gray-500">
                Kumpulan kompetisi yang kamu simpan untuk diikuti nanti.
            </p>

        </div>


        <!-- SUCCESS MESSAGE -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-xl">
                {{ session('success') }}
            </div>
        @endif


        <!-- SAVED COMPETITIONS -->
        @if($savedCompetitions->count() > 0)

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                @foreach($savedCompetitions as $saved)

                    @php
                        $competition = $saved->competition;
                    @endphp

                    @if($competition)

                        <div class="bg-white border border-purple-100
                                    rounded-2xl overflow-hidden
                                    hover:shadow-md transition">

                            <!-- POSTER -->
                            <div class="h-48 relative overflow-hidden">

                                @if($competition->image)

                                    <img src="{{ asset('storage/' . $competition->image) }}"
                                         alt="{{ $competition->title }}"
                                         class="w-full h-full object-cover">

                                @else

                                    <div class="h-full w-full bg-gradient-to-br
                                                from-purple-200 via-purple-300
                                                to-violet-400 flex items-center
                                                justify-center">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             viewBox="0 0 24 24"
                                             fill="white"
                                             class="w-16 h-16 opacity-40">

                                            <path d="M7 3h10v4a5 5 0 0 1-4 4.9V17h3v2H8v-2h3v-5.1A5 5 0 0 1 7 7V3z"/>
                                            <path d="M5 5H3v2a4 4 0 0 0 4 4V9a2 2 0 0 1-2-2V5zM19 5h2v2a4 4 0 0 1-4 4V9a2 2 0 0 0 2-2V5z"/>

                                        </svg>

                                    </div>

                                @endif

                            </div>


                            <!-- CARD CONTENT -->
                            <div class="p-5">

                                <!-- CATEGORY -->
                                <span class="inline-block px-3 py-1
                                             rounded-full text-xs
                                             bg-purple-100 text-purple-700
                                             mb-3">

                                    {{ $competition->category->name ?? 'Umum' }}

                                </span>


                                <!-- TITLE -->
                                <h2 class="font-semibold text-lg mb-4
                                           line-clamp-2">

                                    {{ $competition->title }}

                                </h2>


                                <!-- DATE -->
                                <div class="text-sm text-gray-500 mb-3">

                                    <p class="mb-2">
                                        <span class="mr-2">□</span>
                                        {{ \Carbon\Carbon::parse($competition->deadline)->format('d M Y') }}
                                    </p>

                                    <p>
                                        <span class="mr-2">♙</span>
                                        {{ $competition->organizer }}
                                    </p>

                                </div>


                                <!-- ACTIONS -->
                                <div class="flex items-center justify-between
                                            gap-3 mt-5">

                                    <a href="{{ route('competitions.show', $competition->id) }}"
                                       class="text-purple-600 font-medium
                                              text-sm hover:text-purple-800">

                                        Lihat Detail →

                                    </a>


                                    <form action="{{ route('saved.destroy', $saved->id) }}"
                                          method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="border border-gray-200
                                                       rounded-xl px-3 py-2
                                                       text-sm hover:bg-red-50
                                                       hover:text-red-600
                                                       transition">

                                            ♡ Hapus

                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>

                    @endif

                @endforeach

            </div>


        @else

            <!-- EMPTY STATE -->
            <div class="bg-white border border-purple-100
                        rounded-2xl p-12 text-center">

                <div class="text-5xl mb-5">
                    ♡
                </div>

                <h2 class="text-xl font-semibold mb-3">
                    Belum ada kompetisi tersimpan
                </h2>

                <p class="text-gray-500 mb-6">
                    Simpan kompetisi yang menarik agar mudah
                    ditemukan kembali di sini.
                </p>

                <a href="{{ route('competitions.index') }}"
                   class="inline-block bg-purple-600 text-white
                          px-6 py-3 rounded-full
                          hover:bg-purple-700 transition">

                    Jelajahi Kompetisi →

                </a>

            </div>

        @endif

    </main>

</body>
</html>