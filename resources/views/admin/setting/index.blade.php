<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __("Pengaturan Aplikasi") }}
            </h2>
        </div>
    </x-slot>

    <div class="container mx-auto px-4 lg:px-8 pt-5 pb-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 w-full">

            <div class="space-y-6">
                {{-- ========== PENGATURAN UMUM ========== --}}
                <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                            <i class="ri-settings-3-fill text-indigo-500 text-xl"></i> Pengaturan Umum
                        </h3>
                        <p class="text-slate-500 text-sm mt-1">Kelola nama, logo, dan favicon aplikasi</p>
                    </div>

                    <form action="{{ route('admin.setting.update') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
                        @csrf
                        <input type="hidden" name="form_type" value="umum" />

                        {{-- App Name --}}
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">
                                Nama Aplikasi <span class="text-emerald-500">*</span>
                            </label>
                            <input type="text" name="app_name" value="{{ old('app_name', $appName) }}"
                                   placeholder="Masukkan nama aplikasi..."
                                   class="w-full input input-bordered bg-white border-slate-200 focus:outline-none focus:border-slate-300 rounded-lg text-sm text-slate-800 font-medium"
                                   required maxlength="100" />
                            <p class="text-xs text-slate-500 mt-2">
                                <i class="ri-information-line text-indigo-400"></i> Nama ini akan ditampilkan di sidebar, judul halaman, dan seluruh aplikasi.
                            </p>
                            @error('app_name')
                                <div class="mt-1"><span class="text-sm text-red-500">{{ $message }}</span></div>
                            @enderror
                        </div>

                        {{-- Kuota Cuti --}}
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">
                                Kuota Cuti Tahunan (Hari) <span class="text-emerald-500">*</span>
                            </label>
                            <input type="number" name="kuota_cuti" value="{{ old('kuota_cuti', $kuotaCuti) }}"
                                   placeholder="12" min="0" max="365"
                                   class="w-full input input-bordered bg-white border-slate-200 focus:outline-none focus:border-slate-300 rounded-lg text-sm text-slate-800 font-medium"
                                   required />
                            <p class="text-xs text-slate-500 mt-2">
                                <i class="ri-information-line text-indigo-400"></i> Batas maksimal jumlah cuti per tahun yang dapat diambil oleh setiap karyawan.
                            </p>
                            @error('kuota_cuti')
                                <div class="mt-1"><span class="text-sm text-red-500">{{ $message }}</span></div>
                            @enderror
                        </div>

                        {{-- Logo Upload --}}
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">
                                Logo Aplikasi
                            </label>
                            <div class="flex flex-col sm:flex-row items-start gap-4">
                                <div class="shrink-0">
                                    <div class="w-16 h-16 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-center overflow-hidden shadow-sm" id="logo-preview-container">
                                        @if ($appLogo)
                                            <img src="{{ asset('storage/' . $appLogo) }}" alt="Logo" class="w-full h-full object-contain" />
                                        @else
                                            <div class="w-full h-full bg-slate-100 text-slate-400 flex items-center justify-center">
                                                <i class="ri-image-line text-2xl"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <p class="text-[10px] text-slate-400 text-center mt-2 font-semibold uppercase tracking-wider">Saat ini</p>
                                </div>
                                <div class="flex-1 w-full">
                                    <input type="file" name="app_logo" accept="image/png,image/jpg,image/jpeg,image/svg+xml,image/webp"
                                           class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:border-0 file:text-sm file:font-semibold file:bg-slate-900 file:text-white hover:file:bg-slate-800 border border-slate-200 rounded-lg cursor-pointer bg-white transition-all shadow-sm" onchange="previewLogo(this)" />
                                    <p class="text-xs text-slate-500 mt-2">
                                        <i class="ri-information-line text-indigo-400"></i> Format: PNG, JPG, SVG, WebP. Maks 2MB.
                                    </p>
                                    @error('app_logo')
                                        <div class="mt-1"><span class="text-sm text-red-500">{{ $message }}</span></div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Favicon Upload --}}
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">
                                Favicon (Ikon Tab Browser)
                            </label>
                            <div class="flex flex-col sm:flex-row items-start gap-4">
                                <div class="shrink-0">
                                    <div class="w-12 h-12 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-center overflow-hidden shadow-sm" id="favicon-preview-container">
                                        @if ($appFavicon)
                                            <img src="{{ asset('storage/' . $appFavicon) }}" alt="Favicon" class="w-8 h-8 object-contain" />
                                        @else
                                            <img src="{{ asset('img/favicon.png') }}" alt="Favicon" class="w-8 h-8 object-contain" />
                                        @endif
                                    </div>
                                    <p class="text-[10px] text-slate-400 text-center mt-2 font-semibold uppercase tracking-wider">Saat ini</p>
                                </div>
                                <div class="flex-1 w-full">
                                    <input type="file" name="app_favicon" accept="image/png,image/x-icon,image/jpg,image/jpeg,image/svg+xml"
                                           class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:border-0 file:text-sm file:font-semibold file:bg-slate-900 file:text-white hover:file:bg-slate-800 border border-slate-200 rounded-lg cursor-pointer bg-white transition-all shadow-sm" onchange="previewFavicon(this)" />
                                    <p class="text-xs text-slate-500 mt-2">
                                        <i class="ri-information-line text-indigo-400"></i> Format: PNG, ICO, JPG, SVG. Maks 1MB.
                                    </p>
                                    @error('app_favicon')
                                        <div class="mt-1"><span class="text-sm text-red-500">{{ $message }}</span></div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Preview --}}
                        <div class="bg-slate-50 rounded-xl p-5 border border-slate-200">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-3">Preview Sidebar</p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl overflow-hidden shadow-sm border border-slate-200 shrink-0 bg-white" id="sidebar-preview-logo">
                                    @if ($appLogo)
                                        <img src="{{ asset('storage/' . $appLogo) }}" alt="Logo" class="w-full h-full object-cover" />
                                    @else
                                        <div class="w-full h-full bg-slate-100 text-slate-400 flex items-center justify-center">
                                            <i class="ri-image-line text-xl"></i>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <h1 class="font-bold text-base text-slate-800 leading-none" id="preview-name">{{ $appName }}</h1>
                                    <span class="text-[10px] text-emerald-500 font-bold uppercase tracking-wider">Admin Panel</span>
                                </div>
                            </div>
                        </div>

                        {{-- Submit --}}
                        <div class="pt-2">
                            <button type="submit" class="w-full py-3 bg-slate-900 text-white rounded-xl font-bold shadow-sm hover:bg-slate-800 transition-all flex items-center justify-center gap-2">
                                <i class="ri-save-line"></i> Simpan Pengaturan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="space-y-6">
                {{-- ========== TEMA APLIKASI ========== --}}
                <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                            <i class="ri-palette-fill text-amber-500 text-xl"></i> Tema Aplikasi
                        </h3>
                        <p class="text-slate-500 text-sm mt-1">Ubah skema warna dasar aplikasi</p>
                    </div>

                    <form action="{{ route('admin.setting.update') }}" method="POST" class="p-6 space-y-6">
                        @csrf
                        <input type="hidden" name="form_type" value="tema" />
                        
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-3">Pilih Tema Warna</label>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                @php
                                    $themes = [
                                        'light' => ['bg-slate-100', 'text-slate-800'],
                                        'dark' => ['bg-[#1d232a]', 'text-white'],
                                        'emerald' => ['bg-[#66cc8a]', 'text-white'],
                                        'corporate' => ['bg-[#4b6bfb]', 'text-white'],
                                        'dracula' => ['bg-[#282a36]', 'text-[#ff79c6]'],
                                        'retro' => ['bg-[#efd7bb]', 'text-[#1d1f2e]'],
                                        'valentine' => ['bg-[#e96d7b]', 'text-white'],
                                        'cyberpunk' => ['bg-[#ffee00]', 'text-black'],
                                    ];
                                @endphp
                                
                                @foreach ($themes as $themeVal => $style)
                                    <label class="cursor-pointer group relative">
                                        <input type="radio" class="peer sr-only" name="app_theme" value="{{ $themeVal }}" {{ ($appTheme ?? 'light') == $themeVal ? 'checked' : '' }}>
                                        <div class="rounded-xl border-2 border-slate-200 px-3 py-5 transition-all flex flex-col items-center gap-3 {{ $style[0] }} {{ $style[1] }} opacity-70 peer-checked:opacity-100 peer-checked:border-slate-800 peer-checked:shadow-lg hover:opacity-100 hover:scale-105">
                                            <div class="w-8 h-8 rounded-full border-2 border-current opacity-50 flex items-center justify-center">
                                                <span class="text-[10px] font-bold">Aa</span>
                                            </div>
                                            <span class="text-xs font-bold uppercase tracking-wider">{{ ucfirst($themeVal) }}</span>
                                        </div>
                                        <div class="absolute -top-2 -right-2 w-7 h-7 bg-slate-800 text-white rounded-full flex items-center justify-center shadow-md scale-0 peer-checked:scale-100 transition-transform">
                                            <i class="ri-check-line text-sm font-bold"></i>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="w-full py-3 bg-slate-900 text-white rounded-xl font-bold shadow-sm hover:bg-slate-800 transition-all flex items-center justify-center gap-2">
                                <i class="ri-save-line"></i> Terapkan Tema
                            </button>
                        </div>
                    </form>
                </div>

                {{-- ========== MAINTENANCE MODE ========== --}}
                <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                            <i class="ri-tools-fill text-red-500 text-xl"></i> Mode Pemeliharaan
                        </h3>
                        <p class="text-slate-500 text-sm mt-1">Aktifkan mode pemeliharaan untuk memblokir akses karyawan sementara</p>
                    </div>

                    <form action="{{ route('admin.setting.update') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
                        @csrf
                        <input type="hidden" name="form_type" value="maintenance" />

                        {{-- Toggle --}}
                        <div class="flex items-center justify-between p-5 rounded-xl border {{ $maintenanceMode === '1' ? 'border-red-200 bg-red-50' : 'border-slate-200 bg-slate-50' }} transition-colors">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl {{ $maintenanceMode === '1' ? 'bg-red-500 text-white shadow-sm shadow-red-200' : 'bg-white border border-slate-200 text-slate-400' }} flex items-center justify-center transition-all">
                                    <i class="ri-tools-line text-xl"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800">Mode Pemeliharaan</p>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        @if ($maintenanceMode === '1')
                                            <span class="text-red-600 font-bold">Aktif — Karyawan diblokir</span>
                                        @else
                                            Nonaktif — Akses normal
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <input type="checkbox" name="maintenance_mode" class="toggle toggle-error"
                                   {{ $maintenanceMode === '1' ? 'checked' : '' }} />
                        </div>

                        {{-- Maintenance Message --}}
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">
                                Pesan Pemeliharaan
                            </label>
                            <textarea name="maintenance_message" rows="3"
                                      placeholder="Tulis pesan yang ditampilkan saat mode pemeliharaan aktif..."
                                      class="w-full textarea textarea-bordered bg-white border-slate-200 focus:outline-none focus:border-slate-300 rounded-lg text-sm text-slate-800">{{ old('maintenance_message', $maintenanceMessage) }}</textarea>
                            <p class="text-xs text-slate-500 mt-2">
                                <i class="ri-information-line text-indigo-400"></i> Pesan ini ditampilkan kepada karyawan saat mode pemeliharaan aktif.
                            </p>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="w-full py-3 bg-slate-900 text-white rounded-xl font-bold shadow-sm hover:bg-slate-800 transition-all flex items-center justify-center gap-2">
                                <i class="ri-save-line"></i> Simpan Pengaturan
                            </button>
                        </div>
                    </form>
                </div>

                {{-- ========== DATABASE BACKUP ========== --}}
                <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                            <i class="ri-database-2-fill text-emerald-500 text-xl"></i> Backup Database
                        </h3>
                        <p class="text-slate-500 text-sm mt-1">Unduh cadangan database dalam format SQL</p>
                    </div>

                    <div class="p-6 space-y-6">
                        <div class="bg-emerald-50 rounded-xl p-5 border border-emerald-100">
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white shadow-sm shadow-emerald-200 flex items-center justify-center shrink-0">
                                    <i class="ri-information-line text-xl"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-emerald-900">Informasi Backup</p>
                                    <ul class="text-xs text-emerald-700 mt-2 space-y-1.5">
                                        <li class="flex items-center gap-1.5"><i class="ri-check-line font-bold"></i> Backup mencakup seluruh tabel dan data</li>
                                        <li class="flex items-center gap-1.5"><i class="ri-check-line font-bold"></i> Format file: SQL (dapat di-import ke MySQL)</li>
                                        <li class="flex items-center gap-1.5"><i class="ri-check-line font-bold"></i> Disarankan backup secara berkala untuk keamanan data</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('admin.setting.backup') }}" method="POST">
                            @csrf
                            <button type="submit" onclick="return confirmBackup()" class="w-full py-3 bg-slate-900 text-white rounded-xl font-bold shadow-sm hover:bg-slate-800 transition-all flex items-center justify-center gap-2">
                                <i class="ri-download-cloud-2-line text-lg"></i> Download Backup Database
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        // Live preview app name
        document.querySelector('input[name="app_name"]').addEventListener('input', function() {
            document.getElementById('preview-name').textContent = this.value || 'Nama Aplikasi';
        });

        // Preview logo image
        function previewLogo(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('logo-preview-container').innerHTML = `<img src="${e.target.result}" alt="Logo" class="w-full h-full object-contain" />`;
                    document.getElementById('sidebar-preview-logo').innerHTML = `<img src="${e.target.result}" alt="Logo" class="w-full h-full object-cover" />`;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Preview favicon image
        function previewFavicon(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('favicon-preview-container').innerHTML = `<img src="${e.target.result}" alt="Favicon" class="w-8 h-8 object-contain" />`;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Confirm backup
        function confirmBackup() {
            Swal.fire({
                title: 'Backup Database?',
                text: 'File SQL akan diunduh ke komputer Anda.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3b82f6',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, Backup Sekarang',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed) {
                    document.querySelector('form[action="{{ route("admin.setting.backup") }}"]').submit();
                }
            });
            return false;
        }

        

        
    </script>
</x-app-layout>
