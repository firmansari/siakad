<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KehadiranController extends Controller
{
    public function index()
    {
        $mhs = Mahasiswa::where('user_id', auth()->user()->id)->first();

        if ($mhs == null) {
            return abort(404);
        }
        
        $mahasiswa = DB::select("SELECT * FROM v_mahasiswa WHERE id_pd = ? ", [
            $mhs->id_pd
        ]);

        $prodi = Prodi::where('id_sms', $mahasiswa[0]->id_sms)->first();

        return view('mhs.kehadiran.index', [
            'mahasiswa' => $mahasiswa[0],
            'prodi' => $prodi,
        ]);
    }
}
