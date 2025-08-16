<?php

use Illuminate\Support\Carbon;

function appVersion()
{
    return '0.1.0';
}

function welcomeString()
{
    $welcomeString = 'Welcome!';
    $numeric_date = date('G');

    if($numeric_date>=0&&$numeric_date<=11)  {
        $welcomeString = "Selamat Pagi!"; 
    } else if($numeric_date>=12&&$numeric_date<=15) {
        $welcomeString = "Selamat Siang!"; 
    } else if($numeric_date>=15&&$numeric_date<=19) {
        $welcomeString = "Selamat Sore!"; 
    } else if($numeric_date>=20&&$numeric_date<=23) {
        $welcomeString = "Selamat Malam!"; 
    }

    return $welcomeString;
}

function nama_lokasi($kode)
{
    switch ($kode) {
        case 'A':
            return 'Depok';
            break;
        case 'B':
            return 'Jatiwaringin';
            break;
        case 'C':
            return 'Bekasi';
            break;
        case 'D':
            return 'Bogor';
            break;
        case 'Z':
            return 'Pusat';
            break;
        
        default:
            return $kode;
            break;
    }
}

function nama_hari($id)
{
    switch ($id) {
        case 1:
            return 'Senin';
            break;
        case 2:
            return 'Selasa';
            break;
        case 3:
            return 'Rabu';
            break;
        case 4:
            return 'Kamis';
            break;
        case 5:
            return 'Jumat';
            break;
        case 6:
            return 'Sabtu';
            break;
        case 7:
            return 'Minggu';
            break;
        default:
            return $id;
            break;
    }
}

function statusAmbilKrs($status)
{
    switch ($status) {
        case 1:
            return '<span class="badge bg-warning py-2 px-2">Belum disetujui</span>';
            break;
        case 2:
            return '<span class="badge bg-success py-2 px-2">Disetujui</span>';
        case -1:
            return '<span class="badge bg-error py-2 px-2">Ditolak</span>';
            break;
        default:
            return '';
            break;
    }
}

function formatTanggal($tanggal)
{
    $tgl = Carbon::parse($tanggal);

    return $tgl->format('d-m-Y');
}

function kriteriaCP($value)
{
    if ($value >= 0 && $value <= 0.00) {
        return 'Sangat Kurang';
    } elseif ($value >= 1 && $value <= 1.99) {
        return 'Kurang';
    } elseif ($value >= 2 && $value <= 2.99) {
        return 'Cukup';
    } elseif ($value >= 3 && $value <= 3.99) {
        return 'Baik';
    } elseif ($value >= 4 && $value <= 5) {
        return 'Sangat Baik';
    } else {
        return '';
    }    
}