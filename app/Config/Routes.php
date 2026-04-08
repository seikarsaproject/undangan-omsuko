<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Undangan::index/forkompinda-kab-pati');

// Rute buat halaman undangan (Frontend)
$routes->get('/undangan/(:segment)', 'Undangan::index/$1');

// Rute buat Admin Import CSV
$routes->get('/admin/import', 'Admin::import');
$routes->post('/admin/proses-import', 'Admin::prosesImport');

$routes->post('/undangan/kirim-rsvp', 'Undangan::kirimRsvp');