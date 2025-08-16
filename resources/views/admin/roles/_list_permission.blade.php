<div class="modal" id="mListPermission" tabindex="-1" role="dialog" aria-labelledby="mListPermission" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Tambah Permission</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="block-content">
                    <div class="input-group mb-2">
                        <input type="text" class="form-control" placeholder="Cari Data..." name="search-permission" id="search-permission" value="">
                        <button type="button" id="btnSearchPermission" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
                    </div>
                    <div class="table-responsive pb-2">
                        <table class="table table-sm table-hover table-bordered w-100" id="dataTable" style="width:100%">
                            <thead class="bg-light">
                                <tr>
                                    <th class="text-center" style="width: 10px;">No</th>
                                    <th class="text-center">Permission</th>
                                    <th class="text-end text-nowrap">
                                        <div class="form-check form-switch form-check-inline">
                                            <input class="form-check-input" type="checkbox" value="1" id="checkAllPermission" name="checkAllPermission">
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
                <div class="block-content block-content-full text-end bg-body">
                    <button type="button" class="btn btn-alt-primary" id="btnAddPermission">Tambahkan Permission</button>
                    <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('js_after')
<script type="text/javascript">
    let dataTablePermission;
    let dataAddPermission = [];
    jQuery(function() {
        
        dataTablePermission = jQuery("#dataTable").DataTable({
            scrollY: '50vh',
            scrollCollapse: true,
            paging: false,
            processing: true,
            serverSide: true,
            deferLoading: 0,
            ajax: {
                url: "{{ route('admin.roles.data.permission') }}",
                data: function(d) {
                    d.search = jQuery("#search-permission").val();
                    d.role = '{{ $item->name }}';
                }
            },
            fnRowCallback: function(nRow, row, iDisplayIndex) {
                var oSettings = this.fnSettings();
                $("td:first", nRow).html(oSettings._iDisplayStart + iDisplayIndex + 1);
                
            },
            order: [[1, 'asc']],
            columns: [
                { data: null, orderable: false },
                { data: "name" },
                { data: null }
            ],
            aoColumnDefs: [
                {
                    aTargets: [2],
                    orderable: false,
                    className: 'text-end text-nowrap',
                    width: "50",
                    mRender: function(data, type, row) {
                        var html = `
                        <div class="form-check form-switch form-check-inline">
                            <input class="form-check-input check-item-permission" type="checkbox" value="${row.name}" id="check_permission_${row.id}" name="check_permission_${row.id}" data-name="${row.name}" onclick="checkPermission(this)">
                        </div>
                        `;
                        return html;
                    }
                }
            ],
            drawCallback: function(oSetting) {
                $('.dataTables_paginate > .pagination').addClass('pagination-sm');
                if (oSetting._iDisplayLength > oSetting.fnRecordsDisplay()){$(".dataTables_paginate").hide()}else{$(".dataTables_paginate").show()}
                $('[data-bs-toggle="tooltip"]').tooltip({
                    container: 'body'
                });
            },
            dom: '<"toolbar"B>r<"table-responsive"t>ip',
            language: datatable_lang
        });

        jQuery("#btnSearchPermission").click(function() {dataTablePermission.ajax.reload();});

        jQuery("#search-permission").on('keypress', function(e) {
            var code = e.keyCode || w.which;
            if (code === 13) {
                dataTablePermission.ajax.reload();
                e.preventDefault();
            }
        });

        jQuery("#checkAllPermission").change(function() {
            //jQuery("input:checkbox").not(this).prop('checked', this.checked).trigger('change');

            if (this.checked) {
                jQuery('.check-item-permission').each(function() {
                    this.checked = true;
                    checkPermission(this);
                })
            } else {
                jQuery('.check-item-permission').each(function() {
                    this.checked = false;
                    checkPermission(this);
                })
            }
        });

        jQuery(".check-item-permission").click(function () {
            if ($(this).is(":checked")) {
                var isAllChecked = 0;

                $(".check-item-permission").each(function() {
                    if (!this.checked)
                        isAllChecked = 1;
                });

                console.log(`isAllChecked = ${isAllChecked}`);

                if (isAllChecked == 0) {
                    $("#checkAllPermission").prop("checked", true);
                }     
            }
            else {
                $("#checkAllPermission").prop("checked", false);
            }
        });

        jQuery("#btnAddPermission").click(function() {
            jQuery.ajax({
                url: `{{ route('admin.roles.update.permission', $item->id) }}`,
                type: 'post',
                data: {
                    _token: GICILAB.csrfToken,
                    _method: 'PUT',
                    permission: dataAddPermission
                },
                dataType: 'json',
                success: function (res) {
                    if (res.meta.status == 'success') {
                        Swal.fire('Berhasil', res.meta.message, 'success')
                            .then(function() {
                                dataTablePermission.ajax.reload();
                                window.location.reload();
                            });
                    } else {
                        Swal.fire('Error!', res.meta.message, 'error');
                    }
                },
                error: function (err) {
                    console.log(err);
                    if (err.status == 422) {
                        let msg = '';
                        jQuery.each(err.responseJSON.errors, function (i, error) {
                            msg += `${error[0]} <br/>`;
                        });

                        if (msg == '') {
                            Swal.fire('Error!', 'Trouble Connection.', 'error');
                        } else {
                            Swal.fire('Error!', msg, 'error');
                        }
                    } else {
                        Swal.fire('Error!', err.responseJSON.message, 'error');
                    }
                }
            });
        });
    });

    var checkPermission = (e) => {
        var data = jQuery(e).data();

        if (jQuery(e).is(":checked")) {
            const found = dataAddPermission.some(item => item == data.name);
            if (!found) dataAddPermission.push(data.name);

            var isAllChecked = 0;

            $(".check-item-permission").each(function() {
                if (!this.checked)
                    isAllChecked = 1;
            });

            if (isAllChecked == 0) {
                $("#checkAllPermission").prop("checked", true);
            }
        } else {
            dataAddPermission = dataAddPermission.filter(item => item !== data.name);
            $("#checkAllPermission").prop("checked", false);
        }
    }
</script>
@endpush