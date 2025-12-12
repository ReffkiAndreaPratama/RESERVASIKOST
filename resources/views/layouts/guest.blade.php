<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Reservasi Kos') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gradient-to-br from-indigo-100 via-blue-50 to-purple-100">
    <div class="min-h-screen flex justify-center items-center">
        <div class="w-full max-w-md p-8 bg-white bg-opacity-90 shadow-lg rounded-xl backdrop-blur-sm">

            <!-- Logo Rumah -->
            <div class="flex justify-center mb-6">
                <svg class="w-20 h-20 text-indigo-600" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 3l10 9h-3v9h-6v-6h-2v6H5v-9H2z"/>
                </svg>
            </div>

            <!-- Slot untuk form -->
            {{ $slot }}

            <!-- Link ke register -->
            <div class="mt-6 text-center text-sm text-gray-600">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">Daftar sekarang</a>
            </div>
        </div>
    </div>
</body>
</html>
