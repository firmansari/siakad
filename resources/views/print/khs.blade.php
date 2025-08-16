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

        #table-footer {
            border-collapse: 0;
            width: 100%;
        }
        #table-footer td, #table-footer th {
            border: 0;
        }

        .table-content {
            margin-bottom: 10px;
        }

        .table-content th {
            padding: 5px;
            border-spacing: 10px;
        }
        .table-content td {
            padding: 5px;
            border-spacing: 10px;
        }
    </style>
</head>
<body>
    <table id="table-logo">
        <tr>
            <td>
                <img src="{{ asset('media/logo_stie_paripurna.png') }}" alt="" height="80" />
            </td>
            <td class="text-end fw-bold" style="font-size: 24px;">Kartu Hasil Studi</td>
        </tr>
        <tr>
            <td colspan="2">
                <hr/>
            </td>
        </tr>
    </table>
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
            <td>: {{ $mahasiswa->tmp_lahir }}, {{ formatTanggal($mahasiswa->tgl_lahir) }}</td>
            <th class="text-start text-nowrap">Tahun Masuk</th>
            <td>: {{ $mahasiswa->thn_masuk }}</td>
        </tr>
    </table>
    @foreach ($data as $rowData)
        <h4 style="margin-bottom: 5px;">Semester : {{ $rowData['group_name'] }}</h4>
        <table class="table-content">
            <thead class="bg-light">
                <tr>
                    <th rowspan="2" width="10" class="text-center">No</th>
                    <th rowspan="2" class="text-center">Kode </th>
                    <th rowspan="2" class="text-center">Mata Kuliah</th>
                    <th rowspan="2" class="text-center">Kredit</th>
                    <th colspan="2" class="text-center">Mata Kuliah</th>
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
                        <td class="text-center">{{ $loop->index + 1 }}</td>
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
        IPS : {{ number_format($jmlKm/$jmlSks, 2) }} <br/>
    @endforeach

    <table style="margin-top: 30px;" id="table-footer">
        <tr>
            <td colspan="2">
                @if ($tanggal_cetak)
                Depok, {{ Carbon\Carbon::parse($tanggal_cetak)->translatedFormat('d F Y') }}
                @else 
                Depok, {{ Carbon\Carbon::now()->translatedFormat('d F Y') }}
                @endif
            </td>
        </tr>
        <tr>
            <td style="width: 50%">
                Wakil Ketua I, <br/>
                @if ($ttd)
                <img src="{{ $ttd }}" alt="" ><br>
                @else
                <br/>
                <br/>
                <br/>
                <br/>
                <br/>
                @endif
                @if ($waket1)
                <u>{{ $waket1 }}</u>
                @endif
            </td>
            <td style="width: 50%">

            </td>
        </tr>
    </table>
</body>
</html>