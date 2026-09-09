<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Authentication (public)
$routes->get('/', 'AuthController::login');
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::loginCheck');
$routes->get('/logout', 'AuthController::logout');

// Protected routes (require auth)
$routes->group('', ['filter' => 'auth'], function ($routes) {
    // Dashboard
    $routes->get('/dashboard', 'Dashboard::index');
    $routes->get('/dashboard/export', 'Dashboard::export');
    $routes->get('/dashboard/export/download/(:alpha)/(:alpha)', 'Dashboard::exportDownload/$1/$2');

    // Import Excel
    $routes->get('/import', 'ImportController::index');
    $routes->post('/import/process', 'ImportController::process');

    // Data Sekolah (kamar + kurikulum)
    $routes->group('sekolah', ['filter' => 'auth:0'], function ($routes) {
        $routes->get('/', 'SekolahController::index');
        $routes->post('kamar', 'SekolahController::storeKamar');
        $routes->post('kamar/update/(:num)', 'SekolahController::updateKamar/$1');
        $routes->post('kamar/delete/(:num)', 'SekolahController::deleteKamar/$1');
        $routes->post('kurikulum', 'SekolahController::updateKurikulum');
        $routes->post('kurikulum/delete', 'SekolahController::deleteKurikulum');
    });

    // Data Asatidz (UserModel role user=1 + kamar)
    $routes->group('asatidz', ['filter' => 'auth:0'], function ($routes) {
        $routes->get('/', 'AsatidzController::index');
        $routes->post('/', 'AsatidzController::store');
        $routes->post('update/(:num)', 'AsatidzController::update/$1');
        $routes->post('delete/(:num)', 'AsatidzController::delete/$1');
        $routes->get('reveal/(:num)', 'AsatidzController::revealPassword/$1');
    });

    // Santri
    $routes->group('santri', function ($routes) {
        $routes->get('/', 'Santri::index');
        $routes->get('create', 'Santri::create');
        $routes->post('store', 'Santri::store');
        $routes->get('detail/(:num)', 'Santri::detail/$1');
        $routes->get('edit/(:num)', 'Santri::edit/$1');
        $routes->post('update/(:num)', 'Santri::update/$1');
        $routes->delete('delete/(:num)', 'Santri::delete/$1');
    });

    // Hafalan
    $routes->group('hafalan', function ($routes) {
        $routes->get('/', 'Hafalan::index');
        $routes->get('create', 'Hafalan::create');
        $routes->post('store', 'Hafalan::store');
        $routes->get('edit/(:num)', 'Hafalan::edit/$1');
        $routes->post('update/(:num)', 'Hafalan::update/$1');
        $routes->post('delete/(:num)', 'Hafalan::delete/$1');
        $routes->delete('delete/(:num)', 'Hafalan::delete/$1');
        $routes->get('delete/(:num)', 'Hafalan::delete/$1');
        $routes->get('filter', 'Hafalan::filter');
        $routes->get('get-surah-by-juz', 'Hafalan::getSurahByJuz');
    });

    // Laporan
    $routes->group('laporan', function ($routes) {
        $routes->get('/', 'Laporan::index');
        $routes->get('create', 'Laporan::create');
        $routes->post('store', 'Laporan::store');
        $routes->get('edit/(:num)', 'Laporan::edit/$1');
        $routes->post('update/(:num)', 'Laporan::update/$1');
        $routes->get('delete/(:num)', 'Laporan::delete/$1');
        $routes->get('jenis/(:alpha)', 'Laporan::jenis/$1');
        $routes->get('print/(:num)', 'Laporan::print/$1');
    });

    // Default fallback
    $routes->get('/home', 'Home::index');
});

$routes->get('/penilaian', 'PenilaianController::index');
$routes->get('/penilaian/hafalan/(:num)', 'PenilaianController::getHafalanBySantri/$1');
$routes->post('/nilai/simpan', 'PenilaianController::simpan');
