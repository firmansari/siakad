<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LSTController extends Controller
{
    public function index()
    {
        return view('mhs.lst.index');
    }
}
