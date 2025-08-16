@extends('layouts.akademik')

@section('title', 'Dashboard')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('content')
    <div class="content">
        <div class="d-md-flex justify-content-md-between align-items-md-center py-3 pt-md-3 pb-md-0 text-center text-md-start">
            <div>
                <h1 class="h3 mb-1">
                    Dashboard
                </h1>
                <p class="fw-medium mb-0 text-muted">
                    Selamat Datang, {{ auth()->user()->name }}.
                </p>
            </div>
            <div class="mt-4 mt-md-0">
                <select class="form-select select2" name="filter-semester" id="filter-semester">
                    @foreach ($semesters as $semester)
                        <option value="{{ $semester->id_semester }}" {{ $semester->aktif == 1 ? "selected" : "" }}>{{ $semester->nm_smt }}</option>
                    @endforeach
                </select>
              </div>
        </div>
        <div class="row mt-3">
            <div class="col-md-8">
                <div class="block block-rounded">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Porsentase Mahasiswa Berdasarkan Prodi</h3>
                    </div>
                    <div class="block-content">
                        <canvas class="chart_mahasiswa mb-3" style="max-height: 400px;"></canvas>
                    </div>
                </div>
                <div class="block block-rounded">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Porsentase Dosen Berdasarkan Prodi</h3>
                    </div>
                    <div class="block-content">
                        <canvas class="chart_dosen mb-3" style="max-height: 400px;"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="row item-push">
                    <div class="col-md-12 mb-2">
                        <a class="block block-rounded block-link-shadow h-100 mb-0" href="javascript:void(0)">
                            <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                              <div>
                                <p class="fs-lg fw-semibold mb-0">
                                  {{ $semesterAktif->nm_smt }}
                                </p>
                                <p class="text-muted mb-0">
                                  Semester Aktif
                                </p>
                              </div>
                              <div class="ms-3 item">
                                <i class="fa fa-2x fa-circle-info text-muted"></i>
                              </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-12 mb-2">
                        <a class="block block-rounded block-link-shadow h-100 mb-0" href="javascript:void(0)">
                            <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                              <div>
                                <p class="fw-semibold mb-0">
                                    {{ $semesterAktif->tgl_mulai_krs ? $semesterAktif->tgl_mulai_krs->translatedFormat('d-M-Y') : '' }} 
                                    s/d 
                                    {{ $semesterAktif->tgl_selesai_krs ? $semesterAktif->tgl_selesai_krs->translatedFormat('d-M-Y') : '' }}
                                </p>
                                <p class="text-muted mb-0">
                                  Jadwal KRS
                                </p>
                              </div>
                              <div class="ms-3 item">
                                <i class="fa fa-2x fa-circle-info text-muted"></i>
                              </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-12 mb-2">
                        <a class="block block-rounded block-link-shadow h-100 mb-0" href="javascript:void(0)">
                            <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                              <div>
                                <p class="fw-semibold mb-0">
                                    {{ $semesterAktif->tgl_mulai_nilai ? $semesterAktif->tgl_mulai_nilai->translatedFormat('d-M-Y') : '' }} 
                                    s/d 
                                    {{ $semesterAktif->tgl_selesai_nilai ? $semesterAktif->tgl_selesai_nilai->translatedFormat('d-M-Y') : '' }}
                                </p>
                                <p class="text-muted mb-0">
                                  Jadwal Input Nilai
                                </p>
                              </div>
                              <div class="ms-3 item">
                                <i class="fa fa-2x fa-circle-info text-muted"></i>
                              </div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="block block-rounded block-themed">
                    <div class="block-header bg-warning">
                        <h3 class="block-title">Mahasiswa Tidak Aktif 2 Periode Terakhir</h3>
                    </div>
                    <div class="block-content px-0 py-0">
                        <div class="table-responsive scroll-notif" style="max-height: 600px;">
                            <table class="table table-bordered table-sm table-hover mb-0" id="tblMhsTdkAktif">
                                <thead class="bg-warning text-white">
                                    <tr>
                                        <th class="text-center" style="width:10;">No.</th>
                                        <th class="text-center">Angkatan</th>
                                        <th class="text-center">Prodi</th>
                                        <th class="text-center">Total Mhs</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="4" class="text-center py-3">Data belum tersedia</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="block block-rounded">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Jumlah Mahasiswa Berdasarkan Status Periode : <span id="selectedSemester">{{ $semesterAktif->nm_smt }}</span> </h3>
                    </div>
                    <div class="block-content">
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm table-hover" id="tableMhsPerStatus">
                                <thead class="bg-light">
                                    <tr>
                                        <th rowspan="2" width="10">No.</th>
                                        <th rowspan="2">Program Studi</th>
                                        <th class="text-center" colspan="10">Status</th>
                                    </tr>
                                    <tr>
                                        <th class="text-center">Jumlah</th>
                                        <th class="text-center">Aktif</th>
                                        <th class="text-center">Lulus</th>
                                        <th class="text-center">Mutasi</th>
                                        <th class="text-center">Dikeluarkan</th>
                                        <th class="text-center">Mengundurkan Diri</th>
                                        <th class="text-center">Putus Sekolah</th>
                                        <th class="text-center">Wafat</th>
                                        <th class="text-center">Hilang</th>
                                        <th class="text-center">Lainnya</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('akademik._list_mhs_nonaktif')
