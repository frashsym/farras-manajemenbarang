<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BarangModel;
use CodeIgniter\HTTP\ResponseInterface;

class Barang extends BaseController
{
    protected $barangModel;

    public function __construct()
    {
        $this->barangModel = new BarangModel();
    }

    // Menampilkan data barang
    public function index()
    {
        $data = [
            'title'     => 'Data Barang',
            'menuAktif' => 'barang',
            'barang'    => $this->barangModel
                ->orderBy('id', 'DESC')
                ->findAll()
        ];

        return view('barang/index', $data);
    }

    // Form tambah barang
    public function tambah()
    {
        $data = [
            'title'     => 'Tambah Barang',
            'menuAktif' => 'barang',
            'barang'    => null,
            'aksi'      => 'tambah'
        ];

        return view('barang/form', $data);
    }

    // Simpan barang baru
    public function simpan()
    {
        $aturan = [
            'kode_barang' => 'required|max_length[30]',
            'nama_barang' => 'required|max_length[150]',
            'kategori'    => 'permit_empty|max_length[100]',
            'stok'        => 'required|integer',
            'harga'       => 'required|decimal'
        ];

        if (!$this->validate($aturan)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Periksa kode barang agar tidak duplikat
        $kode = $this->request->getPost('kode_barang');

        if ($this->barangModel->where('kode_barang', $kode)->first()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Kode barang sudah digunakan.');
        }

        $this->barangModel->insert([
            'kode_barang' => $kode,
            'nama_barang' => $this->request->getPost('nama_barang'),
            'kategori'    => $this->request->getPost('kategori'),
            'stok'        => $this->request->getPost('stok'),
            'harga'       => $this->request->getPost('harga')
        ]);

        return redirect()->to(base_url('barang'))
            ->with('success', 'Data barang berhasil ditambahkan.');
    }

    // Form edit barang
    public function edit($id)
    {
        $barang = $this->barangModel->find($id);

        if (!$barang) {
            return redirect()->to(base_url('barang'))
                ->with('error', 'Data barang tidak ditemukan.');
        }

        $data = [
            'title'     => 'Edit Barang',
            'menuAktif' => 'barang',
            'barang'    => $barang,
            'aksi'      => 'edit'
        ];

        return view('barang/form', $data);
    }

    // Update barang
    public function update($id)
    {
        $barang = $this->barangModel->find($id);

        if (!$barang) {
            return redirect()->to(base_url('barang'))
                ->with('error', 'Data barang tidak ditemukan.');
        }

        $aturan = [
            'kode_barang' => 'required|max_length[30]',
            'nama_barang' => 'required|max_length[150]',
            'kategori'    => 'permit_empty|max_length[100]',
            'stok'        => 'required|integer',
            'harga'       => 'required|decimal'
        ];

        if (!$this->validate($aturan)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $kode = $this->request->getPost('kode_barang');

        // Periksa kode barang milik data lain
        $duplikat = $this->barangModel
            ->where('kode_barang', $kode)
            ->first();

        if ($duplikat && (int) $duplikat['id'] !== (int) $id) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Kode barang sudah digunakan.');
        }

        $this->barangModel->update($id, [
            'kode_barang' => $kode,
            'nama_barang' => $this->request->getPost('nama_barang'),
            'kategori'    => $this->request->getPost('kategori'),
            'stok'        => $this->request->getPost('stok'),
            'harga'       => $this->request->getPost('harga')
        ]);

        return redirect()->to(base_url('barang'))
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    // Hapus barang
    public function hapus($id)
    {
        $barang = $this->barangModel->find($id);

        if (!$barang) {
            return redirect()->to(base_url('barang'))
                ->with('error', 'Data barang tidak ditemukan.');
        }

        $this->barangModel->delete($id);

        return redirect()->to(base_url('barang'))
            ->with('success', 'Data barang berhasil dihapus.');
    }
}
