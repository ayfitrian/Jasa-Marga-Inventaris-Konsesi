<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts: Menggunakan Poppins agar lebih modern -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
        
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                font-family: 'Poppins', sans-serif;
            }
            .text-shadow { text-shadow: 0 2px 4px rgba(0, 0, 0, 0.4); }
        </style>
        
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gray-50">
        <div class="min-h-screen flex">
            <!-- Kolom Kiri: Area Gambar dan Teks (hanya tampil di layar besar) -->
            <div class="hidden lg:flex w-1/2 bg-cover bg-center relative" style="clip-path: polygon(0 0, 100% 0, 85% 100%, 0% 100%); background-image: url('{{ asset('images/auth-bg.jpg') }}')">
                <div class="absolute inset-0 bg-jm-blue/80"></div>
                <div class="relative p-12 flex flex-col justify-center text-white">
                    <div class="w-full pr-6">
                        <h1 class="text-5xl font-bold leading-tight text-shadow">
                            Sistem Informasi Inventaris Konsesi
                        </h1>
                        <p class="mt-4 text-lg text-blue-200 text-shadow">
                            ___________________________
                        </p>
                        <p class="mt-4 text-lg text-blue-200 text-shadow">
                            Aplikasi ini dirancang untuk mendukung pengelolaan aset jalan tol secara terintegrasi, efisien, dan akurat, mulai dari pencatatan inventaris, pemantauan kondisi, hingga perencanaan pemeliharaan.
                        </p>
                        <p class="mt-4 text-lg text-blue-200 text-shadow">
                            Dapatkan kemudahan dalam mengelola dan melaporkan data aset kapan saja, di mana saja.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Area Form Putih -->
            <div class="w-full lg:w-1/2 flex flex-col p-8 sm:p-12 bg-gray-50">
                {{-- Slot untuk Form (login.blade.php atau register.blade.php) --}}
                {{ $slot }}
            </div>
        </div>
        @livewireScripts
    </body>
</html>
