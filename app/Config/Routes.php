<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */


$routes->get('/', 'Home::index');
$routes->get('home', 'Home::index');
$routes->get('dashboard', 'Home::index');

//Data Warga Calon Penerima PKH
$routes->get('warga', 'Warga::index'); 
$routes->post('warga/simpan', 'Warga::simpan'); 
$routes->get('warga/edit/(:any)', 'Warga::edit/$1');
$routes->post('warga/update', 'Warga::update');
$routes->get('warga/hapus/(:num)', 'Warga::hapus/$1');


//Data kriteria
$routes->get('kriteria', 'Kriteria::index');
$routes->post('kriteria/simpan', 'Kriteria::simpan');
$routes->get('kriteria/edit/(:num)', 'Kriteria::edit/$1');
$routes->post('kriteria/update', 'Kriteria::update');
$routes->get('kriteria/hapus/(:num)', 'Kriteria::hapus/$1');

//Data Sub Kriteria
$routes->get('subkriteria', 'Subkriteria::index');
$routes->post('subkriteria/save', 'SubKriteria::save');
$routes->post('subkriteria/update', 'SubKriteria::update');
$routes->post('subkriteria/delete/(:num)', 'SubKriteria::delete/$1');

// Proses Penginputan Nilai dan Perankingan Metode MOORA
$routes->get('penilaian', 'Penilaian::index');
$routes->get('penilaian/tambah', 'Penilaian::tambah');
$routes->get('penilaian/tambah/(:num)', 'Penilaian::tambah/$1');
$routes->post('penilaian/save', 'Penilaian::save');
$routes->get('penilaian/edit/(:num)', 'Penilaian::edit/$1');
$routes->post('penilaian/update', 'Penilaian::update');
$routes->get('penilaian/delete/(:num)', 'Penilaian::delete/$1');
// Tambahan rute untuk menu Perankingan
$routes->get('perankingan', 'Perankingan::index');