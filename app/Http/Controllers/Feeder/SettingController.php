<?php

namespace App\Http\Controllers\Feeder;

use App\Http\Controllers\Controller;
use App\Http\Requests\FeederSetting\UpdateRequest;
use App\Models\FeederSetting;
use App\Space\ResponseFormatter;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    public function index()
    {
        $setting = FeederSetting::find(1);

        return view('admin.feeder_setting.index', [
            'setting' => $setting
        ]);
    }

    public function update(UpdateRequest $request)
    {
        $validatedData = $request->getData();
        $urlLive = $validatedData['url_live'];

        try {
            $getToken = Http::post($urlLive, [
                'act' => 'GetToken',
                'username' => $validatedData['username'],
                'password' => $request->password
            ]);

            $responseGetToken = $getToken->json();

            if ($responseGetToken['error_code'] == 0) {
                FeederSetting::updateOrCreate(
                    ['id' => 1],
                    $validatedData
                );

                $getProfilPT = Http::post($urlLive, [
                    'act' => 'GetProfilPT',
                    'token' => $responseGetToken['data']['token']
                ]);

                $responseGetProfilPT = $getProfilPT->json();

                return ResponseFormatter::success(null, 'Berhasil terhubung dengan aplikasi Neo Feeder '. $responseGetProfilPT['data'][0]['nama_perguruan_tinggi']);
            } else {
                return ResponseFormatter::error(null, Str::ucfirst($responseGetToken['error_desc']));
            }
        } catch (\Throwable $th) {
            return ResponseFormatter::error(null, $th->getMessage());
        }
    }
}
