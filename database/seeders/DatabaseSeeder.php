<?php
// database/seeders/DashboardSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DashboardSeeder extends Seeder
{
    public function run()
    {
        // ========== 1. CABANG ==========
        DB::table('cabang')->insert([
            ['id' => 1, 'nama_cabang' => 'Cabang Batam Kota', 'status' => 'aktif'],
            ['id' => 2, 'nama_cabang' => 'Cabang Batu Aji', 'status' => 'aktif'],
            ['id' => 3, 'nama_cabang' => 'Cabang Sagulung', 'status' => 'kurang aktif'],
        ]);

        // ========== 2. RANTING ==========
        DB::table('ranting')->insert([
            ['id' => 1, 'cabang_id' => 1, 'nama_ranting' => 'Ranting Batu Ampar', 'status' => 'aktif'],
            ['id' => 2, 'cabang_id' => 1, 'nama_ranting' => 'Ranting Lubuk Baja', 'status' => 'aktif'],
            ['id' => 3, 'cabang_id' => 1, 'nama_ranting' => 'Ranting Bengkong', 'status' => 'vakum'],
            ['id' => 4, 'cabang_id' => 2, 'nama_ranting' => 'Ranting Tanjung Uncang', 'status' => 'aktif'],
        ]);

        // ========== 3. ANGGOTA (578 anggota dengan distribusi per bulan) ==========
        $statusAnggota = ['aktif', 'vakum', 'nonaktif'];
        $bulan = range(1, 12);
        
        for ($i = 1; $i <= 578; $i++) {
            $bulanRandom = $bulan[array_rand($bulan)];
            $tanggal = '199' . rand(0, 9) . '-' . str_pad($bulanRandom, 2, '0', STR_PAD_LEFT) . '-' . rand(1, 28);
            
            DB::table('anggota')->insert([
                'nik' => '1271' . str_pad($i, 10, '0', STR_PAD_LEFT),
                'nama' => 'Anggota ' . $i,
                'jenis_kelamin' => $i % 2 == 0 ? 'L' : 'P',
                'tanggal_lahir' => $tanggal,
                'alamat' => 'Jl. Contoh No. ' . $i . ', Batam',
                'cabang_id' => rand(1, 3),
                'ranting_id' => rand(1, 4),
                'pekerjaan' => ['PNS', 'Swasta', 'Wiraswasta', 'Guru', 'Dokter'][array_rand(['PNS', 'Swasta', 'Wiraswasta', 'Guru', 'Dokter'])],
                'pendidikan' => ['SD', 'SMP', 'SMA', 'D3', 'S1', 'S2'][array_rand(['SD', 'SMP', 'SMA', 'D3', 'S1', 'S2'])],
                'status_keanggotaan' => $statusAnggota[array_rand($statusAnggota)],
            ]);
        }

        // Update status keanggotaan sesuai rasio: Aktif 70%, Vakum 15%, Nonaktif 15%
        DB::table('anggota')->update(['status_keanggotaan' => 'aktif']);
        DB::table('anggota')->where('nik', 'LIKE', '%7%')->limit(86)->update(['status_keanggotaan' => 'vakum']);
        DB::table('anggota')->where('nik', 'LIKE', '%9%')->limit(87)->update(['status_keanggotaan' => 'nonaktif']);

        // ========== 4. AUM (63 AUM termasuk sekolah) ==========
        $sekolah = [
            ['SMAN 1 Batam', 180, 45, 'A'],
            ['SMAN 2 Batam', 220, 52, 'A'],
            ['SMKN 1 Batam', 195, 48, 'B'],
            ['SMKN 2 Batam', 210, 50, 'A'],
            ['SMA Muhammadiyah Batam', 175, 42, 'B'],
            ['SMP Muhammadiyah Batam', 150, 38, 'A'],
            ['SD Muhammadiyah Batam', 120, 30, 'A'],
        ];
        
        for ($i = 1; $i <= 63; $i++) {
            if ($i <= 37) {
                // 37 Sekolah
                $sekolahData = $sekolah[array_rand($sekolah)];
                DB::table('aum')->insert([
                    'nama_aum' => $sekolahData[0] . ' ' . $i,
                    'jenis' => 'sekolah',
                    'cabang_id' => rand(1, 3),
                    'ranting_id' => rand(1, 4),
                    'alamat' => 'Jl. Pendidikan No. ' . $i,
                    'status' => 'aktif',
                    'jumlah_siswa' => $sekolahData[1] + rand(-20, 20),
                    'jumlah_guru' => $sekolahData[2] + rand(-5, 5),
                    'akreditasi' => $sekolahData[3],
                    'tahun' => 2024,
                ]);
            } else {
                // 26 AUM Lainnya (Klinik, Panti Asuhan, dll)
                DB::table('aum')->insert([
                    'nama_aum' => ['Klinik Muhammadiyah', 'Panti Asuhan', 'Pondok Pesantren', 'TPA'][array_rand(['Klinik Muhammadiyah', 'Panti Asuhan', 'Pondok Pesantren', 'TPA'])] . ' ' . $i,
                    'jenis' => ['klinik', 'lainnya'][array_rand(['klinik', 'lainnya'])],
                    'cabang_id' => rand(1, 3),
                    'ranting_id' => rand(1, 4),
                    'status' => 'aktif',
                    'tahun' => 2024,
                ]);
            }
        }

        // ========== 5. MASJID (28 Masjid) ==========
        for ($i = 1; $i <= 28; $i++) {
            DB::table('masjid')->insert([
                'nama_masjid' => 'Masjid ' . $i,
                'ranting_id' => rand(1, 4),
                'alamat' => 'Jl. Masjid No. ' . $i . ', Batam',
                'status_legalitas' => ['sertifikat', 'belum', 'proses'][array_rand(['sertifikat', 'belum', 'proses'])],
            ]);
        }

        // ========== 6. KEGIATAN ==========
        $kegiatan = [
            ['Rapat Rutin Bulanan', 'agenda', 'Minggu, 12 Oktober 2025', '07.00 - 10.00 WIB', 'Masjid Istiqomah', 80],
            ['Pengajian Mingguan', 'agenda', 'Minggu, 12 Oktober 2025', '07.00 - 10.00 WIB', 'Masjid Agung', 100],
            ['Workshop Pendidikan', 'program_kerja', 'Minggu, 12 Oktober 2025', '07.00 - 10.00 WIB', 'Meeting Room Hotel Artun', 45],
            ['Bakti Sosial', 'program_kerja', 'Sabtu, 25 Oktober 2025', '08.00 - 15.00 WIB', 'Kelurahan Batu Ampar', 60],
            ['Donasi Ramadan', 'program_kerja', 'Maret 2025', '1 Bulan', 'Masjid Taqwa', 90],
        ];
        
        foreach ($kegiatan as $k) {
            DB::table('kegiatan')->insert([
                'nama_kegiatan' => $k[0],
                'jenis' => $k[1],
                'deskripsi' => 'Deskripsi ' . $k[0],
                'target' => '100 peserta',
                'progres_persen' => $k[5],
                'tanggal_mulai' => '2025-10-12',
                'tanggal_selesai' => '2025-10-12',
                'lokasi' => $k[4],
            ]);
        }

        // ========== 7. ASET KEUANGAN (Pemasukan & Pengeluaran) ==========
        // Pemasukan per bulan (Total Rp72 Juta)
        $pemasukanBulanan = [5000000, 6000000, 5500000, 7000000, 6500000, 8000000, 7500000, 6000000, 5500000, 5000000, 4500000, 4000000];
        // Pengeluaran per bulan
        $pengeluaranBulanan = [3000000, 3500000, 4000000, 4500000, 5000000, 5500000, 5000000, 4500000, 4000000, 3500000, 3000000, 2500000];
        
        for ($i = 1; $i <= 12; $i++) {
            DB::table('aset_keuangan')->insert([
                'jenis' => 'kas_masuk',
                'jumlah' => $pemasukanBulanan[$i-1],
                'keterangan' => 'Pemasukan bulan ' . $i,
                'tanggal' => '2024-' . str_pad($i, 2, '0', STR_PAD_LEFT) . '-15',
            ]);
            
            DB::table('aset_keuangan')->insert([
                'jenis' => 'kas_keluar',
                'jumlah' => $pengeluaranBulanan[$i-1],
                'keterangan' => 'Pengeluaran bulan ' . $i,
                'tanggal' => '2024-' . str_pad($i, 2, '0', STR_PAD_LEFT) . '-20',
            ]);
        }
        
        // Aset Tanah & Bangunan
        DB::table('aset_keuangan')->insert([
            ['jenis' => 'aset_tanah', 'jumlah' => 25000000, 'lokasi' => 'Batam Center', 'keterangan' => 'Tanah Wakaf'],
            ['jenis' => 'aset_bangunan', 'jumlah' => 35000000, 'lokasi' => 'Batu Ampar', 'keterangan' => 'Gedung Serbaguna'],
        ]);

        // ========== 8. USER (Super Admin) ==========
        DB::table('users')->insert([
            'name' => 'Super Admin',
            'email' => 'admin@smartmubatam.com',
            'password' => Hash::make('password'),
            'role' => 'superadmin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}