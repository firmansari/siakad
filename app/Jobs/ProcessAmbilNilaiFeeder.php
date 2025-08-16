<?php

namespace App\Jobs;

use App\Models\NilaiSemester;
use App\Models\User;
use App\Notifications\AmbilNilaiFeederProcessed;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProcessAmbilNilaiFeeder implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $data;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $totalSukses = 0;
        $totalError = 0;
        $dataInsert = new Collection();

        foreach ($this->data as $row) {
            $nipd = str_replace(' ', '', $row->nipd);
            $nipd = (int)$nipd;
            $kodeMk = $row->kode_mk;
            $idSmt = $row->id_smt;

            $existData = DB::select("SELECT * FROM imp_gici.nilai WHERE kode_mk = ? AND semester = ? AND nim = ?", [
                $kodeMk, $idSmt, $nipd
            ]);

            if (count($existData) > 0) {
                $updateData = array(
                    'nim' => $nipd,
                    'nama' => $row->nm_mhs,
                    'kode_mk' => $row->kode_mk,
                    'nama_mk' => $row->nm_mk,
                    'nama_kelas' => $row->nm_kls,
                    'semester' => $row->id_smt,
                    'kode_jurusan' => $row->kode_prodi,
                    'nilai_huruf' => $row->nilai_huruf,
                    'nilai_indek' => $row->nilai_indeks,
                    'nilai_angka' => $row->nilai_angka,
                    'status_error' => 0
                );

                DB::table('imp_gici.nilai')
                    ->where('kode_mk', $kodeMk)
                    ->where('semester', $idSmt)
                    ->where('nim', $nipd)
                    ->update($updateData);

                $dataInsert->push($updateData);

                $totalError++;
            } else {
                $insertData = array(
                    'nim' => $nipd,
                    'nama' => $row->nm_mhs,
                    'kode_mk' => $row->kode_mk,
                    'nama_mk' => $row->nm_mk,
                    'nama_kelas' => $row->nm_kls,
                    'semester' => $row->id_smt,
                    'kode_jurusan' => $row->kode_prodi,
                    'nilai_huruf' => $row->nilai_huruf,
                    'nilai_indek' => $row->nilai_indeks,
                    'nilai_angka' => $row->nilai_angka,
                    'keterangan' => '',
                );
                
                DB::table('imp_gici.nilai')->insert($insertData);

                $dataInsert->push($insertData);

                $totalSukses++;
            }

            NilaiSemester::where('id_kls', $row->id_kls)
                ->where('id_reg_pd', $row->id_reg_pd)
                ->where('soft_delete', 0)->update([
                    'is_ambildata' => 0,
                ]);
        }

        $result['total_sukses'] = $totalSukses;
        $result['total_error'] = $totalError;
        $result['total_data'] = count($dataInsert);

        Log::withContext([
            'result' => $result
        ]);
    }
}
