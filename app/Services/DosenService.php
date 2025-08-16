<?php 

namespace App\Services;

use App\Models\Dosen;
use App\Models\DosenPa;
use App\Models\Mahasiswa;
use App\Models\RegPtk;
use App\Models\TugasDosen;
use App\Models\User;
use App\Models\VwTugasDosen;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DosenService {

    public function getAll($search)
    {
        $datas = Dosen::query();
        $datas = $datas->where('soft_delete', 0);

        if ($search) {
            $datas = $datas->where('nm_sdm', 'like', '%'.$search.'%');
        }

        $datas = $datas->orderBy('nm_sdm')->get();

        return $datas;
    }

    public function getPerPage($search, $limit, $offset, $orderBy = '', $orderSort = 'asc', $status = '', $jk = '', $agama = '')
    {
        $search = $search ?? '';

        $datas = Dosen::query()->with(['agama', 'status']);
        $datas = $datas->where('soft_delete', 0);
        $recordsTotal = $datas->count('id_sdm');

        if ($search) {
            $datas = $datas->where('nm_sdm', 'like', '%'.$search.'%')
                ->orWhere('nidn', '%'.$search.'%');
        }

        if ($status) {
            $filterStatus = explode(",", $status);
            $datas = $datas->whereIn('id_stat_aktif', $filterStatus);
        }

        if ($jk) {
            $filterJk = explode(",", $jk);
            $datas = $datas->whereIn('jk', $filterJk);
        }

        if ($agama) {
            $filterAgama = explode(",", $agama);
            $datas = $datas->whereIn('id_agama', $filterAgama);
        }

        $recordsFiltered = $datas->count('id_sdm');

        if ($orderBy) {
            $datas = $datas->orderBy($orderBy, $orderSort);
        }

        $datas = $datas->offset($offset)->limit($limit)->get();

        $items = new Collection();
        foreach ($datas as $row) {
            $items->push([
                'id' => $row->id_sdm,
                'DT_RowId' => 'row_'.$row->id_sdm,
                'nm_sdm' => $row->nm_sdm,
                'nidn' => $row->nidn,
                'nuptk' => $row->nuptk,
                'nip' => $row->nip,
                'jk' => $row->jk,
                'id_agama' => $row->id_agama,
                'nama_agama' => $row->agama->keterangan,
                'tgl_lahir' => $row->tgl_lahir->translatedFormat('d-M-Y'),
                'status' => $row->status->nm_stat_aktif,
            ]);
        }

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    public function getVwPenugasanDosenPerPage($search, $limit, $offset, $orderBy = '', $orderSort = 'asc', $tahunAjaran = '', $jk = '', $prodi ='')
    {
        $datas = VwTugasDosen::query();
        $datas = $datas->where('id_thn_ajaran', $tahunAjaran);
        $recordsTotal = $datas->count('id_reg_ptk');

        if ($search) {
            $datas = $datas->where('nm_sdm', 'like', '%'.$search.'%');
        }

        $recordsFiltered = $datas->count('id_reg_ptk');

        if ($orderBy) {
            $datas = $datas->orderBy($orderBy, $orderSort);
        }

        $datas = $datas->offset($offset)->limit($limit)->get();

        $items = new Collection();
        foreach ($datas as $row) {
            $items->push([
                'id' => $row->id_reg_ptk,
                'DT_RowId' => 'row_'.$row->id_reg_ptk,
                'nm_sdm' => $row->nm_sdm,
                'nidn' => $row->nidn,
                'jk' => $row->jk,
                'id_thn_ajaran' => $row->id_thn_ajaran,
                'jenjangprodi' => $row->jenjangprodi,
                'no_srt_tgs' => $row->no_srt_tgs,
                'tgl_srt_tgs' => $row->tgl_srt_tgs,
                'tmt_srt_tgs' => $row->tmt_srt_tgs,
                'a_sp_homebase' => $row->a_sp_homebase
            ]);
        }

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    public function getPA($search, $limit, $offset, $orderBy = '', $orderSort = 'asc', array $filters = [])
    {
        $items = new Collection();
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $search = $search ?? '';

        $allWhere = '';
        $queryCount = "SELECT count(a.id) as total 
        FROM tbl_dosenpa a
        INNER JOIN sdm b ON a.id_sdm = b.id_sdm
        INNER JOIN sms c ON a.id_sms = c.id_sms
        INNER JOIN jenjang_pendidikan d ON d.id_jenj_didik = c.id_jenj_didik";

        $allQuery = "SELECT a.id, a.id_sdm, a.id_sms, b.nm_sdm, b.nidn, c.nm_lemb, d.nm_jenj_didik
        FROM tbl_dosenpa a
        INNER JOIN sdm b ON a.id_sdm = b.id_sdm
        INNER JOIN sms c ON a.id_sms = c.id_sms
        INNER JOIN jenjang_pendidikan d ON d.id_jenj_didik = c.id_jenj_didik";

        $extraWhere = $allWhere;
        $recordsTotal = DB::scalar($queryCount);

        if ($search) {
            $extraWhere .= ($extraWhere ? " AND " : ""). "(b.nm_sdm LIKE '%".$search."%' OR b.nidn LIKE '%".$search."%')";
        }

        if (!empty($filters)) {
            $filters = collect($filters);

            if ($filters->get('prodi')) {
                $extraWhere .= ($extraWhere ? " AND " : ""). "(a.id_sms = '".$filters->get('prodi')."')";
            }
        }

        $query = $allQuery;
        if ($extraWhere) $query .= " WHERE ".$extraWhere;

        if ($orderBy) {
            $query .= " ORDER BY ".$orderBy." ".$orderSort;
        } else {
            $query .= " ORDER BY a.nm_sdm";
        }
        $query .= " LIMIT ".$limit." OFFSET ". $offset;

        if ($extraWhere) $queryCount .= " WHERE ".$extraWhere;

        $recordsFiltered = DB::scalar($queryCount);

        $datas = DB::select($query);
        foreach ($datas as $row) {

            $totalMhs = DB::scalar("SELECT count(*) FROM v_mahasiswa 
            WHERE id_stt_aktif is NULL AND dos_pa = ? ", [$row->id_sdm]);

            $items->push([
                'id' => $row->id,
                'DT_RowId' => 'row_'.$row->id,
                'id_sms' => $row->id_sms,
                'id_sdm' => $row->id_sdm,
                'nm_sdm' => $row->nm_sdm,
                'nidn' => $row->nidn,
                'jenjangprodi' => $row->nm_jenj_didik .' '. $row->nm_lemb,
                'total_mahasiswa' => $totalMhs
            ]);
        }

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    public function getPAMhs($id_sdm, $search, $limit, $offset, $orderBy = '', $orderSort = 'asc')
    {
        $items = new Collection();
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $datas = DB::select("SELECT nim, nm_mhs, thn_angkatan, id_pd FROM v_mahasiswa
        WHERE dos_pa = ? AND (nim LIKE ? OR nm_mhs LIKE ?)", [
            $id_sdm,
            '%'.$search.'%',
            '%'.$search.'%'
        ]);

        foreach ($datas as $row) {
            $items->push([
                'id' => $row->id_pd,
                'DT_RowId' => 'row_'.$row->id_pd,
                'nim' => $row->nim,
                'nm_mhs' => $row->nm_mhs,
                'thn_angkatan' => $row->thn_angkatan
            ]);
        }

        $recordsTotal = count($items);
        $recordsFiltered = count($items);

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    public function insert($data)
    {
        $item = Dosen::create($data);

        return [
            'status' => '1',
            'message' => 'Data dosen berhasil ditambahkan',
            'data' => $item
        ];
    }

    public function insertTugas($data)
    {
        $existData = RegPtk::where('id_sdm', $data['id_sdm'])->where('soft_delete', 0)->exists();
        
        if ($existData) {
            return [
                'status' => 0,
                'message' => 'Proses tidak dapat dilanjutkan karena terjadi duplikasi data'
            ];
        } else {
            $item = RegPtk::create($data);

            return [
                'status' => 1,
                'message' => 'Proses penambahan tugas berhasil'
            ];
        }
    }

    public function insertDosenPa($data)
    {
        $existItem = DosenPa::where('id_sdm', $data['id_sdm'])->first();

        if ($existItem) {
            return [
                'status' => 0,
                'message' => 'Data Dosen Pembimbing tidak bisa didaftarkan, karena sudah terdaftar sebagai pembimbing prodi lain.'
            ];
        }

        $item = DosenPa::create($data);

        return [
            'status' => 1,
            'message' => 'Data Dosen Pembimbing Akademik berhasil ditambahkan',
            'data' => $item
        ];
    }

    public function insertDosenPaMhs($id_sdm, $id_pd)
    {
        $mhs = Mahasiswa::where('id_pd', $id_pd)->first();
        if (!$mhs) {
            return [
                'status' => 0,
                'message' => 'Mahasiswa tidak tersedia'
            ];
        }

        $mhs->update(['dos_pa' => $id_sdm]);

        return [
            'status' => 1,
            'message' => 'Mahasiswa berhasil ditambahkan',
        ];
    }

    public function deleteDosenPa($id)
    {
        $item = DosenPa::find($id);
        $item->update([
            'soft_delete' => 1
        ]);
        
        return [
            'status' => 1,
            'message' => 'Data Dosen Pembimbing Akademik berhasil dihapus'
        ];
    }

    public function generateUser($nidn)
    {
        $dosen = Dosen::where('nidn', $nidn)->first();

        if ($dosen->user_id != null) {
            return [
                'status' => 0,
                'message' => 'Tidak bisa generate user, user sudah tersedia',
                'data' => $dosen->id_sdm,
            ];
        }

        $email = $dosen->nidn.'@stiegici.ac.id';
        // if ($dosen->email) {
        //     $email = $dosen->email;
        // }

        $password = Hash::make($dosen->nidn);
        if ($dosen->tgl_lahir) {
            $tglLahir = Carbon::parse($dosen->tgl_lahir)->format('Y-m-d');
            $password = Hash::make($tglLahir);
        }

        $nidn = Str::of($dosen->nidn)->trim();

        $data = [
            'name' => Str::title($dosen->nm_sdm),
            'email' => $email,
            'username' => $nidn,
            'password' => $password,
            'user_type' => 'teacher'
        ];

        try {
            DB::beginTransaction();

            $newUser = User::create($data);
            $dosen->update(['user_id' => $newUser->id]);

            DB::commit();

            return [
                'status' => 1,
                'message' => 'Generate user berhasil',
                'data' => $dosen->id_sdm,
            ];
        } catch (\Throwable $th) {
            return [
                'status' => 0,
                'message' => app()->environment(['production']) ? 'Terjadi error pada saat generate user' : $th->getMessage(),
                'data' => $dosen->id_sdm,
            ];
        }
    }

    public function deleteDosenPaMhs($id_sdm, $id_pd)
    {
        $mhs = Mahasiswa::where('id_pd', $id_pd)->where('dos_pa', $id_sdm)->first();
        if ($mhs == null) {
            return [
                'status' => 0,
                'message' => 'Mahasiswa tidak tersedia.'
            ];
        }

        $mhs->update(['dos_pa' => '']);

        return [
            'status' => 1,
            'message' => 'Mahasiswa berhasil dihapus'
        ];
    }

    public function update($id, $data)
    {
        
    }
}