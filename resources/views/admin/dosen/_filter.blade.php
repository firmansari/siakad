<div class="bg-primary">
    <div class="content-header">
        <div class="fs-lg fw-light text-white">
            <i class="fa fa-filter me-1"></i> Filter Data
        </div>
        <a class="ms-auto text-white" href="javascript:void(0)" data-toggle="layout" data-action="side_overlay_close">
            <i class="fa fa-times-circle"></i>
        </a>
    </div>
</div>
<div class="content-side">
    <div class="block">
        <div class="block-content py-1 px-1">
            <h3 class="content-heading mb-2">Status Kepegawaian</h3>
            <div class="space-y-2 mb-2">
                @foreach ($list_status_pegawai as $row)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="filter_status_{{ $row->id_stat_aktif }}" name="filter_status_{{ $row->id_stat_aktif }}" onchange="addFilter(this)" data-id="{{ $row->id_stat_aktif }}" data-type="status" data-name="{{ $row->nm_stat_aktif }}">
                        <label class="form-check-label" for="filter_status_{{ $row->id_stat_aktif }}">{{ $row->nm_stat_aktif }}</label>
                    </div>
                @endforeach
                <input type="hidden" id="filter-status" />
            </div>
            <h3 class="content-heading mb-2">Jenis Kelamin</h3>
            <div class="space-y-2 mb-2">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="L" id="filter_jk_l" name="filter_jk_l" onchange="addFilter(this)" data-id="L" data-type="jk" data-name="Laki - Laki">
                    <label class="form-check-label" for="filter_jk_l">Laki - Laki</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="P" id="filter_jk_p" name="filter_jk_p" onchange="addFilter(this)" data-id="P" data-type="jk" data-name="Perempuan">
                    <label class="form-check-label" for="filter_jk_p">Perempuan</label>
                </div>
                <input type="hidden" id="filter-jk" />
            </div>
            <h3 class="content-heading mb-2">Agama</h3>
            <div class="space-y-2 mb-2">
                @foreach ($list_agama as $row)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="{{ $row->kode }}" id="filter_agama_{{ $row->kode }}" name="filter_agama_{{ $row->kode }}" onchange="addFilter(this)" data-id="{{ $row->kode }}" data-type="agama" data-name="{{ $row->keterangan }}">
                        <label class="form-check-label" for="filter_agama_{{ $row->kode }}">{{ $row->keterangan }}</label>
                    </div>
                @endforeach
                <input type="hidden" id="filter-agama" />
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    var dataFilterStatus = [];
    var dataFilterJK = [];
    var dataFilterAgama = [];

    var addFilter = function (e) {
        var data = jQuery(e).data();
        let isChecked = jQuery(e).is(':checked');
        
        if (data.type == 'status') {
            if (isChecked) {
                var filterItem = { 'id': data.id, 'name': data.name };
                const found = dataFilterStatus.some(el => el.id === data.id);
                if (!found) dataFilterStatus.push(filterItem);
            } else {
                dataFilterStatus = dataFilterStatus.filter(el => el.id !== data.id);
            }
        } else if (data.type == 'jk') {
            if (isChecked) {
                var filterItem = { 'id': data.id, 'name': data.name };
                const found = dataFilterJK.some(el => el.id === data.id);
                if (!found) dataFilterJK.push(filterItem);
            } else {
                dataFilterJK = dataFilterJK.filter(el => el.id !== data.id);
            }
        } else if (data.type == 'agama') {
            if (isChecked) {
                var filterItem = { 'id': data.id, 'name': data.name };
                const found = dataFilterAgama.some(el => el.id === data.id);
                if (!found) dataFilterAgama.push(filterItem);
            } else {
                dataFilterAgama = dataFilterAgama.filter(el => el.id !== data.id);
            }
        }

        refreshFilter();
    }

    var removeFilter = function(e) {
        var data = jQuery(e).data();
        
        if (data.type == 'status') {
            dataFilterStatus = dataFilterStatus.filter(el => el.id !== data.id);
            jQuery(e).remove();
        } else if (data.type == 'jk') {
            dataFilterJK = dataFilterJK.filter(el => el.id !== data.id);
            jQuery(e).remove();
        } else if (data.type == 'agama') {
            dataFilterAgama = dataFilterAgama.filter(el => el.id !== data.id);
            jQuery(e).remove();
        }
        reloadDataTable();
    }

    var refreshFilter = function() {
        if (dataFilterStatus.length > 0 || dataFilterJK.length > 0 || dataFilterAgama.length > 0) {
            jQuery("#divFilter").empty();
            dataFilterStatus.forEach(function(item) {
                console.log(item);
                var btnFilter = `<button class="btn btn-sm btn-outline-info rounded-pill px-3 mb-2 me-1" data-id="${item.id}" data-type="status" onclick="removeFilter(this)">
                    ${item.name}
                    <i class="fa fa-fw fa-times ms-1"></i>
                </button>`;

                jQuery("#divFilter").append(btnFilter);
            });

            dataFilterJK.forEach(function(item) {
                var btnFilter = `<button class="btn btn-sm btn-outline-success rounded-pill px-3 mb-2 me-1" data-id="${item.id}" data-type="status" onclick="removeFilter(this)">
                    ${item.name}
                    <i class="fa fa-fw fa-times ms-1"></i>
                </button>`;

                jQuery("#divFilter").append(btnFilter);
            });

            dataFilterAgama.forEach(function(item) {
                var btnFilter = `<button class="btn btn-sm btn-outline-warning rounded-pill px-3 mb-2 me-1" data-id="${item.id}" data-type="status" onclick="removeFilter(this)">
                    ${item.name}
                    <i class="fa fa-fw fa-times ms-1"></i>
                </button>`;

                jQuery("#divFilter").append(btnFilter);
            });

            jQuery("#divFilter").show();
            reloadDataTable();
        } else {
            jQuery("#divFilter").hide();
        }
    }

    var reloadDataTable = function() {
        if (dataFilterStatus.length > 0) {
            var filterArr = dataFilterStatus.map(el => el.id);
            jQuery("#filter-status").val(filterArr.join(","));
        } else {
            jQuery("#filter-status").val('');
        }
        if (dataFilterJK.length > 0) {
            var filterArr = dataFilterJK.map(el => el.id);
            jQuery("#filter-jk").val(filterArr.join(","));
        } else {
            jQuery("#filter-jk").val('');
        }
        if (dataFilterAgama.length > 0) {
            var filterArr = dataFilterAgama.map(el => el.id);
            jQuery("#filter-agama").val(filterArr.join(","));
        } else {
            jQuery("#filter-agama").val('');
        }

        dataTable.ajax.reload();
    }
</script>