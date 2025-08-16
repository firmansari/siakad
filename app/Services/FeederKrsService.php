<?php

namespace App\Services;

use App\Models\FeederImportLog;
use App\Space\NeoFeeder;

class FeederKrsService
{
    public function syncKrs($row, $id_kelas_feeder)
    {
        $errorCount = 0;
        $errorMsg = '';

        $idKelasKuliah = '';
        $idRegistrasiMahasiswa = '';

        $nim = trim($row->nim);
        $id_prodi = $row->id_sms;
        $kode_mk = trim($row->kode_mk);
        $kelas = trim($row->nama_kelas);
        $semester = $row->semester;

        $resultMhs = $this->getListMahasiswa($nim);

        if ($resultMhs['error_code'] == 0) {
            if (isset($resultMhs['data']) && $resultMhs['data'] !== []) {
                $mhsFeeder = (object)$resultMhs['data'][0];
                $idRegistrasiMahasiswa = $mhsFeeder->id_registrasi_mahasiswa;

                if (in_array($id_prodi . $kode_mk . $kelas . $semester, array_keys($id_kelas_feeder))) {
                    $idKelasKuliah = $id_kelas_feeder[$id_prodi . $kode_mk . $kelas . $semester];

                    $dataPeserta = [
                        'id_kelas_kuliah' => $idKelasKuliah,
                        'id_registrasi_mahasiswa' => $idRegistrasiMahasiswa
                    ];
                } else {
                    $errorMsg = "Pastikan kelas sudah dibuat";
                    $errorCount++;
                }

            }
        } else {
            $errorMsg = "Mahasiswa ini tidak ada di feeder";
            $errorCount++;
        }

        if ($errorCount == 0) {
            $result = $this->insertPesertaKuliah($dataPeserta);
            $saveResult = $result;
            if ($result['error_desc'] != '') {
                $errorMsg = $result['error_desc'];
                $errorCount++;

                $this->SaveFeederLog('InsertPesertaKelasKuliah', 'error', 'Insert Peserta Kuliah gagal ke feeder', $saveResult);
            } else {
                $this->SaveFeederLog('InsertPesertaKelasKuliah', 'success', 'Insert Peserta Kuliah berhasil ke feeder', $saveResult);
            }
        }

        return (object) array(
            'error_count' => $errorCount,
            'error_msg' => $errorMsg,
            'id_kelas_kuliah' => $idKelasKuliah,
            'id_registrasi_mahasiswa' => $idRegistrasiMahasiswa,
        );
    }

    private function getListKelas($idMahasiswa, $nim)
    {
        $idSp = config('services.gicilab.id_sp');
        $filter = "id_perguruan_tinggi='".$idSp."' and id_mahasiswa='".$idMahasiswa."' and nim='".$nim."' ";

        $getDictionary = new NeoFeeder([
            'act' => 'GetListKelasKuliah',
            'filter' => $filter,
        ]);

        return $getDictionary->getData();
    }

    private function getListMahasiswa($nim)
    {
        $idSp = config('services.gicilab.id_sp');
        $filter = "id_perguruan_tinggi='".$idSp."' and nim='".$nim."' ";

        $getDictionary = new NeoFeeder([
            'act' => 'GetListMahasiswa',
            'filter' => $filter,
        ]);

        return $getDictionary->getData();
    }

    private function insertPesertaKuliah($data)
    {
        $getDictionary = new NeoFeeder([
            'act' => 'InsertPesertaKelasKuliah',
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