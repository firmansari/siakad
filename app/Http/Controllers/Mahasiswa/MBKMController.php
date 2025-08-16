<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MBKMController extends Controller
{
    public function index()
    {
        return view('mhs.mbkm.index');
    }
}
