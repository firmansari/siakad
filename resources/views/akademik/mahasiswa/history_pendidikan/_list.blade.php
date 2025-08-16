<div class="table-responsive">
    <table class="table table-sm table-condensed table-hover table-vcenter w-100">
        <tr><th width="150">Nama</th><td colspan="3">: {{ $mahasiswa->nm_mhs }}</td></tr>
        <tr>
            <th>Tempat Lahir</th><td>: {{ $mahasiswa->tmp_lahir }}</td>
            <th>Tanggal Lahir</th><td>: {{ $mahasiswa->tgl_lahir->format('d-m-Y') }}</td>
        </tr>
        <tr>
            <th>Jenis Kelamin</th><td>: {{ $mahasiswa->id_kelamin }}</td>
            <th>Agama</th><td>: {{ $mahasiswa->agama->keterangan }}</td>
        </tr>
    </table>
</div>
@can('data.mhs.update')
<button type="button" class="btn btn-alt-primary mb-2" data-bs-toggle="modal" data-bs-target="#mHistoryAdd">
    <i class="fa fa-plus fa-fw"></i> Tambah Pendidikan
</button>
@endcan
<div class="table-responsive pb-3">
    <table class="table table-sm table-hover table-bordered table-striped w-100" id="dataTableHistory">
        <thead>
            <tr>
                <th class="text-center" style="width: 10px;">No</th>
                <th class="text-center">NIM</th>
                <th class="text-center">Jenis Pendaftaran</th>
                <th class="text-center">Periode</th>
                <th class="text-center">Tgl Masuk</th>
                <th class="text-center">Program Studi</th>
                <th class="text-center"></th>
            </tr>
        </thead>
    </table>
</div>

@push('js_after')
<script type="text/javascript">
    let dataTableHistory;
    jQuery(function() {
        dataTableHistory = jQuery("#dataTableHistory").DataTable({
            processing: true,
            ordering: false,
            ajax: {
                url: "{{ route('akademik.mahasiswa.dataPendidikan', $mahasiswa->nim) }}"
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
            },
            columns: [
                { data: null, className: 'text-center' },
                { data: "nim" },
                { data: "nm_jns_daftar" },
                { data: "nm_smt" },
                { data: "tgl_masuk_sp", className: 'text-center' },
                { data: "nm_prodi", className: 'text-center' },
                { data: null, width: 30, className: 'text-end text-nowrap', 
                    mRender: function (data, type, row) {
                        var btnEdit = '';
                        var btnDelete = '';

                        @can('data.mhs.update')
                        btnEdit = `<a href="javascript:void(0);" class="btn btn-sm btn-info js-bs-tooltip-enabled" data-bs-toggle="tooltip" title="Edit History Pendidikan"
                            data-row="${row.DT_RowId}" onclick="editHistory(this)">
                            <i class="fa fa-pencil-alt"></i>
                        </a>`;
                        @endcan

                        @can('data.mhs.delete')
                        btnDelete = `<a href="javascript:void(0);" class="btn btn-sm btn-danger js-bs-tooltip-enabled" data-bs-toggle="tooltip" title="Hapus History Pendidikan"
                            data-row="${row.DT_RowId}" onclick="removeHistory(this)">
                            <i class="fa fa-trash-alt"></i>
                        </a>`;
                        @endcan

                        var html = `<div class="btn-group">
                                ${btnEdit}
                                ${btnDelete}
                                <a href="javascript:void(0);" class="btn btn-sm btn-secondary js-bs-tooltip-enabled" 
                                    data-bs-toggle="tooltip" title="Lihat History Pendidikan"
                                    data-row="${row.DT_RowId}" onclick="infoHistory(this)">
                                    <i class="fa fa-search"></i>
                                </a>
                            </div>`;
                        return html;
                    }
                }
            ],
            dom: '<"table-responsive"t><"d-md-flex justify-content-between py-1"<"mr-auto font-size-sm"i>p>',
            drawCallback: function() {
                $('.dataTables_paginate > .pagination').addClass('pagination-sm');
                $('[data-bs-toggle="tooltip"]').tooltip({
                    container: 'body'
                });
            },
            language: datatable_lang
        });
    });

    var removeHistory = function (e) {
        var tr = ("#" + jQuery(e).data().row);
        var data = dataTableHistory.row(tr).data();

        Swal.fire({
            title: 'Hapus History Pendidikan ?',
            text: `untuk periode ${data.nm_smt}`,
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus'
        }).then((result) => {
            if (result.value) {
                jQuery.ajax({
                    type: 'POST',
                    url: `/akademik/mahasiswa/${data.id_reg_pd}/delete-history-pendidikan`,
                    data: {
                        _token: GICILAB.csrfToken,
                        _method: 'DELETE',
                    },
                    dataType: 'json',
                    success: function (res) {
                        if (res.meta.status == 'success') {
                            Swal.fire('Berhasil!', res.meta.message, 'success')
                            .then(function() {
                                dataTableHistory.ajax.reload();
                            });
                        } else {
                            Swal.fire('Error!', res.meta.message, 'error');
                        }
                    },
                    error: function (err) {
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
                            Swal.fire('Error!', err.responseJSON.meta.message, 'error');
                        }
                    }
                });
            }
        });
    }
</script>
@endpush