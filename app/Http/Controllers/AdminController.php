<?php

namespace App\Http\Controllers;

class AdminController extends Controller
{
    // 3. Prefix Route - /admin/dashboard
    public function dashboard()
    {
        return view('admin.dashboard', [
            'title' => 'Admin Dashboard',
            'info'  => 'Halaman ini diakses melalui prefix route /admin/dashboard.',
        ]);
    }

    // 3. Prefix Route - /admin/laporan
    public function laporan()
    {
        return view('admin.laporan', [
            'title' => 'Laporan Admin',
            'info'  => 'Halaman ini diakses melalui prefix route /admin/laporan.',
        ]);
    }
}
