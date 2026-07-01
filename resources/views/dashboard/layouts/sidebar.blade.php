<nav class="fixed bottom-0 w-full max-w-full bg-white border-t border-slate-200 shadow-[0_-2px_15px_rgba(0,0,0,0.03)] z-50">
    <div class="flex justify-between items-center px-6 py-3 relative md:px-12">
        
        <!-- Beranda -->
        <a href="{{ route('karyawan.dashboard') }}" class="flex flex-col items-center gap-1 text-gray-400 hover:text-slate-900 {{ Request::routeIs('karyawan.dashboard') ? 'text-slate-900 font-semibold' : '' }}">
            <i class="ri-home-5-line text-2xl leading-none"></i>
            <span class="text-[10px]">Beranda</span>
        </a>

        <!-- Histori / Izin -->
        <a href="{{ route('karyawan.izin') }}" class="flex flex-col items-center gap-1 text-gray-400 hover:text-slate-900 {{ Request::routeIs('karyawan.izin*') ? 'text-slate-900 font-semibold' : '' }}">
            <i class="ri-survey-line text-2xl leading-none"></i>
            <span class="text-[10px]">Izin</span>
        </a>

        <!-- Floating Action Button (Center) -->
        <div class="relative -top-6">
            <a href="{{ route('karyawan.presensi') }}" class="flex flex-col items-center justify-center w-14 h-14 rounded-xl bg-slate-900 text-white shadow-md shadow-slate-900/20 hover:bg-slate-800 transition-colors duration-300 {{ Request::routeIs('karyawan.presensi*') ? 'ring-2 ring-slate-300' : '' }}">
                <i class="ri-map-pin-user-line text-2xl"></i>
            </a>
            <span class="absolute -bottom-5 w-full text-center text-[10px] text-gray-500 font-medium">Presensi</span>
        </div>

        <!-- Riwayat -->
        <a href="{{ route('karyawan.history') }}" class="flex flex-col items-center gap-1 text-gray-400 hover:text-slate-900 {{ Request::routeIs('karyawan.history*') ? 'text-slate-900 font-semibold' : '' }}">
            <i class="ri-history-line text-2xl leading-none"></i>
            <span class="text-[10px]">Riwayat</span>
        </a>

        <!-- Menu/Logout -->
        <form method="POST" action="{{ route('logout.auth') }}" class="m-0 flex flex-col items-center gap-1 text-gray-400 hover:text-slate-900 cursor-pointer">
            @csrf
            <button type="submit" class="flex flex-col items-center gap-1 p-0 bg-transparent border-none">
                <i class="ri-logout-circle-r-line text-2xl leading-none"></i>
                <span class="text-[10px]">Keluar</span>
            </button>
        </form>

    </div>
</nav>
