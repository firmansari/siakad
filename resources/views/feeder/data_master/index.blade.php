@extends('layouts.backend')
@section('title', 'Data Master')

@section('content')
    <x-title type="admin" title="Feeder - Data Master" />
    <div class="content pt-3">
        <div class="block block-rounded">
            <div class="block-header-default">
                <div class="block-title"></div>
            </div>
            <div class="block-content">
                <div class="table-responsive pb-2">
                    <table class="table table-hover table-bordered w-100" id="dataTable">
                        <thead class="bg-light">
                            <tr>
                                <th width="10">No.</th>
                                <th>Tabel</th>
                                <th>Keterangan</th>
                                <th>#</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Tabel Kategori Kegiatan</td>
                                <td>List data kategori di pembimbing - aktivitas mahasiswa</td>
                                <td width="50" class="text-nowrap text-end">
                                    <button class="btn btn-info w-100" data-type="kategori_kegiatan" data-id="1" onclick="sync(this)" id="btn_sync_1">
                                        <i class="fa fa-sync"></i> Sync
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Tabel Dosen</td>
                                <td>List data dosen</td>
                                <td width="50" class="text-nowrap text-end">
                                    <button class="btn btn-info w-100" data-type="list_dosen" data-id="2" onclick="sync(this)" id="btn_sync_2">
                                        <i class="fa fa-sync"></i> Sync
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Tabel Jenis Aktivitas Mahasiswa</td>
                                <td>List data Jenis Aktivitas Mahasiswa</td>
                                <td width="50" class="text-nowrap text-end">
                                    <button class="btn btn-info w-100" data-type="list_jenis_akt_mhs" data-id="3" onclick="sync(this)" id="btn_sync_3">
                                        <i class="fa fa-sync"></i> Sync
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>Tabel Jalur Masuk</td>
                                <td>List data Jalur Masuk</td>
                                <td width="50" class="text-nowrap text-end">
                                    <button class="btn btn-info w-100" data-type="jalur_masuk" data-id="4" onclick="sync(this)" id="btn_sync_4">
                                        <i class="fa fa-sync"></i> Sync
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>Tabel Jenis Pendaftaran</td>
                                <td>List data Jenis Pendaftaran</td>
                                <td width="50" class="text-nowrap text-end">
                                    <button class="btn btn-info w-100" data-type="jenis_daftar" data-id="5" onclick="sync(this)" id="btn_sync_5">
                                        <i class="fa fa-sync"></i> Sync
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
<script>
    jQuery(function() {

    });

    function sync(e) {
        var data = jQuery(e).data();

        var btn = Ladda.create(document.querySelector('#btn_sync_' + data.id));
        $.ajax({
            url: `/admin/feeder/data-master/sync`,
            beforeSend: function () {
                btn.start();
            },
            data: {
                _token: GICILAB.csrfToken,
                type: data.type
            },
            type: 'post',
            dataType: 'json',
            success: function (res) {
                if (res.meta.status == 'success'){
                    Swal.fire({
                        title: 'Berhasil',
                        text: res.meta.message,
                        icon: 'success'
                    });
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: res.meta.message,
                        icon: 'error'
                    });
                }
            },
            complete: function (e) {
                btn.stop();
            },
            error: function (err) {
                btn.stop();
                console.log(err);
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
                    Swal.fire('Error!', err.responseJSON.message, 'error');
                }
            }
        });
    }
</script>
@endsection