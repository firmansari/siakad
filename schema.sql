UPDATE tb_mhs SET tgl_masuk = '1970-01-01' WHERE tgl_masuk < '1000-01-01';
UPDATE tb_mhs SET tgl_lulus = '1970-01-01' WHERE tgl_lulus < '1000-01-01';
UPDATE tb_mhs SET tgl_lahir_ayah = '1970-01-01' WHERE tgl_lahir_ayah < '1000-01-01';
UPDATE tb_mhs SET tgl_lahir_ibu = '1970-01-01' WHERE tgl_lahir_ibu < '1000-01-01';
UPDATE tb_mhs SET tgl_lahir_wali = '1970-01-01' WHERE tgl_lahir_wali < '1000-01-01';

UPDATE reg_pd SET tgl_create = '1970-01-01' WHERE tgl_create < '1000-01-01';
UPDATE reg_pd SET last_sync = '1970-01-01' WHERE last_sync < '1000-01-01';
UPDATE reg_pd SET tgl_masuk_sp = '1970-01-01' WHERE tgl_masuk_sp < '1000-01-01';

UPDATE kurikulum_sp SET last_update = '1970-01-01' WHERE last_update < '1000-01-01';
UPDATE kurikulum_sp SET last_sync = '1970-01-01' WHERE last_sync < '1000-01-01';

UPDATE kelas_kuliah SET last_sync = '1970-01-01' WHERE last_sync < '1000-01-01';
UPDATE kelas_kuliah SET tgl_mulai_koas = '1970-01-01' WHERE tgl_mulai_koas < '1000-01-01';
UPDATE kelas_kuliah SET tgl_selesai_koas = '1970-01-01' WHERE tgl_selesai_koas < '1000-01-01';

select tgl_masuk, tgl_lulus, tgl_lahir_ayah, tgl_lahir_ibu, tgl_lahir_wali from tb_mhs;


