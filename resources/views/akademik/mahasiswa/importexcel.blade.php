@extends('layouts.akademik')
@section('title', 'Import Mahasiswa Baru dari Excel')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/dropzone/min/dropzone.min.css') }}">
@endsection

@section('content')
    <x-title type="akademik" title="Import Mahasiswa Baru dari Excel">
        <li class="breadcrumb-item"><a href="{{ route('akademik.mahasiswa.index') }}">Mahasiswa</a></li>
    </x-title>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <div class="block-title"></div>
                <div class="block-options">
                    <a href="{{ asset('template_mhs.xlsx') }}" class="btn-option text-success me-2">
                        <i class="fa fa-file-excel fa-fw"></i> Download Template Excel
                    </a>
                </div>
            </div>
            <div class="block-content">
                <form id="dropzone" class="dropzone" action="{{ route('akademik.mahasiswa.storeImportExcel') }}" method="" enctype="multipart/form-data">
                    @csrf
                </form>
            </div>
            <div class="block-content block-content-full bg-body-light">
                <button type="submit" class="btn btn-alt-primary" id="btnSubmit">
                    Upload
                </button>
                <a href="{{ route('akademik.mahasiswa.index') }}" class="btn btn-alt-secondary">
                    Cancel
                </a>
            </div>
        </div>

        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">Referensi Data Kecamatan</h3>
            </div>
            <div class="block-content">
                <div class="mb-4">
                    <label for="" class="form-label">Cari Kecamatan</label>
                    <select class="form-select" id="id_kec" name="id_kec"></select>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="mb-4">
                            <label for="" class="form-label d-block">ID / Kode Kecamatan</label>
                            <div class="input-group">
                                <input type="text" class="form-control-plaintext" readonly id="id_kec_text" value="-">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ asset('js/plugins/dropzone/min/dropzone.min.js') }}"></script>
    <script>
        let urlKecamatan = '{{ route('common.kecamatan') }}';
        let urlReg = '{{ route('akademik.registrasi.index') }}';
    </script>
    @vite(['resources/js/pages/akademik/mahasiswa/form_import_excel.js'])
@endsection