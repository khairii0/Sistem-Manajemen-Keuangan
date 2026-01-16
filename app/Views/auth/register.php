<!DOCTYPE html>
<html lang="en" dir="ltr" data-color-theme="Blue_Green_Theme" class="light selected" data-layout="vertical" data-boxed-layout="boxed" data-card="shadow">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="shortcut icon" type="image/png" href="<?= base_url('assets/images/logos/logo12.png') ?>" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@2.44.0/tabler-icons.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        // Tema Keuangan + Islami
                        'primary': '#1e3a8a', // Biru profesional
                        'secondary': '#059669', // Hijau keuangan
                        'accent': '#dc2626', // Merah aksen
                        'gold': '#d97706', // Emas keuangan
                        'light-blue': '#dbeafe',
                        'light-green': '#d1fae5',
                        'dark-blue': '#1e40af',
                        'dark-green': '#047857',
                        // Tema Islami
                        'islamic-green': '#0d9488',
                        'islamic-gold': '#b45309',
                    },
                    fontFamily: {
                        'sans': ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
                        'arabic': ['"Amiri"', 'serif'],
                    },
                    backgroundImage: {
                        'finance-pattern': "url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%231e3a8a\" fill-opacity=\"0.03\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')",
                        'islamic-pattern': "url('data:image/svg+xml,%3Csvg xmlns=\"http://www.w3.org/2000/svg\" width=\"100\" height=\"100\" viewBox=\"0 0 100 100\"%3E%3Cpath fill=\"%23059469\" fill-opacity=\"0.03\" d=\"M50 0C22.4 0 0 22.4 0 50s22.4 50 50 50 50-22.4 50-50S77.6 0 50 0zm0 90C27.9 90 10 72.1 10 50S27.9 10 50 10s40 17.9 40 40-17.9 40-40 40z\" /%3E%3Ccircle fill=\"%231e3a8a\" fill-opacity=\"0.03\" cx=\"50\" cy=\"50\" r=\"30\" /%3E%3Cpath fill=\"%23d97706\" fill-opacity=\"0.03\" d=\"M50 30c11 0 20 9 20 20s-9 20-20 20-20-9-20-20 9-20 20-20z\" /%3E%3C/svg%3E')",
                    },
                    boxShadow: {
                        'finance': '0 4px 20px rgba(30, 58, 138, 0.1)',
                        'finance-lg': '0 10px 40px rgba(30, 58, 138, 0.15)',
                        'finance-xl': '0 20px 60px rgba(30, 58, 138, 0.2)',
                    },
                    animation: {
                        'pulse-slow': 'pulse 3s ease-in-out infinite',
                        'float': 'float 6s ease-in-out infinite',
                        'bounce-slow': 'bounce 2s infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': {
                                transform: 'translateY(0px)'
                            },
                            '50%': {
                                transform: 'translateY(-15px)'
                            },
                        }
                    }
                }
            }
        }
    </script>

    <title>Register - Sistem Manajemen Keuangan | Sekolah Alam Islam Terpadu Al-Kausar</title>
    <style>
        .gradient-border {
            position: relative;
            background: linear-gradient(white, white) padding-box,
                linear-gradient(135deg, #1e3a8a, #059669) border-box;
            border: 2px solid transparent;
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
        }

        .password-strength-meter {
            height: 4px;
            transition: all 0.3s ease;
        }

        .strength-0 {
            width: 0%;
            background-color: #dc2626;
        }

        .strength-1 {
            width: 25%;
            background-color: #dc2626;
        }

        .strength-2 {
            width: 50%;
            background-color: #d97706;
        }

        .strength-3 {
            width: 75%;
            background-color: #059669;
        }

        .strength-4 {
            width: 100%;
            background-color: #059669;
        }

        .checkbox-custom {
            appearance: none;
            width: 18px;
            height: 18px;
            border: 2px solid #d1d5db;
            border-radius: 4px;
            cursor: pointer;
            position: relative;
            transition: all 0.2s;
        }

        .checkbox-custom:checked {
            background-color: #1e3a8a;
            border-color: #1e3a8a;
        }

        .checkbox-custom:checked::after {
            content: '✓';
            position: absolute;
            color: white;
            font-size: 12px;
            font-weight: bold;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .step-indicator {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .step-indicator.active {
            background: linear-gradient(135deg, #1e3a8a, #059669);
            color: white;
        }

        .step-indicator.inactive {
            background-color: #f3f4f6;
            color: #9ca3af;
            border: 2px solid #e5e7eb;
        }
    </style>
</head>

<body class="font-sans bg-gradient-to-br from-blue-50 via-white to-green-50 min-h-screen overflow-x-hidden bg-finance-pattern">

    <!-- Animated Background Elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-10 left-10 w-6 h-6 rounded-full bg-primary/10"></div>
        <div class="absolute top-1/4 right-20 w-8 h-8 rounded-full bg-secondary/10"></div>
        <div class="absolute bottom-20 left-1/4 w-10 h-10 rounded-full bg-gold/10"></div>
        <div class="absolute bottom-1/3 right-1/4 w-12 h-12 rounded-full bg-accent/10"></div>
        <div class="absolute top-1/3 left-1/3 w-16 h-16 rounded-full bg-islamic-green/5"></div>
    </div>

    <main class="min-h-screen flex flex-col justify-center items-center p-4 md:p-6">
        <div class="w-full max-w-7xl mx-auto flex flex-col lg:flex-row items-center justify-between gap-8 lg:gap-12">

            <!-- Left Panel: Branding & Features (50%) -->
            <div class="lg:w-1/2 w-full px-4 lg:px-8">
                <!-- Header with Islamic Decoration -->
                <div class="mb-8 text-center lg:text-left relative">
                    <div class="flex items-center justify-center lg:justify-start mb-4">
                        <div class="relative">
                            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center shadow-finance-lg">
                                <i class="ti ti-building-mosque text-white text-2xl"></i>
                            </div>
                            <div class="absolute -bottom-2 -right-2 w-8 h-8 rounded-full bg-gold flex items-center justify-center shadow-md">
                                <i class="ti ti-coin text-white text-xs"></i>
                            </div>
                        </div>
                        <div class="ml-4">
                            <h1 class="text-2xl lg:text-3xl font-bold text-primary">
                                Al-Kausar
                            </h1>
                            <p class="text-sm text-gray-600">Sekolah Alam Islam Terpadu</p>
                        </div>
                    </div>

                    <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-3">
                        Daftar Akun Sistem
                        <span class="block text-transparent bg-clip-text bg-gradient-to-r from-primary to-secondary">
                            Manajemen Keuangan
                        </span>
                    </h2>

                    <p class="text-gray-600 mb-6 max-w-lg">
                        Bergabunglah dengan sistem keuangan digital terpadu kami.
                        Akses fitur lengkap untuk pengelolaan keuangan sekolah yang efisien dan transparan.
                    </p>

                    <!-- Islamic Quote -->
                    <div class="relative bg-gradient-to-r from-light-blue to-light-green p-4 rounded-xl mb-6 max-w-lg">
                        <div class="absolute -top-3 left-6 bg-white px-3 py-1 rounded-full">
                            <i class="ti ti-quote text-primary mr-1"></i>
                            <span class="text-xs font-semibold text-primary">Islamic Wisdom</span>
                        </div>
                        <p class="text-gray-700 italic">
                            "Sebaik-baik manusia adalah yang paling bermanfaat bagi orang lain."
                            <span class="block text-right text-sm font-semibold text-secondary mt-2">HR. Ahmad, Thabrani, Daruqutni</span>
                        </p>
                    </div>
                </div>

                <!-- Financial Features Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                    <div class="bg-white p-4 rounded-xl shadow-finance border border-gray-100">
                        <div class="flex items-start">
                            <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center mr-3">
                                <i class="ti ti-shield-check text-primary text-lg"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Keamanan Terjamin</h4>
                                <p class="text-sm text-gray-600 mt-1">Data dilindungi enkripsi tingkat tinggi</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-4 rounded-xl shadow-finance border border-gray-100">
                        <div class="flex items-start">
                            <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center mr-3">
                                <i class="ti ti-report-analytics text-secondary text-lg"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Laporan Real-time</h4>
                                <p class="text-sm text-gray-600 mt-1">Monitor arus kas secara langsung</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-4 rounded-xl shadow-finance border border-gray-100">
                        <div class="flex items-start">
                            <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center mr-3">
                                <i class="ti ti-users text-gold text-lg"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Multi-level Access</h4>
                                <p class="text-sm text-gray-600 mt-1">Hak akses berbeda untuk setiap role</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-4 rounded-xl shadow-finance border border-gray-100">
                        <div class="flex items-start">
                            <div class="w-10 h-10 rounded-lg bg-red-100 flex items-center justify-center mr-3">
                                <i class="ti ti-receipt-2 text-accent text-lg"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Verifikasi Akun</h4>
                                <p class="text-sm text-gray-600 mt-1">Proses pendaftaran yang aman</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Security Stats -->
                <div class="bg-gradient-to-r from-primary/5 to-secondary/5 rounded-xl p-6 border border-gray-200">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-gray-900">Keamanan Sistem</h3>
                        <span class="px-3 py-1 bg-primary/10 text-primary text-xs font-semibold rounded-full">Terpercaya</span>
                    </div>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-primary">SSL</div>
                            <div class="text-xs text-gray-600">Enkripsi</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-secondary">2FA</div>
                            <div class="text-xs text-gray-600">Verifikasi</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-gold">99.9%</div>
                            <div class="text-xs text-gray-600">Uptime</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Panel: Registration Form (50%) -->
            <div class="lg:w-1/2 w-full max-w-md">
                <div class="relative">
                    <!-- Decorative Finance Elements -->
                    <div class="absolute -top-6 -right-6 w-20 h-20 rounded-full bg-gradient-to-r from-primary/10 to-secondary/10 animate-pulse-slow"></div>
                    <div class="absolute -bottom-8 -left-8 w-24 h-24 rounded-full bg-gradient-to-r from-gold/10 to-accent/10 animate-float"></div>

                    <!-- Main Registration Card -->
                    <div class="glass-effect rounded-2xl shadow-finance-xl overflow-hidden gradient-border">
                        <div class="p-8 md:p-10">
                            <!-- Form Header -->
                            <div class="text-center mb-8">
                                <h3 class="text-2xl font-bold text-gray-900 mb-2">
                                    <span class="bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">
                                        Buat Akun Baru
                                    </span>
                                </h3>
                                <p class="text-gray-600">Isi formulir berikut untuk mendaftar</p>
                            </div>

                            <!-- Progress Indicator -->
                            <div class="flex items-center justify-center mb-8">
                                <div class="flex items-center">
                                    <div class="step-indicator active">1</div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">Informasi Akun</p>
                                        <p class="text-xs text-gray-500">Lengkapi data diri</p>
                                    </div>
                                </div>

                            </div>

                            <!-- Registration Form -->
                            <form action="<?= base_url('/register') ?>" method="post" id="registerForm" class="space-y-6">
                                <?= csrf_field() ?>

                                <!-- Nama Field -->
                                <div class="space-y-2">
                                    <label class="font-medium text-gray-700 text-sm">
                                        <i class="ti ti-user-circle mr-2 text-primary"></i>
                                        Nama <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input
                                            type="text"
                                            name="nama"
                                            value="<?= old('nama') ?>"
                                            class="w-full p-4 pl-12 bg-gray-50/50 border <?= session()->getFlashdata('errors')['nama'] ?? false ? 'border-red-300' : 'border-gray-200' ?> rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all duration-300"
                                            placeholder="Masukkan Nama Lengkap"
                                            required>
                                        <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400">
                                            <i class="ti ti-user"></i>
                                        </div>
                                    </div>
                                    <?php if (session()->getFlashdata('errors')['nama'] ?? false): ?>
                                        <div class="flex items-center text-red-500 text-sm mt-1">
                                            <i class="ti ti-alert-circle mr-1"></i>
                                            <?= session()->getFlashdata('errors')['username'] ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Username Field -->
                                <div class="space-y-2">
                                    <label class="font-medium text-gray-700 text-sm">
                                        <i class="ti ti-user-circle mr-2 text-primary"></i>
                                        Username <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input
                                            type="text"
                                            name="username"
                                            value="<?= old('username') ?>"
                                            class="w-full p-4 pl-12 bg-gray-50/50 border <?= session()->getFlashdata('errors')['username'] ?? false ? 'border-red-300' : 'border-gray-200' ?> rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all duration-300"
                                            placeholder="Masukkan username"
                                            required>
                                        <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400">
                                            <i class="ti ti-user"></i>
                                        </div>
                                    </div>
                                    <?php if (session()->getFlashdata('errors')['username'] ?? false): ?>
                                        <div class="flex items-center text-red-500 text-sm mt-1">
                                            <i class="ti ti-alert-circle mr-1"></i>
                                            <?= session()->getFlashdata('errors')['username'] ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Email Field -->
                                <div class="space-y-2">
                                    <label class="font-medium text-gray-700 text-sm">
                                        <i class="ti ti-mail mr-2 text-primary"></i>
                                        Email <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input
                                            type="email"
                                            name="email"
                                            value="<?= old('email') ?>"
                                            class="w-full p-4 pl-12 bg-gray-50/50 border <?= session()->getFlashdata('errors')['email'] ?? false ? 'border-red-300' : 'border-gray-200' ?> rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all duration-300"
                                            placeholder="email@alkausar.sch.id"
                                            required>
                                        <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400">
                                            <i class="ti ti-at"></i>
                                        </div>
                                    </div>
                                    <?php if (session()->getFlashdata('errors')['email'] ?? false): ?>
                                        <div class="flex items-center text-red-500 text-sm mt-1">
                                            <i class="ti ti-alert-circle mr-1"></i>
                                            <?= session()->getFlashdata('errors')['email'] ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Password Field -->
                                <div class="space-y-2">
                                    <div class="flex justify-between items-center">
                                        <label class="font-medium text-gray-700 text-sm">
                                            <i class="ti ti-lock mr-2 text-primary"></i>
                                            Password <span class="text-red-500">*</span>
                                        </label>
                                    </div>
                                    <div class="relative">
                                        <input
                                            type="password"
                                            name="password"
                                            id="password"
                                            class="w-full p-4 pl-12 bg-gray-50/50 border <?= session()->getFlashdata('errors')['password'] ?? false ? 'border-red-300' : 'border-gray-200' ?> rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all duration-300 pr-12"
                                            placeholder="Minimal 8 karakter"
                                            required>
                                        <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400">
                                            <i class="ti ti-key"></i>
                                        </div>
                                        <button type="button" id="togglePassword" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-primary transition-colors">
                                            <i class="ti ti-eye"></i>
                                        </button>
                                    </div>

                                    <!-- Password Strength Meter -->
                                    <div class="mt-2">
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-xs text-gray-500">Kekuatan password:</span>
                                            <span id="passwordStrengthText" class="text-xs font-medium">Lemah</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-1.5">
                                            <div id="passwordStrengthMeter" class="password-strength-meter rounded-full strength-0"></div>
                                        </div>
                                        <div class="text-xs text-gray-500 mt-2 flex flex-wrap gap-2">
                                            <span class="flex items-center"><i class="ti ti-check text-green-500 mr-1 text-xs"></i> Minimal 8 karakter</span>
                                            <span class="flex items-center"><i class="ti ti-check text-green-500 mr-1 text-xs"></i> Kombinasi huruf & angka</span>
                                        </div>
                                    </div>

                                    <?php if (session()->getFlashdata('errors')['password'] ?? false): ?>
                                        <div class="flex items-center text-red-500 text-sm mt-1">
                                            <i class="ti ti-alert-circle mr-1"></i>
                                            <?= session()->getFlashdata('errors')['password'] ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Confirm Password Field -->
                                <div class="space-y-2">
                                    <label class="font-medium text-gray-700 text-sm">
                                        <i class="ti ti-lock mr-2 text-primary"></i>
                                        Konfirmasi Password <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input
                                            type="password"
                                            name="confirm_password"
                                            id="confirm_password"
                                            class="w-full p-4 pl-12 bg-gray-50/50 border <?= session()->getFlashdata('errors')['confirm_password'] ?? false ? 'border-red-300' : 'border-gray-200' ?> rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all duration-300 pr-12"
                                            placeholder="Ulangi password Anda"
                                            required>
                                        <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400">
                                            <i class="ti ti-lock-check"></i>
                                        </div>
                                        <button type="button" id="toggleConfirmPassword" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-primary transition-colors">
                                            <i class="ti ti-eye"></i>
                                        </button>
                                    </div>
                                    <div id="passwordMatchMessage" class="text-sm mt-1 hidden">
                                        <i class="ti ti-check text-green-500 mr-1"></i>
                                        <span>Password cocok</span>
                                    </div>
                                    <?php if (session()->getFlashdata('errors')['confirm_password'] ?? false): ?>
                                        <div class="flex items-center text-red-500 text-sm mt-1">
                                            <i class="ti ti-alert-circle mr-1"></i>
                                            <?= session()->getFlashdata('errors')['confirm_password'] ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Role Selection -->
                                <div class="space-y-2">
                                    <label class="font-medium text-gray-700 text-sm">
                                        <i class="ti ti-user-star mr-2 text-primary"></i>
                                        Hak Akses (Role) <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <select
                                            name="role"
                                            class="w-full p-4 bg-gray-50/50 border <?= session()->getFlashdata('errors')['role'] ?? false ? 'border-red-300' : 'border-gray-200' ?> rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all duration-300 appearance-none pr-10"
                                            required>
                                            <option value="">-- Pilih Hak Akses --</option>
                                            <option value="admin" <?= old('role') == 'admin' ? 'selected' : '' ?>>Admin Keuangan</option>
                                            <option value="kepsek" <?= old('role') == 'kepsek' ? 'selected' : '' ?>>Kepala Sekolah</option>
                                        </select>
                                        <div class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none">
                                            <i class="ti ti-chevron-down"></i>
                                        </div>
                                    </div>
                                    <div class="text-xs text-gray-500 mt-1">
                                        <i class="ti ti-info-circle mr-1"></i>
                                        Hak akses menentukan fitur yang dapat diakses
                                    </div>
                                    <?php if (session()->getFlashdata('errors')['role'] ?? false): ?>
                                        <div class="flex items-center text-red-500 text-sm mt-1">
                                            <i class="ti ti-alert-circle mr-1"></i>
                                            <?= session()->getFlashdata('errors')['role'] ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Terms & Conditions -->
                                <div class="flex items-start space-x-3">
                                    <input
                                        type="checkbox"
                                        id="terms"
                                        name="terms"
                                        class="checkbox-custom mt-0.5"
                                        required>
                                    <label for="terms" class="text-sm text-gray-700 flex-1">
                                        Saya menyetujui
                                        <a href="#" class="text-primary hover:text-dark-blue font-medium">Syarat & Ketentuan</a>
                                        dan
                                        <a href="#" class="text-primary hover:text-dark-blue font-medium">Kebijakan Privasi</a>
                                        <span class="text-red-500">*</span>
                                    </label>
                                </div>

                                <!-- Submit Button -->
                                <button
                                    type="submit"
                                    id="submitBtn"
                                    class="w-full py-4 bg-gradient-to-r from-primary to-secondary text-white font-semibold rounded-xl shadow-finance hover:shadow-finance-lg transition-all duration-300 transform hover:-translate-y-0.5 flex items-center justify-center group"
                                    <?= session()->getFlashdata('lockout') ? 'disabled' : '' ?>>
                                    <span id="submitText">Daftar Sekarang</span>
                                    <span id="loadingSpinner" class="hidden ml-2">
                                        <i class="ti ti-refresh animate-spin"></i>
                                    </span>
                                </button>

                                <!-- Divider -->
                                <div class="relative my-6">
                                    <div class="absolute inset-0 flex items-center">
                                        <div class="w-full border-t border-gray-200"></div>
                                    </div>
                                    <div class="relative flex justify-center text-sm">
                                        <span class="px-3 bg-white text-gray-500">Sudah memiliki akun?</span>
                                    </div>
                                </div>

                                <!-- Login Link -->
                                <div class="text-center">
                                    <a href="<?= base_url('login') ?>" class="inline-flex items-center text-primary font-semibold hover:text-dark-blue transition-colors">
                                        <i class="ti ti-login mr-2"></i>
                                        Masuk ke akun Anda
                                    </a>
                                </div>
                            </form>
                        </div>

                        <!-- Footer with Security Info -->
                        <div class="bg-gradient-to-r from-gray-50 to-gray-100 py-4 px-8 border-t border-gray-200">
                            <div class="flex flex-col md:flex-row items-center justify-between text-sm">
                                <div class="flex items-center text-gray-600 mb-2 md:mb-0">
                                    <i class="ti ti-shield-lock mr-2 text-secondary"></i>
                                    <span>Data Anda terlindungi dengan enkripsi SSL</span>
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <i class="ti ti-headset mr-2 text-primary"></i>
                                    <span>Butuh bantuan? <a href="#" class="text-primary hover:text-dark-blue ml-1">Hubungi Admin</a></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-12 text-center space-y-2">
            <div class="flex items-center justify-center space-x-6 text-sm text-gray-500">
                <a href="#" class="hover:text-primary transition-colors">Kebijakan Privasi</a>
                <span>•</span>
                <a href="#" class="hover:text-primary transition-colors">Syarat Layanan</a>
                <span>•</span>
                <a href="#" class="hover:text-primary transition-colors">FAQ</a>
            </div>
            <p class="text-gray-500 text-sm">
                © <?= date('Y') ?> Sistem Manajemen Keuangan - Sekolah Alam Islam Terpadu Al-Kausar
                <span class="block text-xs mt-1">V 2.1.4 • Terakhir diperbarui: <?= date('d/m/Y') ?></span>
            </p>
        </div>
    </main>

    <!-- JavaScript -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Toggle password visibility
            const togglePassword = document.getElementById("togglePassword");
            const passwordInput = document.getElementById("password");
            const toggleConfirmPassword = document.getElementById("toggleConfirmPassword");
            const confirmPasswordInput = document.getElementById("confirm_password");

            if (togglePassword && passwordInput) {
                togglePassword.addEventListener("click", function() {
                    const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
                    passwordInput.setAttribute("type", type);

                    const icon = this.querySelector("i");
                    if (type === "password") {
                        icon.classList.remove("ti-eye-off");
                        icon.classList.add("ti-eye");
                    } else {
                        icon.classList.remove("ti-eye");
                        icon.classList.add("ti-eye-off");
                    }
                });
            }

            if (toggleConfirmPassword && confirmPasswordInput) {
                toggleConfirmPassword.addEventListener("click", function() {
                    const type = confirmPasswordInput.getAttribute("type") === "password" ? "text" : "password";
                    confirmPasswordInput.setAttribute("type", type);

                    const icon = this.querySelector("i");
                    if (type === "password") {
                        icon.classList.remove("ti-eye-off");
                        icon.classList.add("ti-eye");
                    } else {
                        icon.classList.remove("ti-eye");
                        icon.classList.add("ti-eye-off");
                    }
                });
            }

            // Password strength checker
            function checkPasswordStrength(password) {
                let strength = 0;

                // Length check
                if (password.length >= 8) strength++;
                if (password.length >= 12) strength++;

                // Mixed case check
                if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;

                // Numbers and special characters
                if (/[0-9]/.test(password)) strength++;
                if (/[^A-Za-z0-9]/.test(password)) strength++;

                // Cap at 4 for our meter
                return Math.min(strength, 4);
            }

            // Password strength visual update
            passwordInput.addEventListener('input', function() {
                const strength = checkPasswordStrength(this.value);
                const meter = document.getElementById('passwordStrengthMeter');
                const text = document.getElementById('passwordStrengthText');

                meter.className = `password-strength-meter rounded-full strength-${strength}`;

                const strengthTexts = ['Sangat Lemah', 'Lemah', 'Cukup', 'Kuat', 'Sangat Kuat'];
                text.textContent = strengthTexts[strength];

                const colors = ['text-red-500', 'text-orange-500', 'text-yellow-500', 'text-green-500', 'text-green-600'];
                text.className = `text-xs font-medium ${colors[strength]}`;

                // Check password match
                checkPasswordMatch();
            });

            // Password match checker
            function checkPasswordMatch() {
                const password = passwordInput.value;
                const confirmPassword = confirmPasswordInput.value;
                const message = document.getElementById('passwordMatchMessage');

                if (password && confirmPassword) {
                    if (password === confirmPassword) {
                        message.className = 'flex items-center text-green-500 text-sm mt-1';
                        message.innerHTML = '<i class="ti ti-check mr-1"></i><span>Password cocok</span>';
                        confirmPasswordInput.classList.remove('border-red-300');
                        confirmPasswordInput.classList.add('border-green-300');
                    } else {
                        message.className = 'flex items-center text-red-500 text-sm mt-1';
                        message.innerHTML = '<i class="ti ti-alert-circle mr-1"></i><span>Password tidak cocok</span>';
                        confirmPasswordInput.classList.remove('border-green-300');
                        confirmPasswordInput.classList.add('border-red-300');
                    }
                    message.classList.remove('hidden');
                } else {
                    message.classList.add('hidden');
                }
            }

            confirmPasswordInput.addEventListener('input', checkPasswordMatch);

            // Form submission
            const registerForm = document.getElementById("registerForm");
            const submitBtn = document.getElementById("submitBtn");
            const submitText = document.getElementById("submitText");
            const loadingSpinner = document.getElementById("loadingSpinner");

            if (registerForm) {
                registerForm.addEventListener("submit", function(e) {
                    e.preventDefault();

                    // Basic validation
                    const password = passwordInput.value;
                    const confirmPassword = confirmPasswordInput.value;
                    const terms = document.getElementById('terms').checked;

                    // Password match validation
                    if (password !== confirmPassword) {
                        alert('Password dan Konfirmasi Password tidak cocok!');
                        return false;
                    }

                    // Password length validation
                    if (password.length < 8) {
                        alert('Password minimal 8 karakter!');
                        return false;
                    }

                    // Terms agreement validation
                    if (!terms) {
                        alert('Anda harus menyetujui Syarat & Ketentuan!');
                        return false;
                    }

                    // Show loading state
                    submitBtn.disabled = true;
                    submitText.textContent = 'Mendaftarkan...';
                    loadingSpinner.classList.remove('hidden');

                    // Submit form
                    setTimeout(() => {
                        this.submit();
                    }, 1000);
                });
            }

            // Add subtle animation to financial stats
            const stats = document.querySelectorAll('.text-2xl.font-bold');
            stats.forEach((stat, index) => {
                stat.style.opacity = '0';
                stat.style.transform = 'translateY(10px)';

                setTimeout(() => {
                    stat.style.transition = 'all 0.5s ease';
                    stat.style.opacity = '1';
                    stat.style.transform = 'translateY(0)';
                }, 300 + (index * 100));
            });

            // Add interactive feedback to form inputs
            const inputs = document.querySelectorAll('input, select');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('ring-2', 'ring-primary/20');
                });

                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove('ring-2', 'ring-primary/20');
                });
            });
        });

        // Add financial-themed background animation
        function createFinanceParticle() {
            const particle = document.createElement('div');
            particle.className = 'absolute rounded-full pointer-events-none';
            particle.style.width = Math.random() * 6 + 2 + 'px';
            particle.style.height = particle.style.width;
            particle.style.backgroundColor = ['#1e3a8a', '#059669', '#d97706', '#dc2626'][Math.floor(Math.random() * 4)];
            particle.style.opacity = Math.random() * 0.3 + 0.1;
            particle.style.left = Math.random() * 100 + 'vw';
            particle.style.top = '-10px';

            document.querySelector('.fixed.inset-0').appendChild(particle);

            // Animation
            const duration = Math.random() * 10 + 10;
            particle.animate([{
                    transform: 'translateY(0) rotate(0deg)',
                    opacity: particle.style.opacity
                },
                {
                    transform: `translateY(100vh) rotate(${Math.random() * 360}deg)`,
                    opacity: 0
                }
            ], {
                duration: duration * 1000,
                easing: 'linear'
            });

            // Remove after animation
            setTimeout(() => particle.remove(), duration * 1000);
        }

        // Create initial particles
        for (let i = 0; i < 15; i++) {
            setTimeout(createFinanceParticle, i * 500);
        }

        // Continue creating particles
        setInterval(createFinanceParticle, 2000);
    </script>
</body>

</html>