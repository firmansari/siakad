<?php

namespace App\Services;

use App\Http\Requests\Mahasiswa\StoreBiodataRequest;
use App\Http\Resources\AktivitasMahasiswaResource;
use App\Imports\MahasiswaImport;
use App\Models\AktivitasMahasiswa;
use App\Models\Dosen;
use App\Models\HistoryPendidikan;
use App\Models\Mahasiswa;
use App\Models\Prestasi;
use Exception;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;

class MahasiswaService {

    public function getMhsActive($search, $limit, $offset, $orderBy = '', $orderSort = 'asc', array $filters= [])
    {
        $items = new Collection();
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $search = $search ?? '';
        $search = str_replace("'","", $search);
        $allWhere = '';
        $queryCount = "SELECT count(*) as total FROM v_mahasiswa";
        $allQuery = "SELECT * FROM v_mahasiswa";
        
        $extraWhere = $allWhere;

        $extraWhere .= " id_stt_aktif IS NULL ";
        if ($extraWhere) $queryCount .= " WHERE ".$extraWhere;
        $recordsTotal = DB::scalar($queryCount);

        if ($search) {
            $extraWhere .= ($extraWhere ? " AND " : ""). "(nm_mhs LIKE '%".$search."%' OR nim LIKE '%".$search."%')";
        }

        if (!empty($filters)) {
            $filters = collect($filters);

            if ($filters->get('prodi')) {
                $extraWhere .= ($extraWhere ? " AND " : ""). "(id_sms = '".$filters->get('prodi')."')";
            }

            if ($filters->get('angkatan')) {
                $extraWhere .= ($extraWhere ? " AND " : ""). "(thn_angkatan = '".$filters->get('angkatan')."')";
            }

            if ($filters->get('lokasi')) {
                $extraWhere .= ($extraWhere ? " AND " : ""). "(kode_lokasi = '".$filters->get('lokasi')."')";
            }
        }

        $query = $allQuery;
        if ($extraWhere) $query .= " WHERE ".$extraWhere;

        if ($orderBy) {
            $query .= " ORDER BY ".$orderBy." ".$orderSort;
        } else {
            $query .= " ORDER BY nm_mhs";
        }
        $query .= " LIMIT ".$limit." OFFSET ". $offset;

        if ($extraWhere) {
            $queryCount = "SELECT count(*) as total FROM v_mahasiswa";
            $queryCount .= " WHERE ".$extraWhere;
        }

        $recordsFiltered = DB::scalar($queryCount);
        $datas = DB::select($query);

        foreach ($datas as $row) {
            $dosen_pa = null;
            if ($row->dos_pa) {
                $dosen = Dosen::where('id_sdm', $row->dos_pa)->first();
                if ($dosen) {
                    $dosen_pa = [
                        'id_sdm' => $dosen->id_sdm,
                        'nidn' => $dosen->nidn,
                        'nm_sdm' => $dosen->nm_sdm
                    ];
                }
            }

            $items->push([
                'id' => $row->id_pd,
                'DT_RowId' => 'row_'.$row->id_pd,
                'nim' => $row->nim,
                'nm_mhs' => $row->nm_mhs,
                'id_kelamin' => $row->id_kelamin,
                'tgl_lahir' => $row->tgl_lahir,
                'agama' => $row->agama,
                'thn_angkatan' => $row->thn_angkatan,
                'jenjangprodi' => $row->jenjangprodi,
                'lokasi' => nama_lokasi($row->kode_lokasi),
                'dos_pa' => $row->dos_pa,
                'dosen_pa' => $dosen_pa
            ]);
        }

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    public function getPerPage($search, $limit, $offset, $orderBy = '', $orderSort = 'asc', array $filters= [])
    {
        $items = new Collection();
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $search = $search ?? '';
        $search = str_replace("'","", $search);
        $allWhere = '';
        $queryCount = "SELECT count(*) as total FROM v_mahasiswa";
        $allQuery = "SELECT * FROM v_mahasiswa";
        
        $extraWhere = $allWhere;
        
        if (!empty($filters)) {
            $filters = collect($filters);
            if ($filters->get('lokasi')) {
                $extraWhere .= ($extraWhere ? " AND " : ""). "(kode_lokasi = '".$filters->get('lokasi')."')";
            }
        }

        if ($extraWhere) $queryCount .= " WHERE ".$extraWhere;
        $recordsTotal = DB::scalar($queryCount);

        if ($search) {
            $extraWhere .= ($extraWhere ? " AND " : ""). "(nm_mhs LIKE '%".$search."%' OR nim LIKE '%".$search."%')";
        }

        if (!empty($filters)) {
            $filters = collect($filters);

            if ($filters->get('status')) {
                //$extraWhere .= " id_stt_aktif IS NULL ";
                if ($filters->get('status') == "-1") {
                    $extraWhere .= ($extraWhere ? " AND " : ""). "(id_stt_aktif IS NULL)";
                } else {
                    $extraWhere .= ($extraWhere ? " AND " : ""). "(id_stt_aktif = '".$filters->get('status')."')";
                }
            } 
            // else {
            //     $extraWhere .= ($extraWhere ? " AND " : ""). "(id_stt_aktif IS NULL)";
            // }

            if ($filters->get('prodi')) {
                $extraWhere .= ($extraWhere ? " AND " : ""). "(id_sms = '".$filters->get('prodi')."')";
            }

            if ($filters->get('angkatan')) {
                $extraWhere .= ($extraWhere ? " AND " : ""). "(thn_angkatan = '".$filters->get('angkatan')."')";
            }

            if ($filters->get('jk')) {
                $extraWhere .= ($extraWhere ? " AND " : ""). "(id_kelamin = '".$filters->get('jk')."')";
            }

            if ($filters->get('agama')) {
                $extraWhere .= ($extraWhere ? " AND " : ""). "(id_agama = '".$filters->get('agama')."')";
            }
        }

        $query = $allQuery;
        if ($extraWhere) $query .= " WHERE ".$extraWhere;

        if ($orderBy) {
            $query .= " ORDER BY ".$orderBy." ".$orderSort;
        } else {
            $query .= " ORDER BY nm_mhs";
        }
        $query .= " LIMIT ".$limit." OFFSET ". $offset;

        if ($extraWhere) {
            $queryCount = "SELECT count(*) as total FROM v_mahasiswa";
            $queryCount .= " WHERE ".$extraWhere;
        }

        $recordsFiltered = DB::scalar($queryCount);
        $datas = DB::select($query);

        foreach ($datas as $row) {
            $items->push([
                'id' => $row->id_pd,
                'DT_RowId' => 'row_'.$row->id_pd,
                'nim' => $row->nim,
                'nm_mhs' => $row->nm_mhs,
                'id_kelamin' => $row->id_kelamin,
                'tgl_lahir' => formatTanggal($row->tgl_lahir),
                'agama' => $row->agama,
                'thn_angkatan' => $row->thn_angkatan,
                'jenjangprodi' => $row->jenjangprodi,
                'lokasi' => nama_lokasi($row->kode_lokasi),
                'kode_lokasi' => $row->kode_lokasi,
                'sttaktif' => $row->sttaktif ? $row->sttaktif : 'Aktif',
                'id_stt_aktif' => $row->id_stt_aktif,
            ]);
        }

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    public function getMahasiswaLulus($search, $limit, $offset, $orderBy = '', $orderSort = 'asc', array $filters = [])
    {
        $items = new Collection();
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $search = $search ?? '';
        $search = str_replace("'","", $search);
        $allWhere = '(a.id_stt_aktif IS NOT NULL)';
        $queryCount = "SELECT count(*) as total FROM v_mahasiswa a 
            INNER JOIN reg_pd b ON a.id_pd = b.id_pd AND b.soft_delete = 0";
        $allQuery = "SELECT a.*, b.tgl_keluar, b.sk_yudisium, b.tgl_sk_yudisium, b.no_seri_ijazah, b.ket, b.ipk, b.id_jns_keluar,
            b.id_reg_pd, b.periode_keluar, c.nm_smt as periode_keluar_nm
            FROM v_mahasiswa a 
            INNER JOIN reg_pd b ON a.id_pd = b.id_pd AND b.soft_delete = 0
            LEFT JOIN ref_semester c ON b.periode_keluar = c.id_semester";
        
        $extraWhere = $allWhere;
        
        if (!empty($filters)) {
            $filters = collect($filters);
            if ($filters->get('lokasi')) {
                $extraWhere .= ($extraWhere ? " AND " : ""). "(a.kode_lokasi = '".$filters->get('lokasi')."')";
            }
        }

        if ($extraWhere) $queryCount .= " WHERE ".$extraWhere;
        $recordsTotal = DB::scalar($queryCount);

        if ($search) {
            $extraWhere .= ($extraWhere ? " AND " : ""). "(a.nm_mhs LIKE '%".$search."%' OR a.nim LIKE '%".$search."%')";
        }

        if (!empty($filters)) {
            $filters = collect($filters);

            if ($filters->get('status')) {
                if ($filters->get('status') == "-1") {
                    $extraWhere .= ($extraWhere ? " AND " : ""). "(a.id_stt_aktif IS NOT NULL)";
                } else {
                    $extraWhere .= ($extraWhere ? " AND " : ""). "(a.id_stt_aktif = '".$filters->get('status')."')";
                }
            } 

            if ($filters->get('prodi')) {
                $extraWhere .= ($extraWhere ? " AND " : ""). "(a.id_sms = '".$filters->get('prodi')."')";
            }

            if ($filters->get('angkatan')) {
                $extraWhere .= ($extraWhere ? " AND " : ""). "(a.thn_angkatan = '".$filters->get('angkatan')."')";
            }

            if ($filters->get('jk')) {
                $extraWhere .= ($extraWhere ? " AND " : ""). "(a.id_kelamin = '".$filters->get('jk')."')";
            }

            if ($filters->get('agama')) {
                $extraWhere .= ($extraWhere ? " AND " : ""). "(a.id_agama = '".$filters->get('agama')."')";
            }
        }

        $query = $allQuery;
        if ($extraWhere) $query .= " WHERE ".$extraWhere;

        if ($orderBy) {
            $query .= " ORDER BY ".$orderBy." ".$orderSort;
        } else {
            $query .= " ORDER BY a.nm_mhs";
        }
        $query .= " LIMIT ".$limit." OFFSET ". $offset;

        if ($extraWhere) {
            $queryCount = "SELECT count(*) as total FROM v_mahasiswa a
                INNER JOIN reg_pd b ON a.id_pd = b.id_pd AND b.soft_delete = 0";
            $queryCount .= " WHERE ".$extraWhere;
        }

        $recordsFiltered = DB::scalar($queryCount);
        $datas = DB::select($query);

        foreach ($datas as $row) {
            $items->push([
                'id' => $row->id_pd,
                'DT_RowId' => 'row_'.$row->id_pd,
                'nim' => $row->nim,
                'nm_mhs' => $row->nm_mhs,
                'id_kelamin' => $row->id_kelamin,
                'tgl_lahir' => formatTanggal($row->tgl_lahir),
                'agama' => $row->agama,
                'thn_angkatan' => $row->thn_angkatan,
                'jenjangprodi' => $row->jenjangprodi,
                'lokasi' => nama_lokasi($row->kode_lokasi),
                'kode_lokasi' => $row->kode_lokasi,
                'sttaktif' => $row->sttaktif ? $row->sttaktif : 'Aktif',
                'id_stt_aktif' => $row->id_stt_aktif,
                'tgl_keluar' => $row->tgl_keluar,
                'sk_yudisium' => $row->sk_yudisium,
                'tgl_sk_yudisium' => $row->tgl_sk_yudisium,
                'no_seri_ijazah' => $row->no_seri_ijazah,
                'ket' => $row->ket,
                'ipk' => $row->ipk,
                'id_jns_keluar' => $row->id_jns_keluar,
                'id_reg_pd' => $row->id_reg_pd,
                'periode_keluar' => $row->periode_keluar,
                'periode_keluar_nm' => $row->periode_keluar_nm,
            ]);
        }

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    public function getNoProdi($search, $limit, $offset, $orderBy = '', $orderSort = 'asc', array $filters = [])
    {
        $datas = Mahasiswa::query();
        $datas = $datas->join('tbr_lokasi', [['kode_lokasi', 'kode']]);
        $datas = $datas->where(function ($q) {
            $q->whereRaw("kd_prodi = '' OR kd_prodi is NULL");
        });

        if (!empty($filters)) {
            $filters = collect($filters);
            $filterLokasi = $filters->get('lokasi');

            if ($filterLokasi != 'Z') {
                $datas = $datas->where('kode_lokasi', $filterLokasi);
            }
        }

        $recordsTotal = $datas->count('id_pd');

        if ($search) {
            $datas = $datas->where(function ($q) use ($search) {
                $q->where('nm_mhs', 'like', '%'.$search.'%')
                    ->orWhere('nim', 'like', '%'.$search.'%');
            });
        }

        

        $recordsFiltered = $datas->count('id_pd');

        if ($orderBy) {
            $datas = $datas->orderBy($orderBy, $orderSort);
        }

        $datas = $datas->offset($offset)->limit($limit)->get();

        $items = new Collection();
        foreach ($datas as $row) {
            $items->push([
                'id_pd' => $row->id_pd,
                'DT_RowId' => $row->id_pd,
                'nim' => $row->nim,
                'nm_mhs' => $row->nm_mhs,
                'lokasi' => $row->lokasi
            ]);
        }

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    public function getHistoryPendidikan($nim)
    {
        $items = new Collection();
        $datas = HistoryPendidikan::query()
            ->with(['mahasiswa', 'semester', 'jenis', 'prodi', 'jalur']);
        $datas = $datas->where('soft_delete', 0)->where('nipd', $nim);
        $recordsTotal = $datas->count('id_reg_pd');

        $recordsFiltered = $datas->count('id_reg_pd');

        $datas = $datas->get();
        foreach ($datas as $row) {
            $nm_prodi = '';
            if ($row->prodi) {
                $nm_prodi = $row->prodi->jenjang->nm_jenj_didik.' '.$row->prodi->nm_lemb;
            }
            $items->push([
                'id_reg_pd' => $row->id_reg_pd,
                'id_sms' => $row->id_sms,
                'DT_RowId' => 'row_'.$row->id_reg_pd,
                'nim' => $row->mahasiswa->nim,
                'tgl_masuk_sp' => $row->tgl_masuk_sp->translatedFormat('d-m-Y'),
                'nm_smt' => $row->semester->nm_smt,
                'id_jns_daftar' => $row->id_jns_daftar,
                'nm_jns_daftar' => $row->jenis->nm_jns_daftar,
                'nm_prodi' => $nm_prodi,
                'nm_jalur_masuk' => $row->jalur->nm_jalur_masuk,
                'id_jalur_masuk' => $row->id_jalur_masuk,
                'id_pembiayaan' => $row->id_pembiayaan,
                'sks_diakui' => $row->sks_diakui
            ]);
        }

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    public function getAktivitas($id_reg_pd, $id_smt)
    {
        $datas = DB::select("SELECT b.id_smt, d.nm_smt,
            sum(a.nilai_indeks * c.sks_mk) as nilai_indeks,
            sum(c.sks_mk) as sks_smt,
            (sum(a.nilai_indeks * c.sks_mk) / sum(c.sks_mk)) as ips
            FROM nilai_smt_mhs a
            INNER JOIN kelas_kuliah b ON a.id_kls = b.id_kls
            INNER JOIN matkul c ON c.id_mk = b.id_mk 
            INNER JOIN ref_semester d ON b.id_smt = d.id_semester
            WHERE a.soft_delete = 0 AND a.id_reg_pd=? AND b.id_smt < ?
            GROUP BY b.id_smt, d.nm_smt
            ORDER BY b.id_smt", [
                $id_reg_pd,
                (int)$id_smt
            ]);

        return $datas;
    }

    public function getAktivitasCount($id_reg_pd, $id_smt)
    {
        $count = DB::table(DB::raw("(
            SELECT b.id_smt
            FROM nilai_smt_mhs a
            INNER JOIN kelas_kuliah b ON a.id_kls = b.id_kls
            INNER JOIN matkul c ON c.id_mk = b.id_mk 
            INNER JOIN ref_semester d ON b.id_smt = d.id_semester
            WHERE a.soft_delete = 0 AND a.id_reg_pd = ? AND b.id_smt < ?
            GROUP BY b.id_smt, d.nm_smt
        ) as sub"))
        ->setBindings([$id_reg_pd, (int)$id_smt])
        ->count();

        return $count;
    }

    public function getAktivitas2($id_reg_pd)
    {
        $datas = DB::select("SELECT b.id_smt, d.nm_smt,
            sum(a.nilai_indeks * c.sks_mk) as nilai_indeks,
            sum(c.sks_mk) as sks_smt,
            (sum(a.nilai_indeks * c.sks_mk) / sum(c.sks_mk)) as ips
            FROM nilai_smt_mhs a
            INNER JOIN kelas_kuliah b ON a.id_kls = b.id_kls
            INNER JOIN matkul c ON c.id_mk = b.id_mk 
            INNER JOIN ref_semester d ON b.id_smt = d.id_semester
            WHERE a.soft_delete = 0 AND a.id_reg_pd=?
            GROUP BY b.id_smt, d.nm_smt
            ORDER BY b.id_smt", [
                $id_reg_pd
            ]);

        return $datas;
    }

    public function getPrestasi($id_pd, $search, $limit, $offset, $orderBy = '', $orderSort = 'asc', array $filters = [])
    {
        $search = $search ?? '';

        $datas = Prestasi::query()->with(['tingkat', 'jenis']);
        $datas = $datas->where('soft_delete', 0)->where('id_pd', $id_pd);
        $recordsTotal = $datas->count('id_prestasi');

        if ($search) {
            $datas = $datas->where('nm_prestasi', 'like', '%'.$search.'%');
        }

        $recordsFiltered = $datas->count('id_prestasi');

        if ($orderBy) {
            $datas = $datas->orderBy($orderBy, $orderSort);
        }

        $datas = $datas->offset($offset)->limit($limit)->get();

        $items = new Collection();
        foreach($datas as $row) {
            $items->push([
                'id' => $row->id_prestasi,
                'id_prestasi' => $row->id_prestasi,
                'DT_RowId' => 'row_'.$row->id_prestasi,
                'id_jns_prestasi' => $row->id_jns_prestasi,
                'nm_jns_prestasi' => $row->jenis->nm_jns_prestasi,
                'id_tkt_prestasi' => $row->id_tkt_prestasi,
                'nm_tkt_prestasi' => $row->tingkat->nm_tkt_prestasi,
                'nm_prestasi' => $row->nm_prestasi,
                'thn_prestasi' => $row->thn_prestasi,
                'penyelenggara' => $row->penyelenggara,
                'peringkat' => $row->peringkat,
            ]);
        }

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    public function insertFromExcel($filename)
    {
        //$files = (new MahasiswaImport)->toArray(storage_path('app/public/uploads/'.$filename));

        DB::beginTransaction();
        try {
            $err = '';

            $filePath = storage_path('app/public/uploads/'.$filename);

            $inputFileType = IOFactory::identify($filePath);
            $objReader = IOFactory::createReader($inputFileType);
            $objPHPExcel = $objReader->load($filePath);
            $sheet = $objPHPExcel->getSheet(0);
            $highestRow = $sheet->getHighestRow();
            $highestColumn = $sheet->getHighestColumn();

            $ws = $objPHPExcel->getActiveSheet();

            $currentUser = auth()->user();
            $totalSukses = 0;

            for ($row = 2; $row <= $highestRow; $row++) {
                $rowData = $sheet->rangeToArray('A'. $row . ':' . 'AC'. $row, NULL, TRUE, FALSE);

                if ($rowData[0][0] != '') {
                    $nim = Str::of($rowData[0][1])->trim();
                    $nisn = $rowData[0][2];
                    $nik = Str::of($rowData[0][3])->trim();
                    $nmMhs = Str::of($rowData[0][4])->trim();
                    $tmpLahir = $rowData[0][5];
                    $tglLahir = $rowData[0][6];
                    $idKelamin = Str::of($rowData[0][7])->trim();
                    $noHp = $rowData[0][8];
                    $email = $rowData[0][9];
                    $telpRumah = $rowData[0][10];
                    $anakKe = $rowData[0][11];
                    $anakDari = $rowData[0][12];
                    $idAgama = $rowData[0][13];
                    $kewarganegaraan = $rowData[0][14];
                    $jln = $rowData[0][15];
                    $rt = $rowData[0][16];
                    $rw = $rowData[0][17];
                    $nmDsn = $rowData[0][18];
                    $dsKel = $rowData[0][19];
                    $idWil = $rowData[0][20];
                    $alamatKota = $rowData[0][21];
                    $kodePos = $rowData[0][23] ? (string)$rowData[0][23] : '';
                    $idSttTmpTinggal = $rowData[0][24];
                    $idSttNikah = Str::of($rowData[0][25])->trim();
                    $nmIbuKandung = Str::of($rowData[0][26])->trim();
                    $biayaMasukKuliah = $rowData[0][27];
                    $idBiayaStudi = $rowData[0][28];

                    $dataExist = Mahasiswa::where('nim', $nim)
                        ->where('tgl_lahir', $tglLahir)
                        ->where('nm_ibu_kandung', $nmIbuKandung)
                        ->first();

                    if ($dataExist) {
                        $err = 'Mahasiswa sudah ada di database';
                        throw new Exception($err);
                        break;
                    }

                    $dataInput = [
                        'nim' => $nim,
                        'nisn' => $nisn,
                        'nik' => $nik,
                        'nm_mhs' => $nmMhs,
                        'tmp_lahir' => $tmpLahir,
                        'tgl_lahir' => $tglLahir,
                        'id_kelamin' => $idKelamin,
                        'no_hp' => $noHp,
                        'email' => $email,
                        'telepon_rumah' => $telpRumah,
                        'anak_ke' => $anakKe,
                        'anak_dari' => $anakDari,
                        'id_agama' => $idAgama,
                        'kwn' => $kewarganegaraan,
                        'jln' => $jln,
                        'rt' => $rt,
                        'rw' => $rw,
                        'nm_dsn' => $nmDsn,
                        'ds_kel' => $dsKel,
                        'kelurahan' => $dsKel,
                        'id_wil' => $idWil,
                        'id_wilayah' => $idWil,
                        'alamat_kota' => $alamatKota,
                        'kode_pos' => $kodePos,
                        'id_stt_tmp_tinggal' => $idSttTmpTinggal,
                        'id_stt_nikah' => $idSttNikah,
                        'nm_ibu_kandung' => $nmIbuKandung,
                        'biaya_masuk_kuliah' => $biayaMasukKuliah,
                        'id_biaya_studi' => $idBiayaStudi,
                        'kode_lokasi' => $currentUser->lokasi,
                    ];
                    Log::info($dataInput);
                    $rules = (new StoreBiodataRequest())->rules();

                    $validator = Validator::make($dataInput, $rules);
                    if ($validator->fails()) {
                        $err = $validator->errors()->first();
                        throw new Exception($err);
                        break;
                    }

                    if ($err == '') {
                        $dataInput['id_pd'] = Str::uuid()->toString();
                        $mhs = Mahasiswa::create($dataInput);
                        // DB::table('tb_mhs')->insert($dataInput);
                        $totalSukses++;
                    } 
                }
            }

            // foreach($files[0] as $row) {
            //     if ($row[0]) {
            //         $nim = Str::of($row[1])->trim();
            //         $nisn = $row[2];
            //         $nik = Str::of($row[3])->trim();
            //         $nmMhs = Str::of($row[4])->trim();
            //         $tmpLahir = $row[5];
            //         $tglLahir = $row[6];
            //         $idKelamin = Str::of($row[7])->trim();
            //         $noHp = $row[8];
            //         $email = $row[9];
            //         $telpRumah = $row[10];
            //         $anakKe = $row[11];
            //         $anakDari = $row[12];
            //         $idAgama = $row[13];
            //         $kewarganegaraan = $row[14];
            //         $jln = $row[15];
            //         $rt = $row[16];
            //         $rw = $row[17];
            //         $nmDsn = $row[18];
            //         $dsKel = $row[19];
            //         $idWil = $row[20];
            //         $alamatKota = $row[21];
            //         $kodePos = $row[23] ? (string)$row[23] : '';
            //         $idSttTmpTinggal = $row[24];
            //         $idSttNikah = Str::of($row[25])->trim();
            //         $nmIbuKandung = Str::of($row[26])->trim();
            //         $biayaMasukKuliah = $row[27];
            //         $idBiayaStudi = $row[28];

            //         $dataExist = Mahasiswa::where('nim', $nim)
            //             ->where('tgl_lahir', $tglLahir)
            //             ->where('nm_ibu_kandung', $nmIbuKandung)
            //             ->first();

            //         if ($dataExist) {
            //             $err = 'Mahasiswa sudah ada di database';
            //             throw new Exception($err);
            //             break;
            //         }

            //         $dataInput = [
            //             'nim' => $nim,
            //             'nisn' => $nisn,
            //             'nik' => $nik,
            //             'nm_mhs' => $nmMhs,
            //             'tmp_lahir' => $tmpLahir,
            //             'tgl_lahir' => $tglLahir,
            //             'id_kelamin' => $idKelamin,
            //             'no_hp' => $noHp,
            //             'email' => $email,
            //             'telepon_rumah' => $telpRumah,
            //             'anak_ke' => $anakKe,
            //             'anak_dari' => $anakDari,
            //             'id_agama' => $idAgama,
            //             'kwn' => $kewarganegaraan,
            //             'jln' => $jln,
            //             'rt' => $rt,
            //             'rw' => $rw,
            //             'nm_dsn' => $nmDsn,
            //             'ds_kel' => $dsKel,
            //             'kelurahan' => $dsKel,
            //             'id_wil' => $idWil,
            //             'id_wilayah' => $idWil,
            //             'alamat_kota' => $alamatKota,
            //             'kode_pos' => $kodePos,
            //             'id_stt_tmp_tinggal' => $idSttTmpTinggal,
            //             'id_stt_nikah' => $idSttNikah,
            //             'nm_ibu_kandung' => $nmIbuKandung,
            //             'biaya_masuk_kuliah' => $biayaMasukKuliah,
            //             'id_biaya_studi' => $idBiayaStudi,
            //             'kode_lokasi' => $currentUser->lokasi,
            //         ];
            //         Log::info($dataInput);
            //         $rules = (new StoreBiodataRequest())->rules();

            //         $validator = Validator::make($dataInput, $rules);
            //         if ($validator->fails()) {
            //             $err = $validator->errors()->first();
            //             throw new Exception($err);
            //             break;
            //         }

            //         if ($err == '') {
            //             $dataInput['id_pd'] = Str::uuid()->toString();
            //             $mhs = Mahasiswa::create($dataInput);
            //             // DB::table('tb_mhs')->insert($dataInput);
            //             $totalSukses++;
            //         } 
            //     }
            // }

            // hapus file
            if (file_exists(storage_path('app/public/uploads/'.$filename))) {
                unlink(storage_path('app/public/uploads/'.$filename));
            }
            
            DB::commit();

            return [
                'status' => 1,
                'message' => 'Data Mahasiswa Berhasil di import sebanyak ' . $totalSukses . ' mahasiswa.'
            ];
        } catch (\Throwable $th) {
            DB::rollBack();

            if (Storage::exists('app/public/uploads/'.$filename)) {
                Storage::delete('app/public/uploads/'.$filename);
            }

            return [
                'status' => 0,
                'message' => $th->getMessage()
            ];
        }
    }

    public function insertMhsLulusFromExcel($filename)
    {
        try {
            $filePath = storage_path('app/public/mhs_lulus/'.$filename);
            $inputFileType = IOFactory::identify($filePath);
            $objReader = IOFactory::createReader($inputFileType);
            $objPHPExcel = $objReader->load($filePath);
            $sheet = $objPHPExcel->getSheet(0);
            $highestRow = $sheet->getHighestRow();
            $highestColumn = $sheet->getHighestColumn();
            $err = '';
            $ws = $objPHPExcel->getActiveSheet();

            DB::beginTransaction();

            for ($row = 2; $row <= $highestRow; $row++) {
                $rowData = $sheet->rangeToArray('A'. $row . ':' . 'K'. $row, NULL, TRUE, FALSE);
                if ($rowData[0][0] != '') {
                    $nim = $rowData[0][1];
                    $nama = $rowData[0][2];
                    $idJenisKeluar = $rowData[0][3];
                    $tglKeluar = $rowData[0][4];
                    $idPeriodeKeluar = $rowData[0][5];
                    $keterangan = $rowData[0][6];
                    $skYudisium = $rowData[0][7];
                    $tglSkYudisium = $rowData[0][8];
                    $ipk = $rowData[0][9];
                    $noIjasah = $rowData[0][10];

                    if(trim($nim) == '' && $err == '') $err = 'NIM harus diisi';
                    if(trim($idJenisKeluar) == '' && $err == '') $err = 'Id Jenis Keluar harus diisi';
                    if(trim($tglKeluar) == '' && $err == '') $err = 'Tanggal Keluar harus diisi';
                    if(trim($idPeriodeKeluar) == '' && $err == '') $err = 'Periode Keluar harus diisi';

                    $historyPendidikan = HistoryPendidikan::where('nipd', $nim)
                        ->where('soft_delete', 0);

                    if ($historyPendidikan == null) {
                        $err = "Data dengan nim $nim - $nama tidak tersedia";
                    }

                    if ($err == '') {
                        $ipkInsert = null;
                        if ($idJenisKeluar == 1) {
                            $ipkInsert = str_replace(',', '.', $ipk);
                        }


                        $historyPendidikan->update([
                            'id_jns_keluar' => $idJenisKeluar,
                            'tgl_keluar' => $tglKeluar,
                            'periode_keluar' => $idPeriodeKeluar,
                            'ket' => $keterangan,
                            'sk_yudisium' => $skYudisium,
                            'tgl_sk_yudisium' => $tglSkYudisium,
                            'ipk' => $ipkInsert,
                            'no_seri_ijazah' => $noIjasah,
                        ]);

                        $mahasiswa = Mahasiswa::where('nim', $nim)->first();
                        $mahasiswa->update([
                            'id_stt_aktif' => $idJenisKeluar,
                        ]);
                    } else {
                        break;
                    }
                }
            }

            DB::commit();
            if (file_exists(storage_path('app/public/mhs_lulus/'.$filename))) {
                unlink(storage_path('app/public/mhs_lulus/'.$filename));
            }
    
            if ($err == '') {
                return [
                    'status' => true,
                    'message' => 'Mahasiswa lulus berhasil di import'
                ];
            } else {
                return [
                    'status' => false,
                    'message' => $err
                ];
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $message = app()->environment('production') ? 'Terjadi Error silahkan hubungi Administrator' : $th->getMessage();

            return [
                'status' => false,
                'message' => $message
            ];
        }
    }

    public function exportData($angkatan, $prodi, $sortBy = 'nim', $sortOrder = 'asc')
    {
        $filterProdi = '';
        if ($prodi) {
            $filterProdi = " AND (a.kd_prodi = $prodi) ";
        }

        $datas = DB::select("SELECT a.id_pd, a.nim, a.nik, a.nm_mhs, a.jenjangprodi, b.tgl_masuk_sp, a.sttaktif, b.id_jns_daftar,
            a.biaya_masuk_kuliah, a.id_kelamin as jk, a.tmp_lahir as tempat_lahir, a.tgl_lahir, a.agama, a.thn_masuk, a.thn_angkatan,
            a.lokasi, a.kode_lokasi
            FROM v_mahasiswa a 
            INNER JOIN reg_pd b ON a.id_pd = b.id_pd AND b.soft_delete = 0
            WHERE a.thn_angkatan = ? $filterProdi
            ORDER BY $sortBy $sortOrder", [
                $angkatan
            ]);

        $items = new Collection();

        foreach ($datas as $row) {
            $tanggalMasuk = '';

            if ($row->tgl_masuk_sp) {
                $tanggalMasuk = Carbon::parse($row->tgl_masuk_sp)->translatedFormat('j F Y');
            }

            $tempatLahir = trim($row->tempat_lahir);
            $tempatLahir = Str::title($tempatLahir);

            $tanggalLahir = '';
            if ($row->tgl_lahir) {
                $tanggalLahir = Carbon::parse($row->tgl_lahir)->translatedFormat('j F Y');
            }

            $items->push([
                'id_pd' => $row->id_pd,
                'nim' => $row->nim,
                'nik' => $row->nik,
                'nama' => strtoupper($row->nm_mhs),
                'prodi' => $row->jenjangprodi,
                'tanggal_masuk' => $tanggalMasuk,
                'status' => $row->sttaktif ?? 'Aktif',
                'jenis_pendaftaran' => $row->id_jns_daftar == 1 ? 'Peserta Didik Baru' : 'Pindahan',
                'biaya_masuk' => $row->biaya_masuk_kuliah,
                'jk' => $row->jk,
                'ttl' => $tempatLahir.', '.$tanggalLahir,
                'agama' => $row->agama,
                'lokasi' => $row->lokasi,
            ]);
        }

        return $items;
    }
}