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
    </table>
</div>
<div class="d-flex justify-content-between">
    <a href="javascript:void(0);" onclick="cetakNilai()" class="btn btn-alt-warning mb-2" id="btnCetakHistoryNilai">
        <i class="fa fa-file-pdf fa-fw"></i> Cetak Nilai
    </a>
    <div>
        <select class="form-select" id="filter-smt">
            <option value="">Pilih Semester</option>
            @foreach ($dataSemester as $row)
                <option value="{{ $row->id_semester }}" {{ $semesterAktif->id_semester == $row->id_semester ? 'selected' : '' }}>{{ $row->nm_smt }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="table-responsive pb-3">
    <table class="table table-sm table-hover table-bordered table-striped w-100" id="dataTableNilai">
        <thead>
            <tr>
                <th class="text-center" style="width: 10px;" rowspan="2">No</th>
                <th class="text-center" rowspan="2">Kode MK</th>
                <th class="text-center" rowspan="2">Nama MK</th>
                <th class="text-center" rowspan="2">SKS</th>
                <th class="text-center" colspan="3">Nilai</th>
                <th class="text-center text-nowrap" rowspan="2">SKS * N.Indeks</th>
            </tr>
            <tr>
                <th class="text-center">Angka</th>
                <th class="text-center">Huruf</th>
                <th class="text-center">Indeks</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th colspan="7" class="text-end py-2">IPS (Indeks Prestasi Semester) = </th>
                <th class="text-center"><span id="totalIps"></span></th>
            </tr>
        </tfoot>
    </table>
</div>

@push('js_after')
<script type="text/javascript">
    let dataTableNilai;
    jQuery(function() {
        dataTableNilai = jQuery("#dataTableNilai").DataTable({
            processing: true,
            ordering: false,
            ajax: {
                url: "{{ route('akademik.mahasiswa.dataNilai', $mahasiswa->id_pd) }}",
                data: function (d) {
                    d.semester = jQuery("#filter-smt").val();
                },
                complete: function (e) {
                    jQuery("#totalIps").html(e.responseJSON.totalIps);
                    if (e.responseJSON.totalIps == 0) {
                        jQuery("#btnCetakHistoryNilai").addClass("disabled");
                        jQuery("#btnCetakHistoryNilai").removeClass("btn-alt-warning");
                        jQuery("#btnCetakHistoryNilai").addClass("btn-alt-secondary");
                    } else {
                        jQuery("#btnCetakHistoryNilai").removeClass("disabled");
                        jQuery("#btnCetakHistoryNilai").addClass("btn-alt-warning");
                        jQuery("#btnCetakHistoryNilai").removeClass("btn-alt-secondary");
                    }
                }
            },
            fnRowCallback: function (nRow, row, iDisplayLength) {
                var oSettings = this.fnSettings();
                jQuery("td:first", nRow).html(oSettings._iDisplayStart + iDisplayLength + 1);
            },
            columns: [
                { data: null, className: 'text-center', width: 10 },
                { data: "kode_mk", className: 'text-nowrap' },
                { data: "nm_mk", className: 'text-nowrap' },
                { data: "sks_mk", className: 'text-center' },
                { data: "nilai_angka", className: 'text-center' },
                { data: "nilai_huruf", className: 'text-center' },
                { data: "nilai_indeks", className: 'text-center' },
                { data: "n_indeks", className: 'text-center' }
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

        jQuery('#filter-smt').change(function() {
            dataTableNilai.ajax.reload();
        });
    });

    function cetakNilai()
    {
        var semester = jQuery("#filter-smt").val();
        window.open(`{{ route('akademik.mahasiswa.cetakNilai', $mahasiswa->id_pd) }}?semester=${semester}`, '_blank');
    }
</script>
@endpush