@endsection

@section('js')
<script src="{{ asset('js/plugins/chart.js/Chart.min.js') }}"></script>
<script src="{{ asset('js/plugins/chart.js/data-labels/chartjs-plugin-datalabels.min.js') }}"></script>
<script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
<script>
    let chartMahasiswa;
    let chartDosen;

    jQuery(function() {
        Chart.defaults.font.family = "Lato";
        Chart.defaults.font.size = 18;
        Chart.defaults.color = "black";
        Chart.register(ChartDataLabels);

        jQuery(".select2").select2({width:'100%'});

        let ctx_mahasiswa = jQuery(".chart_mahasiswa");

        var chartMhsOptions = {
            rotation: -90,
            // cutout: "45%",
            plugins: {
                datalabels: {
                    formatter: function(value, context) {
                        return value + '%'; 
                    }
                },
                title: {
                    display: true,
                    position: "bottom",
                    text: "Porsentase Mahasiswa Berdasarkan Prodi",
                    font: {
                        size: 22
                    }
                },
                legend: {
                    position: "left",
                    align: "start"
                }
            },
            animation: {
                animateRotate: false,
                animateScale: true
            }
        };

        var chartDosenOptions = {
            rotation: -90,
            // cutout: "45%",
            plugins: {
                datalabels: {
                    formatter: function(value, context) {
                        return value + '%'; 
                    }
                },
                title: {
                    display: true,
                    position: "bottom",
                    text: "Porsentase Dosen Berdasarkan Prodi",
                    font: {
                        size: 22
                    }
                },
                legend: {
                    position: "left",
                    align: "start"
                }
            },
            animation: {
                animateRotate: false,
                animateScale: true
            }
        };

        chartMahasiswa = new Chart(ctx_mahasiswa, {
            type: 'pie',
            data: {
                labels: [],
                datasets: [
                    {
                        data: [],
                        backgroundColor: [],
                        borderColor: "black",
                        borderWidth: 2
                    }
                ]
            },
            options: chartMhsOptions
        });

        let ctx_dosen = jQuery(".chart_dosen");
        chartDosen = new Chart(ctx_dosen, {
            type: 'pie',
            data: {
                labels: [],
                datasets: [
                    {
                        data: [],
                        backgroundColor: [],
                        borderColor: "black",
                        borderWidth: 2
                    }
                ]
            },
            options: chartDosenOptions
        });

        loadGrafikMhs();
        loadGrafikDosen();
        loadMhsPerStatus();

        jQuery("#filter-semester").change(function() {
            var selectedText = $(this).children("option:selected").text();
            jQuery("#selectedSemester").text(selectedText);
            loadGrafikMhs();
            loadGrafikDosen();
            loadMhsPerStatus();
        });

        loadMhsTidakAktif();
    });

    function loadGrafikMhs() {
        var semester = jQuery("#filter-semester").val();

        fetch(`{{ route('akademik.data.grafiksmhs') }}?semester=${semester}`)
            .then(response => response.json())
            .then(res => {

                if (res.status == 1) {
                    const colors = ["#FF6384",  "#84FF63", "#8463FF", "#6384FF"];

                    // reset label & dataset
                    chartMahasiswa.data.labels.length = 0;
                    chartMahasiswa.data.datasets.pop();

                    const newDataset = {
                        data: [],
                        backgroundColor: [],
                        borderColor: "black",
                        borderWidth: 2
                    };
                    chartMahasiswa.data.datasets.push(newDataset);

                    if (res.data.length > 0) {
                        res.data.forEach(function(row, index) {
                            chartMahasiswa.data.labels.push(row.prodi);

                            chartMahasiswa.data.datasets[0].data.push(row.persentase);
                            chartMahasiswa.data.datasets[0].backgroundColor.push(colors[index]);
                        })
                    }

                    chartMahasiswa.update();
                }
            })
    }

    function loadGrafikDosen() {
        var semester = jQuery("#filter-semester").val();

        fetch(`{{ route('akademik.data.grafikdosen') }}?semester=${semester}`)
            .then(response => response.json())
            .then(res => {
                if (res.status == 1) {
                    const colors = ["#FF6384",  "#84FF63", "#8463FF", "#6384FF"];

                    // reset label & dataset
                    chartDosen.data.labels.length = 0;
                    chartDosen.data.datasets.pop();

                    const newDataset = {
                        data: [],
                        backgroundColor: [],
                        borderColor: "black",
                        borderWidth: 2
                    };
                    chartDosen.data.datasets.push(newDataset);

                    if (res.data.length > 0) {
                        res.data.forEach(function(row, index) {
                            chartDosen.data.labels.push(row.prodi);

                            chartDosen.data.datasets[0].data.push(row.persentase);
                            chartDosen.data.datasets[0].backgroundColor.push(colors[index]);
                        })
                    }

                    chartDosen.update();
                }
            })
    }

    function loadMhsPerStatus() {
        var semester = jQuery("#filter-semester").val();

        fetch(`{{ route('akademik.data.mhsPerStatus') }}?semester=${semester}`)
            .then(response => response.json())
            .then(res => {

                if (res.status == 1) {
                    jQuery("#tableMhsPerStatus > tbody").empty();
                    res.data.forEach(function(row, index) {

                        var tr = `<tr>
                            <td class="text-center">${index + 1}</td>
                            <td>${row.jenjang} ${row.nm_lemb}</td>
                            <td class="text-center">${row.jml}</td>
                            <td class="text-center">${row.aktif}</td>
                            <td class="text-center">${row.lulus}</td>
                            <td class="text-center">${row.mutasi}</td>
                            <td class="text-center">${row.dikeluarkan}</td>
                            <td class="text-center">${row.mundur}</td>
                            <td class="text-center">${row.putus}</td>
                            <td class="text-center">${row.wafat}</td>
                            <td class="text-center">${row.hilang}</td>
                            <td class="text-center">${row.lainnya}</td>
                        </tr>`;

                        jQuery("#tableMhsPerStatus > tbody").append(tr);
                    });
                }
            })
    }

    function loadMhsTidakAktif() {
        fetch(`{{ route('akademik.data.mhsTdkAktif') }}`)
            .then(response => response.json())
            .then(items => {
                jQuery("#tblMhsTdkAktif > tbody").empty();
                if (items.length > 0) {
                    var tr = ``;
                    items.forEach(function(item, index) {
                        tr = `<tr>
                            <td class="text-center">${index + 1}</td>
                            <td class="text-center">${item.thn_angkatan}</td>
                            <td class="text-start">${item.jenjangprodi}</td>
                            <td class="text-center">
                                <a href="javascript:void(0);" onclick="showMhsNonAktifDetail(${item.kd_prodi}, ${item.thn_angkatan})">
                                    ${item.total_mhs}
                                </a>
                            </td>
                        </tr>`;
                        jQuery("#tblMhsTdkAktif > tbody").append(tr);
                    });
                } else {
                    jQuery("#tblMhsTdkAktif > tbody").append(`
                    <tr>
                        <td colspan="4" class="text-center py-3">Data belum tersedia</td>
                    </tr>`);
                }
            });
    }
</script>
@endsection