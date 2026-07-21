<?php

namespace App\Http\Controllers;

class SiswaController extends Controller
{
    // 2. Route Groups Controller
    public function index()
    {
        $siswaList = [
            ['id' => 1, 'nama' => 'Andi Pratama',    'nis' => '2024001', 'jurusan' => 'RPL'],
            ['id' => 2, 'nama' => 'Siti Rahayu',     'nis' => '2024002', 'jurusan' => 'TKJ'],
            ['id' => 3, 'nama' => 'Doni Firmansyah', 'nis' => '2024003', 'jurusan' => 'MM'],
        ];

        return view('siswa.index', compact('siswaList'));
    }

    // 4. Route with Parameters
    public function detail($id)
    {
        return view('siswa.detail', [
            'id'         => $id,
            'nama'       => 'Detail Siswa #' . $id,
            'keterangan' => 'Data ditampilkan berdasarkan parameter {id} = ' . $id . ' dari URL.',
        ]);
    }
}
