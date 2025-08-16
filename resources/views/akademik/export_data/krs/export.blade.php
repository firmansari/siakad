<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>DAFTAR MAHASISWA Sudah Ambil KRS</title>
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
        <h1>DAFTAR MAHASISWA SUDAH AMBIL KRS</h1>
    </center>
    <table style="width: 100%">
        <tr>
            <th width="100" align="right">Program Studi</th><td>: {{ $prodi }}</td>
            <th width="100" align="right">Semester</th><td>: {{ $semester }}</td>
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
                <th>Nama</th>
                <th>Program Studi</th>
                <th>Angkatan</th>
                <th>Total Kelas</th>
                <th>Total SKS</th>
                <th>Kampus</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                <tr>
                    <td>{{ $loop->index + 1 }}</td>
                    <td>{{ $item['nim'] }}</td>
                    <td>{{ $item['nama'] }}</td>
                    <td>{{ $item['prodi'] }}</td>
                    <td align="center">{{ $item['thn_angkatan'] }}</td>
                    <td align="center">{{ $item['total_kelas'] }}</td>
                    <td align="center">{{ $item['total_sks'] }}</td>
                    <td align="center">{{ $item['lokasi'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
