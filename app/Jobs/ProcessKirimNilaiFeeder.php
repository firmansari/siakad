<?php

namespace App\Jobs;

use App\Models\FeederImportLog;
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

class ProcessKirimNilaiFeeder implements ShouldQueue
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
        $errorMsg = '';

        foreach ($this->data as $row) {
            $id_prodi = $row->id_sms;
            $kode_mk = trim($row->kode_mk);
            $kelas = trim($row->nama_kelas);
            $semester = $row->semester;
            $nim = trim($row->nim);
            $idSp = config('services.gicilab.id_sp');
            
            $filter_kelas = "id_prodi='$id_prodi' and kode_mata_kuliah='$kode_mk' and nama_kelas_kuliah LIKE '$kelas%' and id_semester='$semester' ";
            $resultKelasKuliah = $this->getListKelasKuliah($filter_kelas);

            if ($resultKelasKuliah['error_code'] == '0') {
                $resultKelasKuliah = (object)$resultKelasKuliah['data'][0];
                $id_kelas_kuliah = $resultKelasKuliah->id_kelas_kuliah;
            } else {
                $totalError++;
                $errorMsg = $resultKelasKuliah['error_desc'];
            }

            if ($totalError == 0) {
                $filter_mhs = "nim='$nim' and id_perguruan_tinggi='$idSp'";
                $resultMahasiswa = $this->getListMahasiswa($filter_mhs);

                if ($resultMahasiswa['error_code'] == '0') {
                    $resultMahasiswa = (object)$resultMahasiswa['data'][0];
                    $id_registrasi_mahasiswa = $resultMahasiswa->id_registrasi_mahasiswa;

                    $data_nilai = array(
                        'nilai_angka' => $row->nilai_angka,
                        'nilai_huruf' => $row->nilai_huruf,
                        'nilai_indeks' => $row->nilai_indek
                    );
                } else {
                    $totalError++;
                    $errorMsg = $resultMahasiswa['error_desc'];
                }
            }

            if ($totalError == 0) {
                $result = $this->updateNilaiPerkuliahanKelas($id_kelas_kuliah, $id_registrasi_mahasiswa, $data_nilai);
                $saveResult = $result;

                if ($result['error_code'] != '0') {

                    $errorMsg = $result['error_desc'];
                    $error_msg[] = "Error ". $row->nim . " ". $result['error_desc'];
                    $update_data_er[] = "WHEN $row->id THEN '". str_replace("'", '', $result['error_desc']) . "'";
                    $update_data_er_status[] = "WHEN $row->id THEN '2' ";
                    $data_id_error[] = $row->id;
                    $totalError++;

                    FeederImportLog::create([
                        'act' => 'UpdateNilaiPerkuliahanKelas',
                        'status' => 'error',
                        'description' => 'Nilai berhasil gagal di import ke feeder',
                        'response_data' => $saveResult
                    ]);
                } else {
                    $update_data[] = "WHEN $row->id THEN '' ";
                    $update_data_status[] = "WHEN $row->id THEN '1' ";
                    $data_id_sukses[] = $row->id;

                    $totalSukses++;
                    $resp['data'] = [
                        'id_kelas_kuliah' => $id_kelas_kuliah,
                        'id_registrasi_mahasiswa' => $id_registrasi_mahasiswa,
                        'data_nilai' => $data_nilai,
                    ];

                    FeederImportLog::create([
                        'act' => 'UpdateNilaiPerkuliahanKelas',
                        'status' => 'success',
                        'description' => 'Nilai berhasil di import ke feeder',
                        'response_data' => $saveResult
                    ]);
                }
            }
        }

        if ($totalError > 0) {
            $id_error_update = implode(",", $data_id_error);
            $data_er_update = implode(",", $update_data_er);
            $data_er_update_status = implode(" ", $update_data_er_status);

            $bulk_update_sql_error = "UPDATE imp_gici.nilai
            SET keterangan = (CASE id 
						$data_er_update
						END),status_error = (CASE id 
						$data_er_update_status
						END)
					WHERE id IN($id_error_update)";

            DB::statement($bulk_update_sql_error);
        }

        if ($totalSukses > 0) {
            $id_update = implode(",", $data_id_sukses);
            $data_update = implode(" ", $update_data);
            $data_update_status = implode(" ", $update_data_status);
            $bulk_update_sukses = "UPDATE imp_gici.nilai
            SET keterangan = (CASE id 
                $data_update
                END),status_error = (CASE id 
                $data_update_status
                END)
            WHERE id IN($id_update);";

            DB::statement($bulk_update_sukses);
        }

        $resp['total_sukses'] = $totalSukses;
        $resp['total_error'] = $totalError;
        $resp['error_msg'] = $errorMsg;

        Log::debug('ProcessKirimNilaiFeeder', [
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

    private function getListMahasiswa($filter)
    {
        $getDictionary = new NeoFeeder([
            'act' => 'GetListMahasiswa',
            'filter' => $filter
        ]);

        return $getDictionary->getData();
    }

    private function updateNilaiPerkuliahanKelas($idKelasKuliah, $idRegistrasiMahasiswa, $data)
    {
        $getDictionary = new NeoFeeder([
            'act' => 'UpdateNilaiPerkuliahanKelas',
            'key' => array(
                'id_kelas_kuliah' => $idKelasKuliah,
                'id_registrasi_mahasiswa' => $idRegistrasiMahasiswa
            ),
            'record' => $data
        ]);

        return $getDictionary->getData();
    }
}
