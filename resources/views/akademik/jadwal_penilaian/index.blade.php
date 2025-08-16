@extends('layouts.akademik')

@section('title', 'Set Jadwal Penilaian')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/flatpickr/flatpickr.min.css') }}">
@endsection

@section('content')
    <x-title type="akademik" title="Set Jadwal Penilaian" />
    <div class="content">
        <div class="block block-rounded block-mode-loading-refresh" id="block-update">
            <div class="block-content">
                <div class="row">
                    <div class="col-sm-10 col-md-6">
                        <div class="mb-4">
                            <label for="tgl_mulai" class="form-label">Tanggal Mulai Input Nilai</label>
                            <p>{{ $semester->tgl_mulai_nilai ? $semester->tgl_mulai_nilai->format('d-M-Y') : '-' }}</p>
                        </div>
                        <div class="mb-4">
                            <label for="tgl_selesai" class="form-label">Tanggal Selesai Input Nilai</label>
                            <p>{{ $semester->tgl_selesai_nilai ? $semester->tgl_selesai_nilai->format('d-M-Y') : '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ asset('js/plugins/flatpickr/flatpickr.min.js') }}"></script>
    <script>
        jQuery(function() {
            Dashmix.helpersOnLoad('js-flatpickr');
            jQuery(".tgl").flatpickr({
                dateFormat: 'd-m-Y'
            });
            
            jQuery("#frmUpdate").ajaxForm({
                beforeSubmit: function (arr, $form, options) {},
                beforeSend: function () {
                    Dashmix.block('state_loading', '#block-update');
                },
                dataType: 'json',
                success: function (e) {
                    if (e.meta.status == 'success') {
                        Swal.fire('Berhasil!', e.meta.message, 'success')
                            .then(function() {
                                window.location.reload()
                            });
                    } else {
                        Swal.fire('Error!', e.meta.message, 'error');
                    }
                },
                complete: function() {
                    Dashmix.block('state_normal', '#block-update');
                },
                error: function (err) {
                    if (err.status == 422) {
                        console.log(err.responseJSON);
                        let msg = '';
                        jQuery.each(err.responseJSON.errors, function (error) {
                            msg += `${error[0]} <br/>`;
                        });
                        if (msg == '') {
                            Swal.fire('Error!', 'Trouble Connection', 'error');
                        } else {
                            Swal.fire('Error', msg, 'error');
                        }
                    } else {
                        Swal.fire('Error!', err.responseJSON.message, 'error');
                    }
                    Dashmix.block('state_normal', '#block-update');
                }
            });
        });
    </script>
@endsection