//
CREATE VIEW `v_mahasiswa`
AS SELECT
   `tb_mhs`.`nim` AS `nim`,
   `tb_mhs`.`pass` AS `pass`,
   `tb_mhs`.`pass2` AS `pass2`,
   `tb_mhs`.`pass_send` AS `pass_send`,
   `tb_mhs`.`id_group` AS `id_group`,
   `tb_mhs`.`id_kelas` AS `id_kelas`,
   `tb_mhs`.`id_grup_keuangan` AS `id_grup_keuangan`,
   `tb_mhs`.`dos_pa` AS `dos_pa`,
   `tb_mhs`.`jenis` AS `jenis`,
   `tb_mhs`.`kd_prodi` AS `kd_prodi`,
   `tb_mhs`.`nm_mhs` AS `nm_mhs`,
   `tb_mhs`.`tmp_lahir` AS `tmp_lahir`,
   `tb_mhs`.`tgl_lahir` AS `tgl_lahir`,
   `tb_mhs`.`id_kelamin` AS `id_kelamin`,
   `tb_mhs`.`id_agama` AS `id_agama`,
   `tb_mhs`.`alamat` AS `alamat`,
   `tb_mhs`.`alamat_kota` AS `alamat_kota`,
   `tb_mhs`.`alamat_id_provinsi` AS `alamat_id_provinsi`,
   `tb_mhs`.`no_hp` AS `no_hp`,
   `tb_mhs`.`email` AS `email`,
   `tb_mhs`.`anak_ke` AS `anak_ke`,
   `tb_mhs`.`anak_dari` AS `anak_dari`,
   `tb_mhs`.`kwn` AS `kwn`,
   `tb_mhs`.`id_stt_nikah` AS `id_stt_nikah`,
   `tb_mhs`.`id_stt_tmp_tinggal` AS `id_stt_tmp_tinggal`,
   `tb_mhs`.`id_stt_kerja` AS `id_stt_kerja`,
   `tb_mhs`.`nm_perusahaan` AS `nm_perusahaan`,
   `tb_mhs`.`almt_perusahaan` AS `almt_perusahaan`,
   `tb_mhs`.`tlp_perusahaan` AS `tlp_perusahaan`,
   `tb_mhs`.`penghasilan` AS `penghasilan`,
   `tb_mhs`.`thn_masuk` AS `thn_masuk`,
   `tb_mhs`.`thn_angkatan` AS `thn_angkatan`,
   `tb_mhs`.`smt_masuk` AS `smt_masuk`,
   `tb_mhs`.`smt_aktif` AS `smt_aktif`,
   `tb_mhs`.`bts_studi` AS `bts_studi`,
   `tb_mhs`.`id_pend_akhir` AS `id_pend_akhir`,
   `tb_mhs`.`tgl_masuk` AS `tgl_masuk`,
   `tb_mhs`.`tgl_lulus` AS `tgl_lulus`,
   `jenis_keluar`.`id_jns_keluar` AS `id_stt_aktif`,
   `tb_mhs`.`id_stt_awal` AS `id_stt_awal`,
   `tb_mhs`.`sks_setara` AS `sks_setara`,
   `tb_mhs`.`nim_asal` AS `nim_asal`,
   `tb_mhs`.`id_pti_asal` AS `id_pti_asal`,
   `tb_mhs`.`id_jenjang_asal` AS `id_jenjang_asal`,
   `tb_mhs`.`id_prodi_asal` AS `id_prodi_asal`,
   `tb_mhs`.`olahraga` AS `olahraga`,
   `tb_mhs`.`olahraga_stt` AS `olahraga_stt`,
   `tb_mhs`.`kesenian` AS `kesenian`,
   `tb_mhs`.`kesenian_stt` AS `kesenian_stt`,
   `tb_mhs`.`slta_jenis` AS `slta_jenis`,
   `tb_mhs`.`slta_jurusan` AS `slta_jurusan`,
   `tb_mhs`.`slta_nama` AS `slta_nama`,
   `tb_mhs`.`slta_alamat` AS `slta_alamat`,
   `tb_mhs`.`id_biaya_studi` AS `id_biaya_studi`,
   `tb_mhs`.`foto1` AS `foto1`,
   `tb_mhs`.`foto2` AS `foto2`,
   `tb_mhs`.`foto3` AS `foto3`,
   `tb_mhs`.`akses_login` AS `akses_login`,
   `tb_mhs`.`akses_frs` AS `akses_frs`,
   `tb_mhs`.`nisn` AS `nisn`,
   `tb_mhs`.`nik` AS `nik`,
   `tb_mhs`.`id_kk` AS `id_kk`,
   `tb_mhs`.`id_sp` AS `id_sp`,
   `tb_mhs`.`jln` AS `jln`,
   `tb_mhs`.`rt` AS `rt`,
   `tb_mhs`.`rw` AS `rw`,
   `tb_mhs`.`nm_dsn` AS `nm_dsn`,
   `tb_mhs`.`ds_kel` AS `ds_kel`,
   `tb_mhs`.`id_wil` AS `id_wil`,
   `tb_mhs`.`kode_pos` AS `kode_pos`,
   `tb_mhs`.`id_alat_transport` AS `id_alat_transport`,
   `tb_mhs`.`telepon_rumah` AS `telepon_rumah`,
   `tb_mhs`.`telepon_seluler` AS `telepon_seluler`,
   `tb_mhs`.`a_terima_kps` AS `a_terima_kps`,
   `tb_mhs`.`no_kps` AS `no_kps`,
   `tb_mhs`.`nm_ayah` AS `nm_ayah`,
   `tb_mhs`.`tgl_lahir_ayah` AS `tgl_lahir_ayah`,
   `tb_mhs`.`id_jenjang_pendidikan_ayah` AS `id_jenjang_pendidikan_ayah`,
   `tb_mhs`.`id_pekerjaan_ayah` AS `id_pekerjaan_ayah`,
   `tb_mhs`.`id_penghasilan_ayah` AS `id_penghasilan_ayah`,
   `tb_mhs`.`id_kebutuhan_khusus_ayah` AS `id_kebutuhan_khusus_ayah`,
   `tb_mhs`.`nm_ibu_kandung` AS `nm_ibu_kandung`,
   `tb_mhs`.`tgl_lahir_ibu` AS `tgl_lahir_ibu`,
   `tb_mhs`.`id_jenjang_pendidikan_ibu` AS `id_jenjang_pendidikan_ibu`,
   `tb_mhs`.`id_penghasilan_ibu` AS `id_penghasilan_ibu`,
   `tb_mhs`.`id_pekerjaan_ibu` AS `id_pekerjaan_ibu`,
   `tb_mhs`.`id_kebutuhan_khusus_ibu` AS `id_kebutuhan_khusus_ibu`,
   `tb_mhs`.`nm_wali` AS `nm_wali`,
   `tb_mhs`.`tgl_lahir_wali` AS `tgl_lahir_wali`,
   `tb_mhs`.`id_jenjang_pendidikan_wali` AS `id_jenjang_pendidikan_wali`,
   `tb_mhs`.`id_pekerjaan_wali` AS `id_pekerjaan_wali`,
   `tb_mhs`.`id_penghasilan_wali` AS `id_penghasilan_wali`,
   `tb_mhs`.`id_pd` AS `id_pd`,
   `tb_mhs`.`biaya_masuk_kuliah` AS `biaya_masuk_kuliah`,
   `ref_agama`.`keterangan` AS `agama`,
   `jenis_keluar`.`ket_keluar` AS `sttaktif`,
   `sms`.`nm_lemb` AS `prodi`,
   `sms`.`id_sms` AS `id_sms`,
   `jenjang_pendidikan`.`nm_jenj_didik` AS `jenjang`,
   `sms`.`id_induk_sms` AS `idfakultas`,concat(convert(`jenjang_pendidikan`.`nm_jenj_didik` using utf8mb4),' ',convert(`sms`.`nm_lemb` using utf8mb4)) AS `jenjangprodi`,
   `sms`.`id_induk_sms` AS `kd_fakultas`,
   `tbr_lokasi`.`lokasi` AS `lokasi`,
   `tb_mhs`.`kode_lokasi` AS `kode_lokasi`,
   `tb_mhs`.`kelurahan` AS `kelurahan`,
   `tb_mhs`.`id_wilayah` AS `id_wilayah`,
   `tb_mhs`.`nama_wilayah` AS `nama_wilayah`,
   `tb_mhs`.`id_negara` AS `id_negara`
FROM (((((`tb_mhs` left join `ref_agama` on((`ref_agama`.`kode` = `tb_mhs`.`id_agama`))) left join `jenis_keluar` on((`tb_mhs`.`id_stt_aktif` = `jenis_keluar`.`id_jns_keluar`))) left join `sms` on((convert(`sms`.`kode_prodi` using utf8mb4) = convert(`tb_mhs`.`kd_prodi` using utf8mb4)))) left join `jenjang_pendidikan` on((`jenjang_pendidikan`.`id_jenj_didik` = `sms`.`id_jenj_didik`))) join `tbr_lokasi` on((`tbr_lokasi`.`kode` = `tb_mhs`.`kode_lokasi`))) where ((`sms`.`id_sp` = '2a09cec8-3d2a-499b-a059-d0e55c5788d0') and (`sms`.`soft_delete` = 0));

CREATE VIEW `v_dosen_kelas`
AS SELECT
   `kelas_kuliah`.`id_smt` AS `id_smt`,
   `sdm`.`nidn` AS `nidn`,
   `sdm`.`nm_sdm` AS `nm_sdm`,
   `matkul`.`kode_mk` AS `kode_mk`,
   `matkul`.`nm_mk` AS `nm_mk`,
   `akt_ajar_dosen`.`id_kls` AS `id_kls`,
   `kelas_kuliah`.`nm_kls` AS `nm_kls`,
   `akt_ajar_dosen`.`jml_tm_renc` AS `rencana`,
   `akt_ajar_dosen`.`jml_tm_real` AS `realisasi`,
   `sms`.`kode_prodi` AS `kode_prodi`,
   `matkul`.`sks_mk` AS `sks_mk`,
   `kelas_kuliah`.`id_mk` AS `id_mk`,
   `kelas_kuliah`.`id_sms` AS `id_sms`,
   `reg_ptk`.`id_sdm` AS `id_sdm`,
   akt_ajar_dosen.is_ambildata,
   akt_ajar_dosen.id_ajar
FROM (((((`akt_ajar_dosen` join `reg_ptk` on((`reg_ptk`.`id_reg_ptk` = `akt_ajar_dosen`.`id_reg_ptk`))) join `sdm` on((convert(`sdm`.`id_sdm` using utf8mb4) = convert(`reg_ptk`.`id_sdm` using utf8mb4)))) join `kelas_kuliah` on((`kelas_kuliah`.`id_kls` = `akt_ajar_dosen`.`id_kls`))) join `matkul` on((`matkul`.`id_mk` = `kelas_kuliah`.`id_mk`))) join `sms` on((`sms`.`id_sms` = `kelas_kuliah`.`id_sms`))) where ((`reg_ptk`.`soft_delete` = 0) and (`akt_ajar_dosen`.`soft_delete` = 0) and (`kelas_kuliah`.`soft_delete` = 0));

CREATE VIEW `v_jadwaldosen`
AS SELECT
   `a`.`id_sdm` AS `id_sdm`,
   `a`.`id_kls` AS `id_kls`,
   `a`.`id_mk` AS `id_mk`,
   `a`.`id_smt` AS `id_smt`,
   `b`.`id_ruang` AS `id_ruang`,
   `b`.`hari` AS `hari`,
   `b`.`jamke` AS `jamke`,
   `b`.`mulai` AS `mulai`,
   `b`.`akhir` AS `akhir`,
   `b`.`id_sms` AS `id_sms`
FROM (`v_dosen_kelas` `a` join `tbl_jadwalkuliah` `b`) where ((`a`.`id_kls` = `b`.`id_kls`) and (`a`.`id_smt` = `b`.`id_smt`) and (`b`.`soft_delete` = 0));

