<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - {{ $appName ?? 'E-Presensi' }}</title>
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700&display=swap" rel="stylesheet" />
    <link href="{{ asset('vendor/remixicon/remixicon.css') }}" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-xl shadow-lg shadow-slate-200/50 p-8 border border-slate-200">
        <!-- Logo / Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-lg bg-blue-50 border border-blue-100 text-blue-700 mb-4">
                <i class="ri-admin-fill text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-slate-800">Admin Panel</h1>
            <p class="text-sm text-slate-500 mt-1">Sistem Informasi E-Presensi</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <i class="ri-mail-line text-slate-400"></i>
                    </div>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="block w-full pl-10 pr-3 py-2.5 bg-slate-50 border border-slate-300 text-slate-800 rounded-lg focus:bg-white focus:ring-2 focus:ring-blue-600 focus:border-blue-600 text-sm transition-colors" placeholder="Masukkan email">
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-red-500 text-xs" />
            </div>

            <!-- Password -->
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-sm font-semibold text-slate-700">Password</label>
                </div>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <i class="ri-lock-line text-slate-400"></i>
                    </div>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                        class="block w-full pl-10 pr-10 py-2.5 bg-slate-50 border border-slate-300 text-slate-800 rounded-lg focus:bg-white focus:ring-2 focus:ring-blue-600 focus:border-blue-600 text-sm transition-colors" placeholder="••••••••">
                    <button type="button" onclick="togglePassword('password', 'toggleIcon')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-blue-600 transition-colors">
                        <i id="toggleIcon" class="ri-eye-off-line"></i>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-red-500 text-xs" />
            </div>

            <!-- Options -->
            <div class="flex items-center justify-between pt-1">
                <div class="flex items-center">
                    <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 text-blue-600 bg-slate-50 border-slate-300 rounded focus:ring-blue-500 cursor-pointer">
                    <label for="remember_me" class="ml-2 block text-sm text-slate-600 cursor-pointer select-none">Ingat saya</label>
                </div>
                
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700 transition-colors">Lupa Password?</a>
                @endif
            </div>

            <!-- Submit -->
            <button type="submit" class="w-full py-3 px-4 rounded-lg shadow-sm text-sm font-bold text-white bg-blue-700 hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600 transition-all mt-4">
                Masuk
            </button>
        </form>

        <div class="mt-8 text-center">
            <a href="{{ url('/') }}" class="text-sm text-slate-400 hover:text-slate-600 transition-colors inline-flex items-center gap-1">
                <i class="ri-arrow-left-line"></i> Kembali
            </a>
        </div>
    </div>

    <!-- SweetAlert2 -->
    <script src="{{ asset('vendor/sweetalert2/sweetalert2.min.js') }}"></script>
    <script>
        @if ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal',
                text: '{{ $errors->first() }}',
                confirmButtonColor: '#2563eb',
                customClass: {
                    popup: 'rounded-xl',
                    confirmButton: 'bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition-all'
                }
            });
        @endif

        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('ri-eye-off-line');
                icon.classList.add('ri-eye-line');
            } else {
                input.type = 'password';
                icon.classList.remove('ri-eye-line');
                icon.classList.add('ri-eye-off-line');
            }
        }
    </script>
</body>
</html>
