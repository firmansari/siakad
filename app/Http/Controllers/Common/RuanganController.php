<?php

namespace App\Http\Controllers\Common;

use App\Http\Controllers\Controller;
use App\Models\Ruangan;
use Illuminate\Http\Request;

class RuanganController extends Controller
{
    public function data(Request $request)
    {
        if ($request->ajax()) {
            $lokasi = $request->lokasi;
            $search = $request->search;

            if ($lokasi) {
                $ruangans = Ruangan::query();
    
                if ($lokasi) {
                    $ruangans = $ruangans->where('kode_lokasi', $lokasi);
                }
    
                if ($search) {
                    $ruangans = $ruangans->where('keterangan', 'like', '%'.$search.'%');
                }
    
                $ruangans = $ruangans->get();
    
                return response()->json($ruangans);
            }

            return response()->json([]);
        }
    }
}
