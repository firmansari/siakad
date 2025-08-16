<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    public function dataTAAktif()
    {
        $item = TahunAjaran::aktif()->first();

        $data = [
            'name' => $item->nm_thn_ajaran,
            'year' => $item->id_thn_ajaran
        ];

        return ResponseFormatter::success($data, 'Data berhasil diload');
    }
}
