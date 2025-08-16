<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kartu Rencana Studi</title>
    <style type="text/css">
        body {
            font-size: 12px;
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
            border-collapse: 0;
            width: 100%;
        }
        #header td, #header th {
            border: 0;
        }

        #header th {
            text-align: left;
        }
    </style>
</head>
<body>
    <h3 class="text-center">Kartu Rencana Studi</h3>
    <table id="header">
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
            <td>: {{ $mahasiswa->tmp_lahir }}, {{ $mahasiswa->tgl_lahir }}</td>
            <th class="text-start text-nowrap">Tahun Masuk</th>
            <td>: {{ $mahasiswa->thn_masuk }}</td>
        </tr>
        <tr>
            <th class="text-start text-nowrap">Akreditasi Program Studi</th>
            <td colspan="3">: {{ $prodi->sk_selenggara }}</td>
        </tr>
    </table>
    <h4>Semester: {{ $semester->nm_smt}}</h4>
    <table>
        <thead>
            <tr>
                <th width="10" class="text-center">No.</th>
                <th class="text-center">Kode</th>
                <th class="text-center">Mata Kuliah</th>
                <th class="text-center">Kredit</th>
            </tr>
        </thead>
        @php
            $jmlSks = 0;
        @endphp
        @foreach ($data as $row)
            <tr>
                <td>{{ $loop->index + 1 }}</td>
                <td class="text-nowrap">{{ $row->kode_mk }}</td>
                <td class="text-nowrap">{{ $row->nm_mk }}</td>
                <td class="text-center">{{ number_format($row->sks_mk, 0) }}</td>
            </tr>
            @php
                $jmlSks += $row->sks_mk;
            @endphp
        @endforeach
        <tfoot>
            <tr>
                <th colspan="3" class="text-end">Jumlah SKS diambil :</th>
                <th class="text-center">{{ number_format($jmlSks, 0) }}</th>
            </tr>
        </tfoot>
    </table>
</body>