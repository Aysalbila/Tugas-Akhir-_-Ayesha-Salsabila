<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __("Data Karyawan") }}
            </h2>
        </div>
    </x-slot>

    <div class="container mx-auto px-4 lg:px-8 pt-5 pb-10">
        
        <!-- Table Toolbar -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
            <div class="flex gap-3 w-full md:w-auto">
                <label for="create_modal" class="btn bg-slate-900 hover:bg-slate-800 text-white border-none rounded-lg font-medium shadow-sm flex items-center gap-2 min-h-0 h-10 px-4">
                    <i class="ri-add-line text-lg"></i> Tambah Karyawan
                </label>
                <a href="{{ route('admin.karyawan') }}" class="btn bg-white hover:bg-slate-50 text-slate-600 border border-slate-200 rounded-lg font-medium shadow-sm flex items-center gap-2 min-h-0 h-10 px-4">
                    <i class="ri-refresh-line text-lg"></i> Refresh
                </a>
            </div>
            
            <form action="{{ route('admin.karyawan') }}" method="get" class="w-full md:w-auto flex gap-3 items-center">
                <select class="select select-bordered h-[40px] min-h-[40px] py-0 border-slate-200 bg-white focus:outline-none focus:border-slate-300 rounded-lg text-slate-600 font-normal text-sm" name="kode_departemen">
                    <option disabled selected>Filter Departemen</option>
                    @foreach ($departemen as $item)
                        <option value="{{ $item->kode }}" @if ($item->kode == request()->kode_departemen) selected @endif>{{ $item->nama }}</option>
                    @endforeach
                </select>
                <div class="relative w-full md:w-64 h-[40px]">
                    <i class="ri-search-line absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
                    <input type="text" name="nama_karyawan" placeholder="Cari nama..." class="input input-bordered h-[40px] min-h-[40px] w-full pl-10 bg-white border-slate-200 focus:outline-none focus:border-slate-300 rounded-lg text-sm text-slate-600 font-normal" value="{{ request()->nama_karyawan }}" />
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
                            <div class="flex items-center gap-1 cursor-pointer">Karyawan <i class="ri-expand-up-down-fill text-slate-400"></i></div>
                        </th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider text-left">
                            <div class="flex items-center gap-1 cursor-pointer">Jabatan <i class="ri-expand-up-down-fill text-slate-400"></i></div>
                        </th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider text-left">
                            <div class="flex items-center gap-1 cursor-pointer">Kontak <i class="ri-expand-up-down-fill text-slate-400"></i></div>
                        </th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider text-center">Sisa Cuti</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($karyawan as $value => $item)
                        <tr class="hover:bg-slate-50 border-b border-slate-100 transition-colors group">
                            <td class="px-6 py-5 text-sm text-slate-500">{{ $karyawan->firstItem() + $value }}</td>
                            <td class="px-6 py-5">
                                <div class="flex justify-center gap-2">
                                    <div class="tooltip tooltip-top" data-tip="Edit">
                                        <label class="w-8 h-8 flex items-center justify-center rounded-lg bg-green-50 text-green-600 border border-green-200 hover:bg-green-100 cursor-pointer transition-colors shadow-sm" for="edit_button" onclick="return edit_button('{{ $item->nik }}')">
                                            <i class="ri-edit-box-line"></i>
                                        </label>
                                    </div>
                                    <div class="tooltip tooltip-top" data-tip="Hapus">
                                        <button class="w-8 h-8 flex items-center justify-center rounded-lg bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 cursor-pointer transition-colors shadow-sm" onclick="return delete_button('{{ $item->nik }}', '{{ $item->nama_lengkap }}')">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-indigo-500 text-white flex items-center justify-center font-bold text-sm overflow-hidden shrink-0 shadow-sm">
                                        @if ($item->foto)
                                            <img src="{{ asset("storage/unggah/karyawan/$item->foto") }}" class="w-full h-full object-cover" />
                                        @else
                                            <i class="ri-user-line text-lg"></i>
                                        @endif
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-sm font-bold text-slate-800">{{ $item->nama_lengkap }}</span>
                                        <span class="text-xs font-medium text-slate-500 mt-0.5"><i class="ri-building-4-line mr-1"></i>{{ $item->departemen->kode }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5 text-sm font-semibold text-slate-700">
                                {{ $item->jabatan }}
                            </td>
                            <td class="px-6 py-5 text-sm text-slate-500">
                                <div class="flex flex-col gap-1">
                                    <div class="flex items-center gap-1.5"><i class="ri-mail-line text-slate-400"></i> {{ $item->email }}</div>
                                    <div class="flex items-center gap-1.5"><i class="ri-phone-line text-slate-400"></i> {{ $item->telepon }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <span class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-full text-xs font-bold border border-indigo-100">{{ $item->sisa_cuti_tahunan ?? 0 }} Hari</span>
                            </td>
                        </tr>
                    @endforeach
                    @if($karyawan->isEmpty())
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-500 text-sm">Belum ada data karyawan.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
            
            @if($karyawan->hasPages())
                <div class="px-6 py-4 bg-white flex flex-col md:flex-row items-center justify-between">
                    <div class="text-xs font-semibold text-slate-500 mb-4 md:mb-0">
                        Menampilkan {{ $karyawan->firstItem() ?? 0 }} - {{ $karyawan->lastItem() ?? 0 }} dari {{ $karyawan->total() }} data
                    </div>
                    <div>
                        {{ $karyawan->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Awal Modal Create --}}
    <input type="checkbox" id="create_modal" class="modal-toggle" />
    <div class="modal" role="dialog">
        <div class="modal-box max-w-2xl p-0 rounded-2xl overflow-hidden shadow-2xl border border-slate-200/50">
            {{-- Header --}}
            <div class="bg-gradient-to-r from-slate-800 via-slate-900 to-slate-800 px-8 py-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-white/10 backdrop-blur-sm flex items-center justify-center">
                            <i class="ri-user-add-line text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-white">Tambah Karyawan Baru</h3>
                            <p class="text-slate-400 text-xs mt-0.5">Lengkapi data karyawan di bawah ini</p>
                        </div>
                    </div>
                    <label for="create_modal" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 flex items-center justify-center cursor-pointer transition-colors">
                        <i class="ri-close-line text-white text-lg"></i>
                    </label>
                </div>
            </div>

            {{-- Body --}}
            <div class="px-8 py-6 max-h-[65vh] overflow-y-auto">
                <form action="{{ route("admin.karyawan.store") }}" method="POST" enctype="multipart/form-data" id="createForm">
                    @csrf

                    {{-- Section: Informasi Utama --}}
                    <div class="mb-6">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-1.5 h-5 bg-indigo-500 rounded-full"></div>
                            <h4 class="text-sm font-bold text-slate-700 uppercase tracking-wider">Informasi Utama</h4>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="text-xs font-semibold text-slate-600 mb-1.5 block">NIK <span class="text-red-400">*</span></label>
                                <div class="relative">
                                    <i class="ri-hashtag absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                    <input type="text" name="nik" placeholder="Masukkan NIK" class="input input-bordered w-full pl-10 bg-slate-50/50 border-slate-200 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all text-slate-700 text-sm h-11 rounded-xl" value="{{ old("nik") }}" required />
                                </div>
                                @error("nik")
                                    <p class="text-xs text-red-500 mt-1 flex items-center gap-1"><i class="ri-error-warning-line"></i>{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-slate-600 mb-1.5 block">Departemen <span class="text-red-400">*</span></label>
                                <div class="relative">
                                    <i class="ri-building-4-line absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 z-10"></i>
                                    <select name="departemen_id" class="select select-bordered w-full pl-10 bg-slate-50/50 border-slate-200 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all text-slate-700 text-sm h-11 rounded-xl">
                                        <option disabled selected>Pilih Departemen</option>
                                        @foreach ($departemen as $item)
                                            <option value="{{ $item->id }}" @if ($item->id == old("departemen_id")) selected @endif>{{ $item->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @error("departemen_id")
                                    <p class="text-xs text-red-500 mt-1 flex items-center gap-1"><i class="ri-error-warning-line"></i>{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Section: Data Pribadi --}}
                    <div class="mb-6">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-1.5 h-5 bg-emerald-500 rounded-full"></div>
                            <h4 class="text-sm font-bold text-slate-700 uppercase tracking-wider">Data Pribadi</h4>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label class="text-xs font-semibold text-slate-600 mb-1.5 block">Nama Lengkap <span class="text-red-400">*</span></label>
                                <div class="relative">
                                    <i class="ri-user-line absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                    <input type="text" name="nama_lengkap" placeholder="Masukkan nama lengkap" class="input input-bordered w-full pl-10 bg-slate-50/50 border-slate-200 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all text-slate-700 text-sm h-11 rounded-xl" value="{{ old("nama_lengkap") }}" required />
                                </div>
                                @error("nama_lengkap")
                                    <p class="text-xs text-red-500 mt-1 flex items-center gap-1"><i class="ri-error-warning-line"></i>{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="text-xs font-semibold text-slate-600 mb-1.5 block">Jabatan <span class="text-red-400">*</span></label>
                                    <div class="relative">
                                        <i class="ri-briefcase-line absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                        <input type="text" name="jabatan" placeholder="Masukkan jabatan" class="input input-bordered w-full pl-10 bg-slate-50/50 border-slate-200 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all text-slate-700 text-sm h-11 rounded-xl" value="{{ old("jabatan") }}" required />
                                    </div>
                                    @error("jabatan")
                                        <p class="text-xs text-red-500 mt-1 flex items-center gap-1"><i class="ri-error-warning-line"></i>{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="text-xs font-semibold text-slate-600 mb-1.5 block">Sisa Cuti Tahunan <span class="text-red-400">*</span></label>
                                    <div class="relative">
                                        <i class="ri-calendar-check-line absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                        <input type="number" name="sisa_cuti_tahunan" placeholder="12" class="input input-bordered w-full pl-10 bg-slate-50/50 border-slate-200 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all text-slate-700 text-sm h-11 rounded-xl" value="{{ old("sisa_cuti_tahunan", \App\Models\Setting::get('kuota_cuti', 12)) }}" required min="0" />
                                    </div>
                                    @error("sisa_cuti_tahunan")
                                        <p class="text-xs text-red-500 mt-1 flex items-center gap-1"><i class="ri-error-warning-line"></i>{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Section: Kontak & Keamanan --}}
                    <div class="mb-6">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-1.5 h-5 bg-amber-500 rounded-full"></div>
                            <h4 class="text-sm font-bold text-slate-700 uppercase tracking-wider">Kontak & Keamanan</h4>
                        </div>
                        <div class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="text-xs font-semibold text-slate-600 mb-1.5 block">Telepon <span class="text-red-400">*</span></label>
                                    <div class="relative">
                                        <i class="ri-phone-line absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                        <input type="text" name="telepon" placeholder="08xxxxxxxxxx" class="input input-bordered w-full pl-10 bg-slate-50/50 border-slate-200 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all text-slate-700 text-sm h-11 rounded-xl" value="{{ old("telepon") }}" required />
                                    </div>
                                    @error("telepon")
                                        <p class="text-xs text-red-500 mt-1 flex items-center gap-1"><i class="ri-error-warning-line"></i>{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="text-xs font-semibold text-slate-600 mb-1.5 block">Email <span class="text-red-400">*</span></label>
                                    <div class="relative">
                                        <i class="ri-mail-line absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                        <input type="email" name="email" placeholder="email@contoh.com" class="input input-bordered w-full pl-10 bg-slate-50/50 border-slate-200 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all text-slate-700 text-sm h-11 rounded-xl" value="{{ old("email") }}" required />
                                    </div>
                                    @error("email")
                                        <p class="text-xs text-red-500 mt-1 flex items-center gap-1"><i class="ri-error-warning-line"></i>{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-slate-600 mb-1.5 block">Password <span class="text-red-400">*</span></label>
                                <div class="relative">
                                    <i class="ri-lock-line absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                    <input type="password" name="password" placeholder="Masukkan password" class="input input-bordered w-full pl-10 bg-slate-50/50 border-slate-200 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all text-slate-700 text-sm h-11 rounded-xl" value="{{ old("password") }}" required />
                                </div>
                                @error("password")
                                    <p class="text-xs text-red-500 mt-1 flex items-center gap-1"><i class="ri-error-warning-line"></i>{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Section: Foto --}}
                    <div class="mb-2">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-1.5 h-5 bg-violet-500 rounded-full"></div>
                            <h4 class="text-sm font-bold text-slate-700 uppercase tracking-wider">Foto Profil</h4>
                        </div>
                        <div class="border-2 border-dashed border-slate-200 rounded-xl p-5 hover:border-indigo-400 transition-all cursor-pointer bg-slate-50/30 hover:bg-indigo-50/30 group" onclick="document.getElementById('foto').click()">
                            <input type="file" name="foto" id="foto" class="hidden" onchange="previewImage()" accept="image/*" />
                            <div class="flex flex-col items-center justify-center text-center">
                                <div class="w-20 h-20 rounded-2xl bg-white border-2 border-slate-100 group-hover:border-indigo-200 flex items-center justify-center overflow-hidden mb-3 transition-all shadow-sm">
                                    <img class="img-preview w-full h-full object-cover hidden" />
                                    <i class="ri-upload-cloud-2-line text-3xl text-slate-300 group-hover:text-indigo-400 transition-colors img-preview-icon"></i>
                                </div>
                                <p class="text-sm font-medium text-slate-600 group-hover:text-indigo-600 transition-colors">Klik untuk unggah foto</p>
                                <p class="text-xs text-slate-400 mt-1">JPG, PNG — Maks 2MB</p>
                            </div>
                        </div>
                        @error("foto")
                            <p class="text-xs text-red-500 mt-2 flex items-center gap-1"><i class="ri-error-warning-line"></i>{{ $message }}</p>
                        @enderror
                    </div>
                </form>
            </div>

            {{-- Footer --}}
            <div class="px-8 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-3">
                <button type="reset" form="createForm" class="btn btn-sm bg-white hover:bg-slate-100 text-slate-600 border border-slate-200 rounded-lg font-medium gap-1.5 h-10 px-4">
                    <i class="ri-refresh-line"></i> Reset
                </button>
                <button type="submit" form="createForm" class="btn btn-sm bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-700 hover:to-indigo-600 text-white border-none rounded-lg font-medium shadow-md shadow-indigo-200 gap-1.5 h-10 px-6">
                    <i class="ri-save-line"></i> Simpan Data
                </button>
            </div>
        </div>
    </div>
    {{-- Akhir Modal Create --}}

    {{-- Awal Modal Edit --}}
    <input type="checkbox" id="edit_button" class="modal-toggle" />
    <div class="modal" role="dialog">
        <div class="modal-box max-w-2xl p-0 rounded-2xl overflow-hidden shadow-2xl border border-slate-200/50">
            {{-- Header --}}
            <div class="bg-gradient-to-r from-amber-600 via-amber-700 to-amber-600 px-8 py-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-white/15 backdrop-blur-sm flex items-center justify-center">
                            <i class="ri-edit-box-line text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-white">Edit Data Karyawan</h3>
                            <p class="text-amber-200/70 text-xs mt-0.5">Perbarui informasi karyawan</p>
                        </div>
                    </div>
                    <label for="edit_button" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 flex items-center justify-center cursor-pointer transition-colors">
                        <i class="ri-close-line text-white text-lg"></i>
                    </label>
                </div>
            </div>

            {{-- Body --}}
            <div class="px-8 py-6 max-h-[65vh] overflow-y-auto">
                <form action="{{ route("admin.karyawan.update") }}" method="POST" enctype="multipart/form-data" id="editForm">
                    @csrf
                    <input type="text" name="nik_lama" id="edit_nik_lama" hidden>

                    {{-- Section: Informasi Utama --}}
                    <div class="mb-6">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-1.5 h-5 bg-indigo-500 rounded-full"></div>
                            <h4 class="text-sm font-bold text-slate-700 uppercase tracking-wider">Informasi Utama</h4>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="text-xs font-semibold text-slate-600 mb-1.5 flex items-center justify-between">
                                    <span>NIK <span class="text-red-400">*</span></span>
                                    <span id="loading_edit1"></span>
                                </label>
                                <div class="relative">
                                    <i class="ri-hashtag absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                    <input type="text" name="nik" id="edit_nik" placeholder="NIK" class="input input-bordered w-full pl-10 bg-slate-50/50 border-slate-200 focus:bg-white focus:border-amber-400 focus:ring-2 focus:ring-amber-100 transition-all text-slate-700 text-sm h-11 rounded-xl" required />
                                </div>
                                @error("nik")
                                    <p class="text-xs text-red-500 mt-1 flex items-center gap-1"><i class="ri-error-warning-line"></i>{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-slate-600 mb-1.5 flex items-center justify-between">
                                    <span>Departemen <span class="text-red-400">*</span></span>
                                    <span id="loading_edit2"></span>
                                </label>
                                <div class="relative">
                                    <i class="ri-building-4-line absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 z-10"></i>
                                    <select name="departemen_id" id="edit_departemen_id" class="select select-bordered w-full pl-10 bg-slate-50/50 border-slate-200 focus:bg-white focus:border-amber-400 focus:ring-2 focus:ring-amber-100 transition-all text-slate-700 text-sm h-11 rounded-xl">
                                    </select>
                                </div>
                                @error("departemen_id")
                                    <p class="text-xs text-red-500 mt-1 flex items-center gap-1"><i class="ri-error-warning-line"></i>{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Section: Data Pribadi --}}
                    <div class="mb-6">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-1.5 h-5 bg-emerald-500 rounded-full"></div>
                            <h4 class="text-sm font-bold text-slate-700 uppercase tracking-wider">Data Pribadi</h4>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label class="text-xs font-semibold text-slate-600 mb-1.5 flex items-center justify-between">
                                    <span>Nama Lengkap <span class="text-red-400">*</span></span>
                                    <span id="loading_edit3"></span>
                                </label>
                                <div class="relative">
                                    <i class="ri-user-line absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                    <input type="text" name="nama_lengkap" id="edit_nama_lengkap" placeholder="Nama Lengkap" class="input input-bordered w-full pl-10 bg-slate-50/50 border-slate-200 focus:bg-white focus:border-amber-400 focus:ring-2 focus:ring-amber-100 transition-all text-slate-700 text-sm h-11 rounded-xl" required />
                                </div>
                                @error("nama_lengkap")
                                    <p class="text-xs text-red-500 mt-1 flex items-center gap-1"><i class="ri-error-warning-line"></i>{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="text-xs font-semibold text-slate-600 mb-1.5 flex items-center justify-between">
                                        <span>Jabatan <span class="text-red-400">*</span></span>
                                        <span id="loading_edit4"></span>
                                    </label>
                                    <div class="relative">
                                        <i class="ri-briefcase-line absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                        <input type="text" name="jabatan" id="edit_jabatan" placeholder="Jabatan" class="input input-bordered w-full pl-10 bg-slate-50/50 border-slate-200 focus:bg-white focus:border-amber-400 focus:ring-2 focus:ring-amber-100 transition-all text-slate-700 text-sm h-11 rounded-xl" required />
                                    </div>
                                    @error("jabatan")
                                        <p class="text-xs text-red-500 mt-1 flex items-center gap-1"><i class="ri-error-warning-line"></i>{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="text-xs font-semibold text-slate-600 mb-1.5 flex items-center justify-between">
                                        <span>Sisa Cuti Tahunan <span class="text-red-400">*</span></span>
                                        <span id="loading_edit_cuti"></span>
                                    </label>
                                    <div class="relative">
                                        <i class="ri-calendar-check-line absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                        <input type="number" name="sisa_cuti_tahunan" id="edit_sisa_cuti_tahunan" placeholder="12" class="input input-bordered w-full pl-10 bg-slate-50/50 border-slate-200 focus:bg-white focus:border-amber-400 focus:ring-2 focus:ring-amber-100 transition-all text-slate-700 text-sm h-11 rounded-xl" required min="0" />
                                    </div>
                                    @error("sisa_cuti_tahunan")
                                        <p class="text-xs text-red-500 mt-1 flex items-center gap-1"><i class="ri-error-warning-line"></i>{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Section: Kontak --}}
                    <div class="mb-6">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-1.5 h-5 bg-amber-500 rounded-full"></div>
                            <h4 class="text-sm font-bold text-slate-700 uppercase tracking-wider">Kontak</h4>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="text-xs font-semibold text-slate-600 mb-1.5 flex items-center justify-between">
                                    <span>Telepon <span class="text-red-400">*</span></span>
                                    <span id="loading_edit5"></span>
                                </label>
                                <div class="relative">
                                    <i class="ri-phone-line absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                    <input type="text" name="telepon" id="edit_telepon" placeholder="08xxxxxxxxxx" class="input input-bordered w-full pl-10 bg-slate-50/50 border-slate-200 focus:bg-white focus:border-amber-400 focus:ring-2 focus:ring-amber-100 transition-all text-slate-700 text-sm h-11 rounded-xl" required />
                                </div>
                                @error("telepon")
                                    <p class="text-xs text-red-500 mt-1 flex items-center gap-1"><i class="ri-error-warning-line"></i>{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-slate-600 mb-1.5 flex items-center justify-between">
                                    <span>Email <span class="text-red-400">*</span></span>
                                    <span id="loading_edit6"></span>
                                </label>
                                <div class="relative">
                                    <i class="ri-mail-line absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                    <input type="email" name="email" id="edit_email" placeholder="email@contoh.com" class="input input-bordered w-full pl-10 bg-slate-50/50 border-slate-200 focus:bg-white focus:border-amber-400 focus:ring-2 focus:ring-amber-100 transition-all text-slate-700 text-sm h-11 rounded-xl" required />
                                </div>
                                @error("email")
                                    <p class="text-xs text-red-500 mt-1 flex items-center gap-1"><i class="ri-error-warning-line"></i>{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Section: Foto --}}
                    <div class="mb-2">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-1.5 h-5 bg-violet-500 rounded-full"></div>
                            <h4 class="text-sm font-bold text-slate-700 uppercase tracking-wider">Foto Profil</h4>
                            <span id="loading_edit7" class="ml-auto"></span>
                        </div>
                        <div class="border-2 border-dashed border-slate-200 rounded-xl p-5 hover:border-amber-400 transition-all cursor-pointer bg-slate-50/30 hover:bg-amber-50/30 group" onclick="document.getElementById('foto_edit').click()">
                            <input type="file" name="foto" id="foto_edit" class="hidden" onchange="previewImageEdit()" accept="image/*" />
                            <div class="flex flex-col items-center justify-center text-center">
                                <div class="w-20 h-20 rounded-2xl bg-white border-2 border-slate-100 group-hover:border-amber-200 flex items-center justify-center overflow-hidden mb-3 transition-all shadow-sm">
                                    <img class="foto-edit-preview w-full h-full object-cover" style="display:none" />
                                    <i class="ri-upload-cloud-2-line text-3xl text-slate-300 group-hover:text-amber-400 transition-colors foto-edit-icon"></i>
                                </div>
                                <p class="text-sm font-medium text-slate-600 group-hover:text-amber-600 transition-colors">Klik untuk unggah foto</p>
                                <p class="text-xs text-slate-400 mt-1">JPG, PNG — Maks 2MB</p>
                            </div>
                        </div>
                        @error("foto")
                            <p class="text-xs text-red-500 mt-2 flex items-center gap-1"><i class="ri-error-warning-line"></i>{{ $message }}</p>
                        @enderror
                    </div>
                </form>
            </div>

            {{-- Footer --}}
            <div class="px-8 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-3">
                <label for="edit_button" class="btn btn-sm bg-white hover:bg-slate-100 text-slate-600 border border-slate-200 rounded-lg font-medium gap-1.5 h-10 px-4 cursor-pointer">
                    <i class="ri-close-line"></i> Batal
                </label>
                <button type="submit" form="editForm" class="btn btn-sm bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-white border-none rounded-lg font-medium shadow-md shadow-amber-200 gap-1.5 h-10 px-6">
                    <i class="ri-save-line"></i> Perbarui Data
                </button>
            </div>
        </div>
    </div>
    {{-- Akhir Modal Edit --}}

    <script>
        // === SweetAlert Flash Messages ===
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session("success") }}',
                confirmButtonColor: '#6366f1',
                confirmButtonText: 'OK',
                timer: 3000,
                timerProgressBar: true,
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session("error") }}',
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'OK',
            });
        @endif

        // === Auto-open modal jika ada validation error ===
        @if($errors->any())
            @if(old('password') !== null || old('_token'))
                {{-- Jika ada field password (berarti dari form Create) --}}
                document.getElementById('create_modal').checked = true;
            @endif

            // Tampilkan ringkasan error
            Swal.fire({
                icon: 'warning',
                title: 'Validasi Gagal',
                html: '<div class="text-left text-sm">' +
                    '<ul class="list-disc pl-4 space-y-1">' +
                    @foreach($errors->all() as $error)
                        '<li>{{ $error }}</li>' +
                    @endforeach
                    '</ul></div>',
                confirmButtonColor: '#6366f1',
                confirmButtonText: 'Perbaiki',
            });
        @endif

        // === Preview Image Functions ===
        function previewImage() {
            const image = document.querySelector('#foto');
            const imgPreview = document.querySelector('.img-preview');
            const icon = document.querySelector('.img-preview-icon');

            const oFReader = new FileReader();
            oFReader.readAsDataURL(image.files[0]);

            oFReader.onload = function(oFREvent) {
                imgPreview.src = oFREvent.target.result;
                imgPreview.classList.remove('hidden');
                if (icon) icon.style.display = 'none';
            }
        }

        function previewImageEdit() {
            const image = document.querySelector('#foto_edit');
            const imgPreview = document.querySelector('.foto-edit-preview');
            const icon = document.querySelector('.foto-edit-icon');

            const oFReader = new FileReader();
            oFReader.readAsDataURL(image.files[0]);

            oFReader.onload = function(oFREvent) {
                imgPreview.src = oFREvent.target.result;
                imgPreview.style.display = 'block';
                if (icon) icon.style.display = 'none';
            }
        }

        // === Edit Button ===
        function edit_button(nik) {
            let loading = `<span class="loading loading-dots loading-sm text-amber-500"></span>`;
            $("#loading_edit1").html(loading);
            $("#loading_edit2").html(loading);
            $("#loading_edit3").html(loading);
            $("#loading_edit4").html(loading);
            $("#loading_edit5").html(loading);
            $("#loading_edit6").html(loading);
            $("#loading_edit7").html(loading);
            $("#loading_edit_cuti").html(loading);

            $("#edit_departemen_id").children().remove().end();

            $.ajax({
                type: "get",
                url: "{{ route('admin.karyawan.edit') }}",
                data: {
                    "_token": "{{ csrf_token() }}",
                    "nik": nik
                },
                success: function(data) {
                    $("#edit_nik_lama").val(data.nik);
                    $("#edit_nik").val(data.nik);
                    $("#edit_nama_lengkap").val(data.nama_lengkap);
                    $("#edit_jabatan").val(data.jabatan);
                    $("#edit_telepon").val(data.telepon);
                    $("#edit_email").val(data.email);
                    $("#edit_sisa_cuti_tahunan").val(data.sisa_cuti_tahunan);

                    const departemen = @json($departemen);
                    let options = '<option disabled>Pilih Departemen!</option>';
                    departemen.forEach(item => {
                        const isSelected = item.id == data.departemen_id ? 'selected' : '';
                        options += `<option value="${item.id}" ${isSelected}>${item.nama}</option>`;
                    });
                    $("#edit_departemen_id").html(options);

                    if (data.foto != null) {
                        $(".foto-edit-preview").attr("src", `{{ asset('storage/unggah/karyawan/') }}/${data.foto}`).show();
                        $(".foto-edit-icon").hide();
                    } else {
                        $(".foto-edit-preview").attr("src", ``).hide();
                        $(".foto-edit-icon").show();
                    }

                    // Loading effect end
                    loading = "";
                    $("#loading_edit1").html(loading);
                    $("#loading_edit2").html(loading);
                    $("#loading_edit3").html(loading);
                    $("#loading_edit4").html(loading);
                    $("#loading_edit5").html(loading);
                    $("#loading_edit6").html(loading);
                    $("#loading_edit7").html(loading);
                    $("#loading_edit_cuti").html(loading);
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Memuat Data',
                        text: 'Terjadi kesalahan saat memuat data karyawan. Silakan coba lagi.',
                        confirmButtonColor: '#ef4444',
                    });
                    // Close modal
                    document.getElementById('edit_button').checked = false;
                }
            });
        }

        // === Delete Button ===
        function delete_button(nik, nama) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                html: "<p class='text-slate-500'>Data yang dihapus tidak dapat dipulihkan kembali!</p>" +
                    "<div class='divider my-2'></div>" +
                    "<div class='flex flex-col'>" +
                    "<span class='text-xs text-slate-400 uppercase tracking-wider'>Karyawan</span>" +
                    "<b class='text-lg mt-1'>" + nama + "</b>" +
                    "</div>",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: '<i class="ri-delete-bin-line mr-1"></i> Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "post",
                        url: "{{ route('admin.karyawan.delete') }}",
                        data: {
                            "_token": "{{ csrf_token() }}",
                            "nik": nik
                        },
                        success: function(response) {
                            if(response.success) {
                                Swal.fire({
                                    title: 'Berhasil!',
                                    text: response.message,
                                    icon: 'success',
                                    confirmButtonColor: '#6366f1',
                                    confirmButtonText: 'OK',
                                    timer: 2000,
                                    timerProgressBar: true,
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    title: 'Gagal!',
                                    text: response.message,
                                    icon: 'error',
                                    confirmButtonColor: '#ef4444',
                                    confirmButtonText: 'OK'
                                });
                            }
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: xhr.responseJSON?.message || 'Terjadi kesalahan saat menghapus data.',
                                confirmButtonColor: '#ef4444',
                            });
                        }
                    });
                }
            })
        }
    </script>
</x-app-layout>
