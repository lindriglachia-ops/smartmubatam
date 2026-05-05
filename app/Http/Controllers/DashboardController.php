<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Aum;
use App\Models\Masjid;
use App\Models\Kegiatan;
use App\Models\AsetKeuangan;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
        public function index()
{
$jumlah_anggota = 578;
$jumlah_aum = 63;
$total_asset = "Rp72 Juta";
$jumlah_masjid = 28;
$jumlah_sekolah = 37;

$kegiatan = [
    ["tanggal" => "Okt 2", "nama" => "GOTONG ROYONG MINGGUAN", "hari" => "Minggu, 12 Oktober 2025", "waktu" => "07.00 - 10.00 WIB", "tempat" => "Masjid Istiqomah", "warna" => "merah"],
    ["tanggal" => "Sep 30", "nama" => "RAPAT RUTIN BULANAN", "hari" => "Minggu, 12 Oktober 2025", "waktu" => "07.00 - 10.00 WIB", "tempat" => "Meeting Room Hotel, Aston", "warna" => "biru"],
    ["tanggal" => "Sep 27", "nama" => "PENGAJIAN MINGGUAN", "hari" => "Minggu, 12 Oktober 2025", "waktu" => "07.00 - 10.00 WIB", "tempat" => "Masjid Agung", "warna" => "hijau"],
];

$pertumbuhan_warga = [
    "labels" => ["JAN","FEB","MAR","APR","MEI","JUN","JUL","AGT","SEP","OKT","NOV","DES"],
    "bertambah" => [20,35,28,45,30,55,40,60,35,50,42,38],
    "berkurang" => [10,15,12,18,20,10,15,12,8,20,10,14],
];

$siswa_per_tahun = [
    "labels" => ["2020","2021","2022","2023","2024"],
    "sman1" => [160,175,180,190,200],
    "sman2" => [150,165,170,185,195],
    "smkn1" => [130,145,160,175,185],
    "smkn2" => [120,135,150,165,180],
];

$asset_data = [
    "labels" => ["JAN","FEB","MAR","APR","MEI","JUN","JUL","AGT","SEP","OKT","NOV","DES"],
    "pemasukan" => [15000000,20000000,18000000,25000000,30000000,28000000,35000000,40000000,38000000,45000000,42000000,50000000],
    "pengeluaran" => [10000000,12000000,15000000,18000000,20000000,22000000,25000000,28000000,30000000,32000000,35000000,38000000],
];
}
}
