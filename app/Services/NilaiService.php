<?php

namespace App\Services;

use App\Imports\NilaiImport;
use App\Models\BobotNilai;
use App\Models\HistoryPendidikan;
use App\Models\JadwalPenilaian;
use App\Models\NilaiDetail;
use App\Models\NilaiSemester;
use App\Models\Semester;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;

class NilaiService
{
    public function jadwalInput()
    {
        return Semester::aktif()->first();
    }

    public function isJadwalInput()
    {
        $semester = Semester::aktif()->first();

        // If no active semester, no schedule.
        if (!$semester) {
            return false;
        }

        // If either date is null, no schedule.
        if (empty($semester->tgl_mulai_nilai) || empty($semester->tgl_selesai_nilai)) {
            return false;
        }

        $sekarang = Carbon::today();

        $tglMulai = Carbon::parse($semester->tgl_mulai_nilai)->startOfDay();
        $tglSelesai = Carbon::parse($semester->tgl_selesai_nilai)->endOfDay();

        return $sekarang->between($tglMulai, $tglSelesai);
    }

    public function isJadwalInputS2()
    {
        $semester = Semester::aktif()->first();

        // If no active semester, no schedule.
        if (!$semester) {
            return false;
        }

        // If either date is null, no schedule.
        if (empty($semester->tgl_mulai_nilai_s2) || empty($semester->tgl_selesai_nilai_s2)) {
            return false;
        }

        $sekarang = Carbon::today();

        $tglMulai = Carbon::parse($semester->tgl_mulai_nilai_s2)->startOfDay();
        $tglSelesai = Carbon::parse($semester->tgl_selesai_nilai_s2)->endOfDay();

        return $sekarang->between($tglMulai, $tglSelesai);
    }

    public function insertOrUpdate($idKls, $data)
    {
        try {
            DB::beginTransaction();

            $idRegPd = $data['id_reg_pd'];
            $idSms = $data['id_sms'];
            $idSmt = $data['id_smt'];
            $idMk = $data['id_mk'];

            foreach($data['bobot'] as $i => $rowBobot) {
                $komponen = $data['komponen'][$i];

                $existNilai = NilaiDetail::where('nim', $data['id_reg_pd'])
                    ->where('id_kls', $idKls)
                    ->where('id_smt', $idSmt)
                    ->where('id_mk', $idMk)
                    ->where('komponen', $komponen)->first();

                $nAbs = ((int)$data['nilai'][$i] * ((int)$rowBobot / 100));
                if ($existNilai) {
                    $dataUpdate = [
                        'nilai' => (int)$data['nilai'][$i],
                        'bobot' => (int)$rowBobot,
                        'nilai_abs' => $nAbs,
                        'uchange' => auth()->user()->username,
                        'dchange' => date('Y-m-d H:i:s')
                    ];

                    NilaiDetail::where('nim', $data['id_reg_pd'])
                    ->where('id_kls', $idKls)
                    ->where('id_smt', $idSmt)
                    ->where('id_mk', $idMk)
                    ->where('komponen', $komponen)->update($dataUpdate);
                } else {
                    $dataInsert = [
                        'nim' => $idRegPd,
                        'id_mk' => $idMk,
                        'id_kls' => $idKls,
                        'id_smt' => $idSmt,
                        'komponen' => $komponen,
                        'nilai' => (int)$data['nilai'][$i],
                        'bobot' => (int)$rowBobot,
                        'nilai_abs' => $nAbs,
                        'ucreate' => auth()->user()->username,
                        'uchange' => '',
                        'dcreate' => date('Y-m-d H:i:s'),
                        'dchange' => date('Y-m-d H:i:s'),
                        'id_sms' => '',
                        'id_sdm' => '',
                    ];

                    NilaiDetail::create($dataInsert);
                }
            }

            $nAngka = NilaiDetail::where('nim', $idRegPd)->where('id_kls', $idKls)->sum('nilai_abs');
            $bobotNilai = BobotNilai::where('id_sms', $idSms)
                ->whereRaw($nAngka . ' >= bobot_nilai_min')
                ->whereRaw($nAngka . ' <= bobot_nilai_maks')
                ->where('soft_delete', 0)->first();

            $nHuruf = $bobotNilai->nilai_huruf;
            $nIndeks = $bobotNilai->nilai_indeks;

            $cpRata = ($data['nilai_cp_1'] + $data['nilai_cp_2'] + $data['nilai_cp_3'] + $data['nilai_cp_4']) / 4;

            NilaiSemester::where('id_kls', $idKls)
                ->where('id_reg_pd', $idRegPd)
                ->where('soft_delete', 0)->update([
                    'nilai_angka' => $nAngka,
                    'nilai_huruf' => $nHuruf,
                    'nilai_indeks' => $nIndeks,
                    'nilai_cp_1' => $data['nilai_cp_1'],
                    'nilai_cp_2' => $data['nilai_cp_2'],
                    'nilai_cp_3' => $data['nilai_cp_3'],
                    'nilai_cp_4' => $data['nilai_cp_4'],
                    'nilai_cp_rata' => $cpRata,
                    'last_update' => date('Y-m-d H:i:s'),
                ]);

            DB::commit();

            return [
                'status' => 1,
                'message' => 'Data berhasil diubah'
            ];
        } catch (\Throwable $th) {
            DB::rollBack();
            return [
                'status' => 0,
                'message' => $th->getMessage()
            ];
        }
    }

