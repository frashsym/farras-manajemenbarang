<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\ResponseInterface;

class AuthWeb extends Controller
{
    // Menampilkan halaman login
    public function index()
    {
        // Jika sudah login, langsung ke dashboard
        if (session()->get('login') === true) {
            return redirect()->to(base_url('dashboard'));
        }

        return view('auth/login');
    }

    // Proses login
    public function prosesLogin()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        // Validasi input
        if ($username === '' || $password === '') {
            return redirect()->to(base_url('login'))
                ->withInput()
                ->with('error', 'Username dan password wajib diisi.');
        }

        // Ambil data pengguna dari tabel users
        $db = \Config\Database::connect();

        $user = $db->table('users')
            ->where('username', $username)
            ->get()
            ->getRowArray();

        // Periksa username dan password
        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->to(base_url('login'))
                ->withInput()
                ->with('error', 'Username atau password salah.');
        }

        // Pastikan role valid
        if (!in_array($user['role'], ['admin', 'user'], true)) {
            return redirect()->to(base_url('login'))
                ->with('error', 'Role pengguna tidak valid.');
        }

        // Regenerasi session untuk keamanan
        session()->regenerate(true);

        // Simpan informasi pengguna ke session
        session()->set([
            'login'    => true,
            'user_id'  => $user['id'],
            'nama'     => $user['nama'],
            'username' => $user['username'],
            'email'    => $user['email'],
            'role'     => $user['role'],
        ]);

        return redirect()->to(base_url('dashboard'));
    }

    // Logout
    public function logout()
    {
        session()->destroy();

        return redirect()->to(base_url('login'))
            ->with('success', 'Anda berhasil logout.');
    }
}
