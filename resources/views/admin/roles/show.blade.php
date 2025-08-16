@extends('layouts.backend')

@section('title', 'Detail Grup Pengguna')

@section('css')
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
@endsection

@section('content')
    <x-title type="admin" title="Detail">
        <li class="breadcrumb-item"><a href="{{ route('admin.roles.index') }}">Grup Pengguna</a></li>
    </x-title>
    <div class="content pt-3">
        <form id="frmUpdate" action="{{ route('admin.roles.update.permission', $item->id) }}" method="POST">
            @csrf
            @method('put')
            <div class="block block-rounded" id="block-detail">
                <div class="block-header block-header-default">
                    <h3 class="block-title">Nama Grup : {{ $item->name }}</h3>
                    <div class="block-options">
                        <button type="submit" class="btn btn-primary">
                            Update
                        </button>
                    </div>
                </div>
                <div class="block-content">
                    <h4 class="content-heading mb-2">
                        Hak Akses
                        <button type="button" class="btn btn-sm btn-outline-primary float-end me-2" id="btnUncheckAll">None</button>
                        <button type="button" class="btn btn-sm btn-outline-primary float-end me-2" id="btnCheckAll">Select All</button>
                    </h4>
                    <div class="row row-cols-4">
                        @foreach ($group_permissions as $rowGroup)
                        <div class="col">
                            <div class="mb-4 pe-4">
                                <label class="form-label border-bottom mb-2">{{ $rowGroup['name'] }}</label>
                                <div class="space-y-2">
                                    @foreach ($rowGroup['items'] as $itemPermission)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="{{ $itemPermission->name }}" id="permission_{{ $itemPermission->id }}" 
                                            name="permission[]" {{ in_array($itemPermission->name, $myPermissions) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="permission_{{ $itemPermission->id }}">
                                            {{ __('permission.'.$itemPermission->name) }} <br/>
                                            <span class="fs-sm text-black-25">{{ $itemPermission->name }}</span>
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('js')
    <script src="{{ asset('js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
    <script>
        jQuery(function() {
            jQuery("#btnCheckAll").click(function() {
                jQuery("input:checkbox").prop('checked', true);
            });

            jQuery("#btnUncheckAll").click(function() {
                jQuery("input:checkbox").prop('checked', false);
            });

            jQuery("#frmUpdate").ajaxForm({
                beforeSubmit: function(arr, $form, options){},
                beforeSend: function() {
                    Dashmix.block('state_loading', '#block-detail');
                },
                dataType: "json",
                success: function(e){
                    if (e.meta.status == 'success') {
                        Swal.fire('Success', e.meta.message, 'success')
                            .then(function () {
                                window.location.reload();
                            });
                    } else {
                        Swal.fire('Error!', e.meta.message, 'error');
                    }
                },
                complete: function(e) {
                    Dashmix.block('state_normal', '#block-detail');
                },
                error: function (err) {
                    if(err.status == 422) {
                        let msgError = '';
                        jQuery.each(err.responseJSON.errors, function(i, error){
                            msgError += `${error[0]}<br>`;
                        });

                        if(msgError == ''){
                            Swal.fire('Error!', 'Trouble Connection.', 'error');
                        } else {
                            Swal.fire('Error!', msgError, 'error');
                        }                    
                    } else {
                        Swal.fire('Error!', err.responseJSON, 'error');
                    }
                }
            });
        });

        var removePermission = (e) => {
            var data = jQuery(e).data();

            var name = data.name;

            jQuery.ajax({
                url: `{{ route('admin.roles.delete.permission', $item->id) }}`,
                type: 'post',
                data: {
                    _token: GICILAB.csrfToken,
                    _method: 'DELETE',
                    name: name
                },
                dataType: 'json',
                success: function (res) {
                    if (res.meta.status == 'success') {
                        Swal.fire('Berhasil', res.meta.message, 'success')
                            .then(function() {
                                window.location.reload();
                            });
                    } else {
                        Swal.fire('Error!', res.meta.message, 'error');
                    }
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
        }
    </script>
@endsection