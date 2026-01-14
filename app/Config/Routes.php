<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

/* ================= DEFAULT ================= */
$routes->get('/', 'Home::index');
$routes->get('home', 'Home::index');

/* ================= AUTH ================= */
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attempt');
$routes->get('logout', 'AuthController::logout');

/* ================= ADMIN ================= */
$routes->group('admin', ['filter' => 'admin'], function ($routes) {

    // Dashboard
    $routes->get('/', 'Admin\Dashboard::index');

    // Kelola Admin
    $routes->get('kelola-admin', 'Admin\AdminController::index');

    // ================= KASIR =================
    $routes->get('kelola-kasir', 'Admin\KasirController::index');
    $routes->get('kelola-kasir/tambah', 'Admin\KasirController::create');
    $routes->post('kelola-kasir/simpan', 'Admin\KasirController::store');

    $routes->get('kelola-kasir/edit/(:num)', 'Admin\KasirController::edit/$1');
    $routes->post('kelola-kasir/update/(:num)', 'Admin\KasirController::update/$1');
    $routes->get('kelola-kasir/delete/(:num)', 'Admin\KasirController::delete/$1');

    // ================= PRODUK =================
    $routes->get('produk', 'Admin\ProdukController::index');
    $routes->get('produk/create', 'Admin\ProdukController::create');
    $routes->post('produk/store', 'Admin\ProdukController::store');
    $routes->get('produk/edit/(:num)', 'Admin\ProdukController::edit/$1');
    $routes->post('produk/update/(:num)', 'Admin\ProdukController::update/$1');
    $routes->get('produk/delete/(:num)', 'Admin\ProdukController::delete/$1');

    // Saldo
    $routes->get('saldo', 'Admin\SaldoController::index');

    // Transaksi
    $routes->get('transaksi', 'Admin\TransaksiController::index');
});

/* ================= KASIR (ROLE) ================= */
$routes->group('kasir', ['filter' => 'kasir'], function ($routes) {

    // Dashboard
    $routes->get('/', 'Kasir\Dashboard::index');

    // Checkout
    $routes->get('checkout', 'Kasir\CheckoutController::index');
    $routes->post('checkout/proses', 'Kasir\CheckoutController::proses');
    $routes->get('checkout/get-barcode/(:any)', 'Kasir\CheckoutController::getByBarcode/$1');

    // Transaksi
    $routes->get('transaksi', 'Kasir\TransaksiController::index');
});

// DEBUG
$routes->get('debug-session', 'AuthController::debugSession');
