@extends('layouts.akademik')

@section('title', 'Set Jadwal KRS')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/flatpickr/flatpickr.min.css') }}">
@endsection

@section('content')
    <x-title type="akademik" title="Set Jadwal KRS" />
    <div class="content">
        <div class="block block-rounded block-mode-loading-refresh" id="block-update">
                <div class="block-content">
                    <div class="row">
                        <div class="col-sm-10 col-md-2">
                            <div class="mb-4">
                                <label for="tgl_mulai" class="form-label">Tanggal Mulai KRS</label>
                                <p>{{ $semester->tgl_mulai_krs ? $semester->tgl_mulai_krs->format('d-M-Y') : '-' }}</p>
                            </div>
                            <div class="mb-4">
                                <label for="tgl_selesai" class="form-label">Tanggal Selesai KRS</label>
                                <p>{{ $semester->tgl_selesai_krs ? $semester->tgl_selesai_krs->format('d-M-Y') : '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ asset('js/plugins/flatpickr/flatpickr.min.js') }}"></script>
    @vite(['resources/js/pages/akademik/jadwal_krs/index.js'])
@endsection