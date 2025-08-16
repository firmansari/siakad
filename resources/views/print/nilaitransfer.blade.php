<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Nilai Konversi</title>
    <style type="text/css">
        body {
            font-size: 10px;
            padding-left: 50px;
            padding-right: 50px;
        }
        .page-break {
            page-break-after: always;
        }
        html {
            margin: 0px;
            padding: 0px;
            margin-top: 50px;
        }

        .text-start {
            text-align: left;
        }

        .text-center {
            text-align: center
        }

        .text-end {
            text-align: right;
        }

        .text-nowrap {
            white-space: nowrap;
        }

        .fw-bold {
            font-weight: bold;
        }

        .text-justify {
            text-align: justify;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        table tr th {
            border: 1px solid black;
            padding: 2px;
        }
        table tr td {
            border: 1px solid black;
            padding: 2px;
        }

        #header {
            font-size: 10px;
            border-collapse: 0;
            width: 100%;
        }
        #header td, #header th {
            border: 0;
        }

        #header th {
            text-align: left;
        }

        #table-logo {
            border-collapse: 0;
            width: 100%;
        }
        #table-logo td, #table-logo th {
            border: 0;
        }

        #table-logo th {
            text-align: left;
        }

        @media all {
        .page-break  { display: none; }
        }

        @media print {
            .page-break  { display: block; page-break-before: always; }
        }
        .no-border {
            border-collapse: 0;
            border: 0;
        }

        #table-footer {
            border-collapse: 0;
            width: 100%;
        }
        #table-footer td, #table-footer th {
            border: 0;
        }
    </style>
</head>
<body>
    <table id="table-logo">
        <tr>
            <td>
                <img src="{{ asset('media/logo_stie_paripurna.png') }}" alt="" height="80" />
            </td>
            <td class="text-end fw-bold" style="font-size: 24px;">Nilai Konversi</td>
        </tr>
        <tr>
            <td colspan="2">
                <hr/>
            </td>
        </tr>
    </table>
    <table id="header" style="margin-bottom: 10px;">
        <tr>
            <th class="text-start" width="100">Nama</th>
            <td>: {{ $mahasiswa->nm_mhs }}</td>
            <th class="text-start text-nowrap" width="100">Program Studi</th>
            <td>: {{ $mahasiswa->prodi }}</td>
        </tr>
        <tr>
            <th class="text-start">NIM</th>
            <td>: {{ $mahasiswa->nim }}</td>
            <th class="text-start">Jenjang</th>
            <td>: {{ $mahasiswa->jenjang }}</td>
        </tr>
        <tr>
            <th class="text-start text-nowrap">Tempat dan Tanggal Lahir</th>
            <td>: {{ $mahasiswa->tmp_lahir }}, {{ formatTanggal($mahasiswa->tgl_lahir) }}</td>
            <th class="text-start text-nowrap">Tahun Masuk</th>
            <td>: {{ $mahasiswa->thn_masuk }}</td>
        </tr>
    </table>
    <table style="margin-bottom: 5px;">
        <thead class="bg-light">
            <tr>
                <th rowspan="2" width="16" class="text-center">No</th>
                <th colspan="4" class="text-center">Nilai PT Asal</th>
                <th colspan="5" class="text-center">Konversi Nilai PT Baru (diakui)</th>
            </tr>
            <tr>
                <th class="text-center">Kode MK</th>
                <th class="text-center">Nama MK</th>
                <th class="text-center">SKS</th>
                <th class="text-center">Nilai Huruf</th>
                <th class="text-center">Kode MK</th>
                <th class="text-center">Nama MK</th>
                <th class="text-center">SKS</th>
                <th class="text-center">Nilai Angka</th>
                <th class="text-center">Nilai Huruf</th>
            </tr>
        </thead>
        <tbody>
            @php
            $jmlSks = 0;
            $jmlKm = 0;   
            @endphp
            @foreach ($data as $row)
                <tr>
                    <td>{{ $loop->index + 1 }}</td>
                    <td class="text-nowrap">{{ $row['kode_mk_asal'] }}</td>
                    <td>{{ $row['nm_mk_asal'] }}</td>
                    <td class="text-center">{{ number_format($row['sks_asal'], 0) }}</td>
                    <td class="text-center">{{ $row['nilai_huruf_asal'] }}</td>
                    <td class="text-nowrap">{{ $row['matkul']['kode_mk'] }}</td>
                    <td>{{ $row['matkul']['nm_mk'] }}</td>
                    <td class="text-center">{{ number_format($row['matkul']['sks_mk'], 0) }}</td>
                    <td class="text-center">{{ $row['nilai_angka_diakui'] }}</td>
                    <td class="text-center">{{ $row['nilai_huruf_diakui'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <table style="margin-top: 10px;" id="table-footer">
        <tr>
            <td colspan="2">
                Depok, {{ Carbon\Carbon::now()->translatedFormat('d F Y') }}
            </td>
        </tr>
        <tr>
            <td style="width: 50%">
                Wakil Ketua I, <br/>
                <br/>
                <br/>
                <br/>
                <br/>
                <u>Eko Wahyu Widayat, S.Si., SE., MM</u>
            </td>
            <td style="width: 50%">

            </td>
        </tr>
    </table>
</body>
</html>