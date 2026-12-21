<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */


// Dashboard
$routes->get('/dashboard', 'Dashboard::index');

// Data Karyawan

$routes->get('karyawan', 'Karyawan::index');
$routes->get('karyawan/create', 'Karyawan::create');
$routes->post('karyawan/store', 'Karyawan::store');
$routes->get('karyawan/edit/(:num)', 'Karyawan::edit/$1');
$routes->post('karyawan/update/(:num)', 'Karyawan::update/$1');
$routes->post('karyawan/delete/(:num)', 'Karyawan::delete/$1');


// Route Kategori Barang
$routes->get('kategori_barang', 'KategoriBarang::index');
$routes->get('kategori_barang/create', 'KategoriBarang::create');
$routes->post('kategori_barang/store', 'KategoriBarang::store');
$routes->get('kategori_barang/edit/(:num)', 'KategoriBarang::edit/$1');
$routes->post('kategori_barang/update/(:num)', 'KategoriBarang::update/$1');
$routes->post('kategori_barang/delete/(:num)', 'KategoriBarang::delete/$1');


// Data Barang
$routes->get('/barang', 'Barang::index');
$routes->get('/barang/create', 'Barang::create');
$routes->post('/barang/store', 'Barang::store');
$routes->get('/barang/edit/(:num)', 'Barang::edit/$1');
$routes->post('/barang/update/(:num)', 'Barang::update/$1');
$routes->post('/barang/delete/(:num)', 'Barang::delete/$1');

// Peminjaman
$routes->get('/peminjaman', 'Peminjaman::index');
$routes->get('/peminjaman/create', 'Peminjaman::create');
$routes->post('/peminjaman/store', 'Peminjaman::store');
$routes->get('/peminjaman/detail/(:num)', 'Peminjaman::detail/$1');
$routes->get('/peminjaman/edit/(:num)', 'Peminjaman::edit/$1');
$routes->post('/peminjaman/update/(:num)', 'Peminjaman::update/$1');
$routes->post('/peminjaman/delete/(:num)', 'Peminjaman::delete/$1');

// Riwayat Barang
$routes->get('/riwayat-barang', 'RiwayatBarang::index');
$routes->get('/riwayat-barang/create', 'RiwayatBarang::create');
$routes->post('/riwayat-barang/store', 'RiwayatBarang::store');
$routes->get('/riwayat-barang/edit/(:num)', 'RiwayatBarang::edit/$1');
$routes->post('/riwayat-barang/update/(:num)', 'RiwayatBarang::update/$1');
$routes->post('/riwayat-barang/delete/(:num)', 'RiwayatBarang::delete/$1');

// Pengelolaan Users
// Pengelolaan Users
$routes->get('users', 'Users::index');
$routes->get('users/create', 'Users::create');
$routes->post('users/store', 'Users::store');
?>