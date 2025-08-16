<div class="modal" id="mInfo" tabindex="-1" role="dialog" aria-labelledby="mInfo" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Info User</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="block-content">
                    <div class="row">
                        <div class="col-lg-4">
                            <img src="{{ asset('media/avatars/avatar0.jpg') }}" width="100%" class="cap_foto mb-3">
                            <div><small>Terdaftar <span class="text-black cap_created_at modal_label fw-bold"></span></small></div>
                            <div><small>Perubahan <span class="text-black cap_updated_at modal_label fw-bold"></span></small></div>
                        </div>
                        <div class="col-lg-8">
                            <div class="row">
                                <div class="col-lg-8 col-md-7">
                                    <div class="mb-4">
                                        <label for="" class="form-label d-block text-muted">Nama Lengkap</label>
                                        <span class="text-black fs-5 modal_label cap_name">-</span>
                                    </div>
                                    <div class="mb-4">
                                        <label for="" class="form-label d-block text-muted">Email</label>
                                        <span class="text-black fs-5 modal_label cap_email">-</span>
                                    </div>
                                    <div class="mb-4">
                                        <label for="" class="form-label d-block text-muted">Lokasi Kampus</label>
                                        <span class="text-black fs-5 modal_label cap_lokasi">-</span>
                                    </div>
                                    <div class="mb-4">
                                        <label for="" class="form-label d-block text-muted">Prodi</label>
                                        <span class="text-black fs-5 modal_label cap_prodis">-</span>
                                    </div>
                                    <div class="mb-4">
                                        <label for="" class="form-label d-block text-muted">Grup Pengguna</label>
                                        <span class="text-black fs-5 modal_label cap_roles">-</span>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-5">
                                    <div class="mb-4">
                                        <label for="" class="form-label d-block text-muted">Username</label>
                                        <span class="text-black fs-5 modal_label cap_username">-</span>
                                    </div>
                                    <div class="mb-4">
                                        <label for="" class="form-label d-block text-muted">Tanggal Lahir</label>
                                        <span class="text-black fs-5 modal_label cap_dob">-</span>
                                    </div>
                                    <div class="mb-4">
                                        <label for="" class="form-label d-block text-muted">Status</label>
                                        <span class="text-black fs-5 modal_label cap_status">-</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="text-end py-3">
                                <button data-bs-toggle="tooltip" onclick="userEdit(this)" data-placement="bottom" title="" class="btn btn-alt-info btn-lg mr-1 btnUbah js-bs-tooltip-enabled" data-bs-title="Ubah"><i class="fa fa-pencil-alt"></i></button>
                                <button data-bs-toggle="tooltip" onclick="userAction(this)" data-btnstyle="btn-alt-warning" data-placement="bottom" title="" class="btn btn-alt-warning btn-lg mr-1 btnBlock js-bs-tooltip-enabled" data-bs-title="Block/Unblock"><i class="fa fa-ban"></i></button>
                                <button data-bs-toggle="tooltip" onclick="userAction(this)" data-btnstyle="btn-alt-danger" data-placement="bottom" title="" class="btn btn-alt-danger btn-lg mr-1 btnRemove js-bs-tooltip-enabled" data-bs-title="Hapus"><i class="fa fa-trash"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>