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

    <title>Login - Sistem Manajemen Keuangan | Sekolah Alam Islam Terpadu Al-Kausar</title>
    <style>
        .gradient-border {
            position: relative;
            background: linear-gradient(white, white) padding-box,
                linear-gradient(135deg, #1e3a8a, #059669) border-box;
            border: 2px solid transparent;
        }

        .islamic-decoration {
            font-family: 'Amiri', serif;
        }

        .chart-grid {
            background-image:
                linear-gradient(rgba(30, 58, 138, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(30, 58, 138, 0.05) 1px, transparent 1px);
            background-size: 20px 20px;
        }

        .coin-rotation {
            animation: coin-rotate 20s linear infinite;
        }

        @keyframes coin-rotate {
            from {
                transform: rotateY(0deg);
            }

            to {
                transform: rotateY(360deg);
            }
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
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

            <!-- Left Panel: Branding & Features -->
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
                        Sistem Manajemen
                        <span class="block text-transparent bg-clip-text bg-gradient-to-r from-primary to-secondary">
                            Keuangan Digital
                        </span>
                    </h2>

                    <!-- Islamic Quote -->
                    <div class="relative bg-gradient-to-r from-light-blue to-light-green p-4 rounded-xl mb-6 max-w-lg">
                        <div class="absolute -top-3 left-6 bg-white px-3 py-1 rounded-full">
                            <i class="ti ti-quote text-primary mr-1"></i>
                            <span class="text-xs font-semibold text-primary">Quranic Wisdom</span>
                        </div>
                        <p class="text-gray-700 italic">
                            "Hai orang-orang yang beriman, janganlah kamu saling memakan harta sesamamu dengan jalan yang batil..."
                            <span class="block text-right text-sm font-semibold text-secondary mt-2">QS. An-Nisa: 29</span>
                        </p>
                    </div>
                </div>

                <!-- Financial Features Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                    <div class="bg-white p-4 rounded-xl shadow-finance border border-gray-100">
                        <div class="flex items-start">
                            <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center mr-3">
                                <i class="ti ti-chart-bar text-primary text-lg"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Laporan Keuangan</h4>
                                <p class="text-sm text-gray-600 mt-1"> Monitoring pemasukan & pengeluaran dari SPP, gaji, dan laporan manual.</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-4 rounded-xl shadow-finance border border-gray-100">
                        <div class="flex items-start">
                            <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center mr-3">
                                <i class="ti ti-report-analytics text-secondary text-lg"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Manajemen SPP</h4>
                                <p class="text-sm text-gray-600 mt-1"> Kelola tarif SPP dan pembayaran siswa secara terstruktur.</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-4 rounded-xl shadow-finance border border-gray-100">
                        <div class="flex items-start">
                            <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center mr-3">
                                <i class="ti ti-receipt-2 text-accent text-lg"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Manajemen Gaji</h4>
                                <p class="text-sm text-gray-600 mt-1"> Pengelolaan gaji guru dan karyawan secara transparan.</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-4 rounded-xl shadow-finance border border-gray-100">
                        <div class="flex items-start">
                            <div class="w-10 h-10 rounded-lg bg-red-100 flex items-center justify-center mr-3">
                                <i class="ti ti-shield-lock text-gold text-lg"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Keamanan Data</h4>
                                <p class="text-sm text-gray-600 mt-1"> Perlindungan data transaksi keuangan dan riwayat aktivitas.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Financial Stats Preview -->

            </div>

            <!-- Right Panel: Login Form -->
            <div class="lg:w-1/2 w-full max-w-md">
                <div class="relative">
                    <!-- Decorative Finance Elements -->
                    <div class="absolute -top-6 -right-6 w-20 h-20 rounded-full bg-gradient-to-r from-primary/10 to-secondary/10 animate-pulse-slow"></div>
                    <div class="absolute -bottom-8 -left-8 w-24 h-24 rounded-full bg-gradient-to-r from-gold/10 to-accent/10 animate-float"></div>

                    <!-- Main Login Card -->
                    <div class="glass-effect rounded-2xl shadow-finance-xl overflow-hidden gradient-border">
                        <div class="p-8 md:p-10">
                            <!-- Form Header -->
                            <div class="text-center mb-8">
                                <h3 class="text-2xl font-bold text-gray-900 mb-2">
                                    <span class="bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">
                                        Akses Sistem
                                    </span>
                                </h3>
                                <p class="text-gray-600">Masuk untuk mengelola keuangan sekolah</p>
                            </div>

                            <!-- Login Form -->
                            <form action="<?= base_url('/login') ?>" method="post" id="loginForm" class="space-y-6">
                                <?= csrf_field() ?>

                                <!-- Username/Email Field -->
                                <div class="space-y-2">
                                    <label class="font-medium text-gray-700 text-sm">
                                        <i class="ti ti-user-circle mr-2 text-primary"></i>
                                        Username / Email
                                    </label>
                                    <div class="relative">
                                        <input
                                            type="text"
                                            name="email"
                                            class="w-full p-4 pl-12 bg-gray-50/50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all duration-300"
                                            placeholder="username@gmail.com"
                                            value="<?= old('email') ?>"
                                            <?= session()->getFlashdata('lockout') ? 'disabled' : '' ?>
                                            autocomplete="username">
                                        <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400">
                                            <i class="ti ti-mail"></i>
                                        </div>
                                    </div>
                                </div>

                                <!-- Password Field -->
                                <div class="space-y-2">
                                    <div class="flex justify-between items-center">
                                        <label class="font-medium text-gray-700 text-sm">
                                            <i class="ti ti-lock mr-2 text-primary"></i>
                                            Password
                                        </label>

                                    </div>
                                    <div class="relative">
                                        <input
                                            type="password"
                                            name="password"
                                            id="password"
                                            class="w-full p-4 pl-12 bg-gray-50/50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-all duration-300 pr-12"
                                            placeholder="••••••••"
                                            <?= session()->getFlashdata('lockout') ? 'disabled' : '' ?>
                                            autocomplete="current-password">
                                        <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400">
                                            <i class="ti ti-shield-lock"></i>
                                        </div>
                                        <button type="button" id="togglePassword" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-primary transition-colors">
                                            <i class="ti ti-eye"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Security Check -->
                                <div class="flex items-center justify-between text-sm">
                                    <div class="flex items-center">
                                        <input type="checkbox" id="remember" name="remember" class="w-4 h-4 text-primary rounded focus:ring-primary/30 border-gray-300">
                                        <label for="remember" class="ml-2 text-gray-700">Ingat perangkat ini</label>
                                    </div>
                                    <div class="flex items-center text-green-600">
                                        <i class="ti ti-shield-check mr-1"></i>
                                        <span class="text-xs">Secure Login</span>
                                    </div>
                                </div>

                                <!-- Alerts Section -->
                                <div class="space-y-3">
                                    <!-- Error Alert -->
                                    <?php if (session()->getFlashdata('error')): ?>
                                        <div class="p-4 bg-red-50 border border-red-200 rounded-xl flex items-start">
                                            <i class="ti ti-alert-triangle text-red-500 mt-0.5 mr-3"></i>
                                            <div>
                                                <p class="text-sm font-medium text-red-800"><?= session()->getFlashdata('error') ?></p>
                                                <p class="text-xs text-red-600 mt-1">Periksa kredensial Anda</p>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Success Alert -->
                                    <?php if (session()->getFlashdata('success')): ?>
                                        <div class="p-4 bg-green-50 border border-green-200 rounded-xl flex items-start">
                                            <i class="ti ti-circle-check text-green-500 mt-0.5 mr-3"></i>
                                            <div>
                                                <p class="text-sm font-medium text-green-800"><?= session()->getFlashdata('success') ?></p>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Lockout Alert -->
                                    <?php if (session()->getFlashdata('lockout')): ?>
                                        <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl">
                                            <div class="flex items-center">
                                                <i class="ti ti-clock-exclamation text-amber-500 mr-3"></i>
                                                <div>
                                                    <p class="text-sm font-medium text-amber-800">Akses Dibatasi Sementara</p>
                                                    <p class="text-xs text-amber-600 mt-1">
                                                        Coba lagi dalam <strong id="countdown" class="font-bold"><?= session()->getFlashdata('lockout_time') ?></strong> menit
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Submit Button -->
                                <button
                                    type="submit"
                                    class="w-full py-4 bg-gradient-to-r from-primary to-secondary text-white font-semibold rounded-xl shadow-finance hover:shadow-finance-lg transition-all duration-300 transform hover:-translate-y-0.5 flex items-center justify-center group"
                                    <?= session()->getFlashdata('lockout') ? 'disabled' : '' ?>>
                                    <span class="spinner-border spinner-border-sm mr-2 d-none"></span>
                                    <i class="ti ti-login mr-2 transition-transform group-hover:translate-x-1"></i>
                                    Masuk ke Dashboard Keuangan
                                </button>

                                <!-- Registration Link -->
                                <div class="text-center pt-4">
                                    <p class="text-gray-600 text-sm">
                                        Perlu akses ke sistem?
                                        <a href="<?= base_url('register') ?>" class="text-primary font-semibold hover:text-dark-blue transition-colors ml-1">
                                            Request Akun
                                        </a>
                                    </p>
                                </div>
                            </form>
                        </div>

                        <!-- Footer with Islamic Date -->
                        <div class="bg-gradient-to-r from-gray-50 to-gray-100 py-4 px-8 border-t border-gray-200">
                            <div class="flex flex-col md:flex-row items-center justify-between text-sm">
                                <div class="flex items-center text-gray-600 mb-2 md:mb-0">
                                    <i class="ti ti-calendar mr-2 text-primary"></i>
                                    <span id="islamic-date" class="font-medium"></span>
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <i class="ti ti-shield-lock mr-2 text-secondary"></i>
                                    <span>Keamanan Transaksi Terenkripsi</span>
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
                <a href="#" class="hover:text-primary transition-colors">Bantuan</a>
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

            if (togglePassword && passwordInput) {
                togglePassword.addEventListener("click", function() {
                    const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
                    passwordInput.setAttribute("type", type);

                    // Toggle eye icon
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

            // Form submission handler
            const loginForm = document.getElementById("loginForm");
            if (loginForm) {
                loginForm.addEventListener("submit", function(e) {
                    const submitButton = this.querySelector('button[type="submit"]');
                    const spinner = submitButton.querySelector('.spinner-border');

                    if (submitButton && !submitButton.disabled) {
                        // Basic validation
                        const email = this.querySelector('input[name="email"]').value.trim();
                        const password = this.querySelector('input[name="password"]').value.trim();

                        if (!email || !password) {
                            e.preventDefault();
                            alert('Silakan isi username dan password');
                            return;
                        }

                        submitButton.disabled = true;
                        spinner.classList.remove("d-none");
                        submitButton.innerHTML = '<i class="ti ti-refresh animate-spin mr-2"></i>Memverifikasi...';
                    }
                });
            }

            // Countdown timer for lockout
            const countdownElement = document.getElementById("countdown");
            if (countdownElement) {
                let time = parseInt(countdownElement.textContent);
                if (time > 0) {
                    const countdownInterval = setInterval(function() {
                        time--;
                        countdownElement.textContent = time;

                        if (time <= 0) {
                            clearInterval(countdownInterval);
                            // Enable form if needed
                            const inputs = document.querySelectorAll('input[disabled]');
                            const button = document.querySelector('button[disabled]');
                            inputs.forEach(input => input.disabled = false);
                            if (button) button.disabled = false;

                            // Remove lockout alert
                            const alert = document.querySelector('.bg-amber-50');
                            if (alert) alert.remove();
                        }
                    }, 60000);
                }
            }

            // Set Islamic date (simplified)
            const islamicMonths = ['Muharram', 'Safar', 'Rabiul Awal', 'Rabiul Akhir', 'Jumadil Awal', 'Jumadil Akhir', 'Rajab', 'Sya\'ban', 'Ramadhan', 'Syawal', 'Dzulqa\'dah', 'Dzulhijjah'];
            const today = new Date();
            const islamicDate = document.getElementById('islamic-date');
            if (islamicDate) {
                // Simple calculation (for demo purposes)
                const islamicDay = (today.getDate() % 29) + 1;
                const islamicMonth = islamicMonths[today.getMonth() % 12];
                const islamicYear = 1445 + Math.floor(today.getFullYear() - 2023);
                islamicDate.textContent = `${islamicDay} ${islamicMonth} ${islamicYear} H`;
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
            const inputs = document.querySelectorAll('input');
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