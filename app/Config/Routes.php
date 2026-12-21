<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Halaman awal dan login
$routes->get('/', 'AuthWeb::index');
$routes->get('login', 'AuthWeb::index');
$routes->post('login', 'AuthWeb::prosesLogin');

// Logout
$routes->get('logout', 'AuthWeb::logout');


// ========================================
// HALAMAN YANG MEMBUTUHKAN LOGIN
// ========================================

$routes->group('', ['filter' => 'auth'], static function ($routes) {

    // Dashboard dapat diakses Admin dan User
    $routes->get('dashboard', 'Dashboard::index');

    // ====================================
    // KHUSUS ADMIN
    // ====================================

    $routes->group('', ['filter' => 'role:admin'], static function ($routes) {

        // Data Barang
        $routes->get('barang', 'Barang::index');
        $routes->post('barang/simpan', 'Barang::simpan');
        $routes->post('barang/update/(:num)', 'Barang::update/$1');
        $routes->post('barang/hapus/(:num)', 'Barang::hapus/$1');

        // Routes Data Pengguna
        $routes->get('pengguna', 'Pengguna::index');
        $routes->post('pengguna/simpan', 'Pengguna::simpan');
        $routes->post('pengguna/update/(:num)', 'Pengguna::update/$1');
        $routes->post('pengguna/hapus/(:num)', 'Pengguna::hapus/$1');

        // Routes Data Supplier
        $routes->get('supplier', 'Supplier::index');
        $routes->post('supplier/simpan', 'Supplier::simpan');
        $routes->post('supplier/update/(:num)', 'Supplier::update/$1');
        $routes->post('supplier/hapus/(:num)', 'Supplier::hapus/$1');
    });


    // ====================================
    // ADMIN DAN USER
    // ====================================

    // Transaksi Masuk
    // Aktifkan setelah Controller dibuat
    // $routes->get('transaksi-masuk', 'TransaksiMasuk::index');

    // Transaksi Keluar
    // Aktifkan setelah Controller dibuat
    // $routes->get('transaksi-keluar', 'TransaksiKeluar::index');

    // Laporan
    // Aktifkan setelah Controller dibuat
    // $routes->get('laporan', 'Laporan::index');

});
