<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');


// Kota
$routes->get('/kota', 'Kota::index');
$routes->get('/kota/create', 'Kota::create');
$routes->post('/kota/store', 'Kota::store');
$routes->get('/kota/edit/(:num)', 'Kota::edit/$1');
$routes->post('/kota/update/(:num)', 'Kota::update/$1');
$routes->get('/kota/delete/(:num)', 'Kota::delete/$1');

// Provinsi
$routes->get('/provinsi', 'Provinsi::index');
$routes->get('/provinsi/create', 'Provinsi::create');
$routes->post('/provinsi/store', 'Provinsi::store');
$routes->get('/provinsi/edit/(:num)', 'Provinsi::edit/$1');
$routes->post('/provinsi/update/(:num)', 'Provinsi::update/$1');
$routes->get('/provinsi/delete/(:num)', 'Provinsi::delete/$1');
