<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $appName ?? 'E-Presensi' }} - Portal Karyawan</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:300,400,500,600,700,800&display=swap" rel="stylesheet" />
    <link href="{{ asset('vendor/remixicon/remixicon.css') }}" rel="stylesheet" />

    <!-- Scripts / Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50 antialiased text-slate-800">
    <div class="flex flex-col min-h-screen overflow-x-hidden w-full relative">
        <!-- Navbar -->
        <nav
            class="bg-white/80 backdrop-blur-lg fixed w-full z-50 border-b border-slate-100 shadow-sm top-0 transition-all duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <div class="flex items-center gap-3">
                        @if(!empty($appLogo))
                            <img src="{{ asset('storage/' . $appLogo) }}" alt="Logo" class="h-10 w-auto">
                        @else
                            <div
                                class="w-10 h-10 bg-slate-900 rounded-xl flex items-center justify-center text-white shadow-lg shadow-slate-200">
                                <i class="ri-fingerprint-fill text-xl"></i>
                            </div>
                        @endif
                        <div>
                            <h1
                                class="text-xl font-bold text-slate-900 leading-tight">
                                {{ $appName ?? 'E-Presensi' }}
                            </h1>
                            <!-- <p class="text-[10px] font-bold tracking-widest text-slate-400 uppercase">Sistem Terpadu</p> -->
                        </div>
                    </div>

                    <div class="hidden md:flex items-center gap-4">
                        @auth('karyawan')
                            <a href="{{ route('karyawan.dashboard') }}"
                                class="px-5 py-2.5 rounded-xl font-semibold text-white bg-slate-900 hover:bg-slate-800 hover:-translate-y-0.5 shadow-md hover:shadow-lg hover:shadow-emerald-200 transition-all">
                                Dashboard Karyawan <i class="ri-arrow-right-line ml-1"></i>
                            </a>
                        @else
                            <a href="{{ route('login.view') }}"
                                class="px-7 py-2.5 rounded-xl font-semibold text-white bg-slate-900 hover:bg-slate-800 shadow-md hover:shadow-lg hover:shadow-emerald-200 transition-all">
                                Login <i class="ri-login-box-line ml-1"></i>
                            </a>
                        @endauth
                    </div>

                    <!-- Mobile menu button -->
                    <div class="md:hidden flex items-center">
                        <button class="text-slate-500 hover:text-slate-700 focus:outline-none p-2" id="mobile-menu-btn">
                            <i class="ri-menu-line text-2xl"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div class="md:hidden hidden bg-white border-t border-slate-100" id="mobile-menu">
                <div class="px-4 pt-2 pb-4 space-y-2 shadow-lg">
                    @auth('karyawan')
                        <a href="{{ route('karyawan.dashboard') }}"
                            class="block px-4 py-3 rounded-xl font-bold text-center text-white bg-slate-900">Dashboard
                            Karyawan</a>
                    @else
                        <a href="{{ route('login.view') }}"
                            class="block px-4 py-3 rounded-xl font-bold text-center text-white bg-slate-900">Login</a>
                    @endauth
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="flex-grow pt-24 lg:pt-32 pb-16">

            <!-- Hero Section -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
                <div class="absolute top-0 right-0 -z-10 translate-x-1/4 -translate-y-1/4 opacity-30 blur-3xl">
                    <div class="w-[500px] h-[500px] rounded-full bg-gradient-to-tr from-slate-200 to-slate-100"></div>
                </div>
                <div class="absolute bottom-0 left-0 -z-10 -translate-x-1/3 translate-y-1/3 opacity-30 blur-3xl">
                    <div class="w-[400px] h-[400px] rounded-full bg-gradient-to-br from-slate-100 to-slate-50"></div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-8 items-center mt-10 lg:mt-16">
                    <!-- Text Content -->
                    <div class="order-2 lg:order-1 text-center lg:text-left">
                        <div
                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-slate-100 border border-slate-200 text-slate-700 font-semibold text-xs uppercase tracking-wide mb-6">
                            <i class="ri-shield-check-fill text-base"></i> Sistem Pengelolaan Terpercaya
                        </div>
                        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-800 leading-tight mb-6">
                            Presensi Karyawan<br>Cerdas & <span
                                class="bg-clip-text text-transparent bg-slate-900">Efisien.</span>
                        </h1>
                        <p class="text-base sm:text-lg text-slate-500 mb-8 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                            Tingkatkan kedisiplinan dan produktivitas dengan sistem manajemen presensi berbasis lokasi
                            secara real-time. Laporkan kehadiran, sakit, dan izin dengan mudah di mana saja.
                        </p>

                        <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                            <a href="{{ route('login.view') }}"
                                class="px-8 py-4 rounded-xl font-bold text-white bg-slate-900 hover:bg-slate-800 hover:-translate-y-1 shadow-lg shadow-slate-200 transition-all flex items-center justify-center gap-2 text-lg">
                                <i class="ri-fingerprint-line text-xl"></i> Lakukan Presensi
                            </a>
                            <a href="#features"
                                class="px-8 py-4 rounded-xl font-bold text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 hover:border-slate-300 transition-colors flex items-center justify-center gap-2 text-lg">
                                Panduan Fitur <i class="ri-arrow-down-line"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Illustration Card -->
                    <div class="order-1 lg:order-2 flex justify-center lg:justify-end relative">
                        <div
                            class="w-full max-w-md bg-white p-2 rounded-[2rem] shadow-2xl shadow-slate-900/10 border border-slate-100 relative z-10 transform lg:rotate-2 hover:rotate-0 transition-transform duration-500">
                            <div class="bg-slate-50 rounded-[1.5rem] p-6 border border-slate-100">
                                <div class="flex justify-between items-center mb-6">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center">
                                            <i class="ri-timer-line text-slate-700 text-xl"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-slate-800">Status Kehadiran</p>
                                            <p class="text-xs text-slate-500">
                                                {{ \Carbon\Carbon::now()->translatedFormat('l, d M Y') }}
                                            </p>
                                        </div>
                                    </div>
                                    <span
                                        class="bg-slate-900 text-white text-xs font-bold px-2 py-1 rounded-md">Live</span>
                                </div>

                                <div class="space-y-4">
                                    <div
                                        class="bg-white p-4 rounded-xl shadow-sm border border-slate-100 flex items-center gap-4">
                                        <div
                                            class="w-12 h-12 bg-emerald-50 rounded-lg flex items-center justify-center text-slate-800">
                                            <i class="ri-login-circle-line text-2xl"></i>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-xs font-bold text-slate-400 uppercase mb-0.5">Jam Masuk</p>
                                            <p class="text-lg font-bold text-slate-700">07:45 <span
                                                    class="text-xs font-medium text-slate-800 bg-slate-100 px-1.5 py-0.5 text-slate-700 rounded">Tepat
                                                    Waktu</span></p>
                                        </div>
                                    </div>
                                    <div
                                        class="bg-white p-4 rounded-xl shadow-sm border border-slate-100 flex items-center gap-4">
                                        <div
                                            class="w-12 h-12 bg-slate-50 border border-slate-100 rounded-lg flex items-center justify-center text-slate-400">
                                            <i class="ri-logout-circle-line text-2xl"></i>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-xs font-bold text-slate-400 uppercase mb-0.5">Jam Pulang</p>
                                            <p class="text-sm font-semibold text-slate-400 animate-pulse">Menunggu Waktu
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-6 pt-4 border-t border-slate-200">
                                    <button
                                        class="w-full py-3 bg-slate-800 text-white rounded-xl font-bold hover:bg-slate-700 transition-colors flex items-center justify-center gap-2 cursor-default pointer-events-none">
                                        <i class="ri-map-pin-line"></i> Lokasi Terverifikasi
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Decor elements -->
                        <div class="absolute top-1/2 -left-8 bg-white p-4 rounded-2xl shadow-xl border border-slate-100 animate-bounce"
                            style="animation-duration: 3s;">
                            <i class="ri-check-double-line text-3xl text-slate-800"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Features Section -->
            <div id="features" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-24 lg:mt-32">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-bold text-slate-800 mb-4">Fitur Lengkap Untuk Karyawan</h2>
                    <p class="text-slate-500 max-w-2xl mx-auto">Kami menyediakan alat yang dibutuhkan agar pteals
                        pencatatan kehadiran berjalan secara transparan dan akurat.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Feature 1 -->
                    <div
                        class="bg-white p-8 rounded-[2rem] shadow-lg shadow-slate-200/50 border border-slate-100 hover:-translate-y-2 transition-transform duration-300">
                        <div
                            class="w-14 h-14 bg-slate-100 text-slate-700 rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-inner">
                            <i class="ri-map-pin-user-line"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 mb-3">Presensi Geolocation</h3>
                        <p class="text-slate-500 leading-relaxed text-sm">Sistem presensi akurat mengandalkan validasi
                            lokasi radius otomatis dari kantor pusat atau cabang.</p>
                    </div>

                    <!-- Feature 2 -->
                    <div
                        class="bg-white p-8 rounded-[2rem] shadow-lg shadow-slate-200/50 border border-slate-100 hover:-translate-y-2 transition-transform duration-300">
                        <div
                            class="w-14 h-14 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-inner">
                            <i class="ri-survey-line"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 mb-3">Pengajuan Cuti & Sakit</h3>
                        <p class="text-slate-500 leading-relaxed text-sm">Kemudahan melampirkan keterangan dan bukti
                            saat berhalangan hadir secara digital tanpa kertas.</p>
                    </div>

                    <!-- Feature 3 -->
                    <div
                        class="bg-white p-8 rounded-[2rem] shadow-lg shadow-slate-200/50 border border-slate-100 hover:-translate-y-2 transition-transform duration-300">
                        <div
                            class="w-14 h-14 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-inner">
                            <i class="ri-history-line"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 mb-3">Riwayat Kehadiran</h3>
                        <p class="text-slate-500 leading-relaxed text-sm">Setiap karyawan dapat memantau riwayat
                            kedisiplinan mandiri mereka dari waktu ke waktu.</p>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-slate-200 py-10 mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col justify-center items-center gap-4">
                <div class="flex items-center gap-2 opacity-80">
                    @if(!empty($appLogo))
                        <img src="{{ asset('storage/' . $appLogo) }}" alt="Logo" class="h-6 w-auto grayscale">
                    @else
                        <i class="ri-fingerprint-fill text-xl text-slate-400"></i>
                    @endif
                    <span class="font-bold text-slate-600 text-sm md:text-base">{{ $appName ?? 'E-Presensi' }} &copy;
                        {{ date('Y') }}</span>
                </div>
            </div>
        </footer>

        <script>
            document.getElementById('mobile-menu-btn').addEventListener('click', function () {
                var menu = document.getElementById('mobile-menu');
                if (menu.classList.contains('hidden')) {
                    menu.classList.remove('hidden');
                } else {
                    menu.classList.add('hidden');
                }
            });
        </script>
    </div> <!-- End of layout wrapper for overflow-x-hidden -->
</body>

</html>