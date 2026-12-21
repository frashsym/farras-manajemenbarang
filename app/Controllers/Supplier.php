<?php

namespace App\Controllers;

use App\Models\SupplierModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Supplier extends BaseController
{
    protected $supplierModel;

    public function __construct()
    {
        $this->supplierModel = new SupplierModel();
    }

    // Menampilkan data, pencarian, dan pagination
    public function index()
    {
        $keyword = trim((string) $this->request->getGet('q'));

        $builder = $this->supplierModel;

        if ($keyword !== '') {
            $builder = $builder->groupStart()
                ->like('kode_supplier', $keyword)
                ->orLike('nama_supplier', $keyword)
                ->orLike('kontak', $keyword)
                ->orLike('email', $keyword)
                ->orLike('alamat', $keyword)
                ->groupEnd();
        }

        $data = [
            'title'     => 'Data Supplier',
            'menuAktif' => 'supplier',
            'supplier'  => $builder->orderBy('id', 'DESC')
                ->paginate(5, 'supplier'),
            'pager'     => $this->supplierModel->pager,
            'keyword'   => $keyword
        ];

        return view('supplier/index', $data);
    }

    // Menambahkan supplier
    public function simpan()
    {
        $rules = [
            'kode_supplier' => [
                'rules' => 'required|max_length[30]|is_unique[supplier.kode_supplier]',
                'errors' => [
                    'required' => 'Kode supplier wajib diisi.',
                    'is_unique' => 'Kode supplier sudah digunakan.'
                ]
            ],
            'nama_supplier' => [
                'rules' => 'required|min_length[3]|max_length[150]',
                'errors' => [
                    'required' => 'Nama supplier wajib diisi.',
                    'min_length' => 'Nama supplier minimal 3 karakter.'
                ]
            ],
            'kontak' => 'permit_empty|max_length[30]',
            'email' => [
                'rules' => 'permit_empty|valid_email|max_length[150]',
                'errors' => [
                    'valid_email' => 'Format email tidak valid.'
                ]
            ],
            'alamat' => 'permit_empty'
        ];

        if (!$this->validate($rules)) {
            return redirect()->to(base_url('supplier'))
                ->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('modal', 'tambah');
        }

        $this->supplierModel->insert([
            'kode_supplier' => strtoupper(trim($this->request->getPost('kode_supplier'))),
            'nama_supplier' => trim($this->request->getPost('nama_supplier')),
            'kontak'        => trim((string) $this->request->getPost('kontak')),
            'email'         => trim((string) $this->request->getPost('email')),
            'alamat'        => trim((string) $this->request->getPost('alamat'))
        ]);

        return redirect()->to(base_url('supplier'))
            ->with('success', 'Data supplier berhasil ditambahkan.');
    }

    // Memperbarui supplier
    public function update($id)
    {
        $supplier = $this->supplierModel->find($id);

        if (!$supplier) {
            return redirect()->to(base_url('supplier'))
                ->with('error', 'Data supplier tidak ditemukan.');
        }

        $kodeSupplier = strtoupper(trim((string) $this->request->getPost('kode_supplier')));

        $rules = [
            'kode_supplier' => 'required|max_length[30]',
            'nama_supplier' => 'required|min_length[3]|max_length[150]',
            'kontak'        => 'permit_empty|max_length[30]',
            'email'         => 'permit_empty|valid_email|max_length[150]',
            'alamat'        => 'permit_empty'
        ];

        if (!$this->validate($rules)) {
            return redirect()->to(base_url('supplier'))
                ->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('modal', 'edit-' . $id);
        }

        // Periksa kode supplier duplikat
        $duplikat = $this->supplierModel
            ->where('kode_supplier', $kodeSupplier)
            ->where('id !=', $id)
            ->first();

        if ($duplikat) {
            return redirect()->to(base_url('supplier'))
                ->with('error', 'Kode supplier sudah digunakan.')
                ->with('modal', 'edit-' . $id);
        }

        $this->supplierModel->update($id, [
            'kode_supplier' => $kodeSupplier,
            'nama_supplier' => trim($this->request->getPost('nama_supplier')),
            'kontak'        => trim((string) $this->request->getPost('kontak')),
            'email'         => trim((string) $this->request->getPost('email')),
            'alamat'        => trim((string) $this->request->getPost('alamat'))
        ]);

        return redirect()->to(base_url('supplier'))
            ->with('success', 'Data supplier berhasil diperbarui.');
    }

    // Menghapus supplier
    public function hapus($id)
    {
        $supplier = $this->supplierModel->find($id);

        if (!$supplier) {
            return redirect()->to(base_url('supplier'))
                ->with('error', 'Data supplier tidak ditemukan.');
        }

        $this->supplierModel->delete($id);

        return redirect()->to(base_url('supplier'))
            ->with('success', 'Data supplier berhasil dihapus.');
    }
}
