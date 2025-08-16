<?php

namespace App\Services;

use App\Models\FeederImportLog;
use App\Space\NeoFeeder;
use Illuminate\Support\Facades\Log;

class FeederAktivitasMahasiswaService
{
    public function syncAktivitasMahasiswa($row)
    {
        $error_count = 0;
        $error_msg = "";
        $id_aktivitas = '';

        // cek existing aktivitas
        $judul = trim($row->judul);
        $filterAktivitas = "judul='$judul'";
        $result = $this->getListAktivitasMahasiswa($filterAktivitas);
        $resultFeeder = $result['data'];
        if (count($resultFeeder) == 0) {
            $dataInsert = array(
                'program_mbkm' => 0,
                'jenis_anggota' => $row->jenis_anggota == 1 ? '0' : '1',
                'id_jenis_aktivitas' => "$row->id_jenis_akt",
                'id_prodi' => $row->id_sms,
                'id_semester' => "$row->semester",
                'judul' => $row->judul,
                'lokasi' => $row->lokasi,
                'sk_tugas' => $row->nomor_sk,
                'tanggal_sk_tugas' => $row->tanggal_sk,
            );
    
            Log::error($dataInsert);
    
            $result2 = $this->insertAktivitasMahasiswa($dataInsert);
            $saveResult = $result2;
            if ($result2['error_desc'] != '') {
                $error_msg = $result2['error_desc'];
                $error_count++;
    
                $this->SaveFeederLog('InsertAktivitasMahasiswa', 'error', 'Insert Aktivitas Mahasiswa gagal ke feeder', $saveResult);
    
            } else {
                $this->SaveFeederLog('InsertAktivitasMahasiswa', 'success', 'Insert Aktivitas Mahasiswa berhasil ke feeder', $saveResult);
                $result2Feeder = (object)$result2['data'];
    
                $id_aktivitas = $result2Feeder->id_aktivitas;
            }
        } else {
            $error_msg = "Error $row->judul sudah ada di feeder";
            $error_count++;
        }


        

        // $result = $this->getCountAktivitasMahasiswa($row->semester, $row->id_sms, $row->id_jenis_akt, $row->keterangan);

        // $resultFeeder = $result['data'];
        // if ($resultFeeder == 0) {
        //     $dataInsert = array(
        //         'program_mbkm' => 0,
        //         'jenis_anggota' => $row->jenis_anggota,
        //         'id_jenis_aktivitas' => $row->id_jenis_akt,
        //         'id_prodi' => $row->id_sms,
        //         'id_semester' => "$row->semester",
        //         'judul' => $row->judul,
        //         'lokasi' => $row->lokasi,
        //         'sk_tugas' => $row->nomor_sk,
        //         'tanggal_sk_tugas' => $row->tanggal_sk,
        //     );

        //     Log::error($dataInsert);

        //     $result2 = $this->insertAktivitasMahasiswa($dataInsert);
        //     $saveResult = $result2;
        //     if ($result2['error_desc'] != '') {
        //         $error_msg = $result2['error_desc'];
        //         $error_count++;

        //         $this->SaveFeederLog('InsertAktivitasMahasiswa', 'error', 'Insert Aktivitas Mahasiswa gagal ke feeder', $saveResult);

        //     } else {
        //         $this->SaveFeederLog('InsertAktivitasMahasiswa', 'success', 'Insert Aktivitas Mahasiswa berhasil ke feeder', $saveResult);
        //         $result2Feeder = (object)$result2['data'];

        //         $id_aktivitas = $result2Feeder->id_aktivitas;
        //     }
        // } else {
        //     $error_msg = "Error $row->judul sudah ada di feeder";
        //     $error_count++;
        // }

        return (object) array(
            'error_count' => $error_count,
            'error_msg' => $error_msg,
            'id_aktivitas' => $id_aktivitas,
        );
    }

