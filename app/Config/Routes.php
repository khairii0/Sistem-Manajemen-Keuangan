<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\AuthController;
use App\Controllers\AdminController;
use App\Controllers\KepsekController;
use App\Controllers\SppController;
use App\Controllers\PembayaranController;
use App\Controllers\GajiController;
use App\Controllers\LaporanController;
use App\Controllers\UserController;

/**
 * @var RouteCollection $routes
 */

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('AuthController');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

// Authentication Routes (Public)
$routes->get('/', [AuthController::class, 'index']);
$routes->get('/login', [AuthController::class, 'index']);
$routes->post('/login', [AuthController::class, 'login']);
$routes->get('/register', [AuthController::class, 'register']);
$routes->post('/register', [AuthController::class, 'storeRegister']);
$routes->get('/logout', [AuthController::class, 'logout']);

// Admin Routes - Full CRUD kecuali User (hanya view)
$routes->group('admin', ['filter' => 'auth:admin'], function ($routes) {
    // Dashboard
    $routes->get('dashboard', [AdminController::class, 'dashboard']);
    $routes->get('dashboard/get-live-data', 'DashboardController::getLiveData');
    $routes->get('profile', [AdminController::class, 'profile']);

    // SPP - Full CRUD
    $routes->get('spp', [SppController::class, 'index']);
    $routes->get('spp/create', [SppController::class, 'create']);
    $routes->post('spp/store', [SppController::class, 'store']);
    $routes->get('spp/edit/(:num)', [SppController::class, 'edit/$1']);
    $routes->post('spp/update/(:num)', [SppController::class, 'update/$1']);
    $routes->get('spp/delete/(:num)', [SppController::class, 'delete/$1']);
    $routes->post('spp/delete/(:num)', [SppController::class, 'delete/$1']);

    // Pembayaran - Full CRUD
    $routes->get('pembayaran', [PembayaranController::class, 'index']);
    $routes->get('pembayaran/create', [PembayaranController::class, 'create']);
    $routes->get('pembayaran/search', [PembayaranController::class, 'search']);
    $routes->post('pembayaran/store', [PembayaranController::class, 'store']);
    $routes->get('pembayaran/edit/(:num)', [PembayaranController::class, 'edit/$1']);
    $routes->post('pembayaran/update/(:num)', [PembayaranController::class, 'update/$1']);
    $routes->get('pembayaran/delete/(:num)', [PembayaranController::class, 'delete/$1']);
    $routes->post('pembayaran/delete/(:num)', [PembayaranController::class, 'delete/$1']);

    // Gaji - Full CRUD
    $routes->get('gaji', [GajiController::class, 'index']);
    $routes->get('gaji/create', [GajiController::class, 'create']);
    $routes->post('gaji/store', [GajiController::class, 'store']);
    $routes->get('gaji/edit/(:num)', [GajiController::class, 'edit/$1']);
    $routes->post('gaji/update/(:num)', [GajiController::class, 'update/$1']);
    $routes->get('gaji/delete/(:num)', [GajiController::class, 'delete/$1']);
    $routes->post('gaji/delete/(:num)', [GajiController::class, 'delete/$1']);

    $routes->get('gaji/exportPdf', 'GajiController::exportPdf');
    $routes->get('gaji/exportExcel', 'GajiController::exportExcel');

    // Laporan - Full CRUD
    $routes->get('laporan', [LaporanController::class, 'index']);
    $routes->get('laporan/create', [LaporanController::class, 'create']);
    $routes->post('laporan/store', [LaporanController::class, 'store']);
    $routes->get('laporan/edit/(:num)', [LaporanController::class, 'edit/$1']);
    $routes->post('laporan/update/(:num)', [LaporanController::class, 'update/$1']);
    $routes->get('laporan/delete/(:num)', [LaporanController::class, 'delete/$1']);
    $routes->post('laporan/delete/(:num)', [LaporanController::class, 'delete/$1']);

    $routes->get('laporan/exportPdf', 'LaporanController::exportPdf');
    $routes->get('laporan/exportExcel', 'LaporanController::exportExcel');


    // User - Hanya VIEW saja
    $routes->get('user', [UserController::class, 'index']);
});

// Kepsek Routes - Hanya VIEW dan CRUD User saja (TANPA monitoring & approval)
$routes->group('kepsek', ['filter' => 'auth:kepsek'], function ($routes) {
    // Dashboard
    $routes->get('dashboard', [KepsekController::class, 'dashboard']);
    $routes->get('profile', [KepsekController::class, 'profile']);
    $routes->get('laporan', [KepsekController::class, 'laporan']);
    // monitoring dan approval DIHAPUS

    // SPP - Hanya VIEW
    $routes->get('spp', [SppController::class, 'index']);

    // Pembayaran - Hanya VIEW
    $routes->get('pembayaran', [PembayaranController::class, 'index']);

    // Gaji - Hanya VIEW
    $routes->get('gaji', [GajiController::class, 'index']);

    // Laporan - Hanya VIEW (dari LaporanController)
    $routes->get('laporan', [LaporanController::class, 'index']);
    $routes->get('laporan/detail/(:num)', [LaporanController::class, 'detail/$1']); // Detail laporan
    $routes->get('laporan/export/(:num)', [LaporanController::class, 'export/$1']); // Export PDF


    // User - Full CRUD (satu-satunya CRUD yang boleh untuk kepsek)
    $routes->get('user', [UserController::class, 'index']);
    $routes->get('user/create', [UserController::class, 'create']);
    $routes->post('user/store', [UserController::class, 'store']);
    $routes->get('user/edit/(:num)', [UserController::class, 'edit/$1']);
    $routes->post('user/update/(:num)', [UserController::class, 'update/$1']);
    $routes->get('user/delete/(:num)', [UserController::class, 'delete/$1']);
    $routes->post('user/delete/(:num)', [UserController::class, 'delete/$1']);
});

// Fallback route - redirect berdasarkan role setelah login
$routes->get('dashboard', function () {
    $role = session()->get('role');
    if ($role === 'admin') {
        return redirect()->to('/admin/dashboard');
    } elseif ($role === 'kepsek') {
        return redirect()->to('/kepsek/dashboard');
    } else {
        return redirect()->to('/login');
    }
}, ['filter' => 'auth']);
