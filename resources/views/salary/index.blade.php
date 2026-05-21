@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-[#f4f4f4] p-6">

    {{-- HEADER --}}
    <div class="flex items-start justify-between mb-8">

        <div>
            <h1 class="text-5xl font-black text-black">
                Data Penggajian
            </h1>

            <p class="text-gray-500 text-xl mt-2">
                Kelola slip gaji seluruh karyawan
            </p>
        </div>

        <button
            class="bg-pink-500 hover:bg-pink-600 transition text-white px-8 py-4 rounded-3xl border-[3px] border-black shadow-[4px_4px_0px_black] font-black text-xl">
            + Export
        </button>

    </div>

    {{-- ALERT --}}
    @if (session('succes'))
        <div
            class="mb-6 bg-green-200 border-[3px] border-black rounded-[25px] px-6 py-4 font-bold text-green-900">
            {{ session('succes') }}
        </div>
    @endif

    {{-- FILTER --}}
    <div
        class="bg-[#f7f7f7] border-[4px] border-black rounded-[35px] p-6 mb-6">

        <div class="flex flex-wrap items-end gap-5">

            {{-- BULAN --}}
            <div>
                <label class="block text-lg font-black mb-3">
                    Bulan
                </label>

                <select
                    class="bg-yellow-200 border-[3px] border-black rounded-2xl px-5 py-3 font-bold text-lg focus:outline-none">

                    <option>Januari</option>
                    <option>Februari</option>
                    <option>Maret</option>
                    <option>April</option>
                    <option selected>Mei</option>
                    <option>Juni</option>
                    <option>Juli</option>
                    <option>Agustus</option>
                    <option>September</option>
                    <option>Oktober</option>
                    <option>November</option>
                    <option>Desember</option>

                </select>
            </div>

            {{-- TAHUN --}}
            <div>
                <label class="block text-lg font-black mb-3">
                    Tahun
                </label>

                <select
                    class="bg-yellow-200 border-[3px] border-black rounded-2xl px-8 py-3 font-bold text-lg focus:outline-none">

                    <option>2023</option>
                    <option>2024</option>
                    <option selected>2025</option>

                </select>
            </div>

            {{-- BUTTON --}}
            <button
                class="bg-black text-white px-7 py-3 rounded-2xl border-[3px] border-black text-lg font-black shadow-[4px_4px_0px_#6b7280] hover:translate-x-[2px] hover:translate-y-[2px] transition">

                Tampilkan

            </button>

        </div>

    </div>

    {{-- TABLE CARD --}}
    <div
        class="bg-[#f7f7f7] border-[4px] border-black rounded-[40px] overflow-hidden">

        {{-- TOP --}}
        <div class="p-8 flex items-center justify-between">

            <div>
                <h2 class="text-4xl font-black">
                    Data Penggajian
                </h2>

                <p class="text-gray-500 text-xl mt-2">
                    Semua data slip gaji karyawan
                </p>
            </div>

            {{-- SEARCH --}}
            <div
                class="w-[360px] h-[70px] rounded-[24px] border-[4px] border-black bg-white flex items-center px-6">

                <svg class="w-7 h-7 text-gray-500 mr-4"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />

                </svg>

                <span class="text-gray-400 text-xl">
                    Cari karyawan...
                </span>

            </div>

        </div>

        {{-- TABLE --}}
        <div class="border-t-[4px] border-black overflow-x-auto">

            <table class="w-full min-w-[1200px]">

                {{-- HEAD --}}
                <thead>

                    <tr
                        class="bg-[#ece9e9] border-b-[4px] border-black text-black text-lg font-black">

                        <th class="px-6 py-5 text-left">NO</th>
                        <th class="px-6 py-5 text-left">KARYAWAN</th>
                        <th class="px-6 py-5 text-left">JABATAN</th>
                        <th class="px-6 py-5 text-left">GAJI</th>
                        <th class="px-6 py-5 text-left">TUNJANGAN</th>
                        <th class="px-6 py-5 text-left">POTONGAN</th>
                        <th class="px-6 py-5 text-left">TOTAL</th>
                        <th class="px-6 py-5 text-center">AKSI</th>

                    </tr>

                </thead>

                {{-- BODY --}}
                <tbody>

                    @forelse ($salaries as $salary)

                        <tr class="border-b-[3px] border-black">

                            {{-- NO --}}
                            <td class="px-6 py-6 text-2xl font-black">
                                {{ $loop->iteration }}
                            </td>

                            {{-- KARYAWAN --}}
                            <td class="px-6 py-6">

                                <div class="flex items-center gap-4">

                                    <div
                                        class="w-16 h-16 rounded-2xl bg-pink-300 border-[3px] border-black flex items-center justify-center text-2xl font-black">

                                        {{ strtoupper(substr($salary->employee->name, 0, 1)) }}

                                    </div>

                                    <div>

                                        <h3 class="text-2xl font-black">
                                            {{ $salary->employee->name }}
                                        </h3>

                                        <p class="text-gray-500 font-semibold">
                                            ID:
                                            {{ $salary->employee->id }}
                                        </p>

                                    </div>

                                </div>

                            </td>

                            {{-- JABATAN --}}
                            <td class="px-6 py-6">

                                <div
                                    class="inline-flex bg-yellow-200 border-[3px] border-black rounded-2xl px-5 py-3 text-lg font-black">

                                    {{ $salary->employee->position }}

                                </div>

                            </td>

                            {{-- GAJI --}}
                            <td class="px-6 py-6 text-xl font-black">

                                Rp {{ number_format($salary->gaji_pokok, 0, ',', '.') }}

                            </td>

                            {{-- TUNJANGAN --}}
                            <td
                                class="px-6 py-6 text-xl font-black text-green-600">

                                + Rp
                                {{ number_format($salary->tunjangan_makan + $salary->tunjangan_transportasi, 0, ',', '.') }}

                            </td>

                            {{-- POTONGAN --}}
                            <td
                                class="px-6 py-6 text-xl font-black text-red-500">

                                - Rp
                                {{ number_format($salary->potongan, 0, ',', '.') }}

                            </td>

                            {{-- TOTAL --}}
                            <td class="px-6 py-6 text-2xl font-black">

                                Rp
                                {{ number_format($salary->gaji_bersih, 0, ',', '.') }}

                            </td>

                            {{-- AKSI --}}
                            <td class="px-6 py-6">

                                <div
                                    class="flex items-center justify-center gap-3">

                                    {{-- DETAIL --}}
                                    <a href="{{ route('gaji.show', $salary->id) }}"
                                        class="bg-green-300 border-[3px] border-black rounded-2xl px-5 py-3 text-lg font-black hover:translate-y-[2px] transition">

                                        Detail

                                    </a>

                                    {{-- DELETE --}}
                                    <form
                                        action="{{ route('gaji.delete', $salary->id) }}"
                                        method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="bg-red-300 border-[3px] border-black rounded-2xl px-5 py-3 text-lg font-black hover:translate-y-[2px] transition">

                                            Hapus

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8"
                                class="py-16 text-center text-3xl font-black text-gray-400">

                                Belum ada data gaji

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection