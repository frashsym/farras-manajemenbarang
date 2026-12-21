<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Header Halaman -->
<div class="app-content-header">
    <div class="container-fluid">
        <h3 class="mb-0">Dashboard</h3>
    </div>
</div>

<!-- Isi Dashboard -->
<div class="app-content">
    <div class="container-fluid">

        <div class="row">

            <?php if (session()->get('role') === 'admin') : ?>

                <!-- Barang -->
                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-primary">
                        <div class="inner">
                            <h3>Barang</h3>
                            <p>Kelola data barang</p>
                        </div>

                        <div class="small-box-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>

                        <a href="<?= base_url('barang') ?>"
                            class="small-box-footer link-light link-underline-opacity-0">
                            Buka Data Barang
                            <i class="bi bi-arrow-right-circle"></i>
                        </a>
                    </div>
                </div>

                <!-- Pengguna -->
                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-success">
                        <div class="inner">
                            <h3>Pengguna</h3>
                            <p>Kelola Data Pengguna</p>
                        </div>

                        <div class="small-box-icon">
                            <i class="bi bi-people"></i>
                        </div>

                        <a href="<?= base_url('pengguna') ?>"
                            class="small-box-footer link-light link-underline-opacity-0">
                            Buka Data Pengguna
                            <i class="bi bi-arrow-right-circle"></i>
                        </a>
                    </div>
                </div>

                <!-- Transaksi Barang Masuk -->
                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-info">
                        <div class="inner">
                            <h3>Barang Masuk</h3>
                            <p>Catat Transaksi Barang Masuk</p>
                        </div>
                        <div class="small-box-icon">
                            <i class="bi bi-box-arrow-in-down"></i>
                        </div>
                        <a href="<?= base_url('transaksi-masuk') ?>"
                            class="small-box-footer link-light link-underline-opacity-0">
                            Buka Transaksi Masuk
                            <i class="bi bi-arrow-right-circle"></i>
                        </a>
                    </div>
                </div>

                <!-- Transaksi Barang Keluar -->
                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-secondary">
                        <div class="inner">
                            <h3>Barang Keluar</h3>
                            <p>Catat Transaksi Barang Keluar</p>
                        </div>
                        <div class="small-box-icon">
                            <i class="bi bi-box-arrow-up"></i>
                        </div>
                        <a href="<?= base_url('transaksi-keluar') ?>"
                            class="small-box-footer link-light link-underline-opacity-0">
                            Buka Transaksi Keluar
                            <i class="bi bi-arrow-right-circle"></i>
                        </a>
                    </div>
                </div>

                <!-- Supplier -->
                <div class="col-lg-3 col-6">
                    <div class="small-box text-bg-warning">
                        <div class="inner">
                            <h3>Supplier</h3>
                            <p>Kelola Data Supplier</p>
                        </div>

                        <div class="small-box-icon">
                            <i class="bi bi-truck"></i>
                        </div>

                        <a href="<?= base_url('supplier') ?>"
                            class="small-box-footer link-dark link-underline-opacity-0">
                            Buka Data Supplier
                            <i class="bi bi-arrow-right-circle"></i>
                        </a>
                    </div>
                </div>

            <?php endif; ?>

            <!-- Laporan -->
            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-danger">
                    <div class="inner">
                        <h3>Laporan</h3>
                        <p>Kelola Data Laporan</p>
                    </div>

                    <div class="small-box-icon">
                        <i class="bi bi-database"></i>
                    </div>

                    <a href="<?= base_url('laporan') ?>"
                        class="small-box-footer link-light link-underline-opacity-0">
                        Buka Data Laporan
                        <i class="bi bi-arrow-right-circle"></i>
                    </a>
                </div>
            </div>

        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Selamat Datang</h3>
            </div>

            <div class="card-body">
                Aplikasi Manajemen Data Barang berhasil dijalankan.
                Selanjutnya, kita akan membuat halaman CRUD barang
                dengan tampilan AdminLTE.
            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>