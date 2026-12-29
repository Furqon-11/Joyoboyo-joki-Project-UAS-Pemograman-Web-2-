<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Halaman publik
$routes->get('/', 'Home::index');
$routes->get('about', 'About::index');
$routes->get('gallery', 'Gallery::index');
$routes->get('services', 'Services::index');

// Autentikasi
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::attemptRegister');
$routes->get('logout', 'Auth::logout');

// Khusus pelanggan
$routes->group('', ['filter' => 'customer'], static function ($routes) {
    $routes->get('order', 'Order::index');
    $routes->post('order', 'Order::store');
    $routes->get('my-orders', 'MyOrders::index');
    $routes->get('my-orders/(:segment)', 'MyOrders::detail/$1');
});

// Pelanggan dan admin (profil)
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('profile', 'Profile::index');
    $routes->post('profile/update', 'Profile::update');
    $routes->post('profile/password', 'Profile::password');
});

// Khusus admin
$routes->group('admin', ['filter' => 'admin'], static function ($routes) {
    $routes->get('/', 'Admin\Dashboard::index');

    $routes->get('orders', 'Admin\Orders::index');
    $routes->post('orders/status', 'Admin\Orders::updateStatus');

    $routes->get('services', 'Admin\Services::index');
    $routes->get('services/new', 'Admin\Services::create');
    $routes->post('services', 'Admin\Services::store');
    $routes->get('services/(:num)/edit', 'Admin\Services::edit/$1');
    $routes->post('services/(:num)', 'Admin\Services::update/$1');
    $routes->post('services/(:num)/toggle', 'Admin\Services::toggle/$1');
    $routes->post('services/(:num)/delete', 'Admin\Services::delete/$1');

    $routes->get('users', 'Admin\Users::index');
    $routes->post('users/(:num)/toggle', 'Admin\Users::toggle/$1');

    $routes->get('payments', 'Admin\Payments::index');
    $routes->post('payments/(:num)', 'Admin\Payments::update/$1');

    $routes->get('gallery', 'Admin\Gallery::index');
    $routes->get('gallery/new', 'Admin\Gallery::create');
    $routes->post('gallery', 'Admin\Gallery::store');
    $routes->get('gallery/(:num)/edit', 'Admin\Gallery::edit/$1');
    $routes->post('gallery/(:num)', 'Admin\Gallery::update/$1');
    $routes->post('gallery/(:num)/toggle', 'Admin\Gallery::toggle/$1');
    $routes->post('gallery/(:num)/delete', 'Admin\Gallery::delete/$1');

    $routes->get('reports', 'Admin\Reports::index');
});

// Kelola admin: hanya (super_admin)
$routes->group('', ['filter' => 'superadmin'], static function ($routes) {
    $routes->get('admin/admins', 'Admin\Admins::index');
    $routes->post('admin/admins/(:num)/promote', 'Admin\Admins::promote/$1');
    $routes->post('admin/admins/(:num)/demote', 'Admin\Admins::demote/$1');
    $routes->post('admin/admins/(:num)/toggle', 'Admin\Admins::toggle/$1');
});