CREATE VIEW `v_kurikulum`
AS SELECT
   `kurikulum_sp`.`id_kurikulum_sp` AS `id_kurikulum_sp`,
   `kurikulum_sp`.`id_sms` AS `id_sms`,
   `kurikulum_sp`.`id_jenj_didik` AS `id_jenj_didik`,
   `kurikulum_sp`.`id_smt` AS `id_smt`,
   `kurikulum_sp`.`nm_kurikulum_sp` AS `nm_kurikulum_sp`,
   `kurikulum_sp`.`jml_sem_normal` AS `jml_sem_normal`,
   `kurikulum_sp`.`jml_sks_lulus` AS `jml_sks_lulus`,
   `kurikulum_sp`.`jml_sks_wajib` AS `jml_sks_wajib`,
   `kurikulum_sp`.`jml_sks_pilihan` AS `jml_sks_pilihan`,
   `kurikulum_sp`.`last_update` AS `last_update`,
   `kurikulum_sp`.`soft_delete` AS `soft_delete`,
   `kurikulum_sp`.`last_sync` AS `last_sync`,
   `kurikulum_sp`.`id_updater` AS `id_updater`,
   `kurikulum_sp`.`csf` AS `csf`,
   `sms`.`nm_lemb` AS `prodi`,
   `jenjang_pendidikan`.`nm_jenj_didik` AS `tingkat`,
   `ref_semester`.`nm_smt` AS `nm_smt`,concat(`jenjang_pendidikan`.`nm_jenj_didik`,' ',`sms`.`nm_lemb`) AS `jenjangprodi`
FROM (((`kurikulum_sp` join `sms` on((convert(`sms`.`id_sms` using utf8mb4) = convert(`kurikulum_sp`.`id_sms` using utf8mb4)))) join `jenjang_pendidikan` on((`jenjang_pendidikan`.`id_jenj_didik` = `sms`.`id_jenj_didik`))) join `ref_semester` on((`ref_semester`.`id_semester` = `kurikulum_sp`.`id_smt`))) where (`kurikulum_sp`.`soft_delete` = 0);

CREATE VIEW `v_lap_keuangan`
AS SELECT
   `a`.`noslip` AS `noslip`,
   `a`.`nim` AS `nim`,
   `b`.`nm_mhs` AS `nm_mhs`,
   `b`.`id_sms` AS `id_sms`,
   `a`.`tgl` AS `tgl`,
   `a`.`jmlsetor` AS `jmlsetor`,
   `a`.`ket` AS `ket`,
   `a`.`id_jns_spp` AS `id_jns_spp`,
   `c`.`keterangan` AS `keterangan`,
   `a`.`kode_lokasi` AS `kode_lokasi`
FROM ((`tbl_setoranmhs` `a` join `v_mahasiswa` `b` on((`a`.`nim` = `b`.`nim`))) join `ref_jenis_pembayaran` `c` on((`a`.`id_jns_spp` = `c`.`id`)));

CREATE VIEW `v_matkul`
AS SELECT
   `matkul`.`id_mk` AS `id_mk`,
   `matkul`.`id_sms` AS `id_sms`,
   `matkul`.`id_jenj_didik` AS `id_jenj_didik`,
   `matkul`.`kode_mk` AS `kode_mk`,
   `matkul`.`nm_mk` AS `nm_mk`,
   `matkul`.`jns_mk` AS `jns_mk`,
   `matkul`.`kel_mk` AS `kel_mk`,
   `matkul`.`sks_mk` AS `sks_mk`,
   `matkul`.`sks_tm` AS `sks_tm`,
   `matkul`.`sks_prak` AS `sks_prak`,
   `matkul`.`sks_prak_lap` AS `sks_prak_lap`,
   `matkul`.`sks_sim` AS `sks_sim`,
   `matkul`.`metode_pelaksanaan_kuliah` AS `metode_pelaksanaan_kuliah`,
   `matkul`.`a_sap` AS `a_sap`,
   `matkul`.`a_silabus` AS `a_silabus`,
   `matkul`.`a_bahan_ajar` AS `a_bahan_ajar`,
   `matkul`.`acara_prak` AS `acara_prak`,
   `matkul`.`a_diktat` AS `a_diktat`,
   `matkul`.`tgl_mulai_efektif` AS `tgl_mulai_efektif`,
   `matkul`.`tgl_akhir_efektif` AS `tgl_akhir_efektif`,
   `matkul`.`last_update` AS `last_update`,
   `matkul`.`soft_delete` AS `soft_delete`,
   `matkul`.`last_sync` AS `last_sync`,
   `matkul`.`id_updater` AS `id_updater`,
   `matkul`.`csf` AS `csf`,
   `ref_matkul_jenis`.`keterangan` AS `jenis`,
   `ref_matkul_kel`.`keterangan` AS `kelompok`,
   `sms`.`nm_lemb` AS `prodi`,
   `jenjang_pendidikan`.`nm_jenj_didik` AS `jenjang`,concat(`jenjang_pendidikan`.`nm_jenj_didik`,' ',`sms`.`nm_lemb`) AS `jenjangprodi`
FROM ((((`matkul` left join `ref_matkul_jenis` on((`ref_matkul_jenis`.`kode` = `matkul`.`jns_mk`))) left join `ref_matkul_kel` on((`ref_matkul_kel`.`kode` = `matkul`.`kel_mk`))) join `sms` on((convert(`sms`.`id_sms` using utf8mb4) = convert(`matkul`.`id_sms` using utf8mb4)))) join `jenjang_pendidikan` on((`jenjang_pendidikan`.`id_jenj_didik` = `matkul`.`id_jenj_didik`))) where (`matkul`.`soft_delete` = 0);