    public function massUpdate2($idKls, $idSmt, $idSms, $idMk, $data)
    {
        try {
            DB::beginTransaction();

            foreach ($data['mhs'] as $row) {
                $idRegPd = $row['id'];

                foreach ($row['nilai_detail'] as $rowBobot) {
                    $komponen = $rowBobot['komponen'];
                    $nilai = $rowBobot['nilai'] ?? 0;
                    $bobot = $rowBobot['bobot'];

                    $nAbs = ($nilai * ($bobot / 100));

                    $existNilai = NilaiDetail::where('nim', $idRegPd)
                        ->where('id_kls', $idKls)
                        ->where('id_smt', $idSmt)
                        ->where('id_mk', $idMk)
                        ->where('komponen', $komponen)->first();

                    if ($existNilai) {
                        $dataUpdate = [
                            'nilai' => $nilai,
                            'bobot' => $bobot,
                            'nilai_abs' => $nAbs,
                            'uchange' => auth()->user()->username,
                            'dchange' => date('Y-m-d H:i:s')
                        ];

                        NilaiDetail::where('nim', $idRegPd)
                            ->where('id_kls', $idKls)
                            ->where('id_smt', $idSmt)
                            ->where('id_mk', $idMk)
                            ->where('komponen', $komponen)->update($dataUpdate);
                    } else {
                        $dataInsert = [
                            'nim' => $idRegPd,
                            'id_mk' => $idMk,
                            'id_kls' => $idKls,
                            'id_smt' => $idSmt,
                            'komponen' => $komponen,
                            'nilai' => $nilai,
                            'bobot' => $bobot,
                            'nilai_abs' => $nAbs,
                            'ucreate' => auth()->user()->username,
                            'uchange' => '',
                            'dcreate' => date('Y-m-d H:i:s'),
                            'dchange' => date('Y-m-d H:i:s'),
                            'id_sms' => '',
                            'id_sdm' => '',
                        ];
                        NilaiDetail::create($dataInsert);
                    }
                }

                $nAngka = NilaiDetail::where('nim', $idRegPd)->where('id_kls', $idKls)->sum('nilai_abs');
                $bobotNilai = BobotNilai::where('id_sms', $idSms)
                    ->whereRaw($nAngka . ' >= bobot_nilai_min')
                    ->whereRaw($nAngka . ' <= bobot_nilai_maks')
                    ->where('soft_delete', 0)->first();

                $nHuruf = $bobotNilai->nilai_huruf;
                $nIndeks = $bobotNilai->nilai_indeks;

                $nilaiCp1 = (float)$row['nilai_cp_1'];
                $nilaiCp2 = (float)$row['nilai_cp_2'];
                $nilaiCp3 = (float)$row['nilai_cp_3'];
                $nilaiCp4 = (float)$row['nilai_cp_4'];
                $nilaiCpTotal = $nilaiCp1 + $nilaiCp2 +  $nilaiCp3 +  $nilaiCp4;
                $nilaiCpRata = 0;
                if ($nilaiCpTotal > 0) {
                    $nilaiCpRata = $nilaiCpTotal / 4;
                }

                NilaiSemester::where('id_kls', $idKls)
                    ->where('id_reg_pd', $idRegPd)
                    ->where('soft_delete', 0)->update([
                        'nilai_angka' => $nAngka,
                        'nilai_huruf' => $nHuruf,
                        'nilai_indeks' => $nIndeks,
                        'nilai_cp_1' => $nilaiCp1,
                        'nilai_cp_2' => $nilaiCp2,
                        'nilai_cp_3' => $nilaiCp3,
                        'nilai_cp_4' => $nilaiCp4,
                        'nilai_cp_rata' => $nilaiCpRata,
                    ]);
            }

            DB::commit();

            return [
                'status' => 1,
                'message' => 'Data berhasil diubah'
            ];

        } catch (\Throwable $th) {
            DB::rollBack();
            return [
                'status' => 0,
                'message' => $th->getMessage()
            ];
        }
    }

