<?php

namespace App\Services;

use App\Http\Resources\AktivitasMahasiswaResource;
use App\Models\AktivitasMahasiswa;
use App\Models\AktivitasMahasiswaPembimbing;
use App\Models\AktivitasMahasiswaPenguji;
use App\Models\AnggotaAktivitasMahasiswa;
use App\Models\Dosen;
use App\Models\HistoryPendidikan;
use App\Models\JenisAktivitasMahasiswa;
use App\Models\Mahasiswa;
use App\Models\Prodi2;
use App\Models\Semester;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\IOFactory;

class AktivitasMahasiswaService {

    public function getData($search, $limit, $offset, $orderBy = '', $orderSort = 'asc', array $filters = [])
    {
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $search = $search ?? '';

        $datas = AktivitasMahasiswa::query()->with(['prodi', 'jenis', 'semester']);
        if (!empty($filters)) {
            $newFilter = collect($filters);
            if ($newFilter->get('semester')) {
                $datas = $datas->whereSemester($newFilter->get('semester'));
            }
            $recordsTotal = $datas->count('id_akt_mhs');
        }

        if ($search) {
            $datas = $datas->where('judul_akt_mhs', 'like', '%'.$search.'%');
        }

        if (!empty($filters)) {
            $datas = $datas->applyFilters($filters);
        }

        $recordsFiltered = $datas->count('id_akt_mhs');

        if ($orderBy) {
            $datas = $datas->orderBy($orderBy, $orderSort);
        }

        $datas = $datas->offset($offset)->limit($limit)->get();

        $items = AktivitasMahasiswaResource::collection($datas);

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    public function getPeserta($id_akt_mhs)
    {

    }

    public function save($data)
    {
        $result = AktivitasMahasiswa::create($data);

        return $result;
    }

    public function insertPeserta($data)
    {
        $result = AnggotaAktivitasMahasiswa::create($data);

        return $result;
    }

    public function insertPembimbing($data)
    {
        $result = AktivitasMahasiswaPembimbing::create($data);

        return $result;
    }

    public function insertPenguji($data)
    {
        $result = AktivitasMahasiswaPenguji::create($data);

        return $result;
    }

    public function update($id, $data)
    {
        $aktivitasMhs = AktivitasMahasiswa::where('id_akt_mhs', $id)->first();

        $aktivitasMhs->update($data);

        return $aktivitasMhs;
    }

    public function delete($id)
    {
        $aktivitasMhs = AktivitasMahasiswa::where('id_akt_mhs', $id)->first();
        $aktivitasMhs->delete();

        AnggotaAktivitasMahasiswa::where('id_akt_mhs', $id)->delete();

        AktivitasMahasiswaPembimbing::where('id_akt_mhs', $id)->delete();

        AktivitasMahasiswaPenguji::where('id_akt_mhs', $id)->delete();

        return true;
    }

    public function deletePeserta($id)
    {
        $pesertaAktivitas = AnggotaAktivitasMahasiswa::where('id_ang_akt_mhs', $id)->first();
        $pesertaAktivitas->delete();

        return true;
    }

    public function deletePembimbing($id)
    {
        $pembimbing = AktivitasMahasiswaPembimbing::where('id_bimb_mhs', $id)->first();
        $pembimbing->delete();

        return true;
    }

    public function deletePenguji($id)
    {
        $penguji = AktivitasMahasiswaPenguji::where('id_uji_mhs', $id)->first();
        $penguji->delete();

        return true;
    }

    public function insertFromExcel($filename)
    {
        try {
            $filePath = storage_path('app/public/aktivitas_mhs/'.$filename);

            $inputFileType = IOFactory::identify($filePath);
            $objReader = IOFactory::createReader($inputFileType);
            $objPHPExcel = $objReader->load($filePath);
            $sheet = $objPHPExcel->getSheet(0);
            $highestRow = $sheet->getHighestRow();
            $highestColumn = $sheet->getHighestColumn();

            $semesterAktif = Semester::aktif()->first();

            $err = '';

            DB::beginTransaction();

            for ($row = 2; $row <= $highestRow; $row++) {
                $rowData = $sheet->rangeToArray('A'.$row.':'.'N'.$row, NULL, TRUE, FALSE);

                if ($rowData[0][0] != '') {
                    $kodeProdi = $rowData[0][1];
                    $jenisAktivitasId = $rowData[0][2];
                    $nim = $rowData[0][3];
                    $nama = $rowData[0][4];
                    $judul = $rowData[0][5];
                    $lokasi = $rowData[0][6];
                    $skTugas = $rowData[0][7];
                    $tglSkTugas = $rowData[0][8];
                    $jenisAnggota = $rowData[0][9];
                    $keterangan = $rowData[0][10];
                    $nidnPembimbing1 = $rowData[0][11];
                    $nidnPenguji1 = $rowData[0][12];
                    $nidnPenguji2 = $rowData[0][13];

                    $nidnPembimbing1 = trim($nidnPembimbing1);
                    $nidnPembimbing1 = str_replace("'","", $nidnPembimbing1);

                    $nidnPenguji1 = trim($nidnPenguji1);
                    $nidnPenguji1 = str_replace("'","", $nidnPenguji1);

                    $nidnPenguji2 = trim($nidnPenguji2);
                    $nidnPenguji2 = str_replace("'","", $nidnPenguji2);

                    if (trim($kodeProdi) == '' && $err == '') $err = 'Program Studi ID untuk '. $nama .' harus diisi';
                    if (trim($jenisAktivitasId) == '' && $err == '') $err = 'Jenis Aktivitas ID untuk '. $nama .' harus diisi';
                    if (trim($nim) == '' && $err == '') $err = 'NIM untuk '. $nama .' harus diisi';
                    if (trim($judul) == '' && $err == '') $err = 'Judul untuk '. $nama .' harus diisi';
                    if (trim($jenisAnggota) == '' && $err == '') $err = 'Jenis Anggota untuk '. $nama .' harus diisi';
                    if (trim($nidnPembimbing1) == '' && $err == '') $err = 'NIDN Pembimbing untuk '. $nama .' harus diisi';
                    if (trim($nidnPenguji1) == '' && $err == '') $err = 'NIDN Penguji 1 untuk '. $nama .' harus diisi';
                    if (trim($nidnPenguji2) == '' && $err == '') $err = 'NIDN Penguji 2 untuk '. $nama .' harus diisi';

                    $existMahasiswa = Mahasiswa::where('nim', $nim)->exists();

                    if (!$existMahasiswa) {
                        $err = 'NIM dengan '.$nim.' tidak tersedia';
                    }

                    if ($err != '') {
                        break;
                    }

                    $existPembimbing = Dosen::where('nidn', $nidnPembimbing1)->exists();
                    if (!$existPembimbing) {
                        $err = 'Pembimbing dengan nidn '.$nidnPembimbing1.' tidak tersedia';
                    }

                    if ($err != '') {
                        break;
                    }

                    $existPenguji1 = Dosen::where('nidn', $nidnPenguji1)->exists();
                    if (!$existPenguji1) {
                        $err = 'Penguji 1 dengan nidn '.$nidnPenguji1.' tidak tersedia';
                    }

                    if ($err != '') {
                        break;
                    }

                    $existPenguji2 = Dosen::where('nidn', $nidnPenguji2)->exists();
                    if (!$existPenguji2) {
                        $err = 'Penguji 2 dengan nidn '.$nidnPenguji2.' tidak tersedia';
                    }

                    if ($err != '') {
                        break;
                    }

                    $mahasiswa = Mahasiswa::where('nim', $nim)->first();

                    $historyPendidikan = HistoryPendidikan::where('id_pd', $mahasiswa->id_pd)
                            ->where('soft_delete', 0)->first();
                
                    if ($historyPendidikan == null) {
                        $err = 'History Pendidikan tidak ditemukan';
                    }

                    if ($err == '') {

                        $prodi = Prodi2::where('kode_prodi', $kodeProdi)->first();
                        $jenisAktivitas = JenisAktivitasMahasiswa::where('id_jns_akt_mhs', $jenisAktivitasId)->first();

                        $insertData = [
                            'id_sms' => $prodi->id_sms,
                            'id_smt' => $semesterAktif->id_semester,
                            'id_jns_akt_mhs' => $jenisAktivitas->id_jns_akt_mhs,
                            'judul_akt_mhs' => $judul,
                            'lokasi_kegiatan' => $lokasi,
                            'sk_tugas' => $skTugas,
                            'tgl_sk_tugas' => $tglSkTugas,
                            'a_komunal' => $jenisAnggota,
                            'ket_akt' => $keterangan,
                            'soft_delete' => 0,
                            'is_ambildata' => 0,
                        ];

                        $aktivitasMhs = AktivitasMahasiswa::create($insertData);

                        AnggotaAktivitasMahasiswa::create([
                            'id_akt_mhs' => $aktivitasMhs->id_akt_mhs,
                            'id_reg_pd' => $historyPendidikan->id_reg_pd,
                            'nm_pd' => $mahasiswa->nm_mhs,
                            'nipd' => $mahasiswa->nim,
                            'jns_peran_mhs' => 3, // peserta
                            'soft_delete' => 0,
                            'last_update' => date('Y-m-d H:i:s')
                        ]);

                        $pembimbing1 = Dosen::where('nidn', $nidnPembimbing1)->first();

                        AktivitasMahasiswaPembimbing::create([
                            'id_akt_mhs' => $aktivitasMhs->id_akt_mhs,
                            'id_sdm' => $pembimbing1->id_sdm,
                            'urutan_promotor' => 1,
                            'id_katgiat' => 110400,
                            'soft_delete' => 0,
                            'a_klaim_bkd' => 0,
                            'a_klaim_pak' => 0,
                            'last_update' => date('Y-m-d H:i:s')
                        ]);

                        // insert penguji
                        $penguji1 = Dosen::where('nidn', $nidnPenguji1)->first();
                        $penguji2 = Dosen::where('nidn', $nidnPenguji2)->first();

                        AktivitasMahasiswaPenguji::create([
                            'id_akt_mhs' => $aktivitasMhs->id_akt_mhs,
                            'id_sdm' => $penguji1->id_sdm,
                            'urutan_uji' => 1,
                            'id_katgiat' => 110500,
                            'soft_delete' => 0,
                            'a_klaim_bkd' => 0,
                            'a_klaim_pak' => 0,
                            'last_update' => date('Y-m-d H:i:s')
                        ]);

                        AktivitasMahasiswaPenguji::create([
                            'id_akt_mhs' => $aktivitasMhs->id_akt_mhs,
                            'id_sdm' => $penguji2->id_sdm,
                            'urutan_uji' => 2,
                            'id_katgiat' => 110500,
                            'soft_delete' => 0,
                            'a_klaim_bkd' => 0,
                            'a_klaim_pak' => 0,
                            'last_update' => date('Y-m-d H:i:s')
                        ]);
                    } else {
                        break;
                    }
                }
            }

            DB::commit();

            if (file_exists(storage_path('app/public/aktivitas_mhs/'.$filename))) {
                unlink(storage_path('app/public/aktivitas_mhs/'.$filename));
            }

            if ($err == '') {
                return [
                    'status' => true,
                    'message' => 'Aktivitas Mahasiswa berhasil di import'
                ];
            } else {
                return [
                    'status' => false,
                    'message' => $err
                ];
            }

        } catch (\Throwable $th) {
            DB::rollBack();

            $errorLog = collect([
                [
                    'file' => $th->getFile(),
                    'line' => $th->getLine(),
                    'code' => $th->getCode(),
                ]
            ])->toArray();

            Log::channel('slack')->error($th->getMessage(), $errorLog);

            $message = app()->environment('production') ? 'Terjadi Error silahkan hubungi Administrator' : $th->getMessage();

            return [
                'status' => false,
                'message' => $message
            ];
        }
    }
}
