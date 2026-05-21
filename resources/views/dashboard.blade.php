@extends('layouts.app')

@section('content')

<!-- GOOGLE FONT -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>
    .anton {
        font-family: 'Anton', sans-serif;
    }

    body {
        font-family: 'Inter', sans-serif;
    }
</style>
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>
            <h1 class="text-4xl font-black text-black ">
                Dashboard
            </h1>

            <p class="text-gray-500 mt-1">
                Monitor data payroll dan karyawan perusahaan
            </p>
        </div>

        <div class="flex items-center gap-3">

            <button class="w-11 h-11 rounded-2xl border-2 border-black bg-white flex items-center justify-center hover:bg-pink-100 transition">

                <svg class="w-5 h-5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V4a2 2 0 10-4 0v1.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>

                </svg>

            </button>

            <div class="bg-white border-2 border-black rounded-2xl px-4 py-2 flex items-center gap-3 shadow-[4px_4px_0px_#000]">

                <div class="w-10 h-10 rounded-full bg-pink-200 flex items-center justify-center font-bold">
                    K
                </div>

                <div>
                    <h3 class="font-bold text-sm text-black">
                        khallista
                    </h3>

                    <p class="text-xs text-gray-500">
                        HRD / Admin
                    </p>
                </div>

            </div>

        </div>

    </div>



    {{-- STAT CARD --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">

        {{-- CARD 1 --}}
        <div class="bg-white border-2 border-black rounded-[28px] p-6 shadow-[6px_6px_0px_#000]">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-gray-500 text-sm font-medium">
                        Total Karyawan
                    </p>

                    <h2 class="text-4xl font-black mt-2 text-black">
                        24
                    </h2>

                    <p class="text-green-500 text-sm font-bold mt-2">
                        ↑ 12%
                    </p>

                </div>

                <div class="w-16 h-16 rounded-2xl bg-[#ede9ff] border-2 border-black flex items-center justify-center">

                    <svg class="w-8 h-8 text-[#6C63FF]"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>

                    </svg>

                </div>

            </div>

        </div>



        {{-- CARD 2 --}}
        <div class="bg-white border-2 border-black rounded-[28px] p-6 shadow-[6px_6px_0px_#000]">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-gray-500 text-sm font-medium">
                        Digaji Bulan Ini
                    </p>

                    <h2 class="text-4xl font-black mt-2 text-black">
                        20
                    </h2>

                    <p class="text-green-500 text-sm font-bold mt-2">
                        ↑ 5%
                    </p>

                </div>

                <div class="w-16 h-16 rounded-2xl bg-[#dcfce7] border-2 border-black flex items-center justify-center">

                    <svg class="w-8 h-8 text-[#22c55e]"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>

                    </svg>

                </div>

            </div>

        </div>



        {{-- CARD 3 --}}
        <div class="bg-white border-2 border-black rounded-[28px] p-6 shadow-[6px_6px_0px_#000]">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-gray-500 text-sm font-medium">
                        Total Gaji
                    </p>

                    <h2 class="text-2xl font-black mt-2 text-black">
                        Rp 98JT
                    </h2>

                    <p class="text-green-500 text-sm font-bold mt-2">
                        ↑ 5%
                    </p>

                </div>

                <div class="w-16 h-16 rounded-2xl bg-[#fef3c7] border-2 border-black flex items-center justify-center">

                    <svg class="w-8 h-8 text-[#f59e0b]"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>

                    </svg>

                </div>

            </div>

        </div>



        {{-- CARD 4 --}}
        <div class="bg-white border-2 border-black rounded-[28px] p-6 shadow-[6px_6px_0px_#000]">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-gray-500 text-sm font-medium">
                        Periode
                    </p>

                    <h2 class="text-3xl font-black mt-2 text-black">
                        Mei 2025
                    </h2>

                </div>

                <div class="w-16 h-16 rounded-2xl bg-pink-100 border-2 border-black flex items-center justify-center">

                    <svg class="w-8 h-8 text-pink-500"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>

                    </svg>

                </div>

            </div>

        </div>

    </div>



    {{-- TABLE --}}
    <div class="bg-white border-2 border-black rounded-[35px] overflow-hidden shadow-[8px_8px_0px_#000]">

        {{-- HEADER --}}
        <div class="px-7 py-6 border-b-2 border-black flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

            <div>

                <h2 class="text-2xl font-black text-black uppercase">
                    Daftar Karyawan
                </h2>

                <p class="text-gray-500 mt-1">
                    Kelola seluruh data karyawan perusahaan
                </p>

            </div>


            <div class="flex flex-col md:flex-row items-center gap-3">

                {{-- SEARCH --}}
                <div class="relative w-full md:w-[260px]">

                    <input
                        type="text"
                        placeholder="Cari karyawan..."
                        class="w-full h-12 rounded-2xl border-2 border-black bg-[#f8f8f8] pl-12 pr-4 outline-none focus:bg-white"
                    >

                    <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z"/>

                    </svg>

                </div>


                {{-- BUTTON --}}
                <button
                    class="h-12 px-6 bg-pink-500 hover:bg-pink-600 transition border-2 border-black rounded-2xl text-white font-bold text-sm shadow-[4px_4px_0px_#000]">

                    + Tambah Karyawan

                </button>

            </div>

        </div>



        {{-- TABLE --}}
        <div class="overflow-x-auto">

            <table class="w-full min-w-[1000px]">

                <thead>

                    <tr class="bg-[#fdf4ff] border-b-2 border-black text-sm uppercase text-black">

                        <th class="px-6 py-5 text-left font-black">
                            No
                        </th>

                        <th class="px-6 py-5 text-left font-black">
                            Karyawan
                        </th>

                        <th class="px-6 py-5 text-left font-black">
                            NIP
                        </th>

                        <th class="px-6 py-5 text-left font-black">
                            Jabatan
                        </th>

                        <th class="px-6 py-5 text-left font-black">
                            Gaji
                        </th>

                        <th class="px-6 py-5 text-left font-black">
                            Status
                        </th>

                        <th class="px-6 py-5 text-left font-black">
                            Aksi
                        </th>

                    </tr>

                </thead>



                <tbody class="divide-y-2 divide-black/5">

                    {{-- ROW 1 --}}
                    <tr class="hover:bg-pink-50 transition">

                        <td class="px-6 py-5 font-bold text-gray-500">
                            1
                        </td>

                        <td class="px-6 py-5">

                            <div class="flex items-center gap-4">

                                <div class="w-12 h-12 rounded-2xl border-2 border-black bg-pink-100 flex items-center justify-center font-black text-pink-500 uppercase">
                                    A
                                </div>

                                <div>

                                    <h3 class="font-bold text-black">
                                        Amanda Putri
                                    </h3>

                                    <p class="text-sm text-gray-500">
                                        amanda@gmail.com
                                    </p>

                                </div>

                            </div>

                        </td>

                        <td class="px-6 py-5 font-medium text-gray-600">
                            2025001
                        </td>

                        <td class="px-6 py-5">

                            <div>

                                <h3 class="font-bold text-black">
                                    UI Designer
                                </h3>

                                <p class="text-sm text-gray-500">
                                    Creative Team
                                </p>

                            </div>

                        </td>

                        <td class="px-6 py-5 font-black text-black">
                            Rp 7.500.000
                        </td>

                        <td class="px-6 py-5">

                            <span class="px-4 py-2 rounded-full bg-green-100 border border-green-400 text-green-600 text-xs font-bold">
                                Active
                            </span>

                        </td>

                        <td class="px-6 py-5">

                            <div class="flex items-center gap-3">

                                <button class="px-4 py-2 rounded-xl border-2 border-black bg-yellow-300 hover:-translate-y-1 transition font-bold text-sm">
                                    Edit
                                </button>

                                <button class="px-4 py-2 rounded-xl border-2 border-black bg-red-300 hover:-translate-y-1 transition font-bold text-sm text-white">
                                    Hapus
                                </button>

                            </div>

                        </td>

                    </tr>



                    {{-- ROW 2 --}}
                    <tr class="hover:bg-pink-50 transition">

                        <td class="px-6 py-5 font-bold text-gray-500">
                            2
                        </td>

                        <td class="px-6 py-5">

                            <div class="flex items-center gap-4">

                                <div class="w-12 h-12 rounded-2xl border-2 border-black bg-blue-100 flex items-center justify-center font-black text-blue-500 uppercase">
                                    R
                                </div>

                                <div>

                                    <h3 class="font-bold text-black">
                                        Rizky Maulana
                                    </h3>

                                    <p class="text-sm text-gray-500">
                                        rizky@gmail.com
                                    </p>

                                </div>

                            </div>

                        </td>

                        <td class="px-6 py-5 font-medium text-gray-600">
                            2025002
                        </td>

                        <td class="px-6 py-5">

                            <div>

                                <h3 class="font-bold text-black">
                                    Frontend Developer
                                </h3>

                                <p class="text-sm text-gray-500">
                                    Developer Team
                                </p>

                            </div>

                        </td>

                        <td class="px-6 py-5 font-black text-black">
                            Rp 9.000.000
                        </td>

                        <td class="px-6 py-5">

                            <span class="px-4 py-2 rounded-full bg-yellow-100 border border-yellow-400 text-yellow-600 text-xs font-bold">
                                Pending
                            </span>

                        </td>

                        <td class="px-6 py-5">

                            <div class="flex items-center gap-3">

                                <button class="px-4 py-2 rounded-xl border-2 border-black bg-yellow-300 hover:-translate-y-1 transition font-bold text-sm">
                                    Edit
                                </button>

                                <button class="px-4 py-2 rounded-xl border-2 border-black bg-red-300 hover:-translate-y-1 transition font-bold text-sm text-white">
                                    Hapus
                                </button>

                            </div>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection