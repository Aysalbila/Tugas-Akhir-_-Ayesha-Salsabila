<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>{{ $title . ' ' . $karyawan->nama_lengkap . '.pdf' }}</title>

    <!-- Normalize or reset CSS with your favorite library -->
    <link rel="stylesheet" href="{{ asset('vendor/normalize/normalize.min.css') }}">

    <!-- Load paper.css for happy printing -->
    <link rel="stylesheet" href="{{ asset('vendor/papercss/paper.css') }}">

    <!-- Set page size here: A5, A4 or A3 -->
    <!-- Set also "landscape" if you need -->
    <style>
        @page {
            size: A4
        }

        .title {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 16px;
            font-weight: 800;
            line-height: 1.5rem;
        }

        table {
            border-collapse: collapse;
        }

        .identitas-karyawan {
            margin-top: 2rem;
        }

        .identitas-karyawan td {
            padding: 0.25rem;
        }

        .presensi-karyawan {
            width: 100%;
            margin-top: 1.5rem;
        }

        .presensi-karyawan tbody>tr>td {
            text-align: center;
            padding: 0.5rem;
        }

        .presensi-karyawan th {
            font-weight: bold;
            background: salmon;
            padding: 0.5rem;
            font-size: 14px;
        }

        .presensi-karyawan>tbody>tr>td {
            font-size: 12px;
        }

        .presensi-karyawan,
        .presensi-karyawan>thead>tr>th,
        .presensi-karyawan>tbody>tr>td {
            border: 1px solid black;
            padding: 0.5rem
        }

        .pengesahan-atasan {
            width: 100%;
            margin-top: 2rem;
        }

        .atasan td {
            text-align: center;
            vertical-align: bottom;
            height: 10rem;
        }

        .tempat td {
            text-align: right;
        }
    </style>
</head>

<!-- Set "A5", "A4" or "A3" for class name -->
<!-- Set also "landscape" if you need -->

<body class="A4">

    <!-- Each sheet element should have the class "sheet" -->
    <!-- "padding-**mm" is optional: you can set 10, 15, 20 or 25 -->
    <section class="sheet padding-10mm">
        <table style="width: 100%">
            <tr>
                <td>
                    <span class="title">
                        {{ strtoupper($title) }} <br>
                    </span>
                    <span class="title">
                        PERIODE {{ strtoupper(\Carbon\Carbon::make($bulan)->format("F")) }} TAHUN {{ \Carbon\Carbon::make($bulan)->format("Y") }} <br>
                    </span>
                    <span class="title">
                        {{ $namaPerusahaan ?? 'PT ABCD DEFG' }} <br>
                    </span>
                    <span>
                        <i>{{ $lokasiAktif->alamat ?? '' }}</i>
                    </span>
                </td>
            </tr>
        </table>

        <table class="identitas-karyawan">
            <tr>
                <td style="width: 130px;">NIK</td>
                <td>:</td>
                <td>{{ $karyawan->nik }}</td>
            </tr>
            <tr>
                <td>Nama Karyawan</td>
                <td>:</td>
                <td>{{ $karyawan->nama_lengkap }}</td>
            </tr>
            <tr>
                <td>Jabatan</td>
                <td>:</td>
                <td>{{ $karyawan->jabatan }}</td>
            </tr>
            <tr>
                <td>Departemen</td>
                <td>:</td>
                <td>{{ $karyawan->departemen->nama }}</td>
            </tr>
            <tr>
                <td>Email / Telepon</td>
                <td>:</td>
                <td>{{ $karyawan->email }} / {{ $karyawan->telepon }}</td>
            </tr>
        </table>

        <table class="presensi-karyawan">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>Jam Masuk</th>
                    <th>Jam Keluar</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($riwayatPresensi as $value => $item)
                    <tr>
                        <td>
                            {{ $value + 1 . "." }}
                        </td>
                        <td>
                            {{ \Carbon\Carbon::make($item->tanggal_presensi)->format("d-m-Y") }}
                        </td>
                        <td>
                            {{ \Carbon\Carbon::make($item->jam_masuk)->format("H:i") }}
                        </td>
                        <td>
                            @if ($item->jam_keluar)
                                {{ \Carbon\Carbon::make($item->jam_keluar)->format("H:i") }}
                            @else
                                <div>Belum Presensi</div>
                            @endif
                        </td>
                        <td>
                            @php
                                $jamMasuk = $lokasiAktif ? substr($lokasiAktif->jam_masuk, 0, 5) : '08:00';
                                $jamPulang = $lokasiAktif ? substr($lokasiAktif->jam_pulang, 0, 5) : '17:00';
                                $toleransiMasuk = $lokasiAktif ? $lokasiAktif->toleransi_masuk : 0;
                                $toleransiPulang = $lokasiAktif ? $lokasiAktif->toleransi_pulang : 0;
                                $batasMasuk = Carbon\Carbon::make($jamMasuk . ':00')->addMinutes($toleransiMasuk);
                                $batasPulang = Carbon\Carbon::make($jamPulang . ':00')->subMinutes($toleransiPulang);
                                $keteranganPdf = [];

                                if ($item->jam_masuk > $batasMasuk->format('H:i:s')) {
                                    $masuk = Carbon\Carbon::make($item->jam_masuk);
                                    $diff = $masuk->diff($batasMasuk);
                                    if ($diff->format("%h") != 0) {
                                        $selisih = $diff->format("%h jam %I menit");
                                    } else {
                                        $selisih = $diff->format("%I menit");
                                    }
                                    $keteranganPdf[] = "Terlambat {$selisih}";
                                }

                                if ($item->jam_keluar && $item->jam_keluar < $batasPulang->format('H:i:s')) {
                                    $keluar = Carbon\Carbon::make($item->jam_keluar);
                                    $diff = $batasPulang->diff($keluar);
                                    if ($diff->format("%h") != 0) {
                                        $selisih = $diff->format("%h jam %I menit");
                                    } else {
                                        $selisih = $diff->format("%I menit");
                                    }
                                    $keteranganPdf[] = "Pulang Cepat {$selisih}";
                                }
                            @endphp

                            @if (count($keteranganPdf) > 0)
                                <div>{!! implode('<br>', $keteranganPdf) !!}</div>
                            @else
                                <div>Tepat Waktu</div>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table class="pengesahan-atasan">
            <tr class="tempat">
                <td colspan="2">
                    {{ $tempatCetak }}, {{ \Carbon\Carbon::make($tanggalCetak ?? \Carbon\Carbon::now())->translatedFormat("d F Y") }}
                </td>
            </tr>
            <tr class="atasan">
                <td>
                    <u>{{ $ttd1Nama ?? '' }}</u> <br>
                    <i><b>{{ $ttd1Jabatan ?? '' }}</b></i>
                </td>
                <td>
                    <u>{{ $ttd2Nama ?? '' }}</u> <br>
                    <i><b>{{ $ttd2Jabatan ?? '' }}</b></i>
                </td>
            </tr>
        </table>
    </section>

</body>

</html>