CREATE VIEW `v_nilai_akhir`
AS SELECT
   `a`.`id_kls` AS `id_kls`,
   `b`.`nm_kls` AS `nm_kls`,
   `a`.`id_reg_pd` AS `id_reg_pd`,
   `a`.`asal_data` AS `asal_data`,
   `a`.`nilai_angka` AS `nilai_angka`,
   `a`.`nilai_huruf` AS `nilai_huruf`,
   `a`.`nilai_indeks` AS `nilai_indeks`,
   `a`.`last_update` AS `last_update`,
   `a`.`soft_delete` AS `soft_delete`,
   `a`.`last_sync` AS `last_sync`,
   `a`.`id_updater` AS `id_updater`,
   `a`.`csf` AS `csf`,
   `b`.`id_sms` AS `id_sms`,
   `b`.`id_smt` AS `id_smt`,
   `b`.`id_mk` AS `id_mk`,
   `c`.`sks_mk` AS `sks_mk`,
   `c`.`kode_mk` AS `kode_mk`,
   `c`.`nm_mk` AS `nm_mk`
   a.is_ambildata,
   a.is_mengulang
FROM ((`nilai_smt_mhs` `a` join `kelas_kuliah` `b` on((`b`.`id_kls` = `a`.`id_kls`))) join `matkul` `c` on((`c`.`id_mk` = `b`.`id_mk`))) where (`a`.`soft_delete` in (0,9,8));

CREATE VIEW `v_penugasan_dosen`
AS SELECT
   `c`.`id_sdm` AS `id_sdm`,
   `c`.`nm_sdm` AS `nm_sdm`,
   `c`.`nidn` AS `nidn`,
   `c`.`jk` AS `jk`,
   `a`.`id_thn_ajaran` AS `id_thn_ajaran`,
   `b`.`no_srt_tgs` AS `no_srt_tgs`,
   `b`.`tgl_srt_tgs` AS `tgl_srt_tgs`,
   `b`.`tmt_srt_tgs` AS `tmt_srt_tgs`,
   `b`.`id_reg_ptk` AS `id_reg_ptk`,
   `a`.`a_sp_homebase` AS `a_sp_homebase`,
   `e`.`nm_jenj_didik` AS `nm_jenj_didik`,
   `d`.`nm_lemb` AS `prodi`,
   `d`.`id_sms` AS `id_sms`,concat(`e`.`nm_jenj_didik`,' ',`d`.`nm_lemb`) AS `jenjangprodi`
FROM ((((`keaktifan_ptk` `a` join `reg_ptk` `b` on((`b`.`id_reg_ptk` = `a`.`id_reg_ptk`))) join `sdm` `c` on((convert(`c`.`id_sdm` using utf8mb4) = convert(`b`.`id_sdm` using utf8mb4)))) left join `sms` `d` on((convert(`d`.`id_sms` using utf8mb4) = convert(`b`.`id_sms` using utf8mb4)))) left join `jenjang_pendidikan` `e` on((`e`.`id_jenj_didik` = `d`.`id_jenj_didik`))) where (`c`.`soft_delete` = 0);

CREATE VIEW `v_pkd`
AS SELECT
   distinct `tbl_rating_pkd`.`id_sdm` AS `id_sdm`,
   `tbl_rating_pkd`.`id_uvote` AS `id_uvote`,
   `tbl_rating_pkd`.`jenis` AS `jenis`,
   `tbl_rating_pkd`.`id_smt` AS `id_smt`
FROM `tbl_rating_pkd`;


-- insert ke tabel prodis dari sms

INSERT INTO prodis(id_sms, nm_lemb, jenjang, smt_mulai, kode_prodi, sk_selenggara, tgl_sk_selenggara, sks_lulus, created_at)
VALUES('2dd2f7bf-66ec-49d4-86cf-224863b12f16', 'Manajemen', 'S1', '20051', '61201', '3534/D/T/K-IV/2010', '2010-08-23', 144, now());

INSERT INTO prodis(id_sms, nm_lemb, jenjang, smt_mulai, kode_prodi, sk_selenggara, tgl_sk_selenggara, sks_lulus, created_at)
VALUES('3aa441e1-ab51-4b52-b092-1bfe44f11270', 'Akuntansi', 'S1', '20051', '62201', '3535/D/T/K-IV/2010', '2010-08-23', 144, now());

INSERT INTO prodis(id_sms, nm_lemb, jenjang, smt_mulai, kode_prodi, sk_selenggara, tgl_sk_selenggara, sks_lulus, created_at)
VALUES('db8842d1-73f4-4ef4-827a-93e5c038a4e7', 'Manajemen', 'S2', '20202', '61101', '1206/M/2020', '2020-12-30', 36, now());

