<div class="modal" id="mAdd" tabindex="-1" role="dialog" aria-labelledby="mAdd" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Tambah User</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <form id="frmAdd" action="{{ route('admin.user.store') }}" method="POST">
                    <input type="hidden" name="_token" id="_token" value="">
                    <input type="hidden" name="_method" id="_method" value="POST">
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
                                    <select class="form-select" name="lokasi" id="lokasi">
                                        <option value="">Pilih Lokasi Kampus</option>
                                        @foreach ($locations as $location)
                                            <option value="{{ $location->kode }}">{{ $location->lokasi }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <label for="prodis" class="form-label">Prodi</label>
                                    <select class="form-select select2" name="prodis[]" id="prodis" multiple>
                                        @foreach ($prodis as $row)
                                            <option value="{{ $row->id }}">{{ $row->jenjang }} {{ $row->nm_lemb }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <label for="roles" class="form-label">Grup Pengguna</label>
                                    <select class="form-select select2" name="roles[]" id="roles" multiple>
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->name }}">{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control mb-2" name="username" id="username" required>
                                    <span class="text-info"><strong>Username</strong> digunakan untuk login Aplikasi, sekaligus digunakan sebagai default Password</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="block-content block-content-full text-end bg-body">
                        <button type="submit" class="btn btn-alt-primary">Submit</button>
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
        jQuery("#roles").select2({ dropdownParent: $('#mAdd'), width: '100%',  });
        jQuery("#prodis").select2({ dropdownParent: $('#mAdd'), width: '100%',  });

        jQuery("#mAdd").on('hidden.bs.modal', function(e) {
            jQuery(e.currentTarget).find("input,textarea,select,file").val('').closest(".form-group").removeClass("is-invalid");
            jQuery(e.currentTarget).find("select").trigger("change");
        }).on('shown.bs.modal', function(e) {
            jQuery(e.relatedTarget).one('focus', function (x) { jQuery(this).blur() });
            jQuery("#_token").val(GICILAB.csrfToken);
        });

        var btnAdd = Ladda.create(document.querySelector('#frmAdd button[type="submit"]'));
        jQuery("#frmAdd").ajaxForm({
            beforeSubmit: function (arr, $form, options) {},
            beforeSend: function () {
                btnAdd.start();
            },
            dataType: 'json',
            success: function (e) {
                if (e.meta.status == 'success') {
                    Swal.fire('Berhasil!', e.meta.message, 'success')
                        .then(function() {
                            dataTable.ajax.reload();
                            jQuery('#mAdd').modal('hide');
                        });
                } else {
                    Swal.fire('Error!', e.meta.message, 'error');
                }
            },
            complete: function (e) {
                btnAdd.stop();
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