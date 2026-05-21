@extends('layouts.app')

@section('title', 'Input Gaji')

@section('content')

<div class="min-h-screen bg-[#f4f4f4] p-6">

    {{-- HEADER --}}
    <div class="flex items-start justify-between mb-8">
        <div>
            <h1 class="text-5xl font-black text-black leading-none">
                Input Gaji
            </h1>

            <p class="text-gray-500 mt-3 text-xl">
                Kelola slip gaji karyawan perusahaan
            </p>
        </div>

        <a href="#"
            class="bg-pink-500 hover:bg-pink-600 transition px-8 py-4 rounded-3xl border-[3px] border-black shadow-[4px_4px_0px_black] font-bold text-white text-xl">
            + Simpan
        </a>
    </div>

    {{-- CARD --}}
    <div class="bg-[#f7f7f7] border-[4px] border-black rounded-[40px] overflow-hidden">

        {{-- TOP --}}
        <div class="p-8 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

            <div>
                <h2 class="text-4xl font-black text-black">
                    Form Input Gaji
                </h2>

                <p class="text-gray-500 text-2xl mt-2">
                    Isi data slip gaji karyawan
                </p>
            </div>

            {{-- SEARCH STYLE --}}
            <div
                class="w-full lg:w-[380px] h-[70px] rounded-[24px] border-[4px] border-black bg-white flex items-center px-6">
                <svg class="w-7 h-7 text-gray-500 mr-4" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>

                <span class="text-gray-400 text-xl">
                    Input data...
                </span>
            </div>

        </div>

        {{-- FORM --}}
        <form action="{{ route('gaji.store') }}" method="POST">
            @csrf

            <div class="border-t-[4px] border-black">

                {{-- HEAD --}}
                <div
                    class="grid grid-cols-5 bg-[#ece9e9] border-b-[4px] border-black text-black font-black text-xl">

                    <div class="p-6">KARYAWAN</div>
                    <div class="p-6">PERIODE</div>
                    <div class="p-6">TUNJANGAN</div>
                    <div class="p-6">POTONGAN</div>
                    <div class="p-6">TOTAL</div>

                </div>

                {{-- BODY --}}
                <div class="grid grid-cols-5 items-start text-xl">

                    {{-- KARYAWAN --}}
                    <div class="p-6 border-r-[3px] border-black space-y-5">

                        <div class="flex items-center gap-4">

                            <div
                                class="w-16 h-16 rounded-2xl bg-pink-300 border-[3px] border-black flex items-center justify-center text-3xl font-black">
                                {{ strtoupper(substr($employee->name, 0, 1)) }}
                            </div>

                            <div>
                                <h3 class="font-black text-2xl">
                                    {{ $employee->name }}
                                </h3>

                                <p class="text-gray-500 font-semibold">
                                    {{ $employee->position }}
                                </p>
                            </div>

                        </div>

                        <input type="hidden" name="employee_id" value="{{ $employee->id }}">

                        @error('employee_id')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror

                    </div>

                    {{-- PERIODE --}}
                    <div class="p-6 border-r-[3px] border-black space-y-5">

                        <div>
                            <label class="font-black block mb-2">
                                Bulan
                            </label>

                            <select name="bulan"
                                class="w-full rounded-2xl border-[3px] border-black px-4 py-3 bg-yellow-200 font-bold focus:outline-none">

                                <option value="">Pilih Bulan</option>
                                <option value="1">Januari</option>
                                <option value="2">Februari</option>
                                <option value="3">Maret</option>
                                <option value="4">April</option>
                                <option value="5">Mei</option>
                                <option value="6">Juni</option>
                                <option value="7">Juli</option>
                                <option value="8">Agustus</option>
                                <option value="9">September</option>
                                <option value="10">Oktober</option>
                                <option value="11">November</option>
                                <option value="12">Desember</option>

                            </select>
                        </div>

                        <div>
                            <label class="font-black block mb-2">
                                Tahun
                            </label>

                            <select name="tahun"
                                class="w-full rounded-2xl border-[3px] border-black px-4 py-3 bg-yellow-200 font-bold focus:outline-none">

                                <option value="2025">2025</option>
                                <option value="2026">2026</option>
                                <option value="2027">2027</option>

                            </select>
                        </div>

                    </div>

                    {{-- TUNJANGAN --}}
                    <div class="p-6 border-r-[3px] border-black space-y-5">

                        <input type="hidden" name="gaji_pokok"
                            value="{{ $employee->salary }}">

                        <div>
                            <label class="font-black block mb-2">
                                Gaji Pokok
                            </label>

                            <input type="text"
                                value="Rp {{ number_format($employee->salary, 0, ',', '.') }}"
                                disabled
                                class="w-full rounded-2xl border-[3px] border-black px-4 py-3 bg-pink-200 font-bold">
                        </div>

                        <div>
                            <label class="font-black block mb-2">
                                Tunjangan Makan
                            </label>

                            <input type="number" name="tunjangan_makan"
                                placeholder="0"
                                class="w-full rounded-2xl border-[3px] border-black px-4 py-3 bg-green-200 font-bold focus:outline-none">
                        </div>

                        <div>
                            <label class="font-black block mb-2">
                                Transport
                            </label>

                            <input type="number"
                                name="tunjangan_transportasi"
                                placeholder="0"
                                class="w-full rounded-2xl border-[3px] border-black px-4 py-3 bg-green-200 font-bold focus:outline-none">
                        </div>

                    </div>

                    {{-- POTONGAN --}}
                    <div class="p-6 border-r-[3px] border-black space-y-5">

                        <div>
                            <label class="font-black block mb-2">
                                Potongan
                            </label>

                            <input type="number" name="potongan"
                                placeholder="0"
                                class="w-full rounded-2xl border-[3px] border-black px-4 py-3 bg-red-200 font-bold focus:outline-none">
                        </div>

                        <div
                            class="bg-yellow-200 border-[3px] border-black rounded-3xl p-5">

                            <p class="font-black text-lg mb-2">
                                Rumus
                            </p>

                            <p class="font-semibold leading-relaxed">
                                Gaji Pokok + Tunjangan - Potongan
                            </p>

                        </div>

                    </div>

                    {{-- TOTAL --}}
                    <div class="p-6">

                        <div
                            class="bg-white border-[4px] border-black rounded-[30px] p-6">

                            <h3 class="text-2xl font-black mb-5">
                                Ringkasan
                            </h3>

                            <div class="space-y-4 text-lg">

                                <div class="flex justify-between">
                                    <span>Pokok</span>
                                    <span id="preview-gaji-pokok"
                                        class="font-black">
                                        Rp 0
                                    </span>
                                </div>

                                <div class="flex justify-between">
                                    <span>Makan</span>
                                    <span id="preview-t-makan"
                                        class="font-black text-green-600">
                                        + Rp 0
                                    </span>
                                </div>

                                <div class="flex justify-between">
                                    <span>Transport</span>
                                    <span id="preview-t-transport"
                                        class="font-black text-green-600">
                                        + Rp 0
                                    </span>
                                </div>

                                <div class="flex justify-between">
                                    <span>Potongan</span>
                                    <span id="preview-potongan"
                                        class="font-black text-red-500">
                                        - Rp 0
                                    </span>
                                </div>

                                <div
                                    class="border-t-[3px] border-dashed border-black pt-4 flex justify-between text-2xl">

                                    <span class="font-black">
                                        Total
                                    </span>

                                    <span id="preview-gaji-bersih"
                                        class="font-black text-blue-600">
                                        Rp 0
                                    </span>

                                </div>

                            </div>

                            <input type="hidden" name="gaji_bersih"
                                id="input-gaji-bersih" value="0">

                            <button type="submit"
                                class="w-full mt-6 bg-green-400 hover:bg-green-500 transition rounded-2xl border-[3px] border-black py-4 text-2xl font-black shadow-[4px_4px_0px_black]">
                                Simpan Slip
                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </form>

    </div>

