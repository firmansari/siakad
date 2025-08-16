<?php

namespace App\Http\Controllers\Feeder;

use App\Http\Controllers\Controller;
use App\Services\FeederService;
use App\Services\PermissionService;
use Illuminate\Http\Request;

class LogImportController extends Controller
{
    public function __construct(private FeederService $feederService,
        private PermissionService $permissionService)
    {
    }

    public function index(Request $request)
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

            $data = $this->feederService->getLogImports($search, $limit, $offset, $orderBy, $orderSort);
            $permission = $this->permissionService->getPermission(auth()->user(), 'feeder_log_import');

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
                'permission' => $permission,
            ]);
        }

        return view('feeder.log_import.index');
    }
}
