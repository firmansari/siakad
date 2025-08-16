<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PermissionService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function __construct(private PermissionService $permissionService)
    {
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $offset = $request->start;
            $limit = $request->length;

            $roles = Role::query();
            $totalRecords = $roles->count('id');
            if ($search) {
                $roles = $roles->where('name', 'LIKE', '%'.$search.'%');
            }
            $filteredCount = $roles->count('id');

            //order
            $indexOrder = $request->order[0]['column'];
            if ($request->columns[$indexOrder]['orderable'] == 'true') {
                $orderBy = $request->columns[$indexOrder]['data'];
                $orderSort = $request->order[0]['dir'];

                $roles = $roles->orderBy($orderBy, $orderSort);
            }

            $roles = $roles->offset($offset)->limit($limit)->get();
            
            $items = new Collection();
            foreach ($roles as $role) {
                $isAdmin = false;
                if ($role->name == 'Administrator') {
                    $isAdmin = true;
                }

                $items->push([
                    'id' => $role->id,
                    'DT_RowId' => 'row_'.$role->id,
                    'rowId' => 'row_'.$role->id,
                    'name' => $role->name,
                    'total_user' => $role->users()->count(),
                    'is_admin' => $isAdmin,
                    'created_at' => $role->created_at->translatedFormat('d-M-Y H:i'),
                    'updated_at' => $role->updated_at ? $role->updated_at->translatedFormat('d-M-Y H:i') : '',
                ]);
            }

            $permission = $this->permissionService->getPermission(auth()->user(), 'role');

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $filteredCount,
                'data' => $items,
                'permission' => $permission,
            ]);
        }

        return view('admin.roles.index');
    }

    public function dataPermission(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $roleName = $request->role;
            
            $role = Role::where('name', $roleName)->first();

            $myPermissions = $role->permissions->pluck('name');

            $permissions = Permission::query();
            $permissions = $permissions->whereNotIn('name', $myPermissions);

            $totalRecords = $permissions->count('id');
            
            if ($search) {
                $permissions = $permissions->where('name', 'like', '%'.$search.'%');
            }

            $filteredCount = $permissions->count('id');

            $permissions = $permissions->orderBy('name')->get();

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $filteredCount,
                'data' => $permissions,
            ]);
        }
    }

    public function store(Request $request)
    {
        $this->validate($request, ['name' => 'required']);

        $existRole = Role::where('name', $request->name)->first();

        if ($existRole) {
            return ResponseFormatter::error(null, 'Nama Grup Pengguna sudah tersedia.');
        }

        $role = Role::create(['name' => $request->name]);

        return ResponseFormatter::success($role, 'Data berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, ['name' => 'required']);

        $role = Role::findOrFail($id);
        $role->update(['name' => $request->name]);

        return ResponseFormatter::success($role, 'Data berhasil diupdate');
    }

    public function updatePermission(Request $request, $id)
    {
        $this->validate($request, ['permission' => 'array']);

        // $permissions = array_diff($request->permission, ['rumga.driver', 'rumga.messanger']);
        $permissions = $request->permission;

        $role = Role::findOrFail($id);
        $role->syncPermissions($permissions);
        //$role->givePermissionTo($permissions);

        return ResponseFormatter::success(null, 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $role = Role::find($id);
        if ($role === null) {
            return ResponseFormatter::error(null, 'Data tidak ditemukan');
        }

        $role->delete();

        return ResponseFormatter::success(null, 'Data berhasil dihapus');
    }

    public function destroyPermission(Request $request, $id)
    {
        $this->validate($request, ['name' => 'required']);

        $role = Role::findById($id);
        $role->revokePermissionTo($request->name);

        return ResponseFormatter::success(null, 'Permission berhasil dihapus');
    }

    public function show($id)
    {
        $role = Role::findOrFail($id);

        $myPermissions = $role->permissions->pluck('name');

        $groupPermissions = $this->permissionService->getPermssionByGroup();

        return view('admin.roles.show', [
            'item' => $role,
            'myPermissions' => $myPermissions->toArray(),
            'group_permissions' => $groupPermissions,
        ]);
    }
}
