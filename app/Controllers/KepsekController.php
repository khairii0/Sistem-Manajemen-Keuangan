<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class KepsekController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        // Cek apakah user adalah kepsek
        if (session()->get('role') !== 'kepsek') {
            throw PageNotFoundException::forPageNotFound();
        }

        // Load model user
        $this->userModel = new UserModel();
    }

    public function dashboard()
    {
        $data = [
            'title' => 'Dashboard Kepala Sekolah',
            'user' => [
                'nama' => session()->get('nama'),
                'role' => session()->get('role')
            ]
        ];

        return view('kepsek/dashboard', $data);
    }

    public function profile()
    {
        $data = [
            'title' => 'Profile Kepala Sekolah',
            'user' => [
                'nama' => session()->get('nama'),
                'role' => session()->get('role')
            ]
        ];

        return view('kepsek/profile', $data);
    }

    public function laporan()
    {
        $data = [
            'title' => 'Laporan Keuangan',
            'user' => [
                'nama' => session()->get('nama'),
                'role' => session()->get('role')
            ]
        ];

        return view('kepsek/laporan/index', $data);
    }

    // ==================== USER MANAGEMENT ====================

    public function user()
    {
        $q = $this->request->getGet('q');
        $users = $q ? $this->userModel->like('nama', $q)
            ->orLike('username', $q)
            ->orLike('email', $q)
            ->findAll()
            : $this->userModel->findAll();

        return view('kepsek/user_index', [
            'title' => 'Data User',
            'users' => $users,
            'q' => $q
        ]);
    }

    public function userCreate()
    {
        return view('kepsek/user_create', [
            'title' => 'Tambah User',
            'validation' => \Config\Services::validation()
        ]);
    }

    public function userStore()
    {
        if (!$this->validate([
            'nama' => 'required',
            'username' => 'required|is_unique[users.username]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'role' => 'required'
        ])) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $this->userModel->save([
            'nama' => $this->request->getPost('nama'),
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => $this->request->getPost('role')
        ]);

        return redirect()->to(base_url('kepsek/user'))->with('success', 'User berhasil ditambahkan.');
    }

    public function userEdit($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) throw PageNotFoundException::forPageNotFound('User tidak ditemukan');

        return view('kepsek/user_edit', [
            'title' => 'Edit User',
            'user' => $user,
            'validation' => \Config\Services::validation()
        ]);
    }

    public function userUpdate($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) throw PageNotFoundException::forPageNotFound('User tidak ditemukan');

        $rules = [
            'nama' => 'required',
            'username' => 'required|is_unique[users.username,id,' . $id . ']',
            'email' => 'required|valid_email|is_unique[users.email,id,' . $id . ']',
            'role' => 'required'
        ];

        // Password opsional
        $password = $this->request->getPost('password');
        if ($password) {
            $rules['password'] = 'min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $data = [
            'nama' => $this->request->getPost('nama'),
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'role' => $this->request->getPost('role')
        ];

        if ($password) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $data);

        return redirect()->to(base_url('kepsek/user'))->with('success', 'User berhasil diperbarui.');
    }

    public function userDelete($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) throw PageNotFoundException::forPageNotFound('User tidak ditemukan');

        $this->userModel->delete($id);
        return redirect()->to(base_url('kepsek/user'))->with('success', 'User berhasil dihapus.');
    }
}
