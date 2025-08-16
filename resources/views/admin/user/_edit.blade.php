<div class="modal" id="mEdit" tabindex="-1" role="dialog" aria-labelledby="mEdit" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Edit User</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <form id="frmEdit" action="" method="POST">
                    <input type="hidden" name="_token" id="_tokenEdit" value="">
                    <input type="hidden" name="_method" id="_methodEdit" value="POST">
                    <div class="block-content">
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <img id="img-fluid" src="{{ asset('media/avatars/avatar0.jpg') }}" alt="" width="100%">
                            </div>
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="name" id="name" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                            <input type="email" class="form-control" name="email" id="email" required >
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label for="dob" class="form-label">Tanggal Lahir</label>
                                            <input type="text" class="form-control js-flatpickr" name="dob" id="dob">
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label for="" class="form-label">Lokasi Kampus</label>
                                    <select class="form-select" name="lokasi" id="lokasi_edit">
                                        <option value="">Pilih Lokasi Kampus</option>
                                        @foreach ($locations as $location)
                                            <option value="{{ $location->kode }}">{{ $location->lokasi }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <label for="prodis_edit" class="form-label">Prodi</label>
                                    <select class="form-select select2" name="prodis[]" id="prodis_edit" multiple>
                                        @foreach ($prodis as $row)
                                            <option value="{{ $row->id }}">{{ $row->jenjang }} {{ $row->nm_lemb }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <label for="" class="form-label">Grup Pengguna</label>
                                    <select class="form-select select2" name="roles[]" id="roles_edit" multiple>
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->name }}">{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="block-content block-content-full text-end bg-body">
                        <button type="submit" class="btn btn-alt-primary">Simpan</button>
                        <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js_after')
<script type="text/javascript">
    jQuery(function() {
        jQuery("#roles_edit").select2({ dropdownParent: $('#mEdit'), width: '100%',  });
        jQuery("#prodis_edit").select2({ dropdownParent: $('#mEdit'), width: '100%',  });
        
        jQuery("#mEdit").on('hidden.bs.modal', function (e) {
            jQuery(e.currentTarget).find(".select2").val('').trigger('change');
        }).on('shown.bs.modal', function (e) {
            var tr = ("#" + jQuery(e.relatedTarget).data().row);
            var data = dataTable.row(tr).data();
            var urlAction = `/admin/pengaturan/user-admin/${data.id}`;

            jQuery("#frmEdit").attr('action', urlAction);
            jQuery("#_tokenEdit").val(GICILAB.csrfToken);
            jQuery("#_methodEdit").val('PUT');
            jQuery("#name_edit").focus();

            data.roles.forEach(function(role) {
                jQuery("#roles_edit option[value='" + role + "']").prop("selected", true);
            });
            jQuery("#roles_edit").trigger('change');

            data.prodis.forEach(function(prodi) {
                jQuery("#prodis_edit option[value='" + prodi.id + "']").prop("selected", true);
            });
            jQuery("#prodis_edit").trigger('change');

            jQuery(e.currentTarget).find("input[name='name']").val(data.name);
            jQuery(e.currentTarget).find("input[name='email']").val(data.email);
            jQuery(e.currentTarget).find("input[name='username']").val(data.username);
            jQuery(e.currentTarget).find("input[name='dob']").val(data.dob);
            jQuery("#lokasi_edit option[value='" + data.lokasi + "']").prop('selected', true);

            
        });

        var btnEdit = Ladda.create(document.querySelector('#frmEdit button[type="submit"]'));
        jQuery("#frmEdit").ajaxForm({
            beforeSubmit: function (arr, $form, options) {},
            beforeSend: function () {
                btnEdit.start();
            },
            dataType: 'json',
            success: function (e) {
                if (e.meta.status == 'success') {
                    Swal.fire('Berhasil!', e.meta.message, 'success')
                        .then(function() {
                            dataTable.ajax.reload();
                            jQuery('#mEdit').modal('hide');
                        });
                } else {
                    Swal.fire('Error!', e.meta.message, 'error');
                }
            },
            complete: function (e) {
                btnEdit.stop();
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
</script>
@endpush