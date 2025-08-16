@extends('layouts.akademik')

@section('title', 'Dosen PA - Data Mahasiswa')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('content')
    <x-title type="akademik" title="Dosen PA">
        <li class="breadcrumb-item"><a href="{{ route('akademik.dosenpa.index') }}">Dosen PA</a></li>
    </x-title>
    <div class="bg-body-extra-light">
        <div class="content content-full py-3">
            <a href="javascript:void(0)" class="btn btn-primary d-none" data-bs-toggle="modal" data-bs-target="#mAdd" id="btnAdd">
                <i class="fa fa-fw fa-plus"></i> Tambahkan Mahasiswa
            </a>
        </div>
    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">
                    Nama Dosen : {{ $item->dosen->nm_sdm }} <br/>
                    Program Studi : {{ $prodi->jenjang->nm_jenj_didik }} {{ $prodi->nm_lemb }}
                </h3>
            </div>
            <div class="block-content">
                <div class="input-group mb-2">
                    <input type="text" class="form-control" placeholder="Cari Data..." name="search" id="search" value="">
                    <button type="button" id="btnSearch" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                </div>
                <div class="table-responsive mb-3">
                    <table class="table table-hover table-bordered table-sm w-100" id="dataTable">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">NIM </th>
                                <th class="text-center">Nama Mahasiswa</th>
                                <th class="text-center">Tahun Angkatan</th>
                                <th class="text-center"></th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @include('akademik.dosen_pa._add_mhs')
@endsection

@section('js')
<script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
<script>
    let urlDataMhsProdi = '{{ route('akademik.dosenpa.data.mhsProdi') }}';
    let urlData = '{{ route('akademik.dosenpa.data.mhs', $item->id) }}';
    let urlStoreMhs = '{{ route('akademik.dosenpa.store.mhs') }}';
    let idSms = '{{ $prodi->id_sms }}';
    let idSdm = '{{ $item->id_sdm }}';
    let urlDeleteMhs = '{{ route('akademik.dosenpa.destroy.mhs', $item->id_sdm) }}'
</script>
@vite(['resources/js/pages/akademik/dosen_pa/show.js'])
@endsection