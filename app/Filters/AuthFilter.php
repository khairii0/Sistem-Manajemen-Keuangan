<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Cek apakah user sudah login
        if (!session()->get('loggedin')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Jika ada argument role, cek role user
        if (!empty($arguments)) {
            $userRole = session()->get('role');
            
            // Jika arguments adalah array, cek apakah user role ada di dalamnya
            if (is_array($arguments)) {
                if (!in_array($userRole, $arguments)) {
                    return redirect()->back()->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
                }
            } else {
                // Jika arguments adalah string (single role)
                if ($userRole !== $arguments) {
                    return redirect()->back()->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
                }
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do something here if needed
    }
}