<?php

namespace App\Services;

use App\Models\FeederImportLog;
use App\Space\NeoFeeder;

class FeederKelasService
{
    public function syncKelas($row)
    {
        $errorCount = 0;
        $errorMsg = '';

        $idProdi = $row->id_sms;
        $idMatkul = '';
        $sksMataKuliah = '';
        $sksTatapMuka = '';
        $sksPraktek = '';
        $sksPraktekLapangan = '';
        $sksSimulasi = '';
        $idKelasKuliah = '';

        $kodeMk = trim($row->kode_mk);

        $resultDataMk = $this->getCountMataKuliah($idProdi, $kodeMk);

        if ($resultDataMk['error_code'] == 0) {
            if (count($resultDataMk['data']) < 2) {
                $resultMk = $this->getMataKuliah($idProdi, $kodeMk);
                if ($resultMk['error_code'] == 0) {
                    if (isset($resultMk['data']) && $resultMk['data'] !== []) {
                        $mkFeeder = (object)$resultMk['data'][0];

                        $idMatkul = $mkFeeder->id_matkul;
                        $sksMataKuliah = $mkFeeder->sks_mata_kuliah;
                        $sksTatapMuka = $mkFeeder->sks_tatap_muka;
                        $sksPraktek = $mkFeeder->sks_praktek;
                        $sksPraktekLapangan = $mkFeeder->sks_praktek_lapangan;
                        $sksSimulasi = $mkFeeder->sks_simulasi;
                    } else {
                        $resultMk = $this->getMataKuliah($idProdi, '', $kodeMk);
                        if (isset($resultMk['data']) && $resultMk['data'] !== []) {
                            $mkFeeder = (object)$resultMk['data'][0];

                            $idMatkul = $mkFeeder->id_matkul;
                            $sksMataKuliah = $mkFeeder->sks_mata_kuliah;
                            $sksTatapMuka = $mkFeeder->sks_tatap_muka;
                            $sksPraktek = $mkFeeder->sks_praktek;
                            $sksPraktekLapangan = $mkFeeder->sks_praktek_lapangan;
                            $sksSimulasi = $mkFeeder->sks_simulasi;
                        } else {
                            $errorMsg = "Kode MK $kodeMk tidak ditemukan di Feeder";
                            $errorCount++;
                        }
                    }
                }
            } else {
                $sanitizeMk = addslashes($row->nama_mk);
                $resultMk = $this->getMataKuliah($idProdi, $kodeMk, $sanitizeMk);
                if ($resultMk['error_code'] == 0) {
                    if (isset($resultMk['data']) && $resultMk['data'] !== []) {
                        $mkFeeder = (object)$resultMk['data'][0];

                        $idMatkul = $mkFeeder->id_matkul;
                        $sksMataKuliah = $mkFeeder->sks_mata_kuliah;
                        $sksTatapMuka = $mkFeeder->sks_tatap_muka;
                        $sksPraktek = $mkFeeder->sks_praktek;
                        $sksPraktekLapangan = $mkFeeder->sks_praktek_lapangan;
                        $sksSimulasi = $mkFeeder->sks_simulasi;
                    } else {
                        $resultMk = $this->getMataKuliah($idProdi, '', $kodeMk, $sanitizeMk);
                        if (isset($resultMk['data']) && $resultMk['data'] !== []) {
                            $mkFeeder = (object)$resultMk['data'][0];

                            $idMatkul = $mkFeeder->id_matkul;
                            $sksMataKuliah = $mkFeeder->sks_mata_kuliah;
                            $sksTatapMuka = $mkFeeder->sks_tatap_muka;
                            $sksPraktek = $mkFeeder->sks_praktek;
                            $sksPraktekLapangan = $mkFeeder->sks_praktek_lapangan;
                            $sksSimulasi = $mkFeeder->sks_simulasi;
                        } else {
                            $errorMsg = "Kode MK $kodeMk tidak ditemukan di Feeder";
                            $errorCount++;
                        }
                    }
                }
            }
        } else {
            $errorMsg = $resultDataMk['error_desc'];
            $errorCount++;
        }

        $dataKelas = [
            'id_prodi' => $idProdi,
            'id_semester' => $row->semester,
            'id_matkul' => $idMatkul,
            'nama_kelas_kuliah' => $row->nama_kelas,
            'sks_mata_kuliah' => $sksMataKuliah,
            'sks_tatap_muka' => $sksTatapMuka,
            'sks_praktek' => $sksPraktek,
            'sks_praktek_lapangan' => $sksPraktekLapangan,
            'sks_simulasi' => $sksSimulasi,
            'bahasan' => $row->bahasan_case,
            'tanggal_mulai_efektif' => $row->tgl_mulai_koas,
            'tanggal_akhir_efektif' => $row->tgl_selesai_koas,
            'lingkup' => $row->lingkup, // 1 = internal, 2 = External, 3 = Campuran // #lingkup
            'mode' => $row->mode // $mode, // O = Online, F = Offline, M = Campuran // #mode
        ];

        if ($errorCount == 0) {
            $result = $this->insertKelasKuliah($dataKelas);
            $saveResult = $result;
            if ($result['error_desc'] != '') {
                $errorMsg = $result['error_desc'];
                $errorCount++;

                $this->SaveFeederLog('InsertKelasKuliah', 'error', 'Insert Kelas Kuliah gagal ke feeder', $saveResult);
            } else {
                $this->SaveFeederLog('InsertKelasKuliah', 'success', 'Insert Kelas Kuliah berhasil ke feeder', $saveResult);
                $resultFeeder = (object)$result['data'];

                $idKelasKuliah = $resultFeeder->id_kelas_kuliah;
            }
        }

        return (object) array(
            'error_count' => $errorCount,
            'error_msg' => $errorMsg,
            'id_kelas_kuliah' => $idKelasKuliah,
        );
    }

    private function getMataKuliah($idProdi, $kodeMk, $namaMk = '')
    {
        $kodeMk = trim($kodeMk);
        if ($namaMk != '') {
            $namaMk = trim($namaMk);
        }

        $filter = '';
        if ($idProdi != '') {
            if ($filter != '') {
                $filter .= ' and ';
            }
            $filter .= " id_prodi = '".$idProdi."'";
        }
        if ($kodeMk != '') {
            if ($filter != '') {
                $filter .= ' and ';
            }
            $filter .= " kode_mata_kuliah = '".$kodeMk."' ";
        }
        if ($namaMk != '') {
            if ($filter != '') {
                $filter .= ' and ';
            }
            $filter .= " nama_mata_kuliah = '".$namaMk."' ";
        }

        $getDictionary = new NeoFeeder([
            'act' => 'GetDetailMataKuliah',
            'filter' => $filter
        ]);

        return $getDictionary->getData();
    }

    private function getCountMataKuliah($idProdi, $kodeMk)
    {
        $kodeMk = trim($kodeMk);
        $filter = " id_prodi='".$idProdi."' and kode_mata_kuliah='".$kodeMk."' ";

        $getDictionary = new NeoFeeder([
            'act' => 'GetDetailMataKuliah',
            'filter' => $filter
        ]);

        return $getDictionary->getData();
    }

    private function insertKelasKuliah($data)
    {
        $getDictionary = new NeoFeeder([
            'act' => 'InsertKelasKuliah',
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