<div class="modal" id="mKrsHistory" role="dialog" aria-labelledby="mKrsAdd" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">History KRS</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="block-content">
                    <div id="dataHistoryKrs"></div>
                </div>
                <div class="block-content block-content-full bg-body text-end">
                    <button type="button" class="btn btn-alt-secondary btn-lg" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('js_after')
<script type="text/javascript">
    jQuery(function() {
        loadKrsHistory();
    });

    function loadKrsHistory() {
        $.get(`{{ route('akademik.mahasiswa.dataKrsHistory', $mahasiswa->id_pd) }}`, function (data) {
            jQuery("#dataHistoryKrs").html('');
            var html = '';
            data.forEach(function (item, index) {
                console.log(item);
                var tr = '';
                var totalSks = 0;
                item.items.forEach(function (row, rowIndex) {
                    tr += `<tr>
                        <td>${rowIndex + 1}</td>
                        <td class="text-nowrap">${row.kode_mk}</td>
                        <td>${row.nm_mk}</td>
                        <td>${row.nm_kls}</td>
                        <td class="text-center">${parseInt(row.sks_mk)}</td>
                    </tr>`;
                    totalSks += parseInt(row.sks_mk);
                });

                var btnSaveToGiciDoc = '';

                btnSaveToGiciDoc = `<a href="/akademik/integrasi/{{ $mahasiswa->id_pd }}/krs?periode=${item.group_id}" target="_blank" class="btn btn-sm btn-alt-danger mb-2 float-end ms-2">
                    <i class="fa fa-file-pdf fa-fw"></i> Simpan ke GICI Doc
                </a>`;

                html += `<h4 class="content-heading mb-1">
                    Periode : ${item.group_name}
                    ${btnSaveToGiciDoc}
                    <a href="/akademik/mahasiswa/{{ $mahasiswa->id_pd }}/cetak-krs?periode=${item.group_id}" target="_blank" class="btn btn-sm btn-alt-warning mb-2 float-end">
                        <i class="fa fa-file-pdf fa-fw"></i> Cetak KRS
                    </a>
                </h4>
                <div class="table-responsive">
                    <table class="table table-sm table-hover table-bordered table-striped w-100">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 10px;">No</th>
                                <th class="text-center" style="width: 70px;">Kode MK</th>
                                <th class="text-center">Nama MK</th>
                                <th class="text-center">Kelas</th>
                                <th class="text-center">SKS</th>
                            </tr>
                        </thead>
                        <tbody>${tr}</tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-center">
                                    Total SKS
                                </th>
                                <th class="text-center">${totalSks}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>`;
            });

            jQuery("#dataHistoryKrs").html(html);
        });
    }

</script>
@endpush