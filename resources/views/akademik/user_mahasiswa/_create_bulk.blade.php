<x-app-modal id="mAddPerAngkatan" title="Aktifkan Mahasiswa Per Angkatan">
    <form id="frmUpdateBulk" action="{{ route('akademik.userMhs.storeBulk') }}" method="POST">
        @csrf
        <div class="block-content">
            <div class="mb-4">
                <select class="form-select" name="angkatan" id="filter-angkatan">
                    <option value="">Pilih Angkatan</option>
                    @foreach ($angkatan as $row)
                        <option value="{{ $row->thn_angkatan }}">{{ $row->thn_angkatan }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="block-content block-content-full text-end bg-body">
            <button type="submit" class="btn btn-alt-primary">Aktifkan</button>
            <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
    </form>
</x-app-modal>

@push('js_after')
<script>
    jQuery(function() {
        var btnSubmit = Ladda.create(document.querySelector('#frmUpdateBulk button[type="submit"]'));
        jQuery("#frmUpdateBulk").ajaxForm({
            beforeSubmit: function (arr, $form, options) {},
            beforeSend: function () {
                btnSubmit.start();
            },
            dataType: 'json',
            success: function (e) {
                if (e.meta.status == 'success') {
                    Swal.fire('Berhasil', e.meta.message, 'success').then(function() {
                        jQuery("#mAddPerAngkatan").modal('hide');
                    });
                } else {
                    Swal.fire('Error!', e.meta.message, 'error');
                }
            },
            complete: function () {
                btnSubmit.stop();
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