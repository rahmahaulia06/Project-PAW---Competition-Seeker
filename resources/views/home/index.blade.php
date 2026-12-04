<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Competition Seeker</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white text-[#1E1B4B] font-sans">

    <!-- NAVBAR -->
    <nav class="w-full h-[68px] bg-white border-b border-[#eee9fa] flex items-center">
        <div class="w-full max-w-[1240px] mx-auto px-6 flex items-center justify-between gap-6">

            <!-- Logo -->
            <a href="/" class="flex items-center gap-2 no-underline whitespace-nowrap text-[19px] font-bold text-[#1E1B4B]">
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="Logo PAW"
                    class="w-[30px] h-[30px] object-contain"
                >
                <span>
                    Competition<span class="text-[#6D28D9]">Seeker</span>
                </span>
            </a>

            <!-- Menu Navigasi -->
            <div class="flex items-center gap-7 h-[38px]">

                <a
                    href="/"
                    class="h-[38px] flex items-center text-sm text-[#6D28D9] border-b-2 border-[#6D28D9] no-underline"
                >
                    Beranda
                </a>

                @if(auth()->check())
                <a href="{{ route('saved.index') }}"
                class="h-[38px] flex items-center text-sm text-[#1E1B4B] hover:text-[#6D28D9] transition no-underline">
                Tersimpan
                </a>
                @endif

                <!-- Dropdown Kategori -->
                <details class="relative h-[38px] flex items-center group">

                    <summary class="flex items-center gap-2 h-[38px] cursor-pointer list-none text-sm text-[#1E1B4B] hover:text-[#6D28D9]">
                        Kategori

                        <span class="w-[7px] h-[7px] border-r-[1.5px] border-b-[1.5px] border-current rotate-45 -mt-1 transition-transform group-open:rotate-[225deg] group-open:mt-1"></span>
                    </summary>

                    <div class="absolute top-[45px] left-[-12px] z-50 w-[190px] p-2 bg-white border border-[#E9DFFF] rounded-xl shadow-lg">

                        <a href="{{ route('competitions.index', ['category' => 'Teknologi']) }}" class="block px-3 py-2.5 rounded-lg text-[13px] text-[#1E1B4B] no-underline hover:bg-[#F5F3FF] hover:text-[#6D28D9]">
                            Teknologi
                        </a>

                        <a href="{{ route('competitions.index', ['category' => 'Bisnis']) }}" class="block px-3 py-2.5 rounded-lg text-[13px] text-[#1E1B4B] no-underline hover:bg-[#F5F3FF] hover:text-[#6D28D9]">
                            Bisnis
                        </a>

                        <a href="{{ route('competitions.index', ['category' => 'Seni & Desain']) }}" class="block px-3 py-2.5 rounded-lg text-[13px] text-[#1E1B4B] no-underline hover:bg-[#F5F3FF] hover:text-[#6D28D9]">
                            Seni & Desain
                        </a>

                        <a href="{{ route('competitions.index', ['category' => 'Olahraga']) }}" class="block px-3 py-2.5 rounded-lg text-[13px] text-[#1E1B4B] no-underline hover:bg-[#F5F3FF] hover:text-[#6D28D9]">
                            Olahraga
                        </a>

                        <a href="{{ route('competitions.index', ['category' => 'Sosial']) }}" class="block px-3 py-2.5 rounded-lg text-[13px] text-[#1E1B4B] no-underline hover:bg-[#F5F3FF] hover:text-[#6D28D9]">
                            Sosial
                        </a>

                        <a href="{{ route('competitions.index', ['category' => 'Akademik']) }}" class="block px-3 py-2.5 rounded-lg text-[13px] text-[#1E1B4B] no-underline hover:bg-[#F5F3FF] hover:text-[#6D28D9]">
                            Akademik
                        </a>
                    </div>
                </details>
            </div>

           <!-- Search Bar -->
            <form action="{{ route('competitions.index') }}"
                method="GET"
                class="w-[210px] h-[38px] border border-[#E9DFFF] rounded-full flex items-center px-3 bg-white">

                <button type="submit" class="text-[15px] text-gray-500">
                    ⌕
                </button>

                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari kompetisi..."
                    class="w-full min-w-0 border-0 outline-none shadow-none text-xs bg-transparent pl-2 focus:ring-0"
                >

            </form>

            <!-- Tombol Login dan Register -->
            <div class="flex items-center gap-[9px] whitespace-nowrap">

            @if(auth()->check())

            <!-- Jika sudah login -->
            <span class="text-[13px] text-[#1E1B4B] font-medium">
                Halo, {{ auth()->user()->name }}
            </span>

            <!-- Tombol Profil -->
            <a href="{{ route('profile.edit') }}"
            class="w-10 h-10 flex items-center justify-center rounded-full
                    bg-[#9333EA] text-white text-sm font-bold
                    no-underline hover:bg-[#7E22CE] transition"
            title="Lihat Profil">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </a>

            <!-- Tombol Keluar -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="no-underline text-[13px] px-5 py-[10px] rounded-full border border-[#1E1B4B] text-[#1E1B4B] hover:bg-[#F5F3FF] transition">
                    Keluar
                </button>
            </form>

            @else

            <!-- Jika belum login -->
            <a
                href="{{ route('login') }}"
                class="no-underline text-[13px] px-5 py-[10px] rounded-full border border-[#1E1B4B] text-[#1E1B4B] hover:bg-[#F5F3FF] transition">
                Masuk
            </a>

            <a
                href="{{ route('register') }}"
                class="no-underline text-[13px] px-5 py-[10px] rounded-full bg-[#6D28D9] text-white hover:bg-[#4C1D95] transition">
                Daftar
            </a>
                @endif
                </div>
            </div>
        </nav>


    <!-- HERO SECTION -->
    <section class="max-w-[1240px] min-h-[480px] mx-auto my-[35px] px-16 py-[55px] rounded-3xl bg-gradient-to-r from-[#F5F3FF] to-[#EDE5FF] flex items-center justify-between gap-9">

        <!-- Hero Content -->
        <div class="flex-1 max-w-[560px]">

            <span class="inline-block text-[#6D28D9] bg-[#E9DDFF] px-4 py-[9px] rounded-full text-[11px] font-bold tracking-widest">
                TEMUKAN PELUANGMU
            </span>

            <h1 class="mt-[22px] mb-[18px] text-[#1E1B4B] text-[46px] leading-[1.2] font-extrabold">
                Find It, Join It,
                <span class="block text-[#6D28D9]">
                    Win It!
                </span>
            </h1>

            <p class="text-[#625F78] text-[15px] leading-[1.8] mb-7">
                Discover various competitions and opportunities
                unlock your potential, showcase your talents,
                and achieve excellence.
            </p>

            <a
                href="{{ route('competitions.index') }}"
                class="inline-flex items-center gap-3.5 px-6 py-3.5 rounded-full bg-[#6D28D9] text-white no-underline text-sm font-bold hover:bg-[#4C1D95] hover:-translate-y-0.5 transition duration-200"
            >
                Jelajahi Kompetisi
                <span>→</span>
            </a>

        </div>

        <!-- Hero Illustration -->
        <div class="flex-1 flex justify-center items-center">

            <img
                src="{{ asset('images/competition-illustration.png') }}"
                alt="Ilustrasi kompetisi"
                class="w-full max-w-[430px] h-[350px] object-contain"
            >

        </div>

    </section>


    <!-- KATEGORI POPULER -->
    <section id="kategori" class="max-w-[1150px] mx-auto px-6 mt-10 mb-11">

        <!-- Judul dan Link -->
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-[22px] font-bold text-[#1E1B4B]">
                Kategori
            </h2>

            <a href="{{ route('competitions.index') }}"
            class="text-[13px] font-medium text-[#6D28D9] no-underline hover:text-[#4C1D95]">
                Lihat semua kategori
                <span class="ml-1">→</span>
            </a>
        </div>

        <!-- Daftar Kategori -->
        <div class="flex flex-wrap items-center gap-3">
            <!-- Semua -->
        <a href="{{ route('competitions.index') }}"
        class="flex items-center gap-3 px-7 py-3 rounded-full bg-[#6D28D9] text-white text-[13px] font-semibold no-underline shadow-lg shadow-purple-200">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <rect x="3" y="3" width="7" height="7" rx="1"/>
                <rect x="14" y="3" width="7" height="7" rx="1"/>
                <rect x="3" y="14" width="7" height="7" rx="1"/>
                <rect x="14" y="14" width="7" height="7" rx="1"/>
            </svg>
            Semua
        </a>

        <!-- Teknologi -->
        <a href="{{ route('competitions.index', ['category' => 'Teknologi']) }}"
        class="flex items-center gap-3 px-6 py-3 rounded-full bg-[#F5F3FF] text-[#1E1B4B] text-[13px] font-medium no-underline hover:bg-[#E9DDFF] transition">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="5" y="5" width="14" height="14" rx="3"/>
                <path d="M9 9h6v6H9zM9 2v3m6-3v3M9 19v3m6-3v3M2 9h3m-3 6h3m14-6h3m-3 6h3"/>
            </svg>
            Teknologi
        </a>

        <!-- Bisnis -->
        <a href="{{ route('competitions.index', ['category' => 'Bisnis']) }}"
        class="flex items-center gap-3 px-6 py-3 rounded-full bg-[#F5F3FF] text-[#1E1B4B] text-[13px] font-medium no-underline hover:bg-[#E9DDFF] transition">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="7" width="18" height="14" rx="2"/>
                <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18m-10 0v2h2v-2"/>
            </svg>
            Bisnis
        </a>

        <!-- Akademik -->
        <a href="{{ route('competitions.index', ['category' => 'Akademik']) }}"
        class="flex items-center gap-3 px-6 py-3 rounded-full bg-[#F5F3FF] text-[#1E1B4B] text-[13px] font-medium no-underline hover:bg-[#E9DDFF] transition">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="m2 10 10-5 10 5-10 5-10-5Z"/>
                <path d="M6 12v5c3 3 9 3 12 0v-5m4-2v7"/>
            </svg>
            Akademik
        </a>

        <!-- Seni & Desain -->
        <a href="{{ route('competitions.index', ['category' => 'Seni & Desain']) }}"
        class="flex items-center gap-3 px-6 py-3 rounded-full bg-[#F5F3FF] text-[#1E1B4B] text-[13px] font-medium no-underline hover:bg-[#E9DDFF] transition">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3a9 9 0 1 0 0 18h1.5a2.5 2.5 0 0 0 1.8-4.2 1.5 1.5 0 0 1 1.1-2.6H19a2 2 0 0 0 2-2A9 9 0 0 0 12 3Z"/>
                <circle cx="7.5" cy="10" r="1"/>
                <circle cx="11" cy="7" r="1"/>
                <circle cx="16" cy="8" r="1"/>
            </svg>
            Seni & Desain
        </a>

        <!-- Olahraga -->
        <a href="{{ route('competitions.index', ['category' => 'Olahraga']) }}"
        class="flex items-center gap-3 px-6 py-3 rounded-full bg-[#F5F3FF] text-[#1E1B4B] text-[13px] font-medium no-underline hover:bg-[#E9DDFF] transition">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M8 21h8m-4-4v4M7 3h10v5a5 5 0 0 1-10 0V3Z"/>
                <path d="M7 5H4v2a4 4 0 0 0 4 4m9-6h3v2a4 4 0 0 1-4 4"/>
            </svg>
            Olahraga
        </a>

        <!-- Sosial -->
        <a href="{{ route('competitions.index', ['category' => 'Sosial']) }}"
        class="flex items-center gap-3 px-6 py-3 rounded-full bg-[#F5F3FF] text-[#1E1B4B] text-[13px] font-medium no-underline hover:bg-[#E9DDFF] transition">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
            Sosial
        </a>
        </div>
        </section>


    <!-- KOMPETISI TERBARU -->
    <section id="kompetisi" class="max-w-[1150px] mx-auto px-6 pt-7 pb-10 border-t border-[#F0ECFA]">

        <!-- Judul Section -->
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-4">
                <span class="w-8 h-[2px] bg-[#6D28D9]"></span>
                <h2 class="text-[22px] font-bold text-[#1E1B4B]">
                    Kompetisi Terbaru
                </h2>
            </div>
        </div>

        <!-- Grid Kompetisi: data diambil langsung dari database -->
        @php
            $latestCompetitions = \App\Models\Competition::with('category')
                ->latest()
                ->take(4)
                ->get();
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @forelse($latestCompetitions as $competition)
                <a href="{{ route('competitions.show', $competition->id) }}"
                class="block no-underline text-inherit group">
                    <article class="h-full overflow-hidden rounded-2xl border border-[#EEE9FA] bg-white hover:shadow-lg hover:-translate-y-1 transition duration-300">
                        
                    <div class="h-36 relative flex items-center justify-center overflow-hidden
                        @if($competition->image)
                            bg-white
                        @elseif($competition->category && $competition->category->name == 'Teknologi')
                            bg-gradient-to-br from-violet-200 to-purple-400
                        @elseif($competition->category && $competition->category->name == 'Bisnis')
                            bg-gradient-to-br from-purple-200 to-fuchsia-300
                        @elseif($competition->category && $competition->category->name == 'Seni & Desain')
                            bg-gradient-to-br from-pink-200 to-purple-300
                        @elseif($competition->category && $competition->category->name == 'Olahraga')
                            bg-gradient-to-br from-blue-200 to-violet-400
                        @elseif($competition->category && $competition->category->name == 'Akademik')
                            bg-gradient-to-br from-indigo-200 to-blue-400
                        @elseif($competition->category && $competition->category->name == 'Sosial')
                            bg-gradient-to-br from-emerald-200 to-teal-400
                        @else
                            bg-gradient-to-br from-purple-200 to-violet-400
                        @endif">

                        @if($competition->image)

                            <img src="{{ asset('storage/' . $competition->image) }}"
                                alt="{{ $competition->title }}"
                                class="w-full h-full object-cover">

                        @else

                            @if($competition->category && $competition->category->name == 'Teknologi')

                                <!-- TEKNOLOGI -->
                                <svg viewBox="0 0 120 100" class="w-16 h-16" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="25" y="20" width="70" height="48" rx="6" fill="#F5F3FF"/>
                                    <rect x="31" y="26" width="58" height="36" rx="3" fill="#4C1D95"/>
                                    <path d="M38 34h28M38 43h18M38 52h32" stroke="#C4B5FD" stroke-width="4" stroke-linecap="round"/>
                                    <path d="M18 74h84l-10 8H28z" fill="#4C1D95"/>
                                </svg>

                            @elseif($competition->category && $competition->category->name == 'Bisnis')

                                <!-- BISNIS -->
                                <svg viewBox="0 0 120 100" class="w-16 h-16" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="25" y="18" width="70" height="40" rx="5" fill="#FDF4FF"/>
                                    <path d="M34 48l15-14 12 9 18-20 12 12" fill="none" stroke="#9333EA" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                                    <circle cx="35" cy="69" r="9" fill="#6B21A8"/>
                                    <circle cx="60" cy="64" r="10" fill="#4C1D95"/>
                                    <circle cx="85" cy="69" r="9" fill="#6B21A8"/>
                                    <path d="M25 88q0-18 10-18t10 18M49 88q0-24 11-24t11 24M75 88q0-18 10-18t10 18" fill="#4C1D95"/>
                                </svg>

                            @elseif($competition->category && $competition->category->name == 'Seni & Desain')

                                <!-- SENI & DESAIN -->
                                <svg viewBox="0 0 120 100" class="w-16 h-16" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="30" y="20" width="60" height="48" rx="12" fill="white"/>
                                    <circle cx="43" cy="42" r="6" fill="#9333EA"/>
                                    <circle cx="63" cy="32" r="6" fill="#EC4899"/>
                                    <circle cx="78" cy="42" r="6" fill="#3B82F6"/>
                                    <circle cx="58" cy="56" r="6" fill="#F59E0B"/>
                                    <path d="M88 24l-16 56M98 30l-16 56" stroke="#4C1D95" stroke-width="5" stroke-linecap="round"/>
                                </svg>

                            @elseif($competition->category && $competition->category->name == 'Olahraga')

                                <!-- OLAHRAGA -->
                                <svg viewBox="0 0 120 100" class="w-16 h-16" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="55" cy="50" r="28" fill="#FDE047"/>
                                    <path d="M30 40q25-20 48 8M35 65q15-28 40-20M52 22q-18 30 9 55" stroke="#7C3AED" stroke-width="4" fill="none" stroke-linecap="round"/>
                                    <path d="M90 20v60M82 20h16M82 80h16M84 40h12M84 60h12" stroke="white" stroke-width="3" opacity=".8"/>
                                </svg>

                            @elseif($competition->category && $competition->category->name == 'Akademik')

                                <!-- AKADEMIK -->
                                <svg viewBox="0 0 120 100" class="w-16 h-16" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M20 40L60 20l40 20-40 20z" fill="#4C1D95"/>
                                    <path d="M35 48v22q25 18 50 0V48" fill="#7C3AED"/>
                                    <path d="M100 40v30" stroke="#FDE68A" stroke-width="4" stroke-linecap="round"/>
                                    <circle cx="100" cy="74" r="5" fill="#FDE68A"/>
                                </svg>

                            @elseif($competition->category && $competition->category->name == 'Sosial')

                                <!-- SOSIAL -->
                                <svg viewBox="0 0 120 100" class="w-16 h-16" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="42" cy="35" r="13" fill="#059669"/>
                                    <circle cx="78" cy="35" r="13" fill="#047857"/>
                                    <path d="M18 75q0-25 24-25t24 25" fill="#059669"/>
                                    <path d="M54 75q0-25 24-25t24 25" fill="#047857"/>
                                    <path d="M48 55l12 10 12-10" stroke="white" stroke-width="5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>

                            @else

                                <!-- DEFAULT -->
                                <svg viewBox="0 0 120 100" class="w-16 h-16" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M35 20h50v20a25 25 0 0 1-20 24v15h15v8H45v-8h15V64A25 25 0 0 1 35 40z" fill="white" opacity=".8"/>
                                </svg>

                            @endif

                        @endif
                    </div>
                        <div class="p-4">

                    @php
                        $categoryName = $competition->category->name ?? 'Umum';

                        $badgeColors = [
                            'Teknologi' => 'bg-blue-100 text-blue-600',
                            'Bisnis' => 'bg-purple-100 text-purple-600',
                            'Akademik' => 'bg-indigo-100 text-indigo-600',
                            'Seni & Desain' => 'bg-pink-100 text-pink-600',
                            'Olahraga' => 'bg-green-100 text-green-600',
                            'Sosial' => 'bg-emerald-100 text-emerald-600',
                            'Public Speaking' => 'bg-orange-100 text-orange-600',
                        ];

                        $badgeColor = $badgeColors[$categoryName] ?? 'bg-gray-100 text-gray-600';
                    @endphp

                    <span class="inline-block px-3 py-1 rounded-full {{ $badgeColor }} text-[11px] font-medium">
                        {{ $categoryName }}
                    </span>

                            <h3 class="mt-3 mb-3 text-[15px] font-bold text-[#1E1B4B] group-hover:text-[#6D28D9] transition min-h-[42px]">
                                {{ $competition->title }}
                            </h3>

                            <div class="space-y-2 text-[12px] text-[#625F78]">
                                <p>▢ &nbsp; {{ \Carbon\Carbon::parse($competition->deadline)->format('d M Y') }}</p>
                                <p class="truncate">⌖ &nbsp; {{ $competition->organizer }}</p>
                            </div>

                            <div class="mt-4 flex items-center justify-between gap-2">
                                @if(\Carbon\Carbon::parse($competition->deadline)->isPast())
                                    <span class="px-3 py-1.5 rounded-full bg-[#F3F4F6] text-[#4B5563] text-[11px] font-medium">
                                        ● Ditutup
                                    </span>
                                @else
                                    <span class="px-3 py-1.5 rounded-full bg-[#DCFCE7] text-[#15803D] text-[11px] font-medium">
                                        ● Pendaftaran Dibuka
                                    </span>
                                @endif

                                <span class="w-9 h-9 shrink-0 rounded-full border border-[#E9DFFF] flex items-center justify-center text-[#6D28D9] group-hover:bg-[#F5F3FF] transition">
                                    →
                                </span>
                            </div>
                        </div>
                    </article>
                </a>
            @empty
                <div class="col-span-full py-12 text-center text-sm text-[#625F78]">
                    Belum ada kompetisi yang tersedia.
                </div>
            @endforelse
        </div>
    </section>
    </body>
    </html>