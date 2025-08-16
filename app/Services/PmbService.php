<?php

namespace App\Services;

use App\Exceptions\HttpClientException;
use App\Models\PmbImportLog;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

class PmbService {

    public function getData($lokasi)
    {
        $items = new Collection();
        $token = config('services.gicipmb.secret');
        $appUrl = config('services.gicipmb.app_url');

        $url = $appUrl.'/mahasiswa';
        if ($lokasi != 'Z') {
            $url = $appUrl.'/mahasiswa?lokasi='.$lokasi;
        }

        $response = Http::withToken($token)->get($url);

        if ($response->ok()) {

            $datas = $response->json('data');    
            $dataLogs = PmbImportLog::all();
            $logs = collect($dataLogs);
            
            foreach($datas as $row) {
                $row['is_import'] = 0;
                if (count($logs) > 0) {
                    $existLog = $logs->where('nim', $row['nim'])->where('no_formulir', $row['no_formulir'])->all();
                    if ($existLog) {
                        $row['is_import'] = 1;
                    }
                }
    
                $items->push($row);
            }
        } else {
            throw new HttpClientException($response->getStatusCode());
        }
        
        return $items;
    }
}