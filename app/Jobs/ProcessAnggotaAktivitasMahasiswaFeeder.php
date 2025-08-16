<?php

namespace App\Jobs;

use App\Services\FeederAktivitasMahasiswaService;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProcessAnggotaAktivitasMahasiswaFeeder implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $dataAnggotaAktivitasMahasiswa;

    /**
     * Create a new job instance.
     */
    public function __construct($data)
    {
        $this->dataAnggotaAktivitasMahasiswa = $data;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $totalSukses = 0;
        $totalError = 0;
        $errorMsg = '';

        $feederAktMhsService = new FeederAktivitasMahasiswaService();

        $row = $this->dataAnggotaAktivitasMahasiswa;
        $id = $row->id;
        $result = $feederAktMhsService->syncPesertaAktivitasMahasiswa($row);

        if ($result->error_count == 0) {
            DB::table('imp_gici.aktivitas_anggota')
                ->where('id', $id)
                ->update([
                    'keterangan' => '',
                    'status_error' => 1,
                    'id_anggota_feeder' => $result->id_anggota
                ]);

            $totalSukses++;
        } else {
            DB::table('imp_gici.aktivitas_anggota')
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

        Log::debug('ProcessAnggotaAktivitasMahasiswaFeeder', [
            'result' => $resp
        ]);
    }
}
