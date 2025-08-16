<x-app-modal id="mAdd" title="Tambah Mata Kuliah Bersyarat">
    <form id="frmAdd" action="" method="POST">
        <input type="hidden" name="_token" id="_token" value="">
        <input type="hidden" name="_method" id="_method" value="POST">
        <div class="block-content">
            <div class="mb-4">
                <label for="id_tahun" class="form-label">Tahun Angkatan</label>
                <select class="form-select" name="id_tahun" id="id_tahun">
                    <option value="">Pilih Tahun Angkatan</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="id_sms" class="form-label">Program Studi</label>
                <select class="form-select" name="id_tahun" id="id_tahun">
                    <option value="">Pilih Program Studi</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="id_mk" class="form-label">Mata Kuliah</label>
                <select class="form-select" name="id_mk" id="id_mk">
                    <option value="">Pilih Mata Kuliah</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="id_mk" class="form-label">Jenis Prasyarat</label>
                
            </div>
            <div class="mb-4">
                <label for="id_mk" class="form-label">SKS Prasyarat</label>
                
            </div>
            <div class="mb-4">
                <label for="id_mk" class="form-label">Mata Kuliah Prasyarat</label>
                
            </div>
        </div>
        <div class="block-content block-content-full text-end bg-body">
            <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-alt-primary">Submit</button>
        </div>
    </form>
</x-app-modal>