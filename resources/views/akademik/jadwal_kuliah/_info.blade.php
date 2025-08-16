<x-app-modal id="mInfo" title="Detail Jadwal Kuliah">
    <div class="block-content">
        <div class="mb-4">
            <label for="" class="form-label d-block">Lokasi Kampus</label>
            <span class="cap_lokasi">-</span>
        </div>
        <div class="mb-4">
            <label for="" class="form-label d-block">Program Studi</label>
            <span class="cap_prodi">-</span>
        </div>
        <div class="mb-4">
            <label for="" class="form-label d-block">Semester</label>
            <span class="cap_semester">-</span>
        </div>
        <div class="mb-4">
            <label for="" class="form-label d-block">Kelas Kuliah</label>
            <span class="cap_kelas_kuliah">-</span>
        </div>
        <div class="mb-4">
            <label for="" class="form-label d-block">Dosen Pengempu</label>
            <span class="cap_dosen">-</span>
        </div>
        <div class="mb-4">
            <label for="" class="form-label d-block">Ruang Kuliah</label>
            <span class="cap_ruang">-</span>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="mb-4">
                    <label for="" class="form-label d-block">Hari</label>
                    <span class="cap_hari">-</span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-4">
                    <label for="" class="form-label d-block">Jam Ke</label>
                    <span class="cap_jam_ke">-</span>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="mb-4">
                    <label for="" class="form-label d-block">Dari Jam</label>
                    <span class="cap_dari_jam">-</span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-4">
                    <label for="" class="form-label d-block">Sampai Jam</label>
                    <span class="cap_sampai_jam">-</span>
                </div>
            </div>
        </div>
    </div>
</x-app-modal>

@push('js_after')
<script>

    function infoDetail(e) {
        var tr = ("#" + jQuery(e).data().row);
        var data = dataTable.row(tr).data();
        var currentTarget = jQuery("#mInfo");
        currentTarget.data("row", jQuery(e).data().row);
        currentTarget.find('.cap_lokasi').html(data.kode_lokasi);
        currentTarget.find('.cap_prodi').html(data.prodi);
        currentTarget.find('.cap_kelas_kuliah').html(`${data.nm_kls} - <small>${data.matkul.nm_mk} (${data.matkul.kode_mk})</small>`);
        currentTarget.find('.cap_ruang').html(data.ruangan);
        currentTarget.find('.cap_semester').html(data.semester);
        currentTarget.find('.cap_hari').html(data.nama_hari);
        currentTarget.find('.cap_jam_ke').html(data.jamke);
        currentTarget.find('.cap_dari_jam').html(data.mulai);
        currentTarget.find('.cap_sampai_jam').html(data.akhir);
        var dosen = '';
        data.dosen.forEach(function (item) {
            dosen += `${item.nm_sdm} <br />`;
        });
        currentTarget.find('.cap_dosen').html(dosen);

        currentTarget.modal('show', e);
    }
</script>
@endpush