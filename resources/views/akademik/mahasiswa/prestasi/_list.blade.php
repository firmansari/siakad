<div class="table-responsive">
    <table class="table table-sm table-condensed table-borderless table-hover table-vcenter w-100">
        <tr>
            <th width="100">Nama</th><td colspan="3">: {{ $mahasiswa->nm_mhs }}</td>
        </tr>
        <tr>
            <th class="text-nowrap">Tempat Lahir</th><td>: {{ $mahasiswa->tmp_lahir }}</td>
            <th width="100" class="text-nowrap">Tanggal Lahir</th><td>: {{ $mahasiswa->tgl_lahir->format('d-m-Y') }}</td>
        </tr>
        <tr>
            <th class="text-nowrap">Jenis Kelamin</th><td>: {{ $mahasiswa->id_kelamin }}</td>
            <th>Agama</th><td>: {{ $mahasiswa->agama->keterangan }}</td>
        </tr>
    </table>
</div>
<hr />
@can('data.mhs.update')
<button type="button" class="btn btn-alt-primary mb-2" data-bs-toggle="modal" data-bs-target="#mPrestasiAdd">
    <i class="fa fa-plus fa-fw"></i> Tambah Prestasi
</button>
@endcan
<div class="table-responsive pb-3">
    <table class="table table-sm table-hover table-bordered table-striped w-100" id="dataTablePrestasi">
        <thead>
            <th class="text-center" style="width: 10px;">No</th>
            <th class="text-center">Jenis Prestasi</th>
            <th class="text-center">Tingkat Prestasi</th>
            <th class="text-center">Nama Prestasi</th>
            <th class="text-center">Tahun Prestasi</th>
            <th class="text-center">Penyelenggara</th>
            <th class="text-center">Peringkat</th>
            <th class="text-center"></th>
        </thead>
    </table>
</div>

@push('js_after')
<script type="text/javascript">
    let dataTablePrestasi;
    jQuery(function() {
        dataTablePrestasi = jQuery("#dataTablePrestasi").DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('akademik.mahasiswa.dataPrestasi', $mahasiswa->id_pd) }}",
                data: function (d) {
                    d.search = jQuery("#search").val();
                },
                complete: function (e) {}
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
            },
            order: [[4, 'asc']],
            columns: [
                { data: null, orderable: false },
                { data: "nm_jns_prestasi", orderable: false },
                { data: "nm_tkt_prestasi", orderable: false },
                { data: "nm_prestasi" },
                { data: "thn_prestasi", className: 'text-center' },
                { data: "penyelenggara", className: 'text-center' },
                { data: "peringkat", className: 'text-center' },
                { data: null }
            ],
            aoColumnDefs: [
                {
                    aTargets: [7],
                    width: 30,
                    orderable: false,
                    className: 'text-end text-nowrap',
                    mRender: function (data, type, row) {
                        var btnEdit = '';
                        var btnDelete = '';

                        @can('data.mhs.update')
                        btnEdit = `<a href="javascript:void(0);" class="btn btn-sm btn-info js-bs-tooltip-enabled" data-bs-toggle="tooltip" title="Edit Prestasi"
                                data-row="${row.DT_RowId}" onclick="editPrestasi(this)">
                                <i class="fa fa-pencil-alt"></i>
                            </a>`;
                        @endcan

                        @can('data.mhs.update')
                        btnDelete = `<a href="javascript:void(0);" class="btn btn-sm btn-danger js-bs-tooltip-enabled" data-bs-toggle="tooltip" title="Hapus Prestasi"
                                data-row="${row.DT_RowId}" onclick="removePrestasi(this)">
                                <i class="fa fa-trash-alt"></i>
                            </a>`;
                        @endcan

                        var html = `<div class="btn-group">
                            ${btnEdit}
                            ${btnDelete}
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

    var removePrestasi = function (e) {
        var tr = ("#" + jQuery(e).data().row);
        var data = dataTablePrestasi.row(tr).data();

        Swal.fire({
            title: 'Anda yakin hapus ?',
            text: `Prestasi ${data.nm_prestasi} ?`,
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus'
        }).then((result) => {
            if (result.value) {
                jQuery.ajax({
                    type: 'POST',
                    url: `/akademik/mahasiswa/${data.id}/delete-prestasi`,
                    data: {
                        _token: GICILAB.csrfToken,
                        _method: 'DELETE',
                    },
                    dataType: 'json',
                    success: function (res) {
                        if (res.meta.status == 'success') {
                            Swal.fire('Berhasil!', res.meta.message, 'success')
                            .then(function() {
                                dataTablePrestasi.ajax.reload();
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