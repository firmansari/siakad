<table>
    <tr>
        <th>Daftar Mahasiswa Per Angkatan</th>
    </tr>
</table>
<table>
    <tr>
        <th>Program Studi</th><td>: {{ $other_data['prodi'] }}</td>
    </tr>
    <tr>
        <th>Periode</th><td>: {{ $other_data['angkatan'] }}</td>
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
            <th>NIK</th>
            <th>Nama</th>
            <th>Program Studi</th>
            <th>Tanggal Masuk</th>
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