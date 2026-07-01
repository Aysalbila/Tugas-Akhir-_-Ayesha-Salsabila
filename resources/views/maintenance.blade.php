<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemeliharaan Sistem - {{ $appName ?? 'Presensi Hub' }}</title>
    <link rel="icon" type="image/png" href="{{ !empty($appFavicon) ? asset('storage/' . $appFavicon) : asset('img/favicon.png') }}" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
            overflow: hidden;
        }
        .gear-spin {
            animation: spin 8s linear infinite;
        }
        .gear-spin-reverse {
            animation: spin-reverse 6s linear infinite;
        }
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        @keyframes spin-reverse {
            from { transform: rotate(360deg); }
            to { transform: rotate(0deg); }
        }
        .pulse-dot {
            animation: pulse-dot 2s ease-in-out infinite;
        }
        @keyframes pulse-dot {
            0%, 100% { opacity: 0.3; transform: scale(0.8); }
            50% { opacity: 1; transform: scale(1.2); }
        }
        .float {
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
    </style>
</head>
<body class="font-sans antialiased text-white">
    {{-- Decorative Background Elements --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-72 h-72 bg-emerald-500/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-teal-500/5 rounded-full blur-3xl"></div>
    </div>

    <div class="relative z-10 text-center px-6 max-w-lg mx-auto">
        {{-- Gear Animation --}}
        <div class="relative w-32 h-32 mx-auto mb-8">
            <svg class="gear-spin absolute inset-0 w-full h-full text-emerald-500/30" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 15.5A3.5 3.5 0 0 1 8.5 12 3.5 3.5 0 0 1 12 8.5a3.5 3.5 0 0 1 3.5 3.5 3.5 3.5 0 0 1-3.5 3.5m7.43-2.53c.04-.32.07-.64.07-.97 0-.33-.03-.66-.07-1l2.11-1.63c.19-.15.24-.42.12-.64l-2-3.46c-.12-.22-.39-.3-.61-.22l-2.49 1c-.52-.4-1.08-.73-1.69-.98l-.38-2.65A.488.488 0 0 0 14 2h-4c-.25 0-.46.18-.49.42l-.38 2.65c-.61.25-1.17.59-1.69.98l-2.49-1c-.23-.09-.49 0-.61.22l-2 3.46c-.13.22-.07.49.12.64L4.57 11c-.04.34-.07.67-.07 1 0 .33.03.65.07.97l-2.11 1.66c-.19.15-.25.42-.12.64l2 3.46c.12.22.39.3.61.22l2.49-1.01c.52.4 1.08.73 1.69.98l.38 2.65c.03.24.24.42.49.42h4c.25 0 .46-.18.49-.42l.38-2.65c.61-.25 1.17-.58 1.69-.98l2.49 1.01c.22.08.49 0 .61-.22l2-3.46c.12-.22.07-.49-.12-.64l-2.11-1.66Z"/>
            </svg>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-emerald-500 to-teal-400 flex items-center justify-center shadow-lg shadow-emerald-500/30 float">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17l-5.1-5.1m0 0L12 4.4m-5.68 5.68h11.36M20.49 17H3.51"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Title --}}
        <h1 class="text-3xl md:text-4xl font-bold mb-3 bg-gradient-to-r from-emerald-400 to-teal-300 bg-clip-text text-transparent">
            Sedang Dalam Pemeliharaan
        </h1>

        {{-- App Name --}}
        <p class="text-slate-400 text-sm font-semibold uppercase tracking-widest mb-6">{{ $appName ?? 'Presensi Hub' }}</p>

        {{-- Message --}}
        <div class="bg-white/5 backdrop-blur-md rounded-2xl border border-white/10 p-6 mb-8">
            <p class="text-slate-300 leading-relaxed">
                {{ $maintenanceMessage ?? 'Sistem sedang dalam pemeliharaan. Silakan coba beberapa saat lagi.' }}
            </p>
        </div>

        {{-- Loading Dots --}}
        <div class="flex items-center justify-center gap-2 mb-8">
            <div class="w-2 h-2 rounded-full bg-emerald-400 pulse-dot" style="animation-delay: 0s"></div>
            <div class="w-2 h-2 rounded-full bg-emerald-400 pulse-dot" style="animation-delay: 0.3s"></div>
            <div class="w-2 h-2 rounded-full bg-emerald-400 pulse-dot" style="animation-delay: 0.6s"></div>
        </div>

        {{-- Admin Login Link --}}
        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-xs text-slate-500 hover:text-emerald-400 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
            </svg>
            Admin Login
        </a>
    </div>
</body>
</html>
