<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessInsertUserMhs;
use App\Models\Lokasi;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\User;
use App\Services\MahasiswaService;
use Illuminate\Http\Request;
use App\Services\UserService;
use App\Services\PermissionService;
use App\Space\ResponseFormatter;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UserMhsController extends Controller
{
    public function __construct(private UserService $userService,
        private PermissionService $permissionService,
        private MahasiswaService $mhsService)
    {
    }

    public function index()
    {
        $currentUser = auth()->user();
        if ($currentUser->lokasi == 'Z') {
            $locations = Lokasi::orderBy('kode')->get();
        } else {
            $locations = Lokasi::where('kode', $currentUser->lokasi)->get();
        }

        // angkatan
        $angkatan = DB::select("SELECT distinct a.thn_angkatan
        FROM tb_mhs a
        INNER JOIN tbr_lokasi b ON a.kode_lokasi = b.kode
        ORDER BY a.thn_angkatan desc");

        // prodis
        $prodis = Prodi::with('jenjang')->gici()->where('id_jns_sms', 3)->where('soft_delete', 0)
            ->orderBy('id_jenj_didik')->get();

        return view('admin.user.mhs.index', [
            'locations' => $locations,
            'angkatan' => $angkatan,
            'prodis' => $prodis
        ]);
    }

    public function data(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $offset = $request->start;
            $limit = $request->length;

            $orderBy = '';
            $orderSort = 'asc';
            if ($request->order[0]) {
                $indexOrder = $request->order[0]['column'];
                if ($request->columns[$indexOrder]['orderable'] == 'true') {
                    $orderBy = $request->columns[$indexOrder]['data'];
                    $orderSort = $request->order[0]['dir'];
                }
            }

            $data = $this->userService->getMhs2($search, $limit, $offset, $orderBy, $orderSort);
            $permission = $this->permissionService->getPermission(auth()->user(), 'user');

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
                'permission' => $permission,
            ]);

        }
    }

    public function dataMhsAktif(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $offset = $request->start;
            $limit = $request->length;
            $angkatan = $request->angkatan;
            $prodi = $request->prodi;

            $indexOrder = $request->order[0]['column'];
            $orderBy = '';
            $orderSort = 'asc';
            if ($request->columns[$indexOrder]['orderable'] == 'true') {
                $orderBy = $request->columns[$indexOrder]['data'];
                $orderSort = $request->order[0]['dir'];
            }

            $filters = [
                'angkatan' => $angkatan,
                'prodi' => $prodi,
            ];

            $recordsTotal = 0;
            $recordsFiltered = 0;
            $items = new Collection();
            $permission = [];
            if ($request->has('angkatan')) {
                $data = $this->mhsService->getMhsActive($search, $limit, $offset, $orderBy, $orderSort, $filters);
                $permission = $this->permissionService->getPermission(auth()->user(), 'mahasiswa');

                $items = $data['items'];
                $recordsTotal = $data['recordsTotal'];
                $recordsFiltered = $data['recordsFiltered'];
            }


            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data' => $items,
                'permission' => $permission,
            ]);
        }
    }

    public function store(Request $request)
    {
        $this->validate($request, ['id' => 'required']);

        $mhs = Mahasiswa::where('id_pd', $request->id)->first();

        if ($mhs == null) {
            return ResponseFormatter::error(null, 'Mahasiswa tidak ditemukan');
        }

        $existUser = User::where('username', $mhs->nim)->first();
        if ($existUser) {
            return ResponseFormatter::error(null, 'Mahasiswa dengan nim '.$existUser->username. ' sudah aktif.');
        }

        $email = $mhs->nim.'@stiegici.ac.id';
        if ($mhs->email) {
            $email = $mhs->email;
        }

        $tgllahir = Carbon::parse($mhs->tgl_lahir)->format('Ymd');

        $password = bcrypt($tgllahir);

        $data = [
            'name' => $mhs->nm_mhs,
            'email' => $email,
            'username' => $mhs->nim,
            'password' => $password,
            'dob' => $mhs->tgl_lahir,
            'lokasi' => $mhs->kode_lokasi,
            'user_type' => 'student'
        ];

        try {
            DB::beginTransaction();

            $newUser = User::create($data);

            $mhs->update(['user_id' => $newUser->id]);

            DB::commit();

            return ResponseFormatter::success($newUser, 'Mahasiswa berhasil diaktifkan');
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseFormatter::error(null, $th->getMessage());
        }
    }

    public function storeBulk(Request $request)
    {
        $this->validate($request,
            ['angkatan' => 'required'],
            ['angkatan.required' => 'Silahkan pilih angkatan terlebih dahulu']
        );

        try {

            Mahasiswa::where('thn_angkatan', $request->angkatan)->chunkById(50, function ($listMhs) {
                foreach ($listMhs as $mhs) {
                    ProcessInsertUserMhs::dispatch($mhs->id_pd);
                }
            });

            return ResponseFormatter::success(null, 'Data berhasil diinsert');
        } catch (\Throwable $th) {
            return ResponseFormatter::error(null, $th->getMessage());
        }
    }
}
