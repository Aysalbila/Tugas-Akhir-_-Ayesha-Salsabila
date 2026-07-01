@extends("dashboard.layouts.main")

@section("css")
    <link href="{{ asset('vendor/tom-select/tom-select.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/flatpickr/flatpickr.min.css') }}">
    <link href="{{ asset('css/presensi-izin.css') }}" rel="stylesheet">
@endsection

@section("js")
    <script src="{{ asset('vendor/tom-select/tom-select.complete.min.js') }}"></script>
    <script src="{{ asset('vendor/flatpickr/flatpickr.min.js') }}"></script>
    <script src="{{ asset('vendor/flatpickr/l10n-id.js') }}"></script>
    <script>
        window.izinConfig = {
            searchRoute: "{{ route('karyawan.izin.search') }}",
            csrfToken: "{{ csrf_token() }}",
            sisaCuti: {{ $sisaCuti ?? 0 }},
            sessionSuccess: {!! session('success') ? json_encode(session('success')) : 'null' !!},
            sessionError: {!! session('error') ? json_encode(session('error')) : 'null' !!}
        };
    </script>
    <script src="{{ asset('js/presensi-izin.js') }}"></script>
@endsection

@section("container")
    <div class="max-w-5xl mx-auto mb-20 px-2 lg:px-4 mt-6">
        <div class="bg-white/80 backdrop-blur-md rounded-xl shadow-xl shadow-slate-200 border border-slate-200">
            <div class="px-6 md:px-10 pt-8 pb-4 flex w-full flex-col gap-y-4">
                <div class="flex justify-between items-center mb-2">
                    <h2 class="font-bold text-slate-800 text-xl md:text-2xl flex flex-col md:flex-row md:items-center gap-2 md:gap-4">
                        Data Izin / Sakit / Cuti
                        <span class="bg-slate-100 text-slate-700 text-xs md:text-sm font-bold px-3 py-1 rounded-lg border border-slate-200 flex items-center gap-1.5 w-fit mt-1 md:mt-0 shadow-sm">
                            <i class="ri-calendar-check-line text-lg"></i> Sisa Cuti Tahunan: {{ $sisaCuti ?? 0 }} Hari
                        </span>
                    </h2>
                    <button onclick="document.getElementById('modalPengajuan').showModal()" class="bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 rounded-md font-semibold shadow-md transition-all flex items-center gap-2 text-sm z-10 cursor-pointer">
                        <i class="ri-add-fill"></i> Pengajuan
                    </button>
                </div>

                {{-- Input Filter --}}
                <div class="flex flex-col md:flex-row gap-4 md:gap-6 w-full mt-2">
                    <div class="w-full md:w-1/2">
                        <label for="tahun" class="block text-[15px] font-bold text-slate-700 mb-2">Tahun</label>
                        <select name="tahun" id="tahun" class="w-full" required>
                            <option value="" disabled>Pilih Tahun</option>
                            @php
                                $tahunMulai = count($riwayatPengajuanPresensi) > 0 ? date("Y", strtotime($riwayatPengajuanPresensi[0]->tanggal_pengajuan)) : date("Y");
                            @endphp
                            @for ($tahun = $tahunMulai; $tahun <= date("Y"); $tahun++)
                                <option value="{{ $tahun }}" {{ date('Y') == $tahun ? 'selected' : '' }}>{{ $tahun }}</option>
                            @endfor
                        </select>
                    </div>
                    
                    <div class="w-full md:w-1/2">
                        <label for="bulan" class="block text-[15px] font-bold text-slate-700 mb-2">Bulan</label>
                        <select name="bulan" id="bulan" class="w-full" required>
                            <option value="" disabled>Pilih Bulan</option>
                            @foreach ($bulan as $value => $item)
                                <option value="{{ $value + 1 }}" {{ date('m') == ($value + 1) ? 'selected' : '' }}>{{ $item }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Tabel Data Izin / Sakit --}}
                <div id="searchPresensi" class="w-full px-0 md:px-4 pb-10 mt-6">
                    <div class="flex flex-col gap-3 my-5">
                        @forelse ($riwayatPengajuanPresensi as $item)
                            @php
                                \Carbon\Carbon::setLocale('id');
                                $tanggal = \Carbon\Carbon::parse($item->tanggal_pengajuan)->translatedFormat('d M Y');
                                if ($item->tanggal_selesai && $item->tanggal_selesai != $item->tanggal_pengajuan) {
                                    $tanggal .= ' - ' . \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d M Y');
                                }
                            @endphp
                            <div class="bg-slate-50 rounded-r-xl border-l-4 {{ $item->status == 'I' ? 'border-indigo-500' : ($item->status == 'C' ? 'border-emerald-500' : 'border-amber-500') }} p-4 shadow-sm flex flex-col justify-center">
                                <div class="flex justify-between items-center mb-2">
                                    <h4 class="font-bold text-slate-800 text-sm md:text-base">{{ $tanggal }}</h4>
                                    @if ($item->status_approved == 0)
                                        <span class="px-2 py-1 bg-slate-200 text-slate-600 rounded-md text-xs font-semibold">Pending</span>
                                    @elseif ($item->status_approved == 1)
                                        <span class="px-2 py-1 bg-emerald-100 text-emerald-600 rounded-md text-xs font-semibold">Disetujui</span>
                                    @elseif ($item->status_approved == 2)
                                        <span class="px-2 py-1 bg-red-100 text-red-600 rounded-md text-xs font-semibold">Ditolak</span>
                                    @endif
                                </div>
                                <div class="text-xs md:text-sm text-slate-600 font-medium">
                                    <span class="inline-block flex items-center justify-start gap-2">
                                        @if ($item->status == "I")
                                            <i class="ri-survey-line text-indigo-500 text-xl"></i>
                                            <span class="text-slate-800 font-bold">Izin</span>
                                        @elseif ($item->status == "S")
                                            <i class="ri-hospital-line text-amber-500 text-xl"></i>
                                            <span class="text-slate-800 font-bold">Sakit</span>
                                        @elseif ($item->status == "C")
                                            <i class="ri-calendar-2-line text-emerald-500 text-xl"></i>
                                            <span class="text-slate-800 font-bold">Cuti {{ $item->jenis_cuti ? '('.ucwords($item->jenis_cuti).')' : '' }}</span>
                                        @endif
                                    </span>
                                </div>
                                @if($item->keterangan)
                                <div class="text-xs md:text-sm text-slate-500 mt-2 italic shadow-inner bg-slate-100 p-2 rounded">
                                    "{{ $item->keterangan }}"
                                </div>
                                @endif
                            </div>
                        @empty
                            <div role="alert" class="alert alert-warning my-5 rounded-2xl">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0 stroke-current text-white" fill="none" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <span class="text-white font-medium">Tidak Ada Data Izin / Sakit / Cuti</span>
                            </div>
                        @endforelse
                    </div>
                    <div class="mx-3 mb-5 mt-4">
                        {{ $riwayatPengajuanPresensi->links('pagination::tailwind') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Pengajuan -->
    <dialog id="modalPengajuan" class="modal">
        <div class="modal-box max-w-lg p-0 rounded-3xl overflow-hidden shadow-2xl border border-slate-200/50 bg-white !overflow-visible">
            {{-- Header --}}
            <div class="bg-gradient-to-r from-slate-800 via-slate-900 to-slate-800 px-7 py-5 rounded-t-3xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-white/10 backdrop-blur-sm flex items-center justify-center">
                            <i class="ri-file-add-line text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-white">Pengajuan Baru</h3>
                            <p class="text-slate-400 text-xs mt-0.5">Ajukan izin, sakit, atau cuti</p>
                        </div>
                    </div>
                    <form method="dialog">
                        <button class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 flex items-center justify-center cursor-pointer transition-colors">
                            <i class="ri-close-line text-white text-lg"></i>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Body --}}
            <div class="px-7 py-6">
                <form action="{{ route('karyawan.izin.store') }}" method="POST" enctype="multipart/form-data" id="formPengajuan">
                    @csrf

                    {{-- Section: Jenis Pengajuan --}}
                    <div class="mb-5">
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-1.5 h-5 bg-indigo-500 rounded-full"></div>
                            <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider">Jenis Pengajuan</h4>
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-slate-600 mb-1.5 block">Pilih Jenis <span class="text-red-400">*</span></label>
                            @php $statusPengajuan = \App\Enums\StatusPengajuanPresensi::cases(); @endphp
                            <div class="relative">
                                <i class="ri-file-list-3-line absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 z-10"></i>
                                <select name="status" id="status_pengajuan" class="w-full rounded-full border border-slate-200 bg-slate-50/50 text-slate-700 py-2.5 pl-10 pr-4 focus:bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-400 focus:outline-none transition-all text-sm font-medium appearance-none" required>
                                    <option value="" disabled selected>Pilih Izin, Sakit, atau Cuti...</option>
                                    @foreach ($statusPengajuan as $item)
                                        <option value="{{ $item->value }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Jenis Cuti (Hanya muncul jika status == 'C') -->
                        <div id="jenis_cuti_container" style="display: none;" class="mt-3">
                            <label class="text-xs font-semibold text-slate-600 mb-1.5 block">Jenis Cuti <span class="text-red-400">*</span></label>
                            <div class="relative">
                                <i class="ri-calendar-event-line absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 z-10"></i>
                                <select name="jenis_cuti" id="jenis_cuti" class="w-full rounded-full border border-slate-200 bg-slate-50/50 text-slate-700 py-2.5 pl-10 pr-4 focus:bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-400 focus:outline-none transition-all text-sm font-medium appearance-none">
                                    <option value="" disabled selected>Pilih Jenis Cuti...</option>
                                    <option value="tahunan">Cuti Tahunan</option>
                                    <option value="melahirkan">Cuti Melahirkan</option>
                                    <option value="menikah">Cuti Menikah</option>
                                    <option value="sakit">Cuti Sakit Berkepanjangan</option>
                                    <option value="lainnya">Cuti Lainnya</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Section: Tanggal --}}
                    <div class="mb-5">
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-1.5 h-5 bg-emerald-500 rounded-full"></div>
                            <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider">Periode Pengajuan</h4>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="text-xs font-semibold text-slate-600 mb-1.5 block">Tanggal Mulai <span class="text-red-400">*</span></label>
                                <div class="relative">
                                    <i class="ri-calendar-line absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                    <input type="text" id="tanggal_pengajuan" name="tanggal_pengajuan" placeholder="Pilih tanggal..." class="w-full rounded-full border border-slate-200 bg-slate-50/50 text-slate-700 py-2.5 pl-10 pr-4 focus:bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-400 focus:outline-none transition-all text-sm font-medium" required />
                                </div>
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-slate-600 mb-1.5 block">Tanggal Selesai <span class="text-slate-400 text-[10px] font-normal">(Opsional)</span></label>
                                <div class="relative">
                                    <i class="ri-calendar-check-line absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                    <input type="text" id="tanggal_selesai" name="tanggal_selesai" placeholder="Pilih tanggal..." class="w-full rounded-full border border-slate-200 bg-slate-50/50 text-slate-700 py-2.5 pl-10 pr-4 focus:bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-400 focus:outline-none transition-all text-sm font-medium" />
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Section: Keterangan --}}
                    <div class="mb-2">
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-1.5 h-5 bg-amber-500 rounded-full"></div>
                            <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider">Keterangan</h4>
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-slate-600 mb-1.5 block">Alasan Pengajuan</label>
                            <div class="relative">
                                <textarea name="keterangan" rows="3" class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 text-slate-700 py-2.5 px-4 focus:bg-white focus:ring-2 focus:ring-indigo-100 focus:border-indigo-400 focus:outline-none transition-all text-sm font-medium resize-none" placeholder="Tulis alasan atau keterangan tambahan..."></textarea>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Footer --}}
            <div class="px-7 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-3 rounded-b-3xl">
                <form method="dialog">
                    <button class="btn btn-sm bg-white hover:bg-slate-100 text-slate-600 border border-slate-200 rounded-lg font-medium gap-1.5 h-10 px-4">
                        <i class="ri-close-line"></i> Batal
                    </button>
                </form>
                <button type="submit" form="formPengajuan" class="btn btn-sm bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-700 hover:to-indigo-600 text-white border-none rounded-lg font-medium shadow-md shadow-indigo-200 gap-1.5 h-10 px-6">
                    <i class="ri-send-plane-fill"></i> Kirim Pengajuan
                </button>
            </div>
        </div>
        <form method="dialog" class="modal-backdrop bg-slate-900/40 backdrop-blur-sm">
            <button class="cursor-default">Tutup</button>
        </form>
    </dialog>
@endsection
