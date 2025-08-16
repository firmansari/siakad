@extends('layouts.akademik')

@section('title', 'Detail Approval KRS')

@section('content')
    <x-title type="akademik" title="Detail">
        <li class="breadcrumb-item">
            <a href="{{ route('akademik.approvekrs.index') }}">Approval KRS</a>
        </li>
    </x-title>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">#</h3>
            </div>
            <div class="block-content">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label for="" class="form-label d-block">NIM</label>
                            <span>{{ $mahasiswa->nim }}</span>
                        </div>
                        <div class="mb-4">
                            <label for="" class="form-label d-block">Nama</label>
                            <span>{{ $mahasiswa->nm_mhs }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">

                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover w-100" id="tableKrs">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center" width="20">No</th>
                                <th>Kelas</th>
                                <th>Mata Kuliah</th>
                                <th class="text-center">SKS</th>
                                <th>Dosen Pengampu</th>
                                <th>Jadwal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $totalSks = 0;
                            @endphp
                            @forelse ($dataKrs as $item)
                            <tr>
                                <td>{{ $loop->index + 1 }}</td>
                                <td>{{ $item['nm_kls'] }}</td>
                                <td>
                                    {{ $item['nm_mk'] }} <br/>
                                    <span class="badge bg-secondary">{{ $item['kode_mk'] }}</span>
                                </td>
                                <td class="text-center">{{ $item['sks'] }}</td>
                                <td>
                                    @foreach ($item['dosen'] as $itemDosen)
                                        {{ $itemDosen['nama'] }} <br/>
                                    @endforeach
                                </td>
                                <td></td>
                            </tr>
                            @php
                                $totalSks += $item['sks'];
                            @endphp
                            @empty
                            <tr>
                                <td colspan="7" class="py-4 text-center">
                                    Data belum tersedia.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end fs-bold">Total SKS</th>
                                <th class="text-center" id="totalSks">{{ $totalSks }}</th>
                                <td></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection