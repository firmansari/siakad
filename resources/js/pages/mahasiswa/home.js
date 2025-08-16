let ListHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

jQuery(function(){
    loadJadwalKuliah();
    loadKalender();
});

function loadJadwalKuliah() {
    fetch(`${urlBase}/common/jadwal-kuliah`)
        .then((response) => response.json())
        .then((res) => {
            if (res.meta.status == 'success') {

            var divItem = ``;
            if (res.data.length > 0) {
                res.data.forEach(function(row) {
                    divItem += `<div class="py-3">
                            <div class="d-flex justify-content-between">
                                <span class="fs-4 fw-bold">${ListHari[row.hari]}</span>
                                <span><i class="fa fa-clock fa-fw text-info"></i> Jam Ke : ${row.jamke}</span>
                            </div>
                            <div class="fs-5 mb-1">${row.nm_mk}</div>
                            <div class="">Waktu : ${row.mulai} s/d ${row.akhir}</div>
                            <div class="">Kelas : ${row.nm_kls}</div>
                        </div>`;
                });
            } else {
                divItem = `<div class="py-3">
                    <p>Jadwal kuliah belum tersedia.</p>
                </div>`;
            }
            jQuery("#dataJadwal").html(divItem);
            Dashmix.helpersOnLoad('jq-slick');
            }
        })
}

function loadKalender() {
    fetch(`${urlBase}/common/kalender`)
        .then((response) => response.json())
        .then((res) => {
            if (res.meta.status == 'success') {
                if (res.data.length > 0) {
                    res.data.forEach(function(row) {
                        var tr = `<tr>
                            <td class="text-center" style="width: 40px;">
                                <span class="fw-bold text-nowrap">${row.mulai}</span>
                            </td>
                            <td>${row.keterangan}</td>
                        </tr>`;
                        jQuery("#tblKalender tbody").append(tr);
                    });
                } else {
                    var tr = `<tr><td class="text-center">Kalender akademik belum tersedia.</td></tr>`
                    jQuery("#tblKalender tbody").append(tr);
                    jQuery("#linkKalenderAkademik").hide();
                }
            }
        })
}