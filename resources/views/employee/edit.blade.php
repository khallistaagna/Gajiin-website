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


<div class="space-y-8">

    {{-- HEADER --}}
    <div>
        <h1 class="text-4xl font-black text-gray-900 tracking-tight">
            Update Data Karyawan
        </h1>

        <p class="text-gray-400 mt-2 text-lg">
            Perbarui informasi lengkap karyawan perusahaan
        </p>
    </div>


    {{-- FORM CARD --}}
    <div class="bg-white border-[3px] border-black rounded-[35px] p-8 md:p-10 shadow-[8px_8px_0px_#000]">

        {{-- LABEL --}}
        <div class="inline-block mb-8 px-5 py-2 bg-pink-400 border-[3px] border-black rounded-2xl rotate-[-2deg] shadow-[4px_4px_0px_#000]">
            <p class="font-black uppercase text-sm">
                Edit Employee
            </p>
        </div>

        <form action="{{ route('karyawan.update', $employee->id) }}" method="POST" class="space-y-8">

            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- NAMA --}}
                <div>
                    <label class="block font-bold mb-3 text-lg">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $employee->name) }}"
                        placeholder="Masukkan nama lengkap"
                        class="w-full h-14 px-5 rounded-2xl border-[3px] border-black outline-none focus:ring-0 focus:-translate-y-1 transition"
                    >

                    @error('name')
                        <p class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                {{-- NIP --}}
                <div>
                    <label class="block font-bold mb-3 text-lg">
                        NIP
                    </label>

                    <input
                        type="text"
                        name="nip"
                        value="{{ old('nip', $employee->nip) }}"
                        placeholder="Masukkan NIP"
                        class="w-full h-14 px-5 rounded-2xl border-[3px] border-black outline-none focus:ring-0 focus:-translate-y-1 transition"
                    >

                    @error('nip')
                        <p class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                {{-- JABATAN --}}
                <div>
                    <label class="block font-bold mb-3 text-lg">
                        Jabatan
                    </label>

                    <input
                        type="text"
                        name="position"
                        value="{{ old('position', $employee->position) }}"
                        placeholder="Masukkan jabatan"
                        class="w-full h-14 px-5 rounded-2xl border-[3px] border-black outline-none focus:ring-0 focus:-translate-y-1 transition"
                    >

                    @error('position')
                        <p class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                {{-- GAJI --}}
                <div>
                    <label class="block font-bold mb-3 text-lg">
                        Gaji Pokok
                    </label>

                    <input
                        type="number"
                        name="salary"
                        value="{{ old('salary', $employee->salary) }}"
                        placeholder="Masukkan gaji"
                        class="w-full h-14 px-5 rounded-2xl border-[3px] border-black outline-none focus:ring-0 focus:-translate-y-1 transition"
                    >

                    @error('salary')
                        <p class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                {{-- TANGGAL --}}
                <div>
                    <label class="block font-bold mb-3 text-lg">
                        Tanggal Bergabung
                    </label>

                    <input
                        type="date"
                        name="join_date"
                        value="{{ old('join_date', $employee->join_date) }}"
                        class="w-full h-14 px-5 rounded-2xl border-[3px] border-black outline-none focus:ring-0 focus:-translate-y-1 transition"
                    >

                    @error('join_date')
                        <p class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

            </div>


            {{-- BUTTON --}}
            <div class="flex items-center gap-4 pt-4">

                <button
                    type="submit"
                    class="px-8 h-14 bg-black text-white rounded-2xl border-[3px] border-black font-black text-lg hover:-translate-y-1 transition"
                >
                    Update Data →
                </button>

                <a
                    href="{{ route('karyawan.index') }}"
                    class="px-8 h-14 inline-flex items-center justify-center rounded-2xl border-[3px] border-black font-bold hover:bg-gray-100 transition"
                >
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

@endsection