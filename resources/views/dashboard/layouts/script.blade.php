{{-- Script Argon --}}
<script src="{{ asset("js/argon-dashboard-tailwind.js") }}"></script>
<script src="{{ asset("js/dropdown.js") }}"></script>
<script src="{{ asset("js/fixed-plugin.js") }}"></script>
{{-- <script src="{{ asset("js/nav-pills.js") }}"></script> --> untuk halaman profile --}}
<script src="{{ asset("js/navbar-collapse.js") }}"></script>
<script src="{{ asset("js/navbar-sticky.js") }}"></script>
<script src="{{ asset("js/perfect-scrollbar.js") }}"></script>
<script src="{{ asset("js/sidenav-burger.js") }}"></script>
<script src="{{ asset("js/tooltips.js") }}"></script>

{{-- ChartJS --}}
<script src="{{ asset('vendor/chartjs/chart.min.js') }}"></script>

{{-- JQuery --}}
<script src="{{ asset('vendor/jquery/jquery.min.js') }}" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

{{-- DataTables --}}
<script src="{{ asset('vendor/datatables/dataTables.js') }}"></script>
<script src="{{ asset('vendor/datatables/dataTables.responsive.min.js') }}"></script>

{{-- Alphine Init --}}
<script src="{{ asset('js/init-alpine.js') }}"></script>

{{-- Sweetalert --}}
<script src="{{ asset('vendor/sweetalert2/sweetalert2.min.js') }}"></script>

<script>
    @if (session()->has("success"))
        Swal.fire({
            title: '<h3 class="font-bold">Berhasil!</h3>',
            text: '{{ session("success") }}',
            icon: 'success',
            buttonsStyling: false,
            confirmButtonText: 'Selesai',
            customClass: {
                popup: 'rounded-[2rem] shadow-2xl border border-slate-100',
                confirmButton: 'bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-3 px-8 rounded-xl shadow-lg transition-all',
                htmlContainer: 'text-slate-500 font-medium'
            }
        });
    @endif

    @if (session()->has("error"))
        Swal.fire({
            title: '<h3 class="font-bold">Gagal!</h3>',
            text: '{{ session("error") }}',
            icon: 'error',
            buttonsStyling: false,
            confirmButtonText: 'Tutup',
            customClass: {
                popup: 'rounded-[2rem] shadow-2xl border border-slate-100',
                confirmButton: 'bg-teal-500 hover:bg-teal-600 text-white font-bold py-3 px-8 rounded-xl shadow-lg transition-all',
                htmlContainer: 'text-slate-500 font-medium'
            }
        });
    @endif

    @if (session()->has("warning"))
        Swal.fire({
            title: '<h3 class="font-bold">Peringatan!</h3>',
            text: '{{ session("warning") }}',
            icon: 'warning',
            buttonsStyling: false,
            confirmButtonText: 'Tutup',
            customClass: {
                popup: 'rounded-[2rem] shadow-2xl border border-slate-100',
                confirmButton: 'bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 px-8 rounded-xl shadow-lg transition-all',
                htmlContainer: 'text-slate-500 font-medium'
            }
        });
    @endif

    @if (session()->has('login_success'))
        Swal.fire({
            title: '<h3 class="font-bold">Berhasil Login!</h3>',
            text: '{{ session("login_success") }}',
            icon: 'success',
            buttonsStyling: false,
            confirmButtonText: 'Lanjutkan',
            customClass: {
                popup: 'rounded-[2rem] shadow-2xl border border-slate-100',
                confirmButton: 'bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-3 px-8 rounded-xl shadow-lg transition-all',
                htmlContainer: 'text-slate-500 font-medium'
            }
        });
    @endif
</script>