    public function massUpdate($idKls, $data)
    {
        try {
            DB::beginTransaction();

            $idSms = $data['id_sms'];
            $idSmt = $data['id_smt'];
            $idMk = $data['id_mk'];

            foreach ($data['mhs'] as $iMhs => $row) {
                $idRegPd = $row;

                foreach($data['bobot'][$row] as $i => $rowBobot) {
                    $komponen = $data['komponen'][$row][$i];
                    $nilai = (int)$data['nilai'][$row][$i];
                    $bobot = (int)$rowBobot;

                    $existNilai = NilaiDetail::where('nim', $idRegPd)
                        ->where('id_kls', $idKls)
                        ->where('id_smt', $idSmt)
                        ->where('id_mk', $idMk)
                        ->where('komponen', $komponen)->first();

                    $nAbs = ($nilai * ($bobot / 100));
                    if ($existNilai) {
                        $dataUpdate = [
                            'nilai' => $nilai,
                            'bobot' => $bobot,
                            'nilai_abs' => $nAbs,
                            'uchange' => auth()->user()->username,
                            'dchange' => date('Y-m-d H:i:s')
                        ];

                        NilaiDetail::where('nim', $idRegPd)
                        ->where('id_kls', $idKls)
                        ->where('id_smt', $idSmt)
                        ->where('id_mk', $idMk)
                        ->where('komponen', $komponen)->update($dataUpdate);
                    } else {
                        $dataInsert = [
                            'nim' => $idRegPd,
                            'id_mk' => $idMk,
                            'id_kls' => $idKls,
                            'id_smt' => $idSmt,
                            'komponen' => $komponen,
                            'nilai' => $nilai,
                            'bobot' => $bobot,
                            'nilai_abs' => $nAbs,
                            'ucreate' => auth()->user()->username,
                            'uchange' => '',
                            'dcreate' => date('Y-m-d H:i:s'),
                            'dchange' => date('Y-m-d H:i:s'),
                            'id_sms' => '',
                            'id_sdm' => '',
                        ];
                        NilaiDetail::create($dataInsert);
                    }
                }

                $nAngka = NilaiDetail::where('nim', $idRegPd)->where('id_kls', $idKls)->sum('nilai_abs');
                $bobotNilai = BobotNilai::where('id_sms', $idSms)
                    ->whereRaw($nAngka . ' >= bobot_nilai_min')
                    ->whereRaw($nAngka . ' <= bobot_nilai_maks')
                    ->where('soft_delete', 0)->first();

                $nHuruf = $bobotNilai->nilai_huruf;
                $nIndeks = $bobotNilai->nilai_indeks;

                $nilaiCp1 = (float)$data['nilai_cp_1'][$row];
                $nilaiCp2 = (float)$data['nilai_cp_2'][$row];
                $nilaiCp3 = (float)$data['nilai_cp_3'][$row];
                $nilaiCp4 = (float)$data['nilai_cp_4'][$row];
                $nilaiCpTotal = $nilaiCp1 + $nilaiCp2 +  $nilaiCp3 +  $nilaiCp4;
                $nilaiCpRata = 0;
                if ($nilaiCpTotal > 0) {
                    $nilaiCpRata = $nilaiCpTotal / 4;
                }

                NilaiSemester::where('id_kls', $idKls)
                    ->where('id_reg_pd', $idRegPd)
                    ->where('soft_delete', 0)->update([
                        'nilai_angka' => $nAngka,
                        'nilai_huruf' => $nHuruf,
                        'nilai_indeks' => $nIndeks,
                        'nilai_cp_1' => $nilaiCp1,
                        'nilai_cp_2' => $nilaiCp2,
                        'nilai_cp_3' => $nilaiCp3,
                        'nilai_cp_4' => $nilaiCp4,
                        'nilai_cp_rata' => $nilaiCpRata,
                    ]);
            }

            DB::commit();

            return [
                'status' => 1,
                'message' => 'Data berhasil diubah'
            ];
        } catch (\Throwable $th) {
            DB::rollBack();
            return [
                'status' => 0,
                'message' => $th->getMessage()
            ];
        }
    }

