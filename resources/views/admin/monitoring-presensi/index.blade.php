<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __("Monitoring Presensi") }}
            </h2>
        </div>
    </x-slot>

    <div class="container mx-auto px-4 lg:px-8 pt-5 pb-10">
        <!-- Table Toolbar -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
            <div class="flex gap-3 w-full md:w-auto">
                <a href="{{ route('admin.monitoring-presensi') }}" class="btn bg-white hover:bg-slate-50 text-slate-600 border border-slate-200 rounded-lg font-medium shadow-sm flex items-center gap-2 min-h-0 h-10 px-4">
                    <i class="ri-refresh-line text-lg"></i> Refresh
                </a>
            </div>
            
            <form action="{{ route('admin.monitoring-presensi') }}" method="get" class="w-full md:w-auto flex flex-col md:flex-row gap-2 items-center">
                <select name="filter_status" class="select select-bordered h-[40px] min-h-[40px] w-full md:w-40 bg-white border-slate-200 focus:outline-none focus:border-slate-300 rounded-lg text-sm text-slate-600 font-normal">
                    <option value="">Semua Status</option>
                    <option value="tepat_waktu" {{ request()->filter_status == 'tepat_waktu' ? 'selected' : '' }}>Tepat Waktu</option>
                    <option value="terlambat" {{ request()->filter_status == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                    <option value="pulang_cepat" {{ request()->filter_status == 'pulang_cepat' ? 'selected' : '' }}>Pulang Cepat</option>
                </select>
                <div class="flex gap-2 w-full md:w-auto">
                    <input type="date" name="tanggal_presensi" class="input input-bordered h-[40px] min-h-[40px] w-full md:w-48 bg-white border-slate-200 focus:outline-none focus:border-slate-300 rounded-lg text-sm text-slate-600 font-normal" value="{{ request()->tanggal_presensi ? request()->tanggal_presensi : Carbon\Carbon::now()->format("Y-m-d") }}" />
                    <button type="submit" class="btn bg-slate-900 hover:bg-slate-800 border-none min-h-0 h-[40px] w-[40px] rounded-lg shadow-sm flex items-center justify-center p-0 cursor-pointer transition-colors shrink-0">
                        <i class="ri-search-line text-white text-lg"></i>
                    </button>
                </div>
            </form>
        </div>

        <div class="w-full overflow-x-auto rounded-xl bg-white border border-slate-200 shadow-sm">
            <table class="table w-full border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-white">
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider text-left w-16">No</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider text-left">
                            <div class="flex items-center gap-1 cursor-pointer">Karyawan <i class="ri-expand-up-down-fill text-slate-400"></i></div>
                        </th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider text-left">Jam Masuk</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider text-center">Lokasi Masuk</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider text-left">Jam Keluar</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider text-center">Lokasi Keluar</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider text-center">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($monitoring as $value => $item)
                        <tr class="hover:bg-slate-50 border-b border-slate-100 transition-colors group">
                            <td class="px-6 py-5 text-sm text-slate-500">{{ $monitoring->firstItem() + $value }}</td>
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-3">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-bold text-slate-800">{{ $item->nama_karyawan }}</span>
                                        <span class="text-xs font-medium text-slate-500 mt-0.5"><i class="ri-user-line mr-1"></i>{{ $item->nik }} &bull; <i class="ri-building-4-line mx-1"></i>{{ $item->nama_departemen }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5 text-sm font-bold text-slate-700">
                                {{ $item->jam_masuk }}
                            </td>
                            <td class="px-6 py-5 text-center">
                                @if ($item->lokasi_masuk)
                                    <label for="view_modal"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold cursor-pointer transition-all border border-slate-200 shadow-sm"
                                        onclick="return viewLokasi('lokasi_masuk', '{{ $item->nik }}')">
                                        <i class="ri-map-pin-line text-sm text-slate-500"></i> Lokasi
                                    </label>
                                @else
                                    <span class="text-slate-400 text-sm font-medium">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-5 text-sm font-bold text-slate-700">
                                @if ($item->jam_keluar)
                                    {{ $item->jam_keluar }}
                                @else
                                    <span class="inline-block rounded-md bg-red-500 text-white px-2.5 py-1 text-xs font-bold shadow-sm">Belum Presensi</span>
                                @endif
                            </td>
                            <td class="px-6 py-5 text-center">
                                @if ($item->lokasi_keluar)
                                    <label for="view_modal"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold cursor-pointer transition-all border border-slate-200 shadow-sm"
                                        onclick="return viewLokasi('lokasi_keluar', '{{ $item->nik }}')">
                                        <i class="ri-map-pin-line text-sm text-slate-500"></i> Lokasi
                                    </label>
                                @else
                                    <span class="text-slate-400 text-sm font-medium">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-5">
                                @php
                                    $jamMasuk = $lokasiKantor ? substr($lokasiKantor->jam_masuk, 0, 5) : '08:00';
                                    $jamPulang = $lokasiKantor ? substr($lokasiKantor->jam_pulang, 0, 5) : '17:00';
                                    $toleransiMasuk = $lokasiKantor ? $lokasiKantor->toleransi_masuk : 0;
                                    $toleransiPulang = $lokasiKantor ? $lokasiKantor->toleransi_pulang : 0;
                                    $batasMasuk = Carbon\Carbon::make($jamMasuk . ':00')->addMinutes($toleransiMasuk);
                                    $batasPulang = Carbon\Carbon::make($jamPulang . ':00')->subMinutes($toleransiPulang);
                                    $keteranganItems = [];

                                    // Cek terlambat masuk
                                    if ($item->jam_masuk > $batasMasuk->format('H:i:s')) {
                                        $masuk = Carbon\Carbon::make($item->jam_masuk);
                                        $diff = $masuk->diff($batasMasuk);
                                        if ($diff->format("%h") != 0) {
                                            $selisih = $diff->format("%h jam %I menit");
                                        } else {
                                            $selisih = $diff->format("%I menit");
                                        }
                                        $keteranganItems[] = ['type' => 'late', 'text' => "Terlambat {$selisih}"];
                                    }

                                    // Cek pulang cepat
                                    if ($item->jam_keluar && $item->jam_keluar < $batasPulang->format('H:i:s')) {
                                        $keluar = Carbon\Carbon::make($item->jam_keluar);
                                        $diff = $batasPulang->diff($keluar);
                                        if ($diff->format("%h") != 0) {
                                            $selisih = $diff->format("%h jam %I menit");
                                        } else {
                                            $selisih = $diff->format("%I menit");
                                        }
                                        $keteranganItems[] = ['type' => 'early', 'text' => "Pulang Cepat {$selisih}"];
                                    }
                                @endphp

                                @if (count($keteranganItems) > 0)
                                    <div class="flex flex-col gap-1.5 items-center">
                                        @foreach ($keteranganItems as $ket)
                                            @if ($ket['type'] === 'late')
                                                <div class="w-fit rounded-lg bg-red-500 px-3 py-1 text-white text-xs font-bold text-center shadow-sm">
                                                    {{ $ket['text'] }}</div>
                                            @elseif ($ket['type'] === 'early')
                                                <div class="w-fit rounded-lg bg-amber-500 px-3 py-1 text-white text-xs font-bold text-center shadow-sm">
                                                    {{ $ket['text'] }}</div>
                                            @endif
                                        @endforeach
                                    </div>
                                @else
                                    <div class="flex justify-center">
                                        <div class="w-fit rounded-lg bg-emerald-50 border border-emerald-100 px-3 py-1 text-emerald-600 text-xs font-bold text-center">Tepat Waktu</div>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    @if($monitoring->isEmpty())
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-500 text-sm">Belum ada data monitoring presensi.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
            
            @if($monitoring->hasPages())
                <div class="px-6 py-4 bg-white flex flex-col md:flex-row items-center justify-between">
                    <div class="text-xs font-semibold text-slate-500 mb-4 md:mb-0">
                        Menampilkan {{ $monitoring->firstItem() ?? 0 }} - {{ $monitoring->lastItem() ?? 0 }} dari {{ $monitoring->total() }} data
                    </div>
                    <div>
                        {{ $monitoring->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Awal Modal View Lokasi --}}
    <input type="checkbox" id="view_modal" class="modal-toggle" />
    <div class="modal" role="dialog">
        <div class="modal-box">
            <div class="mb-3 flex justify-between">
                <h3 class="judul-lokasi text-lg font-bold"></h3>
                <label for="view_modal" class="cursor-pointer">
                    <i class="ri-close-large-fill"></i>
                </label>
            </div>
            <div>
                <label class="form-control w-full">
                    <div class="label">
                        <span class="label-text font-semibold">
                            <span class="label-text font-semibold">Koordinat</span>
                            <span class="label-text-alt" id="loading_edit1"></span>
                        </span>
                    </div>
                    <input type="text" name="lokasi" placeholder="Lokasi"
                        class="input input-bordered w-full text-blue-700" readonly />
                    <div id="lokasi-map" class="mx-auto mt-3 h-80 w-full rounded-md"></div>
                </label>
            </div>
        </div>
    </div>
    {{-- Akhir Modal View Lokasi --}}

    <script>
        

        

        let lokasiMap = null;

        function maps(latitude, longitude) {
            // Destroy existing map if any
            if (lokasiMap) {
                lokasiMap.remove();
                lokasiMap = null;
            }

            lokasiMap = L.map('lokasi-map').setView([latitude, longitude], 17);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(lokasiMap);

            let marker = L.marker([latitude, longitude]).addTo(lokasiMap);
            marker.bindPopup("<b>Lokasi Presensi Karyawan</b>").openPopup();

            let circle = L.circle([{{ $lokasiKantor->latitude }}, {{ $lokasiKantor->longitude }}], {
                color: 'emerald',
                fillColor: '#f03',
                fillOpacity: 0.5,
                radius: {{ $lokasiKantor->radius }}
            }).addTo(lokasiMap);

            // Fit bounds to show both employee marker and office radius
            let group = new L.featureGroup([marker, circle]);
            lokasiMap.fitBounds(group.getBounds().pad(0.2));
        }

        function viewLokasi(tipe, nik) {
            // Loading effect start
            let loading = `<span class="loading loading-dots loading-md text-purple-600"></span>`;
            $("#loading_edit1").html(loading);

            // Get selected date from form
            let tanggalPresensi = $("input[name='tanggal_presensi']").val();

            $.ajax({
                type: "post",
                url: "{{ route("admin.monitoring-presensi.lokasi") }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    "tipe": tipe,
                    "nik": nik,
                    "tanggal_presensi": tanggalPresensi,
                },
                success: function (data) {
                    let items = [];
                    $.each(data, function (key, val) {
                        items.push(val);
                    });

                    // Set friendly modal title
                    let judul = tipe === 'lokasi_masuk' ? 'Lokasi Masuk' : 'Lokasi Keluar';
                    $(".judul-lokasi").html(judul);
                    $("input[name='lokasi']").val(items[0]);

                    // Loading effect end
                    loading = "";
                    $("#loading_edit1").html(loading);

                    let lokasi = items[0].split(",");
                    maps(lokasi[0], lokasi[1]);
                }
            });
        }
    </script>
</x-app-layout>