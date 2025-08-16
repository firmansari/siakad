<x-app-modal id="mAddClient" title="Tambah Client Baru">
    <form id="frmAdd" action="" method="POST">
        <input type="hidden" name="_token" id="_token" value="">
        <input type="hidden" name="_method" id="_method" value="POST">
        <div class="block-content">
            <div class="mb-4">
                <label for="name" class="form-label">Nama Klien <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="name" id="name" required />
            </div>
        </div>
        <div class="block-content block-content-full text-end bg-body">
            <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-alt-primary">Submit</button>
        </div>
    </form>
</x-app-modal>

@push('js_after')
<script>
    
</script>
@endpush