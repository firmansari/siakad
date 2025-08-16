<!DOCTYPE html>
<html>
<head>
    <title>KRS Mahasiswa</title>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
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
    <div class="content-wrapper">
        <table id="table-logo">
            <tr>
                <td>
                    <img src="{{ asset('media/logo_stie_paripurna.png') }}" alt="" height="80" />
                </td>
                <td class="text-end fw-bold" style="font-size: 24px;">Kartu Rencana Studi</td>
            </tr>
            <tr>
                <td colspan="2">
                    <hr/>
                </td>
            </tr>
        </table>
        <table id="header">
            <tr>
                <th class="text-start" width="100">NIM</th>
                <td>: {{ $mahasiswa->nim }}</td>
                <th class="text-start text-nowrap" width="100">Nama</th>
                <td>: {{ $mahasiswa->nm_mhs }}</td>
            </tr>
            <tr>
                <th class="text-start">Program Studi</th>
                <td>: {{ $mahasiswa->prodi }}</td>
                <th class="text-start">Angkatan</th>
                <td>: {{ $mahasiswa->thn_angkatan }}</td>
            </tr>
            <tr>
                <th class="text-start text-nowrap">Periode</th>
                <td colspan="3">: {{ $semesterAktif->nm_smt }}</td>
            </tr>
        </table>
        <br/>
        <table class="table-content">
            <thead>
                <tr>
                    <th class="text-center" style="width: 10px;">No</th>
                    <th class="text-center">Kode MK</th>
                    <th class="text-center">Nama MK</th>
                    <th class="text-center">Kelas</th>
                    <th class="text-center">SKS</th>
                </tr>
            </thead>
            <tbody>
                @php
                $jmlSks = 0;
                @endphp
                @foreach ($items as $row)
                <tr>
                    <td class="text-center">{{ $loop->index + 1 }}</td>
                    <td class="text-nowrap">{{ $row->kode_mk }}</td>
                    <td class="text-start">{{ $row->nm_mk }}</td>
                    <td class="text-nowrap text-center">{{ $row->nm_kls }}</td>
                    <td class="text-nowrap text-center">{{ round($row->sks_mk, 0) }}</td>
                </tr>
                @php
                    $jmlSks += $row->sks_mk;
                @endphp
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" class="text-end">Total SKS</th>
                    <th class="text-center">{{ $jmlSks }}</th>
                </tr>
            </tfoot>
        </table>
        <table style="margin-top: 30px;" id="table-footer">
            <tr>
                <td colspan="2">
                    @if ($tanggal_cetak)
                    Jakarta, {{ Carbon\Carbon::parse($tanggal_cetak)->translatedFormat('d F Y') }}
                    @else 
                    Jakarta, {{ Carbon\Carbon::now()->translatedFormat('d F Y') }}
                    @endif
                </td>
            </tr>
            <tr>
                <td style="width: 50%">
                    Kaprodi {{ $mahasiswa->jenjangprodi }}, <br/>
                    @if ($ttd)
                        <img src="{{ $ttd }}" alt="" ><br>
                    @else
                    <br/>
                    <br/>
                    <br/>
                    <br/>
                    <br/>
                    @endif
                    
                    @if ($kaprodi != '')
                    <u>{{ $kaprodi }}</u>
                    @endif
                </td>
                <td style="width: 50%">
    
                </td>
            </tr>
        </table>
    </div>
</body>
</html>