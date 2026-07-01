@extends("dashboard.layouts.main")

@section("container")
    <!-- Dashboard Header -->
    <div class="mb-6 md:mt-2">
        <h2 class="text-2xl font-bold text-slate-800">Dashboard Kehadiran</h2>
        <p class="text-slate-500 text-sm mt-1">Ringkasan aktivitas dan status presensi Anda bulan ini.</p>
    </div>

    <!-- Statistik Utama -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6 w-full">
        <!-- Rekap Hadir -->
        <div class="bg-white rounded-xl p-4 border border-slate-200 shadow-sm flex flex-col justify-center items-center hover:border-slate-300 transition-colors">
            <div class="w-12 h-12 rounded-full bg-blue-50 text-slate-700 flex items-center justify-center mb-3">
                <i class="ri-bar-chart-box-line text-2xl"></i>
            </div>
            <h4 class="text-2xl font-bold text-slate-800 leading-none mb-1">{{ $rekapPresensi->jml_kehadiran ? $rekapPresensi->jml_kehadiran : '0' }}</h4>
            <p class="text-[11px] uppercase tracking-wider text-slate-500 font-bold">Hari Hadir</p>
        </div>

        <!-- Rekap Sakit -->
        <div class="bg-white rounded-xl p-4 border border-slate-200 shadow-sm flex flex-col justify-center items-center hover:border-slate-300 transition-colors">
            <div class="w-12 h-12 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center mb-3">
                <i class="ri-hospital-line text-2xl"></i>
            </div>
            <h4 class="text-2xl font-bold text-slate-800 leading-none mb-1">{{ $rekapPengajuanPresensi->jml_sakit ? $rekapPengajuanPresensi->jml_sakit : '0' }}</h4>
            <p class="text-[11px] uppercase tracking-wider text-slate-500 font-bold">Hari Sakit</p>
        </div>

        <!-- Rekap Izin -->
        <div class="bg-white rounded-xl p-4 border border-slate-200 shadow-sm flex flex-col justify-center items-center hover:border-slate-300 transition-colors">
            <div class="w-12 h-12 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center mb-3">
                <i class="ri-survey-line text-2xl"></i>
            </div>
            <h4 class="text-2xl font-bold text-slate-800 leading-none mb-1">{{ $rekapPengajuanPresensi->jml_izin ? $rekapPengajuanPresensi->jml_izin : '0' }}</h4>
            <p class="text-[11px] uppercase tracking-wider text-slate-500 font-bold">Hari Izin</p>
        </div>

        <!-- Sisa Cuti -->
        <div class="bg-white rounded-xl p-4 border border-slate-200 shadow-sm flex flex-col justify-center items-center hover:border-slate-300 transition-colors">
            <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center mb-3">
                <i class="ri-calendar-check-line text-2xl"></i>
            </div>
            <h4 class="text-2xl font-bold text-slate-800 leading-none mb-1">{{ $sisaCuti }}</h4>
            <p class="text-[11px] uppercase tracking-wider text-slate-500 font-bold">Sisa Cuti</p>
        </div>
    </div>

    <!-- Jadwal & Status Hari Ini -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <!-- Jadwal Card -->
        <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200">
            <div class="flex items-center gap-2 mb-4 border-b border-slate-100 pb-3">
                <i class="ri-time-line text-slate-700"></i>
                <h3 class="font-bold text-slate-800">Jadwal Hari Ini</h3>
            </div>
            <div class="flex justify-around items-center pt-2">
                <div class="text-center">
                    <p class="text-xs font-semibold text-slate-400 mb-1 uppercase tracking-widest">Masuk</p>
                    <p class="text-2xl font-black text-slate-700">{{ $jamMasuk ?? '08:00' }}</p>
                </div>
                <div class="h-12 w-px bg-slate-200"></div>
                <div class="text-center">
                    <p class="text-xs font-semibold text-slate-400 mb-1 uppercase tracking-widest">Pulang</p>
                    <p class="text-2xl font-black text-slate-700">{{ $jamPulang ?? '17:00' }}</p>
                </div>
            </div>
        </div>

        <!-- Status Hari Ini Box -->
        <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200 flex flex-col justify-center">
            <div class="flex items-center gap-2 mb-4 border-b border-slate-100 pb-3">
                <i class="ri-radar-line text-slate-700"></i>
                <h3 class="font-bold text-slate-800">Status Presensi</h3>
            </div>
            @if ($presensiHariIni != null)
                <div class="flex items-center gap-4 bg-slate-50 border border-slate-200 p-4 rounded-xl">
                    <div class="w-12 h-12 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center shrink-0">
                        <i class="ri-checkbox-circle-fill text-2xl"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 mb-0.5">Sudah Presensi</h4>
                        <p class="text-xs text-slate-600 font-medium flex gap-2 mt-1">
                            <span>Masuk: <span class="font-bold bg-slate-200 px-1.5 py-0.5 rounded text-slate-800">{{ date("H:i", strtotime($presensiHariIni->jam_masuk)) }}</span></span>
                            @if ($presensiHariIni->jam_keluar != null)
                                <span>Pulang: <span class="font-bold bg-slate-200 px-1.5 py-0.5 rounded text-slate-800">{{ date("H:i", strtotime($presensiHariIni->jam_keluar)) }}</span></span>
                            @endif
                        </p>
                    </div>
                </div>
            @else
                <div class="flex items-center gap-4 bg-slate-50 border border-slate-200 p-4 rounded-xl">
                    <div class="w-12 h-12 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center shrink-0">
                        <i class="ri-error-warning-fill text-2xl"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 mb-0.5">Belum Presensi</h4>
                        <p class="text-xs text-slate-600 font-medium">Lakukan presensi pada menu di bawah.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Leaderboard Shortcut -->
    <div class="bg-gradient-to-r from-slate-900 to-slate-800 rounded-xl p-6 shadow-md border border-slate-900 text-white relative overflow-hidden flex items-center justify-between">
        <div class="relative z-10 w-full md:w-3/4">
            <div class="flex items-center gap-2 mb-2 text-slate-400">
                <i class="ri-trophy-line text-xl"></i>
                <span class="text-xs font-bold uppercase tracking-widest">{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</span>
            </div>
            <h3 class="font-bold text-white text-xl md:text-2xl mb-2">Leaderboard Kehadiran</h3>
            <p class="text-sm text-slate-300 mb-5 leading-relaxed">Lihat daftar karyawan dengan kehadiran tercepat hari ini. Bersaing sehat dan jadilah yang pertama!</p>
            <a href="{{ route('karyawan.history') }}" class="inline-flex items-center bg-white hover:bg-slate-50 text-slate-900 border border-slate-200 px-5 py-2.5 rounded-lg text-sm font-bold transition shadow-sm">
                Lihat Peringkat <i class="ri-arrow-right-line ml-1.5"></i>
            </a>
        </div>
        <div class="relative z-10 hidden md:block opacity-10 transform rotate-12 mr-10">
            <i class="ri-vip-crown-fill text-9xl text-white"></i>
        </div>
        <!-- Decorative bg -->
        <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-slate-700 rounded-full blur-3xl opacity-30 z-0"></div>
        <div class="absolute -top-24 -left-24 w-64 h-64 bg-slate-600 rounded-full blur-3xl opacity-20 z-0"></div>
    </div>
@endsection
