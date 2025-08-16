<?php

namespace App\Http\Controllers\Akademik;

use App\Exports\MhsNonAktifExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\UpdateRequest;
use App\Models\JadwalKrs;
use App\Models\JadwalPenilaian;
use App\Models\Semester;
use App\Models\TahunAjaran;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller
{
    public function index()
    {
        $semesters = Semester::orderBy('id_semester', 'desc')->get();

        $semesterAktif = Semester::aktif()->first();

        return view('akademik.dashboard', [
            'semesters' => $semesters,
            'semesterAktif' => $semesterAktif,
        ]);
    }

    public function dataTAAktif()
    {
        $item = TahunAjaran::aktif()->first();

        $data = [
            'name' => $item->nm_thn_ajaran,
            'year' => $item->id_thn_ajaran
        ];

        return ResponseFormatter::success($data, 'Data berhasil diload');
    }

    public function dataGrafikMhs(Request $request)
    {
        $currentUser = Auth::user();
        $semester = $request->semester;

        $prodiIds = $currentUser->prodis()->pluck('id_sms')->toArray();

        $filterProdi = '';
        $filterProdiIds = '';
        if (count($prodiIds) > 0) {
            foreach ($prodiIds as $prodiId) {
                $filterProdiIds .= "'$prodiId'".', ';
            }

            $filterProdiIds = rtrim($filterProdiIds, ", ");

            $filterProdi = ' AND a.id_sms IN ('.$filterProdiIds.')';
        }

        $filterLokasi = '';
        if ($currentUser->lokasi != 'Z') {
            $filterLokasi = ' AND c.kode_lokasi = ? ';

            $params = [$semester, $currentUser->lokasi];
        } else {
            $params = [$semester];
        }

        $query = "SELECT a.id_sms, b.jenjang, b.nm_lemb, count(*) as jml 
        FROM reg_pd a
        INNER JOIN prodis b on a.id_sms = b.id_sms
        INNER JOIN tb_mhs c ON a.nipd = c.nim
        WHERE a.mulai_smt=? AND a.soft_delete = 0 ".$filterProdi." ".$filterLokasi." GROUP BY a.id_sms, b.jenjang, b.nm_lemb";

        $results = DB::select($query, $params);

        $results2 = new Collection();
        $totalMhs = 0;
        foreach ($results as $row) {
            $results2->push([
                'prodi' => $row->jenjang.' '.$row->nm_lemb,
                'jml' => $row->jml
            ]);

            $totalMhs += $row->jml;
        }

        $items = new Collection();
        foreach ($results2 as $row) {
            $items->push([
                'prodi' => $row['prodi'],
                'jml' => $row['jml'],
                'persentase' => number_format(($row['jml']/$totalMhs) * 100, 2)
            ]);
        }

        return response()->json([
            'status' => 1,
            'data' => $items
        ]);
    }

    public function dataGrafikDosen(Request $request)
    {
        $semester = $request->semester;
        $tahun = substr($semester, 0, 4);

        $results = DB::select("select id_sms, jenjangprodi, count(*) as jml
        from v_penugasan_dosen where id_thn_ajaran=?
        group by id_sms, jenjangprodi", [$tahun]);

        $results2 = new Collection();
        $totalMhs = 0;
        foreach ($results as $row) {
            $results2->push([
                'prodi' => $row->jenjangprodi,
                'jml' => $row->jml
            ]);

            $totalMhs += $row->jml;
        }

        $items = new Collection();
        foreach ($results2 as $row) {
            $items->push([
                'prodi' => $row['prodi'],
                'jml' => $row['jml'],
                'persentase' => number_format(($row['jml']/$totalMhs) * 100, 2)
            ]);
        }

        return response()->json([
            'status' => 1,
            'data' => $items
        ]);
    }

    public function dataMhsPerStatus(Request $request)
    {
        $currentUser = Auth::user();
        $semester = $request->semester;
        $prodiIds = $currentUser->prodis()->pluck('id_sms')->toArray();
        
        $filterProdi = '';
        $filterProdiIds = '';
        if (count($prodiIds) > 0) {
            foreach ($prodiIds as $prodiId) {
                $filterProdiIds .= "'$prodiId'".', ';
            }

            $filterProdiIds = rtrim($filterProdiIds, ", ");

            $filterProdi = ' AND a.id_sms IN ('.$filterProdiIds.')';
        }

        $filterLokasi = '';
        if ($currentUser->lokasi != 'Z') {
            $filterLokasi = ' AND c.kode_lokasi = ? ';

            $params = [$semester, $currentUser->lokasi];
        } else {
            $params = [$semester];
        }

        $query = "SELECT a.id_sms, b.jenjang, b.nm_lemb, a.mulai_smt, COUNT(*) as jml,
        SUM(IF(a.id_jns_keluar IS NULL,1,0)) AS aktif,
        SUM(IF(a.id_jns_keluar=1,1,0)) AS lulus,
        SUM(IF(a.id_jns_keluar=2,1,0)) AS mutasi,
        SUM(IF(a.id_jns_keluar=3,1,0)) AS dikeluarkan,
        SUM(IF(a.id_jns_keluar=4,1,0)) AS mundur,
        SUM(IF(a.id_jns_keluar=5,1,0)) AS putus,
        SUM(IF(a.id_jns_keluar=6,1,0)) AS wafat,
        SUM(IF(a.id_jns_keluar=7,1,0)) AS hilang,
        SUM(IF(a.id_jns_keluar=5,1,0)) AS lainnya
        FROM reg_pd a
        INNER JOIN prodis b ON a.id_sms = b.id_sms
        INNER JOIN tb_mhs c ON a.nipd = c.nim 
        WHERE a.mulai_smt=? AND a.soft_delete=0 ".$filterProdi." ".$filterLokasi." GROUP BY a.id_sms, b.jenjang, b.nm_lemb, a.mulai_smt";

        $results = DB::select($query, $params);

        return response()->json([
            'status' => 1,
            'data' => $results
        ]);
    }

    public function profile()
    {
        return view('akademik.profile');
    }

    public function updateProfile(UpdateRequest $request)
    {
        $data = $request->getData();

        $user = Auth::user();

        if ($request->hasFile('avatar')) {
            // hapus avatar sebelumnya
            if ($user->avatar) {
                if (Storage::disk('public')->exists($user->avatar)) {
                    Storage::disk('public')->delete($user->avatar);
                }
            }

            $extension = $request->file('avatar')->getClientOriginalExtension();
            $name = 'profile_'.time().'.'.$extension;
            $fileName = $request->file('avatar')->storeAs('profile', $name, 'public');

            $data['avatar'] = $fileName;

        }

        $user->update($data);

        return ResponseFormatter::success(null, 'Data berhasil diupdate');
    }

    public function dataMhsTidakAktif()
    {
        $semesterAktif = Semester::aktif()->first();
        $semesterIds = Semester::where('id_semester', '<=', $semesterAktif->id_semester)
            ->take(2)->orderBy('id_semester', 'desc')->pluck('id_semester')->implode(',');

        $items = DB::select("select count(distinct(a.nipd)) as total_mhs, b.kd_prodi, b.jenjangprodi, b.thn_angkatan
        from reg_pd a
        inner join v_mahasiswa b on a.id_pd = b.id_pd
        where a.soft_delete = 0 and b.id_stt_aktif is null 
        and a.id_reg_pd not in (select vna.id_reg_pd from v_nilai_akhir vna where vna.soft_delete = 0 and vna.id_smt in ($semesterIds))
        and a.mulai_smt <= ?
        group by b.kd_prodi, b.jenjangprodi, b.thn_angkatan 
        order by b.thn_angkatan, b.kd_prodi", [$semesterAktif->id_semester]);

        return response()->json($items);
    }

    public function dataMhsTidakAktifDetail(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->search ?? '';
            $angkatan = $request->angkatan;
            $prodi = $request->prodi;

            $items = new Collection();

            if ($angkatan != '' && $prodi != '') {
                $semesterAktif = Semester::aktif()->first();
                $semesterIds = Semester::where('id_semester', '<=', $semesterAktif->id_semester)
                    ->take(2)->orderBy('id_semester', 'desc')->pluck('id_semester')->implode(',');
    
                $datas = DB::select("select distinct a.id_pd, b.nim, b.nm_mhs, b.kd_prodi, b.jenjangprodi, b.thn_angkatan
                from reg_pd a
                inner join v_mahasiswa b on a.id_pd = b.id_pd
                where a.soft_delete = 0 and b.id_stt_aktif is null 
                and a.id_reg_pd not in (select vna.id_reg_pd from v_nilai_akhir vna where vna.soft_delete = 0 and vna.id_smt in ($semesterIds))
                and a.mulai_smt <= ?
                and b.thn_angkatan = ? and b.kd_prodi = ?
                order by b.nim", [$semesterAktif->id_semester, $angkatan, $prodi]);

                foreach ($datas as $row) {
                    $items->push([
                        'id_pd' => $row->id_pd,
                        'DT_RowId' => 'row_'.$row->id_pd,
                        'nim' => $row->nim,
                        'nm_mhs' => $row->nm_mhs,
                        'kd_prodi' => $row->kd_prodi,
                        'jenjangprodi' => $row->jenjangprodi,
                        'thn_angkatan' => $row->thn_angkatan,
                    ]);
                }
            }
            
            return response()->json([
                'draw' => $request->draw + 1,
                'recordsTotal' => count($items),
                'recordsFiltered' => count($items),
                'data' => $items,
            ]);
        }
    }

    public function dataMhsTidakAktifDetailDownload(Request $request, $title)
    {
        $search = $request->search ?? '';
        $angkatan = $request->angkatan;
        $prodi = $request->prodi;

        $items = new Collection();

        if ($angkatan != '' && $prodi != '') {
            $semesterAktif = Semester::aktif()->first();
            $semesterIds = Semester::where('id_semester', '<=', $semesterAktif->id_semester)
                ->take(2)->orderBy('id_semester', 'desc')->pluck('id_semester')->implode(',');

            $datas = DB::select("select distinct a.id_pd, b.nim, b.nm_mhs, b.kd_prodi, b.jenjangprodi, b.thn_angkatan
            from reg_pd a
            inner join v_mahasiswa b on a.id_pd = b.id_pd
            where a.soft_delete = 0 and b.id_stt_aktif is null 
            and a.id_reg_pd not in (select vna.id_reg_pd from v_nilai_akhir vna where vna.soft_delete = 0 and vna.id_smt in ($semesterIds))
            and a.mulai_smt <= ?
            and b.thn_angkatan = ? and b.kd_prodi = ?
            order by b.nim", [$semesterAktif->id_semester, $angkatan, $prodi]);

            foreach ($datas as $row) {
                $items->push([
                    'id_pd' => $row->id_pd,
                    'DT_RowId' => 'row_'.$row->id_pd,
                    'nim' => $row->nim,
                    'nm_mhs' => $row->nm_mhs,
                    'kd_prodi' => $row->kd_prodi,
                    'jenjangprodi' => $row->jenjangprodi,
                    'thn_angkatan' => $row->thn_angkatan,
                ]);
            }
        }
        $columns = json_decode($request->columns_str);

        $datas = $this->dataPrint($items, $columns);

        return Excel::download(new MhsNonAktifExport($columns, $datas, $request->title), $title);
    }

    private function dataPrint($datas, $columns)
    {
        $items = new Collection();
        foreach ($datas as $index => $row) {
            $itemRow = ['no' => $index + 1];

            foreach ($columns as $kol) {
                $kolom_nm = $kol->field;
                $data = array_merge($itemRow, [
                    "$kolom_nm" => $row[$kol->field]
                ]);
                $itemRow = $data;
            }

            $items->push($itemRow);
        }

        return $items;
    }

    public function test()
    {
        return view('akademik.test');
    }
}
