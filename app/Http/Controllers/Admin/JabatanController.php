<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\KaryawanService;
use Illuminate\Http\Request;

class JabatanController extends Controller
{
    public function index(Request $request, KaryawanService $karyawanService)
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

            $data = $karyawanService->getJabatanPerPage($search, $limit, $offset, $orderBy, $orderSort);

            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => $data['recordsTotal'],
                'recordsFiltered' => $data['recordsFiltered'],
                'data' => $data['items']
            ]);
        }
        
        return view('admin.jabatan.index');
    }
}
