<?php

namespace App\Controllers;

use App\Models\PenggunaModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Pengguna extends BaseController
{
    protected $penggunaModel;

    public function __construct()
    {
        $this->penggunaModel = new PenggunaModel();
    }

    // Menampilkan data pengguna, pencarian dan pagination
    public function index()
    {
        $keyword = trim((string) $this->request->getGet('q'));

        $builder = $this->penggunaModel;

        if ($keyword !== '') {
            $builder = $builder->groupStart()
                ->like('nama', $keyword)
                ->orLike('username', $keyword)
                ->orLike('email', $keyword)
                ->groupEnd();
        }

        $data = [
            'title'       => 'Data Pengguna',
            'menuAktif'   => 'pengguna',
            'pengguna'    => $builder->orderBy('id', 'DESC')
                                    ->paginate(5, 'pengguna'),
            'pager'       => $this->penggunaModel->pager,
            'keyword'     => $keyword
        ];

        return view('pengguna/index', $data);
    }

    // Menyimpan pengguna baru
    public function simpan()
    {
        $rules = [
            'nama' => [
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'Nama wajib diisi.',
                    'min_length' => 'Nama minimal 3 karakter.'
                ]
            ],
            'username' => [
                'rules' => 'required|min_length[3]|is_unique[users.username]',
                'errors' => [
                    'required' => 'Username wajib diisi.',
                    'min_length' => 'Username minimal 3 karakter.',
                    'is_unique' => 'Username sudah digunakan.'
                ]
            ],
            'email' => [
                'rules' => 'required|valid_email|is_unique[users.email]',
                'errors' => [
                    'required' => 'Email wajib diisi.',
                    'valid_email' => 'Format email tidak valid.',
                    'is_unique' => 'Email sudah digunakan.'
                ]
            ],
            'password' => [
                'rules' => 'required|min_length[8]',
                'errors' => [
                    'required' => 'Password wajib diisi.',
                    'min_length' => 'Password minimal 8 karakter.'
                ]
            ],
            'role' => [
                'rules' => 'required|in_list[admin,user]',
                'errors' => [
                    'required' => 'Role wajib dipilih.',
                    'in_list' => 'Role tidak valid.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->to(base_url('pengguna'))
                ->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('modal', 'tambah');
        }

        $this->penggunaModel->insert([
            'nama'     => trim($this->request->getPost('nama')),
            'username' => trim($this->request->getPost('username')),
            'email'    => trim($this->request->getPost('email')),
            'password' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
            'role'     => $this->request->getPost('role')
        ]);

        return redirect()->to(base_url('pengguna'))
            ->with('success', 'Data pengguna berhasil ditambahkan.');
    }

    // Memperbarui pengguna
    public function update($id)
    {
        $pengguna = $this->penggunaModel->find($id);

        if (!$pengguna) {
            return redirect()->to(base_url('pengguna'))
                ->with('error', 'Data pengguna tidak ditemukan.');
        }

        $username = trim((string) $this->request->getPost('username'));
        $email = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        $rules = [
            'nama' => 'required|min_length[3]',
            'username' => 'required|min_length[3]',
            'email' => 'required|valid_email',
            'role' => 'required|in_list[admin,user]'
        ];

        if ($password !== '') {
            $rules['password'] = 'min_length[8]';
        }

        if (!$this->validate($rules)) {
            return redirect()->to(base_url('pengguna'))
                ->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('modal', 'edit-' . $id);
        }

        // Periksa username duplikat
        $duplikatUsername = $this->penggunaModel
            ->where('username', $username)
            ->where('id !=', $id)
            ->first();

        if ($duplikatUsername) {
            return redirect()->to(base_url('pengguna'))
                ->with('error', 'Username sudah digunakan pengguna lain.')
                ->with('modal', 'edit-' . $id);
        }

        // Periksa email duplikat
        $duplikatEmail = $this->penggunaModel
            ->where('email', $email)
            ->where('id !=', $id)
            ->first();

        if ($duplikatEmail) {
            return redirect()->to(base_url('pengguna'))
                ->with('error', 'Email sudah digunakan pengguna lain.')
                ->with('modal', 'edit-' . $id);
        }

        $dataUpdate = [
            'nama'     => trim($this->request->getPost('nama')),
            'username' => $username,
            'email'    => $email,
            'role'     => $this->request->getPost('role')
        ];

        // Password hanya diperbarui jika diisi
        if ($password !== '') {
            $dataUpdate['password'] = password_hash(
                $password,
                PASSWORD_DEFAULT
            );
        }

        $this->penggunaModel->update($id, $dataUpdate);

        return redirect()->to(base_url('pengguna'))
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    // Menghapus pengguna
    public function hapus($id)
    {
        $pengguna = $this->penggunaModel->find($id);

        if (!$pengguna) {
            return redirect()->to(base_url('pengguna'))
                ->with('error', 'Data pengguna tidak ditemukan.');
        }

        // Mencegah admin menghapus akun yang sedang digunakan
        if ((int) $pengguna['id'] === (int) session()->get('user_id')) {
            return redirect()->to(base_url('pengguna'))
                ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $this->penggunaModel->delete($id);

        return redirect()->to(base_url('pengguna'))
            ->with('success', 'Data pengguna berhasil dihapus.');
    }
}
