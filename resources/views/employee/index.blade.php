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
    <div class="flex items-center justify-between">

        <div>
            <h1 class="text-4xl font-black text-black">
                Data Karyawan
            </h1>

            <p class="text-gray-500 mt-2">
                Kelola seluruh data karyawan perusahaan
            </p>
        </div>

        {{-- BUTTON --}}
        <a
            href="{{ route('karyawan.create') }}"
            class="px-6 h-14 inline-flex items-center justify-center rounded-2xl bg-pink-500 text-white font-bold border-[3px] border-black shadow-[4px_4px_0px_#000] hover:translate-y-1 transition"
        >
            + Tambah
        </a>

    </div>


    {{-- ALERT --}}
    @if (session('succes'))

        <div class="px-5 py-4 rounded-2xl border-[3px] border-green-700 bg-green-100 text-green-700 font-semibold">
            {{ session('succes') }}
        </div>

    @endif


    {{-- MAIN CARD --}}
    <div class="bg-white border-[3px] border-black rounded-[35px] overflow-hidden">

        {{-- TOP --}}
        <div class="p-6 border-b-[3px] border-black flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

            <div>

                <h2 class="text-3xl font-black text-black">
                    Daftar Karyawan
                </h2>

                <p class="text-gray-500 mt-1">
                    Total {{ $employees->count() }} karyawan terdaftar
                </p>

            </div>

            {{-- SEARCH --}}
            <div class="relative">

                <input
                    type="text"
                    placeholder="Cari karyawan..."
                    class="w-[280px] h-14 rounded-2xl border-[3px] border-black pl-12 pr-4 outline-none focus:ring-0"
                >

                <svg
                    class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-black"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z"
                    />
                </svg>

            </div>

        </div>


        {{-- TABLE --}}
        <div class="overflow-x-auto">

            <table class="w-full min-w-[1000px]">

                {{-- HEAD --}}
                <thead>

                    <tr class="bg-[#f7f5f2] border-b-[3px] border-black">

                        <th class="px-6 py-5 text-left text-sm font-black uppercase">
                            No
                        </th>

                        <th class="px-6 py-5 text-left text-sm font-black uppercase">
                            Karyawan
                        </th>

                        <th class="px-6 py-5 text-left text-sm font-black uppercase">
                            NIP
                        </th>

                        <th class="px-6 py-5 text-left text-sm font-black uppercase">
                            Jabatan
                        </th>

                        <th class="px-6 py-5 text-left text-sm font-black uppercase">
                            Gaji
                        </th>

                        <th class="px-6 py-5 text-center text-sm font-black uppercase">
                            Aksi
                        </th>

                    </tr>

                </thead>


                {{-- BODY --}}
                <tbody>

                    @forelse ($employees as $employee)

                    <tr class="border-b-2 border-black hover:bg-pink-50 transition">

                        {{-- NO --}}
                        <td class="px-6 py-5 font-bold text-black">
                            {{ $loop->iteration }}
                        </td>


                        {{-- NAMA --}}
                        <td class="px-6 py-5">

                            <div class="flex items-center gap-4">

                                {{-- AVATAR --}}
                                <div class="w-14 h-14 rounded-2xl border-[3px] border-black bg-pink-300 flex items-center justify-center text-xl font-black text-black">
                                    {{ strtoupper(substr($employee->name, 0, 1)) }}
                                </div>

                                <div>

                                    <h3 class="font-black text-lg text-black">
                                        {{ $employee->name }}
                                    </h3>

                                    <p class="text-sm text-gray-500">
                                        {{ $employee->email }}
                                    </p>

                                </div>

                            </div>

                        </td>


                        {{-- NIP --}}
                        <td class="px-6 py-5 font-semibold text-gray-700">
                            {{ $employee->nip }}
                        </td>


                        {{-- JABATAN --}}
                        <td class="px-6 py-5">

                            <div class="inline-flex px-4 py-2 rounded-xl border-[2px] border-black bg-yellow-200 font-bold text-black">
                                {{ $employee->position }}
                            </div>

                        </td>


                        {{-- GAJI --}}
                        <td class="px-6 py-5 font-black text-black">
                            Rp {{ number_format($employee->salary, 0, ',', '.') }}
                        </td>


                        {{-- AKSI --}}
                        <td class="px-6 py-5">

                            <div class="flex items-center justify-center gap-3">

                                {{-- GAJI --}}
                                <a
                                    href="{{ route('gaji.create', $employee->id) }}"
                                    class="px-4 py-2 rounded-xl border-[2px] border-black bg-green-300 text-black font-bold hover:-translate-y-1 transition"
                                >
                                    Gaji
                                </a>

                                {{-- EDIT --}}
                                <a
                                    href="{{ route('karyawan.edit', $employee->id) }}"
                                    class="px-4 py-2 rounded-xl border-[2px] border-black bg-yellow-300 text-black font-bold hover:-translate-y-1 transition"
                                >
                                    Edit
                                </a>

                                {{-- DELETE --}}
                                <form
                                    action="{{ route('karyawan.destroy', $employee->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="px-4 py-2 rounded-xl border-[2px] border-black bg-red-300 text-black font-bold hover:-translate-y-1 transition"
                                    >
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="6" class="py-16 text-center">

                            <div class="flex flex-col items-center">

                                <div class="w-24 h-24 rounded-full border-[3px] border-black bg-pink-200 flex items-center justify-center text-4xl">
                                    👥
                                </div>

                                <h3 class="mt-6 text-2xl font-black text-black">
                                    Belum Ada Karyawan
                                </h3>

                                <p class="text-gray-500 mt-2">
                                    Tambahkan data karyawan pertama kamu
                                </p>

                            </div>

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection