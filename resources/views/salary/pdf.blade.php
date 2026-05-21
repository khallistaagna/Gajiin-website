<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"/>
    <title>Slip Gaji</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family: DejaVu Sans, sans-serif;
            background:#fff;
            color:#111827;
            padding:30px;
            font-size:12px;
        }

        .container{
            width:100%;
        }

        .row{
            width:100%;
            display:table;
        }

        .col{
            display:table-cell;
            vertical-align:top;
        }

        .text-right{
            text-align:right;
        }

        .mb-1{ margin-bottom:4px; }
        .mb-2{ margin-bottom:8px; }
        .mb-3{ margin-bottom:12px; }
        .mb-4{ margin-bottom:16px; }
        .mb-5{ margin-bottom:20px; }
        .mb-6{ margin-bottom:24px; }
        .mt-2{ margin-top:8px; }
        .mt-3{ margin-top:12px; }
        .mt-4{ margin-top:16px; }
        .mt-5{ margin-top:20px; }
        .mt-6{ margin-top:24px; }
        .mt-8{ margin-top:32px; }

        /* ===== HEADER ===== */

        .logo-box{
            width:60px;
            height:60px;
            border:3px solid #000;
            border-radius:999px;
            background:#f9a8d4;
            text-align:center;
            line-height:54px;
            font-size:28px;
            font-weight:bold;
            display:inline-block;
        }

        .company-info{
            display:inline-block;
            margin-left:14px;
            vertical-align:top;
        }

        .company-name{
            font-size:28px;
            font-weight:800;
            line-height:1;
        }

        .company-sub{
            font-size:12px;
            color:#4b5563;
            margin-top:4px;
        }

        .slip-badge{
            display:inline-block;
            background:#f472b6;
            border:3px solid #000;
            border-radius:14px;
            padding:8px 18px;
        }

        .slip-title{
            font-size:24px;
            font-weight:800;
        }

        .period{
            margin-top:12px;
            font-size:15px;
        }

        .divider{
            border-top:3px solid #000;
            margin:22px 0;
        }

        /* ===== PROFILE ===== */

        .profile-box{
            background:#e9ddff;
            border:3px solid #000;
            border-radius:24px;
            padding:20px;
        }

        .profile-avatar{
            width:70px;
            height:70px;
            border-radius:18px;
            border:3px solid #000;
            background:#fff;
            text-align:center;
            line-height:64px;
            font-size:30px;
            font-weight:bold;
            display:inline-block;
        }

        .profile-info{
            display:inline-block;
            vertical-align:top;
            margin-left:16px;
        }

        .profile-info table td{
            padding:5px 0;
            font-size:14px;
        }

        .label{
            width:110px;
        }

        .bold{
            font-weight:bold;
        }

        .section-badge{
            display:inline-block;
            border:3px solid #000;
            border-radius:14px;
            padding:7px 16px;
            font-size:18px;
            font-weight:800;
        }

        .yellow{
            background:#facc15;
        }

        .pink{
            background:#f472b6;
        }

        /* ===== ITEM ===== */

        .salary-item{
            padding:14px 0;
            border-bottom:2px solid #d1d5db;
        }

        .salary-left{
            display:inline-block;
        }

        .salary-right{
            float:right;
            font-size:18px;
            font-weight:800;
        }

        .icon{
            width:38px;
            height:38px;
            border-radius:999px;
            border:3px solid #000;
            text-align:center;
            line-height:32px;
            font-size:16px;
            display:inline-block;
            margin-right:10px;
        }

        .purple{
            background:#c4b5fd;
        }

        .green{
            background:#86efac;
        }

        .pink2{
            background:#f9a8d4;
        }

        .salary-name{
            display:inline-block;
            font-size:16px;
            vertical-align:top;
            margin-top:7px;
        }

        .text-green{
            color:#16a34a;
        }

        .text-red{
            color:#dc2626;
        }

        /* ===== TOTAL ===== */

        .total-box{
            margin-top:30px;
            background:#fff2c8;
            border:3px solid #000;
            border-radius:22px;
            padding:16px 20px;
        }

        .total-title{
            font-size:18px;
            font-weight:800;
        }

        .total-price{
            font-size:24px;
            font-weight:800;
            color:#2563eb;
        }

        /* ===== SIGN ===== */

        .sign-box{
            margin-top:40px;
            text-align:right;
        }

        .sign-line{
            width:160px;
            border-bottom:3px solid #000;
            margin-top:55px;
            display:inline-block;
        }

        .sign-name{
            margin-top:8px;
            font-size:18px;
            font-weight:800;
        }

        /* ===== FOOTER ===== */

        .footer{
            margin-top:40px;
            background:#dccdff;
            border:3px solid #000;
            border-radius:22px;
            padding:18px;
        }

        .footer-title{
            font-size:13px;
            font-weight:bold;
        }

        .footer-sub{
            font-size:12px;
            margin-top:3px;
        }

        .printed{
            text-align:right;
            font-weight:bold;
            font-size:13px;
        }
    </style>
</head>

