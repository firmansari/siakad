<div class="modal" id="mInfo" role="dialog" aria-labelledby="mMhsLulusAdd" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Detail Mahasiswa Lulus</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="block-content">
                    <div class="mb-4">
                        <label class="form-label d-block">NIM</label>
                        <span id="span_nim" class="text-grey">-</span>
                    </div>
                    <div class="mb-4">
                        <label class="form-label d-block">Nama Mahasiswa</label>
                        <span id="span_nama" class="text-grey">-</span>
                    </div>
                    <div class="mb-4">
                        <label class="form-label d-block">Status</label>
                        <span id="span_status" class="text-grey">-</span>
                    </div>
                    <div class="mb-4">
                        <label class="form-label d-block">Tanggal Keluar</label>
                        <span id="span_tgl_keluar" class="text-grey">-</span>
                    </div>
                    <div class="mb-4">
                        <label class="form-label d-block">Periode Keluar</label>
                        <span id="span_periode_keluar" class="text-grey">-</span>
                    </div>
                    <div class="mb-4">
                        <label class="form-label d-block">Nomor SK</label>
                        <span id="span_sk_yudisium" class="text-grey">-</span>
                    </div>
                    <div class="mb-4">
                        <label class="form-label d-block">Tanggal SK</label>
                        <span id="span_tgl_sk_yudisium" class="text-grey">-</span>
                    </div>
                    <div class="mb-4">
                        <label class="form-label d-block">IPK</label>
                        <span id="span_ipk" class="text-grey">-</span>
                    </div>
                    <div class="mb-4">
                        <label class="form-label d-block">No Seri Ijasah</label>
                        <span id="span_no_seri_ijasah" class="text-grey">-</span>
                    </div>
                </div>
                <div class="block-content block-content-full text-end bg-body">
                    <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('js_after')
@endpush