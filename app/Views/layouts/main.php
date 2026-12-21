<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= esc($title ?? 'Manajemen Barang') ?></title>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="<?= base_url('assets/adminlte/bootstrap-icons/font/bootstrap-icons.min.css') ?>">

    <!-- OverlayScrollbars -->
    <link rel="stylesheet"
        href="<?= base_url('assets/adminlte/overlayscrollbars/styles/overlayscrollbars.min.css') ?>">

    <!-- AdminLTE 4 -->
    <link rel="stylesheet"
        href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">

    <!-- CUSTOM CSS -->
    <style>
        /* ==============================
           NAVBAR
        ============================== */

        .app-header {
            min-height: 56px;
            z-index: 1030;
        }

        .btn-sidebar {
            border: none;
            background: transparent;
            font-size: 24px;
            color: #333;
            padding: 5px 12px;
            cursor: pointer;
        }

        .btn-sidebar:hover {
            color: #0d6efd;
        }

        .judul-aplikasi {
            font-size: 15px;
            font-weight: 600;
        }

        .navbar-user {
            display: flex;
            align-items: center;
            gap: 7px;
        }


        /* ==============================
           SIDEBAR
        ============================== */

        .app-sidebar {
            z-index: 1040;
        }

        .sidebar-brand {
            min-height: 56px;
            display: flex;
            align-items: center;
        }

        .brand-link {
            width: 100%;
        }

        .sidebar-menu .nav-link {
            cursor: pointer;
        }

        .sidebar-menu .nav-treeview {
            padding-left: 10px;
        }

        .sidebar-menu .nav-link.active {
            font-weight: 600;
        }


        /* ==============================
           MAIN CONTENT
        ============================== */

        .app-main {
            min-width: 0;
            overflow-x: hidden;
        }

        .app-content {
            min-width: 0;
        }

        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }


        /* ==============================
           FOOTER
        ============================== */

        .app-footer {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 5px;
            font-size: 13px;
        }


        /* ==============================
           RESPONSIVE HANDPHONE
        ============================== */

        @media (max-width: 767.98px) {

            .judul-aplikasi {
                font-size: 12px;
            }

            .btn-sidebar {
                font-size: 22px;
                padding: 5px 8px;
            }

            .app-main {
                margin-left: 0 !important;
                width: 100%;
            }

            .app-footer {
                font-size: 11px;
                padding: 10px;
            }

            .app-footer span {
                float: none !important;
            }

            .card {
                margin-bottom: 15px;
            }

            .table {
                font-size: 12px;
            }

            .btn {
                font-size: 12px;
            }

            .navbar-user .nama-user {
                display: none;
            }

        }
    </style>

</head>


