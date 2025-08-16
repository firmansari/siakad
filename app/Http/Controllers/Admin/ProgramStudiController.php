<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PermissionService;
use Illuminate\Http\Request;
use App\Services\ProdiService;
use Illuminate\Support\Collection;

class ProgramStudiController extends Controller
{
    
    public function __construct(private PermissionService $permissionService,
        private ProdiService $prodiService)
    {
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search;
            $offset = $request->start;
            $limit = $request->length;

            $indexOrder = $request->order[0]['column'];
            $orderBy = '';
            $orderSort = 'asc';
            if ($request->columns[$indexOrder]['orderable'] == 'true') {
                $orderBy = $request->columns[$indexOrder]['data'];
                $orderSort = $request->order[0]['dir'];
            }

            $data = $this->prodiService->getPaged($search, $offset, $limit, $orderBy, $orderSort);
            $permission = $this->permissionService->getPermission(auth()->user(), 'prodi');
            
            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items'],
                'permission' => $permission,
            ]);
        }

        return view('admin.programstudi.index');
    }

    public function dataForSelect(Request $request)
    {
        $datas = $this->prodiService->getAll();
        $items = new Collection();
        foreach ($datas as $row) {
            $items->push([
                'id' => $row->id_sms,
                'text' => $row->jenjang->nm_jenj_didik .' '. $row->nm_lemb
            ]);
        }
        
        return response()->json($items);
    }
}
