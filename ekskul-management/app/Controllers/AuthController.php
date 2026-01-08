<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        $session = session();
        if ($session->get('user_id')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    public function attemptLogin()
    {
        $rules = [
            'username' => 'required',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Username dan password wajib diisi.');
        }

        $username = (string) $this->request->getPost('username');
        $password = (string) $this->request->getPost('password');

        $users = new UserModel();
        $user  = $users->where('username', $username)->first();

        if (! $user) {
            return redirect()->back()->withInput()->with('error', 'Login gagal.');
        }

        if (! password_verify($password, (string) $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Login gagal.');
        }

        session()->set([
            'user_id'      => $user['id'],
            'username'     => $user['username'],
            'role'         => $user['role'],
            'nama_lengkap' => $user['nama_lengkap'],
        ]);

        return redirect()->to('/dashboard');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function attemptRegister()
    {
        $rules = [
            'username'     => 'required|min_length[3]|is_unique[users.username]',
            'password'     => 'required|min_length[6]',
            'nama_lengkap' => 'required',
            'role'         => 'required|in_list[siswa,guru,instruktur]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Periksa kembali input Anda.');
        }

        $data = [
            'username'     => $this->request->getPost('username'),
            'password_hash'=> password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'role'         => $this->request->getPost('role'),
        ];

        $users = new UserModel();
        if ($users->insert($data)) {
            return redirect()->to('/login')->with('success', 'Registrasi berhasil! Silakan login.');
        }

        return redirect()->back()->withInput()->with('error', 'Registrasi gagal. Coba lagi.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
