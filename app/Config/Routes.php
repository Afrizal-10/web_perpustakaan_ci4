<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', function() {
    return redirect()->to('/login');
});


    // Auth
    $routes->get('/login', 'AuthController::login');
    $routes->post('/login', 'AuthController::loginProcess');
    $routes->get('/register', 'AuthController::register');
    $routes->post('/register', 'AuthController::registerProcess');
    $routes->get('/logout', 'AuthController::logout');


// Admin
$routes->group('admin', function ($routes) {
    $routes->get('dashboard', 'AdminController::dashboard');
    // Anggota
    $routes->get('anggota', 'AnggotaController::index');
    $routes->post('anggota/store', 'AnggotaController::store');
    $routes->post('anggota/update/(:num)', 'AnggotaController::update/$1');
    $routes->get('anggota/delete/(:num)', 'AnggotaController::delete/$1');
    // Petugas
    $routes->get('petugas', 'PetugasController::index');
    $routes->post('petugas/store', 'PetugasController::store');
    $routes->post('petugas/update/(:num)', 'PetugasController::update/$1');
    $routes->get('petugas/delete/(:num)', 'PetugasController::delete/$1');
    // Buku
    $routes->get('buku', 'BukuController::index');
    $routes->post('buku/store', 'BukuController::store');
    $routes->get('buku/create', 'BukuController::create'); 
    $routes->get('buku/edit/(:num)', 'BukuController::edit/$1');
    $routes->post('buku/update/(:num)', 'BukuController::update/$1');
    $routes->get('buku/delete/(:num)', 'BukuController::delete/$1');
    // Peminjaman
    $routes->get('peminjaman', 'PeminjamanController::index');
    $routes->post('peminjaman/store', 'PeminjamanController::store');
    $routes->get('peminjaman/delete/(:num)', 'PeminjamanController::delete/$1');
    // Pengembalian
    $routes->get('pengembalian', 'PengembalianController::index');
    $routes->get('pengembalian/kembalikan/(:num)', 'PengembalianController::kembalikan/$1');
    $routes->get('pengembalian/delete/(:num)', 'PengembalianController::delete/$1');
    // Denda
    $routes->get('denda', 'DendaController::index');
    $routes->get('denda/bayar/(:num)', 'DendaController::bayar/$1');
    $routes->get('denda/delete/(:num)', 'DendaController::delete/$1');
    // Pesan
    $routes->get('pesan', 'PesanController::index');
    $routes->post('pesan/hapus/(:num)', 'PesanController::hapus/$1');
});


// Anggota
$routes->group('anggota', function ($routes) {
    $routes->get('home', 'AnggotaPageController::home');
    $routes->get('layanan', 'AnggotaPageController::layanan');
    $routes->get('contact', 'AnggotaPageController::contact');
    $routes->get('riwayat', 'AnggotaPageController::riwayat');
    $routes->get('riwayat/detail/(:num)', 'AnggotaPageController::detailRiwayat/$1');
    $routes->post('pesan/kirim', 'PesanController::kirim');
    // Buku Anggota
    $routes->get('buku/ajaxSearch', 'BukuController::ajaxSearch');
    $routes->get('buku', 'BukuController::anggotaIndex');
    $routes->get('buku/detail/(:num)', 'BukuController::anggotaDetail/$1');
    $routes->post('pinjam', 'PeminjamanController::pinjam');
    $routes->post('riwayat/hapus/(:num)', 'PeminjamanController::hapusRiwayat/$1');
});
