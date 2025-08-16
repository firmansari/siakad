<?php

namespace App\Jobs;

use App\Models\FeederImportLog;
use App\Services\FeederKrsService;
use App\Space\NeoFeeder;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProcessKrsFeeder implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $dataKrs;
    protected $idKelasKuliah;

    /**
     * Create a new job instance.
     */
    public function __construct($data)
    {
        $this->dataKrs = $data;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $totalSukses = 0;
        $totalError = 0;
        $errorMsg = '';

        $feederKrsService = new FeederKrsService();

        $row = $this->dataKrs;
        $id = $row->id_krs;

        $idProdi = $row->id_sms;
        $kodeMk = trim($row->kode_mk);
        $kelas = trim($row->nama_kelas);
        $semester = $row->semester;

        $filterKelas = "id_prodi='$idProdi' and kode_mata_kuliah='$kodeMk' and nama_kelas_kuliah LIKE '$kelas%' and id_semester='$semester' ";
        $resultKelasKuliah = $this->getListKelasKuliah($filterKelas);

        if (isset($resultKelasKuliah['data']) && $resultKelasKuliah['data'] !== []) {
            $kelasKuliahFeeder = (object)$resultKelasKuliah['data'][0];
            $idKelasFeeder[$idProdi.$kodeMk.$kelas.$semester] = $kelasKuliahFeeder->id_kelas_kuliah;
            
            $this->idKelasKuliah = $idKelasFeeder;
        }

        $result = $feederKrsService->syncKrs($row, $this->idKelasKuliah);
                
        if ($result->error_count == 0) {
            DB::table('imp_gici.krs')
                ->where('id', $id)
                ->update([
                    'keterangan' => '',
                    'status_error' => 1
                ]);

            $totalSukses++;
        } else {
            DB::table('imp_gici.krs')
                ->where('id', $id)
                ->update([
                    'keterangan' => $result->error_msg,
                    'status_error' => 2
                ]);

            $totalError++;
        }

        $resp['total_sukses'] = $totalSukses;
        $resp['total_error'] = $totalError;
        $resp['error_msg'] = $errorMsg;

        Log::debug('ProcessKrsFeeder', [
            'result' => $resp
        ]);
    }

    private function getListKelasKuliah($filter)
    {
        $getDictionary = new NeoFeeder([
            'act' => 'GetListKelasKuliah',
            'filter' => $filter
        ]);

        return $getDictionary->getData();
    }
}
