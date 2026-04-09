<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('rahasia-link-tamu', 'Undangan::daftarLink');
$routes->post('undangan/tambah-tamu', 'Undangan::tambahTamu'); // Jalur baru
$routes->get('/', 'Undangan::index');
$routes->get('(:segment)', 'Undangan::index/$1');

// Rute buat Admin Import CSV
$routes->get('/admin/import', 'Admin::import');
$routes->post('/admin/proses-import', 'Admin::prosesImport');

$routes->post('/undangan/kirim-rsvp', 'Undangan::kirimRsvp');