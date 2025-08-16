@extends('layouts.akademik')

@section('title', 'Export Data - Mahasiswa')

@section('content')
<x-title type="akademik" title="Export Data" />
<div class="content">
    <div class="block block-rounded block-mode-loading-refresh">
        <div class="block-header block-header-default text-center">
            <h3 class="block-title">Daftar Mahasiswa Per Angkatan</h3>
        </div>
        <form action="{{ route('akademik.exportData.mhs.export') }}">
            
            <div class="block-content">
                <div class="row d-flex justify-content-center">
                    <div class="col-xl-4">
                        <div class="mb-4">
                            <label for="angkatan" class="form-label">Angkatan</label>
                            <select class="form-select" name="angkatan" id="angkatan">
                                @foreach ($angkatan as $row)
                                    <option value="{{ $row->thn_angkatan }}">{{ $row->thn_angkatan }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="prodi" class="form-label">Program Studi</label>
                            <select class="form-select" name="prodi" id="prodi">
                                <option value="">-- Semua Program Studi --</option>
                                @foreach ($prodis as $prodi)
                                    <option value="{{ $prodi->kode_prodi }}">{{ $prodi->jenjang }} {{ $prodi->nm_lemb }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="sort_by" class="form-label">Urutkan Berdasarkan</label>
                            <div class="input-group">
                                <select class="form-select" name="sort_by" id="sort_by">
                                    <option value="nim">NIM</option>
                                    <option value="nm_mhs">Nama Mahasiswa</option>
                                </select>
                                <select class="form-select" name="sort_order" id="sort_order">
                                    <option value="asc">A-Z (Ascending)</option>
                                    <option value="desc">Z-A (Descending)</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="type" class="form-label">Format</label>
                            <select class="form-select" name="type" id="type">
                                <option value="html">HTML</option>
                                <option value="xls">Excel</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="block-content block-content-full bg-body text-center">
                <button type="submit" class="btn btn-primary btn-lg">Generate</button>
            </div>
        </form>
    </div>
</div>
@endsection