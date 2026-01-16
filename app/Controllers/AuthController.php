<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\LoginAttemptModel;

class AuthController extends BaseController
{
    protected $loginAttemptModel;
    protected $maxAttempts = 5;
    protected $lockoutTime = 2; // dalam menit

    public function __construct()
    {
        $this->loginAttemptModel = new LoginAttemptModel();
    }

    public function index()
    {
        // Bersihkan attempt yang sudah expired (lebih dari 24 jam)
        $this->loginAttemptModel->cleanupOldAttempts(24);

        return view('auth/login');
    }

    public function login()
    {
        $loginInput = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Validasi input
        if (empty($loginInput) || empty($password)) {
            return redirect()->to('login')->withInput()->with('error', 'Email/Username dan password harus diisi.');
        }

        // Cek jika user sedang dalam masa tunggu
        if ($this->isUserLockedOut($loginInput)) {
            $remainingTime = $this->getRemainingLockTime($loginInput);
            return redirect()->to('login')->withInput()->with(
                'error',
                "Terlalu banyak percobaan login. Silakan coba lagi dalam {$remainingTime} menit."
            );
        }

        $userModel = new UserModel();

        // Cari user berdasarkan email ATAU username
        $user = $userModel->where('email', $loginInput)
            ->orWhere('username', $loginInput)
            ->first();

        if ($user && password_verify($password, $user['password'])) {
            // Reset attempt counter jika login berhasil
            $this->clearLoginAttempts($loginInput);

            // simpan session
            session()->set([
                'loggedin' => true,
                'id_user'   => $user['id_user'],
                'nama'      => $user['nama'],
                'username'  => $user['username'],
                'email'     => $user['email'],
                'role'      => $user['role'],
            ]);

            // Redirect berdasarkan role
            return $this->redirectBasedOnRole($user['role']);
        }

        // Tambah attempt counter jika login gagal
        $this->addLoginAttempt($loginInput);
        $attempts = $this->getLoginAttempts($loginInput);
        $remainingAttempts = $this->maxAttempts - $attempts;

        if ($remainingAttempts <= 0) {
            $remainingTime = $this->getRemainingLockTime($loginInput);
            return redirect()->to('login')->withInput()->with(
                'error',
                "Terlalu banyak percobaan login. Silakan coba lagi dalam {$remainingTime} menit."
            );
        }

        $errorMessage = "Email/Username atau password salah.";
        if ($remainingAttempts < $this->maxAttempts) {
            $errorMessage .= " Percobaan tersisa: {$remainingAttempts} kali";
        }

        return redirect()->to('login')->withInput()->with('error', $errorMessage);
    }

    /**
     * Redirect berdasarkan role user
     */
    private function redirectBasedOnRole($role)
    {
        switch ($role) {
            case 'admin':
                return redirect()->to('/admin/dashboard')->with('success', 'Login berhasil! Selamat datang Admin.');

            case 'kepsek':
                return redirect()->to('/kepsek/dashboard')->with('success', 'Login berhasil! Selamat datang Kepala Sekolah.');

            default:
                return redirect()->to('/dashboard')->with('success', 'Login berhasil!');
        }
    }
    /**
     * Tambah attempt login
     */
    private function addLoginAttempt($identifier, $ipAddress = null, $userAgent = null)
    {
        $this->loginAttemptModel->addAttempt($identifier, $ipAddress, $userAgent);
    }

    /**
     * Dapatkan jumlah attempt login
     */
    private function getLoginAttempts($identifier)
    {
        return $this->loginAttemptModel->getAttempts($identifier);
    }

    /**
     * Cek apakah user dikunci sementara
     */
    private function isUserLockedOut($identifier)
    {
        return $this->loginAttemptModel->isLockedOut($identifier, $this->maxAttempts, $this->lockoutTime);
    }

    /**
     * Dapatkan sisa waktu lock dalam menit
     */
    private function getRemainingLockTime($identifier)
    {
        return $this->loginAttemptModel->getRemainingLockTime($identifier, $this->lockoutTime);
    }

    /**
     * Reset attempt counter
     */
    private function clearLoginAttempts($identifier)
    {
        return $this->loginAttemptModel->clearAttempts($identifier);
    }

    /** 👇 REGISTER */
    public function register()
    {
        return view('auth/register');
    }

    public function storeRegister()
    {
        $userModel = new UserModel();

        // Validation rules
        $rules = [
            'nama' => 'required|min_length[3]|max_length[100]',
            'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]',
            'role' => 'required|in_list[admin,kepsek]'
        ];

        $errors = [
            'username' => [
                'is_unique' => 'Username sudah digunakan'
            ],
            'email' => [
                'is_unique' => 'Email sudah terdaftar',
                'valid_email' => 'Format email tidak valid'
            ],
            'confirm_password' => [
                'matches' => 'Konfirmasi password tidak sama dengan password'
            ]
        ];

        if (!$this->validate($rules, $errors)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama'     => $this->request->getPost('nama'),
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => $this->request->getPost('role')
        ];

        $userModel->save($data);

        return redirect()->to('login')->with('success', 'Registrasi berhasil. Silahkan login.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Logout berhasil.');
    }
}
