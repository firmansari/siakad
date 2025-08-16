<?php

namespace App\Services;

use App\Models\Prodi2;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class UserService
{
    public function getUsers($search, $limit, $offset, $orderBy = '', $orderSort = 'asc', array $filters = [], $userType = 'admin')
    {
        $items = new Collection();
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $datas = User::query()->with(['lokasi_cabang', 'prodis']);

        $datas = $datas->where('user_type', $userType);

        $recordsTotal = $datas->count('id');

        if ($search) {
            $datas = $datas->where('name', 'like', '%'.$search.'%');
        }

        $recordsFiltered = $datas->count('id');

        if ($orderBy) {
            $datas = $datas->orderBy($orderBy, $orderSort);
        }

        $datas = $datas->offset($offset)->limit($limit)->get();
        foreach ($datas as $row) {
            $items->push([
                'id' => $row->id,
                'DT_RowId' => 'row_'.$row->id,
                'username' => $row->username,
                'name' => $row->name,
                'email' => $row->email,
                'status' => $row->is_active_text,
                'is_active' => $row->is_active,
                'priv_admin' => $row->username == 'sysadmin' ? 'Y' : 'N',
                'created_at' => $row->created_at->translatedFormat('d-M-Y H:i'),
                'updated_at' => $row->updated_at->translatedFormat('d-M-Y H:i'),
                'roles' => $row->getRoleNames()->toArray(),
                'lokasi_text' => $row->lokasi_cabang ? $row->lokasi_cabang->lokasi : '',
                'lokasi' => $row->lokasi,
                'dob' => $row->dob ? $row->dob->translatedFormat('Y-m-d') : '',
                'prodis' => $row->prodis ? $row->prodis->toArray() : [],
            ]);
        }

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    public function getMhs($search, $limit, $offset, $orderBy = '', $orderSort = 'asc', array $filters = [])
    {
        $items = new Collection();
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $datas = User::query()->with(['lokasi_cabang', 'mahasiswa']);
        $datas = $datas->where('user_type', 'student');
        if (!empty($filters)) {
            $filters = collect($filters);
            if ($filters->get('prodi')) {
                $kodeProdi = $filters->get('prodi');
                $datas = $datas->whereHas('mahasiswa', function($query) use ($kodeProdi) {
                    $query->whereIn('kd_prodi', $kodeProdi);
                });
            }
        }
        $recordsTotal = $datas->count('id');

        if ($search) {
            $datas = $datas->where('name', 'like', '%'.$search.'%')
                ->orWhere('username', 'like', '%'.$search.'%');
        }

        if (!empty($filters)) {
            $filters = collect($filters);

            if ($filters->get('lokasi')) {
                $datas = $datas->where('lokasi', $filters->get('lokasi'));
            }

            if ($filters->get('prodi')) {
                $kodeProdi = $filters->get('prodi');
                $datas = $datas->whereHas('mahasiswa', function($query) use ($kodeProdi) {
                    $query->whereIn('kd_prodi', $kodeProdi);
                });
            }
        }

        $recordsFiltered = $datas->count('id');

        if ($orderBy) {
            $datas = $datas->orderBy($orderBy, $orderSort);
        }

        $datas = $datas->offset($offset)->limit($limit)->get();
        foreach ($datas as $row) {
            $items->push([
                'id' => $row->id,
                'DT_RowId' => 'row_'.$row->id,
                'username' => $row->username,
                'name' => $row->name,
                'email' => $row->email,
                'status' => $row->is_active_text,
                'is_active' => $row->is_active,
                'created_at' => $row->created_at->translatedFormat('d-M-Y H:i'),
                'updated_at' => $row->updated_at->translatedFormat('d-M-Y H:i'),
                'lokasi_text' => $row->lokasi_cabang ? $row->lokasi_cabang->lokasi : '',
                'lokasi' => $row->lokasi,
                'dob' => $row->dob ? $row->dob->translatedFormat('Y-m-d') : '',
                'kd_prodi' => $row->mahasiswa->kd_prodi,
            ]);
        }

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    public function getMhs2($search, $limit, $offset, $orderBy = '', $orderSort = 'asc', array $filters = [])
    {
        $items = new Collection();
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $kodeProdi = '';

        $lokasi = '';
        $angkatan = '';

        if (!empty($filters)) {
            $filters = collect($filters);
            if ($filters->get('prodi')) {
                $kodeProdi = $filters->get('prodi');
            }
            if ($filters->get('lokasi')) {
                $lokasi = $filters->get('lokasi');
            }
            if ($filters->get('angkatan')) {
                $angkatan = $filters->get('angkatan');
            }
        }

        if ($kodeProdi == '') {
            $prodis = Prodi2::pluck('kode_prodi');
            $kodeProdi = $prodis->implode(", ");
        }

        $q1 = "SELECT count(*) as total FROM gici_users a
        INNER JOIN tb_mhs b ON a.id = b.user_id
        WHERE a.deleted_at is null AND a.lokasi like ? AND b.kd_prodi IN($kodeProdi)";

        $recordsTotal = DB::scalar($q1, [
                $lokasi.'%'
        ]);

        $datas = DB::select("SELECT a.id, a.name, a.username, a.email, a.lokasi, a.updated_at, a.dob,
            b.kd_prodi, a.is_active, b.thn_angkatan
            FROM gici_users a
            INNER JOIN tb_mhs b ON a.id = b.user_id
            WHERE a.deleted_at IS NULL AND a.lokasi LIKE ? AND b.thn_angkatan LIKE ? AND b.kd_prodi IN ($kodeProdi)
            AND (a.name LIKE ? OR a.username LIKE ? OR a.email LIKE ?)
            ORDER BY a.username ASC
            LIMIT ? OFFSET ?", [
                $lokasi.'%',
                $angkatan.'%',
                '%'.$search.'%',
                '%'.$search.'%',
                '%'.$search.'%',
                $limit,
                $offset
        ]);

        $recordsFiltered = DB::scalar("SELECT count(*) as total FROM gici_users a
            INNER JOIN tb_mhs b ON a.id = b.user_id
            WHERE a.deleted_at is null AND a.lokasi LIKE ? AND b.thn_angkatan LIKE ? AND b.kd_prodi IN($kodeProdi)
            AND (a.name LIKE ? OR a.username LIKE ? OR a.email LIKE ?)", [
            $lokasi.'%',
            $angkatan.'%',
            '%'.$search.'%',
            '%'.$search.'%',
            '%'.$search.'%',
        ]);

        foreach ($datas as $row) {
            $items->push([
                'id' => $row->id,
                'DT_RowId' => 'row_'.$row->id,
                'username' => $row->username,
                'name' => $row->name,
                'email' => $row->email,
                'lokasi' => $row->lokasi,
                'lokasi_text' => nama_lokasi($row->lokasi),
                'updated_at' => $row->updated_at,
                'dob' => $row->dob,
                'is_active' => $row->is_active,
                'status' => $row->is_active ? '<span class="badge bg-success">AKTIF</span>' : '<span class="badge bg-secondary">NON AKTIF</span>',
                'prodi' => $row->kd_prodi,
                'thn_angkatan' => $row->thn_angkatan
            ]);
        }

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }
}
