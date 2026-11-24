<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::index');

// Auth
$routes->get('auth', 'Auth::index');
$routes->get('auth/logout', 'Auth::logout');
$routes->post('auth/proses', 'Auth::proses');

// Admin Dashboard
$routes->get('admin', 'Admin::index');

// Admin - Motor
$routes->get('admin/motor', 'Admin::motor');
$routes->get('admin/tambah_motor', 'Admin::tambah_motor');
$routes->post('admin/simpan_motor', 'Admin::simpan_motor');
$routes->get('admin/edit_motor/(:segment)', 'Admin::edit_motor/$1');
$routes->post('admin/update_motor/(:segment)', 'Admin::update_motor/$1');
$routes->get('admin/hapus_motor/(:segment)', 'Admin::hapus_motor/$1');

// Admin - Pelanggan
$routes->get('admin/pelanggan', 'Admin::pelanggan');
$routes->get('admin/tambah_pelanggan', 'Admin::tambah_pelanggan');
$routes->post('admin/simpan_pelanggan', 'Admin::simpan_pelanggan');
$routes->get('admin/edit_pelanggan/(:segment)', 'Admin::edit_pelanggan/$1');
$routes->post('admin/update_pelanggan/(:segment)', 'Admin::update_pelanggan/$1');
$routes->get('admin/hapus_pelanggan/(:segment)', 'Admin::hapus_pelanggan/$1');

// Admin - Transaksi
$routes->get('admin/transaksi', 'Admin::transaksi');
$routes->get('admin/tambah_transaksi', 'Admin::tambah_transaksi');
$routes->post('admin/simpan_transaksi', 'Admin::simpan_transaksi');
$routes->get('admin/selesai_transaksi/(:segment)', 'Admin::selesai_transaksi/$1');

// Admin - Laporan
$routes->get('admin/laporan', 'Admin::laporan');
