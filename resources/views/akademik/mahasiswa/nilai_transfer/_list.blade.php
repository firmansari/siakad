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
<button type="button" class="btn btn-alt-primary mb-2" data-bs-toggle="modal" data-bs-target="#mTransferAdd">
    <i class="fa fa-plus fa-fw"></i> Tambah Nilai Konversi
</button>
@endcan
<a href="{{ route('akademik.nilaitransfer.print', ['id_pd' => $mahasiswa->id_pd]) }}" target="_blank" class="btn btn-alt-warning mb-2">
    <i class="fa fa-file-pdf fa-fw"></i> Cetak Nilai Transfer
</a>
<div class="table-responsive pb-3">
    <table class="table table-sm table-hover table-bordered table-striped w-100" id="dataTableTransfer">
        <thead>
            <tr>
                <th rowspan="2" class="text-center" width="30">No</th>
                <th colspan="4" class="text-center">Nilai PT Asal</th>
                <th colspan="5" class="text-center">Konversi Nilai PT Baru(diakui)</th>
                <th rowspan="2" width="50" class="text-center">#</th>
            </tr>
            <tr>
                <th class="text-center">Kode MK</th>
                <th class="text-center">Nama MK</th>
                <th class="text-center">SKS</th>
                <th class="text-center">Nilai Huruf</th>
                <th class="text-center">Kode MK</th>
                <th class="text-center">Nama MK</th>
                <th class="text-center">SKS</th>
                <th class="text-center">Nilai Angka</th>
                <th class="text-center">Nilai Huruf</th>
            </tr>
        </thead>
    </table>
</div>

@push('js_after')
<script type="text/javascript">
    let dataTableTransfer;
    jQuery(function() {
        dataTableTransfer = jQuery("#dataTableTransfer").DataTable({
            iDisplayLength: 30,
            processing: true,
            ordering: false,
            ajax: {
                url: "{{ route('akademik.nilaitransfer.dataByMhs', ['mahasiswa' => $mahasiswa->id_pd]) }}",
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
            },
            columns: [
                { data: null },
                { data: "kode_mk_asal", className: 'text-nowrap' },
                { data: "nm_mk_asal" },
                { data: "sks_asal", className: 'text-center' },
                { data: "nilai_huruf_asal", className: 'text-center' },
                { data: "matkul.kode_mk", className: 'text-nowrap' },
                { data: "matkul.nm_mk" },
                { data: "matkul.sks_mk", className: 'text-center' },
                { data: "nilai_angka_diakui", className: 'text-center' },
                { data: "nilai_huruf_diakui", className: 'text-center' },
                { data: null, className: 'text-end text-nowrap',
                    mRender: function (data, type, row) {
                        var html = '';
                        @can('data.mhs.update')
                        html = `<div class="btn-group">
                            <a href="javascript:void(0);" class="btn btn-sm btn-info js-bs-tooltip-enabled" data-bs-toggle="tooltip" title="Edit Nilai Transfer"
                                data-row="${row.DT_RowId}" onclick="editTransfer(this)">
                                <i class="fa fa-pencil-alt"></i>
                            </a>
                            <a href="javascript:void(0);" class="btn btn-sm btn-danger js-bs-tooltip-enabled" data-bs-toggle="tooltip" title="Hapus Nilai Transfer"
                                data-row="${row.DT_RowId}" onclick="removeTransfer(this)">
                                <i class="fa fa-trash-alt"></i>
                            </a>
                        </div>`;
                        @endcan
                        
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

    var editTransfer = function (e) {
        var tr = ("#" + jQuery(e).data().row);
        var data = dataTableTransfer.row(tr).data();

        console.log(data);
    }

    var removeTransfer = function (e) {
        var tr = ("#" + jQuery(e).data().row);
        var data = dataTableTransfer.row(tr).data();

        console.log(data);

        Swal.fire({
            title: 'Nilai Transfer',
            text: `Hapus nilai transfer ?`,
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus'
        }).then((result) => {
            if (result.value) {
                jQuery.ajax({
                    type: 'POST',
                    url: `/akademik/nilai-transfer/${data.id_ekuivalensi}`,
                    data: {
                        _token: GICILAB.csrfToken,
                        _method: 'DELETE',
                    },
                    dataType: 'json',
                    success: function (res) {
                        if (res.meta.status == 'success') {
                            Swal.fire('Berhasil!', res.meta.message, 'success')
                            .then(function() {
                                dataTableTransfer.ajax.reload();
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
        })
    }
</script>
@endpush