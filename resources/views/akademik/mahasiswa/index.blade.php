@extends('layouts.akademik')

@section('title', 'Mahasiswa')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('aside')
    @include('akademik.mahasiswa._filter')
@endsection

@section('content')
    <x-title type="akademik" title="Mahasiswa" />
    <div class="bg-body-extra-light">
        <div class="content content-full py-3">
            <a href="{{ route('akademik.mahasiswa.create') }}" class="btn btn-primary mb-2 d-none" id="btnAdd">
                <i class="fa fa-fw fa-plus"></i> Tambah
            </a>
            {{-- <a href="{{ route('akademik.mahasiswa.importExcel') }}" class="btn btn-success mb-2 d-none" id="btnImportExcel">
                <i class="fa fa-fw fa-file-excel"></i> Import dari Excel
            </a> --}}
            <a href="{{ route('akademik.mahasiswa.importPmb') }}" class="btn btn-outline-warning mb-2 d-none" id="btnImportPMB">
                <i class="fa fa-fw fa-sync"></i> Ambil dari PMB
            </a>
        </div>
    </div>
    <div class="content pt-3">
        <div class="row">
            <div class="col-md-12">
                <div class="block block-rounded">
                    <div class="block-content">
                        <div class="input-group mb-2">
                            <input type="text" class="form-control" placeholder="Cari Data..." name="search" id="search" value="">
                            <button type="button" id="btnSearch" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                            <button type="button" id="btnFilter" class="btn btn-secondary" data-toggle="layout" data-action="side_overlay_open"><i class="fa fa-filter me-2"></i> Filter Data</button>
                            <button type="button" id="btnTable" class="btn btn-secondary"><i class="fa fa-table"></i></button>
                            <button type="button" id="btnDownload" class="btn btn-secondary"><i class="fa fa-download"></i></button>
                        </div>
                        <div class="table-responsive pb-2">
                            <table class="table table-hover table-bordered table-striped w-100" id="dataTable">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 80px;">No</th>
                                        <th class="text-center">Nama</th>
                                        <th class="text-center">NIM</th>
                                        <th class="text-center">L/P</th>
                                        <th class="text-center">Agama</th>
                                        <th class="text-center">Tanggal Lahir</th>
                                        <th class="text-center">Program Studi</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Angkatan</th>
                                        <th class="text-center">Kampus</th>
                                        <th class="text-center"></th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
    <script>
        let urlIndex = '{{ route('akademik.mahasiswa.index') }}';
        let urlDataTable = '{{ route('akademik.mahasiswa.data') }}';
    </script>
    @vite(['resources/js/pages/akademik/mahasiswa/index.js'])
@endsection