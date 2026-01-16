<?php

/**
 * This file is part of CodeIgniter 4 framework.
 *
 * (c) CodeIgniter Foundation <admin@codeigniter.com>
 */

namespace Config;

use CodeIgniter\Config\Routing as BaseRouting;
use CodeIgniter\Router\RouteCollection;
use CodeIgniter\HTTP\ResponseInterface;

class Routing extends BaseRouting
{
    public array $routeFiles = [
        APPPATH . 'Config/Routes.php',
    ];

    public string $defaultNamespace = 'App\Controllers';
    public string $defaultController = 'Home';
    public string $defaultMethod = 'index';
    public bool $translateURIDashes = false;
    public ?string $override404 = null;
    public bool $autoRoute = false;
    public bool $prioritize = false;
    public bool $multipleSegmentsOneParam = false;
    public array $moduleRoutes = [];
    public bool $translateUriToCamelCase = true;

    /**
     * ✅ Tambahan: Setup React Routes
     */
    public static function setupReactRoutes(RouteCollection $routes)
    {
        $routes->get('/', static function () {
    $indexPath = FCPATH . 'admin/html/index.html';

    if (file_exists($indexPath)) {
        return file_get_contents($indexPath);
    }

    return service('response')
        ->setStatusCode(404)
        ->setBody('File index.html tidak ditemukan.');
});

    }
}
