<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
$errors = session()->getFlashdata('errors') ?? [];
$modalAktif = session()->getFlashdata('modal');
?>

<!-- Header -->
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Data Supplier</h3>
            </div>
            <div class="col-sm-6 text-end">
                <span class="badge text-bg-warning">
                    Manajemen Supplier
                </span>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        <!-- Pesan sukses -->
        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>
                <?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Pesan error -->
        <?php if (session()->getFlashdata('error')) : ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-circle me-2"></i>
                <?= esc(session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card card-warning card-outline">

            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h3 class="card-title">
                        <i class="bi bi-truck me-2"></i>
                        Daftar Supplier
                    </h3>

                    <button type="button" class="btn btn-warning"
                        data-bs-toggle="modal"
                        data-bs-target="#modalTambah">
                        <i class="bi bi-plus-circle me-1"></i>
                        Tambah Supplier
                    </button>
                </div>
            </div>

            <div class="card-body">

                <!-- Pencarian -->
                <form action="<?= base_url('supplier') ?>" method="get"
                    class="row g-2 mb-3">

                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" name="q"
                                class="form-control"
                                placeholder="Cari kode, nama, kontak, email, atau alamat..."
                                value="<?= esc($keyword) ?>">
                        </div>
                    </div>

                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i>
                            Cari
                        </button>

                        <a href="<?= base_url('supplier') ?>"
                            class="btn btn-secondary">
                            Reset
                        </a>
                    </div>
                </form>

                <!-- Tabel Supplier -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-warning">
                            <tr class="text-center">
                                <th width="5%">No</th>
                                <th>Kode Supplier</th>
                                <th>Nama Supplier</th>
                                <th>Kontak</th>
                                <th>Email</th>
                                <th>Alamat</th>
                                <th width="17%">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($supplier)) : ?>

                                <?php
                                $nomor = 1 + (5 * (
                                    (int) service('pager')->getCurrentPage('supplier') - 1
                                ));
                                ?>

                                <?php foreach ($supplier as $s) : ?>
                                    <tr>
                                        <td class="text-center">
                                            <?= $nomor++ ?>
                                        </td>

                                        <td>
                                            <span class="badge text-bg-primary">
                                                <?= esc($s['kode_supplier']) ?>
                                            </span>
                                        </td>

                                        <td>
                                            <i class="bi bi-building me-1 text-secondary"></i>
                                            <?= esc($s['nama_supplier']) ?>
                                        </td>

                                        <td>
                                            <?= esc($s['kontak'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <?= esc($s['email'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <?= esc($s['alamat'] ?? '-') ?>
                                        </td>

                                        <td class="text-center">

                                            <button type="button"
                                                class="btn btn-sm btn-warning btn-edit"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEdit"
                                                data-id="<?= $s['id'] ?>"
                                                data-kode="<?= esc($s['kode_supplier'], 'attr') ?>"
                                                data-nama="<?= esc($s['nama_supplier'], 'attr') ?>"
                                                data-kontak="<?= esc($s['kontak'] ?? '', 'attr') ?>"
                                                data-email="<?= esc($s['email'] ?? '', 'attr') ?>"
                                                data-alamat="<?= esc($s['alamat'] ?? '', 'attr') ?>">
                                                <i class="bi bi-pencil-square"></i>
                                                Edit
                                            </button>

                                            <form action="<?= base_url('supplier/hapus/' . $s['id']) ?>"
                                                method="post"
                                                class="d-inline"
                                                onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">

                                                <?= csrf_field() ?>

                                                <button type="submit"
                                                    class="btn btn-sm btn-danger">
                                                    <i class="bi bi-trash"></i>
                                                    Hapus
                                                </button>
                                            </form>

                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                            <?php else : ?>

                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="bi bi-inbox fs-2 text-secondary"></i>
                                        <p class="mb-0 mt-2">
                                            Data supplier tidak ditemukan.
                                        </p>
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">

                    <small class="text-secondary mb-2">
                        Menampilkan <?= count($supplier) ?> data pada halaman ini.
                    </small>

                    <div>
                        <?= $pager->only(['q'])->links('supplier', 'default_full') ?>
                    </div>

                </div>

            </div>
        </div>

    </div>
</div>


<!-- MODAL TAMBAH SUPPLIER -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form action="<?= base_url('supplier/simpan') ?>" method="post">
                <?= csrf_field() ?>

                <div class="modal-header bg-warning">
                    <h5 class="modal-title">
                        <i class="bi bi-plus-circle me-2"></i>
                        Tambah Supplier
                    </h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kode Supplier</label>
                            <input type="text" name="kode_supplier"
                                class="form-control"
                                value="<?= esc(old('kode_supplier') ?? '') ?>"
                                placeholder="Contoh: SUP001" required>
                            <?php if (isset($errors['kode_supplier'])) : ?>
                                <small class="text-danger">
                                    <?= esc($errors['kode_supplier']) ?>
                                </small>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Supplier</label>
                            <input type="text" name="nama_supplier"
                                class="form-control"
                                value="<?= esc(old('nama_supplier') ?? '') ?>"
                                placeholder="Masukkan nama supplier" required>
                            <?php if (isset($errors['nama_supplier'])) : ?>
                                <small class="text-danger">
                                    <?= esc($errors['nama_supplier']) ?>
                                </small>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nomor Kontak</label>
                            <input type="text" name="kontak"
                                class="form-control"
                                value="<?= esc(old('kontak') ?? '') ?>"
                                placeholder="Masukkan nomor telepon">
                            <?php if (isset($errors['kontak'])) : ?>
                                <small class="text-danger">
                                    <?= esc($errors['kontak']) ?>
                                </small>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email"
                                class="form-control"
                                value="<?= esc(old('email') ?? '') ?>"
                                placeholder="supplier@email.com">
                            <?php if (isset($errors['email'])) : ?>
                                <small class="text-danger">
                                    <?= esc($errors['email']) ?>
                                </small>
                            <?php endif; ?>
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control"
                                rows="3"
                                placeholder="Masukkan alamat supplier"><?= esc(old('alamat') ?? '') ?></textarea>
                        </div>

                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-save me-1"></i>
                        Simpan Supplier
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


<!-- MODAL EDIT SUPPLIER -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form id="formEdit" method="post">
                <?= csrf_field() ?>

                <div class="modal-header bg-warning">
                    <h5 class="modal-title">
                        <i class="bi bi-pencil-square me-2"></i>
                        Edit Supplier
                    </h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kode Supplier</label>
                            <input type="text" name="kode_supplier"
                                id="edit_kode"
                                class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Supplier</label>
                            <input type="text" name="nama_supplier"
                                id="edit_nama"
                                class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nomor Kontak</label>
                            <input type="text" name="kontak"
                                id="edit_kontak"
                                class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email"
                                id="edit_email"
                                class="form-control">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" id="edit_alamat"
                                class="form-control"
                                rows="3"></textarea>
                        </div>

                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-save me-1"></i>
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<?= $this->endSection() ?>


<?= $this->section('scripts') ?>

<script>
    // Mengisi data ke modal edit
    document.querySelectorAll('.btn-edit').forEach(function(button) {

        button.addEventListener('click', function() {

            const id = this.dataset.id;

            document.getElementById('formEdit').action =
                '<?= base_url('supplier/update') ?>/' + id;

            document.getElementById('edit_kode').value =
                this.dataset.kode;

            document.getElementById('edit_nama').value =
                this.dataset.nama;

            document.getElementById('edit_kontak').value =
                this.dataset.kontak;

            document.getElementById('edit_email').value =
                this.dataset.email;

            document.getElementById('edit_alamat').value =
                this.dataset.alamat;
        });
    });

    // Membuka kembali modal jika validasi gagal
    document.addEventListener('DOMContentLoaded', function() {

        const modalAktif = <?= json_encode($modalAktif ?? '') ?>;

        if (modalAktif === 'tambah') {
            new bootstrap.Modal(
                document.getElementById('modalTambah')
            ).show();
        }

        if (modalAktif.startsWith('edit-')) {

            const id = modalAktif.replace('edit-', '');

            const tombol = document.querySelector(
                '.btn-edit[data-id="' + id + '"]'
            );

            if (tombol) {
                tombol.click();
            }
        }

    });
</script>

<?= $this->endSection() ?>