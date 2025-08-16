<div class="table-responsive">
    <table class="table table-sm table-condensed table-hover table-vcenter w-100">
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
    </table>
</div>
<div class="table-responsive pb-3">
    <table class="table table-sm table-hover table-bordered table-striped w-100" id="dataTableAktivitas">
        <thead>
            <tr>
                <th width="10" rowspan="2">No</th>
                <th rowspan="2" class="text-center">Semester</th>
                <th rowspan="2" class="text-center">IPS</th>
                <th rowspan="2" class="text-center">IPK</th>
                <th colspan="2" class="text-center">SKS</th>
            </tr>
            <tr>
                <th class="text-center">Semester</th>
                <th class="text-center">Total</th>
            </tr>
        </thead>
    </table>
</div>

@push('js_after')
<script type="text/javascript">
    let dataTableAktivitas;
    jQuery(function() {
        dataTableAktivitas = jQuery("#dataTableAktivitas").DataTable({
            processing: true,
            ordering: false,
            ajax: {
                url: "{{ route('akademik.mahasiswa.dataAktivitas', $mahasiswa->id_pd) }}",
                complete: function (e) {

                }
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
            },
            columns: [
                { data: null, className: 'text-center', width: 10 },
                { data: 'nm_smt' },
                { data: 'ips', className: 'text-center' },
                { data: 'ipk', className: 'text-center' },
                { data: 'sks_smt', className: 'text-center' },
                { data: 'total_sks', className: 'text-center' }
            ],
            dom: '<"toolbar"B>r<"table-responsive"t>',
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