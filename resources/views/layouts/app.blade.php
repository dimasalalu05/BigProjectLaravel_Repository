<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Judul halaman --}}
    <title>@yield('title') - Jajanan Nusantara</title>

    {{-- Memuat CSS dan JavaScript melalui Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-800">

    {{-- Navigasi utama, disembunyikan pada halaman tertentu --}}
    @if (!request()->routeIs('produk-mitra.index', 'mitra.dashboard'))
        <nav class="bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm">
            <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

                {{-- Logo website --}}
                <h1 class="text-xl font-bold text-green-700">
                    Jajanan Nusantara
                </h1>

                {{-- Menu navigasi halaman utama --}}
                <div class="flex items-center gap-8 text-sm">
                    <a href="{{ route('home') }}" class="hover:text-green-700">
                        Beranda
                    </a>

                    <a href="{{ route('home') }}#produk" class="hover:text-green-700">
                        Produk
                    </a>

                    {{-- Pintasan menuju daftar paket bundling di halaman beranda. --}}
                    <a href="{{ route('home') }}#bundling" class="hover:text-green-700">
                        Paket Bundling
                    </a>
                </div>

                {{-- Menu akun untuk pengunjung dan pengguna yang sudah login --}}
                <div class="flex items-center gap-4 text-sm">

                    @guest
                        {{-- Menu untuk pengguna yang belum login --}}
                        <a href="{{ route('login') }}" class="hover:text-green-700">
                            Login
                        </a>

                        <a href="{{ route('register') }}"
                            class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                            Daftar Mitra
                        </a>
                    @else
                        {{-- Dropdown akun pengguna --}}
                        <div class="relative" id="accountDropdown">

                            <button type="button" id="dropdownButton"
                                class="flex items-center gap-2 hover:text-green-700 focus:outline-none">

                                <span>{{ Auth::user()->name }}</span>

                                {{-- Ikon panah dropdown --}}
                                <svg id="dropdownArrow" class="w-4 h-4 transition-transform duration-300" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="m19 9-7 7-7-7" />
                                </svg>
                            </button>

                            {{-- Isi menu dropdown --}}
                            <div id="dropdownMenu"
                                class="absolute right-0 mt-3 w-48 bg-white border border-gray-200 rounded-md shadow-lg py-2 z-50
                                opacity-0 invisible translate-y-2 transition-all duration-200 ease-out">

                                {{-- Menampilkan menu sesuai status Mitra --}}
                                @if (Auth::user()->mitra)
                                    <a href="{{ route('mitra.dashboard') }}" class="block px-4 py-2 hover:bg-gray-100">
                                        Dashboard Mitra
                                    </a>
                                @else
                                    <a href="{{ route('mitra.register') }}" class="block px-4 py-2 hover:bg-gray-100">
                                        Daftar Mitra
                                    </a>
                                @endif

                                <div class="border-t border-gray-200 my-1"></div>

                                {{-- Form untuk keluar dari akun --}}
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100">
                                        Logout
                                    </button>
                                </form>

                            </div>
                        </div>
                    @endguest

                </div>
            </div>
        </nav>
    @endif

    {{-- Bagian utama untuk menampilkan isi setiap halaman --}}
    <main class="max-w-7xl mx-auto px-6 py-8">

        {{-- Pesan berhasil setelah pengguna melakukan suatu tindakan --}}
        @if (session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-3 rounded mb-5">
                {{ session('success') }}
            </div>
        @endif

        {{-- Konten halaman dimasukkan melalui section content --}}
        @yield('content')

    </main>

    {{-- Footer website --}}
    <footer class="bg-green-900 text-white mt-12">
        <div class="max-w-7xl mx-auto px-6 py-10">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                {{-- Informasi singkat tentang website --}}
                <div>
                    <h2 class="text-xl font-bold mb-3">
                        Jajanan Nusantara
                    </h2>

                    <p class="text-green-100 text-sm leading-relaxed">
                        Platform untuk mengenalkan dan memasarkan
                        berbagai jajanan khas daerah dari para mitra
                        agar semakin dikenal masyarakat.
                    </p>
                </div>

                {{-- Tautan menuju bagian halaman utama --}}
                <div>
                    <h3 class="font-semibold mb-3">
                        Navigasi
                    </h3>

                    <ul class="space-y-2 text-sm text-green-100">
                        <li>
                            <a href="{{ route('home') }}" class="hover:text-white">
                                Beranda
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('home') }}#produk" class="hover:text-white">
                                Produk
                            </a>
                        </li>

                        <li>
                            {{-- Tautan footer ke bagian paket bundling di halaman utama. --}}
                            <a href="{{ route('home') }}#bundling" class="hover:text-white">
                                Paket Bundling
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- Deskripsi singkat layanan website --}}
                <div>
                    <h3 class="font-semibold mb-3">
                        Informasi
                    </h3>

                    <p class="text-sm text-green-100 leading-relaxed">
                        Jajanan Nusantara merupakan marketplace
                        yang menyediakan berbagai produk jajanan
                        tradisional dari berbagai mitra daerah.
                    </p>
                </div>

            </div>

            {{-- Informasi hak cipta --}}
            <div class="border-t border-green-700 mt-8 pt-5 text-center">
                <p class="text-sm text-green-100">
                    &copy; {{ date('Y') }} Jajanan Nusantara.
                    Semua hak dilindungi.
                </p>
            </div>

        </div>
    </footer>

    {{-- JavaScript untuk mengatur dropdown akun --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const button = document.getElementById('dropdownButton');
            const menu = document.getElementById('dropdownMenu');
            const arrow = document.getElementById('dropdownArrow');

            // Menghentikan proses jika elemen dropdown tidak tersedia
            if (!button || !menu) return;

            // Membuka dan menutup dropdown ketika tombol diklik
            button.addEventListener('click', function(event) {
                event.stopPropagation();

                const isOpen = menu.classList.contains('visible');

                if (isOpen) {
                    closeDropdown();
                } else {
                    menu.classList.remove('invisible', 'opacity-0', 'translate-y-2');
                    menu.classList.add('visible', 'opacity-100', 'translate-y-0');
                    arrow.classList.add('rotate-180');
                }
            });

            // Mengembalikan dropdown ke kondisi tertutup
            function closeDropdown() {
                menu.classList.remove('visible', 'opacity-100', 'translate-y-0');
                menu.classList.add('invisible', 'opacity-0', 'translate-y-2');
                arrow.classList.remove('rotate-180');
            }

            // Menutup dropdown ketika pengguna mengklik area luar
            document.addEventListener('click', function(event) {
                if (!menu.contains(event.target) && !button.contains(event.target)) {
                    closeDropdown();
                }
            });

            // Menutup dropdown ketika tombol Escape ditekan
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    closeDropdown();
                }
            });
        });
    </script>

</body>

</html>
