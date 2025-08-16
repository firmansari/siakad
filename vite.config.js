import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/sass/main.scss',
                'resources/sass/dashmix/themes/xeco.scss',
                'resources/sass/dashmix/themes/xinspire.scss',
                'resources/sass/dashmix/themes/xmodern.scss',
                'resources/sass/dashmix/themes/xsmooth.scss',
                'resources/sass/dashmix/themes/xwork.scss',
                'resources/sass/dashmix/themes/xdream.scss',
                'resources/sass/dashmix/themes/xpro.scss',
                'resources/sass/dashmix/themes/xplay.scss',
                'resources/js/dashmix/app.js',
                'resources/js/app.js',
                'resources/js/pages/datatables.js',
                'resources/js/pages/slick.js',

                'resources/js/pages/admin/dosen_pa/index.js',
                'resources/js/pages/admin/dosen_pa/show.js',
                'resources/js/pages/admin/dosen_pa/create.js',
                'resources/js/pages/admin/mahasiswa/form_edit_bio.js',
                'resources/js/pages/admin/mahasiswa/form_edit_ortu.js',
                'resources/js/pages/admin/mahasiswa/form_edit_sekolah.js',
                'resources/js/pages/admin/mahasiswa/create.js',
                'resources/js/pages/admin/mahasiswa/form_import_excel.js',

                'resources/js/pages/akademik/jadwal_krs/index.js',
                'resources/js/pages/akademik/tahun_akademik/index.js',
                'resources/js/pages/akademik/mahasiswa/index.js',
                'resources/js/pages/akademik/mahasiswa/pmb.js',
                'resources/js/pages/akademik/mahasiswa/form_edit_bio.js',
                'resources/js/pages/akademik/mahasiswa/form_edit_ortu.js',
                'resources/js/pages/akademik/mahasiswa/form_edit_sekolah.js',
                'resources/js/pages/akademik/mahasiswa/create.js',
                'resources/js/pages/akademik/mahasiswa/form_import_excel.js',

                'resources/js/pages/akademik/dosen_pa/index.js',
                'resources/js/pages/akademik/dosen_pa/show.js',
                'resources/js/pages/akademik/dosen_pa/create.js',

                'resources/js/pages/mahasiswa/home.js',
            ],
            refresh: true,
        }),
    ],
});
