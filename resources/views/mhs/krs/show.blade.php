@extends('layouts.default')
@section('title', 'Kartu Rencana Studi')

@section('content')
    <x-title type="student" title="Kartu Rencana Studi" />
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
                            <th class="text-nowrap">Dosen Pembimbing Akademik</th><td class="text-nowrap">: {{ $nm_dosen }}</td>
                        </tr>
                        <tr>
                            <th class="text-nowrap">Fakultas</th><td class="text-nowrap">: </td>
                            <th class="text-nowrap">Tahun Masuk</th><td class="text-nowrap">: {{ $mahasiswa->thn_masuk }}</td>
                        </tr>
                        <tr>
                            <th class="text-nowrap">Akreditasi Program Studi</th><td colspan="3" class="text-nowrap">: {{ $prodi->sk_selenggara }}</td>
                        </tr>
                    </table>
                </div>
                <h3 class="content-heading mb-2">Semester : {{ $semester->nm_smt }}</h3>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead class="bg-light">
                            <tr>
                                <th width="10" class="text-center">No</th>
                                <th class="text-center">Kode </th>
                                <th class="text-center">Mata Kuliah</th>
                                <th class="text-center">Kredit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $jmlSks = 0;
                            @endphp
                            @foreach ($data as $row)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td class="text-nowrap">{{ $row->kode_mk }}</td>
                                    <td class="text-nowrap">{{ $row->nm_mk }}</td>
                                    <td class="text-center">{{ number_format($row->sks_mk, 0) }}</td>
                                </tr>
                                @php
                                    $jmlSks += $row->sks_mk
                                @endphp
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Jumlah SKS diambil :</th>
                                <th class="text-center">{{ number_format($jmlSks, 0) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                    <a href="{{ route('krs.print') }}" target="_blank" class="btn btn-outline-danger mb-3">
                        <i class="fa fa-print"></i> Cetak KRS
                    </a>
                    <br />
                </div>
            </div>
        </div>
    </div>
@endsection