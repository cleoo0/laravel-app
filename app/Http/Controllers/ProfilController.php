<?php

namespace App\Http\Controllers;

class ProfilController extends Controller
{
    // 1. Basic Routing
    public function index()
    {
        return view('profil', [
            'nama'   => 'Budi Santoso',
            'kelas'  => 'XII RPL 1',
            'status' => 'Aktif',
        ]);
    }
}
