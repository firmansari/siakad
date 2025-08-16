<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\SemesterResource;
use App\Models\Semester;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;

class SemesterController extends Controller
{
    public function index()
    {
        $semesterAktif = Semester::aktif()->first();

        $semesters = Semester::where('id_semester', '<=', $semesterAktif->id_semester)
            ->where('aktif', '1')
            ->orderBy('id_semester', 'desc')
            ->limit(1)->get();

        $data = SemesterResource::collection($semesters);

        return ResponseFormatter::success($data, 'ok');
    }
}
