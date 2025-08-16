<table>
    <tr>
        <th>Daftar Mahasiswa Sudah Ambil KRS</th>
    </tr>
</table>
<table>
    <tr>
        <th>Program Studi</th><td>: {{ $other_data['prodi'] }}</td>
    </tr>
    <tr>
        <th>Semester</th><td>: {{ $other_data['semester'] }}</td>
    </tr>
    <tr>
        <th>Data Per Tanggal</th><td>: {{ $other_data['date'] }}</td>
    </tr>
</table>
<table>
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