    public function syncPesertaAktivitasMahasiswa($row)
    {
        $error_count = 0;
        $error_msg = "";
        $id_anggota = '';

        $idAktivitas = $row->id_aktivitas_feeder;
        $filterAktivitas = "id_aktivitas='$idAktivitas'";
        $result = $this->getListAktivitasMahasiswa($filterAktivitas);
        $resultFeeder = (object)$result['data'][0];
        if ($resultFeeder) {
            $idAktivitas = $resultFeeder->id_aktivitas;

            $resultMhs = $this->GetListMahasiswa($row->nim, $row->id_sms);
            if (isset($resultMhs['data']) && $resultMhs['data'] !== []) {
                $mhsFeeder = (object)$resultMhs['data'][0];
                $idRegistrasiMahasiswa = $mhsFeeder->id_registrasi_mahasiswa;

                $insert = [
                    'id_aktivitas' => $idAktivitas,
                    'id_registrasi_mahasiswa' => $idRegistrasiMahasiswa,
                    'jenis_peran' => $row->jenis_peran,
                ];

                $resultAnggota = $this->insertAnggotaAktivitasMahasiswa($insert);
                $saveResult = $resultAnggota;
                if ($resultAnggota['error_desc'] != '') {
                    $error_msg = $resultAnggota['error_desc'];
                    $error_count++;

                    $this->SaveFeederLog('InsertAnggotaAktivitasMahasiswa', 'error', 'Insert Anggota Aktivitas Mahasiswa gagal ke feeder', $saveResult);
                } else {
                    $this->SaveFeederLog('InsertAnggotaAktivitasMahasiswa', 'success', 'Insert Anggota Aktivitas Mahasiswa berhasil ke feeder', $saveResult);
                    $resultAnggota = (object)$resultAnggota['data'];

                    $id_anggota = $resultAnggota->id_anggota;
                }
            } else {
                $error_msg = "Error Mahasiswa dengan NIM $row->nim tidak ditemukan di feeder.";
                $error_count++;
            }  
        } else {
            $error_msg = "Error $row->id_aktivitas_feeder tidak ada di feeder";
            $error_count++;
        }

        return (object) array(
            'error_count' => $error_count,
            'error_msg' => $error_msg,
            'id_anggota' => $id_anggota,
        );
    }

    public function syncPembimbingAktivitasMahasiswa($row)
    {
        $error_count = 0;
        $error_msg = "";
        $id_pembimbing_mahasiswa = '';

        //$filterAktivitas = "id_aktivitas='$row->id_aktivitas_feeder'";
        $judul = trim($row->judul);
        $filterAktivitas = "judul LIKE '%$judul%'";
        $result = $this->getListAktivitasMahasiswa($filterAktivitas);
        $resultFeeder = (object)$result['data'][0];
        if ($resultFeeder) {
            $idAktivitas = $resultFeeder->id_aktivitas;

            $resultDosen = $this->getListDosen($row->nidn_dosen);
            if (isset($resultDosen['data']) && $resultDosen['data'] !== []) {
                $dosenFeeder = (object)$resultDosen['data'][0];
                $idDosen = $dosenFeeder->id_dosen;

                $insert = [
                    'id_aktivitas' => $idAktivitas,
                    'id_kategori_kegiatan' => $row->kategori_kegiatan,
                    'id_dosen' => $idDosen,
                    'pembimbing_ke' => $row->urutan
                ];

                Log::error($insert);

                $resultPembimbing = $this->insertBimbingMahasiswa($insert);
                $saveResult = $resultPembimbing;
                if ($resultPembimbing['error_desc'] != '') {
                    $error_msg = $resultPembimbing['error_desc'];
                    $error_count++;

                    $this->SaveFeederLog('InsertBimbingMahasiswa', 'error', 'Insert Bimbing Mahasiswa gagal ke feeder', $saveResult);
                } else {
                    $this->SaveFeederLog('InsertBimbingMahasiswa', 'success', 'Insert Bimbing Mahasiswa berhasil ke feeder', $saveResult);
                    $resultPembimbing = (object)$resultPembimbing['data'];

                    $id_pembimbing_mahasiswa = $resultPembimbing->id_bimbing_mahasiswa;
                }
            }
        } else {
            $error_msg = "Error $row->id_aktivitas_feeder tidak ada di feeder";
            $error_count++;
        }

        return (object) array(
            'error_count' => $error_count,
            'error_msg' => $error_msg,
            'id_pembimbing_mahasiswa' => $id_pembimbing_mahasiswa,
        );
    }