INSERT INTO prodis(id_sms, nm_lemb, jenjang, smt_mulai, kode_prodi, sk_selenggara, tgl_sk_selenggara, sks_lulus, created_at)
VALUES('e5f6bb94-8b39-40b3-818b-7b5aa11744d7', 'Manajemen Pemasaran', 'D3', '20131', '61404', '165/D/O/2005', '2005-10-31', 108, now());



CREATE VIEW `v_kurikulum`
AS SELECT
   `kurikulum_sp`.`id_kurikulum_sp` AS `id_kurikulum_sp`,
   `kurikulum_sp`.`id_sms` AS `id_sms`,
   `kurikulum_sp`.`id_jenj_didik` AS `id_jenj_didik`,
   `kurikulum_sp`.`id_smt` AS `id_smt`,
   `kurikulum_sp`.`nm_kurikulum_sp` AS `nm_kurikulum_sp`,
   `kurikulum_sp`.`jml_sem_normal` AS `jml_sem_normal`,
   `kurikulum_sp`.`jml_sks_lulus` AS `jml_sks_lulus`,
   `kurikulum_sp`.`jml_sks_wajib` AS `jml_sks_wajib`,
   `kurikulum_sp`.`jml_sks_pilihan` AS `jml_sks_pilihan`,
   `kurikulum_sp`.`last_update` AS `last_update`,
   `kurikulum_sp`.`soft_delete` AS `soft_delete`,
   `kurikulum_sp`.`last_sync` AS `last_sync`,
   `kurikulum_sp`.`id_updater` AS `id_updater`,
   `kurikulum_sp`.`csf` AS `csf`,
   `kurikulum_sp`.`is_active` AS `is_active`,
   `sms`.`nm_lemb` AS `prodi`,
   `jenjang_pendidikan`.`nm_jenj_didik` AS `tingkat`,
   `ref_semester`.`nm_smt` AS `nm_smt`,concat(`jenjang_pendidikan`.`nm_jenj_didik`,' ',`sms`.`nm_lemb`) AS `jenjangprodi`
FROM (((`kurikulum_sp` join `sms` on((convert(`sms`.`id_sms` using utf8mb4) = convert(`kurikulum_sp`.`id_sms` using utf8mb4)))) join `jenjang_pendidikan` on((`jenjang_pendidikan`.`id_jenj_didik` = `sms`.`id_jenj_didik`))) join `ref_semester` on((`ref_semester`.`id_semester` = `kurikulum_sp`.`id_smt`))) where (`kurikulum_sp`.`soft_delete` = 0);


UPDATE akt_mhs SET tgl_sk_tugas = '1970-01-01' WHERE tgl_sk_tugas < '1000-01-01';

