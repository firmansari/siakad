@extends('layouts.backend')

@section('title', 'Transkrip Nilai')

@section('content')
    <x-title type="admin" title="Detail">
        <li class="breadcrumb-item"><a href="{{ route('admin.transkrip.index') }}">Transkrip Nilai</a></li>
    </x-title>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">Transkrip Akademik</h3>
            </div>
            <div class="block-content">

                <div class="table-responsive">
                    <table class="table table-borderless table-sm w-100">
                        <tr><th class="text-nowrap" width="100">Nama</th><td class="text-nowrap">: {{ $mahasiswa->nm_mhs }}</td><th class="text-nowrap" width="100">Program Studi</th><td class="text-nowrap">: {{ $mahasiswa->prodi }}</td></tr>
                        <tr><th class="text-nowrap">NIM</th><td class="text-nowrap">: {{ $mahasiswa->nim }}</td><th class="text-nowrap">Jenjang</th><td class="text-nowrap">: {{ $mahasiswa->jenjang }}</td></tr>
                        <tr><th class="text-nowrap">Tempat dan Tanggal Lahir</th><td class="text-nowrap">: {{ $mahasiswa->tgl_lahir }}</td><th class="text-nowrap">Tanggal Yudisium</th><td>: </td></tr>
                        <tr><th class="text-nowrap">Fakultas</th><td>: </td><th class="text-nowrap">Tahun Masuk</th><td class="text-nowrap">: {{ $mahasiswa->thn_masuk }}</td></tr>
                        <tr><th class="text-nowrap">Akreditasi Program Studi</th><td colspan="3">: {{ $prodi->sk_selenggara }}</td></tr>
                    </table>
                </div>
            </div>
            <div class="block-content">
                @foreach ($items as $row)
                    <h3 class="content-heading mb-2">Semester : {{ $row['group_name'] }}</h3>
                    <div class="table-responsive">
                        <table class="table table-sm w-100 table-hover">
                            <thead class="bg-light">
                                <tr>
                                    <th class="text-center" width="8" rowspan="2">No</th>
                                    <th class="text-start" rowspan="2">Kode</th>
                                    <th class="text-start" rowspan="2">Mata Kuliah</th>
                                    <th class="text-center" rowspan="2">Kredit</th>
                                    <th class="text-center" colspan="2">Mutu</th>
                                    <th class="text-center" rowspan="2">K X M</th>
                                </tr>
                                <tr>
                                    <th class="text-center">Huruf</th>
                                    <th class="text-center">Angka</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                $jmlSks = 0;
                                $jmlKm = 0;   
                                @endphp
                                @foreach ($row['items'] as $item)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $item->kode_mk }}</td>
                                    <td>{{ $item->nm_mk }}</td>
                                    <td class="text-center">{{ number_format($item->sks_mk, 0) }}</td>
                                    <td class="text-center">{{ $item->nilai_huruf }}</td>
                                    <td class="text-center">{{ $item->nilai_angka }}</td>
                                    <td class="text-center">{{ $item->sks_mk * $item->nilai_indeks }}</td>
                                </tr>
                                @php
                                    $jmlSks += $item->sks_mk;
                                    $jmlKm += ($item->sks_mk * $item->nilai_indeks);
                                @endphp
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <span class="fw-bold d-block">SKS sudah ditempuh : {{ $jmlSks }}</span>
                    <span class="fw-bold d-block">Jumlah KM : {{ $jmlKm }}</span>
                    <span class="fw-bold d-block">IPS : {{ number_format($jmlKm/$jmlSks, 2) }}</span>
                @endforeach
                <a href="{{ route('admin.transkrip.print', $mahasiswa->id_pd) }}" target="_blank" class="btn btn-outline-danger mt-3">
                    <i class="fa fa-print"></i> Cetak Per Semester
                </a>
                <a href="{{ route('admin.transkrip.print.ipk', $mahasiswa->id_pd) }}" target="_blank" class="btn btn-outline-warning ms-2 mt-3">
                    <i class="fa fa-print"></i> Cetak IPK
                </a>
                <br />
                <br />
            </div>
        </div>
    </div>
@endsection