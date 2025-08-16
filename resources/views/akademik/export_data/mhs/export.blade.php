<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>DAFTAR MAHASISWA PER ANGKATAN</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th, td {
            border: 1px solid black;
            padding: 4px;
        }

        th {
            background-color: #f2f2f2; /* Light grey background for header */
        }
    </style>
</head>
<body>
    <center>
        <h1>DAFTAR MAHASISWA PER ANGKATAN</h1>
    </center>
    <table style="width: 100%">
        <tr>
            <th width="100" align="right">Program Studi</th><td>: {{ $prodi }}</td>
            <th width="100" align="right">Periode</th><td>: {{ $angkatan }}</td>
        </tr>
        <tr>
            <th></th><td></td>
            <th align="right">Data Per Tanggal</th><td>: {{ $date }}</td>
        </tr>
    </table>
    <hr />
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>Program Studi</th>
                <th>Tanggal masuk</th>
                <th>Status Mahasiswa</th>
                <th>Jenis Pendaftaran</th>
                <th>Biaya Masuk</th>
                <th>Jenis Kelamin</th>
                <th>Tempat, Tanggal Lahir</th>
                <th>Agama</th>
                <th>Kampus</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                <tr>
                    <td>{{ $loop->index + 1 }}</td>
                    <td>{{ $item['nim'] }}</td>
                    <td>{{ $item['nik'] }}</td>
                    <td>{{ $item['nama'] }}</td>
                    <td>{{ $item['prodi'] }}</td>
                    <td align="center">{{ $item['tanggal_masuk'] }}</td>
                    <td align="center">{{ $item['status'] }}</td>
                    <td align="center">{{ $item['jenis_pendaftaran'] }}</td>
                    <td align="right">{{ $item['biaya_masuk'] }}</td>
                    <td align="center">{{ $item['jk'] }}</td>
                    <td align="center">{{ $item['ttl'] }}</td>
                    <td align="center">{{ $item['agama'] }}</td>
                    <td align="center">{{ $item['lokasi'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
