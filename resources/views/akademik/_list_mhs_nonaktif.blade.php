<div class="modal" id="mMhsNonAktif" role="dialog" aria-labelledby="mMhsLulusAdd" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">List Mahasiswa Tidak Aktif</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="block-content px-2 py-2">
                    <div class="input-group mb-2">
                        <input type="text" class="form-control" placeholder="Cari mahasiswa..." name="search" id="search" value="">
                        <button type="button" id="btnSearch" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                        <button type="button" id="btnDownload" class="btn btn-secondary"><i class="fa fa-download"></i></button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover table-bordered table-striped w-100" id="tblMhsNonAktif">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 80px;">No</th>
                                    <th class="text-center">NIM</th>
                                    <th class="text-center">Nama</th>
                                    <th class="text-center">Prodi</th>
                                    <th class="text-center">Angkatan</th>
                                </tr>
                            </thead>
                        </table>
                        <input type="hidden" id="search_prodi" value="">
                        <input type="hidden" id="search_angkatan" value="">
                    </div>
                </div>
                <div class="block-content block-content-full text-end bg-body">
                    <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('js_after')
<script>
    let tblMhsNonAktif;
    window.tblMhsNonAktif = tblMhsNonAktif;
    jQuery(function() {

        jQuery("#mMhsNonAktif").on('hidden.bs.modal', function (e) {
            jQuery(e.currentTarget).find('hidden').val('');
        }).on('shown.bs.modal', function (e) {
            window.tblMhsNonAktif.ajax.reload();
        });

        window.tblMhsNonAktif = jQuery("#tblMhsNonAktif").DataTable({
            processing: true,
            ajax: {
                url: "{{ route('akademik.data.mhsTdkAktifDetail') }}",
                data: function (d) {
                    d.angkatan = jQuery("#search_angkatan").val();
                    d.prodi = jQuery("#search_prodi").val();
                }
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
            },
            order: [[1, 'asc']],
            columns: [
                { data: null, orderable: false },
                { data: "nim", className: '' },
                { data: "nm_mhs", className: 'text-nowrap fw-semibold' },
                { data: "jenjangprodi", className: 'text-center', orderable: false },
                { data: "thn_angkatan", className: 'text-center', orderable: false },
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

        jQuery("#btnSearch").click(function() {
            window.dataTable.ajax.reload();
            var val = jQuery("#search").val();
            window.tblMhsNonAktif.search(val).draw();
        });
        jQuery("#search").on('keypress', function(e) {
            var code = e.keyCode || w.which;
            if (code === 13) {
                var val = jQuery(this).val();
                window.tblMhsNonAktif.search(val).draw();
                e.preventDefault();
            }
        });
        jQuery("#btnDownload").on('click', function() {
            shareToFileXlsGeneral(window.tblMhsNonAktif, "Data Mahasiswa Tidak Aktif")
        });
    });

    function showMhsNonAktifDetail(prodi, angkatan) {
        jQuery("#search_prodi").val(prodi);
        jQuery("#search_angkatan").val(angkatan);
        jQuery("#mMhsNonAktif").modal('show');
    }
</script>
@endpush