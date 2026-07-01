<div class="px-5 md:px-12 pt-8 pb-4 flex justify-between items-center">
    <!-- User / Profile button -->
    <a href="{{ route("karyawan.profile") }}" class="bg-white/80 backdrop-blur-md px-4 py-2 rounded-full flex items-center gap-2 shadow-sm font-semibold text-slate-700 hover:bg-white transition">
        <div class="w-8 h-8 rounded-full overflow-hidden bg-blue-100 flex items-center justify-center text-blue-600 border border-blue-200">
            @if(Auth::guard("karyawan")->check() && Auth::guard("karyawan")->user()->foto)
                <img src="{{ asset("storage/unggah/karyawan/" . Auth::guard("karyawan")->user()->foto) }}" class="w-full h-full object-cover"/>
            @else
                <i class="ri-user-3-fill"></i>
            @endif
        </div>
        <span class="text-sm">{{ Auth::guard("karyawan")->user()->nama_lengkap ?? 'Profile' }}</span>
    </a>
</div>