    public function syncPengujiAktivitasMahasiswa($row)
    {
        $error_count = 0;
        $error_msg = "";
        $id_uji = '';

        // $filterAktivitas = "id_aktivitas='$row->id_aktivitas_feeder'";
        $judul = trim($row->judul);
        $filterAktivitas = "judul LIKE '%$judul%'";
        $result = $this->getListAktivitasMahasiswa($filterAktivitas);
        $resultFeeder = (object)$result['data'][0];
        if ($resultFeeder) {
            $idAktivitas = $resultFeeder->id_aktivitas;

            $resultDosen = $this->getListDosen($row->nidn_dosen);
            if (isset($resultDosen['data']) && $resultDosen['data'] !== []) {
                $dosenFeeder = (object)$resultDosen['data'][0];
                $idDosen = $dosenFeeder->id_dosen;

                $insert = [
                    'id_aktivitas' => $idAktivitas,
                    'id_kategori_kegiatan' => $row->kategori_kegiatan,
                    'id_dosen' => $idDosen,
                    'penguji_ke' => $row->urutan
                ];

                $resultPenguji = $this->insertUjiMahasiswa($insert);
                $saveResult = $resultPenguji;
                if ($resultPenguji['error_desc'] != '') {
                    $error_msg = $resultPenguji['error_desc'];
                    $error_count++;

                    $this->SaveFeederLog('InsertUjiMahasiswa', 'error', 'Insert Uji Mahasiswa gagal ke feeder', $saveResult);
                } else {
                    $this->SaveFeederLog('InsertUjiMahasiswa', 'success', 'Insert Uji Mahasiswa berhasil ke feeder', $saveResult);
                    $resultPenguji = (object)$resultPenguji['data'];

                    $id_uji = $resultPenguji->id_uji;
                }
            }
        } else {
            $error_msg = "Error $row->id_aktivitas_feeder tidak ada di feeder";
            $error_count++;
        }

        return (object) array(
            'error_count' => $error_count,
            'error_msg' => $error_msg,
            'id_uji' => $id_uji,
        );
    }

    private function getCountAktivitasMahasiswa($semester, $idProdi, $idJenisAktivitas, $keterangan)
    {
        $filter = "id_semester='$semester' and id_prodi='$idProdi' and id_jenis_aktivitas='$idJenisAktivitas' and keterangan='$keterangan'";
        $getDictionary = new NeoFeeder([
            'act' => 'GetCountAktivitasMahasiswa',
            'filter' => $filter
        ]);

        return $getDictionary->getData();
    }

    private function insertAktivitasMahasiswa($data)
    {
        $getDictionary = new NeoFeeder([
            'act' => 'InsertAktivitasMahasiswa',
            'record' => $data
        ]);

        return $getDictionary->getData();
    }

    private function insertAnggotaAktivitasMahasiswa($data)
    {
        $getDictionary = new NeoFeeder([
            'act' => 'InsertAnggotaAktivitasMahasiswa',
            'record' => $data
        ]);

        return $getDictionary->getData();
    }

    private function insertBimbingMahasiswa($data)
    {
        $getDictionary = new NeoFeeder([
            'act' => 'InsertBimbingMahasiswa',
            'record' => $data
        ]);

        return $getDictionary->getData();
    }

    private function insertUjiMahasiswa($data)
    {
        $getDictionary = new NeoFeeder([
            'act' => 'InsertUjiMahasiswa',
            'record' => $data
        ]);

        return $getDictionary->getData();
    }

    private function getListAktivitasMahasiswa($filter)
    {
        // $filter = "id_aktivitas='$idAktivitasFeeder'";

        $getDictionary = new NeoFeeder([
            'act' => 'GetListAktivitasMahasiswa',
            'filter' => $filter,
        ]);

        return $getDictionary->getData();
    }

    private function getListMahasiswa($nim, $idProdi)
    {
        $filter = "trim(nim)='$nim' and id_prodi='$idProdi'";

        $getDictionary = new NeoFeeder([
            'act' => 'GetListMahasiswa',
            'filter' => $filter,
        ]);

        return $getDictionary->getData();
    }

    private function getListDosen($nidn)
    {
        $filter = "nidn='$nidn'";
        $getDictionary = new NeoFeeder([
            'act' => 'GetListDosen',
            'filter' => $filter,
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