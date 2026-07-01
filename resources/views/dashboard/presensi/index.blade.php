@extends("dashboard.layouts.main")

@section("css")
    <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}" />
@endsection

@section("js")
    <script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>
    <script src="{{ asset('vendor/sweetalert2/sweetalert2.min.js') }}"></script>

    <script>

        let lokasi = document.getElementById('lokasi');
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(successCallback, errorCallBack);
        }

        function successCallback(position) {
            let latitude = position.coords.latitude;
            let longitude = position.coords.longitude;
            lokasi.value = latitude + ", " + longitude;

            let map = L.map('map').setView([latitude, longitude], 17);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(map);

            let marker = L.marker([latitude, longitude]).addTo(map);
            marker.bindPopup("<b>Anda berada di sini</b>").openPopup();

            let circle = L.circle([{{ $lokasiKantor->latitude }}, {{ $lokasiKantor->longitude }}], {
                color: '#0f172a',
                fillColor: '#0f172a',
                fillOpacity: 0.1,
                radius: {{ $lokasiKantor->radius }}
            }).addTo(map);
        }

        function errorCallBack(position) {
            //
        }

        let notifikasi_presensi_masuk = document.getElementById('notifikasi_presensi_masuk');
        let notifikasi_presensi_keluar = document.getElementById('notifikasi_presensi_keluar');
        let notifikasi_presensi_gagal_radius = document.getElementById('notifikasi_presensi_gagal_radius');
        $("#take-presensi").click(function() {
            $.ajax({
                type: "POST",
                url: "{{ route("karyawan.presensi.store") }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    image: null,
                    lokasi: lokasi.value,
                    jenis: $("input[name='presensi']").val(),
                },
                cache: false,
                success: function(res) {
                    if (res.status == 200) {
                        if (res.jenis_presensi == "masuk") {
                            notifikasi_presensi_masuk.play();
                        } else if (res.jenis_presensi == "keluar") {
                            notifikasi_presensi_keluar.play();
                        }
                        Swal.fire({
                            title: "Presensi",
                            text: res.message,
                            icon: "success",
                            confirmButtonText: "OK",
                            confirmButtonColor: "#4f46e5"
                        });
                        setTimeout("location.href='{{ route("karyawan.dashboard") }}'", 5000);

                    } else if (res.status == 500) {
                        if (res.jenis_error == "radius") {
                            notifikasi_presensi_gagal_radius.play();
                        }
                        Swal.fire({
                            title: "Presensi",
                            text: res.message,
                            icon: "error",
                            confirmButtonText: "OK",
                            confirmButtonColor: "#ef4444"
                        });
                    }
                }
            });
        });
    </script>
@endsection

