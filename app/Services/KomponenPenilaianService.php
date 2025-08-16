<?php 

namespace App\Services;

use App\Models\Bobot;
use App\Models\BobotIsi;
use App\Models\Prodi;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class KomponenPenilaianService
{
    public function getData($idSms, $tahun) 
    {
        $items = new Collection();

        if ($idSms != '' && $tahun != '') {
            $prodi = Prodi::with(['jenjang'])->where('id_sms', $idSms)->first();
    
            $datas = BobotIsi::where('id_sms', $idSms)->where('tahun', $tahun)->get();
            $bobots = Bobot::orderBy('urutan')->get();
    
            if (count($datas) > 0) {
                $dataItem = [
                    'DT_RowId' => 'row_'.$prodi->id_sms,
                    'id_sms' => $prodi->id_sms,
                    'nama_prodi' => $prodi->jenjang->nm_jenj_didik ." ". $prodi->nm_lemb,
                    'tahun' => $tahun
                ];
                $totalBobot = 0;
                foreach($datas as $row) {
                    foreach($bobots as $rowBobot) {
                        if ($row->kode == $rowBobot->kode) {
                            $dataItem = array_merge($dataItem, [
                                'bobot_'.$rowBobot->kode => [
                                    'kode' => $rowBobot->kode,
                                    'title' => $rowBobot->unsur,
                                    'nilai' => $row->bobot
                                ]
                            ]);
                            $totalBobot += (int)$row->bobot;
                        }
                    }
    
                    $dataItem = array_merge($dataItem, ['total_bobot' => $totalBobot]);
                }
                $items->push($dataItem);

            }
        }

        return [
            'items' => $items,
            'recordsTotal' => count($items),
            'recordsFiltered' => count($items)
        ];
    }

    public function insert($data)
    {
        try {
            DB::beginTransaction();

            foreach ($data['bobot'] as $key => $row) {
                $newData = [
                    'kode' => $data['kode'][$key],
                    'tahun' => $data['tahun'],
                    'bobot' => $row,
                    'id_sms' => $data['id_sms']
                ];
                
                BobotIsi::create($newData);
            }
            DB::commit();
            return [
                'status' => 1,
                'message' => 'Data berhasil ditambahkan'
            ];
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error($th->getMessage());
            return [
                'status' => 0,
                'message' => $th->getMessage()
            ];
        }
    }

    public function update($id, $data)
    {
        try {
            DB::beginTransaction();

            foreach($data['bobot'] as $key => $row) {
                $updateItem = BobotIsi::where('id_sms', $data['id_sms'])
                    ->where('tahun', $data['tahun'])
                    ->where('kode', $data['kode'][$key])
                    ->first();

                $updateItem->bobot = $row;
                $updateItem->save();
            }

            DB::commit();
            return [
                'status' => 1,
                'message' => 'Data berhasil ditambahkan'
            ];
            
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error($th->getMessage());
            return [
                'status' => 0,
                'message' => $th->getMessage()
            ];
        }
    }

    public function delete($id, $tahun)
    {
        BobotIsi::where('id_sms', $id)->where('tahun', $tahun)->delete();

        return true;
    }
}