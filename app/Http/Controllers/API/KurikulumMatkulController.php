<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\KurikulumService;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;

class KurikulumMatkulController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $request->validate([
            'kurikulum_id' => 'required'
        ]);

        $service = new KurikulumService();

        $datas = $service->getMataKuliah($request->kurikulum_id, '', 100, 0);

        return ResponseFormatter::success($datas, 'ok');
    }
}
