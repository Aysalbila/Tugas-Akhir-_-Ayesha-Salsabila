<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Popup</title>
    @include("dashboard.layouts.link")
    @vite(["resources/css/app.css", "resources/js/app.js"])
    <style>
        ::-webkit-scrollbar { display: none; }
        body { -ms-overflow-style: none; scrollbar-width: none; background: transparent; }
    </style>
</head>
<body class="font-sans text-slate-700 antialiased p-0 m-0 w-full mb-10 overflow-x-hidden pt-4">
    @yield("container")
    
    @include("dashboard.layouts.script")
    @yield("js")
</body>
</html>
