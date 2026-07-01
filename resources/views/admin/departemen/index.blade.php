<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __("Data Departemen") }}
            </h2>
        </div>
    </x-slot>

    <div class="container mx-auto px-4 lg:px-8 pt-5 pb-10">
        <!-- Table Toolbar -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
            <div class="flex gap-3 w-full md:w-auto">
                <label for="create_modal" class="btn bg-slate-900 hover:bg-slate-800 text-white border-none rounded-lg font-medium shadow-sm flex items-center gap-2 min-h-0 h-10 px-4 cursor-pointer">
                    <i class="ri-add-line text-lg"></i> Tambah Departemen
                </label>
                <a href="{{ route('admin.departemen') }}" class="btn bg-white hover:bg-slate-50 text-slate-600 border border-slate-200 rounded-lg font-medium shadow-sm flex items-center gap-2 min-h-0 h-10 px-4">
                    <i class="ri-refresh-line text-lg"></i> Refresh
                </a>
            </div>
            
            <form action="{{ route('admin.departemen') }}" method="get" class="w-full md:w-auto flex gap-3 items-center">
                <div class="relative w-full md:w-80 h-[40px]">
                    <i class="ri-search-line absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
                    <input type="text" name="cari_departemen" placeholder="Cari nama atau kode departemen..." class="input input-bordered h-[40px] min-h-[40px] w-full pl-10 bg-white border-slate-200 focus:outline-none focus:border-slate-300 rounded-lg text-sm text-slate-600 font-normal" value="{{ request()->cari_departemen }}" />
                </div>
                <button type="submit" class="hidden"></button>
            </form>
        </div>

        <div class="w-full overflow-x-auto rounded-xl bg-white border border-slate-200 shadow-sm">
            <table class="table w-full border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-white">
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider text-left w-16">No</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider text-center w-32">Aksi</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider text-left">
                            <div class="flex items-center gap-1 cursor-pointer">Kode <i class="ri-expand-up-down-fill text-slate-400"></i></div>
                        </th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider text-left w-1/2">
                            <div class="flex items-center gap-1 cursor-pointer">Nama Departemen <i class="ri-expand-up-down-fill text-slate-400"></i></div>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($departemen as $value => $item)
                        <tr class="hover:bg-slate-50 border-b border-slate-100 transition-colors group">
                            <td class="px-6 py-5 text-sm text-slate-500">{{ $departemen->firstItem() + $value }}</td>
                            <td class="px-6 py-5">
                                <div class="flex justify-center gap-2">
                                    <div class="tooltip tooltip-top" data-tip="Edit">
                                        <label class="w-8 h-8 flex items-center justify-center rounded-lg bg-green-50 text-green-600 border border-green-200 hover:bg-green-100 cursor-pointer transition-colors shadow-sm" for="edit_button" onclick="return edit_button('{{ $item->id }}')">
                                            <i class="ri-edit-box-line"></i>
                                        </label>
                                    </div>
                                    <div class="tooltip tooltip-top" data-tip="Hapus">
                                        <button class="w-8 h-8 flex items-center justify-center rounded-lg bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 cursor-pointer transition-colors shadow-sm" onclick="return delete_button('{{ $item->id }}', '{{ $item->nama }}')">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <span class="bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded-lg text-sm font-bold border border-indigo-100 font-mono">{{ $item->kode }}</span>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-indigo-500 text-white flex items-center justify-center font-bold text-sm overflow-hidden shrink-0 shadow-sm">
                                        <i class="ri-building-4-line text-lg"></i>
                                    </div>
                                    <span class="text-sm font-bold text-slate-800">{{ $item->nama }}</span>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    @if($departemen->isEmpty())
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-slate-500 text-sm">Belum ada data departemen.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
            
            @if($departemen->hasPages())
                <div class="px-6 py-4 bg-white flex flex-col md:flex-row items-center justify-between">
                    <div class="text-xs font-semibold text-slate-500 mb-4 md:mb-0">
                        Menampilkan {{ $departemen->firstItem() ?? 0 }} - {{ $departemen->lastItem() ?? 0 }} dari {{ $departemen->total() }} data
                    </div>
                    <div>
                        {{ $departemen->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Awal Modal Create --}}
    <input type="checkbox" id="create_modal" class="modal-toggle" />
    <div class="modal" role="dialog">
        <div class="modal-box">
            <div class="mb-3 flex justify-between">
                <h3 class="text-lg font-bold">Tambah {{ $title }}</h3>
                <label for="create_modal" class="cursor-pointer">
                    <i class="ri-close-large-fill"></i>
                </label>
            </div>
            <div>
                <form action="{{ route("admin.departemen.store") }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <button type="reset" class="btn btn-neutral btn-sm">Reset</button>
                    <label class="form-control w-full">
                        <div class="label">
                            <span class="label-text font-semibold">
                                <span class="label-text font-semibold">Kode<span class="text-red-500">*</span></span>
                            </span>
                        </div>
                        <input type="text" name="kode" placeholder="Kode" class="input input-bordered w-full text-blue-700" value="{{ old("kode") }}" required />
                        @error("kode")
                            <div class="label">
                                <span class="label-text-alt text-sm text-error">{{ $message }}</span>
                            </div>
                        @enderror
                    </label>
                    <label class="form-control w-full">
                        <div class="label">
                            <span class="label-text font-semibold">
                                <span class="label-text font-semibold">Nama<span class="text-red-500">*</span></span>
                            </span>
                        </div>
                        <input type="text" name="nama" placeholder="Nama" class="input input-bordered w-full text-blue-700" value="{{ old("nama") }}" required />
                        @error("nama")
                            <div class="label">
                                <span class="label-text-alt text-sm text-error">{{ $message }}</span>
                            </div>
                        @enderror
                    </label>
                    <button type="submit" class="btn btn-success mt-3 w-full text-white">Simpan</button>
                </form>
            </div>
        </div>
    </div>
    {{-- Akhir Modal Create --}}

    {{-- Awal Modal Edit --}}
    <input type="checkbox" id="edit_button" class="modal-toggle" />
    <div class="modal" role="dialog">
        <div class="modal-box">
            <div class="mb-3 flex justify-between">
                <h3 class="text-lg font-bold">Ubah {{ $title }}</h3>
                <label for="edit_button" class="cursor-pointer">
                    <i class="ri-close-large-fill"></i>
                </label>
            </div>
            <div>
                <form action="{{ route("admin.departemen.update") }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="text" name="id" hidden>
                    <label class="form-control w-full">
                        <div class="label">
                            <span class="label-text font-semibold">Kode<span class="text-red-500">*</span></span>
                            <span class="label-text-alt" id="loading_edit1"></span>
                        </div>
                        <input type="text" name="kode" placeholder="Kode" class="input input-bordered w-full text-blue-700" required />
                        @error("kode")
                            <div class="label">
                                <span class="label-text-alt text-sm text-error">{{ $message }}</span>
                            </div>
                        @enderror
                    </label>
                    <label class="form-control w-full">
                        <div class="label">
                            <span class="label-text font-semibold">Nama<span class="text-red-500">*</span></span>
                            <span class="label-text-alt" id="loading_edit2"></span>
                        </div>
                        <input type="text" name="nama" placeholder="Nama" class="input input-bordered w-full text-blue-700" required />
                        @error("nama")
                            <div class="label">
                                <span class="label-text-alt text-sm text-error">{{ $message }}</span>
                            </div>
                        @enderror
                    </label>
                    <button type="submit" class="btn btn-warning mt-3 w-full text-slate-700">Perbarui</button>
                </form>
            </div>
        </div>
    </div>
    {{-- Akhir Modal Edit --}}

    <script>
        

        

        function edit_button(id) {
            // Loading effect start
            let loading = `<span class="loading loading-dots loading-md text-purple-600"></span>`;
            $("#loading_edit1").html(loading);
            $("#loading_edit2").html(loading);

            $.ajax({
                type: "get",
                url: "{{ route('admin.departemen.edit') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    "id": id
                },
                success: function(data) {
                    // console.log(data);
                    let items = [];
                    $.each(data, function(key, val) {
                        items.push(val);
                    });

                    $("input[name='id']").val(items[0]);
                    $("input[name='kode']").val(items[1]);
                    $("input[name='nama']").val(items[2]);


                    // Loading effect end
                    loading = "";
                    $("#loading_edit1").html(loading);
                    $("#loading_edit2").html(loading);
                }
            });
        }

        function delete_button(id, nama) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                html: "<p>Data yang dihapus tidak dapat dipulihkan kembali!</p>" +
                    "<div class='divider'></div>" +
                    "<div class='flex flex-col'>" +
                    "<b>Karyawan: " + nama + "</b>" +
                    "</div>",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#6419E6',
                cancelButtonColor: '#F87272',
                confirmButtonText: 'Hapus',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "post",
                        url: "{{ route('admin.departemen.delete') }}",
                        data: {
                            "_token": "{{ csrf_token() }}",
                            "id": id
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
