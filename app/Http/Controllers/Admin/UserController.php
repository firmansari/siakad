<?php

namespace App\Http\Controllers\Admin;

use App\Exports\UserAdminExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserAdminRequest;
use App\Http\Requests\UpdateUserAdminRequest;
use App\Models\Dosen;
use App\Models\Lokasi;
use App\Models\Prodi2;
use App\Models\User;
use App\Services\PermissionService;
use App\Services\UserService;
use App\Space\ResponseFormatter;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct(private UserService $userService,
        private PermissionService $permissionService)
    {
    }

    public function index(Request $request)
    {
        $roles = Role::all();
        $currentUser = auth()->user();

        if ($currentUser->lokasi == 'Z') {
            $locations = Lokasi::orderBy('kode')->get();
        } else {
            $locations = Lokasi::where('kode', $currentUser->lokasi)->get();
        }

        $prodis = Prodi2::all();

        return view('admin.user.index', [
            'roles' => $roles,
            'locations' => $locations,
            'prodis' => $prodis
        ]);
    }

    public function data(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $offset = $request->start;
            $limit = $request->length;
            $userType = $request->type ?? 'admin';

            $orderBy = '';
            $orderSort = 'asc';
            if ($request->order[0]) {
                $indexOrder = $request->order[0]['column'];
                if ($request->columns[$indexOrder]['orderable'] == 'true') {
                    $orderBy = $request->columns[$indexOrder]['data'];
                    $orderSort = $request->order[0]['dir'];
                }
            }

            $data = $this->userService->getUsers($search, $limit, $offset, $orderBy, $orderSort, [], $userType);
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
                    'banned_until' => $date->addDays(30), // TODO : dibuat config env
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
            case 'reset':
                $user->update([
                    'password' => bcrypt($user->username)
                ]);
                return ResponseFormatter::success(null, 'User berhasil direset');
                break;
            case 'reset-mhs':
                $user->update([
                    'password' => bcrypt($user->username)
                ]);
                return ResponseFormatter::success(null, 'User Mahasiswa berhasil direset');
                break;
            case 'reset-teacher':
                $dosen = Dosen::where('user_id', $user->id)->first();

                $password = Hash::make($dosen->nidn);
                $tglLahir = null;
                if ($dosen->tgl_lahir) {
                    $tglLahir = Carbon::parse($dosen->tgl_lahir)->format('Y-m-d');
                    $password = Hash::make($tglLahir);
                }

                $user->update([
                    'password' => $password,
                    'dob' => $tglLahir,
                ]);

                return ResponseFormatter::success(null, 'Password user berhasil di reset');
                break;
            default:
                return ResponseFormatter::error(null, 'Tipe tidak valid');
                break;
        }
    }

    public function indexMahasiswa(Request $request)
    {
        return view('admin.user.indexMahasiswa');
    }

    public function indexDosen(Request $request)
    {
        return view('admin.user.dosen.index');
    }

    public function store(StoreUserAdminRequest $request)
    {

        $data = $request->getData();

        try {
            DB::beginTransaction();

            $user = User::create($data);
            $user->syncRoles($request->roles);
            $user->prodis()->sync($request->prodis);

            DB::commit();
            
            return ResponseFormatter::success($user, 'Data berhasil ditambahkan');
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseFormatter::error(null, $th->getMessage());
        }

    }

    public function update(UpdateUserAdminRequest $request, User $user)
    {
        $data = $request->getData();

        try {
            DB::beginTransaction();
            
            $user->update($data);
            $user->syncRoles($request->roles);
            $user->prodis()->sync($request->prodis);

            DB::commit();
            
            return ResponseFormatter::success(null, 'Data berhasil diubah');
        } catch (\Throwable $th) {
            DB::rollBack();

            return ResponseFormatter::error(null, $th->getMessage());
        }

    }

    public function print(Request $request, $title, UserService $userService)
    {
        $search = $request->search;

        $data = $userService->getUsers($search, 1000, 0);

        $users = $data['items'];
        $columns = json_decode($request->columns_str);
        $items = $this->dataPrint($users, $columns);

        $pdf = Pdf::loadView('admin.user.print', [
            'columns' => $columns,
            'items' => $items,
            'title' => $request->title,
        ]);

        return $pdf->stream();
    }

    public function download(Request $request, $title, UserService $userService)
    {
        $search = $request->search;
        $data = $userService->getUsers($search, $request->length, $request->start);

        $users = $data['items'];
        $columns = json_decode($request->columns_str);
        $items = $this->dataPrint($users, $columns);

        return Excel::download(new UserAdminExport($columns, $items, $request->title), $title);
    }

    private function dataPrint($data, $kolom)
    {
        $items = new Collection();

        foreach($data as $index => $user) {
            $itemRow = [
                'no' => $index + 1
            ];

            foreach($kolom as $kol) {
                $kolom_nm = $kol->field;
                if ($kolom_nm == 'username') {
                    $data = array_merge($itemRow, [
                        "username" => $user['username']
                    ]);
                    $itemRow = $data;
                }
                if ($kolom_nm == 'name') {
                    $data = array_merge($itemRow, [
                        "name" => $user['name']
                    ]);
                    $itemRow = $data;
                }
                if ($kolom_nm == 'email') {
                    $data = array_merge($itemRow, [
                        "email" => $user['email']
                    ]);
                    $itemRow = $data;
                }
                if ($kolom_nm == 'status') {
                    $data = array_merge($itemRow, [
                        "status" => $user['is_active'] == 0 ? 'Non Aktif' : 'Aktif'
                    ]);
                    $itemRow = $data;
                }
                if ($kolom_nm == 'roles') {
                    $roles = $user['roles'];
                    $data = array_merge($itemRow, [
                        "roles" => $roles[0]
                    ]);
                    $itemRow = $data;
                }
                if ($kolom_nm == 'lokasi_text') {
                    $data = array_merge($itemRow, [
                        "lokasi_text" => $user['lokasi_text']
                    ]);
                    $itemRow = $data;
                }
            }

            $items->push($itemRow);
        }

        return $items;
    }
}
