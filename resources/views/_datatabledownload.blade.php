<div class="modal" id="downloadModal" tabindex="-1" role="dialog" aria-labelledby="downloadModal" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-content">
                    <h5><i class="fa fa-download me-2"></i>Download</h5>

                    <div class="mb-4">
                        <label for="inputDownloadStart" class="form-label fw-bold">Baris</label>
                        <div class="input-group">
                            <input type="number" min="1" class="form-control text-center" id="inputDownloadStart" placeholder=".....">
                            <span class="input-group-text">s.d</span>
                            <input type="number" min="1000" class="form-control text-center" id="inputDownloadFinish" placeholder=".....">
                        </div>
                        <small class="text-primary">Max 1000 baris</small>
                    </div>
                </div>
                <div class="block-content block-content-full text-end bg-body">
                    <button class="btn btn-outline-secondary btn-sm btn-noborder mr-3" type="button" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-success btn-sm" type="button" id="btnDoDownload">Jalankan</button>
                </div>
            </div>
        </div>
    </div>
</div>