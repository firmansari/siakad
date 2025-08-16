<?php 

namespace App\Services;

use App\Models\BobotNilai;
use App\Models\Prodi;
use Illuminate\Support\Collection;

class SkalaNilaiService 
{
    public function getPerPage($search, $limit, $offset, $orderBy = '' , $orderDesc = 'asc', array $filters = [])
    {
        $items = new Collection();
        $recordsTotal = 0;
        $recordsFiltered = 0;

        $datas = BobotNilai::query();
        $datas = $datas->where('soft_delete', 0);

        $recordsTotal = $datas->count('kode_bobot_nilai');

        if ($search) {
            $datas = $datas->where('nilai_huruf', 'like', '%'.$search.'%');
        }

        if (count($filters) > 0) {
            $datas = $datas->applyFilters($filters);
        }

        $recordsFiltered = $datas->count('kode_bobot_nilai');

        if ($orderBy) {
            $datas = $datas->orderBy($orderBy, $orderDesc);
        }
        $datas = $datas->orderBy('id_sms', 'asc')->orderBy('nilai_huruf', 'asc');

        $datas = $datas->offset($offset)->limit($limit)->get();

        $prodis = Prodi::gici()->with('jenjang')->get();
        $prodiCollect = new Collection();
        foreach($prodis as $row) {
            $prodiCollect->push([
                'id_sms' => $row->id_sms,
                'nama_prodi' => $row->jenjang->nm_jenj_didik ." ". $row->nm_lemb
            ]);
        }

        foreach ($datas as $row) {
            $prodiSelected = $prodiCollect->where('id_sms', $row->id_sms)->first();

            $items->push([
                'id' => $row->kode_bobot_nilai,
                'DT_RowId' => 'row_'.$row->kode_bobot_nilai,
                'id_sms' => $row->id_sms,
                'nama_prodi' => $prodiSelected['nama_prodi'],
                'nilai_huruf' => $row->nilai_huruf,
                'nilai_indeks' => (int)$row->nilai_indeks,
                'bobot_nilai_min' => number_format((float)$row->bobot_nilai_min, 2),
                'bobot_nilai_maks' => number_format((float)$row->bobot_nilai_maks, 2),
                'tgl_mulai_efektif' => $row->tgl_mulai_efektif,
                'tgl_akhir_efektif' => $row->tgl_akhir_efektif
            ]);
        }

        return [
            'items' => $items,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered
        ];
    }

    public function insert($data)
    {
        $bobotNilai = BobotNilai::create($data);

        return $bobotNilai;
    }

    public function update($id, $data)
    {
        $bobotNilai = BobotNilai::where('kode_bobot_nilai', $id)->first();

        $bobotNilai->update($data);

        return $bobotNilai;
    }

    public function delete($id)
    {
        $bobotNilai = BobotNilai::where('kode_bobot_nilai', $id)->first();

        $bobotNilai->update([
            'soft_delete' => 1
        ]);

        return true;
    }
}