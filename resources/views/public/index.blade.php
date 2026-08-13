<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#00b14f">

    <title>Perpustakaan Digital</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            background: #f6f8f7;
        }

        .hero-gradient {
            background: linear-gradient(135deg, #00b14f 0%, #008f40 100%);
        }

        .glass {
            background: rgba(255, 255, 255, .88);
            backdrop-filter: blur(14px);
        }

        .book-card {
            transition: all .25s ease;
        }

        .book-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 40px rgba(15, 23, 42, .10);
        }

        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        .scrollbar-hide {
            scrollbar-width: none;
        }
    </style>
</head>

<body class="text-slate-900 font-sans antialiased">

    <!-- TOP NAVBAR -->
    <header class="sticky top-0 z-40 glass border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="h-16 flex items-center justify-between">

                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl hero-gradient
                                flex items-center justify-center
                                shadow-lg shadow-emerald-500/20">
                        <i data-lucide="library"
                           class="w-5 h-5 text-white stroke-[2.5]"></i>
                    </div>

                    <div>
                        <h1 class="font-black text-sm sm:text-base">
                            Perpustakaan Digital
                        </h1>

                        <p class="text-[10px] sm:text-xs text-slate-500 font-semibold">
                            Pusat Informasi & Koleksi Buku
                        </p>
                    </div>
                </div>

                <button onclick="openModal()"
                        class="hidden sm:flex items-center gap-2
                               bg-slate-900 text-white
                               px-4 py-2.5 rounded-xl
                               text-xs font-bold hover:bg-slate-800 transition">
                    <i data-lucide="info" class="w-4 h-4"></i>
                    Informasi
                </button>

                <button onclick="openModal()"
                        class="sm:hidden w-10 h-10 rounded-xl
                               bg-slate-100 flex items-center justify-center">
                    <i data-lucide="info" class="w-5 h-5"></i>
                </button>

            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-10">

        <!-- HERO -->
        <section class="hero-gradient rounded-3xl overflow-hidden
                        shadow-xl shadow-emerald-900/10">

            <div class="relative px-6 py-8 sm:px-10 sm:py-12">

                <div class="absolute -right-10 -top-10 w-40 h-40
                            rounded-full bg-white/10"></div>

                <div class="absolute right-10 bottom-[-50px] w-32 h-32
                            rounded-full bg-white/10"></div>

                <div class="relative max-w-2xl">

                    <span class="inline-flex items-center gap-2
                                 bg-white/15 text-white
                                 px-3 py-1.5 rounded-full
                                 text-[10px] font-bold mb-4">
                        <span class="w-2 h-2 bg-emerald-200 rounded-full"></span>
                        PERPUSTAKAAN ONLINE
                    </span>

                    <h2 class="text-3xl sm:text-4xl md:text-5xl
                               font-black text-white leading-tight">
                        Temukan Buku.
                        <br>
                        Temukan Pengetahuan.
                    </h2>

                    <p class="text-sm sm:text-base text-emerald-50
                              font-medium mt-4 max-w-xl leading-relaxed">
                        Jelajahi koleksi buku perpustakaan secara mudah,
                        cepat, dan nyaman dalam satu platform digital.
                    </p>

                    <div class="mt-7 flex flex-wrap gap-3">

                        <a href="#koleksi"
                           class="inline-flex items-center gap-2
                                  bg-white text-emerald-700
                                  px-5 py-3 rounded-xl
                                  font-black text-sm
                                  hover:bg-emerald-50 transition">
                            <i data-lucide="book-open" class="w-4 h-4"></i>
                            Jelajahi Koleksi
                        </a>

                        <button onclick="focusSearch()"
                                class="inline-flex items-center gap-2
                                       bg-emerald-700/40 text-white
                                       border border-white/20
                                       px-5 py-3 rounded-xl
                                       font-bold text-sm">
                            <i data-lucide="search" class="w-4 h-4"></i>
                            Cari Buku
                        </button>

                    </div>
                </div>
            </div>
        </section>

        <!-- STATISTICS -->
        <section class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4 mt-5">

            <div class="bg-white rounded-2xl p-4 border border-slate-200">
                <div class="flex items-center gap-2 text-emerald-600">
                    <i data-lucide="book-copy" class="w-5 h-5"></i>
                    <span class="text-xs font-bold">Koleksi</span>
                </div>

                <p class="text-2xl font-black mt-2">
                    {{ $links->total() }}
                </p>

                <p class="text-[10px] text-slate-400 font-semibold">
                    Total buku
                </p>
            </div>

            <div class="bg-white rounded-2xl p-4 border border-slate-200">
                <div class="flex items-center gap-2 text-blue-600">
                    <i data-lucide="library-big" class="w-5 h-5"></i>
                    <span class="text-xs font-bold">Kategori</span>
                </div>

                <p class="text-2xl font-black mt-2">
                    {{ $links->total() > 0 ? '01' : '00' }}
                </p>

                <p class="text-[10px] text-slate-400 font-semibold">
                    Koleksi aktif
                </p>
            </div>

            <div class="bg-white rounded-2xl p-4 border border-slate-200">
                <div class="flex items-center gap-2 text-amber-500">
                    <i data-lucide="clock-3" class="w-5 h-5"></i>
                    <span class="text-xs font-bold">Jam</span>
                </div>

                <p class="text-lg font-black mt-2">
                    08:00–16:00
                </p>

                <p class="text-[10px] text-slate-400 font-semibold">
                    Senin - Jumat
                </p>
            </div>

            <div class="bg-white rounded-2xl p-4 border border-slate-200">
                <div class="flex items-center gap-2 text-purple-600">
                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                    <span class="text-xs font-bold">Layanan</span>
                </div>

                <p class="text-lg font-black mt-2">
                    Online
                </p>

                <p class="text-[10px] text-slate-400 font-semibold">
                    24 jam
                </p>
            </div>

        </section>

        <!-- COLLECTION HEADER -->
        <section id="koleksi" class="mt-10">

            <div class="flex flex-col sm:flex-row
                        sm:items-end justify-between gap-4">

                <div>
                    <span class="text-xs font-black text-emerald-600
                                 uppercase tracking-widest">
                        Library Collection
                    </span>

                    <h2 class="text-2xl sm:text-3xl font-black mt-1">
                        Koleksi Buku
                    </h2>

                    <p class="text-sm text-slate-500 font-medium mt-1">
                        Pilih buku yang ingin kamu baca.
                    </p>
                </div>

                <span class="text-xs font-bold text-slate-500">
                    {{ $links->total() }} koleksi tersedia
                </span>

            </div>

            <!-- SEARCH -->
            <div class="mt-5 relative">

                <i data-lucide="search"
                   class="absolute left-4 top-1/2
                          -translate-y-1/2 w-5 h-5 text-slate-400"></i>

                <input id="searchBook"
                       type="text"
                       placeholder="Cari judul buku..."
                       class="w-full bg-white border border-slate-200
                              rounded-2xl py-4 pl-12 pr-4
                              outline-none font-semibold text-sm
                              focus:border-emerald-500
                              focus:ring-4 focus:ring-emerald-500/10
                              transition">
            </div>
        </section>

        <!-- BOOK GRID -->
        <section class="mt-6">

            <div id="bookList"
                 class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                @forelse ($links as $link)

                    <a href="{{ route('public.redirect', $link->id) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="book-card book-item bg-white
                              rounded-2xl border border-slate-200
                              overflow-hidden group"
                       data-title="{{ strtolower($link->title) }}">

                        <!-- BOOK COVER -->
                        <div class="h-52 bg-slate-100 overflow-hidden relative">

                            @if ($link->image)

                                <img src="{{ asset('storage/' . $link->image) }}"
                                     alt="{{ $link->title }}"
                                     class="w-full h-full object-cover
                                            group-hover:scale-105 transition duration-500">

                            @else

                                <div class="w-full h-full
                                            bg-gradient-to-br from-emerald-100
                                            to-emerald-300
                                            flex items-center justify-center">

                                    <i data-lucide="book-open"
                                       class="w-16 h-16 text-emerald-700
                                              stroke-[1.5]"></i>
                                </div>

                            @endif

                            <span class="absolute top-3 left-3
                                         bg-white/95 backdrop-blur
                                         text-emerald-700
                                         px-2.5 py-1 rounded-lg
                                         text-[10px] font-black">
                                TERSEDIA
                            </span>

                            <span class="absolute bottom-3 right-3
                                         w-9 h-9 bg-white rounded-full
                                         flex items-center justify-center
                                         shadow-lg group-hover:bg-emerald-500
                                         group-hover:text-white transition">
                                <i data-lucide="arrow-up-right"
                                   class="w-4 h-4"></i>
                            </span>
                        </div>

                        <!-- BOOK INFORMATION -->
                        <div class="p-5">

                            <p class="text-[10px] uppercase
                                      tracking-widest font-black
                                      text-emerald-600">
                                Koleksi Perpustakaan
                            </p>

                            <h3 class="font-black text-lg mt-1
                                       leading-snug line-clamp-2">
                                {{ $link->title }}
                            </h3>

                            <div class="flex items-center
                                        justify-between mt-5 pt-4
                                        border-t border-slate-100">

                                <span class="text-xs text-slate-400 font-semibold">
                                    Lihat detail buku
                                </span>

                                <i data-lucide="chevron-right"
                                   class="w-4 h-4 text-slate-400
                                          group-hover:text-emerald-500"></i>
                            </div>

                        </div>
                    </a>

                @empty

                    <div class="sm:col-span-2 lg:col-span-3
                                bg-white rounded-2xl border
                                border-slate-200 p-12 text-center">

                        <div class="w-16 h-16 mx-auto bg-emerald-50
                                    rounded-2xl flex items-center justify-center">
                            <i data-lucide="book-x"
                               class="w-8 h-8 text-emerald-600"></i>
                        </div>

                        <h3 class="font-black text-lg mt-4">
                            Belum Ada Koleksi
                        </h3>

                        <p class="text-sm text-slate-500 mt-1">
                            Koleksi buku belum tersedia saat ini.
                        </p>
                    </div>

                @endforelse

            </div>

            <!-- SEARCH EMPTY -->
            <div id="noResult"
                 class="hidden bg-white rounded-2xl
                        border border-slate-200 p-10 text-center mt-4">

                <i data-lucide="search-x"
                   class="w-8 h-8 mx-auto text-slate-300"></i>

                <h3 class="font-black mt-3">
                    Buku tidak ditemukan
                </h3>

                <p class="text-sm text-slate-400 mt-1">
                    Coba gunakan kata kunci lain.
                </p>
            </div>

        </section>

        <!-- PAGINATION -->
        <div class="mt-7">
            {{ $links->links('vendor.pagination.custom-public') }}
        </div>

        <!-- INFORMATION -->
        <section class="mt-10 bg-slate-900 rounded-3xl p-6 text-white">

            <div class="flex gap-4">

                <div class="w-11 h-11 shrink-0 bg-emerald-500
                            rounded-xl flex items-center justify-center">
                    <i data-lucide="library"
                       class="w-5 h-5"></i>
                </div>

                <div>
                    <h3 class="font-black text-lg">
                        Perpustakaan dalam genggaman
                    </h3>

                    <p class="text-xs text-slate-400
                              font-medium leading-relaxed mt-1">
                        Akses koleksi perpustakaan dengan mudah
                        kapan saja melalui sistem digital.
                    </p>
                </div>

            </div>

            <button onclick="openModal()"
                    class="w-full mt-5 bg-emerald-500
                           hover:bg-emerald-400
                           text-slate-900 font-black
                           py-3.5 rounded-xl transition">
                Lihat Informasi Perpustakaan
            </button>

        </section>

        <!-- FOOTER -->
        <footer class="text-center py-8">

            <div class="flex justify-center items-center gap-2">
                <i data-lucide="library-big"
                   class="w-4 h-4 text-emerald-600"></i>

                <span class="text-sm font-black">
                    Perpustakaan Digital
                </span>
            </div>

            <p class="text-xs text-slate-400 font-medium mt-2">
                © {{ date('Y') }} Sistem Manajemen Perpustakaan
            </p>

        </footer>

    </main>

    <!-- MODAL INFORMATION -->
    <div id="infoModal"
         class="fixed inset-0 z-50 hidden
                items-end sm:items-center justify-center
                bg-slate-900/50 backdrop-blur-sm p-0 sm:p-4">

        <div class="bg-white w-full max-w-md
                    rounded-t-3xl sm:rounded-3xl
                    p-6 shadow-2xl">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-xs text-emerald-600 font-black uppercase">
                        Information
                    </p>

                    <h2 class="text-xl font-black mt-1">
                        Perpustakaan Digital
                    </h2>
                </div>

                <button onclick="closeModal()"
                        class="w-10 h-10 bg-slate-100 rounded-xl
                               flex items-center justify-center">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>

            </div>

            <div class="mt-5 space-y-3">

                <div class="flex gap-3 bg-emerald-50
                            rounded-xl p-4">

                    <i data-lucide="clock"
                       class="w-5 h-5 text-emerald-600"></i>

                    <div>
                        <p class="text-sm font-black">
                            Jam Operasional
                        </p>

                        <p class="text-xs text-slate-500 mt-1">
                            Senin - Jumat, 08:00 - 16:00
                        </p>
                    </div>

                </div>

                <div class="flex gap-3 bg-slate-50
                            rounded-xl p-4">

                    <i data-lucide="book-open"
                       class="w-5 h-5 text-blue-600"></i>

                    <div>
                        <p class="text-sm font-black">
                            Koleksi Buku
                        </p>

                        <p class="text-xs text-slate-500 mt-1">
                            {{ $links->total() }} buku tersedia
                            dalam sistem.
                        </p>
                    </div>

                </div>

                <div class="flex gap-3 bg-amber-50
                            rounded-xl p-4">

                    <i data-lucide="headphones"
                       class="w-5 h-5 text-amber-600"></i>

                    <div>
                        <p class="text-sm font-black">
                            Layanan
                        </p>

                        <p class="text-xs text-slate-500 mt-1">
                            Pencarian dan akses informasi buku.
                        </p>
                    </div>

                </div>

            </div>

            <button onclick="closeModal()"
                    class="w-full mt-5 bg-slate-900
                           text-white py-3.5 rounded-xl
                           font-black">
                Tutup
            </button>

        </div>
    </div>

    <script>
        lucide.createIcons();

        const searchInput = document.getElementById('searchBook');
        const books = document.querySelectorAll('.book-item');
        const noResult = document.getElementById('noResult');

        searchInput.addEventListener('input', function () {
            const keyword = this.value.toLowerCase().trim();
            let total = 0;

            books.forEach(book => {
                const title = book.dataset.title;

                if (title.includes(keyword)) {
                    book.classList.remove('hidden');
                    total++;
                } else {
                    book.classList.add('hidden');
                }
            });

            noResult.classList.toggle('hidden', total !== 0);
        });

        function focusSearch() {
            document.getElementById('searchBook').focus();

            document.getElementById('searchBook')
                .scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
        }

        const modal = document.getElementById('infoModal');

        function openModal() {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = 'auto';
        }
    </script>

</body>
</html>