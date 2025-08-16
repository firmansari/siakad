@extends('layouts.default')
@section('title', 'Transkrip Sementara')

@section('content')
    <x-title type="student" title="Transkrip Sementara" />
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
                            <th class="text-nowrap">Tanggal Yudisium</th><td class="text-nowrap">: </td>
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
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead class="bg-light">
                            <tr>
                                <th rowspan="2" width="10" class="text-center">No</th>
                                <th rowspan="2" class="text-left">Kode </th>
                                <th rowspan="2" class="text-left">Mata Kuliah</th>
                                <th rowspan="2" class="text-center">Kredit</th>
                                <th colspan="2" class="text-center">Mata Kuliah</th>
                                <th rowspan="2" class="text-center text-nowrap">K X M</th>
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
                            @foreach ($data as $row)
                                <tr>
                                    <td class="text-center">{{ $loop->index + 1 }}</td>
                                    <td class="text-nowrap">{{ $row->kode_mk }}</td>
                                    <td class="text-nowrap">{{ $row->nm_mk }}</td>
                                    <td class="text-center">{{ number_format($row->sks_mk, 0) }}</td>
                                    <td class="text-center">{{ $row->nilai_huruf }}</td>
                                    <td class="text-center">{{ $row->nilai_indeks }}</td>
                                    <td class="text-center">{{ $row->sks_mk * $row->nilai_indeks }}</td>
                                </tr>
                                @php
                                $jmlSks += $row->sks_mk;
                                $jmlKm += ($row->sks_mk * $row->nilai_indeks);
                                @endphp
                            @endforeach
                        </tbody>
                    </table>
                    @if ($data)
                    <span class="fw-bold">SKS sudah ditempuh : {{ $jmlSks }}</span> <br />
                    <span class="fw-bold">Jumlah KM : {{ $jmlKm }}</span> <br />
                    <span class="fw-bold">IPK : {{ number_format($jmlKm/$jmlSks, 2) }}</span> <br/>
                    <a href="{{ route('transkrip.print') }}" target="_blank" class="btn btn-outline-danger mt-3">
                        <i class="fa fa-print"></i> Cetak Transkrip Sementara
                    </a>
                    @endif
                    <br />
                    <br />
                </div>
            </div>
        </div>
    </div>
@endsection