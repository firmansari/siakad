<table>
    <tr>
        <th width="10" align="center">No</th>
        <th align="center">NIM</th>
        <th align="center">Nama Mahasiswa</th>
        <th align="center">Prodi</th>
        <th align="center">Angkatan</th>
        <th align="center">Periode Registrasi</th>
        <th align="center">Semester</th>
        <th align="center">Tgl Submit</th>
    </tr>
    @foreach ($items as $item)
    <tr>
        <td valign="top">{{ $loop->index + 1 }}</td>
        <td valign="top">{{ $item->nim }}</td>
        <td valign="top">{{ $item->nm_mhs }}</td>
        <td valign="top">{{ $item->jenjangprodi }}</td>
        <td valign="top">{{ $item->thn_angkatan }}</td>
        <td valign="top">{{ $item->semester_code }}</td>
        <td valign="top">{{ $item->semester }}</td>
        <td valign="top">{{ $item->created_at }}</td>
    </tr>
    @endforeach
</table>