<?php

namespace App\Services;

use App\Models\FeederImportLog;
use App\Space\NeoFeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FeederMhsService
{
    public function syncMhs($row)
    {
        $errorCount = 0;
        $errorMsg = '';

        $errorLahir = '';
        $errorKec = '';

        $dataIdMahasiswa = '';
        $dataIdRegMahasiswa = '';

        $idSp = config('services.gicilab.id_sp');

        $nim = trim($row->nipd);
        $tahunMasuk = $row->tahun_masuk;
        $tahunLahir = $row->tahun_lahir;
        $tanggalLahir = $row->tanggal_lahir;
        $namaIbuKandung = $row->nm_ibu_kandung;

        $checkExistKec = DB::select("SELECT id_wil FROM imp_gici.data_wilayah 
            WHERE trim(id_wil) = ? ", [$row->id_wil]);

        if (($tahunMasuk - $tahunLahir) < 10) {
            $errorLahir = "$row->nm_pd Tanggal lahirnya tidak wajar (usia < 10 tahun)";
        } elseif (count($checkExistKec) < 1) {
            $errorKec = "Pastikan kode kecamatan diisi atau sudah sesuai dengan kode dikti";
        } else {
            $filterMhs = "nama_mahasiswa like '".$row->nm_pd."%' and tanggal_lahir='".$tanggalLahir."' and nama_ibu_kandung like '".$namaIbuKandung."%'";
            $resultMhs = $this->getBiodataMahasiswa($filterMhs);
            
            if ($resultMhs['error_code'] == '0') {
                if (isset($resultMhs['data']) && empty($resultMhs['data'])) {

                } else {
                    $mhsFeeder = (object)$resultMhs['data'][0];

                    $errorMhs = "Mahasiswa dengan";
                    $dataIdMahasiswa = $mhsFeeder->id_mahasiswa;
                    $resultRiwayatPendidikanMhs = $this->getListRiwayatPendidikanMahasiswa($dataIdMahasiswa, $nim);
                    $checkNimExist = $this->getListMahasiswa($dataIdMahasiswa, $nim);

                    if ($resultRiwayatPendidikanMhs['error_code'] == '0') {
                        if (isset($resultRiwayatPendidikanMhs['data']) && $resultRiwayatPendidikanMhs['data'] !== []) {
                            $riwayatPendidikanFeeder = (object)$resultRiwayatPendidikanMhs['data'][0];

                            $dataIdRegMahasiswa = $riwayatPendidikanFeeder->id_registrasi_mahasiswa;
                        } elseif (isset($checkNimExist['data']) && $checkNimExist['data'] !== []) {
                            $errorNim = "NIM ".$nim." sudah ada di feeder";
                            $errorMhs = $errorMhs." ".$errorNim;
                        }
                    }
                }
            }
        }

        $nisn = '0000000000';
        if (!empty($row->nisn) && strlen($row->nisn) == 10) {
            $nisn = $row->nisn;
        }

        $handphone = str_replace('-','', $row->no_hp);
        $handphone = preg_replace('/\s+/', '', Str::of($handphone)->trim()->__toString());

        $dataMhs = [
            'nama_mahasiswa' => strtoupper(trim($row->nm_pd)),
            'jenis_kelamin' => $row->jk,
            'jalan' => $row->jln,
            'rt' => $row->rt,
            'rw' => $row->rw,
            'dusun' => $row->nm_dsn,
            'kelurahan' => $row->ds_kel,
            'kode_pos' => $row->kode_pos,
            'nisn' => $nisn,
            'nik' => $row->nik === null ? '' : $row->nik,
            'tempat_lahir' => $row->tmpt_lahir,
            'tanggal_lahir' => $row->tgl_lahir,
            'nik_ayah' => $row->nik_ayah,
            'id_pendidikan_ayah' => $row->id_jenjang_pendidikan_ayah,
            'id_pekerjaan_ayah' => $row->id_pekerjaan_ayah,
            'id_penghasilan_ayah' => $row->id_penghasilan_ayah,
            'id_kebutuhan_khusus_ayah' => $row->id_kebutuhan_khusus_ayah,
            'nama_ibu_kandung' => $row->nm_ibu_kandung,
            'tanggal_lahir_ibu' => $row->tgl_lahir_ibu,
            'nik_ibu' => $row->nik_ibu,
            'id_pendidikan_ibu' => $row->id_jenjang_pendidikan_ibu,
            'id_pekerjaan_ibu' => $row->id_pekerjaan_ibu,
            'id_penghasilan_ibu' => $row->id_penghasilan_ibu,
            'id_kebutuhan_khusus_ibu' => $row->id_kebutuhan_khusus_ibu,
            'nama_wali' => $row->nm_wali,
            'tanggal_lahir_wali' => $row->tgl_lahir_wali,
            'id_pendidikan_wali' => $row->id_jenjang_pendidikan_wali,
            'id_pekerjaan_wali' => $row->id_pekerjaan_wali,
            'id_penghasilan_wali' => $row->id_penghasilan_wali,
            'telepon' => $row->no_tel_rmh,
            'handphone' => $handphone,
            'email' => $row->email,
            'penerima_kps' => $row->a_terima_kps,
            'nomor_kps' => $row->no_kps,
            'npwp' => $row->npwp === null ? '' : $row->npwp,
            'id_wilayah' => $row->id_wil,
            'id_jenis_tinggal' => $row->id_jns_tinggal,
            'id_agama' => $row->id_agama,
            'id_alat_transport' => $row->id_alat_transport,
            'kewarganegaraan' => $row->kewarganegaraan
        ];

        $dataRiwayatPendidikan = [
            'id_jenis_daftar' => $row->id_jns_daftar,
            'nim' => $nim,
            'tanggal_daftar' => $row->tgl_masuk_sp,
            'id_prodi' => $row->id_sms,
            'id_periode_masuk' => $row->mulai_smt, 
            'id_pembiayaan' => $row->id_pembiayaan, 
            'id_jalur_daftar' => $row->id_jalur_masuk, 
            'id_perguruan_tinggi' => $idSp,
            'biaya_masuk' => $row->biaya_masuk_kuliah,
            'sks_diakui' => $row->sks_diakui
        ];

        if ($errorLahir != "") {
            $errorMsg = $errorLahir;
            $errorCount++;
        }

        if ($errorCount == 0 && $errorKec != "") {
            $errorMsg = $errorKec;
            $errorCount++;
        }

        if ($errorCount == 0) {

            // insert mahasiswa dan insert riwayat pendidikan
            if ($dataIdMahasiswa == '' && $dataIdRegMahasiswa == '') {
                $result = $this->insertMahasiswa($dataMhs);
                $saveResult = $result;

                if ($result['error_code'] == '0') {
                    $this->SaveFeederLog('InsertBiodataMahasiswa', 'success', 'Insert Mahasiswa berhasil ke feeder', $saveResult);
                    
                    $resultFeeder = (object)$result['data'];

                    $id_mahasiswa = $resultFeeder->id_mahasiswa;

                    $dataInsertRiwayatPendidikan = array_merge(
                        array('id_mahasiswa' => $id_mahasiswa),
                        $dataRiwayatPendidikan
                    );

                    $resultRiwayatPendidikan = $this->insertRiwayatPendidikan($dataInsertRiwayatPendidikan);
                    $saveResultRiwayatPendidikan = $resultRiwayatPendidikan;
                    if ($resultRiwayatPendidikan['error_code'] == '0') {
                        $this->SaveFeederLog('InsertRiwayatPendidikanMahasiswa', 'success', 'Insert Riwayat Pendidikan Mahasiswa berhasil di feeder', $saveResultRiwayatPendidikan);
                    } else {
                        $errorMsg = $resultRiwayatPendidikan['error_desc'];
                        $errorCount++;

                        $this->SaveFeederLog('InsertRiwayatPendidikanMahasiswa', 'error', 'Insert Riwayat Pendidikan Mahasiswa gagal di feeder', $saveResultRiwayatPendidikan);
                    }
                } else {
                    $errorMsg = $result['error_desc'];
                    $errorCount++;

                    $this->SaveFeederLog('InsertBiodataMahasiswa', 'error', 'Insert Biodata Mahasiswa gagal ke feeder', $saveResult);
                }
            }

            // update mahasiswa dan insert riwayat pendidikan
            if ($dataIdMahasiswa != '' && $dataIdRegMahasiswa == '') {
                $result = $this->updateMahasiswa($dataIdMahasiswa, $dataMhs);
                $saveResult = $result;

                if ($result['error_code'] == '0') {
                    $this->SaveFeederLog('UpdateBiodataMahasiswa', 'success', 'Update Mahasiswa berhasil ke feeder', $saveResult);

                    $dataInsertRiwayatPendidikan = array_merge(
                        array('id_mahasiswa' => $dataIdMahasiswa),
                        $dataRiwayatPendidikan
                    );

                    $resultRiwayatPendidikan = $this->insertRiwayatPendidikan($dataInsertRiwayatPendidikan);
                    $saveResultRiwayatPendidikan = $resultRiwayatPendidikan;
                    if ($resultRiwayatPendidikan['error_code'] == '0') {
                        $this->SaveFeederLog('InsertRiwayatPendidikanMahasiswa', 'success', 'Insert Riwayat Pendidikan Mahasiswa berhasil di feeder', $saveResultRiwayatPendidikan);
                    } else {
                        $errorMsg = $resultRiwayatPendidikan['error_desc'];
                        $errorCount++;

                        $this->SaveFeederLog('InsertRiwayatPendidikanMahasiswa', 'error', 'Insert Riwayat Pendidikan Mahasiswa gagal di feeder', $saveResultRiwayatPendidikan);
                    }
                } else {
                    $errorMsg = $result['error_desc'];
                    $errorCount++;

                    $this->SaveFeederLog('UpdateBiodataMahasiswa', 'error', 'Update Mahasiswa gagal ke feeder', $saveResult);
                }
            }

            // update mahasiswa dan update riwayat pendidikan
            if ($dataIdMahasiswa != '' && $dataIdRegMahasiswa != '') {
                $result = $this->updateMahasiswa($dataIdMahasiswa, $dataMhs);
                $saveResult = $result;
                if ($result['error_code'] == '0') {
                    $this->SaveFeederLog('UpdateBiodataMahasiswa', 'success', 'Update Mahasiswa berhasil ke feeder', $saveResult);

                    $dataInsertRiwayatPendidikan = array_merge(
                        array('id_mahasiswa' => $dataIdMahasiswa),
                        $dataRiwayatPendidikan
                    );

                    $resultRiwayatPendidikan = $this->updateRiwayatPendidikan($dataIdRegMahasiswa, $dataInsertRiwayatPendidikan);
                    $saveResultRiwayatPendidikan = $resultRiwayatPendidikan;
                    if ($resultRiwayatPendidikan['error_code'] == '0') {
                        $this->SaveFeederLog('UpdateRiwayatPendidikanMahasiswa', 'success', 'Update Riwayat Pendidikan Mahasiswa berhasil di feeder', $saveResultRiwayatPendidikan);
                    } else {
                        $errorMsg = $resultRiwayatPendidikan['error_desc'];
                        $errorCount++;

                        $this->SaveFeederLog('UpdateRiwayatPendidikanMahasiswa', 'error', 'Update Riwayat Pendidikan Mahasiswa gagal di feeder', $saveResultRiwayatPendidikan);
                    }
                } else {
                    $errorMsg = $result['error_desc'];
                    $errorCount++;

                    $this->SaveFeederLog('UpdateBiodataMahasiswa', 'error', 'Update Mahasiswa gagal ke feeder', $saveResult);
                }
            }

        }

        return (object) array(
            'error_count' => $errorCount,
            'error_msg' => $errorMsg,
            'id_mahasiswa' => $dataIdMahasiswa,
        );
    }

    private function getBiodataMahasiswa($filter)
    {
        $getDictionary = new NeoFeeder([
            'act' => 'GetBiodataMahasiswa',
            'filter' => $filter
        ]);

        return $getDictionary->getData();
    }

    private function getListRiwayatPendidikanMahasiswa($idMahasiswa, $nim)
    {
        $idSp = config('services.gicilab.id_sp');
        $filter = "id_perguruan_tinggi='".$idSp."' and id_mahasiswa='".$idMahasiswa."' and nim='".$nim."' ";

        $getDictionary = new NeoFeeder([
            'act' => 'GetListRiwayatPendidikanMahasiswa',
            'filter' => $filter,
        ]);

        return $getDictionary->getData();
    }

    private function getListMahasiswa($idMahasiswa, $nim)
    {
        $idSp = config('services.gicilab.id_sp');
        $filter = "id_perguruan_tinggi='".$idSp."' and id_mahasiswa='".$idMahasiswa."' and nim='".$nim."' ";

        $getDictionary = new NeoFeeder([
            'act' => 'GetListMahasiswa',
            'filter' => $filter,
        ]);

        return $getDictionary->getData();
    }

    private function insertMahasiswa($data)
    {
        $getDictionary = new NeoFeeder([
            'act' => 'InsertBiodataMahasiswa',
            'record' => $data,
        ]);

        return $getDictionary->getData();
    }

    private function insertRiwayatPendidikan($data)
    {
        $getDictionary = new NeoFeeder([
            'act' => 'InsertRiwayatPendidikanMahasiswa',
            'record' => $data,
        ]);

        return $getDictionary->getData();
    }

    private function updateMahasiswa($idMahasiswa, $data)
    {
        $getDictionary = new NeoFeeder([
            'act' => 'UpdateBiodataMahasiswa',
            'key' => array(
                'id_mahasiswa' => $idMahasiswa
            ),
            'record' => $data,
        ]);

        return $getDictionary->getData();
    }

    private function updateRiwayatPendidikan($idRegistrasiMahasiswa, $data)
    {
        $getDictionary = new NeoFeeder([
            'act' => 'UpdateRiwayatPendidikanMahasiswa',
            'key' => array(
                'id_registrasi_mahasiswa' => $idRegistrasiMahasiswa
            ),
            'record' => $data,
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