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
    $data = [
        'jumlah_anggota' => 578,
        'jumlah_aum' => 63,
        'total_asset' => 'Rp72 Juta',
        'jumlah_masjid' => 28,
        'jumlah_sekolah' => 37,
        'grafik_pertumbuhan_warga' => [
            'dates' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep'],
            'masuk' => [50, 70, 40, 90, 80, 100, 140, 120, 115],
            'keluar' => [40, 50, 30, 70, 60, 80, 120, 90, 85],
        ],
        'rasio_guru_murid' => [
            'guru' => 54,
            'murid' => 218,
        ],
        'kegiatan_terdekat' => [
            ['date' => 'Oct 7', 'title' => 'Gotong Royong Mingguan', 'desc' => 'Bersih-bersih masjid 07 Oktober 2023'],
            ['date' => 'Apr 20', 'title' => 'Target Rutin Bulanan', 'desc' => 'Pengecekan absensi & evaluasi bulanan'],
            ['date' => 'Sep 27', 'title' => 'Pengajian Mingguan', 'desc' => 'Kajian rutin di aula masjid'],
        ],
        'rasio_keaktifan_anggota' => [
            'aktif' => 75,
            'vakum' => 15,
            'tidak_aktif' => 10,
        ],
        'grafik_jumlah_siswa' => [
            'years' => ['2018', '2019', '2020', '2021', '2022', '2023', '2024'],
            'smp' => [5, 10, 9, 15, 12, 18, 20],
            'sma' => [10, 15, 13, 20, 24, 28, 30],
            'smk' => [8, 12, 11, 17, 21, 23, 25],
            'umum' => [3, 8, 7, 14, 10, 19, 22],
        ],
        'persentase_pencapaian' => 80,
        'grafik_pemasukan_pengeluaran' => [
            'months' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Aug', 'Sep'],
            'pemasukan' => [6000000, 6500000, 7000000, 7500000, 8000000, 8500000, 9000000, 10000000, 11000000],
            'pengeluaran' => [5000000, 5500000, 5600000, 5800000, 6000000, 6200000, 6300000, 6400000, 6500000],
        ],
    ];

    return view('dashboard.index', compact('data'));
}
}