@extends(request()->has("popup") ? "dashboard.layouts.popup" : "dashboard.layouts.main")

@section("css")
@endsection

@section("js")
@endsection

@section("container")
    <div class="max-w-4xl mx-auto mb-24 px-4 sm:px-6 mt-8">
        <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
            
            <!-- Header Section -->
            <div class="bg-slate-900 px-8 py-8 flex items-center justify-between">
                <div>
                    <h2 class="font-extrabold text-white text-2xl mb-1">Riwayat Kehadiran</h2>
                    <p class="text-slate-300 text-sm font-medium">Pantau aktivitas presensi Anda selama 7 hari terakhir</p>
                </div>
                <div class="hidden sm:flex w-12 h-12 bg-white/20 rounded-2xl items-center justify-center backdrop-blur-md">
                    <i class="ri-history-line text-2xl text-white"></i>
                </div>
            </div>

            <div class="px-6 md:px-8 pt-8 flex w-full flex-col gap-y-6">
                {{-- Container Data Riwayat --}}
                <div id="searchPresensi" class="w-full pb-8 transition-opacity duration-300 min-h-[300px] relative z-10">
                    <div class="flex flex-col gap-4 mt-2">
                        @forelse ($riwayatPresensi as $item)
                            @php
                                \Carbon\Carbon::setLocale('id');
                                $tanggalObj = \Carbon\Carbon::parse($item->tanggal_presensi);
                                $tanggal = $tanggalObj->translatedFormat('l, d F Y');
                                $isWeekend = $tanggalObj->isWeekend();
                            @endphp
                            <div class="group bg-white border border-slate-100 hover:border-slate-300 rounded-2xl p-5 shadow-sm hover:shadow-md transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 flex-shrink-0 {{ $isWeekend ? 'bg-amber-50 text-amber-500' : 'bg-emerald-50 text-slate-3000' }} rounded-xl flex items-center justify-center font-bold text-lg shadow-inner">
                                        {{ $tanggalObj->format('d') }}
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-slate-800 text-base mb-0.5">{{ $tanggal }}</h4>
                                        <div class="flex gap-2">
                                            @if ($item->jam_masuk != null)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-600">
                                                    <i class="ri-map-pin-user-line mr-1"></i> Selesai
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-400">
                                                    <i class="ri-calendar-close-line mr-1"></i> Kosong
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="flex gap-4 sm:gap-6 bg-slate-50 p-3 sm:p-4 rounded-xl sm:bg-transparent sm:p-0">
                                    <div class="flex flex-col justify-center">
                                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Masuk</span>
                                        <div class="flex items-center gap-1.5 font-bold text-slate-700">
                                            @if ($item->jam_masuk != null)
                                                <i class="ri-login-circle-line text-slate-500"></i> {{ date("H:i", strtotime($item->jam_masuk)) }}
                                            @else
                                                <span class="text-slate-400 text-sm">- : -</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="w-px h-10 bg-slate-200 hidden sm:block"></div>
                                    <div class="flex flex-col justify-center">
                                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Pulang</span>
                                        <div class="flex items-center gap-1.5 font-bold text-slate-700">
                                            @if ($item->jam_keluar != null)
                                                <i class="ri-logout-circle-line text-slate-500"></i> {{ date("H:i", strtotime($item->jam_keluar)) }}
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
                                <p class="text-slate-500 text-sm max-w-sm">Tidak ditemukan data kehadiran untuk periode yang Anda pilih. Silakan pilih bulan atu tahun yang berbeda.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
