<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $appTheme ?? 'light' }}" class="scroll-smooth bg-slate-50">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $appName ?? config('app.name', 'Presensi Hub') }}</title>
        <link rel="icon" type="image/png" href="{{ !empty($appFavicon) ? asset('storage/' . $appFavicon) : asset('img/favicon.png') }}" />

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=poppins:300,400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        <script src="{{ asset('vendor/sweetalert2/sweetalert2.min.js') }}"></script>
        <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}" />
        <script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-700 bg-slate-50">
        <div class="min-h-screen relative overflow-x-hidden" x-data="{ sidebarOpen: false, sidebarMinimized: JSON.parse(localStorage.getItem('sidebarMinimized') || 'false') }" x-init="$watch('sidebarMinimized', val => localStorage.setItem('sidebarMinimized', val))">
            
            @include('admin.layouts.navigation')

            <div class="relative z-10 flex flex-col min-h-screen transition-all duration-300" :class="sidebarMinimized ? 'lg:ml-20' : 'lg:ml-64'">
                
                <!-- Top Navbar -->
                <nav class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-4 lg:px-8 sticky top-0 z-30">
                    <div class="flex items-center gap-4">
                        <!-- Mobile Hamburger -->
                        <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors">
                            <i class="ri-menu-2-line text-xl"></i>
                        </button>
                        <!-- Desktop Hamburger -->
                        <button @click="sidebarMinimized = !sidebarMinimized" class="hidden lg:flex p-2 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors">
                            <i class="ri-menu-2-line text-xl"></i>
                        </button>
                    </div>
                    
                    <!-- Right Profile -->
                        <div class="dropdown dropdown-end">
                            <div tabindex="0" role="button" class="flex items-center gap-3 bg-white border border-slate-200 rounded-full p-1 pr-4 hover:bg-slate-50 transition-all cursor-pointer">
                                <div class="w-8 h-8 rounded-full bg-slate-800 text-white flex items-center justify-center font-bold text-xs uppercase">
                                    {{ substr(Auth::user()->name, 0, 2) }}
                                </div>
                                <div class="flex flex-col text-left hidden sm:flex">
                                    <span class="text-xs font-bold text-slate-800 leading-tight">{{ Auth::user()->name }}</span>
                                    <span class="text-[10px] text-slate-500 leading-tight">Admin</span>
                                </div>
                                <i class="ri-arrow-down-s-line text-slate-400"></i>
                            </div>
                            <ul tabindex="0" class="dropdown-content z-[1] menu p-2 shadow-lg bg-white rounded-box w-52 mt-2 border border-slate-100">
                                <li><a href="{{ route('profile.edit') }}" class="font-medium text-slate-700 hover:bg-slate-50"><i class="ri-user-settings-line mr-2 text-lg text-slate-400"></i> Profil</a></li>
                                <li>
                                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="font-medium text-red-600 hover:bg-red-50">
                                        <i class="ri-logout-box-r-line mr-2 text-lg text-red-400"></i> Keluar
                                    </a>
                                    <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
                                        @csrf
                                    </form>
                                </li>
                            </ul>
                        </div>
                </nav>

                {{-- Maintenance Mode Banner --}}
                @if (!empty($maintenanceMode) && $maintenanceMode === '1')
                    <div class="mx-4 lg:mx-8 mt-4 mb-0">
                        <div class="bg-amber-500 text-white px-4 py-2.5 rounded-xl flex items-center justify-between shadow-md shadow-amber-200">
                            <div class="flex items-center gap-2 text-sm font-semibold">
                                <i class="ri-tools-line text-lg animate-pulse"></i>
                                Mode Pemeliharaan Aktif
                            </div>
                            <a href="{{ route('admin.setting') }}" class="text-xs bg-white/20 hover:bg-white/30 px-3 py-1 rounded-lg font-bold transition-colors">
                                Kelola
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Page Heading -->
                @if (isset($header))
                    <header class="mx-4 lg:mx-8 mt-4 flex items-center justify-between">
                        {{ $header }}
                    </header>
                @endif

                <!-- Page Content -->
                <main class="flex-grow w-full max-w-full p-4 lg:p-8 pt-4">
                    {{ $slot }}
                </main>
            </div>
        </div>

        <script src="{{ asset('vendor/jquery/jquery.min.js') }}" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

        <script>
            @if (session()->has("success"))
                Swal.fire({
                    title: 'Berhasil',
                    text: '{{ session("success") }}',
                    icon: 'success',
                    confirmButtonColor: '#6419E6',
                    confirmButtonText: 'OK',
                });
            @endif

            @if (session()->has("error"))
                Swal.fire({
                    title: 'Gagal',
                    text: '{{ session("error") }}',
                    icon: 'error',
                    confirmButtonColor: '#6419E6',
                    confirmButtonText: 'OK',
                });
            @endif

            @if (session()->has("warning"))
                Swal.fire({
                    title: 'Peringatan',
                    text: '{{ session("warning") }}',
                    icon: 'warning',
                    confirmButtonColor: '#F87272',
                    confirmButtonText: 'OK',
                });
            @endif

            @if (session()->has('login_success'))
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3500,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.onmouseenter = Swal.stopTimer;
                        toast.onmouseleave = Swal.resumeTimer;
                    }
                });
                Toast.fire({
                    icon: 'success',
                    title: '{{ session("login_success") }}'
                });
            @endif
        </script>
    </body>
</html>
