<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/Service', 'Service::index');
$routes->get('/About', 'Home::About_me');


// Untuk Proses Debug
$routes->get('/test', 'Debug\Haruna::index');
$routes->get('/test/Santri', 'Debug\Haruna::debugSantri');
$routes->get('/test/hafalan', 'PreProcess::Genesis');
$routes->get('/test/user', 'PreProcess::Genesis2');
$routes->get('/inputhandle', 'KerjaPraktik\InputHandle::index');

$routes->get('/inputhandle/tambah', 'KerjaPraktik\InputHandle::tambah');
$routes->post('/inputhandle/input', 'KerjaPraktik\InputHandle::input');
$routes->get('/surah', 'Surah::index');
#$routes->get('/KP', 'KerjaPraktik\PreProcess::index');
$routes->get('/KP', 'KerjaPraktik\PreProcess::Get_DataSMA');


// Fixed Routes
// Dashboard

// Santri Routes
$routes->get('/dashboard','KerjaPraktik\Distribute::index');

$routes->group('santri', function($routes) {
    $routes->get('/', 'KerjaPraktik\Distribute::santri');
});

// Hafalan Routes
$routes->group('hafalan', function($routes) {
    $routes->get('/', 'Hafalan::index');
    $routes->get('create', 'Hafalan::create');
    $routes->post('store', 'Hafalan::store');
    $routes->get('edit/(:num)', 'Hafalan::edit/$1');
    $routes->post('update/(:num)', 'Hafalan::update/$1');
    $routes->get('delete/(:num)', 'Hafalan::delete/$1');
    $routes->get('filter', 'Hafalan::filter');
});