
<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Dashboard::index');
$routes->get('dashboard', 'Dashboard::index');

// KARYAWAN
$routes->group('karyawan', function ($routes) {
    $routes->get('/', 'Karyawan::index');
    $routes->get('create', 'Karyawan::create');
    $routes->post('store', 'Karyawan::store');
    $routes->get('edit/(:num)', 'Karyawan::edit/$1');
    $routes->post('update/(:num)', 'Karyawan::update/$1');
    $routes->post('delete/(:num)', 'Karyawan::delete/$1');
});

// KATEGORI BARANG
$routes->group('kategori_barang', function ($routes) {
    $routes->get('/', 'KategoriBarang::index');
    $routes->get('create', 'KategoriBarang::create');
    $routes->post('store', 'KategoriBarang::store');
    $routes->get('edit/(:num)', 'KategoriBarang::edit/$1');
    $routes->post('update/(:num)', 'KategoriBarang::update/$1');
    $routes->post('delete/(:num)', 'KategoriBarang::delete/$1');
});

// BARANG
$routes->group('barang', function ($routes) {
    $routes->get('/', 'Barang::index');
    $routes->get('create', 'Barang::create');
    $routes->post('store', 'Barang::store');
    $routes->get('edit/(:num)', 'Barang::edit/$1');
    $routes->post('update/(:num)', 'Barang::update/$1');
    $routes->post('delete/(:num)', 'Barang::delete/$1');
});

// PEMINJAMAN
$routes->group('peminjaman', function ($routes) {
    $routes->get('/', 'peminjaman::index');
    $routes->get('create', 'Peminjaman::create');
    $routes->post('store', 'Peminjaman::store');
    $routes->get('edit/(:num)', 'Peminjaman::edit/$1');
    $routes->post('update/(:num)', 'Peminjaman::update/$1');
    $routes->post('delete/(:num)', 'Peminjaman::delete/$1');
});

// RIWAYAT BARANG
$routes->get('riwayat_barang', 'RiwayatBarang::index');
