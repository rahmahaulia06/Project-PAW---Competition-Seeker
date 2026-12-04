
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Lomba - Competition Seeker</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#FAF9FF] text-[#1E1B4B] font-sans">

    <!-- NAVBAR -->
    <nav class="bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <img src="{{ asset('images/logo.png') }}"
                     class="h-8"
                     alt="Logo">

                <span class="font-bold text-sm">
                    Competition Seeker
                </span>
            </a>

            <!-- MENU NAVIGASI -->
            <div class="hidden md:flex items-center gap-7 text-sm">

                <a href="{{ route('home') }}"
                   class="text-gray-500 hover:text-purple-700 transition">
                    Beranda
                </a>

                <a href="{{ route('competitions.index') }}"
                   class="text-purple-700 border-b-2 border-purple-600 pb-1">
                    Daftar Lomba
                </a>

                <a href="#kategori"
                   class="text-gray-500 hover:text-purple-700 transition">
                    Kategori
                </a>

                @auth
                    <a href="{{ route('saved.index') }}"
                       class="text-gray-500 hover:text-purple-700 transition">
                        Tersimpan
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="text-gray-500 hover:text-purple-700 transition">
                        Tersimpan
                    </a>
                @endauth

            </div>

            <!-- AKSI DI SISI KANAN NAVBAR -->
            <div class="flex items-center gap-3">

                @auth
                    <!-- Jika pengguna sudah login -->
                    <!-- Avatar menuju halaman profil -->
                    <a href="{{ route('profile.edit') }}"
                       class="w-10 h-10 rounded-full bg-purple-600 text-white
                              flex items-center justify-center
                              text-xs font-bold hover:bg-purple-700 transition"
                       title="Lihat Profil"
                       aria-label="Buka profil {{ auth()->user()->name }}">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </a>
                @else
                    <!-- Jika pengguna belum login -->
                    <a href="{{ route('login') }}"
                       class="px-5 py-2 rounded-full border border-[#211B4B]
                              text-[#211B4B] text-sm hover:bg-purple-50 transition">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}"
                       class="px-5 py-2 rounded-full bg-purple-600 text-white
                              text-sm hover:bg-purple-700 transition">
                        Daftar
                    </a>
                @endauth

            </div>

        </div>
    </nav>


    <!-- MAIN CONTENT -->
    <main class="max-w-7xl mx-auto px-6 py-8">

        <!-- BREADCRUMB -->
        <div class="text-xs text-gray-400 mb-3">

            <a href="{{ route('home') }}"
               class="hover:text-purple-600 transition">
                Beranda
            </a>

            / <span class="text-purple-700">Daftar Lomba</span>

        </div>


        <!-- HEADER -->
        <div class="mb-6">

            <h1 class="text-3xl font-bold mb-2">
                Daftar Lomba
            </h1>

            <p class="text-sm text-gray-500">
                Temukan kompetisi terbaru dari berbagai bidang dan penyelenggara.
            </p>

        </div>


        <!-- CATEGORY FILTER -->
        <section id="kategori" class="mb-6">

            <div class="flex flex-wrap gap-2">

                <!-- SEMUA -->
                <a href="{{ route('competitions.index', ['search' => request('search')]) }}"
                   class="px-4 py-2 rounded-full text-xs font-medium border transition
                   {{ request('category') == ''
                        ? 'bg-purple-600 border-purple-600 text-white'
                        : 'bg-white border-gray-200 text-gray-600 hover:border-purple-300' }}">

                    Semua

                </a>


                <!-- CATEGORY -->
                @foreach($categories as $category)

                    <a href="{{ route('competitions.index', [
                            'category' => $category->name,
                            'search' => request('search')
                        ]) }}"
                       class="px-4 py-2 rounded-full text-xs font-medium border transition
                       {{ request('category') == $category->name
                            ? 'bg-purple-600 border-purple-600 text-white'
                            : 'bg-white border-gray-200 text-gray-600 hover:border-purple-300' }}">

                        {{ $category->name }}

                    </a>

                @endforeach

            </div>

        </section>


        <!-- SEARCH -->
        <div class="flex flex-col md:flex-row
                    md:items-center md:justify-between
                    gap-4 mb-6">

            <form action="{{ route('competitions.index') }}"
                  method="GET"
                  class="flex flex-1 gap-3">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama kompetisi..."
                    class="flex-1 bg-white border border-gray-200
                           rounded-xl px-4 py-3 text-sm
                           focus:outline-none focus:ring-2
                           focus:ring-purple-100 focus:border-purple-400
                           transition">

                @if(request('category'))

                    <input type="hidden"
                           name="category"
                           value="{{ request('category') }}">

                @endif

                <button type="submit"
                        class="bg-purple-600 text-white px-6 py-3
                               rounded-xl text-sm font-medium
                               hover:bg-purple-700 transition">

                    Cari

                </button>

            </form>


            <!-- TOTAL -->
            <div class="text-xs text-gray-500 whitespace-nowrap">

                Menampilkan {{ $competitions->count() }}
                dari {{ $competitions->total() }} lomba

            </div>
        </div>

        <!-- COMPETITION GRID -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

            @forelse($competitions as $competition)

                <!-- CARD -->
                <div
                    onclick="window.location='{{ route('competitions.show', $competition->id) }}'"
                    role="link"
                    tabindex="0"
                    onkeydown="if(event.key === 'Enter') window.location='{{ route('competitions.show', $competition->id) }}'"
                    class="group bg-white border border-purple-100
                    rounded-2xl overflow-hidden cursor-pointer
                    hover:shadow-xl hover:-translate-y-1
                    transition-all duration-300">


                    <!-- POSTER -->
                    <div class="h-36 relative overflow-hidden">

                        @if($competition->image)

                            <img src="{{ asset('storage/' . $competition->image) }}"
                                 alt="{{ $competition->title }}"
                                 class="w-full h-full object-cover">

                        @else

                            <div class="w-full h-full flex items-center justify-center

                                @if($competition->category->name == 'Teknologi')
                                    bg-gradient-to-br from-violet-200 to-purple-400
                                @elseif($competition->category->name == 'Bisnis')
                                    bg-gradient-to-br from-purple-200 to-fuchsia-300
                                @elseif($competition->category->name == 'Seni & Desain')
                                    bg-gradient-to-br from-pink-200 to-purple-300
                                @elseif($competition->category->name == 'Olahraga')
                                    bg-gradient-to-br from-blue-200 to-violet-400
                                @elseif($competition->category->name == 'Akademik')
                                    bg-gradient-to-br from-indigo-200 to-blue-400
                                @elseif($competition->category->name == 'Sosial')
                                    bg-gradient-to-br from-emerald-200 to-teal-400
                                @else
                                    bg-gradient-to-br from-purple-200 to-violet-400
                                @endif
                            ">


                                <!-- TEKNOLOGI -->
                                @if($competition->category->name == 'Teknologi')

                                    <svg viewBox="0 0 120 100"
                                         class="w-16 h-16"
                                         xmlns="http://www.w3.org/2000/svg">

                                        <rect x="25" y="20" width="70" height="48"
                                              rx="6" fill="#F5F3FF"/>

                                        <rect x="31" y="26" width="58" height="36"
                                              rx="3" fill="#4C1D95"/>

                                        <path d="M38 34h28M38 43h18M38 52h32"
                                              stroke="#C4B5FD"
                                              stroke-width="4"
                                              stroke-linecap="round"/>

                                        <path d="M18 74h84l-10 8H28z"
                                              fill="#4C1D95"/>

                                    </svg>


                                <!-- BISNIS -->
                                @elseif($competition->category->name == 'Bisnis')

                                    <svg viewBox="0 0 120 100"
                                         class="w-16 h-16"
                                         xmlns="http://www.w3.org/2000/svg">

                                        <rect x="25" y="18" width="70" height="40"
                                              rx="5" fill="#FDF4FF"/>

                                        <path d="M34 48l15-14 12 9 18-20 12 12"
                                              fill="none"
                                              stroke="#9333EA"
                                              stroke-width="4"
                                              stroke-linecap="round"
                                              stroke-linejoin="round"/>

                                        <circle cx="35" cy="69" r="9"
                                                fill="#6B21A8"/>

                                        <circle cx="60" cy="64" r="10"
                                                fill="#4C1D95"/>

                                        <circle cx="85" cy="69" r="9"
                                                fill="#6B21A8"/>

                                        <path d="M25 88q0-18 10-18t10 18M49 88q0-24 11-24t11 24M75 88q0-18 10-18t10 18"
                                              fill="#4C1D95"/>

                                    </svg>


                                <!-- SENI & DESAIN -->
                                @elseif($competition->category->name == 'Seni & Desain')

                                    <svg viewBox="0 0 120 100"
                                         class="w-16 h-16"
                                         xmlns="http://www.w3.org/2000/svg">

                                        <rect x="30" y="20" width="60" height="48"
                                              rx="12" fill="white"/>

                                        <circle cx="43" cy="42" r="6"
                                                fill="#9333EA"/>

                                        <circle cx="63" cy="32" r="6"
                                                fill="#EC4899"/>

                                        <circle cx="78" cy="42" r="6"
                                                fill="#3B82F6"/>

                                        <circle cx="58" cy="56" r="6"
                                                fill="#F59E0B"/>

                                        <path d="M88 24l-16 56M98 30l-16 56"
                                              stroke="#4C1D95"
                                              stroke-width="5"
                                              stroke-linecap="round"/>

                                    </svg>


                                <!-- OLAHRAGA -->
                                @elseif($competition->category->name == 'Olahraga')

                                    <svg viewBox="0 0 120 100"
                                         class="w-16 h-16"
                                         xmlns="http://www.w3.org/2000/svg">

                                        <circle cx="55" cy="50" r="28"
                                                fill="#FDE047"/>

                                        <path d="M30 40q25-20 48 8M35 65q15-28 40-20M52 22q-18 30 9 55"
                                              stroke="#7C3AED"
                                              stroke-width="4"
                                              fill="none"
                                              stroke-linecap="round"/>

                                        <path d="M90 20v60M82 20h16M82 80h16M84 40h12M84 60h12"
                                              stroke="white"
                                              stroke-width="3"
                                              opacity=".8"/>

                                    </svg>


                                <!-- AKADEMIK -->
                                @elseif($competition->category->name == 'Akademik')

                                    <svg viewBox="0 0 120 100"
                                         class="w-16 h-16"
                                         xmlns="http://www.w3.org/2000/svg">

                                        <path d="M20 40L60 20l40 20-40 20z"
                                              fill="#4C1D95"/>

                                        <path d="M35 48v22q25 18 50 0V48"
                                              fill="#7C3AED"/>

                                        <path d="M100 40v30"
                                              stroke="#FDE68A"
                                              stroke-width="4"
                                              stroke-linecap="round"/>

                                        <circle cx="100" cy="74" r="5"
                                                fill="#FDE68A"/>

                                    </svg>


                                <!-- SOSIAL -->
                                @elseif($competition->category->name == 'Sosial')

                                    <svg viewBox="0 0 120 100"
                                         class="w-16 h-16"
                                         xmlns="http://www.w3.org/2000/svg">

                                        <circle cx="42" cy="35" r="13"
                                                fill="#059669"/>

                                        <circle cx="78" cy="35" r="13"
                                                fill="#047857"/>

                                        <path d="M18 75q0-25 24-25t24 25"
                                              fill="#059669"/>

                                        <path d="M54 75q0-25 24-25t24 25"
                                              fill="#047857"/>

                                        <path d="M48 55l12 10 12-10"
                                              stroke="white"
                                              stroke-width="5"
                                              fill="none"
                                              stroke-linecap="round"
                                              stroke-linejoin="round"/>

                                    </svg>


                                <!-- DEFAULT -->
                                @else

                                    <svg viewBox="0 0 120 100"
                                         class="w-16 h-16"
                                         xmlns="http://www.w3.org/2000/svg">

                                        <path d="M35 20h50v20a25 25 0 0 1-20 24v15h15v8H45v-8h15V64A25 25 0 0 1 35 40z"
                                              fill="white"
                                              opacity=".8"/>

                                    </svg>

                                @endif

                            </div>

                        @endif

                    </div>


                    <!-- CARD CONTENT -->
                    <div class="p-3">


                        <!-- CATEGORY BADGE -->
                        <div class="mb-2">

                            @if($competition->category->name == 'Teknologi')

                                <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-medium bg-blue-100 text-blue-600">
                                    Teknologi
                                </span>

                            @elseif($competition->category->name == 'Bisnis')

                                <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-medium bg-purple-100 text-purple-600">
                                    Bisnis
                                </span>

                            @elseif($competition->category->name == 'Seni & Desain')

                                <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-medium bg-pink-100 text-pink-600">
                                    Seni & Desain
                                </span>

                            @elseif($competition->category->name == 'Olahraga')

                                <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-medium bg-green-100 text-green-600">
                                    Olahraga
                                </span>

                            @elseif($competition->category->name == 'Akademik')

                                <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-medium bg-indigo-100 text-indigo-600">
                                    Akademik
                                </span>

                            @elseif($competition->category->name == 'Sosial')

                                <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-medium bg-emerald-100 text-emerald-600">
                                    Sosial
                                </span>

                            @else

                                <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-medium bg-gray-100 text-gray-600">
                                    {{ $competition->category->name }}
                                </span>

                            @endif

                        </div>


                        <!-- TITLE -->
                        <h3 class="font-semibold text-sm leading-relaxed mb-3 min-h-[40px]
                        text-[#1E1B4B] group-hover:text-purple-700 transition">
                        {{ $competition->title }}
                        </h3>

                        <!-- DEADLINE -->
                        <div class="flex items-center gap-2 text-xs text-gray-500 mb-2">

                            <span>▢</span>

                            <span>
                                {{ \Carbon\Carbon::parse($competition->deadline)->format('d M Y') }}
                            </span>

                        </div>


                        <!-- ORGANIZER -->
                        <div class="flex items-center gap-2 text-xs text-gray-500 mb-3">

                            <span>♙</span>

                            <span class="truncate">
                                {{ $competition->organizer }}
                            </span>

                        </div>


                        <!-- STATUS & BUTTON -->
                        <div class="flex items-center justify-between gap-2">

                            @if(\Carbon\Carbon::parse($competition->deadline)->isPast())

                                <span class="bg-gray-100 text-gray-600 px-2.5 py-1.5 rounded-full text-[10px] font-medium">

                                    ● Ditutup

                                </span>

                            @else

                                <span class="bg-green-100 text-green-700 px-2.5 py-1.5 rounded-full text-[10px] font-medium">

                                    ● Pendaftaran Dibuka

                                </span>

                            @endif

                            <!-- BUTTON -->
                            <span class="w-9 h-9 rounded-full border border-purple-100
                            flex items-center justify-center
                            text-purple-600 group-hover:bg-purple-50
                            transition shrink-0">
                            <span class="text-lg">→</span>

                        </span>

                        </div>

                    </div>

                </div>


            @empty

                <!-- EMPTY STATE -->
                <div class="col-span-full bg-white border border-gray-100 rounded-2xl py-16 text-center">

                    <h3 class="font-semibold mb-2">
                        Belum ada kompetisi
                    </h3>

                    <p class="text-sm text-gray-500">
                        Kompetisi yang tersedia akan ditampilkan di sini.
                    </p>

                </div>

            @endforelse

        </div>


        <!-- PAGINATION -->
        <div class="mt-10">

            {{ $competitions->links() }}

        </div>

    </main>

</body>
</html>
