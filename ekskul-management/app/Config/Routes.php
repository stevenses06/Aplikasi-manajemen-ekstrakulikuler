<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', static function () {
    return redirect()->to('/login');
});

$routes->get('beranda', 'Home::index');

$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::attemptRegister');
$routes->get('logout', 'AuthController::logout');

$routes->get('dashboard', 'DashboardController::index', ['filter' => 'auth']);

$routes->group('admin', ['filter' => 'role:admin'], static function (RouteCollection $routes) {
    $routes->get('/', 'DashboardController::index');
});

$routes->group('guru', ['filter' => 'role:guru'], static function (RouteCollection $routes) {
    $routes->get('/', 'DashboardController::index');
});

$routes->group('instruktur', ['filter' => 'role:instruktur'], static function (RouteCollection $routes) {
    $routes->get('/', 'DashboardController::index');
});

$routes->group('siswa', ['filter' => 'role:siswa'], static function (RouteCollection $routes) {
    $routes->get('/', 'DashboardController::index');
    $routes->get('absensi', 'SiswaController::absensi');
    $routes->get('nilai', 'SiswaController::nilai');
    $routes->get('cetak-nilai', 'SiswaController::cetakNilai');
    $routes->get('daftar-ekskul', 'SiswaController::daftarEkskul');
});