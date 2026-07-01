<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __("Dasbor Utama") }}
        </h2>
    </x-slot>

    <div class="px-5 pt-8 pb-10">
        <!-- New Visual Overview Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
            
            <!-- Hero Banner: spans 2 columns -->
            <div class="xl:col-span-2 relative overflow-hidden bg-gradient-to-br from-blue-700 to-indigo-800 rounded-xl p-6 text-white shadow-md border border-blue-600 group">
                <!-- Decorative Elements -->
                <div class="absolute -right-10 -top-10 w-48 h-48 bg-white/10 rounded-full blur-3xl group-hover:scale-110 transition-transform duration-700"></div>
                <div class="absolute right-40 -bottom-20 w-32 h-32 bg-blue-400/20 rounded-full blur-2xl group-hover:bg-blue-300/30 transition-colors duration-700"></div>
                <div class="absolute top-0 right-0 p-6 opacity-20">
                    <i class="ri-dashboard-3-line text-7xl"></i>
                </div>
                
                <div class="relative z-10 flex flex-col h-full justify-between">
                    <div>
                        <h2 class="text-xl font-bold mb-1 tracking-tight">Selamat Datang, Admin! 👋</h2>
                        <p class="text-blue-50 opacity-90 text-sm font-medium mb-4 max-w-md leading-relaxed">
                            Berikut adalah ringkasan monitoring presensi karyawan untuk <span class="font-bold underline">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>.
                        </p>
                    </div>
                    
                    <div class="flex items-center gap-4">
                        <div class="bg-white/10 rounded-lg p-4 border border-white/20 flex-1 hover:bg-white/20 transition-colors cursor-default">
                            <div class="flex items-center gap-2 mb-1">
                                <div class="bg-white/20 w-6 h-6 flex justify-center items-center rounded text-white">
                                    <i class="ri-team-line text-sm"></i>
                                </div>
                                <p class="text-blue-50 text-[10px] uppercase font-bold tracking-wider leading-none">Total Karyawan</p>
                            </div>
                            <div class="text-2xl font-bold tracking-tight">{{ $totalKaryawan ?? 0 }}</div>
                        </div>
                        <div class="bg-white/10 rounded-lg p-4 border border-white/20 flex-1 hover:bg-white/20 transition-colors cursor-default">
                            <div class="flex items-center gap-2 mb-1">
                                <div class="bg-white/20 w-6 h-6 flex justify-center items-center rounded text-white">
                                    <i class="ri-fingerprint-fill text-sm"></i>
                                </div>
                                <p class="text-blue-50 text-[10px] uppercase font-bold tracking-wider leading-none">Hadir Hari Ini</p>
                            </div>
                            <div class="text-2xl font-bold tracking-tight">{{ $rekapPresensi->jml_kehadiran ?? 0 }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Warning Card: Terlambat -->
            <div class="col-span-1 bg-white rounded-xl p-5 shadow-sm border border-slate-200 flex flex-col justify-between group transform hover:-translate-y-1 transition-all duration-300">
                <div class="flex justify-between items-start">
                    <div class="bg-red-50 text-red-600 w-10 h-10 rounded-lg flex items-center justify-center group-hover:rotate-6 transition-transform duration-300">
                        <i class="ri-time-line text-xl"></i>
                    </div>
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-xs font-semibold bg-red-50 text-red-600 border border-red-100">
                        <i class="ri-alert-line"></i> Atensi
                    </span>
                </div>
                <div class="mt-4">
                    <div class="text-3xl font-bold text-slate-800 tracking-tight mb-1">{{ $rekapPresensi->jml_terlambat ?? 0 }}</div>
                    <p class="text-slate-600 font-semibold text-xs uppercase tracking-wide">Karyawan Terlambat</p>
                    <p class="text-slate-400 text-[10px] mt-1">Berdasarkan presensi masuk.</p>
                </div>
            </div>

            <!-- Stats Stack: Izin & Sakit -->
            <div class="col-span-1 flex flex-col gap-4">
                <!-- Sakit -->
                <div class="flex-1 bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex items-center justify-between group transform hover:-translate-x-1 transition-all duration-300">
                    <div>
                        <p class="text-slate-500 font-semibold uppercase tracking-wide text-[10px] mb-1">Sedang Sakit</p>
                        <div class="text-3xl font-bold text-slate-800 tracking-tight">{{ $rekapPengajuanPresensi->jml_sakit ?? 0 }}</div>
                    </div>
                    <div class="bg-amber-50 text-amber-600 w-12 h-12 rounded-lg flex items-center justify-center group-hover:-rotate-6 transition-transform duration-300">
                        <i class="ri-hospital-line text-2xl"></i>
                    </div>
                </div>
                
                <!-- Izin -->
                <div class="flex-1 bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex items-center justify-between group transform hover:-translate-x-1 transition-all duration-300">
                    <div>
                        <p class="text-slate-500 font-semibold uppercase tracking-wide text-[10px] mb-1">Izin / Cuti</p>
                        <div class="text-3xl font-bold text-slate-800 tracking-tight">{{ ($rekapPengajuanPresensi->jml_izin ?? 0) + ($rekapPengajuanPresensi->jml_cuti ?? 0) }}</div>
                    </div>
                    <div class="bg-blue-50 text-blue-600 w-12 h-12 rounded-lg flex items-center justify-center group-hover:-rotate-6 transition-transform duration-300">
                        <i class="ri-briefcase-4-line text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Tabel Menunggu Persetujuan Izin/Sakit -->
        <div class="w-full mt-6 bg-white shadow-sm rounded-xl overflow-hidden text-gray-800 border border-slate-200">
            <div class="px-5 py-3 border-b border-slate-200 flex justify-between items-center bg-slate-50">
                <h3 class="font-bold text-sm text-slate-800 flex items-center gap-2">
                    <i class="ri-timer-line text-blue-600 text-lg"></i> Menunggu Persetujuan Izin/Sakit
                </h3>
                <a href="{{ route('admin.administrasi-presensi') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 transition-colors">Lihat Semua Data →</a>
            </div>
            <div class="overflow-x-auto p-4 sm:p-6">
                <table class="table w-full mb-0 border-collapse">
                    <thead class="text-gray-400 font-bold border-b border-gray-100 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="bg-transparent pl-0">Karyawan</th>
                            <th class="bg-transparent">Tipe</th>
                            <th class="bg-transparent">Tanggal</th>
                            <th class="bg-transparent">Keterangan</th>
                            <th class="bg-transparent text-right pr-0">Aksi Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengajuanPending as $item)
                        <tr class="hover:bg-slate-50 transition-colors border-b border-gray-50">
                            <td class="pl-0 py-4">
                                <div class="font-bold text-gray-800">{{ $item->nama_lengkap }}</div>
                                <div class="text-xs font-semibold text-slate-400 mt-0.5">{{ $item->jabatan }}</div>
                            </td>
                            <td class="py-4">
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold 
                                    {{ $item->status == 'I' ? 'bg-indigo-50 text-indigo-600' : ($item->status == 'C' ? 'bg-blue-50 text-blue-600' : 'bg-teal-50 text-teal-600') }}">
                                    <i class="{{ $item->status == 'I' ? 'ri-map-pin-user-line' : ($item->status == 'C' ? 'ri-calendar-2-line' : 'ri-hospital-line') }}"></i>
                                    {{ $item->status == 'I' ? 'IZIN' : ($item->status == 'C' ? 'CUTI ' . ($item->jenis_cuti ? '('.ucwords($item->jenis_cuti).')' : '') : 'SAKIT') }}
                                </div>
                            </td>
                            @php
                                $tglAwalStr = \Carbon\Carbon::parse($item->tanggal_pengajuan)->translatedFormat('d M Y');
                                $tglAkhirStr = $item->tanggal_selesai ? \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d M Y') : $tglAwalStr;
                                $tanggalStr = $tglAwalStr != $tglAkhirStr ? $tglAwalStr . ' - ' . $tglAkhirStr : $tglAwalStr;
                                $keteranganStr = addslashes(str_replace("\n", ' ', $item->keterangan ?: 'Tidak ada keterangan tambahan'));
                            @endphp
                            <td class="text-slate-600 font-medium py-4">
                                {{ $tanggalStr }}
                            </td>
                            <td class="text-slate-500 py-4 max-w-[200px] truncate text-sm italic">
                                "{{ $item->keterangan ?: 'Tidak ada keterangan tambahan' }}"
                            </td>
                            <td class="pr-0 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <div class="tooltip tooltip-top tooltip-success" data-tip="Setujui Pengajuan">
                                        <button onclick="approveOrReject('{{ $item->id }}', 'terima', '{{ addslashes($item->nama_lengkap) }}', '{{ $tanggalStr }}', '{{ $keteranganStr }}')" class="btn btn-sm bg-green-50 hover:bg-green-100 text-green-600 border border-green-200 shadow-sm rounded-md transition-all">
                                            <i class="ri-check-line text-lg"></i>
                                        </button>
                                    </div>
                                    <div class="tooltip tooltip-top tooltip-error" data-tip="Tolak Pengajuan">
                                        <button onclick="approveOrReject('{{ $item->id }}', 'tolak', '{{ addslashes($item->nama_lengkap) }}', '{{ $tanggalStr }}', '{{ $keteranganStr }}')" class="btn btn-sm bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 shadow-sm rounded-md transition-all">
                                            <i class="ri-close-line text-lg"></i>
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-12">
                                <div class="flex flex-col items-center justify-center text-slate-400">
                                    <i class="ri-checkbox-circle-line text-5xl text-emerald-200 mb-3"></i>
                                    <p class="font-medium text-slate-500 text-lg">Kerja Bagus!</p>
                                    <p class="text-sm">Tidak ada pengajuan izin atau sakit yang tertunda.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/sweetalert2/sweetalert2.min.js') }}"></script>
    <script>
        function approveOrReject(id, action, nama, tanggal, keterangan) {
            let config = action === 'terima' 
                ? { title: 'Setujui Pengajuan?', color: '#10b981', actionName: 'Menyetujui', icon: 'question' }
                : { title: 'Tolak Pengajuan?', color: '#f43f5e', actionName: 'Menolak', icon: 'warning' };
                
            Swal.fire({
                title: config.title,
                html: `<div class='text-left mt-3 bg-slate-50 p-4 rounded-xl border border-slate-100'>
                        <div class='mb-2'><span class='text-slate-400 text-xs uppercase font-bold tracking-wider'>Karyawan</span><br/><span class='text-slate-800 font-bold'>${nama}</span></div>
                        <div class='mb-2'><span class='text-slate-400 text-xs uppercase font-bold tracking-wider'>Tanggal</span><br/><span class='text-slate-800 font-bold'>${tanggal}</span></div>
                        <div><span class='text-slate-400 text-xs uppercase font-bold tracking-wider'>Keterangan</span><br/><span class='text-slate-600 italic'>"${keterangan}"</span></div>
                       </div>`,
                icon: config.icon,
                showCancelButton: true,
                confirmButtonColor: config.color,
                cancelButtonColor: '#94a3b8',
                confirmButtonText: `Ya, ${action}`,
                cancelButtonText: 'Batal',
                buttonsStyling: true,
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "post",
                        url: "{{ route('admin.administrasi-presensi.persetujuan') }}",
                        data: {
                            "_token": "{{ csrf_token() }}",
                            "id": id,
                            "ajuan": action
                        },
                        success: function(response) {
                            if(response.success) {
                                Swal.fire({
                                    title: 'Berhasil!',
                                    text: response.message,
                                    icon: 'success',
                                    confirmButtonColor: '#10b981'
                                }).then(() => location.reload());
                            } else {
                                Swal.fire('Gagal', response.message, 'error');
                            }
                        },
                        error: function(err) {
                            Swal.fire('Error', 'Terjadi kesalahan sistem.', 'error');
                        }
                    });
                }
            });
        }
    </script>
</x-app-layout>
