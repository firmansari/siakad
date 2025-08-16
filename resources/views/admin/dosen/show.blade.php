@extends('layouts.backend')
@section('title', 'Detail Dosen')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('content')
    <x-title type="admin" title="Detail Dosen">
        <li class="breadcrumb-item"><a href="{{ route('admin.dosen.index') }}">Dosen</a></li>
    </x-title>
    <div class="content">
        <div class="block block-rounded row g-0">
            <ul class="nav nav-tabs nav-tabs-block flex-md-column col-md-4 col-xxl-2" role="tablist">
                <li class="nav-item d-md-flex flex-md-column">
                    <button class="nav-link text-md-start active" id="btab_detail_tab" data-bs-toggle="tab"
                        data-bs-target="#tab_detail" role="tab" aria-controls="btabs-vertical-info-home"
                        aria-selected="true">
                        <i class="fa fa-fw fa-user opacity-50 me-1 d-none d-sm-inline-block"></i>
                        <span>Detail Dosen</span>
                    </button>
                </li>
                <li class="nav-item d-md-flex flex-md-column">
                    <button class="nav-link text-md-start" id="btab_history_tab" data-bs-toggle="tab"
                        data-bs-target="#tab_history" role="tab" aria-controls="tab_history">
                        <i class="fa fa-fw fa-clipboard-list opacity-50 me-1 d-none d-sm-inline-block"></i>
                        <span>Penugasan Dosen</span>
                    </button>
                </li>
                <li class="nav-item d-md-flex flex-md-column">
                    <button class="nav-link text-md-start" id="btab_history_tab" data-bs-toggle="tab"
                        data-bs-target="#tab_history" role="tab" aria-controls="tab_history">
                        <i class="fa fa-fw fa-clipboard-list opacity-50 me-1 d-none d-sm-inline-block"></i>
                        <span>Aktivitas Mengajar Dosen</span>
                    </button>
                </li>
                <li class="nav-item d-md-flex flex-md-column">
                    <button class="nav-link text-md-start" id="btab_history_tab" data-bs-toggle="tab"
                        data-bs-target="#tab_history" role="tab" aria-controls="tab_history">
                        <i class="fa fa-fw fa-clipboard-list opacity-50 me-1 d-none d-sm-inline-block"></i>
                        <span>Riwayat Fungsional</span>
                    </button>
                </li>
                <li class="nav-item d-md-flex flex-md-column">
                    <button class="nav-link text-md-start" id="btab_history_tab" data-bs-toggle="tab"
                        data-bs-target="#tab_history" role="tab" aria-controls="tab_history">
                        <i class="fa fa-fw fa-clipboard-list opacity-50 me-1 d-none d-sm-inline-block"></i>
                        <span>Riwayat Kepangkatan</span>
                    </button>
                </li>
                <li class="nav-item d-md-flex flex-md-column">
                    <button class="nav-link text-md-start" id="btab_history_tab" data-bs-toggle="tab"
                        data-bs-target="#tab_history" role="tab" aria-controls="tab_history">
                        <i class="fa fa-fw fa-clipboard-list opacity-50 me-1 d-none d-sm-inline-block"></i>
                        <span>Riwayat Pendidikan</span>
                    </button>
                </li>
                <li class="nav-item d-md-flex flex-md-column">
                    <button class="nav-link text-md-start" id="btab_history_tab" data-bs-toggle="tab"
                        data-bs-target="#tab_history" role="tab" aria-controls="tab_history">
                        <i class="fa fa-fw fa-clipboard-list opacity-50 me-1 d-none d-sm-inline-block"></i>
                        <span>Riwayat Sertifikasi</span>
                    </button>
                </li>
                <li class="nav-item d-md-flex flex-md-column">
                    <button class="nav-link text-md-start" id="btab_history_tab" data-bs-toggle="tab"
                        data-bs-target="#tab_history" role="tab" aria-controls="tab_history">
                        <i class="fa fa-fw fa-clipboard-list opacity-50 me-1 d-none d-sm-inline-block"></i>
                        <span>Riwayat Penelitian</span>
                    </button>
                </li>
                <li class="nav-item d-md-flex flex-md-column">
                    <button class="nav-link text-md-start" id="btab_history_tab" data-bs-toggle="tab"
                        data-bs-target="#tab_history" role="tab" aria-controls="tab_history">
                        <i class="fa fa-fw fa-clipboard-list opacity-50 me-1 d-none d-sm-inline-block"></i>
                        <span>Mahasiswa Bimbingan</span>
                    </button>
                </li>
            </ul>
            <div class="tab-content col-md-8 col-xxl-10">
                <div class="block-content tab-pane active" id="tab_detail" role="tabpanel" aria-labelledby="btab_detail_tab" tabindex="0">
                    <div class="mb-4">
                        <label class="form-label d-block">NIDN</label>
                        <span>{{ $dosen->nidn }}</span>
                    </div>
                    <div class="mb-4">
                        <label class="form-label d-block">NUPTK</label>
                        <span>{{ $dosen->nuptk }}</span>
                    </div>
                    <div class="mb-4">
                        <label class="form-label d-block">Nama Dosen</label>
                        <span>{{ $dosen->nm_sdm }}</span>
                    </div>
                    <div class="mb-4">
                        <label class="form-label d-block">Tanggal Lahir</label>
                        <span>{{ \Carbon\Carbon::parse($dosen->tgl_lahir)->format('Y-m-d') }}</span>
                    </div>
                    <div class="mb-4">
                        <label class="form-label d-block">Email</label>
                        <span>{{ $dosen->email }}</span>
                    </div>
                    @if ($dosen->user->id)
                    <div class="alert alert-primary" role="alert">
                        Username : {{ $dosen->user->username }} <br/>
                        Email User : {{ $dosen->user->email }}
                    </div>
                    @else
                    <form action="{{ route('admin.dosen.generateUser') }}" method="post">
                        @csrf
                        <input type="hidden" name="nidn" value="{{ $dosen->nidn }}">
                        <button type="submit" class="btn btn-primary" onclick="generateUser()">Generate User</button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>

    </script>
@endsection