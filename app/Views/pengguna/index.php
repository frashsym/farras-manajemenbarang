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
                <h3 class="mb-0">Data Pengguna</h3>
            </div>
            <div class="col-sm-6 text-end">
                <span class="badge text-bg-primary">
                    Manajemen Pengguna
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

        <div class="card card-primary card-outline">

            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                    <h3 class="card-title">
                        <i class="bi bi-people me-2"></i>
                        Daftar Pengguna
                    </h3>

                    <button type="button"
                        class="btn btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#modalTambah">
                        <i class="bi bi-person-plus me-1"></i>
                        Tambah Pengguna
                    </button>

                </div>
            </div>

            <div class="card-body">

                <!-- Pencarian -->
                <form action="<?= base_url('pengguna') ?>" method="get"
                    class="row g-2 mb-3">

                    <div class="col-md-5">
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text"
                                name="q"
                                class="form-control"
                                placeholder="Cari nama, username, atau email..."
                                value="<?= esc($keyword) ?>">
                        </div>
                    </div>

                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">
                            Cari
                        </button>
                        <a href="<?= base_url('pengguna') ?>"
                            class="btn btn-secondary">
                            Reset
                        </a>
                    </div>

                </form>

                <!-- Tabel -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-primary">
                            <tr class="text-center">
                                <th width="5%">No</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th width="12%">Role</th>
                                <th width="18%">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($pengguna)) : ?>

                                <?php
                                $nomor = 1 + (5 * ((int) service('pager')->getCurrentPage('pengguna') - 1));
                                ?>

                                <?php foreach ($pengguna as $p) : ?>

                                    <tr>
                                        <td class="text-center">
                                            <?= $nomor++ ?>
                                        </td>

                                        <td><?= esc($p['nama']) ?></td>

                                        <td>
                                            <i class="bi bi-person me-1 text-secondary"></i>
                                            <?= esc($p['username']) ?>
                                        </td>

                                        <td>
                                            <i class="bi bi-envelope me-1 text-secondary"></i>
                                            <?= esc($p['email']) ?>
                                        </td>

                                        <td class="text-center">
                                            <?php if ($p['role'] === 'admin') : ?>
                                                <span class="badge text-bg-success">
                                                    Admin
                                                </span>
                                            <?php else : ?>
                                                <span class="badge text-bg-info">
                                                    User
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <td class="text-center">

                                            <button type="button"
                                                class="btn btn-sm btn-warning btn-edit"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEdit"
                                                data-id="<?= $p['id'] ?>"
                                                data-nama="<?= esc($p['nama'], 'attr') ?>"
                                                data-username="<?= esc($p['username'], 'attr') ?>"
                                                data-email="<?= esc($p['email'], 'attr') ?>"
                                                data-role="<?= esc($p['role'], 'attr') ?>">
                                                <i class="bi bi-pencil-square"></i>
                                                Edit
                                            </button>

                                            <form action="<?= base_url('pengguna/hapus/' . $p['id']) ?>"
                                                method="post"
                                                class="d-inline"
                                                onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">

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
                                    <td colspan="6" class="text-center py-4">
                                        <i class="bi bi-inbox fs-2 text-secondary"></i>
                                        <p class="mb-0 mt-2">
                                            Data pengguna tidak ditemukan.
                                        </p>
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>
                    </table>
                </div>

                <!-- Informasi dan Pagination -->
                <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">

                    <small class="text-secondary mb-2">
                        Menampilkan <?= count($pengguna) ?> data pada halaman ini.
                    </small>

                    <div>
                        <?= $pager->only(['q'])->links('pengguna', 'default_full') ?>
                    </div>

                </div>

            </div>
        </div>

    </div>
</div>


<!-- MODAL TAMBAH PENGGUNA -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="<?= base_url('pengguna/simpan') ?>" method="post">
                <?= csrf_field() ?>

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-person-plus me-2"></i>
                        Tambah Pengguna
                    </h5>
                    <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control"
                            value="<?= esc(old('nama') ?? '') ?>"
                            required>
                        <?php if (isset($errors['nama'])) : ?>
                            <small class="text-danger"><?= esc($errors['nama']) ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control"
                            value="<?= esc(old('username') ?? '') ?>"
                            required>
                        <?php if (isset($errors['username'])) : ?>
                            <small class="text-danger"><?= esc($errors['username']) ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                            value="<?= esc(old('email') ?? '') ?>"
                            required>
                        <?php if (isset($errors['email'])) : ?>
                            <small class="text-danger"><?= esc($errors['email']) ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control"
                            minlength="8" required>
                        <small class="text-secondary">
                            Minimal 8 karakter.
                        </small>
                        <?php if (isset($errors['password'])) : ?>
                            <br>
                            <small class="text-danger"><?= esc($errors['password']) ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role Pengguna</label>
                        <select name="role" class="form-select" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="admin" <?= old('role') === 'admin' ? 'selected' : '' ?>>
                                Admin
                            </option>
                            <option value="user" <?= old('role') === 'user' ? 'selected' : '' ?>>
                                User
                            </option>
                        </select>
                        <?php if (isset($errors['role'])) : ?>
                            <small class="text-danger"><?= esc($errors['role']) ?></small>
                        <?php endif; ?>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


<!-- MODAL EDIT PENGGUNA -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form id="formEdit" method="post">
                <?= csrf_field() ?>

                <div class="modal-header bg-warning">
                    <h5 class="modal-title">
                        <i class="bi bi-pencil-square me-2"></i>
                        Edit Pengguna
                    </h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" id="edit_nama"
                            class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" id="edit_username"
                            class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" id="edit_email"
                            class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Password Baru
                            <small class="text-secondary">(Opsional)</small>
                        </label>
                        <input type="password" name="password"
                            class="form-control" minlength="8"
                            placeholder="Kosongkan jika tidak diubah">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role Pengguna</label>
                        <select name="role" id="edit_role"
                            class="form-select" required>
                            <option value="admin">Admin</option>
                            <option value="user">User</option>
                        </select>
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
                '<?= base_url('pengguna/update') ?>/' + id;

            document.getElementById('edit_nama').value =
                this.dataset.nama;

            document.getElementById('edit_username').value =
                this.dataset.username;

            document.getElementById('edit_email').value =
                this.dataset.email;

            document.getElementById('edit_role').value =
                this.dataset.role;
        });
    });

    // Membuka kembali modal jika validasi gagal
    document.addEventListener('DOMContentLoaded', function() {
        const modalAktif = <?= json_encode($modalAktif ?? '') ?>;

        if (modalAktif === 'tambah') {
            new bootstrap.Modal(document.getElementById('modalTambah')).show();
        }

        // Jika validasi edit gagal, buka modal edit terkait.
        // Data tetap bisa dipilih ulang dari tabel.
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