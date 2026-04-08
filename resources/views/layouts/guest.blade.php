<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

<<<<<<< HEAD
        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
            <div>
                <a href="/">
                    <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
=======
        <title>{{ config('app.name', 'Form') }}</title>
        <link rel="apple-touch-icon" sizes="180x180" href="favicon_io/apple-touch-icon.png">
        <link rel="icon" type="image/png" sizes="32x32" href="favicon_io/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="16x16" href="favicon_io/favicon-16x16.png">
        <link rel="manifest" href="favicon_io/site.webmanifest">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Syncopate:wght@700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body { 
                font-family: 'Inter', sans-serif; 
                background-color: #0d0d0d; 
                color: #e0e0e0;
                overflow: hidden; /* Mencegah scroll yang tidak perlu */
            }
            .syncopate { font-family: 'Syncopate', sans-serif; }
            
            /* Efek Neon Glow Halus di Belakang Card */
            .neon-bg {
                position: fixed;
                width: 300px;
                height: 300px;
                background: rgba(255, 43, 43, 0.03); /* Aksen Merah tipis */
                filter: blur(100px);
                border-radius: 50%;
                z-index: -1;
            }
        </style>
    </head>
    <body class="antialiased">
        
        <div class="neon-bg top-[-50px] left-[-50px]"></div>
        <div class="neon-bg bottom-[-50px] right-[-50px]"></div>

        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-10 sm:pt-0">
            <div class="mb-10 transition-transform duration-500 hover:scale-110">
                <a href="/" class="syncopate text-5xl font-bold text-white tracking-tighter">
                    R<span class="text-[#ff2b2b] drop-shadow-[0_0_8px_#ff2b2b]">.</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md px-10 py-12 bg-white/[0.02] shadow-[0_20px_80px_rgba(0,0,0,0.4)] overflow-hidden sm:rounded-2xl backdrop-blur-2xl">
            {{ $slot }}
            </div>
            
            <a href="/" class="mt-10 text-xs text-gray-600 hover:text-white transition-all uppercase tracking-[2px]">
                &larr; Back to Portfolio
            </a>
        </div>
    </body>
</html>
>>>>>>> 23deba2907c6c61ed492ed2c5f7695c52e8efdb4
