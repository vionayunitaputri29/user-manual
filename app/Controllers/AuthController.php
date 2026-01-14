<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function attempt()
{
    // Ambil input & rapikan
    $username = trim($this->request->getPost('username'));
    $password = $this->request->getPost('password');

    // Jika input kosong
    if ($username === '' || $password === '') {
        return redirect()->back()->with('error', 'Username dan Password wajib diisi');
    }

    // Cari user berdasarkan username
    $userModel = new UserModel();
    $user = $userModel->where('username', $username)->first();

    // Jika user tidak ditemukan
    if (!$user) {
        return redirect()->back()->with('error', 'Username / Password salah');
    }

    // Cek password (hash)
    if (!password_verify($password, $user['password'])) {
        return redirect()->back()->with('error', 'Username / Password salah');
    }

    // 🔐 SIMPAN SESSION
    session()->set([
        'id'        => $user['id'],
        'username'  => $user['username'],
        'role'      => $user['role'],
        'logged_in' => true,
    ]);

    // 🎯 REDIRECT SESUAI ROLE
    if ($user['role'] === 'admin') {
        return redirect()->to('/admin');
    }

    if ($user['role'] === 'kasir') {
        return redirect()->to('/kasir');
    }

    // fallback
    return redirect()->to('/login');
}

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    public function debugSession()
    {
        return '<pre>' . print_r(session()->get(), true) . '</pre>';
    }
}

