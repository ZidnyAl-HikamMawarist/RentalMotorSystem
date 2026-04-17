<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'MotoRent') }} - Rental Motor Terbaik</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <style>

    </style>
</head>
<!-- Cache Buster: {{ time() }} -->

<body class="antialiased bg-gray-50 text-gray-900">

    <!-- Navigation -->
    <nav class="fixed w-full z-50 transition-all duration-300 glass-nav">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex-shrink-0 flex items-center gap-2">
                    <!-- Logo Icon -->
                    <div class="bg-indigo-600 text-white p-2 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <span class="font-bold text-2xl tracking-tight text-gray-900">MotoRent</span>
                </div>
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="#features"
                        class="text-gray-600 hover:text-indigo-600 font-medium transition">Keunggulan</a>
                    <a href="{{ route('bikes.index') }}"
                        class="text-gray-600 hover:text-indigo-600 font-medium transition">Daftar Motor</a>
                    <a href="#faq" class="text-gray-600 hover:text-indigo-600 font-medium transition">FAQ</a>
                </div>
                <div class="flex items-center space-x-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}"
                                class="font-bold text-gray-900 hover:text-indigo-600 transition">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}"
                                class="font-bold text-sm text-gray-700 hover:text-indigo-600 transition">Masuk</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                    class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold py-3 px-6 rounded-full shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5">Daftar
                                    Sekarang</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative h-screen min-h-[600px] flex items-center justify-center overflow-hidden">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/hero.png') }}" class="w-full h-full object-cover" alt="Motorbike on road">
            <div class="absolute inset-0 hero-gradient"></div>
        </div>

        <!-- Content -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
            <span
                class="inline-block py-1 px-3 rounded-full bg-white/20 backdrop-blur-sm border border-white/30 text-sm font-semibold tracking-wide mb-6 animate-fade-in-up">
                ✨ Sewa Motor #1 Terpercaya
            </span>
            <h1 class="text-5xl md:text-7xl font-extrabold mb-6 leading-tight tracking-tight drop-shadow-lg">
                Jelajahi Kota Tanpa Batas <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-cyan-400">Dimulai Dari
                    Sini.</span>
            </h1>
            <p class="mt-4 max-w-2xl mx-auto text-xl text-gray-200 mb-10 font-light">
                Sewa motor premium dengan harga terjangkau. Proses cepat, mudah, dan aman untuk petualangan Anda
                selanjutnya.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="{{ route('bikes.index') }}"
                    class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-4 px-10 rounded-full shadow-2xl transition transform hover:scale-105 flex items-center justify-center gap-2">
                    <span>Cari Motor</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
                <a href="#how-it-works"
                    class="w-full sm:w-auto bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/30 text-white font-bold py-4 px-10 rounded-full transition flex items-center justify-center">
                    Cara Kerja
                </a>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce text-white/50">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3">
                </path>
            </svg>
        </div>
    </div>

    <!-- Features Section -->
    <div id="features" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-base text-indigo-600 font-bold tracking-wide uppercase">Kenapa Memilih Kami?</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Kenyamanan Berkendara untuk Anda
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <!-- Feature 1 -->
                <div class="relative group">
                    <div
                        class="absolute inset-0 bg-indigo-50 rounded-3xl transform rotate-3 transition group-hover:rotate-6">
                    </div>
                    <div
                        class="relative bg-white p-8 rounded-3xl shadow-xl border border-gray-100 transition transform group-hover:-translate-y-2">
                        <div
                            class="w-14 h-14 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-600 mb-6">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Booking Cepat</h3>
                        <p class="text-gray-500 leading-relaxed">Proses pemesanan yang mudah dan cepat dalam hitungan
                            menit. Tanpa ribet, langsung jalan.</p>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="relative group">
                    <div
                        class="absolute inset-0 bg-pink-50 rounded-3xl transform -rotate-3 transition group-hover:-rotate-6">
                    </div>
                    <div
                        class="relative bg-white p-8 rounded-3xl shadow-xl border border-gray-100 transition transform group-hover:-translate-y-2">
                        <div
                            class="w-14 h-14 bg-pink-100 rounded-2xl flex items-center justify-center text-pink-600 mb-6">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Kondisi Prima</h3>
                        <p class="text-gray-500 leading-relaxed">Semua unit motor kami dirawat secara berkala untuk
                            memastikan keamanan dan kenyamanan Anda.</p>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div class="relative group">
                    <div
                        class="absolute inset-0 bg-blue-50 rounded-3xl transform rotate-3 transition group-hover:rotate-6">
                    </div>
                    <div
                        class="relative bg-white p-8 rounded-3xl shadow-xl border border-gray-100 transition transform group-hover:-translate-y-2">
                        <div
                            class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center text-blue-600 mb-6">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Harga Terbaik</h3>
                        <p class="text-gray-500 leading-relaxed">Nikmati harga sewa yang kompetitif dengan berbagai
                            pilihan paket harian hingga bulanan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- How it Works section -->
    <div id="how-it-works" class="py-24 bg-gray-900 text-white relative overflow-hidden">
        <!-- Abstract Shapes -->
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 rounded-full bg-indigo-600 blur-3xl opacity-20">
        </div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-96 h-96 rounded-full bg-cyan-600 blur-3xl opacity-20">
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-extrabold sm:text-4xl">Cara Sewa Motor</h2>
                <p class="mt-4 text-gray-400">3 Langkah mudah untuk memulai perjalanan Anda</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div class="p-6">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6 shadow-lg shadow-indigo-500/50">
                        1</div>
                    <h3 class="text-xl font-bold mb-2">Pilih Motor</h3>
                    <p class="text-gray-400 text-sm">Cari dan pilih motor yang sesuai dengan kebutuhan dan gaya Anda.
                    </p>
                </div>
                <div class="p-6">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6 shadow-lg shadow-indigo-500/50">
                        2</div>
                    <h3 class="text-xl font-bold mb-2">Booking Online</h3>
                    <p class="text-gray-400 text-sm">Lengkapi data diri dan lakukan pembayaran dengan aman.</p>
                </div>
                <div class="p-6">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-6 shadow-lg shadow-indigo-500/50">
                        3</div>
                    <h3 class="text-xl font-bold mb-2">Ambil & Jalan</h3>
                    <p class="text-gray-400 text-sm">Ambil motor di lokasi atau minta antar, dan nikmati perjalanan.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="py-24 bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-indigo-600 rounded-3xl shadow-2xl overflow-hidden relative">
                <div
                    class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10">
                </div>
                <div class="px-6 py-12 md:p-16 text-center relative z-10">
                    <h2 class="text-3xl font-extrabold text-white sm:text-4xl mb-6">
                        Siap untuk Berpetualang?
                    </h2>
                    <p class="text-indigo-100 text-lg mb-8 max-w-2xl mx-auto">
                        Jangan biarkan perjalanan Anda tertunda. Temukan motor impian Anda sekarang dan rasakan
                        kebebasan berkendara.
                    </p>
                    <a href="{{ route('bikes.index') }}"
                        class="inline-block bg-white text-indigo-600 font-bold py-4 px-10 rounded-full shadow-lg hover:bg-gray-50 transition transform hover:-translate-y-1">
                        Lihat Semua Motor
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-50 border-t border-gray-200 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="bg-indigo-600 text-white p-1.5 rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <span class="font-bold text-xl text-gray-900">MotoRent</span>
                    </div>
                    <p class="text-gray-500 text-sm leading-relaxed max-w-xs">
                        Platform penyewaan motor terbaik dengan pelayanan premium dan harga bersaing. Temukan teman
                        perjalananmu di sini.
                    </p>
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 mb-4">Navigasi</h4>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li><a href="#" class="hover:text-indigo-600">Beranda</a></li>
                        <li><a href="{{ route('bikes.index') }}" class="hover:text-indigo-600">Daftar Motor</a></li>
                        <li><a href="#" class="hover:text-indigo-600">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-indigo-600">Kontak</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 mb-4">Legal</h4>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li><a href="#" class="hover:text-indigo-600">Syarat & Ketentuan</a></li>
                        <li><a href="#" class="hover:text-indigo-600">Kebijakan Privasi</a></li>
                        <li><a href="#" class="hover:text-indigo-600">Bantuan</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-200 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-sm text-gray-400">© {{ date('Y') }} MotoRent. All rights reserved.</p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="#" class="text-gray-400 hover:text-gray-600"><span class="sr-only">Facebook</span><svg
                            class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd"
                                d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"
                                clip-rule="evenodd" />
                        </svg></a>
                    <a href="#" class="text-gray-400 hover:text-gray-600"><span class="sr-only">Instagram</span><svg
                            class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd"
                                d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772 4.902 4.902 0 011.772-1.153c.636-.247 1.363-.416 2.427-.465C9.673 2.013 10.03 2 12.48 2h.165zm-1.6 1.833h-1.6c-2.553 0-2.924.01-3.693.045-.69.032-1.106.136-1.405.253a2.913 2.913 0 00-1.062.692 2.91 2.91 0 00-.693 1.062c-.116.299-.22.715-.252 1.405-.034.768-.044 1.14-.044 3.73v1.6c0 2.589.01 2.96.044 3.73.033.691.137 1.107.253 1.406.195.503.435.881.794 1.24.36.36.737.6 1.24.794.298.116.714.22 1.405.253.768.034 1.139.043 3.729.043h1.6c2.553 0 2.924-.01 3.693-.045.69-.032 1.106-.136 1.405-.252a2.93 2.93 0 001.062-.693 2.92 2.92 0 00.692-1.062c.117-.299.221-.715.253-1.405.034-.769.043-1.14.043-3.729v-1.6c0-2.554-.01-2.924-.043-3.693-.032-.69-.136-1.106-.253-1.405a2.916 2.916 0 00-.692-1.062 2.913 2.913 0 00-1.062-.692c-.299-.117-.715-.221-1.405-.253-.769-.034-1.14-.044-3.693-.044zM12.314 6.87a5.13 5.13 0 110 10.26 5.13 5.13 0 010-10.26zm0 1.834a3.296 3.296 0 100 6.593 3.296 3.296 0 000-6.593zm5.495-3.328a1.1 1.1 0 110 2.2 1.1 1.1 0 010-2.2z"
                                clip-rule="evenodd" />
                        </svg></a>
                </div>
            </div>
        </div>
    </footer>

</body>

</html>