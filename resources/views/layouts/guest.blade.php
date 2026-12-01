<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Login - Sistem UKS</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#011627] text-[#011627]">
        <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8">

            <div class="text-center mb-6">
                <a href="/" class="text-3xl font-bold text-[#FDFFFC] tracking-tight">
                    Sistem <span class="text-[#2EC4B6]">UKS</span>
                </a>
                <p class="text-sm text-[#FDFFFC]/65 mt-1">
                    Sistem Manajemen Unit Kesehatan Sekolah
                </p>
            </div>

            <div class="w-full sm:max-w-md bg-[#FDFFFC] px-6 py-8 rounded-2xl shadow-xl border border-white/10">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>