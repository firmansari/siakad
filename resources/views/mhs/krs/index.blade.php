@extends('layouts.default')
@section('title', 'Kartu Rencana Studi')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('content')
    <x-title type="student" title="KRS" />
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
                        <tr>
                            <th class="text-nowrap">Dosen Pembimbing Akademik</th>
                            <td>:</td>
                        </tr>
                    </table>
                </div>
                <hr />
                @if ($status_jadwal_krs)
                    @if ($status_isi_krs == 0)
                        <a href="{{ route('krs.create') }}" class="btn btn-alt-info mb-3 px-4">
                            ISI KRS DISINI
                        </a>
                    @endif
                    @if ($status_isi_krs == -1)
                        <div class="alert alert-danger" role="alert">
                            Maaf, KRS Anda di tolak, silahkan perbaiki.
                        </div>
                    @endif
                    @if ($status_isi_krs == 1)
                        <div class="alert alert-info" role="alert">
                            Terima kasih, KRS Anda sudah disubmit. Langkah selanjutnya menunggu persetujuan Admin.
                        </div>
                        @include('mhs.krs._table_krs')
                    @endif
                    @if ($status_isi_krs == 2)
                        <div class="alert alert-success" role="alert">
                            Terima kasih, KRS Anda sudah disetujui.
                        </div>
                    @endif
                @else 
                    <div class="alert alert-danger" role="alert">
                        Maaf, Jadwal pengisian KRS belum dibuka.
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@section('js')
<script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
@endsection