<!-- Mobile Screen Overlay -->
<div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300"
    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
    x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm lg:hidden z-40"
    @click="sidebarOpen = false"></div>

<!-- The Sidebar -->
<aside :class="[sidebarOpen ? 'translate-x-0' : '-translate-x-full', sidebarMinimized ? 'lg:w-20' : 'lg:w-64']"
    class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200 lg:translate-x-0 transition-all duration-300 ease-in-out flex flex-col justify-between overflow-visible">

    <div class="flex flex-col h-full overflow-y-auto" :class="sidebarMinimized ? 'overflow-hidden' : ''">
        <!-- Logo Section -->
        <div class="h-16 shrink-0 px-4 flex items-center border-b border-slate-100 relative" :class="sidebarMinimized ? 'justify-center' : ''">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
                <div class="w-8 h-8 rounded-lg overflow-hidden shrink-0 flex items-center justify-center bg-white shadow-sm border border-slate-200 p-0.5">
                    @if (!empty($appLogo))
                        <img src="{{ asset('storage/' . $appLogo) }}" alt="Logo" class="w-full h-full object-contain">
                    @else
                        <i class="ri-shield-user-fill text-xl text-slate-400"></i>
                    @endif
                </div>
                <div x-show="!sidebarMinimized" class="transition-opacity duration-300 whitespace-nowrap">
                    <h1 class="font-bold text-base text-slate-800 leading-none tracking-tight">{{ $appName ?? 'PresensiHub' }}</h1>
                </div>
            </a>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 py-6 space-y-1">
            
            <a href="{{ route('admin.dashboard') }}" title="Dashboard"
                class="flex items-center gap-3 py-2.5 transition-all text-sm font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-slate-50 text-slate-900 relative z-10' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}"
                :class="sidebarMinimized ? 'justify-center mx-2 rounded-lg' : 'pl-4 pr-6 ml-4 rounded-l-full -mr-px'">
                <i class="ri-dashboard-line text-lg {{ request()->routeIs('admin.dashboard') ? 'text-slate-900' : 'text-slate-400' }}"></i>
                <span x-show="!sidebarMinimized" class="whitespace-nowrap">Dashboard</span>
            </a>

            <div class="pt-6 pb-2" :class="sidebarMinimized ? 'text-center px-3' : 'px-8'">
                <p x-show="!sidebarMinimized" class="text-[10px] font-bold text-slate-400 uppercase tracking-widest whitespace-nowrap">Master Data</p>
                <div x-show="sidebarMinimized" class="h-px w-full bg-slate-200 mt-1"></div>
            </div>

            <a href="{{ route('admin.karyawan') }}" title="Data Karyawan"
                class="flex items-center gap-3 py-2.5 transition-all text-sm font-semibold {{ request()->routeIs('admin.karyawan') ? 'bg-slate-50 text-slate-900 relative z-10' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}"
                :class="sidebarMinimized ? 'justify-center mx-2 rounded-lg' : 'pl-4 pr-6 ml-4 rounded-l-full -mr-px'">
                <i class="ri-team-line text-lg {{ request()->routeIs('admin.karyawan') ? 'text-slate-900' : 'text-slate-400' }}"></i>
                <span x-show="!sidebarMinimized" class="whitespace-nowrap">Data Karyawan</span>
            </a>

            <a href="{{ route('admin.departemen') }}" title="Departemen"
                class="flex items-center gap-3 py-2.5 transition-all text-sm font-semibold {{ request()->routeIs('admin.departemen') ? 'bg-slate-50 text-slate-900 relative z-10' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}"
                :class="sidebarMinimized ? 'justify-center mx-2 rounded-lg' : 'pl-4 pr-6 ml-4 rounded-l-full -mr-px'">
                <i class="ri-building-4-line text-lg {{ request()->routeIs('admin.departemen') ? 'text-slate-900' : 'text-slate-400' }}"></i>
                <span x-show="!sidebarMinimized" class="whitespace-nowrap">Departemen</span>
            </a>

            <div class="pt-6 pb-2" :class="sidebarMinimized ? 'text-center px-3' : 'px-8'">
                <p x-show="!sidebarMinimized" class="text-[10px] font-bold text-slate-400 uppercase tracking-widest whitespace-nowrap">Kehadiran</p>
                <div x-show="sidebarMinimized" class="h-px w-full bg-slate-200 mt-1"></div>
            </div>

            <a href="{{ route('admin.monitoring-presensi') }}" title="Monitoring"
                class="flex items-center gap-3 py-2.5 transition-all text-sm font-semibold {{ request()->routeIs('admin.monitoring-presensi') ? 'bg-slate-50 text-slate-900 relative z-10' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}"
                :class="sidebarMinimized ? 'justify-center mx-2 rounded-lg' : 'pl-4 pr-6 ml-4 rounded-l-full -mr-px'">
                <i class="ri-eye-line text-lg {{ request()->routeIs('admin.monitoring-presensi') ? 'text-slate-900' : 'text-slate-400' }}"></i>
                <span x-show="!sidebarMinimized" class="whitespace-nowrap">Monitoring</span>
            </a>

            <a href="{{ route('admin.administrasi-presensi') }}" title="Pengajuan Izin & Cuti"
                class="flex items-center gap-3 py-2.5 transition-all text-sm font-semibold {{ request()->routeIs('admin.administrasi-presensi') ? 'bg-slate-50 text-slate-900 relative z-10' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}"
                :class="sidebarMinimized ? 'justify-center mx-2 rounded-lg' : 'pl-4 pr-6 ml-4 rounded-l-full -mr-px'">
                <i class="ri-timer-line text-lg {{ request()->routeIs('admin.administrasi-presensi') ? 'text-slate-900' : 'text-slate-400' }}"></i>
                <span x-show="!sidebarMinimized" class="whitespace-nowrap">Pengajuan Izin & Cuti</span>
            </a>

            <div class="pt-6 pb-2" :class="sidebarMinimized ? 'text-center px-3' : 'px-8'">
                <p x-show="!sidebarMinimized" class="text-[10px] font-bold text-slate-400 uppercase tracking-widest whitespace-nowrap">Manajemen</p>
                <div x-show="sidebarMinimized" class="h-px w-full bg-slate-200 mt-1"></div>
            </div>

            <a href="{{ route('admin.laporan.presensi') }}" title="Laporan"
                class="flex items-center gap-3 py-2.5 transition-all text-sm font-semibold {{ request()->routeIs('admin.laporan.presensi') ? 'bg-slate-50 text-slate-900 relative z-10' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}"
                :class="sidebarMinimized ? 'justify-center mx-2 rounded-lg' : 'pl-4 pr-6 ml-4 rounded-l-full -mr-px'">
                <i class="ri-file-chart-line text-lg {{ request()->routeIs('admin.laporan.presensi') ? 'text-slate-900' : 'text-slate-400' }}"></i>
                <span x-show="!sidebarMinimized" class="whitespace-nowrap">Laporan</span>
            </a>

            <a href="{{ route('admin.lokasi-kantor') }}" title="Lokasi Kantor"
                class="flex items-center gap-3 py-2.5 transition-all text-sm font-semibold {{ request()->routeIs('admin.lokasi-kantor') ? 'bg-slate-50 text-slate-900 relative z-10' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}"
                :class="sidebarMinimized ? 'justify-center mx-2 rounded-lg' : 'pl-4 pr-6 ml-4 rounded-l-full -mr-px'">
                <i class="ri-map-pin-line text-lg {{ request()->routeIs('admin.lokasi-kantor') ? 'text-slate-900' : 'text-slate-400' }}"></i>
                <span x-show="!sidebarMinimized" class="whitespace-nowrap">Lokasi Kantor</span>
            </a>

            <a href="{{ route('admin.setting') }}" title="Pengaturan"
                class="flex items-center gap-3 py-2.5 transition-all text-sm font-semibold {{ request()->routeIs('admin.setting') ? 'bg-slate-50 text-slate-900 relative z-10' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}"
                :class="sidebarMinimized ? 'justify-center mx-2 rounded-lg' : 'pl-4 pr-6 ml-4 rounded-l-full -mr-px'">
                <i class="ri-settings-3-line text-lg {{ request()->routeIs('admin.setting') ? 'text-slate-900' : 'text-slate-400' }}"></i>
                <span x-show="!sidebarMinimized" class="whitespace-nowrap">Pengaturan</span>
            </a>

        </nav>
    </div>
</aside>