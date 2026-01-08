<?php

namespace App\Controllers;

class DashboardController extends BaseController
{
    public function index()
    {
        $data = [
            'username'     => session()->get('username'),
            'role'         => session()->get('role'),
            'nama_lengkap' => session()->get('nama_lengkap'),
        ];

        return view('dashboard/index', $data);
    }
}
