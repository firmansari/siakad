@extends('layouts.default')
@section('title', 'Kehadiran')

@section('content')
    <x-title type="student" title="Kehadiran" />
    <div class="content">
        <div class="block block-rounded">
            <div class="block-content">
                <div class="table-responsive">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <th class="text-nowrap" width="100">Nama</th><td class="text-nowrap">: {{ $mahasiswa->nm_mhs }}</td>
                            <th class="text-nowrap" width="100">Program Studi</th><td class="text-nowrap">: {{ $mahasiswa->prodi }}</td>
                        </tr>
                        <tr>
                            <th class="text-nowrap">NIM</th><td class="text-nowrap">: {{ $mahasiswa->nim }}</td>
                            <th class="text-nowrap">Jenjang</th><td class="text-nowrap">: {{ $mahasiswa->jenjang }}</td>
                        </tr>
                        <tr>
                            <th class="text-nowrap">Tempat, Tanggal Lahir</th><td class="text-nowrap">: {{ $mahasiswa->tmp_lahir }}, {{ $mahasiswa->tgl_lahir }}</td>
                            <th class="text-nowrap">Tahun Masuk</th><td class="text-nowrap">: {{ $mahasiswa->thn_masuk }}</td>
                        </tr>
                    </table>
                    <table class="table table-sm">
                        <thead class="bg-light">
                            <tr>
                                <th width="10" class="text-center">No</th>
                                <th>Hari, Tanggal</th>
                                <th>Semester</th>
                                <th>Kelas</th>
                                <th>Mata Kuliah</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    Data absen belum tersedia.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection