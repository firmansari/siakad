<?php

namespace App\Http\Controllers\Akademik;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessInsertUserMhs;
use App\Models\Lokasi;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\Prodi2;
use App\Models\User;
use App\Services\MahasiswaService;
use App\Services\PermissionService;
use App\Services\UserService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;

class UserMahasiswaController extends Controller
{
    public function __construct(private UserService $userService,
        private PermissionService $permissionService,
        private MahasiswaService $mahasiswaService,
        private MahasiswaService $mhsService)
    {

    }

    public function index()
    {
        $currentUser = auth()->user();

        if ($currentUser->lokasi == 'Z') {
            $listLokasi = Lokasi::orderBy('kode')->get();
        } else {
            $listLokasi = Lokasi::where('kode', $currentUser->lokasi)->get();
        }

        // angkatan
        $angkatan = DB::select("SELECT distinct a.thn_angkatan
        FROM tb_mhs a
        INNER JOIN tbr_lokasi b ON a.kode_lokasi = b.kode
        ORDER BY a.thn_angkatan desc");

        // prodis
        $prodis = $currentUser->prodis()->get();

        if (count($prodis) == 0) {
            $prodis = Prodi2::all();
        }

        return view('akademik.user_mahasiswa.index', [
            'listLokasi' => $listLokasi,
            'angkatan' => $angkatan,
            'prodis' => $prodis
        ]);
    }

    public function data(Request $request)
    {
        $currentUser = auth()->user();

        if ($currentUser->lokasi == 'Z') {
            $listLokasi = Lokasi::orderBy('kode')->get();
        } else {
            $listLokasi = Lokasi::where('kode', $currentUser->lokasi)->get();
        }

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

            $prodis = $currentUser->prodis()->get();
            $arrProdis = new Collection();
            foreach ($prodis as $row) {
                $arrProdis->push((int)$row->kode_prodi);
            }

            $prodi = implode(",", $arrProdis->toArray());

            $filters = [
                'lokasi' => $currentUser->lokasi != 'Z' ? $currentUser->lokasi : '',
                'prodi' => $prodi,
                'angkatan' => $request->angkatan
            ];

            $data = $this->userService->getMhs2($search, $limit, $offset, $orderBy, $orderSort, $filters);
            $permission = $this->permissionService->getPermission(auth()->user(), 'user_mhs');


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
            $lokasi = $request->lokasi ?? '';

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
                'lokasi' => $lokasi,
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
            $currentUser = auth()->user();
            if ($currentUser->lokasi == 'Z') {
                $listLokasi = Lokasi::orderBy('kode')->get();
            } else {
                $listLokasi = Lokasi::where('kode', $currentUser->lokasi)->get();
            }

            $filterLokasi = new Collection();
            foreach ($listLokasi as $lokasi) {
                $filterLokasi->push($lokasi->kode);
            }

            Mahasiswa::whereIn('kode_lokasi', $filterLokasi)->where('thn_angkatan', $request->angkatan)->chunkById(50, function ($listMhs) {
                foreach ($listMhs as $mhs) {
                    // ProcessInsertUserMhs::dispatch($mhs->id_pd);
                    $mhs = Mahasiswa::where('id_pd', $mhs->id_pd)->first();
                    $nim = Str::of($mhs->nim)->trim();

                    $email = $mhs->nim.'@stiegici.ac.id';
                    if ($mhs->email) {
                        $email = $mhs->email;
                    }

                    $userHasEmail = User::where('email', $email)->first();

                    if (!$userHasEmail) {
                            $existUser = User::where('username', $nim)->first();
                            if (!$existUser) {
                                
        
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
                
                                $newUser = User::create($data);
                
                                $mhs->update(['user_id' => $newUser->id]);
                            }
                    }

                }
            });

            return ResponseFormatter::success(null, 'Data berhasil diinsert');
        } catch (\Throwable $th) {
            return ResponseFormatter::error(null, $th->getMessage());
        }
    }

    public function updateCommand(Request $request, $id)
    {
        $user = User::find($id);
        if ($user == null) {
            return ResponseFormatter::error(null, 'Data tidak tersedia');
        }

        switch ($request->type) {
            case 'remove':
                try {
                    User::find($id)->forceDelete();
                    return ResponseFormatter::success(null, 'Data berhasil dihapus permanent');
                } catch (QueryException $th) {
                    User::find($id)->delete();
                    return ResponseFormatter::success(null, 'Data berhasil dihapus');
                }
                break;
            case 'block':
                $date = Carbon::now();
                $user->update([
                    'is_active' => 0,
                    'banned_until' => $date->addDays(1461), // TODO : dibuat config env
                ]);
                return ResponseFormatter::success(null, 'User berhasil diblock');
                break;
            case 'unblock':
                $user->update([
                    'is_active' => 1,
                    'banned_until' => null
                ]);
                return ResponseFormatter::success(null, 'User berhasil di unblock');
                break;
            case 'reset-mhs':
                $tgllahir = Carbon::parse($user->dob)->format('Ymd');

                $password = bcrypt($tgllahir);

                $user->update([
                    'password' => $password
                ]);
                return ResponseFormatter::success(null, 'User Mahasiswa berhasil direset');
            default:
                return ResponseFormatter::error(null, 'Tipe tidak valid');
                break;
        }
    }
}
