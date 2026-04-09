<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Halaman depan seikarsa.id mau diarahkan ke mana (bisa halaman error atau landing page kosong)
$routes->get('/', 'Undangan::index'); 

// Ini rute dinamisnya (Menangkap kata apapun setelah seikarsa.id/...)
$routes->get('(:segment)', 'Undangan::index/$1');

// Rute rahasia untuk melihat semua daftar link
$routes->get('rahasia-link-tamu', 'Undangan::daftarLink');

// Rute buat Admin Import CSV
$routes->get('/admin/import', 'Admin::import');
$routes->post('/admin/proses-import', 'Admin::prosesImport');

$routes->post('/undangan/kirim-rsvp', 'Undangan::kirimRsvp');