-- tambahkan delete_at
CREATE VIEW `v_mahasiswa`
AS SELECT
   `tb_mhs`.`nim` AS `nim`,
   `tb_mhs`.`pass` AS `pass`,
   `tb_mhs`.`pass2` AS `pass2`,
   `tb_mhs`.`pass_send` AS `pass_send`,
   `tb_mhs`.`id_group` AS `id_group`,
   `tb_mhs`.`id_kelas` AS `id_kelas`,
   `tb_mhs`.`id_grup_keuangan` AS `id_grup_keuangan`,
   `tb_mhs`.`dos_pa` AS `dos_pa`,
   `tb_mhs`.`jenis` AS `jenis`,
   `tb_mhs`.`kd_prodi` AS `kd_prodi`,
   `tb_mhs`.`nm_mhs` AS `nm_mhs`,
   `tb_mhs`.`tmp_lahir` AS `tmp_lahir`,
   `tb_mhs`.`tgl_lahir` AS `tgl_lahir`,
   `tb_mhs`.`id_kelamin` AS `id_kelamin`,
   `tb_mhs`.`id_agama` AS `id_agama`,
   `tb_mhs`.`alamat` AS `alamat`,
   `tb_mhs`.`alamat_kota` AS `alamat_kota`,
   `tb_mhs`.`alamat_id_provinsi` AS `alamat_id_provinsi`,
   `tb_mhs`.`no_hp` AS `no_hp`,
   `tb_mhs`.`email` AS `email`,
   `tb_mhs`.`anak_ke` AS `anak_ke`,
   `tb_mhs`.`anak_dari` AS `anak_dari`,
   `tb_mhs`.`kwn` AS `kwn`,
   `tb_mhs`.`id_stt_nikah` AS `id_stt_nikah`,
   `tb_mhs`.`id_stt_tmp_tinggal` AS `id_stt_tmp_tinggal`,
   `tb_mhs`.`id_stt_kerja` AS `id_stt_kerja`,
   `tb_mhs`.`nm_perusahaan` AS `nm_perusahaan`,
   `tb_mhs`.`almt_perusahaan` AS `almt_perusahaan`,
   `tb_mhs`.`tlp_perusahaan` AS `tlp_perusahaan`,
   `tb_mhs`.`penghasilan` AS `penghasilan`,
   `tb_mhs`.`thn_masuk` AS `thn_masuk`,
   `tb_mhs`.`thn_angkatan` AS `thn_angkatan`,
   `tb_mhs`.`smt_masuk` AS `smt_masuk`,
   `tb_mhs`.`smt_aktif` AS `smt_aktif`,
   `tb_mhs`.`bts_studi` AS `bts_studi`,
   `tb_mhs`.`id_pend_akhir` AS `id_pend_akhir`,
   `tb_mhs`.`tgl_masuk` AS `tgl_masuk`,
   `tb_mhs`.`tgl_lulus` AS `tgl_lulus`,
   `jenis_keluar`.`id_jns_keluar` AS `id_stt_aktif`,
   `tb_mhs`.`id_stt_awal` AS `id_stt_awal`,
   `tb_mhs`.`sks_setara` AS `sks_setara`,
   `tb_mhs`.`nim_asal` AS `nim_asal`,
   `tb_mhs`.`id_pti_asal` AS `id_pti_asal`,
   `tb_mhs`.`id_jenjang_asal` AS `id_jenjang_asal`,
   `tb_mhs`.`id_prodi_asal` AS `id_prodi_asal`,
   `tb_mhs`.`olahraga` AS `olahraga`,
   `tb_mhs`.`olahraga_stt` AS `olahraga_stt`,
   `tb_mhs`.`kesenian` AS `kesenian`,
   `tb_mhs`.`kesenian_stt` AS `kesenian_stt`,
   `tb_mhs`.`slta_jenis` AS `slta_jenis`,
   `tb_mhs`.`slta_jurusan` AS `slta_jurusan`,
   `tb_mhs`.`slta_nama` AS `slta_nama`,
   `tb_mhs`.`slta_alamat` AS `slta_alamat`,
   `tb_mhs`.`id_biaya_studi` AS `id_biaya_studi`,
   `tb_mhs`.`foto1` AS `foto1`,
   `tb_mhs`.`foto2` AS `foto2`,
   `tb_mhs`.`foto3` AS `foto3`,
   `tb_mhs`.`akses_login` AS `akses_login`,
   `tb_mhs`.`akses_frs` AS `akses_frs`,
   `tb_mhs`.`nisn` AS `nisn`,
   `tb_mhs`.`nik` AS `nik`,
   `tb_mhs`.`id_kk` AS `id_kk`,
   `tb_mhs`.`id_sp` AS `id_sp`,
   `tb_mhs`.`jln` AS `jln`,
   `tb_mhs`.`rt` AS `rt`,
   `tb_mhs`.`rw` AS `rw`,
   `tb_mhs`.`nm_dsn` AS `nm_dsn`,
   `tb_mhs`.`ds_kel` AS `ds_kel`,
   `tb_mhs`.`id_wil` AS `id_wil`,
   `tb_mhs`.`kode_pos` AS `kode_pos`,
   `tb_mhs`.`id_alat_transport` AS `id_alat_transport`,
   `tb_mhs`.`telepon_rumah` AS `telepon_rumah`,
   `tb_mhs`.`telepon_seluler` AS `telepon_seluler`,
   `tb_mhs`.`a_terima_kps` AS `a_terima_kps`,
   `tb_mhs`.`no_kps` AS `no_kps`,
   `tb_mhs`.`nm_ayah` AS `nm_ayah`,
   `tb_mhs`.`tgl_lahir_ayah` AS `tgl_lahir_ayah`,
   `tb_mhs`.`id_jenjang_pendidikan_ayah` AS `id_jenjang_pendidikan_ayah`,
   `tb_mhs`.`id_pekerjaan_ayah` AS `id_pekerjaan_ayah`,
   `tb_mhs`.`id_penghasilan_ayah` AS `id_penghasilan_ayah`,
   `tb_mhs`.`id_kebutuhan_khusus_ayah` AS `id_kebutuhan_khusus_ayah`,
   `tb_mhs`.`nm_ibu_kandung` AS `nm_ibu_kandung`,
   `tb_mhs`.`tgl_lahir_ibu` AS `tgl_lahir_ibu`,
   `tb_mhs`.`id_jenjang_pendidikan_ibu` AS `id_jenjang_pendidikan_ibu`,
   `tb_mhs`.`id_penghasilan_ibu` AS `id_penghasilan_ibu`,
   `tb_mhs`.`id_pekerjaan_ibu` AS `id_pekerjaan_ibu`,
   `tb_mhs`.`id_kebutuhan_khusus_ibu` AS `id_kebutuhan_khusus_ibu`,
   `tb_mhs`.`nm_wali` AS `nm_wali`,
   `tb_mhs`.`tgl_lahir_wali` AS `tgl_lahir_wali`,
   `tb_mhs`.`id_jenjang_pendidikan_wali` AS `id_jenjang_pendidikan_wali`,
   `tb_mhs`.`id_pekerjaan_wali` AS `id_pekerjaan_wali`,
   `tb_mhs`.`id_penghasilan_wali` AS `id_penghasilan_wali`,
   `tb_mhs`.`id_pd` AS `id_pd`,
   `tb_mhs`.`biaya_masuk_kuliah` AS `biaya_masuk_kuliah`,
   `ref_agama`.`keterangan` AS `agama`,
   `jenis_keluar`.`ket_keluar` AS `sttaktif`,
   `sms`.`nm_lemb` AS `prodi`,
   `sms`.`id_sms` AS `id_sms`,
   `jenjang_pendidikan`.`nm_jenj_didik` AS `jenjang`,
   `sms`.`id_induk_sms` AS `idfakultas`,concat(convert(`jenjang_pendidikan`.`nm_jenj_didik` using utf8mb4),' ',convert(`sms`.`nm_lemb` using utf8mb4)) AS `jenjangprodi`,
   `sms`.`id_induk_sms` AS `kd_fakultas`,
   `tbr_lokasi`.`lokasi` AS `lokasi`,
   `tb_mhs`.`kode_lokasi` AS `kode_lokasi`,
   `tb_mhs`.`kelurahan` AS `kelurahan`,
   `tb_mhs`.`id_wilayah` AS `id_wilayah`,
   `tb_mhs`.`nama_wilayah` AS `nama_wilayah`,
   `tb_mhs`.`id_negara` AS `id_negara`,
   `tb_mhs`.`no_formulir` AS `no_formulir`
