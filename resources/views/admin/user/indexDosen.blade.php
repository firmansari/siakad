@extends('layouts.backend')

@section('title', 'User Dosen')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('content')
    <x-title type="admin" title="User Dosen" />
    <div class="content pt-3">
        <div class="block block-rounded">
            <div class="block-content">
            </div>
        </div>
    </div>
@endsection