    public function insertFromExcel($filename, $idKls, $idSms, $idSmt, $idMk, $bobots, $komponens)
    {
        try {
            $filePath = storage_path('app/public/nilai/'.$filename);

            $inputFileType = IOFactory::identify($filePath);
            $objReader = IOFactory::createReader($inputFileType);
            $objPHPExcel = $objReader->load($filePath);
            $sheet = $objPHPExcel->getSheet(0);
            $highestRow = $sheet->getHighestRow();
            $highestColumn = $sheet->getHighestColumn();

            $err = '';
            $ws = $objPHPExcel->getActiveSheet();

            $idKlsFromFile = $ws->getCell('A3')->getValue();

            if ($idKlsFromFile != $idKls) {
                $err = 'File template tidak sama dengan kelas ini, silahkan download template.';
            }

            DB::beginTransaction();

            if ($err == '') {
                for ($row = 11; $row <= $highestRow; $row++) {
                    $rowData = $sheet->rangeToArray('A'. $row . ':' . 'Q'. $row, NULL, TRUE, FALSE);
    
                    if ($rowData[0][0] != '') {
                        $nim = $rowData[0][2];
                        $nama = $rowData[0][4];
    
                        if(trim($rowData[0][5]) == '' && $err == '') $err = 'Nilai Absensi untuk '. $nama .' harus diisi';
                        if(trim($rowData[0][6]) == '' && $err == '') $err = 'Nilai Tugas & Kuis untuk '. $nama .' harus diisi';
                        if(trim($rowData[0][7]) == '' && $err == '') $err = 'Nilai UTS untuk '. $nama .' harus diisi';
                        if(trim($rowData[0][8]) == '' && $err == '') $err = 'Nilai UAS untuk '. $nama .' harus diisi';
                        if(trim($rowData[0][12]) == '' && $err == '') $err = 'Nilai Capaian Pembelajaran - Sikap '. $nama .' harus diisi';
                        if(trim($rowData[0][13]) == '' && $err == '') $err = 'Nilai Capaian Pembelajaran - Pengetahuan '. $nama .' harus diisi';
                        if(trim($rowData[0][14]) == '' && $err == '') $err = 'Nilai Capaian Pembelajaran - Keterampilan Umum '. $nama .' harus diisi';
                        if(trim($rowData[0][15]) == '' && $err == '') $err = 'Nilai Capaian Pembelajaran - Keterampilan Khusus '. $nama .' harus diisi';
    
                        if ($err == '') {
                            $idRegPd = $rowData[0][0];
    
                            $mhs = DB::select("SELECT count(a.nipd) as jml FROM reg_pd a
                                INNER JOIN nilai_smt_mhs b ON a.id_reg_pd = b.id_reg_pd
                                WHERE a.soft_delete = 0 AND a.id_reg_pd = ? AND a.nipd = ? AND b.id_kls = ?",
                                [$idRegPd, $nim, $idKls]);
    
                            $jml = (int)$mhs[0]->jml;
    
                            if ($jml > 0) {
                                $regPd = HistoryPendidikan::where('nipd', $nim)->where('soft_delete', 0)->first();
                                if ($regPd) {
                                    foreach($bobots as $i => $k) {
                                        switch($i){
                                            case 0: // Absensi
                                                $nilai = (int)$rowData[0][5];                                                
                                                break;
                                            case 1: // Tugas & Kuis
                                                $nilai = (int)$rowData[0][6];
                                                break;
                                            case 2: // UTS
                                                $nilai = (int)$rowData[0][7];
                                                break;
                                            case 3: // UAS
                                                $nilai = (int)$rowData[0][8];
                                                break;
                                            case 4: // UPM
                                                $nilai = (int)$rowData[0][9];
                                                break;
                                            default:
                                        }
                                        $komponen = $komponens[$i];
                                        $bobot = $bobots[$i];
    
                                        $nAbs = ($nilai * ((int)$bobot / 100));
    
                                        $existNilai = NilaiDetail::where('nim', $idRegPd)
                                            ->where('id_mk', $idMk)
                                            ->where('id_kls', $idKls)
                                            ->where('id_smt', $idSmt)
                                            ->where('komponen', $komponen)->first();
    
                                        if ($existNilai) {
                                            $dataUpdate = [
                                                'nilai' => $nilai,
                                                'bobot' => $bobot,
                                                'nilai_abs' => $nAbs,
                                                'uchange' => auth()->user()->username,
                                                'dchange' => date('Y-m-d H:i:s')
                                            ];
                    
                                            NilaiDetail::where('nim', $idRegPd)
                                                ->where('id_kls', $idKls)
                                                ->where('id_smt', $idSmt)
                                                ->where('id_mk', $idMk)
                                                ->where('komponen', $komponen)->update($dataUpdate);
                                        } else {
                                            $dataInsert = [
                                                'nim' => $idRegPd,
                                                'id_mk' => $idMk,
                                                'id_kls' => $idKls,
                                                'id_smt' => $idSmt,
                                                'komponen' => $komponen,
                                                'nilai' => $nilai,
                                                'bobot' => $bobot,
                                                'nilai_abs' => $nAbs,
                                                'ucreate' => auth()->user()->username,
                                                'uchange' => '',
                                                'dcreate' => date('Y-m-d H:i:s'),
                                                'dchange' => date('Y-m-d H:i:s'),
                                                'id_sms' => '',
                                                'id_sdm' => '',
                                            ];
                                            NilaiDetail::create($dataInsert);
                                        }
                                    }
    
                                    $nAngka = NilaiDetail::where('nim', $idRegPd)->where('id_kls', $idKls)->sum('nilai_abs');
                                    $bobotNilai = BobotNilai::where('id_sms', $idSms)
                                        ->whereRaw($nAngka . ' >= bobot_nilai_min')
                                        ->whereRaw($nAngka . ' <= bobot_nilai_maks')
                                        ->where('soft_delete', 0)->first();
    
                                    if ($bobotNilai) {
                                        $nHuruf = $bobotNilai->nilai_huruf;
                                        $nIndeks = $bobotNilai->nilai_indeks;
                                    } else {
                                        $nHuruf = null;
                                        $nIndeks = null;
                                    }
    
                                    $nilaiCp1 = (float)$rowData[0][12];
                                    $nilaiCp2 = (float)$rowData[0][13];
                                    $nilaiCp3 = (float)$rowData[0][14];
                                    $nilaiCp4 = (float)$rowData[0][15];
                                    $nilaiCpTotal = $nilaiCp1 + $nilaiCp2 +  $nilaiCp3 +  $nilaiCp4;
                                    $nilaiCpRata = 0;
                                    if ($nilaiCpTotal > 0) {
                                        $nilaiCpRata = $nilaiCpTotal / 4;
                                    }
    
                                    NilaiSemester::where('id_kls', $idKls)
                                        ->where('id_reg_pd', $idRegPd)
                                        ->where('soft_delete', 0)->update([
                                            'nilai_angka' => $nAngka,
                                            'nilai_huruf' => $nHuruf,
                                            'nilai_indeks' => $nIndeks,
                                            'nilai_cp_1' => $nilaiCp1,
                                            'nilai_cp_2' => $nilaiCp2,
                                            'nilai_cp_3' => $nilaiCp3,
                                            'nilai_cp_4' => $nilaiCp4,
                                            'nilai_cp_rata' => $nilaiCpRata,
                                        ]);
                                } else {
                                    $err = 'Mahasiswa '.$nama.' tidak tersedia di kelas ini';
                                    break;
                                }
                            } else {
                                $err = 'Mahasiswa '.$nama.' tidak tersedia di kelas ini';
                            }
                        } else {
                            break;
                        }
                    }
                }
            }

            DB::commit();
    
            if (file_exists(storage_path('app/public/nilai/'.$filename))) {
                unlink(storage_path('app/public/nilai/'.$filename));
            }
    
            if ($err == '') {
                return [
                    'status' => true,
                    'message' => 'Nilai berhasil di import'
                ];
            } else {
                return [
                    'status' => false,
                    'message' => $err
                ];
            }

        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error($th);
            $message = app()->environment('production') ? 'Terjadi Error silahkan hubungi Administrator' : $th->getMessage();

            return [
                'status' => false,
                'message' => $message
            ];
        }
    }

