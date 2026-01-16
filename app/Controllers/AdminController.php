<?php

namespace App\Controllers;

class AdminController extends BaseController
{
    public function __construct()
    {
        // Cek apakah user adalah admin
        if (session()->get('role') !== 'admin') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }

    public function dashboard()
    {
        $data = [
            'title' => 'Dashboard Admin',
            'user' => [
                'nama' => session()->get('nama'),
                'role' => session()->get('role')
            ]
        ];
        
        return view('admin/dashboard', $data);
    }

    public function profile()
    {
        $data = [
            'title' => 'Profile Admin',
            'user' => [
                'nama' => session()->get('nama'),
                'role' => session()->get('role')
            ]
        ];
        
        return view('admin/profile', $data);
    }
}