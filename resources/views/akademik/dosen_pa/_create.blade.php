<x-app-modal id="mAdd" title="Daftar Dosen" modalSize="modal-lg">
    <div class="block-content">
        <div class="input-group mb-2">
            <input type="text" class="form-control" placeholder="Cari Dosen..." name="filter_dosen" id="filter_dosen" value="">
            <button type="button" id="btnFilterDosen" class="btn btn-secondary"><i class="fa fa-search me-2"></i>Cari</button>
        </div>
        <div class="table-responsive mb-3">
            <table class="table table-hover table-bordered table-sm w-100" id="dataTableDosen">
                <thead class="bg-light">
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">Nama Dosen</th>
                        <th class="text-center text-nowrap">Program Studi</th>
                        <th class="text-center">Daftarkan</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</x-app-modal>

@push('js_after')
    <script>
        let urlDataDosen = '{{ route('akademik.dosenpa.data.dosen') }}';
        let urlStore = '{{ route('akademik.dosenpa.store') }}';
        let dataProdis = {{ Js::from($prodis) }};
    </script>
    @vite(['resources/js/pages/akademik/dosen_pa/create.js'])
@endpush