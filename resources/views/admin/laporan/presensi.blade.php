<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __("Laporan Presensi") }}
            </h2>
        </div>
    </x-slot>

    <div class="container mx-auto px-5 pt-5">
        <div class="w-full rounded-lg bg-white px-10 mb-10 shadow-md">
            <h1 class="py-3 font-bold text-xl">Laporan Presensi Karyawan</h1>
            <form action="{{ route("admin.laporan.presensi.karyawan") }}" method="post" target="_blank" enctype="multipart/form-data" class="pb-3">
                @csrf
                <div class="flex w-full flex-wrap gap-2 lg:flex-nowrap">
                    <input type="month" name="bulan" class="input input-bordered w-full" value="{{ Carbon\Carbon::now()->format("Y-m") }}" required />
                    <select name="karyawan" class="select select-bordered w-full text-blue-700" required>
                        <option disabled selected>Pilih karyawan!</option>
                        @foreach ($karyawan as $item)
                            <option value="{{ $item->nik }}">{{ $item->nama_lengkap }}</option>
                        @endforeach
                    </select>
                    <!-- Trigger Modal Karyawan -->
                    <button type="button" class="btn bg-blue-700 hover:bg-blue-800 border-none w-full lg:w-fit text-white" onclick="document.getElementById('modal_karyawan').showModal()">
                        <i class="ri-settings-3-line text-lg"></i>
                        <span class="hidden lg:inline">Pengaturan Tambahan</span>
                    </button>
                    <!-- Tombol Cetak -->
                    <button type="submit" class="btn bg-blue-700 hover:bg-blue-800 border-none w-full lg:w-40 text-white">
                        <i class="ri-file-pdf-2-fill text-lg"></i> Cetak PDF
                    </button>
                </div>

                <!-- Modal Pengaturan Tambahan Karyawan -->
                <dialog id="modal_karyawan" class="modal">
                    <div class="modal-box max-w-2xl bg-white">
                        <h3 class="font-bold text-lg mb-4 text-slate-800 border-b pb-2">Pengaturan Tambahan Laporan</h3>
                        
                        <div class="flex flex-col gap-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="text-xs font-semibold text-slate-500 mb-1 block">Nama Perusahaan</label>
                                    <input type="text" name="nama_perusahaan" class="input input-bordered w-full bg-slate-50" value="{{ $appName ?? 'PT ABCD DEFG' }}" />
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="text-xs font-semibold text-slate-500 mb-1 block">Tempat Cetak</label>
                                        <input type="text" name="tempat_cetak" class="input input-bordered w-full bg-slate-50" value="Tenetur Nostrum" />
                                    </div>
                                    <div>
                                        <label class="text-xs font-semibold text-slate-500 mb-1 block">Tanggal Cetak</label>
                                        <input type="date" name="tanggal_cetak" class="input input-bordered w-full bg-slate-50" value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-6 bg-slate-50 border border-slate-200 rounded-xl p-4 mt-2">
                                <div>
                                    <span class="block text-sm font-bold text-slate-600 mb-3 border-b pb-2"><i class="ri-edit-2-line mr-1 text-slate-400"></i> Tanda Tangan Kiri</span>
                                    <div class="space-y-3">
                                        <div>
                                            <label class="text-xs text-slate-500 mb-1 block">Nama</label>
                                            <input type="text" name="ttd1_nama" class="input input-bordered input-sm w-full" placeholder="Nama Penandatangan" />
                                        </div>
                                        <div>
                                            <label class="text-xs text-slate-500 mb-1 block">Jabatan</label>
                                            <input type="text" name="ttd1_jabatan" class="input input-bordered input-sm w-full" value="HRD Manager" />
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <span class="block text-sm font-bold text-slate-600 mb-3 border-b pb-2"><i class="ri-edit-2-line mr-1 text-slate-400"></i> Tanda Tangan Kanan</span>
                                    <div class="space-y-3">
                                        <div>
                                            <label class="text-xs text-slate-500 mb-1 block">Nama</label>
                                            <input type="text" name="ttd2_nama" class="input input-bordered input-sm w-full" value="Adipisicing Elit Unde" />
                                        </div>
                                        <div>
                                            <label class="text-xs text-slate-500 mb-1 block">Jabatan</label>
                                            <input type="text" name="ttd2_jabatan" class="input input-bordered input-sm w-full" value="Direktur" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal-action">
                            <button type="button" class="btn btn-neutral" onclick="document.getElementById('modal_karyawan').close()">Tutup Pengaturan</button>
                        </div>
                    </div>
                </dialog>
            </form>
        </div>

        <div class="w-full rounded-lg bg-white px-10 shadow-md">
            <h1 class="py-3 font-bold text-xl">Laporan Presensi Semua Karyawan</h1>
            <form action="{{ route("admin.laporan.presensi.semua-karyawan") }}" method="post" target="_blank" enctype="multipart/form-data" class="pb-3">
                @csrf
                <div class="flex w-full flex-wrap gap-2 lg:flex-nowrap">
                    <input type="month" name="bulan" class="input input-bordered w-full" value="{{ Carbon\Carbon::now()->format("Y-m") }}" required />
                    
                    <!-- Trigger Modal Semua Karyawan -->
                    <button type="button" class="btn bg-blue-700 hover:bg-blue-800 border-none w-full lg:w-fit text-white" onclick="document.getElementById('modal_semua').showModal()">
                        <i class="ri-settings-3-line text-lg"></i>
                        <span class="hidden lg:inline">Pengaturan Tambahan</span>
                    </button>
                    <!-- Tombol Cetak -->
                    <button type="submit" class="btn bg-blue-700 hover:bg-blue-800 border-none w-full lg:w-40 text-white">
                        <i class="ri-file-pdf-2-fill text-lg"></i> Cetak PDF
                    </button>
                </div>

                <!-- Modal Pengaturan Tambahan Semua Karyawan -->
                <dialog id="modal_semua" class="modal">
                    <div class="modal-box max-w-2xl bg-white">
                        <h3 class="font-bold text-lg mb-4 text-slate-800 border-b pb-2">Pengaturan Tambahan Laporan</h3>
                        
                        <div class="flex flex-col gap-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="text-xs font-semibold text-slate-500 mb-1 block">Nama Perusahaan</label>
                                    <input type="text" name="nama_perusahaan" class="input input-bordered w-full bg-slate-50" value="{{ $appName ?? 'PT ABCD DEFG' }}" />
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="text-xs font-semibold text-slate-500 mb-1 block">Tempat Cetak</label>
                                        <input type="text" name="tempat_cetak" class="input input-bordered w-full bg-slate-50" value="Tenetur Nostrum" />
                                    </div>
                                    <div>
                                        <label class="text-xs font-semibold text-slate-500 mb-1 block">Tanggal Cetak</label>
                                        <input type="date" name="tanggal_cetak" class="input input-bordered w-full bg-slate-50" value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-6 bg-slate-50 border border-slate-200 rounded-xl p-4 mt-2">
                                <div>
                                    <span class="block text-sm font-bold text-slate-600 mb-3 border-b pb-2"><i class="ri-edit-2-line mr-1 text-slate-400"></i> Tanda Tangan Kiri</span>
                                    <div class="space-y-3">
                                        <div>
                                            <label class="text-xs text-slate-500 mb-1 block">Nama</label>
                                            <input type="text" name="ttd1_nama" class="input input-bordered input-sm w-full" placeholder="Nama Penandatangan" />
                                        </div>
                                        <div>
                                            <label class="text-xs text-slate-500 mb-1 block">Jabatan</label>
                                            <input type="text" name="ttd1_jabatan" class="input input-bordered input-sm w-full" value="HRD Manager" />
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <span class="block text-sm font-bold text-slate-600 mb-3 border-b pb-2"><i class="ri-edit-2-line mr-1 text-slate-400"></i> Tanda Tangan Kanan</span>
                                    <div class="space-y-3">
                                        <div>
                                            <label class="text-xs text-slate-500 mb-1 block">Nama</label>
                                            <input type="text" name="ttd2_nama" class="input input-bordered input-sm w-full" value="Adipisicing Elit Unde" />
                                        </div>
                                        <div>
                                            <label class="text-xs text-slate-500 mb-1 block">Jabatan</label>
                                            <input type="text" name="ttd2_jabatan" class="input input-bordered input-sm w-full" value="Direktur" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal-action">
                            <button type="button" class="btn btn-neutral" onclick="document.getElementById('modal_semua').close()">Tutup Pengaturan</button>
                        </div>
                    </div>
                </dialog>
            </form>
        </div>
    </div>
</x-app-layout>