    public function setMengulang($idRegPd, $idKls, $status)
    {
        $isMengulang = $status == 1 ? 1 : 0;

        NilaiSemester::where('id_kls', $idKls)
                    ->where('id_reg_pd', $idRegPd)
                    ->where('soft_delete', 0)->update([
                        'is_mengulang' => $isMengulang,
                    ]);

        return [
            'status' => true,
            'message' => 'Mata kuliah berhasil di update'
        ];
    }

    public function getHistoryInputNilai($search, $semester, $lokasi)
    {
        $items = new Collection();
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $search = $search ?? '';

        $datas = DB::select("SELECT a.id, a.id_kls, b.nm_kls, b.id_smt, b.kode_lokasi, c.kode_mk, c.nm_mk,
            a.submit_date, a.user_id, d.name as dosen_name
            from input_nilais a 
            inner join kelas_kuliah b on a.id_kls = b.id_kls
            inner join matkul c on b.id_mk = c.id_mk
            inner join gici_users d on a.user_id = d.id 
            where b.id_smt=? and (d.name like ? or c.nm_mk like ?) AND b.kode_lokasi LIKE ?
            order by a.submit_date desc", [
                $semester,
                '%'.$search.'%',
                '%'.$search.'%',
                '%'.$lokasi.'%'
            ]);

        $recordsFiltered = count($datas);
        $recordsTotal = count($datas);

        return [
            'items' => $datas,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }
}
