<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\support\Facades\App;

class CabangController extends Controller
{
    public function index()
    {
        $data = [
            ['no' => 1, 'id' => 'C001', 'nama_cabang' => 'Cabang Jakarta', 'status' => 'AKTIF'],
            ['no' => 2, 'id' => 'C002', 'nama_cabang' => 'Cabang Bandung', 'status' => 'NONAKTIF'],
            ['no' => 3, 'id' => 'C003', 'nama_cabang' => 'Cabang Surabaya', 'status' => 'KURANG AKTIF'],
            ['no' => 4, 'id' => 'C004', 'nama_cabang' => 'Cabang Medan', 'status' => 'AKTIF'],
            ['no' => 5, 'id' => 'C005', 'nama_cabang' => 'Cabang Bali', 'status' => 'NONAKTIF'],
            ['no' => 6, 'id' => 'C006', 'nama_cabang' => 'Cabang Makassar', 'status' => 'KURANG AKTIF'],
            ['no' => 7, 'id' => 'C007', 'nama_cabang' => 'Cabang Semarang', 'status' => 'AKTIF'],
            ['no' => 8, 'id' => 'C008', 'nama_cabang' => 'Cabang Yogyakarta', 'status' => 'NONAKTIF'],
            ['no' => 9, 'id' => 'C009', 'nama_cabang' => 'Cabang Malang', 'status' => 'KURANG AKTIF'],
            ['no' => 10, 'id' => 'C010', 'nama_cabang' => 'Cabang Solo', 'status' => 'AKTIF'],
        ];

        return view('cabang.index', compact('data'));
    }
}