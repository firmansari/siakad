<x-app-modal id="mListMhs" title="Data Mahasiswa" modalSize="modal-xl">
    <div class="block-content">
        <div class="input-group mb-2">
            <input type="text" class="form-control" placeholder="Cari Mahasiswa..." name="search-mhs" id="search-mhs" value="">
            <button type="button" id="btnSearchMhs" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
        </div>
        <div class="row">
            <div class="col-md-3">
                <select class="form-select" id="filter-angkatan-mhs">
                    <option value="">Semua Angkatan</option>
                    @foreach ($angkatans as $row)
                        <option value="{{ $row->tahun }}">{{ $row->tahun }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="table-responsive pb-3">
            <table class="table table-hover table-bordered table-sm w-100" id="dataTableMhsAll">
                <thead class="bg-light">
                    <tr>
                        <th width="10">No</th>
                        <th class="text-center">NIM</th>
                        <th class="text-center">Nama Mahasiswa</th>
                        <th class="text-center">L/P</th>
                        <th class="text-center">Jurusan</th>
                        <th class="text-center">Angkatan</th>
                        <th class="text-center"></th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</x-app-modal>

@push('js_after')
<script type="text/javascript">
    let dataTableMhsAll;
    jQuery(function() {
        dataTableMhsAll = jQuery("#dataTableMhsAll").DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.mahasiswa.dataActive') }}",
                type: 'POST',
                data: function (d) {
                    d._token = GICILAB.csrfToken;
                    d.search = jQuery("#search-mhs").val();
                    d.prodi = '{{ $item->id_sms }}';
                    d.angkatan = jQuery("#filter-angkatan-mhs").val();
                }
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
            },
            order: [[1, 'asc']],
            columns: [
                { data: null, orderable: false },
                { data: "nim" },
                { data: "nm_mhs", className: 'text-nowrap fw-semibold' },
                { data: "id_kelamin", className: 'text-center', orderable: false },
                { data: "jenjangprodi", orderable: false },
                { data: "thn_angkatan", className: 'text-center', orderable: false },
                { data: null, orderable: false, className: 'text-nowrap text-end', 
                    mRender: function (data, type, row) {
                        var html = `<button class="btn btn-sm btn-outline-primary btn-rounded js-tooltip-enabled" data-bs-toggle="tooltip" title="Pilih ${row.nm_mhs}" data-row="${row.DT_RowId}" onclick="pilihMhs(this)">
                            <i class="fa fa-check"></i> Pilih
                        </button>`;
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

        jQuery("#btnSearchMhs").click(function() {
            dataTableMhsAll.ajax.reload();
        });

        jQuery("#search-mhs").on('keypress', function(e) {
            var code = e.keyCode || w.which;
            if (code === 13) {
                dataTableMhsAll.ajax.reload();
                e.preventDefault();
            }
        });

        jQuery("#filter-angkatan-mhs").change(function() {
            dataTableMhsAll.ajax.reload();
        });
    });

    var pilihMhs = (e) => {
        var tr = ("#" + jQuery(e).data().row);
        var data = dataTableMhsAll.row(tr).data();

        jQuery.ajax({
            url: "{{ route('admin.kelasKuliah.store.mhs', $item->id_kls) }}",
            type: 'POST',
            data: {
                _token: GICILAB.csrfToken,
                id_pd: data.id
            },
            dataType: 'json',
            success: function (res) {
                if (res.meta.status == 'success') {
                    Swal.fire('Berhasil', res.meta.message, 'success')
                        .then(function() {
                            dataTableMhsAll.ajax.reload();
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
                    Swal.fire('Error!', err.responseJSON.message, 'error');
                }
            }
        });
    }
</script>
@endpush