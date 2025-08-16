@extends('layouts.default')
@section('title', 'Profile Saya')

@section('content')
    <x-title type="student" title="Profile Saya" />
    <div class="content">
        <div class="block block-rounded">
            <div class="block-content">
                <div class="row">
                    <div class="col-md-2"></div>
                    <div class="col-md-10">
                        <div class="mb-3">
                            <label for="" class="form-label d-block fw-bold">NIM</label>
                            <span>{{ $mhs->nim }}</span>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label d-block fw-bold">Nama Mahasiswa</label>
                            <span>{{ $mhs->nm_mhs }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection