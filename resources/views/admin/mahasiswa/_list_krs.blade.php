<div class="table-responsive">
    <table class="table">
        <tr>
            <th width="150">NIM</th><td>: {{ $mahasiswa->nim }}</td>
            <th width="150">Nama</th><td>: {{ $mahasiswa->nm_mhs }}</td>
        </tr>
        <tr>
            <th>Program Studi</th><td>: 
                @if ($mahasiswa->prodi)
                {{ $mahasiswa->prodi->nm_lemb }}
                @endif
            </td>
            <th>Angkatan</th><td>: {{ $mahasiswa->thn_angkatan }}</td>
        </tr>
        <tr>
            <th>Periode</th><td colspan="3">: {{ $semesterAktif->nm_smt }}</td>
        </tr>
    </table>
</div>
<button type="button" class="btn btn-alt-primary mb-2" data-bs-toggle="modal" data-bs-target="#mKrsAdd" id="btnAddKrs">
    <i class="fa fa-plus fa-fw"></i> Tambah KRS
</button>
<a href="{{ route('akademik.mahasiswa.cetakKrs', $mahasiswa->id_pd) }}" target="_blank" class="btn btn-alt-warning mb-2">
    <i class="fa fa-file-pdf fa-fw"></i> Cetak KRS
</a>
<div class="table-responsive pb-3">
    <table class="table table-sm table-hover table-bordered table-striped w-100" id="dataTableKrs">
        <thead>
            <tr>
                <th class="text-center" style="width: 10px;">No</th>
                <th class="text-center">Kode MK</th>
                <th class="text-center">Nama MK</th>
                <th class="text-center">Kelas</th>
                <th class="text-center">SKS</th>
                <th class="text-center"></th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th colspan="4" class="text-center">
                    Total SKS
                </th>
                <th><span id="totalSks"></span></th>
                <th></th>
            </tr>
        </tfoot>
    </table>
</div>

@push('js_after')
<script type="text/javascript">
    let dataTableKrs;
    jQuery(function() {
        dataTableKrs = jQuery("#dataTableKrs").DataTable({
            processing: true,
            ordering: false,
            ajax: {
                url: "{{ route('admin.mahasiswa.dataKrs', $mahasiswa->id_pd) }}",
                complete: function(e) {
                    jQuery('#totalSks').html(e.responseJSON.totalSks);
                }
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
            },
            columns: [
                { data: null, className: 'text-center', width: 10 },
                { data: "kode_mk" },
                { data: "nm_mk" },
                { data: "nm_kls", className: 'text-center' },
                { data: "sks_mk", className: 'text-center' },
                { data: null }
            ],
            aoColumnDefs: [
                {
                    aTargets: [5],
                    width: 10,
                    className: 'text-end text-nowrap',
                    mRender: function (data, type, row) {
                        var html = `<div class="btn-group">
                            <a href="javascript:void(0);" class="btn btn-sm btn-alt-danger js-bs-tooltip-enabled" data-bs-toggle="tooltip" title="Hapus KRS"
                                data-row="${row.DT_RowId}" onclick="removeKrs(this)">
                                <i class="fa fa-trash-alt"></i>
                            </a>
                        </div>`;
                        return html;
                    }
                }
            ],
            dom: '<"toolbar"B>r<"table-responsive"t>i',
            drawCallback: function() {
                $('.dataTables_paginate > .pagination').addClass('pagination-sm');
                $('[data-bs-toggle="tooltip"]').tooltip({
                    container: 'body'
                });
            },
            language: datatable_lang
        });
    });
</script>
@endpush