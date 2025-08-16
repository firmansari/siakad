<div class="modal" id="mProfile" tabindex="-1" role="dialog" aria-labelledby="mProfile" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Profile</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="block-content text-center">
                    @auth
                    <img class="img-avatar img-avatar128" src="{{ asset('media/avatars/avatar0.jpg') }}" alt="">
                    <h3>{{ auth()->user()->name }} <small>({{ auth()->user()->username }})</small></h3>
                    {{ auth()->user()->email }} <hr />
                    <div class="text-start mb-3">
                        <span class="badge bg-secondary me-1 my-2 py-2 px-2">Lokasi Kampus</span>
                        <span class="badge bg-danger me-1 mt-1 py-2 px-2">{{ auth()->user()->lokasi_cabang->lokasi }}</span>
                        <br/>
                        <span class="badge bg-secondary me-1 my-2 py-2 px-2">Prodi</span>
                        @foreach (auth()->user()->prodis as $prodi)
                            <span class="badge bg-danger me-1 mt-1 py-2 px-2">{{ $prodi->jenjang }} {{ $prodi->nm_lemb }}</span>
                        @endforeach
                        <br/>
                        <span class="badge bg-secondary me-1 my-2 py-2 px-2">Grup Pengguna</span>
                        @foreach (auth()->user()->roles as $role)
                            <span class="badge bg-danger me-1 mt-1 py-2 px-2">{{ $role->name }}</span>
                        @endforeach
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>