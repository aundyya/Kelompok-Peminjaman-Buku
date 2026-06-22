<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

$routes->get('/', function () {
    return response()->setJSON([
        'status' => true,
        'message' => 'API Peminjaman Buku berjalan'
    ]);
});

$routes->group('api', function ($routes) {
    // Petugas
    $routes->get('petugas', 'Api\PetugasController::index');
    $routes->get('petugas/(:num)', 'Api\PetugasController::show/$1');
    $routes->post('petugas', 'Api\PetugasController::create');
    $routes->put('petugas/(:num)', 'Api\PetugasController::update/$1');
    $routes->delete('petugas/(:num)', 'Api\PetugasController::delete/$1');

    // Anggota
    $routes->get('anggota', 'Api\AnggotaController::index');
    $routes->get('anggota/(:num)', 'Api\AnggotaController::show/$1');
    $routes->post('anggota', 'Api\AnggotaController::create');
    $routes->put('anggota/(:num)', 'Api\AnggotaController::update/$1');
    $routes->delete('anggota/(:num)', 'Api\AnggotaController::delete/$1');

    // Kategori
    $routes->get('kategori', 'Api\KategoriController::index');
    $routes->get('kategori/(:num)', 'Api\KategoriController::show/$1');
    $routes->post('kategori', 'Api\KategoriController::create');
    $routes->put('kategori/(:num)', 'Api\KategoriController::update/$1');
    $routes->delete('kategori/(:num)', 'Api\KategoriController::delete/$1');

    // Rak
    $routes->get('rak', 'Api\RakController::index');
    $routes->get('rak/(:num)', 'Api\RakController::show/$1');
    $routes->post('rak', 'Api\RakController::create');
    $routes->put('rak/(:num)', 'Api\RakController::update/$1');
    $routes->delete('rak/(:num)', 'Api\RakController::delete/$1');

    // Buku
    $routes->get('buku', 'Api\BukuController::index');
    $routes->get('buku/(:num)', 'Api\BukuController::show/$1');
    $routes->post('buku', 'Api\BukuController::create');
    $routes->put('buku/(:num)', 'Api\BukuController::update/$1');
    $routes->delete('buku/(:num)', 'Api\BukuController::delete/$1');

    // Peminjaman
    $routes->get('peminjaman', 'Api\PeminjamanController::index');
    $routes->get('peminjaman/(:num)', 'Api\PeminjamanController::show/$1');
    $routes->post('peminjaman', 'Api\PeminjamanController::create');
    $routes->put('peminjaman/(:num)', 'Api\PeminjamanController::update/$1');
    $routes->delete('peminjaman/(:num)', 'Api\PeminjamanController::delete/$1');

    // Detail Peminjaman
    $routes->get('detail-peminjaman', 'Api\DetailPeminjamanController::index');
    $routes->get('detail-peminjaman/(:num)', 'Api\DetailPeminjamanController::show/$1');

    // Pengembalian
    $routes->get('pengembalian', 'Api\PengembalianController::index');
    $routes->get('pengembalian/(:num)', 'Api\PengembalianController::show/$1');
    $routes->post('pengembalian', 'Api\PengembalianController::create');


    $routes->get(
        'laporan/peminjaman',
        'Api\LaporanController::peminjaman'
    );

    $routes->get(
        'laporan/pengembalian',
        'Api\LaporanController::pengembalian'
    );


    // CORS OPTIONS
    $routes->options('(:any)', function () {
        return response()
            ->setHeader('Access-Control-Allow-Origin', '*')
            ->setHeader('Access-Control-Allow-Headers', 'Origin, Content-Type, Accept, Authorization, X-Requested-With')
            ->setHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
            ->setStatusCode(200);
    });
});