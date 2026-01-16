<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class BaseController extends Controller
{
    /**
     * Get base URL berdasarkan role
     */
    protected function getBaseUrl()
    {
        $role = session()->get('role');
        return $role === 'admin' ? 'admin/' : ($role === 'kepsek' ? 'kepsek/' : '');
    }

    /**
     * Redirect berdasarkan role
     */
    protected function redirectTo($path)
    {
        $baseUrl = $this->getBaseUrl();
        return redirect()->to('/' . $baseUrl . $path);
    }

    /**
     * Validasi akses CRUD berdasarkan role
     */
    protected function validateCrudAccess($action = 'view')
    {
        $userRole = session()->get('role');
        $currentController = $this->request->getUri()->getSegment(2); // admin/spp -> spp

        // Rules untuk setiap role
        $rules = [
            'admin' => [
                'spp' => ['view', 'create', 'edit', 'delete'],
                'pembayaran' => ['view', 'create', 'edit', 'delete'],
                'gaji' => ['view', 'create', 'edit', 'delete'],
                'laporan' => ['view', 'create', 'edit', 'delete'],
                'user' => ['view'] // Hanya view untuk user
            ],
            'kepsek' => [
                'spp' => ['view'],
                'pembayaran' => ['view'],
                'gaji' => ['view'],
                'laporan' => ['view'],
                'user' => ['view', 'create', 'edit', 'delete'] // Full CRUD untuk user
            ]
        ];

        if (
            !isset($rules[$userRole][$currentController]) ||
            !in_array($action, $rules[$userRole][$currentController])
        ) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }
}