FROM (((((`tb_mhs` left join `ref_agama` on((`ref_agama`.`kode` = `tb_mhs`.`id_agama`))) 
left join `jenis_keluar` on((`tb_mhs`.`id_stt_aktif` = `jenis_keluar`.`id_jns_keluar`))) 
left join `sms` on((convert(`sms`.`kode_prodi` using utf8mb4) = convert(`tb_mhs`.`kd_prodi` using utf8mb4)))) 
left join `jenjang_pendidikan` on((`jenjang_pendidikan`.`id_jenj_didik` = `sms`.`id_jenj_didik`))) 
join `tbr_lokasi` on((`tbr_lokasi`.`kode` = `tb_mhs`.`kode_lokasi`))) 
where ((`sms`.`id_sp` = '2a09cec8-3d2a-499b-a059-d0e55c5788d0') and (`sms`.`soft_delete` = 0) and tb_mhs.deleted_at is null);


CREATE VIEW `v_nilai_akhir`
AS SELECT
   `a`.`id_kls` AS `id_kls`,
   `b`.`nm_kls` AS `nm_kls`,
   `a`.`id_reg_pd` AS `id_reg_pd`,
   `a`.`asal_data` AS `asal_data`,
   `a`.`nilai_angka` AS `nilai_angka`,
   `a`.`nilai_huruf` AS `nilai_huruf`,
   `a`.`nilai_indeks` AS `nilai_indeks`,
   `a`.`last_update` AS `last_update`,
   `a`.`soft_delete` AS `soft_delete`,
   `a`.`last_sync` AS `last_sync`,
   `a`.`id_updater` AS `id_updater`,
   `a`.`csf` AS `csf`,
   `b`.`id_sms` AS `id_sms`,
   `b`.`id_smt` AS `id_smt`,
   `b`.`id_mk` AS `id_mk`,
   `c`.`sks_mk` AS `sks_mk`,
   `c`.`kode_mk` AS `kode_mk`,
   `c`.`nm_mk` AS `nm_mk`,
   a.is_ambildata as is_ambildata,
   a.is_mengulang as is_mengulang
FROM ((`nilai_smt_mhs` `a` join `kelas_kuliah` `b` on((`b`.`id_kls` = `a`.`id_kls`))) join `matkul` `c` on((`c`.`id_mk` = `b`.`id_mk`))) where (`a`.`soft_delete` in (0,9,8));


-- query mhs ter-krs di semester aktif
select distinct b.nim, b.nm_mhs, b.prodi, b.jenjangprodi, b.thn_angkatan, b.sttaktif from 
reg_pd a
inner join v_mahasiswa b on a.id_pd = b.id_pd
inner join v_nilai_akhir c on a.id_reg_pd = c.id_reg_pd
where c.id_smt = '20231'
order by thn_angkatan, jenjangprodi, b.nim;


// insert manual penugasan dosen

INSERT INTO keaktifan_ptk (id_thn_ajaran, id_reg_ptk, a_sp_homebase, last_update, soft_delete, last_sync, id_updater, csf)
SELECT 2024, id_reg_ptk, a_sp_homebase, now(), 0, now(), id_updater, csf
FROM keaktifan_ptk WHERE id_thn_ajaran=2023


// cek manual 
update nilai_smt_mhs
inner join kelas_kuliah on nilai_smt_mhs.id_kls = kelas_kuliah.id_kls
set is_ambildata = 0 
where nilai_smt_mhs.soft_delete = 0 and  kelas_kuliah.id_smt = '20242';