</div>

{{-- SCRIPT --}}
<script>
    const gajiPokokValue = parseInt(document.querySelector('[name="gaji_pokok"]').value) || 0;

    const fields = {
        tMakan: document.querySelector('[name="tunjangan_makan"]'),
        tTransport: document.querySelector('[name="tunjangan_transportasi"]'),
        potongan: document.querySelector('[name="potongan"]'),
    };

    const previews = {
        gajiPokok: document.getElementById('preview-gaji-pokok'),
        tMakan: document.getElementById('preview-t-makan'),
        tTransport: document.getElementById('preview-t-transport'),
        potongan: document.getElementById('preview-potongan'),
        gajiBersih: document.getElementById('preview-gaji-bersih'),
        inputBersih: document.getElementById('input-gaji-bersih'),
    };

    function rupiah(angka) {
        return 'Rp ' + Number(angka).toLocaleString('id-ID');
    }

    function hitung() {
        const gp = gajiPokokValue;
        const tm = parseInt(fields.tMakan.value) || 0;
        const tt = parseInt(fields.tTransport.value) || 0;
        const pt = parseInt(fields.potongan.value) || 0;

        const bersih = gp + tm + tt - pt;

        previews.gajiPokok.textContent = rupiah(gp);
        previews.tMakan.textContent = '+ ' + rupiah(tm);
        previews.tTransport.textContent = '+ ' + rupiah(tt);
        previews.potongan.textContent = '- ' + rupiah(pt);
        previews.gajiBersih.textContent = rupiah(bersih);
        previews.inputBersih.value = bersih;
    }

    hitung();

    Object.values(fields).forEach(f => {
        f.addEventListener('input', hitung);
    });
</script>

@endsection