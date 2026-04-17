<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'MotoRent') }} - Rental Motor Terbaik</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>

<body class="antialiased bg-gray-50 text-gray-900 font-sans">

    <!-- Navigation -->
    <nav class="fixed w-full z-50 bg-white/80 backdrop-blur-md border-b border-white/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex-shrink-0 flex items-center gap-2">
                    <!-- Text Only Logo to avoid Icon Issues -->
                    <span class="font-bold text-2xl tracking-tight text-indigo-600">MotoRent</span>
                </div>
                <div class="hidden md:flex space-x-12 items-center">
                    <a href="#features"
                        class="text-gray-600 hover:text-indigo-600 font-medium transition">Keunggulan</a>
                    <a href="{{ route('bikes.index') }}"
                        class="text-gray-600 hover:text-indigo-600 font-medium transition">Daftar Motor</a>
                    <a href="#faq" class="text-gray-600 hover:text-indigo-600 font-medium transition">FAQ</a>
                </div>
                <div class="flex items-center space-x-8">
                    @auth
                        <a href="{{ url('/dashboard') }}"
                            class="font-bold text-gray-900 hover:text-indigo-600 transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}"
                            class="font-bold text-sm text-gray-700 hover:text-indigo-600 transition">Masuk</a>
                        <a href="{{ route('register') }}"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold py-3 px-6 rounded-full shadow-lg transition">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative min-h-screen flex items-center justify-center overflow-hidden bg-gray-900">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            @if(file_exists(public_path('images/hero.png')))
                <img src="{{ asset('images/hero.png') }}" class="w-full h-full object-cover" alt="Motorbike">
            @else
                <div class="w-full h-full bg-gray-800"></div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-b from-transparent to-black/40"></div>
        </div>

        <!-- Content -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
            <span
                class="inline-block py-1 px-3 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-sm font-semibold tracking-wide mb-6">
                ✨ Sewa Motor #1 Terpercaya
            </span>
            <h1 class="text-5xl md:text-7xl font-extrabold mb-6 leading-tight tracking-tight drop-shadow-lg">
                Jelajahi Kota Tanpa Batas
            </h1>
            <p class="mt-4 max-w-2xl mx-auto text-xl text-gray-200 mb-10 font-light">
                Sewa motor premium dengan harga terjangkau. Proses cepat, mudah, dan aman.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="{{ route('bikes.index') }}"
                    class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-4 px-10 rounded-full shadow-lg transition flex items-center justify-center gap-2">
                    Cari Motor
                </a>
                <a href="#how-it-works"
                    class="w-full sm:w-auto bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/30 text-white font-bold py-4 px-10 rounded-full transition">
                    Cara Kerja
                </a>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div id="features" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Kenapa Memilih Kami?</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div
                    class="text-center p-6 border border-gray-100 rounded-2xl shadow-sm hover:shadow-md transition bg-white">
                    <div
                        class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                        🚀</div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Booking Cepat</h3>
                    <p class="text-sm text-gray-500">Proses pemesanan instan tanpa ribet.</p>
                </div>
                <!-- Feature 2 -->
                <div
                    class="text-center p-6 border border-gray-100 rounded-2xl shadow-sm hover:shadow-md transition bg-white">
                    <div
                        class="w-14 h-14 bg-pink-50 text-pink-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                        ✨</div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Kondisi Prima</h3>
                    <p class="text-sm text-gray-500">Motor selalu dirawat dan bersih.</p>
                </div>
                <!-- Feature 3 -->
                <div
                    class="text-center p-6 border border-gray-100 rounded-2xl shadow-sm hover:shadow-md transition bg-white">
                    <div
                        class="w-14 h-14 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                        💎</div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Harga Terbaik</h3>
                    <p class="text-sm text-gray-500">Harga kompetitif untuk harian dan bulanan.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- How it Works section -->
    <div id="how-it-works" class="py-16 bg-gray-50 border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Cara Sewa Motor</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div
                    class="flex flex-col items-center p-6 bg-white rounded-xl shadow-sm border border-gray-100 hover:-translate-y-1 transition duration-300">
                    <div
                        class="flex items-center justify-center w-12 h-12 bg-indigo-100 text-indigo-600 font-bold text-xl rounded-full mb-4">
                        1</div>
                    <h3 class="font-bold text-gray-900 mb-2">Pilih Motor</h3>
                    <p class="text-sm text-gray-500 text-center">Cari motor sesuai kebutuhan Anda di katalog kami.</p>
                </div>
                <div
                    class="flex flex-col items-center p-6 bg-white rounded-xl shadow-sm border border-gray-100 hover:-translate-y-1 transition duration-300">
                    <div
                        class="flex items-center justify-center w-12 h-12 bg-indigo-100 text-indigo-600 font-bold text-xl rounded-full mb-4">
                        2</div>
                    <h3 class="font-bold text-gray-900 mb-2">Booking Online</h3>
                    <p class="text-sm text-gray-500 text-center">Isi data diri dan lakukan pembayaran dengan aman.</p>
                </div>
                <div
                    class="flex flex-col items-center p-6 bg-white rounded-xl shadow-sm border border-gray-100 hover:-translate-y-1 transition duration-300">
                    <div
                        class="flex items-center justify-center w-12 h-12 bg-indigo-100 text-indigo-600 font-bold text-xl rounded-full mb-4">
                        3</div>
                    <h3 class="font-bold text-gray-900 mb-2">Ambil & Jalan</h3>
                    <p class="text-sm text-gray-500 text-center">Ambil unit di lokasi atau minta antar, lalu gas!</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer style="background-color: #111827; color: #d1d5db;"
        class="bg-gray-900 text-gray-300 border-t border-gray-800 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
                <div class="col-span-1 md:col-span-2">
                    <span class="font-bold text-2xl text-white">MotoRent</span>
                    <p class="text-gray-400 mt-4 max-w-sm text-sm leading-relaxed">
                        Platform penyewaan motor terbaik dengan pelayanan premium. Nikmati perjalanan Anda dengan armada
                        terbaik kami.
                    </p>
                </div>
                <div>
                    <h4 class="font-bold text-white mb-4 uppercase text-sm tracking-wider">Navigasi</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white transition">Beranda</a></li>
                        <li><a href="{{ route('bikes.index') }}" class="hover:text-white transition">Daftar Motor</a>
                        </li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Masuk / Daftar</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-white mb-4 uppercase text-sm tracking-wider">Hubungi Kami</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li>support@motorent.com</li>
                        <li>+62 812 3456 7890</li>
                        <li>Jl. Merdeka No. 123, Jakarta</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center text-sm">
                <p class="text-gray-500">© {{ date('Y') }} MotoRent. All rights reserved.</p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="#" class="text-gray-400 hover:text-white transition">Instagram</a>
                    <a href="#" class="text-gray-400 hover:text-white transition">Facebook</a>
                    <a href="#" class="text-gray-400 hover:text-white transition">Twitter</a>
                </div>
            </div>
        </div>
    </footer>

</body>

</html>