<?php

namespace App\Http\Controllers\Common;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;

class SemesterAktifController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $item = Semester::aktif()->first();

        $data = [
            'id' => $item->id_semester,
            'name' => $item->nm_smt
        ];

        return ResponseFormatter::success($data, 'Success');
    }
}
