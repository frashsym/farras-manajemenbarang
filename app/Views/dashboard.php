<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Manajemen Barang</title>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="<?= base_url('assets/adminlte/bootstrap-icons/font/bootstrap-icons.min.css') ?>">

    <!-- OverlayScrollbars -->
    <link rel="stylesheet"
          href="<?= base_url('assets/adminlte/overlayscrollbars/styles/overlayscrollbars.min.css') ?>">

    <!-- AdminLTE 4 -->
    <link rel="stylesheet"
          href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- Navbar -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <span class="nav-link">
                        <i class="bi bi-box-seam"></i>
                        Sistem Manajemen Barang
                    </span>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="<?= base_url('dashboard') ?>"
               class="brand-link text-decoration-none">
                <span class="brand-text fw-light">
                    Manajemen Barang
                </span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview"
                    role="menu">

                    <li class="nav-item">
                        <a href="<?= base_url('dashboard') ?>"
                           class="nav-link active">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= base_url('barang') ?>"
                           class="nav-link">
                            <i class="nav-icon bi bi-box-seam"></i>
                            <p>Data Barang</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    <!-- Konten utama -->
    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h3 class="mb-0">Dashboard</h3>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <div class="row">

                    <div class="col-lg-4 col-12">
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

                    <div class="col-lg-4 col-12">
                        <div class="small-box text-bg-success">
                            <div class="inner">
                                <h3>API</h3>
                                <p>Layanan data untuk Android</p>
                            </div>
                            <div class="small-box-icon">
                                <i class="bi bi-phone"></i>
                            </div>
                            <a href="<?= base_url('api/barang') ?>"
                               class="small-box-footer link-light link-underline-opacity-0">
                                Lihat Data API
                                <i class="bi bi-arrow-right-circle"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-4 col-12">
                        <div class="small-box text-bg-warning">
                            <div class="inner">
                                <h3>MySQL</h3>
                                <p>Database aplikasi</p>
                            </div>
                            <div class="small-box-icon">
                                <i class="bi bi-database"></i>
                            </div>
                            <a href="<?= base_url('api/barang') ?>"
                               class="small-box-footer link-dark link-underline-opacity-0">
                                Periksa Data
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
    </main>

    <!-- Footer -->
    <footer class="app-footer">
        <strong>Manajemen Barang</strong>
        <span class="float-end">CodeIgniter 4 &amp; AdminLTE 4</span>
    </footer>

</div>

<!-- JavaScript -->
<script src="<?= base_url('assets/adminlte/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/adminlte/overlayscrollbars/browser/overlayscrollbars.browser.es6.min.js') ?>"></script>
<script src="<?= base_url('assets/adminlte/js/adminlte.min.js') ?>"></script>

</body>
</html>
