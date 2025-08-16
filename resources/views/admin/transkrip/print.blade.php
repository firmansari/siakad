<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kartu Hasil Studi</title>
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
    </style>
</head>
<body>
    <table id="table-logo">
        <tr>
            <td>
                <img src="{{ asset('media/logo_gici_new_2.png') }}" alt="" height="80" />
            </td>
            <td class="text-end fw-bold" style="font-size: 24px;">Kartu Hasil Studi</td>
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
            <td>: {{ $mahasiswa->tmp_lahir }}, {{ $mahasiswa->tgl_lahir }}</td>
            <th class="text-start text-nowrap">Tahun Masuk</th>
            <td>: {{ $mahasiswa->thn_masuk }}</td>
        </tr>
        <tr>
            <th class="text-start text-nowrap">Akreditasi Program Studi</th>
            <td colspan="3">: {{ $prodi->sk_selenggara }}</td>
        </tr>
    </table>
    @foreach ($data as $rowData)
        <table style="margin-bottom: 5px;">
            <thead class="bg-light">
                <tr>
                    <th colspan="7" class="text-start no-border">Semester: {{ $rowData['group_name'] }}</th>
                </tr>
                <tr>
                    <th rowspan="2" width="16" class="text-center">No</th>
                    <th rowspan="2" class="text-center">Kode </th>
                    <th rowspan="2" class="text-center">Mata Kuliah</th>
                    <th rowspan="2" class="text-center">Kredit</th>
                    <th colspan="2" class="text-center">Mutu</th>
                    <th rowspan="2" class="text-center">K X M</th>
                </tr>
                <tr>
                    <th class="text-center">Huruf</th>
                    <th class="text-center">Angka</th>
                </tr>
            </thead>
            <tbody>
                @php
                $jmlSks = 0;
                $jmlKm = 0;   
                @endphp
                @foreach ($rowData['items'] as $row)
                    <tr>
                        <td>{{ $loop->index + 1 }}</td>
                        <td class="text-nowrap">{{ $row->kode_mk }}</td>
                        <td class="text-nowrap">{{ $row->nm_mk }}</td>
                        <td class="text-center">{{ number_format($row->sks_mk, 0) }}</td>
                        <td class="text-center">{{ $row->nilai_huruf }}</td>
                        <td class="text-center">{{ $row->nilai_indeks }}</td>
                        <td class="text-center">{{ $row->sks_mk * $row->nilai_indeks }}</td>
                    </tr>
                    @php
                        $jmlSks += $row->sks_mk;
                        $jmlKm += ($row->sks_mk * $row->nilai_indeks);
                    @endphp
                @endforeach
            </tbody>
        </table>
        SKS sudah ditempuh : {{ $jmlSks }} <br/>
        Jumlah KM : {{ $jmlKm }}<br/>
        IPS : {{ number_format($jmlKm/$jmlSks, 2) }} <br/> <br/> <br/>
    @endforeach
</body>
</html>