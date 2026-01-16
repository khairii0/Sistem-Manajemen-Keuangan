<?php

namespace App\Controllers;

use App\Models\UserModel;

class UserController extends BaseController
{
    protected $user;

    public function __construct()
    {
        $this->user = new UserModel();
    }

    /** ============================
     *   TAMPILKAN SEMUA USER (INDEX)
     *  ============================ */
    public function index()
    {
        $data['users'] = $this->user->findAll();
        return view('kepsek/user/index', $data);
    }

    /** ============================
     *   FORM TAMBAH USER
     *  ============================ */
    public function create()
    {
        return view('kepsek/user/create');
    }

    /** ============================
     *   SIMPAN DATA USER
     *  ============================ */
    public function store()
    {
        $password = $this->request->getPost('password');

        $data = [
            'nama'     => $this->request->getPost('nama'),
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role'     => $this->request->getPost('role')
        ];

        $this->user->insert($data);

        return redirect()->to('kepsek/user')->with('success', 'User berhasil ditambahkan!');
    }

    /** ============================
     *   FORM EDIT USER
     *  ============================ */
    public function edit($id)
    {
        $data['user'] = $this->user->find($id);
        return view('kepsek/user/edit', $data);
    }

    /** ============================
     *   UPDATE DATA USER
     *  ============================ */
    public function update($id)
    {
        $password = $this->request->getPost('password');

        // Jika password tidak diisi → jangan update password
        if ($password) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $data['nama']     = $this->request->getPost('nama');
        $data['username'] = $this->request->getPost('username');
        $data['email']    = $this->request->getPost('email');
        $data['role']     = $this->request->getPost('role');

        $this->user->update($id, $data);

        return redirect()->to('kepsek/user')->with('success', 'User berhasil diperbarui!');
    }

    /** ============================
     *   HAPUS USER
     *  ============================ */
    public function delete($id)
    {
        $this->user->delete($id);
        return redirect()->to('kepsek/user')
            ->with('success', 'User berhasil dihapus!');
    }
}
