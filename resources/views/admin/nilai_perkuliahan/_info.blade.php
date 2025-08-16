<x-app-modal id="mInfo" title="Detail Nilai Mahasiswa">
    <div class="block-content">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-4">
                    <label for="" class="form-label d-block">NIM</label>
                    <span class="cap_nim">-</span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-4">
                    <label for="" class="form-label d-block">Nama Mahasiswa</label>
                    <span class="cap_nama">-</span>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="mb-4">
                    <label for="" class="form-label d-block">Jurusan</label>
                    <span class="cap_prodi">-</span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-4">
                    <label for="" class="form-label d-block">Angkatan</label>
                    <span class="cap_angkatan">-</span>
                </div>
            </div>
        </div>
        <table class="table table-sm table-borderless table-hover" id="tableKomponenDetail">
            <thead class="bg-light">
                <tr>
                    <th>Komponen Nilai</th>
                    <th class="text-center">Bobot</th>
                    <th class="text-end">Nilai</th>
                    <th class="text-end">Bobot x Nilai</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th colspan="4" class="text-center text-danger py-3 border-bottom">Data nilai belum tersedia.</th>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <th class="text-end" colspan="3">Nilai Angka</th>
                    <td class="text-end">
                        <span class="cap_angka">-</span>
                    </td>
                </tr>
                <tr>
                    <th class="text-end" colspan="3">Nilai Huruf</th>
                    <td class="text-end">
                        <span class="cap_huruf">-</span>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</x-app-modal>

@push('js_after')
<script>
    var dataBobot = {{ Js::from($bobot) }}
    function infoDetail(e) {
        var tr = ("#" + jQuery(e).data().row);
        var data = dataTableMhs.row(tr).data();
        var currentTarget = jQuery("#mInfo");
        currentTarget.data("row", jQuery(e).data().row);
        currentTarget.find('.cap_nim').html(data.nim);
        currentTarget.find('.cap_nama').html(data.nm_mhs);
        currentTarget.find('.cap_prodi').html(data.prodi);
        currentTarget.find('.cap_angkatan').html(data.thn_angkatan);
        currentTarget.find('.cap_angka').html(number_format(data.nilai_angka, 2, ',', '.'));
        currentTarget.find('.cap_huruf').html(data.nilai_huruf);
        
        if (data.nilai_detail.length > 0) {
            jQuery("#tableKomponenDetail tbody").empty();
            data.nilai_detail.forEach(function(item) {
                const bobotName = dataBobot.filter(bobot => bobot.kode == item.komponen).map(bobot => bobot.unsur);

                if (item.bobot > 0) {
                    var tr = `<tr>
                        <th>${bobotName}</th>
                        <td class="text-center">${item.bobot}%</td>
                        <td class="text-end">${item.nilai}</td>
                        <td class="text-end">${number_format(item.nilai_abs, 2, ',', '.')}</td>
                    </tr>`;
                    jQuery("#tableKomponenDetail tbody").append(tr);
                }
            })
        }

        currentTarget.modal('show', e);
    }
</script>
@endpush