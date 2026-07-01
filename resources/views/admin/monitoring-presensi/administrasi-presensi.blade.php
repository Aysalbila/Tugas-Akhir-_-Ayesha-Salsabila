<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __("Administrasi Presensi") }}
            </h2>
        </div>
    </x-slot>

    <div class="container mx-auto px-4 lg:px-8 pt-5 pb-10">
        <!-- Filter Form -->
        <div class="mb-6">
            <form action="{{ route('admin.administrasi-presensi') }}" method="get" class="flex flex-col md:flex-row gap-3 items-end">
                <div class="grid grid-cols-1 md:grid-cols-6 gap-3 w-full">
                    <div class="form-control w-full">
                        <label class="label pt-0 pb-1"><span class="text-xs font-semibold text-slate-500 uppercase">NIK</span></label>
                        <input type="text" name="nik" placeholder="NIK" class="input input-bordered h-[40px] min-h-[40px] w-full bg-white border-slate-200 focus:outline-none focus:border-slate-300 rounded-lg text-sm text-slate-600" value="{{ request()->nik }}" />
                    </div>
                    <div class="form-control w-full">
                        <label class="label pt-0 pb-1"><span class="text-xs font-semibold text-slate-500 uppercase">Nama Karyawan</span></label>
                        <input type="text" name="karyawan" placeholder="Nama Karyawan" class="input input-bordered h-[40px] min-h-[40px] w-full bg-white border-slate-200 focus:outline-none focus:border-slate-300 rounded-lg text-sm text-slate-600" value="{{ request()->karyawan }}" />
                    </div>
                    <div class="form-control w-full">
                        <label class="label pt-0 pb-1"><span class="text-xs font-semibold text-slate-500 uppercase">Departemen</span></label>
                        <select name="departemen" class="select select-bordered h-[40px] min-h-[40px] w-full bg-white border-slate-200 focus:outline-none focus:border-slate-300 rounded-lg text-sm text-slate-600 font-normal">
                            <option value="0">Semua Departemen</option>
                            @foreach ($departemen as $item)
                                <option value="{{ $item->id }}" {{ request()->departemen == $item->id ? "selected" : "" }}>{{ $item->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-control w-full">
                        <label class="label pt-0 pb-1"><span class="text-xs font-semibold text-slate-500 uppercase">Tanggal Awal</span></label>
                        <input type="date" name="tanggal_awal" class="input input-bordered h-[40px] min-h-[40px] w-full bg-white border-slate-200 focus:outline-none focus:border-slate-300 rounded-lg text-sm text-slate-600" value="{{ request()->tanggal_awal }}" />
                    </div>
                    <div class="form-control w-full">
                        <label class="label pt-0 pb-1"><span class="text-xs font-semibold text-slate-500 uppercase">Tanggal Akhir</span></label>
                        <input type="date" name="tanggal_akhir" class="input input-bordered h-[40px] min-h-[40px] w-full bg-white border-slate-200 focus:outline-none focus:border-slate-300 rounded-lg text-sm text-slate-600" value="{{ request()->tanggal_akhir }}" />
                    </div>
                    <div class="form-control w-full">
                        <label class="label pt-0 pb-1"><span class="text-xs font-semibold text-slate-500 uppercase">Status</span></label>
                        <select name="status" class="select select-bordered h-[40px] min-h-[40px] w-full bg-white border-slate-200 focus:outline-none focus:border-slate-300 rounded-lg text-sm text-slate-600 font-normal">
                            <option value="0">Semua Status</option>
                            <option value="I" {{ request()->status == 'I' ? "selected" : "" }}>Izin</option>
                            <option value="S" {{ request()->status == 'S' ? "selected" : "" }}>Sakit</option>
                            <option value="C" {{ request()->status == 'C' ? "selected" : "" }}>Cuti</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn bg-slate-900 hover:bg-slate-800 border-none min-h-0 h-[40px] w-full md:w-[40px] rounded-lg shadow-sm flex items-center justify-center p-0 shrink-0 transition-colors">
                    <i class="ri-search-line text-white text-lg"></i>
                </button>
            </form>
        </div>
        
        <!-- Tabs Status -->
        <div class="flex flex-wrap gap-2 mb-4">
            <a href="{{ request()->fullUrlWithQuery(['status_approved' => '']) }}" class="btn min-h-0 h-10 px-5 border-none shadow-sm rounded-xl font-bold {{ request('status_approved') === null || request('status_approved') === '' ? 'bg-indigo-600 hover:bg-indigo-700 text-white' : 'bg-white hover:bg-slate-50 text-slate-600' }}">
                Semua Data
            </a>
            <a href="{{ request()->fullUrlWithQuery(['status_approved' => '0']) }}" class="btn min-h-0 h-10 px-5 border-none shadow-sm rounded-xl font-semibold {{ request('status_approved') === '0' ? 'bg-amber-500 hover:bg-amber-600 text-white' : 'bg-white hover:bg-slate-50 text-slate-600' }}">
                <i class="ri-time-line text-lg {{ request('status_approved') === '0' ? 'text-white' : 'text-slate-400' }}"></i> Menunggu
            </a>
            <a href="{{ request()->fullUrlWithQuery(['status_approved' => '1']) }}" class="btn min-h-0 h-10 px-5 border-none shadow-sm rounded-xl font-semibold {{ request('status_approved') === '1' ? 'bg-emerald-500 hover:bg-emerald-600 text-white' : 'bg-white hover:bg-slate-50 text-slate-600' }}">
                <i class="ri-check-line text-lg {{ request('status_approved') === '1' ? 'text-white' : 'text-slate-400' }}"></i> Disetujui
            </a>
            <a href="{{ request()->fullUrlWithQuery(['status_approved' => '2']) }}" class="btn min-h-0 h-10 px-5 border-none shadow-sm rounded-xl font-semibold {{ request('status_approved') === '2' ? 'bg-red-500 hover:bg-red-600 text-white' : 'bg-white hover:bg-slate-50 text-slate-600' }}">
                <i class="ri-close-line text-lg {{ request('status_approved') === '2' ? 'text-white' : 'text-slate-400' }}"></i> Ditolak
            </a>
        </div>

        <div class="w-full rounded-xl bg-white border border-slate-200 shadow-sm overflow-hidden">
            <table class="table w-full table-fixed border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-white">
                        <th class="py-3.5 px-4 text-xs font-semibold text-slate-500 uppercase tracking-wider text-left w-[20%]">
                            <div class="flex items-center gap-1 cursor-pointer">Karyawan <i class="ri-expand-up-down-fill text-slate-400"></i></div>
                        </th>
                        <th class="py-3.5 px-4 text-xs font-semibold text-slate-500 uppercase tracking-wider text-left w-[13%]">Departemen</th>
                        <th class="py-3.5 px-4 text-xs font-semibold text-slate-500 uppercase tracking-wider text-left w-[18%]">Tgl. Pengajuan</th>
                        <th class="py-3.5 px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider text-center w-[9%]">Status</th>
                        <th class="py-3.5 px-4 text-xs font-semibold text-slate-500 uppercase tracking-wider text-left w-[20%]">Keterangan</th>
                        <th class="py-3.5 px-4 text-xs font-semibold text-slate-500 uppercase tracking-wider text-center w-[20%]">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pengajuan as $value => $item)
                        <tr class="hover:bg-slate-50 border-b border-slate-100 transition-colors group">
                            <td class="px-4 py-4">
                                <div class="flex flex-col min-w-0">
                                    <span class="text-sm font-bold text-slate-800 truncate" title="{{ $item->nama_karyawan }}">{{ $item->nama_karyawan }}</span>
                                    <span class="text-xs font-medium text-slate-400 font-mono mt-0.5">{{ $item->nik }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-4 text-sm text-slate-600 truncate" title="{{ $item->nama_departemen }}">{{ $item->nama_departemen }}</td>
                            <td class="px-4 py-4 text-sm font-medium text-slate-700">
                                @php
                                    \Carbon\Carbon::setLocale('id');
                                    $tgl = \Carbon\Carbon::parse($item->tanggal_pengajuan)->translatedFormat("d M Y");
                                    if ($item->tanggal_selesai && $item->tanggal_selesai != $item->tanggal_pengajuan) {
                                        $tgl .= " - " . \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat("d M Y");
                                    }
                                @endphp
                                <span class="block truncate" title="{{ $tgl }}">{{ $tgl }}</span>
                            </td>
                            <td class="px-3 py-4 text-center">
                                @if ($item->status == "I")
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-600 border border-indigo-100">
                                        <i class="ri-briefcase-4-line"></i> Izin
                                    </span>
                                @elseif ($item->status == "S")
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-100">
                                        <i class="ri-hospital-line"></i> Sakit
                                    </span>
                                @elseif ($item->status == "C")
                                    <div class="flex flex-col items-center gap-0.5">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-50 text-blue-600 border border-blue-100">
                                            <i class="ri-calendar-2-line"></i> Cuti
                                        </span>
                                        @if($item->jenis_cuti)
                                        <span class="text-[10px] font-bold text-blue-500 truncate max-w-full">{{ucwords($item->jenis_cuti)}}</span>
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-sm text-slate-500 italic truncate" title="{{ $item->keterangan }}">"{{ $item->keterangan }}"</td>
                            <td class="px-4 py-4">
                                <div class="flex items-center justify-center gap-1.5 flex-wrap">
                                @if ($item->status_approved == 0)
                                    <button onclick="return terima_button('{{ $item->id }}', '{{ $item->nama_karyawan }}', '{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d-m-Y') }}', 'terima')" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200 hover:bg-emerald-100 cursor-pointer transition-colors">
                                        <i class="ri-check-line text-sm"></i> Setujui
                                    </button>
                                    <button onclick="return tolak_button('{{ $item->id }}', '{{ $item->nama_karyawan }}', '{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d-m-Y') }}', 'tolak')" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-bold bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 cursor-pointer transition-colors">
                                        <i class="ri-close-line text-sm"></i> Tolak
                                    </button>
                                @elseif ($item->status_approved == 1)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-100">
                                        <i class="ri-checkbox-circle-fill"></i> Disetujui
                                    </span>
                                    <div class="tooltip tooltip-top" data-tip="Batalkan">
                                        <button onclick="return batal_button('{{ $item->id }}', '{{ $item->nama_karyawan }}', '{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d-m-Y') }}', 'batal')" class="w-7 h-7 flex items-center justify-center rounded-lg bg-slate-100 text-slate-400 hover:bg-red-50 hover:text-red-500 cursor-pointer transition-colors">
                                            <i class="ri-arrow-go-back-line text-sm"></i>
                                        </button>
                                    </div>
                                @elseif ($item->status_approved == 2)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-bold bg-red-50 text-red-600 border border-red-100">
                                        <i class="ri-close-circle-fill"></i> Ditolak
                                    </span>
                                    <div class="tooltip tooltip-top" data-tip="Batalkan">
                                        <button onclick="return batal_button('{{ $item->id }}', '{{ $item->nama_karyawan }}', '{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d-m-Y') }}', 'batal')" class="w-7 h-7 flex items-center justify-center rounded-lg bg-slate-100 text-slate-400 hover:bg-red-50 hover:text-red-500 cursor-pointer transition-colors">
                                            <i class="ri-arrow-go-back-line text-sm"></i>
                                        </button>
                                    </div>
                                @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    @if($pengajuan->isEmpty())
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-slate-500 text-sm">Belum ada data pengajuan presensi.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
            
            @if($pengajuan->hasPages())
                <div class="px-6 py-4 bg-white flex flex-col md:flex-row items-center justify-between">
                    <div class="text-xs font-semibold text-slate-500 mb-4 md:mb-0">
                        Menampilkan {{ $pengajuan->firstItem() ?? 0 }} - {{ $pengajuan->lastItem() ?? 0 }} dari {{ $pengajuan->total() }} data
                    </div>
                    <div>
                        {{ $pengajuan->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        

        

        function terima_button(id, karyawan, tanggal, ajuan) {
            Swal.fire({
                title: 'Pengajuan Diterima',
                html: "<p>Apakah Anda menerima pengajuan Izin / Sakit / Cuti ini?</p>" +
                    "<div class='divider'></div>" +
                    "<div class='flex flex-col'>" +
                    "<b>Karyawan: " + karyawan + "</b>" +
                    "<b>Tanggal Pengajuan: " + tanggal + "</b>" +
                    "</div>",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#6419E6',
                cancelButtonColor: '#F87272',
                confirmButtonText: 'Terima',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "post",
                        url: "{{ route("admin.administrasi-presensi.persetujuan") }}",
                        data: {
                            "_token": "{{ csrf_token() }}",
                            "id": id,
                            "ajuan": ajuan
                        },
                        success: function(response) {
                            Swal.fire({
                                title: 'Berhasil',
                                text: response.message,
                                icon: 'success',
                                confirmButtonColor: '#6419E6',
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    location.reload();
                                }
                            });
                        },
                        error: function(response) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: response.responseJSON.message
                            })
                        }
                    });
                }
            })
        }

        function tolak_button(id, karyawan, tanggal, ajuan) {
            Swal.fire({
                title: 'Pengajuan Ditolak',
                html: "<p>Apakah Anda menolak pengajuan Izin / Sakit / Cuti ini?</p>" +
                    "<div class='divider'></div>" +
                    "<div class='flex flex-col'>" +
                    "<b>Karyawan: " + karyawan + "</b>" +
                    "<b>Tanggal Pengajuan: " + tanggal + "</b>" +
                    "</div>",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#6419E6',
                cancelButtonColor: '#F87272',
                confirmButtonText: 'Tolak',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "post",
                        url: "{{ route("admin.administrasi-presensi.persetujuan") }}",
                        data: {
                            "_token": "{{ csrf_token() }}",
                            "id": id,
                            "ajuan": ajuan
                        },
                        success: function(response) {
                            Swal.fire({
                                title: 'Berhasil',
                                text: response.message,
                                icon: 'success',
                                confirmButtonColor: '#6419E6',
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    location.reload();
                                }
                            });
                        },
                        error: function(response) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: response.responseJSON.message
                            })
                        }
                    });
                }
            })
        }

        function batal_button(id, karyawan, tanggal, ajuan) {
            Swal.fire({
                title: 'Pengajuan Dibatalkan',
                html: "<p>Apakah Anda membatalkan pengajuan Izin / Sakit / Cuti ini?</p>" +
                    "<div class='divider'></div>" +
                    "<div class='flex flex-col'>" +
                    "<b>Karyawan: " + karyawan + "</b>" +
                    "<b>Tanggal Pengajuan: " + tanggal + "</b>" +
                    "</div>",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#6419E6',
                cancelButtonColor: '#F87272',
                confirmButtonText: 'Batalkan',
                cancelButtonText: 'Cancel',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "post",
                        url: "{{ route("admin.administrasi-presensi.persetujuan") }}",
                        data: {
                            "_token": "{{ csrf_token() }}",
                            "id": id,
                            "ajuan": ajuan
                        },
                        success: function(response) {
                            Swal.fire({
                                title: 'Berhasil',
                                text: response.message,
                                icon: 'success',
                                confirmButtonColor: '#6419E6',
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    location.reload();
                                }
                            });
                        },
                        error: function(response) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: response.responseJSON.message
                            })
                        }
                    });
                }
            })
        }
    </script>
</x-app-layout>
