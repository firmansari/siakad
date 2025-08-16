@extends('layouts.akademik')

@section('title', 'Detail Registrasi Ulang')

@section('content')
<x-title type="akademik" title="Detail Registrasi Ulang">
    <li class="breadcrumb-item"><a href="{{ route('akademik.registrasi-ulang.index') }}">Registrasi Ulang</a></li>
</x-title>
<div class="content">
    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">#</h3>
        </div>
        <div class="block-content">
            <div class="row">
                <div class="col-md-6">
                    <h2 class="content-heading my-2">Informasi Registrasi</h2>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover table-borderless w-100">
                            <tr><th class="text-nowrap" width="125">Tanggal Submit</th><td>: {{ $item->created_at }}</td></tr>
                            <tr><th class="text-nowrap" width="125">NIM</th><td>: {{ $infoMhs->nim }}</td></tr>
                            <tr><th class="text-nowrap">Nama Mahasiswa</th><td>: {{ $infoMhs->name }}</td></tr>
                            <tr><th class="text-nowrap">Jenis Kelamin</th><td>: {{ $infoMhs->gender == 'L' ? 'Laki-Laki' : 'Perempuan' }}</td></tr>
                            <tr><th class="text-nowrap">Tempat, Tanggal Lahir</th><td>: {{ $infoMhs->place_dob }}, {{ $infoMhs->dob }}</td></tr>
                            <tr><th class="text-nowrap">No Hp / Telp</th><td>: {{ $infoMhs->phone }}</td></tr>
                            <tr><th class="text-nowrap">No Hp Alternatif / Keluarga</th><td>: {{ $infoMhs->phone2 }}</td></tr>
                            <tr><th class="text-nowrap">Email</th><td>: {{ $infoMhs->email }}</td></tr>
                            <tr><th class="text-nowrap">Registrasi</th><td>: Semester {{ $item->semester }}</td></tr>
                            <tr><th class="text-nowrap">Alamat Rumah</th><td>: {{ $infoMhs->address }}</td></tr>
                            <tr><th class="text-nowrap">Nama Kantor / Perusahaan</th><td>: {{ $infoMhs->office_name }}</td></tr>
                            <tr><th class="text-nowrap">Alamat Kantor / Perusahaan</th><td>: {{ $infoMhs->office_address }}</td></tr>
                            <tr><th class="text-nowrap">Program Studi</th><td>: {{ $item->prodi_code }}</td></tr>
                            <tr><th class="text-nowrap">Waktu Perkuliahan</th><td>: {{ $item->waktu_kuliah }}</td></tr>
                        </table>
                    </div>
                </div>
                <div class="col-md-6">
                    <h2 class="content-heading my-2">Mata Kuliah Yang Ditempuh</h2>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-active">
                                <tr>
                                    <th style="width: 10px;">No.</th>
                                    <th>Kode</th>
                                    <th>Mata Kuliah</th>
                                    <th class="text-center">SKS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $totalSks = 0;
                                @endphp
                                @foreach ($matkuls as $matkul)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $matkul->kode_mk }}</td>
                                    <td>{{ $matkul->nama_mk }}</td>
                                    <td class="text-center">{{ $matkul->jumlah_sks }}</td>
                                </tr>
                                @php
                                    $totalSks += $matkul->jumlah_sks;
                                @endphp
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end">Total SKS : </th>
                                    <th class="text-center" id="total_sks">{{ $totalSks }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection