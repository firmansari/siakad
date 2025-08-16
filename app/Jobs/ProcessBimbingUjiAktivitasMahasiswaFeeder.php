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

class ProcessBimbingUjiAktivitasMahasiswaFeeder implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $dataBimbingUjiAktivitasMahasiswa;

    /**
     * Create a new job instance.
     */
    public function __construct($data)
    {
        $this->dataBimbingUjiAktivitasMahasiswa = $data;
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

        $row = $this->dataBimbingUjiAktivitasMahasiswa;
        $id = $row->id;
        if ($row->jenis == 1) {
            $result = $feederAktMhsService->syncPembimbingAktivitasMahasiswa($row);
        } elseif ($row->jenis == 2) {
            $result = $feederAktMhsService->syncPengujiAktivitasMahasiswa($row);
        }

        if ($result->error_count == 0) {

            if ($row->jenis == 1) {
                $updateData = [
                    'keterangan' => '',
                    'status_error' => 1,
                    'id_bimbing_mahasiswa_feeder' => $result->id_pembimbing_mahasiswa
                ];
            } elseif ($row->jenis == 2) {
                $updateData = [
                    'keterangan' => '',
                    'status_error' => 1,
                    'id_uji_feeder' => $result->id_uji
                ];
            }
            
            DB::table('imp_gici.aktivitas_bimbing_uji')
                ->where('id', $id)
                ->update($updateData);

            $totalSukses++;
        } else {
            DB::table('imp_gici.aktivitas_bimbing_uji')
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
