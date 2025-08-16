<?php

namespace App\Services;

use App\Models\FeederImportLog;
use App\Space\NeoFeeder;
use Illuminate\Support\Facades\DB;

class FeederDosenService
{
    public function syncDosen($row)
    {
        $error_count = 0;
        $error_msg = "";
        $id_registrasi_dosen = '';
        $id_kelas_kuliah = '';
        $sks_mk = 0;
        $id_aktivitas_mengajar = '';

        $nidn = trim($row->nidn);
        $kode_mk = trim($row->kode_mk);
        $kelas = trim($row->nama_kelas);
        $rencana_minggu_pertemuan = $row->rencana_tatap_muka;
        $realisasi_minggu_pertemuan = $row->tatap_muka_real;
        $semester = $row->semester;
        $tahun = $row->tahun;
        $id_sms = trim($row->id_sms);
        $sks_ajar = $row->sks_ajar;

        $nuptk = '';
        if ($row->nuptk) {
            $nuptk = $row->nuptk;
        }

        $resultDosen = $this->getListDosen($nidn, $nuptk);

        if ($resultDosen['error_code'] == 0) {
            $dosenFeeder = (object)$resultDosen['data'][0];
            $id_dosen = $dosenFeeder->id_dosen;
            $resultPenugasanDosen = $this->getListPenugasanSemuaDosen($id_dosen);
            if (isset($resultPenugasanDosen['data']) && $resultPenugasanDosen['data'] !== []) {
                $penugasanDosenFeeder = (object)$resultPenugasanDosen['data'][0];
                $id_registrasi_dosen = $penugasanDosenFeeder->id_registrasi_dosen;
            } else {
                $error_msg = "Tidak ada penugasan";
                $error_count++;
            }

            $resultKelasKuliah = $this->getListKelasKuliah($id_sms, $kode_mk, $kelas, $semester);
            if (isset($resultKelasKuliah['data']) && $resultKelasKuliah['data'] !== []) {
                $kelasKuliahFeeder = (object)$resultKelasKuliah['data'][0];
                $id_kelas_kuliah = $kelasKuliahFeeder->id_kelas_kuliah;
                if ($sks_ajar != null or $sks_ajar != '') {
                    $sks_mk = $sks_ajar;
                } else {
                    $resultMatkul = $this->getListMataKuliah($kelasKuliahFeeder->id_mata_kuliah);
                    if (isset($resultMatkul['data']) && $resultMatkul['data'] !== []) {
                        $matkulFeeder = (object)$resultMatkul['data'][0];
                        $sks_mk = $matkulFeeder->sks_mata_kuliah;

                        $checkCount = DB::select("select * from imp_gici.ajar_dosen where semester=? and kode_mk=? and nama_kelas=?", [
                            $row->semester,
                            $row->kode_mk,
                            $row->nama_kelas
                        ]);

                        if (count($checkCount) > 1) {
                            $sks_mk = $sks_mk / count($checkCount);
                        }

                        $resultPengajarDosen = $this->getDosenPengajarKelasKuliah($id_registrasi_dosen, $id_kelas_kuliah);
                        if (isset($resultPengajarDosen['data']) && $resultPengajarDosen['data'] !== []) {
                            $error_msg = "Dosen sudah ada di kelas";
                            $error_count++;
                        }
                    }
                }
            } else {
                $error_msg = "Kelas tidak ada di feeder";
                $error_count++;
            }
        } else {
            $error_msg = "NIDN tidak terdaftar di feeder";
            $error_count++;
        }

        $data_dosen = array(
            'id_registrasi_dosen' => $id_registrasi_dosen,
            'id_kelas_kuliah' => $id_kelas_kuliah,
            'sks_substansi_total' => $sks_mk,
            'rencana_minggu_pertemuan' => $rencana_minggu_pertemuan,
            'realisasi_minggu_pertemuan' => $realisasi_minggu_pertemuan,
            'id_jenis_evaluasi' => 1,
        );

        if ($error_count == 0) {
            $result = $this->insertDosenPengajarKelasKuliah($data_dosen);
            $saveResult = $result;
            if ($result['error_desc'] != '') {
                $error_msg = $result['error_desc'];
                $error_count++;

                $this->SaveFeederLog('InsertDosenPengajarKelasKuliah', 'error', 'Insert Dosen Ajar gagal ke feeder', $saveResult);
            } else {
                $this->SaveFeederLog('InsertDosenPengajarKelasKuliah', 'success', 'Insert Dosen Ajar berhasil ke feeder', $saveResult);
                $resultFeeder = (object)$result['data'];

                $id_aktivitas_mengajar = $resultFeeder->id_aktivitas_mengajar;
            }
        }

        return (object) array(
            'error_count' => $error_count,
            'error_msg' => $error_msg,
            'id_aktivitias_mengajar' => $id_aktivitas_mengajar,
        );
    }

    private function getListDosen($nidn, $nuptk = '')
    {
        if ($nuptk != '') {
            $filter = "nuptk='".$nuptk."' ";
        } else {
            $filter = "nidn='".$nidn."' ";
        }

        $getDictionary = new NeoFeeder([
            'act' => 'GetListDosen',
            'filter' => $filter,
        ]);

        return $getDictionary->getData();
    }

    private function getListKelasKuliah($id_sms, $kode_mk, $kelas, $semester)
    {
        $filter = "id_prodi='$id_sms' and kode_mata_kuliah='$kode_mk' and nama_kelas_kuliah='$kelas' and id_semester='$semester' ";

        $getDictionary = new NeoFeeder([
            'act' => 'GetListKelasKuliah',
            'filter' => $filter,
        ]);

        return $getDictionary->getData();
    }

    private function getListMataKuliah($id_mata_kuliah)
    {
        $filter = "id_mk='".$id_mata_kuliah."' ";

        $getDictionary = new NeoFeeder([
            'act' => 'GetListMataKuliah',
            'filter' => $filter,
        ]);

        return $getDictionary->getData();
    }

    private function getDosenPengajarKelasKuliah($id_registrasi_dosen, $id_kelas_kuliah)
    {
        $filter = "id_registrasi_dosen='$id_registrasi_dosen' and id_kelas_kuliah='$id_kelas_kuliah'";

        $getDictionary = new NeoFeeder([
            'act' => 'GetDosenPengajarKelasKuliah',
            'filter' => $filter,
        ]);

        return $getDictionary->getData();
    }

    private function getListPenugasanSemuaDosen($id_dosen)
    {
        $filter = "id_dosen='$id_dosen'";

        $getDictionary = new NeoFeeder([
            'act' => 'GetListPenugasanSemuaDosen',
            'filter' => $filter,
        ]);

        return $getDictionary->getData();
    }

    private function insertDosenPengajarKelasKuliah($data)
    {
        $getDictionary = new NeoFeeder([
            'act' => 'InsertDosenPengajarKelasKuliah',
            'record' => $data
        ]);

        return $getDictionary->getData();
    }

    private function SaveFeederLog($act, $status, $description, $responseData)
    {
        FeederImportLog::create([
            'act' => $act,
            'status' => $status,
            'description' => $description,
            'response_data' => $responseData
        ]);
    }
}