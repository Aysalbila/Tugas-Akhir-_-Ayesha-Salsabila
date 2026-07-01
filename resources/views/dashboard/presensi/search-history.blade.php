<div class="flex flex-col gap-4 mt-2">
    @forelse ($data as $item)
        @php
            \Carbon\Carbon::setLocale('id');
            $tanggalObj = \Carbon\Carbon::parse($item->tanggal_presensi);
            $tanggal = $tanggalObj->translatedFormat('l, d F Y');
            $isWeekend = $tanggalObj->isWeekend();
        @endphp
        <div class="group bg-white border border-slate-100 hover:border-emerald-200 rounded-2xl p-5 shadow-sm hover:shadow-md transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 flex-shrink-0 {{ $isWeekend ? 'bg-amber-50 text-amber-500' : 'bg-emerald-50 text-emerald-500' }} rounded-xl flex items-center justify-center font-bold text-lg shadow-inner">
                    {{ $tanggalObj->format('d') }}
                </div>
                <div>
                    <h4 class="font-bold text-slate-800 text-base mb-0.5">{{ $tanggal }}</h4>
                    <div class="flex gap-2">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-600">
                            <i class="ri-map-pin-user-line mr-1"></i> Selesai
                        </span>
                    </div>
                </div>
            </div>
            <div class="flex gap-4 sm:gap-6 bg-slate-50 p-3 sm:p-4 rounded-xl sm:bg-transparent sm:p-0">
                <div class="flex flex-col justify-center">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Masuk</span>
                    <div class="flex items-center gap-1.5 font-bold text-slate-700">
                        <i class="ri-login-circle-line text-emerald-500"></i> {{ date("H:i", strtotime($item->jam_masuk)) }}
                    </div>
                </div>
                <div class="w-px h-10 bg-slate-200 hidden sm:block"></div>
                <div class="flex flex-col justify-center">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Pulang</span>
                    <div class="flex items-center gap-1.5 font-bold text-slate-700">
                        @if ($item->jam_keluar != null)
                            <i class="ri-logout-circle-line text-teal-500"></i> {{ date("H:i", strtotime($item->jam_keluar)) }}
                        @else
                            <span class="text-slate-400 text-sm">- : -</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="flex flex-col items-center justify-center py-12 px-4 text-center rounded-3xl bg-slate-50 border border-slate-100 border-dashed">
            <div class="w-20 h-20 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center text-4xl mb-4">
                <i class="ri-file-search-line"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-700 mb-1">Belum Ada Presensi</h3>
            <p class="text-slate-500 text-sm max-w-sm">Tidak ditemukan data kehadiran untuk periode yang Anda pilih. Silakan pilih bulan atau tahun yang berbeda.</p>
        </div>
    @endforelse
</div>
