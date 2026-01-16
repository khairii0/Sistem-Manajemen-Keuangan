<?php
$uri = service('uri');
$path = $uri->getPath(); // contoh: admin/spp, kepsek/dashboard
?>


<?php
// Data diterima dari controller melalui View CI4
$role = $role ?? session()->get('role');
$nama = $nama ?? session()->get('nama');
?>

<aside id="application-sidebar-brand" class="hs-overlay hs-overlay-open:translate-x-0 -translate-x-full xl:rtl:-translate-x-0 rtl:translate-x-full  left-0 rtl:left-auto xl:rtl:right-5 rtl:right-0 transform hidden xl:block xl:translate-x-0 xl:end-auto xl:bottom-0 fixed top-0 with-vertical  left-sidebar transition-all duration-300 h-screen z-[2] flex-shrink-0  w-[270px] border-border dark:border-darkborder bg-white dark:bg-dark xl:top-5 xl:start-5 shadow-md xl:rounded-md">
    <!-- ---------------------------------- -->
    <!-- Start Vertical Layout Sidebar -->
    <!-- ---------------------------------- -->
    <div class="p-3.5 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <!-- Logo -->
            <div class="brand-logo">
                <a href="<?= base_url('dashboard') ?>" class="text-nowrap logo-img">
                    <img
                        src="<?= base_url('assets/images/logos/logo12.png') ?>"
                        class="dark:hidden block rtl:hidden h-20 w-auto"
                        alt="Logo Sekolah Alam" />
                    <img
                        src="<?= base_url('assets/images/logos/logo12.png') ?>"
                        class="hidden dark:block rtl:block h-14 w-auto"
                        alt="Logo Sekolah Alam" />
                </a>
            </div>

            <!-- Nama Sekolah -->
            <span class="app-brand-text font-bold text-xl text-dark dark:text-white">
                Sekolah Alam
            </span>
        </div>

        <!-- Toggle Menu untuk Mobile -->
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-xl d-block lg:hidden text-dark dark:text-white">
            <i class="ti ti-menu-2"></i>
        </a>
    </div>
    <div class="scroll-sidebar" data-simplebar="">
        <div class="px-4 mt-5 mini-layout" data-te-sidenav-menu-ref>
            <nav class="hs-accordion-group w-full flex flex-col">
                <ul data-te-sidenav-menu-ref id="sidebarnav">

                    <!-----Dashboard------->
                    <div class="caption">
                        <i class="ti ti-dots nav-small-cap-icon text-lg hidden text-center leading-[16px]"></i>
                        <span class="hide-menu">HOME</span>
                    </div>

                    <?php $role = session()->get('role'); ?>

                    <li class="sidebar-item">
                        <a class="sidebar-link hover:text-success 
        <?= (strpos($path, 'dashboard') !== false) ? 'active before:bg-lightsuccess text-success' : '' ?>"
                            href="<?= $role === 'admin' ? base_url('admin/dashboard') : base_url('kepsek/dashboard') ?>">
                            <iconify-icon icon="solar:screencast-2-line-duotone" class="text-xl p-2"></iconify-icon>
                            <span class="hide-menu">Dashboard</span>
                        </a>
                    </li>


                    <!-- MENU TITLE -->
                    <div class="caption">
                        <i class="ti ti-dots nav-small-cap-icon text-lg hidden text-center leading-[16px]"></i>
                        <span class="hide-menu">MENU</span>
                    </div>

                    <?php if ($role === 'admin'): ?>

                        <li class="sidebar-item">
                            <a class="sidebar-link hover:text-success
        <?= (strpos($path, 'spp') !== false) ? 'active before:bg-lightsuccess text-success' : '' ?>"
                                href="<?= base_url($role . '/spp') ?>">
                                <iconify-icon icon="solar:book-2-line-duotone" class="text-xl p-2"></iconify-icon>
                                <span class="hide-menu">Data SPP</span>
                            </a>
                        </li>


                        <li class="sidebar-item">
                            <a class="sidebar-link hover:text-success
        <?= (strpos($path, 'pembayaran') !== false) ? 'active before:bg-lightsuccess text-success' : '' ?>"
                                href="<?= base_url($role . '/pembayaran') ?>">
                                <iconify-icon icon="solar:wallet-line-duotone" class="text-xl p-2"></iconify-icon>
                                <span class="hide-menu">Data Pembayaran</span>
                            </a>
                        </li>


                        <li class="sidebar-item">
                            <a class="sidebar-link hover:text-success
        <?= (strpos($path, 'gaji') !== false) ? 'active before:bg-lightsuccess text-success' : '' ?>"
                                href="<?= base_url($role . '/gaji') ?>">
                                <iconify-icon icon="solar:money-bag-line-duotone" class="text-xl p-2"></iconify-icon>
                                <span class="hide-menu">Data Gaji</span>
                            </a>
                        </li>


                        <li class="sidebar-item">
                            <a class="sidebar-link hover:text-success
        <?= (strpos($path, 'laporan') !== false) ? 'active before:bg-lightsuccess text-success' : '' ?>"
                                href="<?= base_url($role . '/laporan') ?>">
                                <iconify-icon icon="solar:document-line-duotone" class="text-xl p-2"></iconify-icon>
                                <span class="hide-menu">Laporan</span>
                            </a>
                        </li>


                    <?php endif; ?>

                    <?php if ($role === 'kepsek'): ?>

                        <li class="sidebar-item">
                            <a class="sidebar-link hover:text-success"
                                href="<?= base_url('kepsek/spp') ?>">
                                <iconify-icon icon="solar:book-2-line-duotone" class="text-xl p-2"></iconify-icon>
                                <span class="hide-menu">Data SPP</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link hover:text-success"
                                href="<?= base_url('kepsek/pembayaran') ?>">
                                <iconify-icon icon="solar:wallet-line-duotone" class="text-xl p-2"></iconify-icon>
                                <span class="hide-menu">Data Pembayaran</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link hover:text-success"
                                href="<?= base_url('kepsek/gaji') ?>">
                                <iconify-icon icon="solar:money-bag-line-duotone" class="text-xl p-2"></iconify-icon>
                                <span class="hide-menu">Data Gaji</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link hover:text-success"
                                href="<?= base_url('kepsek/laporan') ?>">
                                <iconify-icon icon="solar:document-line-duotone" class="text-xl p-2"></iconify-icon>
                                <span class="hide-menu">Laporan Keuangan</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link hover:text-success"
                                href="<?= base_url('kepsek/user') ?>">
                                <iconify-icon icon="solar:user-plus-line-duotone" class="text-xl p-2"></iconify-icon>
                                <span class="hide-menu">Kelola User</span>
                            </a>
                        </li>

                    <?php endif; ?>

                    <!-----Auth------->
                    <div class="caption">
                        <i class="ti ti-dots nav-small-cap-icon text-lg hidden text-center leading-[16px]"></i>
                        <span class="hide-menu">Auth</span>
                    </div>

                    <li class="hs-accordion sidebar-item " id="menulevel-form-accordion">
                        <a class="cursor-pointer hs-accordion-toggle sidebar-link  before:bg-lightwarning hover:text-warning dark:hover:text-warning ">
                            <iconify-icon icon="solar:login-2-line-duotone" class="text-xl p-2"></iconify-icon><span class="hide-menu">Login</span>
                            <span class="hide-menu ms-auto">
                                <i class="ti ti-chevron-right text-lg me-4 leading-tight hs-accordion-active:hidden "></i>
                                <i
                                    class="ti ti-chevron-up text-lg ms-auto hs-accordion-active:block hidden z-10 relative me-4"></i>
                            </span>
                        </a>

                        <div id="auth-login" class="hs-accordion-content ">
                            <ul class="hs-accordion-group ">
                                <li class="dropdown-submenu">
                                    <a class="hs-accordion-toggle textlink dark:opacity-70  " href="../main/authentication-login2.html">
                                        <div class="w-1.5 h-1.5 rounded-full bg-dark dark:bg-darklink opacity-50 "></div>
                                        <span class="hide-menu">Boxed Login</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="hs-accordion sidebar-item " id="menulevel-form-accordion">
                        <a class="cursor-pointer hs-accordion-toggle sidebar-link  before:bg-lighterror hover:text-error dark:hover:text-error ">
                            <iconify-icon icon="solar:user-plus-broken" class="text-xl p-2"></iconify-icon><span class="hide-menu">Register</span>
                            <span class="hide-menu ms-auto">
                                <i class="ti ti-chevron-right text-lg me-4 leading-tight hs-accordion-active:hidden "></i>
                                <i
                                    class="ti ti-chevron-up text-lg ms-auto hs-accordion-active:block hidden z-10 relative me-4"></i>
                            </span>
                        </a>

                        <div id="auth-register" class="hs-accordion-content ">
                            <ul class="hs-accordion-group ">
                    </li>
                    <li class="dropdown-submenu">
                        <a class="hs-accordion-toggle textlink dark:opacity-70  " href="../main/authentication-register2.html">
                            <div class="w-1.5 h-1.5 rounded-full bg-dark dark:bg-darklink opacity-50 "></div>
                            <span class="hide-menu">Boxed Register</span>
                        </a>
                    </li>
                </ul>
        </div>
        </li>
        </ul>
        </nav>
    </div>
    </div>
</aside>