@section("container")
    <div>
        <audio id="notifikasi_presensi_masuk">
            <source src="{{ asset("audio/notifikasi_presensi_masuk.mp3") }}" type="audio/mpeg">
        </audio>
        <audio id="notifikasi_presensi_keluar">
            <source src="{{ asset("audio/notifikasi_presensi_keluar.mp3") }}" type="audio/mpeg">
        </audio>
        <audio id="notifikasi_presensi_gagal_radius">
            <source src="{{ asset("audio/notifikasi_presensi_gagal_radius.mp3") }}" type="audio/mpeg">
        </audio>
        <div class="max-w-7xl mx-auto pb-10 w-full">
            
            <div class="bg-white rounded-[2rem] shadow-sm mb-6 p-4">
                <!-- Map Banner -->
                <div class="w-full h-56 md:h-80 rounded-[1.5rem] overflow-hidden mb-6 border border-gray-100">
                    <div id="map" class="w-full h-full z-0"></div>
                </div>

                <!-- Date & Time Row -->
                <div class="flex justify-between items-center px-2 text-slate-800 mb-6">
                    <div class="font-bold text-sm md:text-lg" id="current-date">
                        {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                    </div>
                    <div class="font-bold text-2xl md:text-3xl text-slate-800" id="current-time">
                        {{ \Carbon\Carbon::now()->format('H:i') }}
                    </div>
                </div>

                <!-- Action Button -->
                <div>
                    <input type="text" name="lokasi" id="lokasi" class="input input-primary" hidden>
                    
                    @if ($presensiKaryawan == null)
                        <input type="text" name="presensi" id="presensi" value="masuk" hidden>
                        <button id="take-presensi" class="w-full py-4 bg-slate-900 hover:bg-slate-800 rounded-full text-white font-semibold text-lg hover:-translate-y-0.5 transition-all outline-none flex justify-center items-center gap-2">
                            <i class="ri-fingerprint-line text-xl"></i> Presensi Masuk
                        </button>
                    @elseif ($presensiKaryawan->jam_keluar != null)
                        <button id="take-presensi" class="w-full py-4 bg-slate-200 text-slate-400 rounded-full font-semibold text-lg cursor-not-allowed outline-none flex justify-center items-center gap-2">
                            <i class="ri-check-double-line text-xl"></i> Selesai
                        </button>
                    @elseif ($presensiKaryawan != null)
                        @if (session('has_checked_in_this_session'))
                            <button class="w-full py-4 bg-amber-50 border border-amber-200 text-amber-700 rounded-full font-semibold text-lg cursor-not-allowed outline-none flex justify-center items-center gap-2" disabled>
                                <i class="ri-lock-line text-xl"></i> Harap Logout & Login Lagi
                            </button>
                            <p class="text-xs text-center text-amber-600 mt-2 font-medium">
                                <i class="ri-information-line"></i> Anda harus logout dan login kembali untuk melakukan presensi pulang.
                            </p>
                        @else
                            <input type="text" name="presensi" id="presensi" value="keluar" hidden>
                            <button id="take-presensi" class="w-full py-4 bg-slate-900 hover:bg-slate-800 rounded-full text-white font-semibold text-lg hover:-translate-y-0.5 transition-all outline-none flex justify-center items-center gap-2">
                                <i class="ri-fingerprint-line text-xl"></i> Presensi Pulang
                            </button>
                        @endif
                    @endif
                </div>
            </div>

            <!-- Riwayat Button -->
            <div class="px-2 pb-10">
                <a href="javascript:;" id="open-riwayat" class="w-full inline-flex py-4 bg-white hover:bg-slate-50 border border-slate-200 rounded-[1.5rem] text-slate-900 font-bold text-sm md:text-base outline-none hover:-translate-y-0.5 transition-all justify-center items-center gap-2 shadow-sm">
                    <i class="ri-history-line text-lg text-slate-500"></i> Riwayat Presensi
                </a>
            </div>

            <!-- Bottom Sheet Modal (Popup) -->
            <div id="riwayat-backdrop" class="fixed inset-0 bg-slate-900/40 z-40 hidden opacity-0 transition-opacity duration-300"></div>
            <div id="riwayat-sheet" class="fixed inset-x-0 bottom-0 z-50 transform translate-y-full transition-transform duration-300 ease-out bg-slate-100 rounded-t-[2.5rem] shadow-[0_-10px_40px_rgba(0,0,0,0.1)] h-[85vh] flex flex-col md:max-w-4xl md:mx-auto md:w-full">
                <!-- Drag handle / header -->
                <div class="flex justify-center pt-4 pb-2 cursor-pointer touch-none" id="close-riwayat">
                    <div class="w-16 h-1.5 bg-gray-300 rounded-full"></div>
                </div>
                
                <!-- Inner Iframe -->
                <div class="flex-grow w-full relative bg-slate-100 overflow-hidden rounded-t-3xl">
                    <iframe src="" data-src="{{ route('karyawan.history') }}?popup=true" class="absolute w-full h-full border-none" id="riwayat-iframe"></iframe>
                </div>
            </div>

        </div>

        <script>
            // Live clock
            setInterval(() => {
                const now = new Date();
                const timeString = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }).replace('.', ':');
                document.getElementById('current-time').innerText = timeString;
            }, 1000);

            // Popup Logic
            const openBtn = document.getElementById('open-riwayat');
            const closeBtn = document.getElementById('close-riwayat');
            const backdrop = document.getElementById('riwayat-backdrop');
            const sheet = document.getElementById('riwayat-sheet');
            const iframe = document.getElementById('riwayat-iframe');

            function openPopup() {
                // Lazy load iframe
                if(!iframe.getAttribute('src')) {
                    iframe.setAttribute('src', iframe.dataset.src);
                }
                
                backdrop.classList.remove('hidden');
                setTimeout(() => {
                    backdrop.classList.remove('opacity-0');
                    backdrop.classList.add('opacity-100');
                    sheet.classList.remove('translate-y-full');
                }, 10);
            }

            function closePopup() {
                sheet.classList.add('translate-y-full');
                backdrop.classList.remove('opacity-100');
                backdrop.classList.add('opacity-0');
                setTimeout(() => backdrop.classList.add('hidden'), 300);
            }

            openBtn.addEventListener('click', openPopup);
            closeBtn.addEventListener('click', closePopup);
            backdrop.addEventListener('click', closePopup);
        </script>
    </div>
@endsection
