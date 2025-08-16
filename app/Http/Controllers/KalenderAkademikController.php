<?php

namespace App\Http\Controllers;

use App\Models\Kalender;
use Illuminate\Http\Request;

class KalenderAkademikController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {

        }

        $items = Kalender::where('thn_ajar', '>=', date('Y'))->orderBy('start')->get();

        return view('mhs.kalender.index', [
            'items' => $items
        ]);
    }
}
