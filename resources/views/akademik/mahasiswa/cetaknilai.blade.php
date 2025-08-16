<!DOCTYPE html>
<html>
<head>
    <title>History Nilai</title>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        .tabel-header {
            font-size: 11px;
            width: 100%;
        }
        .tabel-header td {
            border: 0;
        }

        .tabel {
            font-size: 11px;
            width: 100%;
            border-collapse: collapse;
        }
        .tabel th, td {
            border: 1px solid;
        }
        .text-center {
            text-align: center;
        }
        .text-end {
            text-align: right;
        }
        .pb-10 {
            padding-bottom: 10px;
        }
        .bold {
            font-weight: bold;
        }
        .p-5 {
            padding: 5px;
        }
    </style>
</head>

<body>
    <div class="content-wrapper">
        <h3>History Nilai</h3>
        <table class="tabel-header pb-10">
            <tr>
                <td class="bold" style="width: 100px;">NIM</td>
                <td>: {{ $detail->nim }}</td>
                <td class="bold">Nama</td>
                <td>: {{ $detail->nm_mhs }}</td>
            </tr>
            <tr>
                <td class="bold">Program Studi</td>
                <td>: {{ $detail->jenjangprodi }}</td>
                <td class="bold">Angkatan</td>
                <td>: {{ $detail->thn_angkatan }}</td>
            </tr>
        </table>
        <table class="tabel">
            <thead>
                <tr>
                    <th rowspan="2" style="text-align: center;" class="th2">No</th>
                    <th rowspan="2" style="text-align: center;" class="th2">Kode MK</th>
                    <th rowspan="2" style="text-align: center;" class="th2">Nama MK</th>
                    <th rowspan="2" style="text-align: center;" class="th2">SKS</th>
                    <th colspan="3" style="text-align: center;" class="th2">Nilai</th>
                    <th rowspan="2" style="text-align: center;" class="th2">SKS * N.Indeks</th>
                </tr>
                <tr>
                    <th style="text-align: center;" class="th2">Angka</th>
                    <th style="text-align: center;" class="th2">Huruf</th>
                    <th style="text-align: center;" class="th2">Indeks</th>
                </tr>
            </thead>
            <tbody>
                @php 
                $totalSks = 0;
                $totalIndex = 0;
                $totalIps = 0;
                @endphp
                @foreach ($items as $row)
                    @php 
                    $n_indeks = (integer)$row->sks_mk * $row->nilai_indeks;
                    @endphp
                    <tr>
                        <td class="text-center">{{ $loop->index + 1 }}</td>
                        <td>{{ $row->kode_mk }}</td>
                        <td>{{ $row->nm_mk }}</td>
                        <td class="text-center">{{ $row->sks_mk }}</td>
                        <td class="text-center">{{ $row->nilai_angka }}</td>
                        <td class="text-center">{{ $row->nilai_huruf }}</td>
                        <td class="text-center">{{ $row->nilai_indeks }}</td>
                        <td class="text-center">{{ $n_indeks }}</td>
                    </tr>
                    @php 
                    $totalSks += (integer)$row->sks_mk;
                    $totalIndex += $n_indeks;
                    @endphp
                @endforeach
                @php 
                if ($totalIndex > 0) {
                    $totalIps = round($totalIndex/$totalSks, 2);
                }
                @endphp
                <tr>
                    <th colspan="7" class="text-end p-5">IPS (Indeks Prestasi Semester) =</th>
                    <th class="text-center p-5">
                        {{ number_format($totalIps, 2) }}
                    </th>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>