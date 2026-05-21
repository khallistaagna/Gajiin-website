<!DOCTYPE html>
<html lang="id">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>{{ $title ?? 'Payroll App' }}</title>

   @vite(['resources/css/app.css', 'resources/js/app.js'])

   {{-- BOX ICON --}}
   <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

   {{-- FONT --}}
   <link rel="preconnect" href="https://fonts.googleapis.com">
   <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
   <link href="https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

   <style>
       body {
           font-family: 'Inter', sans-serif;
       }

       .anton {
           font-family: 'Anton', sans-serif;
       }
   </style>
</head>

<body class="bg-[#fff8f1]">

<div class="flex min-h-screen">

   {{-- ===== SIDEBAR ===== --}}
   <aside class="w-72 bg-[#dccdff] border-r-[4px] border-black flex flex-col">

       {{-- LOGO --}}
       <div class="p-6 border-b-[4px] border-black">
           <div class="flex items-center gap-4">

               
               <div>
                   <h1 class="text-3xl font-extrabold leading-none">
                       Gajiin
                   </h1>
                   <p class="text-sm mt-1 text-gray-700">
                       Payroll Management System
                   </p>
               </div>

           </div>
       </div>

       {{-- MENU --}}
       <nav class="flex-1 p-5 space-y-4">

           <p class="text-sm font-bold text-gray-700 uppercase tracking-wider">
               Menu Utama
           </p>

           {{-- DASHBOARD --}}
           <a href="{{ route('dashboard') }}"
              class="flex items-center gap-4 px-4 py-4 rounded-2xl border-[3px] border-black transition
              {{ request()->routeIs('dashboard')
                 ? 'bg-yellow-300'
                 : 'bg-white hover:-rotate-1 hover:bg-yellow-100' }}">

               <div class="w-12 h-12 rounded-xl bg-pink-300 border-[3px] border-black flex items-center justify-center text-2xl">
                   <i class='bx bxs-dashboard'></i>
               </div>

               <div>
                   <p class="font-extrabold text-lg">Dashboard</p>
                   <p class="text-xs text-gray-600">Overview data payroll</p>
               </div>
           </a>

           {{-- KARYAWAN --}}
           <a href="{{ route('karyawan.index') }}"
              class="flex items-center gap-4 px-4 py-4 rounded-2xl border-[3px] border-black transition
              {{ request()->routeIs('karyawan.*')
                 ? 'bg-green-300'
                 : 'bg-white hover:rotate-1 hover:bg-green-100' }}">

               <div class="w-12 h-12 rounded-xl bg-green-300 border-[3px] border-black flex items-center justify-center text-2xl">
                   <i class='bx bxs-user'></i>
               </div>

               <div>
                   <p class="font-extrabold text-lg">Karyawan</p>
                   <p class="text-xs text-gray-600">Kelola data karyawan</p>
               </div>
           </a>

           {{-- PENGGAJIAN --}}
           <a href="{{ route('gaji.index') }}"
              class="flex items-center gap-4 px-4 py-4 rounded-2xl border-[3px] border-black transition
              {{ request()->routeIs('gaji.*')
                 ? 'bg-blue-300'
                 : 'bg-white hover:-rotate-1 hover:bg-blue-100' }}">

               <div class="w-12 h-12 rounded-xl bg-blue-300 border-[3px] border-black flex items-center justify-center text-2xl">
                   <i class='bx bxs-wallet'></i>
               </div>

               <div>
                   <p class="font-extrabold text-lg">Penggajian</p>
                   <p class="text-xs text-gray-600">Kelola slip gaji</p>
               </div>
           </a>

           {{-- CEK SLIP --}}
           <a href="{{ route('karyawan.index') }}"
              class="flex items-center gap-4 px-4 py-4 rounded-2xl border-[3px] border-black transition
              {{ request()->routeIs('slip.*')
                 ? 'bg-pink-300'
                 : 'bg-white hover:rotate-1 hover:bg-pink-100' }}">

               <div class="w-12 h-12 rounded-xl bg-yellow-300 border-[3px] border-black flex items-center justify-center text-2xl">
                   <i class='bx bxs-file'></i>
               </div>

               <div>
                   <p class="font-extrabold text-lg">Slip Gaji</p>
                   <p class="text-xs text-gray-600">Cek & download slip</p>
               </div>
           </a>

       </nav>

       {{-- USER --}}
       <div class="p-5 border-t-[4px] border-black bg-[#cdb7ff]">

           <div class="bg-white border-[3px] border-black rounded-2xl p-4">

               <div class="flex items-center gap-4">

                   <div class="w-14 h-14 rounded-2xl bg-pink-300 border-[3px] border-black flex items-center justify-center font-extrabold text-xl">
                       {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                   </div>

                   <div class="flex-1">
                       <p class="font-extrabold text-lg leading-none">
                           {{ auth()->user()->name }}
                       </p>

                       <p class="text-sm text-gray-600 mt-1">
                           {{ auth()->user()->role_as == 0 ? 'HRD / Admin' : 'Karyawan' }}
                       </p>
                   </div>

               </div>

               {{-- LOGOUT --}}
               <form method="POST" action="{{ route('logout') }}" class="mt-4">
                   @csrf

                   <button type="submit"
                       class="w-full bg-red-400 hover:bg-red-500 transition border-[3px] border-black rounded-2xl py-3 font-extrabold text-lg flex items-center justify-center gap-2">

                       <i class='bx bx-log-out text-2xl'></i>
                       Logout
                   </button>
               </form>

           </div>

       </div>

   </aside>
   {{-- ===== END SIDEBAR ===== --}}



   {{-- ===== MAIN ===== --}}
   <div class="flex-1 flex flex-col">

       {{-- ===== TOPBAR ===== --}}
       <header class="bg-[#fff2c8] border-b-[4px] border-black px-8 py-5">

           <div class="flex justify-between items-center flex-wrap gap-5">

               <div>
                   <h1 class="text-4xl font-extrabold leading-none">
                       {{ $title ?? 'Dashboard' }}
                   </h1>

                   <p class="text-gray-700 mt-2 text-lg">
                       Selamat datang di sistem payroll ✨
                   </p>
               </div>

               <div class="bg-white border-[3px] border-black rounded-2xl px-6 py-3 rotate-[-2deg]">

                   <div class="flex items-center gap-3">

                       <div class="w-12 h-12 rounded-xl bg-blue-300 border-[3px] border-black flex items-center justify-center text-2xl">
                           📅
                       </div>

                       <div>
                           <p class="text-sm text-gray-500">
                               Hari ini
                           </p>

                           <p class="font-extrabold text-lg">
                               {{ now()->translatedFormat('l, d F Y') }}
                           </p>
                       </div>

                   </div>

               </div>

           </div>

       </header>
       {{-- ===== END TOPBAR ===== --}}



       {{-- ===== CONTENT ===== --}}
       <main class="flex-1 p-8 overflow-auto">
           @yield('content')
       </main>

   </div>
   {{-- ===== END MAIN ===== --}}

</div>

</body>
</html>