<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

    <div class="app-wrapper">


        <!-- =====================================
         NAVBAR
    ====================================== -->

        <nav class="app-header navbar navbar-expand bg-body shadow-sm">

            <div class="container-fluid">

                <ul class="navbar-nav align-items-center w-100">

                    <!-- TOMBOL SIDEBAR -->
                    <li class="nav-item">

                        <button type="button"
                            class="btn-sidebar"
                            data-lte-toggle="sidebar"
                            aria-label="Buka atau tutup menu"
                            title="Menu">

                            <i class="bi bi-list"></i>

                        </button>

                    </li>


                    <!-- JUDUL APLIKASI -->
                    <li class="nav-item">

                        <span class="nav-link judul-aplikasi">

                            <i class="bi bi-box-seam text-primary"></i>

                            Sistem Manajemen Barang

                        </span>

                    </li>


                    <!-- INFORMASI PENGGUNA -->
                    <?php if (session()->get('login') === true) : ?>

                        <li class="nav-item dropdown ms-auto">

                            <a class="nav-link dropdown-toggle navbar-user"
                                href="#"
                                role="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false">

                                <i class="bi bi-person-circle fs-5"></i>

                                <span class="nama-user">
                                    <?= esc(session()->get('nama')) ?>
                                </span>

                                <span class="badge bg-primary">
                                    <?= esc(strtoupper(session()->get('role'))) ?>
                                </span>

                            </a>


                            <!-- DROPDOWN PROFIL -->
                            <ul class="dropdown-menu dropdown-menu-end shadow">

                                <li class="px-3 py-2">

                                    <strong>
                                        <?= esc(session()->get('nama')) ?>
                                    </strong>

                                    <br>

                                    <small class="text-secondary">
                                        <?= esc(session()->get('username')) ?>
                                    </small>

                                    <br>

                                    <span class="badge bg-primary mt-1">
                                        <?= esc(strtoupper(session()->get('role'))) ?>
                                    </span>

                                </li>


                                <li>
                                    <hr class="dropdown-divider">
                                </li>


                                <li>

                                    <a href="<?= base_url('logout') ?>"
                                        class="dropdown-item text-danger"
                                        onclick="return confirm('Apakah Anda yakin ingin logout?')">

                                        <i class="bi bi-box-arrow-right me-2"></i>

                                        Logout

                                    </a>

                                </li>

                            </ul>

                        </li>

                    <?php endif; ?>

                </ul>

            </div>

        </nav>



        <!-- =====================================
         SIDEBAR
    ====================================== -->

        <?php
        $role = session()->get('role');
        $menuAktif = $menuAktif ?? '';

        $masterDataAktif = in_array(
            $menuAktif,
            ['barang', 'pengguna', 'supplier'],
            true
        );
        ?>

        <aside class="app-sidebar bg-dark shadow"
            data-bs-theme="dark">


            <!-- BRAND -->
            <div class="sidebar-brand">

                <a href="<?= base_url('dashboard') ?>"
                    class="brand-link text-decoration-none">

                    <span class="brand-text fw-light">

                        <i class="bi bi-box-seam me-2"></i>

                        Manajemen Barang

                    </span>

                </a>

            </div>



            <!-- MENU SIDEBAR -->
            <div class="sidebar-wrapper">

                <nav class="mt-2">

                    <ul class="nav sidebar-menu flex-column"
                        data-lte-toggle="treeview"
                        role="menu"
                        data-accordion="false">


                        <!-- DASHBOARD -->
                        <li class="nav-item">

                            <a href="<?= base_url('dashboard') ?>"
                                class="nav-link <?= $menuAktif == 'dashboard' ? 'active' : '' ?>">

                                <i class="nav-icon bi bi-speedometer2"></i>

                                <p>Dashboard</p>

                            </a>

                        </li>



                        <!-- MASTER DATA KHUSUS ADMIN -->
                        <?php if ($role === 'admin') : ?>

                            <li class="nav-item <?= $masterDataAktif ? 'menu-open' : '' ?>">

                                <a href="#"
                                    class="nav-link <?= $masterDataAktif ? 'active' : '' ?>">

                                    <i class="nav-icon bi bi-folder-fill"></i>

                                    <p>
                                        Master Data

                                        <i class="nav-arrow bi bi-chevron-right"></i>
                                    </p>

                                </a>


                                <!-- SUBMENU -->
                                <ul class="nav nav-treeview">


                                    <!-- DATA BARANG -->
                                    <li class="nav-item">

                                        <a href="<?= base_url('barang') ?>"
                                            class="nav-link <?= $menuAktif == 'barang' ? 'active' : '' ?>">

                                            <i class="nav-icon bi bi-box-seam"></i>

                                            <p>Data Barang</p>

                                        </a>

                                    </li>


                                    <!-- DATA PENGGUNA -->
                                    <li class="nav-item">

                                        <a href="<?= base_url('pengguna') ?>"
                                            class="nav-link <?= $menuAktif == 'pengguna' ? 'active' : '' ?>">

                                            <i class="nav-icon bi bi-people"></i>

                                            <p>Data Pengguna</p>

                                        </a>

                                    </li>


                                    <!-- DATA SUPPLIER -->
                                    <li class="nav-item">

                                        <a href="<?= base_url('supplier') ?>"
                                            class="nav-link <?= $menuAktif == 'supplier' ? 'active' : '' ?>">

                                            <i class="nav-icon bi bi-truck"></i>

                                            <p>Data Supplier</p>

                                        </a>

                                    </li>


                                </ul>

                            </li>

                        <?php endif; ?>



                        <!-- TRANSAKSI MASUK -->
                        <li class="nav-item">

                            <a href="<?= base_url('transaksi-masuk') ?>"
                                class="nav-link <?= $menuAktif == 'transaksi-masuk' ? 'active' : '' ?>">

                                <i class="nav-icon bi bi-box-arrow-in-down"></i>

                                <p>Transaksi Masuk</p>

                            </a>

                        </li>



                        <!-- TRANSAKSI KELUAR -->
                        <li class="nav-item">

                            <a href="<?= base_url('transaksi-keluar') ?>"
                                class="nav-link <?= $menuAktif == 'transaksi-keluar' ? 'active' : '' ?>">

                                <i class="nav-icon bi bi-box-arrow-up"></i>

                                <p>Transaksi Keluar</p>

                            </a>

                        </li>



                        <!-- LAPORAN -->
                        <li class="nav-item">

                            <a href="<?= base_url('laporan') ?>"
                                class="nav-link <?= $menuAktif == 'laporan' ? 'active' : '' ?>">

                                <i class="nav-icon bi bi-file-earmark-bar-graph"></i>

                                <p>Laporan</p>

                            </a>

                        </li>


                    </ul>

                </nav>

            </div>

        </aside>



        <!-- =====================================
         KONTEN UTAMA
    ====================================== -->

        <main class="app-main">

            <?= $this->renderSection('content') ?>

        </main>



        <!-- =====================================
         FOOTER
    ====================================== -->

        <footer class="app-footer">

            <strong>Manajemen Barang</strong>

            <span>
                CodeIgniter 4 &amp; AdminLTE 4
            </span>

        </footer>


    </div>



    <!-- =====================================
     JAVASCRIPT
====================================== -->

    <!-- Bootstrap -->
    <script src="<?= base_url('assets/adminlte/js/bootstrap.bundle.min.js') ?>"></script>

    <!-- OverlayScrollbars -->
    <script src="<?= base_url('assets/adminlte/overlayscrollbars/browser/overlayscrollbars.browser.es6.min.js') ?>"></script>

    <!-- AdminLTE -->
    <script src="<?= base_url('assets/adminlte/js/adminlte.min.js') ?>"></script>

    <!-- Script Halaman -->
    <?= $this->renderSection('scripts') ?>


</body>

</html>