<body>

@php
    $namaBulan = [
        1=>'Januari',
        2=>'Februari',
        3=>'Maret',
        4=>'April',
        5=>'Mei',
        6=>'Juni',
        7=>'Juli',
        8=>'Agustus',
        9=>'September',
        10=>'Oktober',
        11=>'November',
        12=>'Desember'
    ];
@endphp

<div class="container">

    {{-- ===== HEADER ===== --}}
    <div class="row mb-5">
        <div class="col">
            <div class="logo-box">🏢</div>

            <div class="company-info">
                <div class="company-name">PT. Nama Perusahaan</div>

                <div class="company-sub">
                    Jl. Contoh Alamat No. 1, Kota, Indonesia
                </div>

                <div class="company-sub">
                    Telp: (021) 000-0000 | hr@perusahaan.com
                </div>
            </div>
        </div>

        <div class="col text-right">
            <div class="slip-badge">
                <div class="slip-title">SLIP GAJI</div>
            </div>

            <div class="period">
                Periode:
                {{ $namaBulan[$salary->bulan] }}
                {{ $salary->tahun }}
            </div>
        </div>
    </div>

    <div class="divider"></div>

    {{-- ===== PROFILE ===== --}}
    <div class="profile-box">

        <table width="100%">
            <tr>
                <td width="55%">
                    <div class="profile-avatar">👤</div>

                    <div class="profile-info">
                        <table>
                            <tr>
                                <td class="label">Nama</td>
                                <td width="10">:</td>
                                <td class="bold">{{ $salary->employee->name }}</td>
                            </tr>

                            <tr>
                                <td class="label">Jabatan</td>
                                <td>:</td>
                                <td class="bold">
                                    {{ $salary->employee->position ?? '-' }}
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>

                <td width="45%">
                    <table>
                        <tr>
                            <td class="label">NIK</td>
                            <td width="10">:</td>
                            <td>{{ $salary->employee->nik }}</td>
                        </tr>

                        <tr>
                            <td class="label">Departemen</td>
                            <td>:</td>
                            <td>{{ $salary->employee->department ?? '-' }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

    </div>

    {{-- ===== PENDAPATAN ===== --}}
    <div class="mt-6">
        <div class="section-badge yellow">
            PENDAPATAN
        </div>

        <div class="mt-4">

            <div class="salary-item">
                <div class="salary-left">
                    <div class="icon purple">💰</div>
                    <div class="salary-name">Gaji Pokok</div>
                </div>

                <div class="salary-right">
                    Rp {{ number_format($salary->gaji_pokok, 0, ',', '.') }}
                </div>
            </div>

            <div class="salary-item">
                <div class="salary-left">
                    <div class="icon green">🍜</div>
                    <div class="salary-name">Tunjangan Makan</div>
                </div>

                <div class="salary-right text-green">
                    + Rp {{ number_format($salary->tunjangan_makan, 0, ',', '.') }}
                </div>
            </div>

            <div class="salary-item">
                <div class="salary-left">
                    <div class="icon pink2">🚗</div>
                    <div class="salary-name">Tunjangan Transportasi</div>
                </div>

                <div class="salary-right text-green">
                    + Rp {{ number_format($salary->tunjangan_transportasi, 0, ',', '.') }}
                </div>
            </div>

        </div>
    </div>

    {{-- ===== POTONGAN ===== --}}
    <div class="mt-6">

        <div class="section-badge pink">
            POTONGAN
        </div>

        <div class="mt-4">

            <div class="salary-item" style="border-bottom:2px dashed #000;">
                <div class="salary-left">
                    <div class="icon pink">➖</div>
                    <div class="salary-name">Potongan</div>
                </div>

                <div class="salary-right text-red">
                    - Rp {{ number_format($salary->potongan, 0, ',', '.') }}
                </div>
            </div>

        </div>

    </div>

    {{-- ===== TOTAL ===== --}}
    <div class="total-box">

        <table width="100%">
            <tr>
                <td>
                    <div class="total-title">
                        GAJI BERSIH DITERIMA
                    </div>
                </td>

                <td class="text-right">
                    <div class="total-price">
                        Rp {{ number_format($salary->gaji_bersih, 0, ',', '.') }}
                    </div>
                </td>
            </tr>
        </table>

    </div>

    {{-- ===== TTD ===== --}}
    <div class="sign-box">
        <p>Hormat kami,</p>

        <p class="mt-2">
            {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
        </p>

        <div class="sign-line"></div>

        <div class="sign-name">
            HRD / Manager
        </div>
    </div>

    {{-- ===== FOOTER ===== --}}
    <div class="footer">

        <table width="100%">
            <tr>
                <td>
                    <div class="footer-title">
                        Dokumen ini digenerate otomatis oleh sistem payroll.
                    </div>

                    <div class="footer-sub">
                        Tidak memerlukan tanda tangan basah.
                    </div>
                </td>

                <td class="printed">
                    Dicetak:
                    {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}
                </td>
            </tr>
        </table>

    </div>

</div>

</body>
</html>