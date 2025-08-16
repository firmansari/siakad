@extends('layouts.akademik')
@section('title', 'Detail Aktivitas Mahasiswa')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/flatpickr/flatpickr.min.css') }}">
@endsection

@section('content')
    <x-title type="akademik" title="Aktivitas Mahasiswa">
        <li class="breadcrumb-item"><a href="{{ route('akademik.aktivitas.mhs.index') }}">Aktivitas Mahasiswa</a></li>
    </x-title>
    <div class="bg-body-extra-light">
        <div class="content content-full py-3">
            @can('data.aktivitasmhs.update')
            <a href="javascript:void(0)" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#mEdit" id="btnEdit">
                <i class="fa fa-fw fa-edit"></i> Edit
            </a>
            @endcan
            @can('data.aktivitasmhs.delete')
            <a href="javascript:void(0)" class="btn btn-danger" onclick="hapus('{{ $item->id_akt_mhs }}')">
                <i class="fa fa-fw fa-times"></i> Hapus
            </a>
            @endcan
        </div>
    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-content">
                <div class="table-responsive">
                    <table class="table table-sm table-hover table-borderless">
                        <tr><th width="125" class="text-nowrap">Program Studi</th><td>: {{ $item->prodi->jenjang }} {{ $item->prodi->nm_lemb }}</td></tr>
                        <tr><th class="text-nowrap">Semester</th><td>: {{ $item->semester->nm_smt }}</td></tr>
                        <tr><th class="text-nowrap">Jenis Aktivitas</th><td>: {{ $item->jenis->nm_jns_akt_mhs }}</td></tr>
                        <tr><th class="text-nowrap">Judul</th><td>: {{ $item->judul_akt_mhs }}</td></tr>
                        <tr><th class="text-nowrap">Lokasi</th><td>: {{ $item->lokasi_kegiatan }}</td></tr>
                        <tr><th class="text-nowrap">Nomor SK Tugas</th><td>: {{ $item->sk_tugas }}</td></tr>
                        <tr><th class="text-nowrap">Tanggal SK Tugas</th><td>: {{ $tgl_sk_tugas }}</td></tr>
                        <tr><th class="text-nowrap">Jenis Anggota</th><td>: {{ $item->a_komunal_text }}</td></tr>
                        <tr><th class="text-nowrap">Keterangan</th><td>: {{ $item->ket_akt }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        @include('akademik.aktivitas_mhs._edit')

        <div class="block block-rounded">
            <ul class="nav nav-tabs nav-tabs-block" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" id="btabs-peserta-tab" data-bs-toggle="tab" 
                        data-bs-target="#btabs-peserta" role="tab" aria-controls="btabs-peserta" 
                        aria-selected="true">
                        Peserta Aktivitas
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="btabs-dosen-tab" data-bs-toggle="tab" 
                        data-bs-target="#btabs-dosen" role="tab" aria-controls="btabs-dosen" 
                        aria-selected="false">
                        Dosen Pembimbing
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="btabs-penguji-tab" data-bs-toggle="tab" 
                        data-bs-target="#btabs-penguji" role="tab" aria-controls="btabs-penguji" 
                        aria-selected="false">
                        Dosen Penguji
                    </button>
                </li>
            </ul>
            <div class="block-content tab-content">
              <div class="tab-pane active" id="btabs-peserta" role="tabpanel" aria-labelledby="btabs-peserta-tab" tabindex="0">
                @can('data.aktivitasmhs.update')
                <button class="btn btn-sm btn-outline-primary mb-3" data-bs-toggle="modal" data-bs-target="#mListMhs">
                    <i class="fa fa-user fa-fw"></i> Tambah Peserta
                </button>
                @endcan
                @include('akademik.aktivitas_mhs._list_mhs')
                <div class="table-responsive">
                    <table class="table table-hover table-bordered table-sm w-100" id="dataTablePeserta">
                        <thead>
                            <tr>
                                <th width="10">No</th>
                                <th width="100">NIM</th>
                                <th>Nama Peserta</th>
                                <th class="text-center">Jenis</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($item->anggota as $rowPeserta)
                                <tr>
                                    <td class="text-center">{{ $loop->index + 1 }}</td>
                                    <td class="text-nowrap">{{ $rowPeserta->nipd }}</td>
                                    <td>{{ $rowPeserta->nm_pd }}</td>
                                    <td class="text-center">{{ $rowPeserta->jns_peran_mhs_text }}</td>
                                    <td width="10" class="text-nowrap text-center">
                                        @can('data.aktivitasmhs.delete')
                                        <button type="button" class="btn btn-sm btn-danger" onclick="hapusPeserta('{{ $rowPeserta->id_ang_akt_mhs }}')">
                                            <i class="fa fa-times"></i>
                                        </button>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Data belum tersedia.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
              </div>
              <div class="tab-pane" id="btabs-dosen" role="tabpanel" aria-labelledby="btabs-dosen-tab" tabindex="1">
                @can('data.aktivitasmhs.update')
                <button class="btn btn-sm btn-outline-primary mb-3" data-bs-toggle="modal" data-bs-target="#mAddPembimbing">
                    <i class="fa fa-user fa-fw"></i> Tambah Pembimbing
                </button>
                @endcan
                @include('akademik.aktivitas_mhs._add_pembimbing')
                <div class="table-responsive">
                    <table class="table table-hover table-bordered table-sm w-100" id="dataTableDosen">
                        <thead>
                            <tr>
                                <th width="10">No</th>
                                <th width="100">NIDN</th>
                                <th>Nama Dosen</th>
                                <th class="text-center text-nowrap">Pembimbing Ke</th>
                                <th class="text-center">Kategori Kegiatan</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($list_pembimbing as $pembimbing)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td class="text-nowrap">{{ $pembimbing->dosen->nidn }}</td>
                                    <td class="text-nowrap">{{ $pembimbing->dosen->nm_sdm }}</td>
                                    <td class="text-center">{{ $pembimbing->urutan_promotor }}</td>
                                    <td class="text-start">{{ $pembimbing->kategori->nm_kat }}</td>
                                    <td width="10" class="text-nowrap text-center">
                                        @can('data.aktivitasmhs.delete')
                                        <button type="button" class="btn btn-sm btn-danger" onclick="hapusPembimbing('{{ $pembimbing->id_bimb_mhs }}')">
                                            <i class="fa fa-times"></i>
                                        </button>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <th colspan="6" class="text-center">Data belum tersedia.</th>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
              </div>
              <div class="tab-pane" id="btabs-penguji" role="tabpanel" aria-labelledby="btabs-penguji-tab" tabindex="2">
                @can('data.aktivitasmhs.update')
                <button class="btn btn-sm btn-outline-primary mb-3" data-bs-toggle="modal" data-bs-target="#mAddPenguji">
                    <i class="fa fa-user fa-fw"></i> Tambah Penguji
                </button>
                @endcan
                @include('akademik.aktivitas_mhs._add_penguji')
                <div class="table-responsive">
                    <table class="table table-hover table-bordered table-sm w-100" id="dataTablePenguji">
                        <thead>
                            <tr>
                                <th width="10">No</th>
                                <th width="100">NIDN</th>
                                <th>Nama Dosen</th>
                                <th class="text-center">Penguji Ke</th>
                                <th class="text-center">Kategori Kegiatan</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($list_penguji as $penguji)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td class="text-nowrap">{{ $penguji->dosen->nidn }}</td>
                                    <td class="text-nowrap">{{ $penguji->dosen->nm_sdm }}</td>
                                    <td class="text-center">{{ $penguji->urutan_uji }}</td>
                                    <td class="text-start">{{ $penguji->kategori->nm_kat }}</td>
                                    <td width="10" class="text-nowrap text-center">
                                        @can('data.aktivitasmhs.delete')
                                        <button type="button" class="btn btn-sm btn-danger" onclick="hapusPenguji('{{ $penguji->id_uji_mhs }}')">
                                            <i class="fa fa-times"></i>
                                        </button>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Data belum tersedia.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
              </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
<script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
<script src="{{ asset('js/plugins/flatpickr/flatpickr.min.js') }}"></script>
<script>
    jQuery(function(){
        Dashmix.helpersOnLoad('js-flatpickr');
    });

    var hapus = function (id) {
        Swal.fire({
            title: 'Hapus Data',
            text: 'Yakin hapus aktivitas mahasiswa ini ?',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus'
        }).then((result) => {
            if (result.value) {
                jQuery.ajax({
                    type: 'post',
                    url: `/akademik/aktivitas-mhs/${id}`,
                    data: {
                        _token: GICILAB.csrfToken,
                        _method: 'DELETE',
                    },
                    dataType: 'json',
                    success: function (res) {
                        if (res.meta.status == 'success') {
                            Swal.fire('Berhasil', res.meta.message, 'success')
                                .then(function() {
                                    window.location = `{{ route('akademik.aktivitas.mhs.index') }}`;
                                });
                        } else {
                            Swal.fire('Error', res.meta.message, 'error');
                        }
                    },
                    error: function (err) {
                        if (err.status == 422) {
                            let msg = '';
                            jQuery.each(err.responseJSON.errors, function (i, error) {
                                msg += `${error[0]} <br/>`;
                            });

                            if (msg == '') {
                                Swal.fire('Error!', 'Trouble Connection.', 'error');
                            } else {
                                Swal.fire('Error!', msg, 'error');
                            }
                        } else {
                            Swal.fire('Error!', err.responseJSON.meta.message, 'error');
                        }
                    }
                });
            }
        });
    }

    var hapusPeserta = function (id) {
        Swal.fire({
            title: 'Hapus Data',
            text: 'Yakin hapus peserta aktivitas mahasiswa ini ?',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus'
        }).then((result) => {
            if (result.value) {
                jQuery.ajax({
                    type: 'post',
                    url: `/akademik/aktivitas-mhs/${id}/destroy-peserta`,
                    data: {
                        _token: GICILAB.csrfToken,
                        _method: 'DELETE',
                    },
                    dataType: 'json',
                    success: function (res) {
                        if (res.meta.status == 'success') {
                            Swal.fire('Berhasil', res.meta.message, 'success')
                                .then(function() {
                                    window.location.reload();
                                });
                        } else {
                            Swal.fire('Error', res.meta.message, 'error');
                        }
                    },
                    error: function (err) {
                        if (err.status == 422) {
                            let msg = '';
                            jQuery.each(err.responseJSON.errors, function (i, error) {
                                msg += `${error[0]} <br/>`;
                            });

                            if (msg == '') {
                                Swal.fire('Error!', 'Trouble Connection.', 'error');
                            } else {
                                Swal.fire('Error!', msg, 'error');
                            }
                        } else {
                            Swal.fire('Error!', err.responseJSON.meta.message, 'error');
                        }
                    }
                });
            }
        });
    }

    var hapusPembimbing = function (id) {
        Swal.fire({
            title: 'Hapus Data',
            text: 'Yakin hapus pembimbing ini ?',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus'
        }).then((result) => {
            if (result.value) {
                jQuery.ajax({
                    type: 'post',
                    url: `/akademik/aktivitas-mhs/${id}/destroy-pembimbing`,
                    data: {
                        _token: GICILAB.csrfToken,
                        _method: 'DELETE',
                    },
                    dataType: 'json',
                    success: function (res) {
                        if (res.meta.status == 'success') {
                            Swal.fire('Berhasil', res.meta.message, 'success')
                                .then(function() {
                                    window.location.reload();
                                });
                        } else {
                            Swal.fire('Error', res.meta.message, 'error');
                        }
                    },
                    error: function (err) {
                        if (err.status == 422) {
                            let msg = '';
                            jQuery.each(err.responseJSON.errors, function (i, error) {
                                msg += `${error[0]} <br/>`;
                            });

                            if (msg == '') {
                                Swal.fire('Error!', 'Trouble Connection.', 'error');
                            } else {
                                Swal.fire('Error!', msg, 'error');
                            }
                        } else {
                            Swal.fire('Error!', err.responseJSON.meta.message, 'error');
                        }
                    }
                });
            }
        });
    }

    var hapusPenguji = function (id) {
        Swal.fire({
            title: 'Hapus Data',
            text: 'Yakin hapus penguji ini ?',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus'
        }).then((result) => {
            if (result.value) {
                jQuery.ajax({
                    type: 'post',
                    url: `/akademik/aktivitas-mhs/${id}/destroy-penguji`,
                    data: {
                        _token: GICILAB.csrfToken,
                        _method: 'DELETE',
                    },
                    dataType: 'json',
                    success: function (res) {
                        if (res.meta.status == 'success') {
                            Swal.fire('Berhasil', res.meta.message, 'success')
                                .then(function() {
                                    window.location.reload();
                                });
                        } else {
                            Swal.fire('Error', res.meta.message, 'error');
                        }
                    },
                    error: function (err) {
                        if (err.status == 422) {
                            let msg = '';
                            jQuery.each(err.responseJSON.errors, function (i, error) {
                                msg += `${error[0]} <br/>`;
                            });

                            if (msg == '') {
                                Swal.fire('Error!', 'Trouble Connection.', 'error');
                            } else {
                                Swal.fire('Error!', msg, 'error');
                            }
                        } else {
                            Swal.fire('Error!', err.responseJSON.meta.message, 'error');
                        }
                    }
                });
            }
        });
    }
</script>
@endsection