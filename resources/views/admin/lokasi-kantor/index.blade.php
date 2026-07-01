<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __("Lokasi Kantor") }}
            </h2>
        </div>
    </x-slot>

    <div class="container mx-auto px-4 lg:px-8 pt-5 pb-10">
        <!-- Toolbar -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
            <div class="flex gap-3 w-full md:w-auto">
                <button onclick="openCreateModal()" class="btn bg-slate-900 hover:bg-slate-800 text-white border-none rounded-lg font-medium shadow-sm flex items-center gap-2 min-h-0 h-10 px-4 cursor-pointer">
                    <i class="ri-add-line text-lg"></i> Tambah Lokasi
                </button>
                <a href="{{ route('admin.lokasi-kantor') }}" class="btn bg-white hover:bg-slate-50 text-slate-600 border border-slate-200 rounded-lg font-medium shadow-sm flex items-center gap-2 min-h-0 h-10 px-4">
                    <i class="ri-refresh-line text-lg"></i> Refresh
                </a>
            </div>
        </div>
        {{-- Location Cards Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach ($lokasiKantor as $value => $item)
                <div
                    class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden hover:shadow-md transition-all group">
                    {{-- Mini Map Preview --}}
                    <div id="preview-map-{{ $item->id }}" class="w-full h-36 bg-slate-100 z-0 border-b border-slate-100"></div>

                    <div class="p-5">
                        <div class="flex items-start justify-between mb-3">
                            <div>
                                <h3 class="font-bold text-lg text-slate-800 flex items-center gap-2">
                                    <i class="ri-map-pin-2-fill text-slate-400"></i> {{ $item->kota }}
                                </h3>
                                <p class="text-sm text-slate-500 mt-1 line-clamp-2">{{ $item->alamat }}</p>
                            </div>
                            @if ($item->is_used)
                                <span
                                    class="shrink-0 inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-emerald-50 text-emerald-600 border border-emerald-100 text-xs font-bold shadow-sm">
                                    <i class="ri-checkbox-circle-fill text-emerald-500"></i> Aktif
                                </span>
                            @else
                                <span
                                    class="shrink-0 inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-slate-50 text-slate-500 border border-slate-200 text-xs font-bold shadow-sm">
                                    <i class="ri-close-circle-fill text-slate-400"></i> Nonaktif
                                </span>
                            @endif
                        </div>

                        {{-- Coords Info --}}
                        <div class="flex gap-2 mb-3 mt-4">
                            <div class="flex-1 bg-slate-50 rounded-lg px-2 py-2 text-center border border-slate-100">
                                <p class="text-[10px] uppercase tracking-widest text-slate-500 font-bold">Lat</p>
                                <p class="text-xs font-mono font-bold text-slate-700">{{ $item->latitude }}</p>
                            </div>
                            <div class="flex-1 bg-slate-50 rounded-lg px-2 py-2 text-center border border-slate-100">
                                <p class="text-[10px] uppercase tracking-widest text-slate-500 font-bold">Lng</p>
                                <p class="text-xs font-mono font-bold text-slate-700">{{ $item->longitude }}</p>
                            </div>
                            <div class="flex-1 bg-slate-50 rounded-lg px-2 py-2 text-center border border-slate-100">
                                <p class="text-[10px] uppercase tracking-widest text-slate-500 font-bold">Rad</p>
                                <p class="text-xs font-mono font-bold text-slate-700">{{ $item->radius ?? '-' }}m</p>
                            </div>
                        </div>
                        <div class="flex gap-2 mb-5">
                            <div class="flex-1 bg-indigo-50 rounded-lg px-2 py-2 text-center border border-indigo-100 shadow-sm">
                                <p class="text-[10px] uppercase tracking-widest text-indigo-500 font-bold"><i
                                        class="ri-login-circle-line"></i> Masuk</p>
                                <p class="text-sm font-mono font-bold text-indigo-700 mt-0.5">
                                    {{ substr($item->jam_masuk ?? '08:00:00', 0, 5) }}</p>
                            </div>
                            <div class="flex-1 bg-emerald-50 rounded-lg px-2 py-2 text-center border border-emerald-100 shadow-sm">
                                <p class="text-[10px] uppercase tracking-widest text-emerald-500 font-bold"><i
                                        class="ri-logout-circle-line"></i> Pulang</p>
                                <p class="text-sm font-mono font-bold text-emerald-700 mt-0.5">
                                    {{ substr($item->jam_pulang ?? '17:00:00', 0, 5) }}</p>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="flex gap-2">
                            <button onclick="return edit_button('{{ $item->id }}')"
                                class="flex-1 inline-flex items-center justify-center gap-1.5 py-2.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-600 border border-amber-200 font-bold text-xs transition-colors shadow-sm">
                                <i class="ri-pencil-line text-sm"></i> Ubah
                            </button>
                            <button onclick="return delete_button('{{ $item->id }}', '{{ $item->kota }}')"
                                class="flex-1 inline-flex items-center justify-center gap-1.5 py-2.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 font-bold text-xs transition-colors shadow-sm">
                                <i class="ri-delete-bin-6-line text-sm"></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6 mb-4">
            {{ $lokasiKantor->links() }}
        </div>
    </div>

    {{-- ============ CREATE MODAL ============ --}}
    <dialog id="createModal" class="modal">
        <div class="modal-box max-w-2xl max-h-[90vh] overflow-y-auto bg-white rounded-2xl p-0">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-slate-50/50">
                <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2"><i
                        class="ri-map-pin-add-fill text-emerald-500"></i> Tambah Lokasi Kantor</h3>
                <button onclick="document.getElementById('createModal').close()"
                    class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-slate-200 text-slate-400 hover:text-slate-700 transition-colors">
                    <i class="ri-close-line text-xl"></i>
                </button>
            </div>
            <form action="{{ route("admin.lokasi-kantor.store") }}" method="POST" class="p-6 space-y-4">
                @csrf
                {{-- Map Picker --}}
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2"><i
                            class="ri-map-2-line text-emerald-500 mr-1"></i> Pilih Lokasi di Peta</label>
                    <div id="create-map"
                        class="w-full h-64 rounded-xl border-2 border-dashed border-slate-200 overflow-hidden z-0">
                    </div>
                    <p class="text-xs text-slate-400 mt-1.5"><i class="ri-information-line"></i> Klik pada peta untuk
                        menentukan titik lokasi kantor secara otomatis.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Kota <span
                                class="text-emerald-500">*</span></label>
                        <input type="text" name="kota" placeholder="Nama kota.."
                            class="w-full input input-bordered rounded-xl" value="{{ old("kota") }}" required />
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Radius (meter) <span
                                class="text-emerald-500">*</span></label>
                        <input type="number" min="0" name="radius" placeholder="Radius.."
                            class="w-full input input-bordered rounded-xl" value="{{ old("radius") }}" required />
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Alamat Lengkap <span
                            class="text-emerald-500">*</span></label>
                    <textarea name="alamat" placeholder="Alamat lengkap kantor.."
                        class="w-full textarea textarea-bordered rounded-xl" rows="2">{{ old("alamat") }}</textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Latitude <span
                                class="text-emerald-500">*</span></label>
                        <input type="text" name="latitude" id="create-lat" placeholder="Latitude"
                            class="w-full input input-bordered rounded-xl bg-slate-50 font-mono text-sm"
                            value="{{ old("latitude") }}" required readonly />
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Longitude <span
                                class="text-emerald-500">*</span></label>
                        <input type="text" name="longitude" id="create-lng" placeholder="Longitude"
                            class="w-full input input-bordered rounded-xl bg-slate-50 font-mono text-sm"
                            value="{{ old("longitude") }}" required readonly />
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Jam Masuk <span
                                class="text-emerald-500">*</span></label>
                        <input type="time" name="jam_masuk" value="08:00"
                            class="w-full input input-bordered rounded-xl font-mono" required />
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Jam Pulang <span
                                class="text-emerald-500">*</span></label>
                        <input type="time" name="jam_pulang" value="17:00"
                            class="w-full input input-bordered rounded-xl font-mono" required />
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Toleransi Masuk (Menit) <span
                                class="text-emerald-500">*</span></label>
                        <input type="number" min="0" name="toleransi_masuk" value="15"
                            class="w-full input input-bordered rounded-xl" required />
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Toleransi Pulang (Menit) <span
                                class="text-emerald-500">*</span></label>
                        <input type="number" min="0" name="toleransi_pulang" value="10"
                            class="w-full input input-bordered rounded-xl" required />
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Status Aktif <span
                            class="text-emerald-500">*</span></label>
                    <div class="flex gap-4">
                        <label
                            class="flex items-center gap-2 cursor-pointer px-4 py-2 rounded-xl border border-slate-200 hover:border-emerald-300 transition-colors has-[:checked]:bg-emerald-50 has-[:checked]:border-emerald-400">
                            <input type="radio" name="is_used" value="1"
                                class="radio radio-sm checked:bg-emerald-500" />
                            <span class="text-sm font-semibold text-slate-600">Aktif</span>
                        </label>
                        <label
                            class="flex items-center gap-2 cursor-pointer px-4 py-2 rounded-xl border border-slate-200 hover:border-slate-300 transition-colors has-[:checked]:bg-slate-50 has-[:checked]:border-slate-400">
                            <input type="radio" name="is_used" value="0" class="radio radio-sm" checked />
                            <span class="text-sm font-semibold text-slate-600">Nonaktif</span>
                        </label>
                    </div>
                </div>
                <button type="submit"
                    class="w-full py-3 bg-gradient-to-r from-emerald-500 to-teal-400 text-white rounded-xl font-bold shadow-md shadow-emerald-200 hover:shadow-lg transition-all flex items-center justify-center gap-2">
                    <i class="ri-save-line"></i> Simpan Lokasi
                </button>
            </form>
        </div>
        <form method="dialog" class="modal-backdrop"><button>close</button></form>
    </dialog>

    {{-- ============ EDIT MODAL ============ --}}
    <dialog id="editModal" class="modal">
        <div class="modal-box max-w-2xl max-h-[90vh] overflow-y-auto bg-white rounded-2xl p-0">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-slate-50/50">
                <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2"><i
                        class="ri-pencil-ruler-2-fill text-amber-500"></i> Ubah Lokasi Kantor</h3>
                <button onclick="document.getElementById('editModal').close()"
                    class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-slate-200 text-slate-400 hover:text-slate-700 transition-colors">
                    <i class="ri-close-line text-xl"></i>
                </button>
            </div>
            <form action="{{ route("admin.lokasi-kantor.update") }}" method="POST" class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="id" id="edit-id">
                {{-- Map Picker --}}
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2"><i
                            class="ri-map-2-line text-amber-500 mr-1"></i> Geser pin untuk memperbarui lokasi</label>
                    <div id="edit-map"
                        class="w-full h-64 rounded-xl border-2 border-dashed border-slate-200 overflow-hidden z-0">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Lokasi Kantor <span
                                class="text-emerald-500">*</span></label>
                        <input type="text" name="kota" id="edit-kota" placeholder="Nama kota.."
                            class="w-full input input-bordered rounded-xl" required />
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Radius (meter) <span
                                class="text-emerald-500">*</span></label>
                        <input type="number" min="0" name="radius" id="edit-radius" placeholder="Radius.."
                            class="w-full input input-bordered rounded-xl" required />
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Alamat Lengkap <span
                            class="text-emerald-500">*</span></label>
                    <textarea name="alamat" id="edit-alamat" placeholder="Alamat lengkap kantor.."
                        class="w-full textarea textarea-bordered rounded-xl" rows="2"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Latitude <span
                                class="text-emerald-500">*</span></label>
                        <input type="text" name="latitude" id="edit-lat" placeholder="Latitude"
                            class="w-full input input-bordered rounded-xl bg-slate-50 font-mono text-sm" required
                            readonly />
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Longitude <span
                                class="text-emerald-500">*</span></label>
                        <input type="text" name="longitude" id="edit-lng" placeholder="Longitude"
                            class="w-full input input-bordered rounded-xl bg-slate-50 font-mono text-sm" required
                            readonly />
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Jam Masuk <span
                                class="text-emerald-500">*</span></label>
                        <input type="time" name="jam_masuk" id="edit-masuk"
                            class="w-full input input-bordered rounded-xl font-mono" required />
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Jam Pulang <span
                                class="text-emerald-500">*</span></label>
                        <input type="time" name="jam_pulang" id="edit-pulang"
                            class="w-full input input-bordered rounded-xl font-mono" required />
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Toleransi Masuk (Menit) <span
                                class="text-emerald-500">*</span></label>
                        <input type="number" min="0" name="toleransi_masuk" id="edit-toleransi-masuk"
                            class="w-full input input-bordered rounded-xl" required />
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Toleransi Pulang (Menit) <span
                                class="text-emerald-500">*</span></label>
                        <input type="number" min="0" name="toleransi_pulang" id="edit-toleransi-pulang"
                            class="w-full input input-bordered rounded-xl" required />
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Status Aktif <span
                            class="text-emerald-500">*</span></label>
                    <div class="flex gap-4">
                        <label
                            class="flex items-center gap-2 cursor-pointer px-4 py-2 rounded-xl border border-slate-200 hover:border-emerald-300 transition-colors has-[:checked]:bg-emerald-50 has-[:checked]:border-emerald-400">
                            <input type="radio" name="is_used" value="1" id="edit-used-yes"
                                class="radio radio-sm checked:bg-emerald-500" />
                            <span class="text-sm font-semibold text-slate-600">Aktif</span>
                        </label>
                        <label
                            class="flex items-center gap-2 cursor-pointer px-4 py-2 rounded-xl border border-slate-200 hover:border-slate-300 transition-colors has-[:checked]:bg-slate-50 has-[:checked]:border-slate-400">
                            <input type="radio" name="is_used" value="0" id="edit-used-no" class="radio radio-sm" />
                            <span class="text-sm font-semibold text-slate-600">Nonaktif</span>
                        </label>
                    </div>
                </div>
                <button type="submit"
                    class="w-full py-3 bg-gradient-to-r from-amber-400 to-orange-400 text-white rounded-xl font-bold shadow-md shadow-amber-200 hover:shadow-lg transition-all flex items-center justify-center gap-2">
                    <i class="ri-refresh-line"></i> Perbarui Lokasi
                </button>
            </form>
        </div>
        <form method="dialog" class="modal-backdrop"><button>close</button></form>
    </dialog>

    <style>
        .leaflet-container {
            font-family: inherit;
        }

        .custom-marker {
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
        }
    </style>

    <script>
        // ---- Preview Maps on Cards ----
        document.addEventListener('DOMContentLoaded', function () {
            @foreach ($lokasiKantor as $item)
                    (function () {
                        let m = L.map('preview-map-{{ $item->id }}', { zoomControl: false, dragging: false, scrollWheelZoom: false, doubleClickZoom: false, attributionControl: false }).setView([{{ $item->latitude }}, {{ $item->longitude }}], 15);
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(m);
                        L.marker([{{ $item->latitude }}, {{ $item->longitude }}]).addTo(m);
                        @if($item->radius)
                            L.circle([{{ $item->latitude }}, {{ $item->longitude }}], { radius: {{ $item->radius }}, color: '#10b981', fillColor: '#10b981', fillOpacity: 0.15, weight: 2 }).addTo(m);
                        @endif
                })();
            @endforeach
        });

        // ---- Session Notifications ----
        
        

        // ---- CREATE MODAL MAP ----
        let createMap, createMarker;
        function openCreateModal() {
            document.getElementById('createModal').showModal();
            setTimeout(() => {
                if (createMap) { createMap.remove(); }
                createMap = L.map('create-map').setView([-6.2, 106.816], 12);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(createMap);
                createMap.on('click', function (e) {
                    let lat = e.latlng.lat.toFixed(7);
                    let lng = e.latlng.lng.toFixed(7);
                    document.getElementById('create-lat').value = lat;
                    document.getElementById('create-lng').value = lng;
                    if (createMarker) { createMap.removeLayer(createMarker); }
                    createMarker = L.marker([lat, lng], { draggable: true }).addTo(createMap);
                    createMarker.on('dragend', function (ev) {
                        let p = ev.target.getLatLng();
                        document.getElementById('create-lat').value = p.lat.toFixed(7);
                        document.getElementById('create-lng').value = p.lng.toFixed(7);
                    });
                });
            }, 300);
        }

        // ---- EDIT MODAL MAP ----
        let editMap, editMarker;
        function edit_button(id) {
            document.getElementById('editModal').showModal();
            $.ajax({
                type: "get",
                url: "{{ route('admin.lokasi-kantor.edit') }}",
                data: { "_token": "{{ csrf_token() }}", "id": id },
                success: function (data) {
                    document.getElementById('edit-id').value = data.id;
                    document.getElementById('edit-kota').value = data.kota;
                    document.getElementById('edit-alamat').value = data.alamat;
                    document.getElementById('edit-lat').value = data.latitude;
                    document.getElementById('edit-lng').value = data.longitude;
                    document.getElementById('edit-radius').value = data.radius;
                    document.getElementById('edit-masuk').value = data.jam_masuk ? data.jam_masuk.substring(0, 5) : '08:00';
                    document.getElementById('edit-pulang').value = data.jam_pulang ? data.jam_pulang.substring(0, 5) : '17:00';
                    document.getElementById('edit-toleransi-masuk').value = data.toleransi_masuk ?? 0;
                    document.getElementById('edit-toleransi-pulang').value = data.toleransi_pulang ?? 0;

                    if (data.is_used == 1) { document.getElementById('edit-used-yes').checked = true; }
                    else { document.getElementById('edit-used-no').checked = true; }

                    setTimeout(() => {
                        if (editMap) { editMap.remove(); }
                        editMap = L.map('edit-map').setView([data.latitude, data.longitude], 16);
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(editMap);
                        editMarker = L.marker([data.latitude, data.longitude], { draggable: true }).addTo(editMap);
                        if (data.radius) {
                            L.circle([data.latitude, data.longitude], { radius: data.radius, color: '#f59e0b', fillColor: '#f59e0b', fillOpacity: 0.15, weight: 2 }).addTo(editMap);
                        }
                        editMap.on('click', function (e) {
                            let lat = e.latlng.lat.toFixed(7);
                            let lng = e.latlng.lng.toFixed(7);
                            document.getElementById('edit-lat').value = lat;
                            document.getElementById('edit-lng').value = lng;
                            editMarker.setLatLng([lat, lng]);
                        });
                        editMarker.on('dragend', function (ev) {
                            let p = ev.target.getLatLng();
                            document.getElementById('edit-lat').value = p.lat.toFixed(7);
                            document.getElementById('edit-lng').value = p.lng.toFixed(7);
                        });
                    }, 300);
                }
            });
        }

        // ---- DELETE ----
        function delete_button(id, kota) {
            Swal.fire({
                title: 'Hapus Lokasi?',
                html: `<div class='text-left mt-3 bg-slate-50 p-4 rounded-xl border border-slate-100'>
                        <div><span class='text-slate-400 text-xs uppercase font-bold tracking-wider'>Lokasi</span><br/><span class='text-slate-800 font-bold'>${kota}</span></div>
                       </div>
                       <p class='text-sm text-teal-500 mt-3'><i class='ri-error-warning-line'></i> Data yang dihapus tidak dapat dipulihkan!</p>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f43f5e',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: '<i class="ri-delete-bin-6-line"></i> Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "post",
                        url: "{{ route('admin.lokasi-kantor.delete') }}",
                        data: { "_token": "{{ csrf_token() }}", "id": id },
                        success: function (response) {
                            Swal.fire({ title: 'Berhasil', text: response.message, icon: 'success', confirmButtonColor: '#10b981' })
                                .then(() => location.reload());
                        },
                        error: function (response) {
                            Swal.fire({ icon: 'error', title: 'Gagal', text: response.responseJSON.message });
                        }
                    });
                }
            })
        }
    </script>
</x-app-layout>