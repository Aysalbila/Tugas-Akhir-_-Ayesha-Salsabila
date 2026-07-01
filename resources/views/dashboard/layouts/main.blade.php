<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}" data-theme="light" class="scroll-smooth">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>{{ $title }}</title>
        <link rel="icon" type="image/png" href="{{ !empty($appFavicon) ? asset('storage/' . $appFavicon) : asset('img/favicon.png') }}" />
        @include("dashboard.layouts.link")
        @yield("css")
        @vite(["resources/css/app.css", "resources/js/app.js"])
        <style>
            /* Hide scrollbar for smooth app feeling */
            ::-webkit-scrollbar { display: none; }
            body { -ms-overflow-style: none; scrollbar-width: none; }
        </style>
    </head>
    <body class="bg-gray-100 font-sans text-slate-700 antialiased selection:bg-blue-200">
        <div class="mx-auto w-full max-w-full min-h-screen bg-slate-50 relative shadow-2xl overflow-x-hidden flex flex-col">
            <!-- Formal Header Area (Removed for cleaner look) -->

            <!-- Main Content Area -->
            <main class="relative z-10 flex-grow pb-24 overflow-y-auto">
                @include("dashboard.layouts.navbar")
                <div class="px-5 md:px-12 py-4">
                    @yield("container")
                </div>
            </main>

            <!-- Bottom Navigation -->
            @include("dashboard.layouts.sidebar")
        </div>

        @include("dashboard.layouts.script")
        @yield("js")
        @vite('resources/js/app.js')
    </body>
</html>
