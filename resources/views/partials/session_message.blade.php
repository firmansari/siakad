<script src="{{ asset('js/plugins/sweetalert2/sweetalert2.all.min.js') }}"></script>
<script>
    @if(Session::has('message'))
    var type = "{{ Session::get('alert-type', 'info') }}";
    switch (type) {
        case 'info':
            Swal.fire({ position: 'top-end', icon: 'info', title: '{{ Session::get('message') }}', showConfirmButton: false, timer: 1500 })
            break;
        case 'success':
            Swal.fire({ position: 'top-end', icon: 'success', title: '{{ Session::get('message') }}', showConfirmButton: false, timer: 1500 })
            break;
        case 'error':
            Swal.fire('Error', "{{ Session::get('message') }}", 'error');
            break;

    }
    @endif
</script>