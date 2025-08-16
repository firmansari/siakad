@extends('layouts.akademik')

@section('title', 'Detail Mahasiswa')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('content')
    <x-title type="akademik" title="Detail Mahasiswa">
        <li class="breadcrumb-item"><a href="{{ route('akademik.mahasiswa.index') }}">Mahasiswa</a></li>
    </x-title>
    <div class="content">
        <div class="block block-rounded row g-0">
            <ul class="nav nav-tabs nav-tabs-block flex-md-column col-md-4 col-xxl-2" role="tablist">
                <li class="nav-item d-md-flex flex-md-column">
                    <button class="nav-link text-md-start active" id="btab_detail_tab" data-bs-toggle="tab"
                        data-bs-target="#tab_detail" role="tab" aria-controls="btabs-vertical-info-home"
                        aria-selected="true">
                        <i class="fa fa-fw fa-user opacity-50 me-1 d-none d-sm-inline-block"></i>
                        <span>Detail Mahasiswa</span>
                    </button>
                </li>
                <li class="nav-item d-md-flex flex-md-column">
                    <button class="nav-link text-md-start" id="btab_history_tab" data-bs-toggle="tab"
                        data-bs-target="#tab_history" role="tab" aria-controls="tab_history">
                        <i class="fa fa-fw fa-clipboard-list opacity-50 me-1 d-none d-sm-inline-block"></i>
                        <span>History pendidikan</span>
                    </button>
                </li>
                <li class="nav-item d-md-flex flex-md-column">
                    <button class="nav-link text-md-start" id="btab_nilai_transfer_tab" data-bs-toggle="tab"
                        data-bs-target="#tab_nilai_transfer" role="tab" aria-controls="tab_nilai_transfer">
                        <i class="fa fa-fw fa-rotate opacity-50 me-1 d-none d-sm-inline-block"></i>
                        <span>Nilai Transfer</span>
                    </button>
                </li>
                <li class="nav-item d-md-flex flex-md-column">
                    <button class="nav-link text-md-start" id="btab_krs_tab" data-bs-toggle="tab" data-bs-target="#tab_krs"
                        role="tab" aria-controls="tab_krs">
                        <i class="fa fa-fw fa-list-check opacity-50 me-1 d-none d-sm-inline-block"></i>
                        <span>KRS Mahasiswa</span>
                    </button>
                </li>
                <li class="nav-item d-md-flex flex-md-column">
                    <button class="nav-link text-md-start" id="btab_nilai_tab" data-bs-toggle="tab"
                        data-bs-target="#tab_nilai" role="tab" aria-controls="tab_history_nilai">
                        <i class="fa fa-fw fa-list opacity-50 me-1 d-none d-sm-inline-block"></i>
                        <span>History Nilai</span>
                    </button>
                </li>
                <li class="nav-item d-md-flex flex-md-column">
                    <button class="nav-link text-md-start" id="btab_aktivitas" data-bs-toggle="tab"
                        data-bs-target="#tab_aktivitas" role="tab" aria-controls="tab_aktivitas">
                        <i class="fa fa-fw fa-person-walking opacity-50 me-1 d-none d-sm-inline-block"></i>
                        <span>Aktivitas Perkuliahan</span>
                    </button>
                </li>
                <li class="nav-item d-md-flex flex-md-column">
                    <button class="nav-link text-md-start" id="btab_prestasi" data-bs-toggle="tab"
                        data-bs-target="#tab_prestasi" role="tab" aria-controls="tab_prestasi">
                        <i class="fa fa-fw fa-medal opacity-50 me-1 d-none d-sm-inline-block"></i>
                        <span>Prestasi</span>
                    </button>
                </li>
            </ul>
            <div class="tab-content col-md-8 col-xxl-10">
                <div class="block-content tab-pane active" id="tab_detail" role="tabpanel" aria-labelledby="btab_detail_tab" tabindex="0">
                    <table class="table table-sm table-condensed table-borderless table-hover table-vcenter w-100">
                        <tr>
                            <th width="150">NIM</th>
                            <td>{{ $mahasiswa->nim }}</td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td>{{ $mahasiswa->nm_mhs }}</td>
                        </tr>
                        <tr>
                            <th>Program Studi</th>
                            <td>
                                @if ($mahasiswa->prodi)
                                {{ $mahasiswa->prodi->nm_lemb }}
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ $mahasiswa->jln }}</td>
                        </tr>
                        <tr>
                            <th>No Hp</th>
                            <td>{{ $mahasiswa->no_hp }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>{{ $mahasiswa->status->ket_keluar ? $mahasiswa->status->ket_keluar : 'Aktif' }}</td>
                        </tr>
                    </table>

                    <div class="block block-rounded">
                        <ul class="nav nav-tabs nav-tabs-block" role="tablist">
                            <li class="nav-item">
                                <button class="nav-link active" id="btab_bio-tab" data-bs-toggle="tab"
                                    data-bs-target="#btab_bio" role="tab" aria-controls="btab_bio"
                                    aria-selected="true">Identitas Diri</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" id="btab_ortu-tab" data-bs-toggle="tab" data-bs-target="#btab_ortu"
                                    role="tab" aria-controls="btabs_ortu" aria-selected="false">Data Orang Tua
                                    Wali</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" id="btab_sekolah-tab" data-bs-toggle="tab"
                                    data-bs-target="#btab_sekolah" role="tab" aria-controls="btab_sekolah"
                                    aria-selected="false">Asal Sekolah</button>
                            </li>
                        </ul>
                        <div class="block-content tab-content">
                            <div class="tab-pane active" id="btab_bio" role="tabpanel" aria-labelledby="btab_bio-tab"
                                tabindex="0">
                                @include('akademik.mahasiswa._form_edit_bio')
                            </div>
                            <div class="tab-pane" id="btab_ortu" role="tabpanel" aria-labelledby="btab_ortu-tab"
                                tabindex="0">
                                @include('akademik.mahasiswa._form_edit_ortu')
                            </div>
                            <div class="tab-pane" id="btab_sekolah" role="tabpanel" aria-labelledby="btab_sekolah-tab"
                                tabindex="0">
                                @include('akademik.mahasiswa._form_edit_sekolah')
                            </div>
                        </div>
                    </div>
                </div>
                <div class="block-content tab-pane" id="tab_history" role="tabpanel" aria-labelledby="btab_history_tab" tabindex="1">
                    @include('akademik.mahasiswa.history_pendidikan._list')
                    @include('akademik.mahasiswa.history_pendidikan._info')
                    @include('akademik.mahasiswa.history_pendidikan._add')
                    @include('akademik.mahasiswa.history_pendidikan._edit')
                </div>
                
                <div class="block-content tab-pane" id="tab_nilai_transfer" role="tabpanel" aria-labelledby="btab_nilai_transfer_tab" tabindex="2">
                    <div class="alert alert-primary" role="alert">
                        <p class="text-center mb-0 py-4 fw-bold">Nilai Transfer Khusus Mahasiswa Pindahan</p>
                    </div>
                    @if ($historyPendidikan)
                        @if ($historyPendidikan->id_jns_daftar != 1)
                            @include('akademik.mahasiswa.nilai_transfer._list')
                            @include('akademik.mahasiswa.nilai_transfer._add')
                            @include('akademik.mahasiswa.nilai_transfer._edit')
                        @endif
                    @endif
                </div>
               
                <div class="block-content tab-pane" id="tab_krs" role="tabpanel" aria-labelledby="btab_krs_tab" tabindex="3">
                    @include('akademik.mahasiswa.krs._list')
                    @include('akademik.mahasiswa.krs._add')
                    @include('akademik.mahasiswa.krs._history')
                </div>
                <div class="block-content tab-pane" id="tab_nilai" role="tabpanel" aria-labelledby="btab_nilai_tab" tabindex="4">
                    @include('akademik.mahasiswa.nilai._list')
                </div>
                <div class="block-content tab-pane" id="tab_aktivitas" role="tabpanel" aria-labelledby="btab_aktivitas" tabindex="5">
                    @include('akademik.mahasiswa.aktivitas_perkuliahan._list')
                </div>
                <div class="block-content tab-pane" id="tab_prestasi" role="tabpanel" aria-labelledby="btab_prestasi" tabindex="6">
                    @include('akademik.mahasiswa.prestasi._list')
                    @include('akademik.mahasiswa.prestasi._add')
                    @include('akademik.mahasiswa.prestasi._edit')
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ asset('js/plugins/flatpickr/flatpickr.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
    <script>
        jQuery(function() {
            Dashmix.helpersOnLoad('js-flatpickr');
        });
    </script>
@endsection