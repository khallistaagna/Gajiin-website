<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @fonts

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            
        @endif

        <style>
        .anton {
        font-family: 'Anton', sans-serif;
        }

        body {
        font-family: 'Inter', sans-serif;
        }
        </style>

    </head>
    <body class="bg-[#f8f6f3] overflow-hidden relative pt-20">
        
        {{-- welcomr --}}
            <div class=" relative z-10 max-w-6xl mx-auto px-6 py-16 flex flex-col items-center text-center">
                <!-- Badge -->
                <div class="bg-pink-400 border-4 border-black rounded-2xl px-6 py-2 -rotate-3 shadow-[4px_4px_0px_black]">
                    <p class="font-black uppercase text-xl">Welcome!</p>
                </div>
                <!-- Heading -->
                <h1 class="anton mt-8 text-7xl md:text-9xl leading-[1.1] uppercase tracking-wide font-black">Payroll Made</h1>
                <h1 class="anton text-7xl md:text-9xl font-black leading-[1.1] uppercase tracking-wide text-[#8f7cff]">Simple With Gajiin</h1>
                <!-- Desc -->
                <p class="mt-6 text-xl text-black/80 max-w-2xl mb-5"> Sistem payroll modern untuk mengatur karyawan, penggajian, dan laporan otomatis. </p>

                <!-- Buttons -->
                {{-- <div class="flex flex-wrap items-center justify-center gap-4 mt-8">
                    <button class="bg-black text-white px-8 py-4 rounded-2xl font-semibold text-lg hover:scale-105 transition">Login</button>
                    <button class="border-2 border-black px-8 py-4 rounded-2xl font-semibold text-lg hover:bg-black hover:text-white transition">Register</button>
                </div> --}}


                <div class="w-full lg:max-w-4xl max-w-[335px] mx-auto text-sm mb-6 not-has-[nav]:hidden ">
                    @if (Route::has('login'))
                        <nav class="flex items-center justify-center gap-4">
                            @auth
                                <a
                                    href="{{ url('/dashboard') }}"
                                    class="border-2 border-black px-8 py-4 rounded-2xl font-semibold text-lg hover:bg-black hover:text-white transition"
                                >
                                    Dashboard
                                </a>
                            @else
                                <a
                                    href="{{ route('login') }}"
                                    class="bg-black text-white px-8 py-4 rounded-2xl font-semibold text-lg hover:scale-105 transition"
                                >
                                    Log in
                                </a>

                                @if (Route::has('register'))
                                    <a
                                        href="{{ route('register') }}"
                                        class="bg-black text-white px-8 py-4 rounded-2xl font-semibold text-lg hover:scale-105 transition">
                                        Register
                                    </a>
                                @endif
                            @endauth
                        </nav>
                    @endif
                </div>
            </div>
        {{-- end welcome --}}
        @if (Route::has('login'))
            <div class="h-14.5 hidden lg:block"></div>
        @endif
    </body>
</html>
