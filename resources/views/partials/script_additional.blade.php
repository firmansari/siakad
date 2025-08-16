<script type="text/javascript">
    var tableDownloadHandler = '';
    var tableDownloadTitle = '';

    jQuery(function() {
        jQuery('#inputDownloadStart,#inputDownloadFinish').terbilang();
        jQuery('#btnDoDownload').on("click", function(e) {
            let data_start = (parseInt($('#inputDownloadStart').val().replace(".", "")) || 1) - 1; // start from 0
            let data_length = parseInt($('#inputDownloadFinish').val().replace(".", "")) || 10000;

            if (data_length - data_start > 10000) {
                jQuery('#inputDownloadFinish').val(data_start + 10000).trigger('keyup');
            } else {
                jQuery("#downloadModal").modal("hide");
                shareToFileGeneral(tableDownloadHandler, tableDownloadtitle, "download", data_start, data_length, "xlsx");
            }
        });

        loadSemAktif();

        const divNotif = new SimpleBar(document.querySelector('.scroll-notif'));
        divNotif.getContentElement();
    });

    var GeneralTable;
    var GenerateModalShowhideColumn = function(table) {
        GeneralTable = table;
        let column = GeneralTable.settings()[0].aoColumns;

        jQuery('#showhidecontrol', '#showHideColumnModal').empty();
        for (var i = 0; i < column.length; i++) {
            if (column[i].sTitle && column[i].sTitle != 'No') {
                var control = `<div class="col-md-4 col-6"><label class="css-control css-control-sm css-control-success css-checkbox"><input type="checkbox" class="css-control-input" data-id="${i}" ${column[i].bVisible ? 'checked' : ''}><span class="css-control-indicator"></span> ${column[i].sTitle}</label></div>`;
                jQuery('#showhidecontrol', '#showHideColumnModal').append(control);
            }
        }
        jQuery("#showHideColumnModal").modal('show');
    }

    jQuery("#btnShowHideColumnSelect").on("click", function(e) {
        jQuery('input[type=checkbox]', "#showHideColumnModal").prop("checked", true);
    });
    jQuery("#btnShowHideColumnDeselect").on("click", function(e) {
        jQuery('input[type=checkbox]', "#showHideColumnModal").prop("checked", false);
    });
    jQuery("#btnShowHideColumn").on("click", function(e) {
        jQuery('#showhidecontrol input[type=checkbox]').each(function(index) {
            id = $(this).data("id");
            GeneralTable.column(id).visible($(this).is(":checked"));
        });
        jQuery("#showHideColumnModal").modal('hide');
    });

    var shareToFileXlsGeneral = function(table, title) {
        tableDownloadHandler = table;
        tableDownloadtitle = title;
        jQuery('#inputDownloadStart').val(1);
        jQuery('#inputDownloadFinish').val(1000).trigger('keyup');
        jQuery("#downloadModal").modal('show');
    }

    var shareToFilePdfGeneral = function(table, title) {
        var oSettings = table.settings()[0];
        shareToFileGeneral(table, title, "print", oSettings._iDisplayStart, oSettings._iDisplayLength, "pdf");
    }

    var shareToFileGeneral = function(table, title, action, start, length, ext) {
        var oSettings = table.settings()[0];
        var url_arr = oSettings.ajax.url.split("/");
        // url_arr.pop();
        url_arr = url_arr.join('/');
        var url = `${url_arr}/${action}/${encodeURI(title)}.${ext}`;

        var e = document.createElement("form");
        e.setAttribute("method", "POST"),
        e.setAttribute("action", url);

        //getColumn
        let column = oSettings.aoColumns;
        let infoColumns = [];

        for (var i = 0; i < column.length; i++) {
            if (column[i].sTitle && column[i].sTitle != 'No') {
                if (column[i].bVisible)
                    infoColumns.push({
                        "field": column[i].mData,
                        "label": column[i].sTitle,
                        "size": (column[i].sWidthOrig) ? column[i].sWidthOrig : column[i].sWidth,
                        "class": column[i].sClass
                    });
            }
        }

        var data = {
            "_token": GICILAB.csrfToken,
            "columns_str": JSON.stringify(infoColumns),
            "title": title,
        };

        //oAjaxData
        for (var key in oSettings.oAjaxData) {
            if (oSettings.oAjaxData[key]) {
                if (oSettings.oAjaxData[key] instanceof Object || oSettings.oAjaxData[key] instanceof Array) {
                    //nothing
                } else {
                    if (key == 'length')
                        data[key] = 50000;
                    else
                        data[key] = oSettings.oAjaxData[key];
                }
            }
        }

        //timpa
        data['length'] = length;
        data['start'] = start;

        //sortir
        let order = oSettings.oAjaxData.order;
        console.log(order);
        if (order !== undefined) {
            for (var i = 0; i < order.length; i++) {
                data[`order[${i}][column]`] = order[i].column;
                data[`order[${i}][dir]`] = order[i].dir;
    
                data[`columns[${order[i].column}][data]`] = oSettings.oAjaxData.columns[order[i].column].data;
                data[`columns[${order[i].column}][orderable]`] = true;
            }
        }

        for (var d in data)
            if (data.hasOwnProperty(d)) {
                var o = document.createElement("input");
                o.setAttribute("type", "hidden"), o.setAttribute("name", d), o.setAttribute("value", data[d]), e
                    .appendChild(o)
            }
        document.body.appendChild(e),
            e.submit(), e.remove();
    }

    var loadSemAktif = function() {
        fetch(`{{ route('common.semesterAktif') }}`)
            .then((response) => response.json())
            .then((res) => {
                if (res.meta.status == 'success') {
                    jQuery("#span_semester_aktif").html(res.data.name);
                }
            })
    }

    window.GenerateModalShowhideColumn = GenerateModalShowhideColumn;
</script>