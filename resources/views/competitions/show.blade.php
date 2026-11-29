<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $competition->title }} - Competition Seeker</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#FAF8FF] text-[#1E1B4B] font-sans">

    <!-- NAVBAR -->
    <nav class="bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}"
                     alt="Competition Seeker"
                     class="w-8 h-8">

                <span class="font-bold text-lg text-[#1E1B4B]">
                    Competition Seeker
                </span>
            </a>

            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}"
                   class="text-gray-600 hover:text-purple-600 transition">
                    Beranda
                </a>

                <a href="{{ route('competitions.index') }}"
                   class="text-purple-600 font-medium">
                    Daftar Lomba
                </a>
            </div>

        </div>
    </nav>


    <!-- CONTENT -->
    <main class="max-w-6xl mx-auto px-6 py-10">

        <!-- BREADCRUMB -->
        <div class="text-sm text-gray-400 mb-6">
            <a href="{{ route('home') }}" class="hover:text-purple-600">
                Beranda
            </a>

            /
            <a href="{{ route('competitions.index') }}"
               class="hover:text-purple-600">
                Daftar Lomba
            </a>

            /
            <span class="text-purple-600">
                Detail
            </span>
        </div>


        <!-- BACK BUTTON -->
        <a href="{{ route('competitions.index') }}"
           class="inline-flex items-center gap-2 text-purple-600
                  hover:text-purple-800 mb-6 transition">

            <span>←</span>
            <span>Kembali ke Daftar Lomba</span>

        </a>


        <!-- DETAIL CARD -->
        <div class="bg-white rounded-3xl border border-purple-100
                    overflow-hidden shadow-sm">

            <div class="grid grid-cols-1 md:grid-cols-2">

                <!-- POSTER -->
                <div class="bg-gradient-to-br from-purple-200
                            via-purple-300 to-violet-400
                            min-h-[300px] md:min-h-[450px]
                            flex items-center justify-center">

                    @if($competition->image)
                        <img src="{{ asset('storage/' . $competition->image) }}"
                             alt="{{ $competition->title }}"
                             class="w-full h-full min-h-[300px] md:min-h-[450px]
                                    object-cover">
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24"
                             fill="white"
                             class="w-24 h-24 opacity-40">

                            <path d="M7 3h10v4a5 5 0 0 1-4 4.9V17h3v2H8v-2h3v-5.1A5 5 0 0 1 7 7V3z"/>
                            <path d="M5 5H3v2a4 4 0 0 0 4 4V9a2 2 0 0 1-2-2V5zM19 5h2v2a4 4 0 0 1-4 4V9a2 2 0 0 0 2-2V5z"/>

                        </svg>
                    @endif

                </div>


                <!-- INFORMATION -->
                <div class="p-8 md:p-10">

                    <!-- CATEGORY -->
                    <span class="inline-block px-4 py-1.5
                                 rounded-full text-xs font-medium
                                 bg-purple-100 text-purple-700 mb-4">

                        {{ $competition->category->name ?? 'Kategori' }}

                    </span>


                    <!-- TITLE -->
                    <h1 class="text-2xl md:text-3xl font-bold
                               text-[#1E1B4B] mb-6">

                        {{ $competition->title }}

                    </h1>


                    <!-- ORGANIZER -->
                    <div class="flex items-start gap-3 mb-4">

                        <span class="text-purple-600">♙</span>

                        <div>
                            <p class="text-sm text-gray-400">
                                Penyelenggara
                            </p>

                            <p class="font-medium text-gray-700">
                                {{ $competition->organizer }}
                            </p>
                        </div>

                    </div>


                    <!-- START DATE -->
                    <div class="flex items-start gap-3 mb-4">

                        <span class="text-purple-600">▢</span>

                        <div>
                            <p class="text-sm text-gray-400">
                                Tanggal Pelaksanaan
                            </p>

                            <p class="font-medium text-gray-700">
                                {{ $competition->start_date
                                    ? \Carbon\Carbon::parse($competition->start_date)->translatedFormat('d F Y')
                                    : '-' }}
                            </p>
                        </div>

                    </div>


                    <!-- DEADLINE -->
                    <div class="flex items-start gap-3 mb-4">

                        <span class="text-purple-600">▢</span>

                        <div>
                            <p class="text-sm text-gray-400">
                                Deadline Pendaftaran
                            </p>

                            <p class="font-medium text-gray-700">
                                {{ $competition->deadline
                                    ? \Carbon\Carbon::parse($competition->deadline)->translatedFormat('d F Y')
                                    : '-' }}
                            </p>
                        </div>

                    </div>


                    <!-- PRIZE -->
                    <div class="flex items-start gap-3 mb-6">

                        <span class="text-purple-600">✦</span>

                        <div>
                            <p class="text-sm text-gray-400">
                                Hadiah
                            </p>

                            <p class="font-medium text-gray-700">
                                {{ $competition->prize ?: 'Informasi hadiah belum tersedia' }}
                            </p>
                        </div>

                    </div>

                    <!-- SAVE COMPETITION BUTTON -->
                    @if(auth()->check())

                        <form action="{{ route('competitions.save', $competition->id) }}"
                            method="POST"
                            class="mb-4">

                            @csrf

                            <button type="submit"
                                    class="inline-flex items-center justify-center
                                        w-full md:w-auto px-6 py-3 rounded-full
                                        border border-purple-200 text-purple-600
                                        font-semibold hover:bg-purple-50 transition">

                                ♡ Simpan Kompetisi

                            </button>

                        </form>

                    @else

                        <a href="{{ route('login') }}"
                        class="inline-flex items-center justify-center
                                w-full md:w-auto px-6 py-3 rounded-full
                                border border-purple-200 text-purple-600
                                font-semibold hover:bg-purple-50 transition mb-4">

                            ♡ Login untuk Menyimpan

                        </a>

                    @endif

                    <!-- REGISTRATION BUTTON -->
                    @if($competition->registration_link)

                        <a href="{{ $competition->registration_link }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center justify-center
                                  w-full md:w-auto
                                  px-6 py-3 rounded-full
                                  bg-purple-600 text-white font-semibold
                                  hover:bg-purple-700 transition">

                            Daftar Kompetisi →
                        </a>

                    @else

                        <button disabled
                                class="px-6 py-3 rounded-full
                                       bg-gray-200 text-gray-500
                                       font-semibold cursor-not-allowed">

                            Link Pendaftaran Belum Tersedia

                        </button>

                    @endif

                </div>

            </div>

        </div>


        <!-- DESCRIPTION -->
        <section class="bg-white border border-purple-100
                        rounded-3xl p-8 md:p-10 mt-8">

            <h2 class="text-xl font-bold text-[#1E1B4B] mb-4">
                Deskripsi Kompetisi
            </h2>

            <div class="text-gray-600 leading-relaxed whitespace-pre-line">
                {{ $competition->description ?: 'Deskripsi kompetisi belum tersedia.' }}
            </div>

        </section>


        <!-- REQUIREMENTS -->
        <section class="bg-white border border-purple-100
                        rounded-3xl p-8 md:p-10 mt-8">

            <h2 class="text-xl font-bold text-[#1E1B4B] mb-4">
                Persyaratan
            </h2>

            <div class="text-gray-600 leading-relaxed whitespace-pre-line">
                {{ $competition->requirements ?: 'Persyaratan kompetisi belum tersedia.' }}
            </div>

        </section>

    </main>


    <!-- FOOTER -->
    <footer class="text-center text-sm text-gray-400 py-8">
        © {{ date('Y') }} Competition Seeker
    </footer>

</body>
</html>