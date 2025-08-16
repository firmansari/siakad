<?php

namespace App\Http\Controllers\Feeder;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\JenisAktivitasMahasiswa;
use App\Models\JenisPendaftaran;
use App\Models\KategoriKegiatan;
use App\Space\NeoFeeder;
use App\Space\ResponseFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class DataMasterController extends Controller
{
    public function index(Request $request)
    {
        return view('feeder.data_master.index');
    }

    public function sync(Request $request)
    {
        $type = $request->type;

        switch ($type) {
            case 'kategori_kegiatan':
                $result = $this->getKategoriKegiatan();

                if (isset($result['data']) && !empty($result['data'])) {
                    $kategoriFeeder = (object)$result['data'];

                    $totalInsert = 0;
                    $totalUpdate = 0;

                    foreach ($kategoriFeeder as $key => $row) {
                        $row = (object)$row;

                        $existKategoriKegiatan = KategoriKegiatan::where('id_katgiat', $row->id_kategori_kegiatan)->exists();
                        if ($existKategoriKegiatan) {
                            KategoriKegiatan::where('id_katgiat', $row->id_kategori_kegiatan)
                                ->update([
                                    'nm_kat' => $row->nama_kategori_kegiatan
                                ]);

                            $totalUpdate++;
                        } else {
                            KategoriKegiatan::create([
                                'id_katgiat' => $row->id_kategori_kegiatan,
                                'nm_kat' => $row->nama_kategori_kegiatan,
                                'id_jns_sdm' => 12,
                                'create_date' => date('Y-m-d H:i:s')
                            ]);

                            $totalInsert++;
                        }
                    }

                    return ResponseFormatter::success(null, "Data berhasil di sync, $totalInsert data baru, $totalUpdate data diperbaharui.");
                } else {
                    return ResponseFormatter::error(null, 'Data tidak ditemukan');
                }

                break;
            case 'list_dosen':
                $result = $this->getListDosen();
                if (isset($result['data']) && !empty($result['data'])) {
                    $listDosen = (object)$result['data'];

                    $totalInsert = 0;
                    $totalUpdate = 0;

                    foreach ($listDosen as $key => $row) {
                        $row = (object)$row;
                        $resultDosen = $this->getDetailDosen($row->id_dosen);
                        if (isset($resultDosen['data']) && !empty($resultDosen['data'])) {
                            $resultDosenFeeder = (object)$resultDosen['data'][0];

                            $rowDosen = (object)$resultDosenFeeder;

                            $jln = substr($rowDosen->jalan, 0, 80);
                            $nidn = trim($rowDosen->nidn);

                            $existSdm = Dosen::where('nidn', $nidn)->exists();
                            if ($existSdm) {
                                Dosen::where('nidn', $nidn)
                                    ->update([
                                        'nm_sdm' => $rowDosen->nama_dosen,
                                        'tmpt_lahir' => $rowDosen->tempat_lahir,
                                        'tgl_lahir' => Carbon::parse($rowDosen->tanggal_lahir)->format('Y-m-d'),
                                        'jk' => $rowDosen->jenis_kelamin,
                                        'id_agama' => $rowDosen->id_agama,
                                        'nidn' => $rowDosen->nidn,
                                        'nuptk' => $rowDosen->nuptk,
                                        'nm_ibu_kandung' => $rowDosen->nama_ibu_kandung,
                                        'nik' => $rowDosen->nik,
                                        'nip' => $rowDosen->nip,
                                        'npwp' => $rowDosen->npwp,
                                        'id_jns_sdm' => $rowDosen->id_jenis_sdm,
                                        'sk_cpns' => $rowDosen->no_sk_cpns,
                                        'tgl_sk_cpns' => $rowDosen->tanggal_sk_cpns,
                                        'sk_angkat' =>  $rowDosen->no_sk_pengangkatan,
                                        'tmt_sk_angkat' => Carbon::parse($rowDosen->mulai_sk_pengangkatan)->format('Y-m-d'),
                                        'id_lemb_angkat' => $rowDosen->id_lembaga_pengangkatan,
                                        'id_sumber_gaji' => $rowDosen->id_sumber_gaji,
                                        'jln' => $jln,
                                        'nm_dsn' => $rowDosen->dusun,
                                        'rt' => $rowDosen->rt,
                                        'rw' => $rowDosen->rw,
                                        'ds_kel' => $rowDosen->ds_kel,
                                        'kode_pos' => $rowDosen->kode_pos,
                                        'id_wil' => $rowDosen->id_wilayah,
                                        'no_tel_rmh' => $rowDosen->telepon,
                                        'no_hp' => $rowDosen->handphone,
                                        'email' => $rowDosen->email,
                                        'stat_kawin' => $rowDosen->status_pernikahan,
                                        'nm_suami_istri' => $rowDosen->nama_suami_istri,
                                        'nip_suami_istri' => $rowDosen->nip_suami_istri,
                                        'tgl_sk_cpns' => $rowDosen->tanggal_mulai_pns ? Carbon::parse($rowDosen->tanggal_mulai_pns)->format('Y-m-d') : null,
                                        'id_pekerjaan_suami_istri' => $rowDosen->id_pekerjaan_suami_istri,
                                        'last_sync' => date('Y-m-d H:i:s'),
                                    ]);
                                $totalUpdate++;
                            } else {
                                Dosen::create([
                                    'id_sdm' => $rowDosen->id_dosen,
                                    'nm_sdm' => $rowDosen->nama_dosen,
                                    'tmpt_lahir' => $rowDosen->tempat_lahir,
                                    'tgl_lahir' => Carbon::parse($rowDosen->tanggal_lahir)->format('Y-m-d'),
                                    'jk' => $rowDosen->jenis_kelamin,
                                    'id_agama' => $rowDosen->id_agama,
                                    'id_stat_aktif' => $rowDosen->id_status_aktif,
                                    'nidn' => $nidn,
                                    'nuptk' => $rowDosen->nuptk,
                                    'nm_ibu_kandung' => $rowDosen->nama_ibu_kandung,
                                    'nik' => $rowDosen->nik,
                                    'nip' => $rowDosen->nip,
                                    'npwp' => $rowDosen->npwp,
                                    'id_jns_sdm' => $rowDosen->id_jenis_sdm,
                                    'sk_cpns' => $rowDosen->no_sk_cpns,
                                    'tgl_sk_cpns' => $rowDosen->tanggal_sk_cpns,
                                    'sk_angkat' =>  $rowDosen->no_sk_pengangkatan,
                                    'tmt_sk_angkat' => Carbon::parse($rowDosen->mulai_sk_pengangkatan)->format('Y-m-d'),
                                    'id_lemb_angkat' => $rowDosen->id_lembaga_pengangkatan,
                                    'id_sumber_gaji' => $rowDosen->id_sumber_gaji,
                                    'jln' => $jln,
                                    'nm_dsn' => $rowDosen->dusun,
                                    'rt' => $rowDosen->rt,
                                    'rw' => $rowDosen->rw,
                                    'ds_kel' => $rowDosen->ds_kel,
                                    'kode_pos' => $rowDosen->kode_pos,
                                    'id_wil' => $rowDosen->id_wilayah,
                                    'no_tel_rmh' => $rowDosen->telepon,
                                    'no_hp' => $rowDosen->handphone,
                                    'email' => $rowDosen->email,
                                    'stat_kawin' => $rowDosen->status_pernikahan,
                                    'nm_suami_istri' => $rowDosen->nama_suami_istri,
                                    'nip_suami_istri' => $rowDosen->nip_suami_istri,
                                    'tgl_sk_cpns' => $rowDosen->tanggal_mulai_pns ? Carbon::parse($rowDosen->tanggal_mulai_pns)->format('Y-m-d') : null,
                                    'id_pekerjaan_suami_istri' => $rowDosen->id_pekerjaan_suami_istri,
                                    'last_sync' => date('Y-m-d H:i:s'),
                                    'soft_delete' => 0,
                                    'csf' => 0,
                                    'mampu_handle_kk' => 0,
                                    'kewarganegaraan' => 'id',
                                    'id_updater' => auth()->user()->id,
                                ]);
                                $totalInsert++;
                            }

                        }
                    }
                    return ResponseFormatter::success(null, "Data berhasil di sync, $totalInsert data baru, $totalUpdate data diperbaharui.");
                } else {
                    return ResponseFormatter::error(null, 'Data tidak ditemukan');
                }

                break;

            case 'list_jenis_akt_mhs':
                $result = $this->getJenisAktivitasMahasiswa();
                if (isset($result['data']) && !empty($result['data'])) {
                    $listJenisAktMhs = (object)$result['data'];

                    $totalInsert = 0;
                    $totalUpdate = 0;

                    foreach ($listJenisAktMhs as $key => $row) {
                        $row = (object)$row;

                        $existData = JenisAktivitasMahasiswa::where('id_jns_akt_mhs', $row->id_jenis_aktivitas_mahasiswa)->exists();
                        if ($existData) {
                            JenisAktivitasMahasiswa::where('id_jns_akt_mhs', $row->id_jenis_aktivitas_mahasiswa)
                                ->update([
                                    'nm_jns_akt_mhs' => $row->nama_jenis_aktivitas_mahasiswa,
                                    'untuk_kampus_merdeka' => $row->untuk_kampus_merdeka,
                                    'last_update' => now(),
                                ]);

                            $totalUpdate++;
                        } else {
                            JenisAktivitasMahasiswa::create([
                                'id_jns_akt_mhs' => $row->id_jenis_aktivitas_mahasiswa,
                                'nm_jns_akt_mhs' => $row->nama_jenis_aktivitas_mahasiswa,
                                'untuk_kampus_merdeka' => $row->untuk_kampus_merdeka,
                                'last_sync' => now(),
                            ]);

                            $totalInsert++;
                        }

                        $existData = DB::select("SELECT * FROM imp_gici.jenis_akt_mhs WHERE id_jns_akt_mhs = ?", [$row->id_jenis_aktivitas_mahasiswa]);
                        if (!empty($existData)) {
                            DB::table('imp_gici.jenis_akt_mhs')
                                ->where('id_jns_akt_mhs', $row->id_jenis_aktivitas_mahasiswa)
                                ->update([
                                    'nm_jns_akt_mhs' => $row->nama_jenis_aktivitas_mahasiswa
                                ]);
                        } else {
                            DB::table('imp_gici.jenis_akt_mhs')
                                ->insert([
                                    'id_jns_akt_mhs' => $row->id_jenis_aktivitas_mahasiswa,
                                    'nm_jns_akt_mhs' => $row->nama_jenis_aktivitas_mahasiswa
                                ]);
                        }
                    }
                    
                    return ResponseFormatter::success(null, "Data berhasil di sync, $totalInsert data baru, $totalUpdate data diperbaharui.");
                } else {
                    return ResponseFormatter::error(null, 'Data tidak ditemukan');
                }

                break;
            case 'jalur_masuk':

                break;
            case 'jenis_daftar':
                $result = $this->getJenisPendaftaran();
                if (isset($result['data']) && !empty($result['data'])) {
                    $dataFeeder = (object)$result['data'];

                    $totalInsert = 0;
                    $totalUpdate = 0;

                    foreach ($dataFeeder as $key => $row) {
                        $row = (object)$row;
                        Log::info($row->id_jenis_daftar);
                        $existData = JenisPendaftaran::where('id_jns_daftar', (int)$row->id_jenis_daftar)->exists();
                        if ($existData) {
                            JenisPendaftaran::where('id_jns_daftar', $row->id_jenis_daftar)
                                ->update([
                                    'nm_jns_daftar' => $row->nama_jenis_daftar,
                                    'u_daftar_sekolah' => $row->untuk_daftar_sekolah,
                                    'last_sync' => now(),
                                ]);

                            $totalUpdate++;
                        } else {
                            JenisPendaftaran::create([
                                'id_jns_daftar' => $row->id_jenis_daftar,
                                'nm_jns_daftar' => $row->nama_jenis_daftar,
                                'u_daftar_sekolah' => $row->untuk_daftar_sekolah,
                                'u_daftar_rombel' => 0,
                                'expired_date' => null,
                                'last_sync' => now(),
                                'csf' => 0,
                            ]);

                            $totalInsert++;
                        }
                    }

                    return ResponseFormatter::success(null, "Data berhasil di sync, $totalInsert data baru, $totalUpdate data diperbaharui.");
                } else {
                    return ResponseFormatter::error(null, 'Data tidak ditemukan');
                }

                break;
            default:
                return ResponseFormatter::error(null, 'Tipe tidak tersedia');

                break;
        }
    }

    private function getJenisAktivitasMahasiswa()
    {
        $getDictionary = new NeoFeeder([
            'act' => 'GetJenisAktivitasMahasiswa',
            'filter' => "",
        ]);
        return $getDictionary->getData();
    }

    private function getKategoriKegiatan()
    {
        $getDictionary = new NeoFeeder([
            'act' => 'GetKategoriKegiatan',
            'filter' => "",
        ]);
        return $getDictionary->getData();
    }

    private function getListDosen()
    {
        $getDictionary = new NeoFeeder([
            'act' => 'GetListDosen',
            'filter' => "id_status_aktif=1",
        ]);
        return $getDictionary->getData();
    }

    private function getDetailDosen($idDosen)
    {
        $getDictionary = new NeoFeeder([
            'act' => 'DetailBiodataDosen',
            'filter' => "id_dosen='$idDosen'",
        ]);
        return $getDictionary->getData();
    }

    private function getJenisPendaftaran()
    {
        $getDictionary = new NeoFeeder([
            'act' => 'GetJenisPendaftaran',
            'filter' => "untuk_daftar_sekolah=1",
        ]);
        return $getDictionary->getData();
    }
}
