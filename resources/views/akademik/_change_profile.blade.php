<x-app-modal id="mChangeProfile" title="Ubah Profile Saya">
    <form id="frmChangeProfile" action="{{ route('akademik.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="block-content">
            <div class="mb-4">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" name="name" id="name" value="{{ auth()->user()->name }}">
            </div>
            <div class="mb-4">
                <label for="avatar" class="form-label">Foto Profile</label>
                <input type="file" class="form-control" name="avatar" id="avatar" >
                <span class="form-text">Silahkan upload gambar jika ingin merubah.</span>
            </div>
        </div>
        <div class="block-content block-content-full text-end bg-body">
            <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-alt-primary">Update</button>
        </div>
    </form>
</x-app-modal>

@push('js_after')
    <script>
        jQuery(function() {
            var btnSubmitChangeProfile = Ladda.create(document.querySelector('#frmChangeProfile button[type="submit"]'));
            jQuery("#frmChangeProfile").ajaxForm({
                beforeSubmit: function (arr, $form, options) {},
                beforeSend: function () {
                    btnSubmitChangeProfile.start();
                },
                dataType: 'json',
                success: function (e) {
                    if (e.meta.status == 'success') {
                        Swal.fire('Berhasil!', e.meta.message, 'success')
                            .then(function() {
                                jQuery('#mChangeProfile').modal('hide');
                                window.location.reload();
                            });
                    } else {
                        Swal.fire('Error!', e.meta.message, 'error');
                    }
                },
                complete: function (e) {
                    btnSubmitChangeProfile.stop();
                },
                error: function (err) {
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