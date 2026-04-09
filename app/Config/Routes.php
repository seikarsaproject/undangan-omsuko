<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// 1. Rute yang spesifik (HARUS DI ATAS)
$routes->get('rahasia-link-tamu', 'Undangan::daftarLink');

// 2. Rute halaman utama
$routes->get('/', 'Undangan::index');

// 3. Rute dinamis/umum (HARUS DI PALING BAWAH)
$routes->get('(:segment)', 'Undangan::index/$1');

// Rute buat Admin Import CSV
$routes->get('/admin/import', 'Admin::import');
$routes->post('/admin/proses-import', 'Admin::prosesImport');

$routes->post('/undangan/kirim-rsvp', 'Undangan::kirimRsvp');