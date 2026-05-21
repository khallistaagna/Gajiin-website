@extends('layouts.app')

@section('title', 'Detail Slip Gaji')

@section('content')

<div class="min-h-screen bg-[#f4f4f4] p-6">

    {{-- HEADER --}}
    <div class="flex items-start justify-between mb-8">

        <div class="flex items-center gap-4">

            {{-- BACK --}}
            <a href="{{ route('gaji.index') }}"
                class="w-14 h-14 rounded-2xl border-[3px] border-black bg-white flex items-center justify-center shadow-[4px_4px_0px_black] hover:translate-y-[2px] transition">

                <svg class="w-6 h-6"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="3"
                        d="M15 19l-7-7 7-7"/>

                </svg>

            </a>

            {{-- TITLE --}}
            <div>

                <h1 class="text-5xl font-black text-black">
                    Detail Slip Gaji
                </h1>

                <p class="text-gray-500 text-xl mt-2">

                    {{
                        \Carbon\Carbon::create()
                        ->month($salary->bulan)
                        ->translatedFormat('F')
                    }}

                    {{ $salary->tahun }}

                </p>

            </div>

        </div>

        {{-- STATUS --}}
        <div
            class="bg-green-300 border-[3px] border-black rounded-2xl px-6 py-3 text-lg font-black">

            ✓ Slip Tersimpan

        </div>

    </div>

    {{-- GRID --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- LEFT --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- EMPLOYEE CARD --}}
            <div
                class="bg-[#f7f7f7] border-[4px] border-black rounded-[35px] p-8">

                <div class="flex items-center gap-5 mb-8">

                    {{-- AVATAR --}}
                    <div
                        class="w-20 h-20 rounded-3xl bg-pink-300 border-[3px] border-black flex items-center justify-center text-4xl font-black">

                        {{ strtoupper(substr($salary->employee->name, 0, 1)) }}

                    </div>

                    {{-- NAME --}}
                    <div>

                        <h2 class="text-3xl font-black">
                            {{ $salary->employee->name }}
                        </h2>

                        <p class="text-gray-500 text-xl mt-1">
                            {{ $salary->employee->position ?? '-' }}
                        </p>

                    </div>

                </div>

                {{-- INFO --}}
                <div class="space-y-4">

                    <div
                        class="bg-white border-[3px] border-black rounded-2xl px-5 py-4 flex justify-between items-center">

                        <span class="font-bold text-gray-500">
                            NIK
                        </span>

                        <span class="text-lg font-black">
                            {{ $salary->employee->nik }}
                        </span>

                    </div>

                    <div
                        class="bg-white border-[3px] border-black rounded-2xl px-5 py-4 flex justify-between items-center">

                        <span class="font-bold text-gray-500">
                            Jabatan
                        </span>

                        <span class="text-lg font-black">
                            {{ $salary->employee->position ?? '-' }}
                        </span>

                    </div>

                    <div
                        class="bg-white border-[3px] border-black rounded-2xl px-5 py-4 flex justify-between items-center">

                        <span class="font-bold text-gray-500">
                            Periode
                        </span>

                        <span class="text-lg font-black">

                            {{
                                \Carbon\Carbon::create()
                                ->month($salary->bulan)
                                ->translatedFormat('F')
                            }}

                            {{ $salary->tahun }}

                        </span>

                    </div>

                </div>

            </div>

            {{-- SALARY CARD --}}
            <div
                class="bg-[#f7f7f7] border-[4px] border-black rounded-[35px] p-8">

                <h2 class="text-3xl font-black mb-8">
                    Komponen Gaji
                </h2>

                {{-- PENDAPATAN --}}
                <div class="mb-8">

                    <div
                        class="inline-flex bg-yellow-200 border-[3px] border-black rounded-2xl px-5 py-2 text-lg font-black mb-5">

                        Pendapatan

                    </div>

                    <div class="space-y-4">

                        {{-- GAJI --}}
                        <div
                            class="bg-white border-[3px] border-black rounded-2xl px-5 py-4 flex justify-between items-center">

                            <span class="font-bold">
                                Gaji Pokok
                            </span>

                            <span class="text-xl font-black">

                                Rp
                                {{ number_format($salary->gaji_pokok, 0, ',', '.') }}

                            </span>

                        </div>

                        {{-- MAKAN --}}
                        <div
                            class="bg-green-200 border-[3px] border-black rounded-2xl px-5 py-4 flex justify-between items-center">

                            <span class="font-bold">
                                Tunjangan Makan
                            </span>

                            <span class="text-xl font-black text-green-700">

                                + Rp
                                {{ number_format($salary->tunjangan_makan, 0, ',', '.') }}

                            </span>

                        </div>

                        {{-- TRANSPORT --}}
                        <div
                            class="bg-green-200 border-[3px] border-black rounded-2xl px-5 py-4 flex justify-between items-center">

                            <span class="font-bold">
                                Tunjangan Transportasi
                            </span>

                            <span class="text-xl font-black text-green-700">

                                + Rp
                                {{ number_format($salary->tunjangan_transportasi, 0, ',', '.') }}

                            </span>

                        </div>

                    </div>

                </div>

                {{-- POTONGAN --}}
                <div>

                    <div
                        class="inline-flex bg-red-200 border-[3px] border-black rounded-2xl px-5 py-2 text-lg font-black mb-5">

                        Potongan

                    </div>

                    <div
                        class="bg-white border-[3px] border-black rounded-2xl px-5 py-4 flex justify-between items-center">

                        <span class="font-bold">
                            Potongan
                        </span>

                        <span class="text-xl font-black text-red-600">

                            - Rp
                            {{ number_format($salary->potongan, 0, ',', '.') }}

                        </span>

                    </div>

                </div>

            </div>

        </div>

        {{-- RIGHT --}}
        <div class="space-y-6">

            {{-- SUMMARY --}}
            <div
                class="bg-[#f7f7f7] border-[4px] border-black rounded-[35px] p-8">

                <h2 class="text-3xl font-black mb-8">
                    Ringkasan
                </h2>

                <div
                    class="bg-white border-[4px] border-black rounded-[30px] p-8 text-center">

                    <p class="text-gray-500 font-bold text-lg mb-3">
                        Total Diterima
                    </p>

                    <h3 class="text-4xl font-black text-blue-600 leading-tight">

                        Rp
                        {{ number_format($salary->gaji_bersih, 0, ',', '.') }}

                    </h3>

                    <p class="text-gray-400 font-semibold mt-3">

                        {{
                            \Carbon\Carbon::create()
                            ->month($salary->bulan)
                            ->translatedFormat('F')
                        }}

                        {{ $salary->tahun }}

                    </p>

                </div>

                {{-- BADGE --}}
                <div class="mt-5 flex justify-center">

                    <div
                        class="bg-green-300 border-[3px] border-black rounded-2xl px-5 py-2 text-sm font-black">

                        ✓ Gaji Sudah Dibayarkan

                    </div>

                </div>

            </div>

            {{-- ACTION --}}
            <div
                class="bg-[#f7f7f7] border-[4px] border-black rounded-[35px] p-8">

                <h2 class="text-3xl font-black mb-6">
                    Aksi
                </h2>

                <a href="{{ route('gaji.download', $salary->id) }}"
                    class="block w-full text-center bg-blue-400 hover:bg-blue-500 transition border-[3px] border-black rounded-2xl py-5 text-2xl font-black shadow-[4px_4px_0px_black]">

                    Download Slip

                </a>

            </div>

        </div>

    </div>

</div>

@endsection