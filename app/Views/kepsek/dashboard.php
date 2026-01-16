<?php
$latestSpp = $latestSpp ?? [];
?>

<?php


include APPPATH . 'Views/layout/header.php';
include APPPATH . 'Views/layout/sidebar.php';
?>

<div class="page-wrapper w-full" role="main">
    <!-- Main Content -->
    <main class="h-full ">
        <div class="container full-container py-5 xl:ps-6 ps-0 pt-0 pe-0 remove-ps">

            <!--  Header Start -->
            <header class="sticky top-0 inset-x-0 z-[1] flex flex-wrap md:justify-start md:flex-nowrap text-sm py-3 lg:py-0 mb-6 bg-white dark:bg-dark rounded-md shadow-md">
                <div class="with-vertical w-full">
                    <div class="w-full mx-auto px-4 lg:px-6" aria-label="Global">
                        <div class="relative md:flex md:items-center md:justify-between">
                            <div class="hs-collapse  grow md:block">
                                <div class="flex justify-between items-center">
                                    <div class="flex items-center gap-2 lg:w-auto w-full justify-between">

                                        <div class="relative">
                                            <a class="xl:flex hidden text-xl icon-hover cursor-pointer text-link dark:text-darklink sidebartoggler h-10 w-10 hover:text-primary hover:bg-lightprimary dark:hover:bg-darkprimary  justify-center items-center rounded-full" id="headerCollapse" href="javascript:void(0)">
                                                <iconify-icon icon="solar:list-bold-duotone" class="text-2xl relative z-[1]"></iconify-icon>
                                            </a>
                                            <!--Mobile Sidebar Toggle -->
                                            <div class="sticky top-0 inset-x-0 xl:hidden">
                                                <div class="flex items-center">
                                                    <!-- Navigation Toggle -->
                                                    <a class="text-xl icon-hover cursor-pointer text-link dark:text-darklink sidebartoggler h-10 w-10 hover:text-primary hover:bg-lightprimary dark:hover:bg-darkprimary flex justify-center items-center rounded-full" data-hs-overlay="#application-sidebar-brand"
                                                        aria-controls="application-sidebar-brand" aria-label="Toggle navigation">
                                                        <iconify-icon icon="solar:list-bold-duotone" class="text-2xl relative z-[1]"></iconify-icon>
                                                    </a>
                                                    <!-- End Navigation Toggle -->
                                                </div>
                                            </div>
                                            <!-- End Sidebar Toggle -->
                                        </div>

                                        <div class="flex lg:hidden  md:w-fit overflow-hidden">
                                            <div class="brand-logo d-flex align-items-center justify-center">
                                                <a href="../index.html" class="text-nowrap logo-img">
                                                    <img
                                                        src="../assets/images/logos/logo-light.svg"
                                                        class="dark:hidden block rtl:hidden"
                                                        alt="Logo-Dark" />
                                                    <img
                                                        src="../assets/images/logos/logo-dark.svg"
                                                        class="dark:block hidden rtl:hidden rtl:dark:hidden"
                                                        alt="Logo-light" />

                                                    <img
                                                        src="../assets/images/logos/logo-light-rtl.svg"
                                                        class="dark:hidden hidden rtl:block rtl:dark:hidden"
                                                        alt="Logo-Dark" />
                                                    <img
                                                        src="../assets/images/logos/logo-dark-rtl.svg"
                                                        class="dark:hidden hidden rtl:hidden rtl:dark:block"
                                                        alt="Logo-light" />
                                                </a>
                                            </div>

                                        </div>

                                        <div class="lg:hidden">
                                            <button type="button" class="p-2 hs-collapse-toggle inline-flex h-10 w-10 text-link dark:text-darklink hover:text-primary hover:bg-lightprimary dark:hover:bg-darkprimary  justify-center items-center rounded-full" data-hs-collapse="#hs-basic-collapse-heading"
                                                aria-label="Toggle navigation">
                                                <i class="ti ti-dots text-xl"></i>
                                            </button>
                                        </div>

                                        <!-- Menu-->
                                        <div id="navbar-offcanvas-example lg:block hidden" class="hs-overlay hs-overlay-open:translate-x-0 z-[2] -translate-x-full fixed top-0 start-0 transition-all duration-300 transform h-full max-w-xs bg-white dark:bg-dark  basis-full grow sm:order-1 lg:static lg:block lg:h-auto sm:max-w-none w-[270px] lg:border-r-transparent lg:transition-none lg:translate-x-0  lg:basis-auto hidden "
                                            tabindex="-1" data-hs-overlay-close-on-resize>
                                            <div class="lg:flex gap-2  items-center ">
                                                <div class="flex lg:hidden lg:p-0 p-5">
                                                    <div class="brand-logo d-flex align-items-center justify-center">
                                                        <a href="../index.html" class="text-nowrap logo-img">
                                                            <img
                                                                src="../assets/images/logos/logo-light.svg"
                                                                class="dark:hidden block rtl:hidden"
                                                                alt="Logo-Dark" />
                                                            <img
                                                                src="../assets/images/logos/logo-dark.svg"
                                                                class="dark:block hidden rtl:hidden rtl:dark:hidden"
                                                                alt="Logo-light" />

                                                            <img
                                                                src="../assets/images/logos/logo-light-rtl.svg"
                                                                class="dark:hidden hidden rtl:block rtl:dark:hidden"
                                                                alt="Logo-Dark" />
                                                            <img
                                                                src="../assets/images/logos/logo-dark-rtl.svg"
                                                                class="dark:hidden hidden rtl:hidden rtl:dark:block"
                                                                alt="Logo-light" />
                                                        </a>
                                                    </div>

                                                </div>
                                                <div class="lg:p-0 p-5 lg:flex gap-2 items-center">
                                                    <div class="lg:flex items-center">
                                                        <div class="hs-dropdown h-[70px] flex items-center  [--strategy:static] lg:[--strategy:absolute] [--adaptive:none] sm:[--trigger:hover]  relative group/menu">
                                                            <button type="button" class=" lg:w-auto w-full gap-2 text-base text-link dark:text-darklink hover:text-primary dark:hover:text-primary flex items-center group-hover/menu:text-primary ">

                                                            </button>

                                                            <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] sm:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 left-0 hidden z-10 sm:mt-3 top-full start-0 min-w-[15rem] lg:w-[900px] before:absolute lg:bg-white bg-transparent dark:bg-dark lg:shadow-md shadow-none">
                                                                <div class="grid grid-cols-12">
                                                                    <div class="lg:col-span-8 col-span-12 flex items-stretch lg:px-8 lg:pr-0 px-0 py-8 pb-0">
                                                                        <div class="grid grid-cols-12 lg:gap-3 w-full">
                                                                            <div class="col-span-12 lg:col-span-6 flex items-stretch pb-2.5">
                                                                                <ul class="flex flex-col gap-5">
                                                                                    <li>
                                                                                        <a href="../main/app-chat.html" class="flex gap-3 items-center group relative ">
                                                                                            <span
                                                                                                class="bg-lightgray dark:bg-darkprimary  h-11 w-11 flex justify-center items-center rounded-sm">
                                                                                                <img
                                                                                                    src="../assets/images/svgs/icon-dd-chat.svg"
                                                                                                    class="h-6 w-6">
                                                                                            </span>
                                                                                            <div class>
                                                                                                <h6
                                                                                                    class="text-fs_15  group-hover:text-primary mb-1 ">
                                                                                                    Chat Application
                                                                                                </h6>
                                                                                                <p
                                                                                                    class="text-xs text-dark dark:text-darklink opacity-90 font-normal">
                                                                                                    New messages arrived</p>
                                                                                            </div>

                                                                                        </a>
                                                                                    </li>
                                                                                    <li>
                                                                                        <a href="../main/app-invoice.html" class="flex gap-3 items-center group relative ">
                                                                                            <span
                                                                                                class="bg-lightgray dark:bg-darkprimary  h-11 w-11 flex justify-center items-center rounded-sm">
                                                                                                <img
                                                                                                    src="../assets/images/svgs/icon-dd-invoice.svg"
                                                                                                    class="h-6 w-6">
                                                                                            </span>
                                                                                            <div class>
                                                                                                <h6
                                                                                                    class="text-fs_15  mb-1  group-hover:text-primary ">
                                                                                                    Invoice App
                                                                                                </h6>
                                                                                                <p
                                                                                                    class="text-xs text-link dark:text-darklink  font-normal">
                                                                                                    Get latest invoice</p>
                                                                                            </div>
                                                                                        </a>
                                                                                    </li>
                                                                                    <li>
                                                                                        <a href="../main/app-contact.html" class="flex gap-3 items-center group relative ">
                                                                                            <span
                                                                                                class="bg-lightgray dark:bg-darkprimary  h-11 w-11 flex justify-center items-center rounded-sm">
                                                                                                <img
                                                                                                    src="../assets/images/svgs/icon-dd-mobile.svg"
                                                                                                    class="h-6 w-6">
                                                                                            </span>
                                                                                            <div class>
                                                                                                <h6
                                                                                                    class="text-fs_15  mb-1  group-hover:text-primary">
                                                                                                    Contact Application
                                                                                                </h6>
                                                                                                <p
                                                                                                    class="text-xs text-link dark:text-darklink  font-normal">
                                                                                                    2 Unsaved Contacts</p>
                                                                                            </div>
                                                                                        </a>
                                                                                    </li>
                                                                                    <li>
                                                                                        <a href="../main/app-email.html" class="flex gap-3 items-center group relative ">
                                                                                            <span
                                                                                                class="bg-lightgray dark:bg-darkprimary  h-11 w-11 flex justify-center items-center rounded-sm">
                                                                                                <img
                                                                                                    src="../assets/images/svgs/icon-dd-message-box.svg"
                                                                                                    class="h-6 w-6">
                                                                                            </span>
                                                                                            <div class>
                                                                                                <h6
                                                                                                    class="text-fs_15  mb-1  group-hover:text-primary ">
                                                                                                    Email App
                                                                                                </h6>
                                                                                                <p
                                                                                                    class="text-xs text-link dark:text-darklink  font-normal">
                                                                                                    Get new emails</p>
                                                                                            </div>

                                                                                        </a>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                            <div class="col-span-12 lg:col-span-6 flex items-stretch">
                                                                                <ul class="flex flex-col gap-5">
                                                                                    <li>
                                                                                        <a href="../main/eco-shop.html" class="flex gap-3 items-center group relative ">
                                                                                            <span
                                                                                                class="bg-lightgray dark:bg-darkprimary  h-11 w-11 flex justify-center items-center rounded-sm">
                                                                                                <img
                                                                                                    src="../assets/images/svgs/icon-dd-cart.svg"
                                                                                                    class="h-6 w-6">
                                                                                            </span>
                                                                                            <div class>
                                                                                                <h6
                                                                                                    class="text-fs_15  mb-1  group-hover:text-primary ">
                                                                                                    eCommerce App

                                                                                                </h6>
                                                                                                <p
                                                                                                    class="text-xs text-link dark:text-darklink  font-normal">
                                                                                                    learn more information</p>
                                                                                            </div>

                                                                                        </a>
                                                                                    </li>
                                                                                    <li>
                                                                                        <a href="../main/app-calendar.html" class="flex gap-3 items-center group relative ">
                                                                                            <span
                                                                                                class="bg-lightgray dark:bg-darkprimary  h-11 w-11 flex justify-center items-center rounded-sm">
                                                                                                <img
                                                                                                    src="../assets/images/svgs/icon-dd-date.svg"
                                                                                                    class="h-6 w-6">
                                                                                            </span>
                                                                                            <div class>
                                                                                                <h6
                                                                                                    class="text-fs_15  mb-1  group-hover:text-primary ">
                                                                                                    Calendar App
                                                                                                </h6>
                                                                                                <p
                                                                                                    class="text-xs text-link dark:text-darklink  font-normal">
                                                                                                    Get dates</p>
                                                                                            </div>

                                                                                        </a>
                                                                                    </li>
                                                                                    <li>
                                                                                        <a href="../main/app-contact2.html" class="flex gap-3 items-center group relative ">
                                                                                            <span
                                                                                                class="bg-lightgray dark:bg-darkprimary  h-11 w-11 flex justify-center items-center rounded-sm">
                                                                                                <img
                                                                                                    src="../assets/images/svgs/icon-dd-lifebuoy.svg"
                                                                                                    class="h-6 w-6">
                                                                                            </span>
                                                                                            <div class>
                                                                                                <h6
                                                                                                    class="text-fs_15  mb-1  group-hover:text-primary ">
                                                                                                    Contact List Table

                                                                                                </h6>
                                                                                                <p
                                                                                                    class="text-xs text-link dark:text-darklink  font-normal">
                                                                                                    Add new contact</p>
                                                                                            </div>

                                                                                        </a>
                                                                                    </li>
                                                                                    <li>
                                                                                        <a href="../main/app-notes.html" class="flex gap-3 items-center group relative ">
                                                                                            <span
                                                                                                class="bg-lightgray dark:bg-darkprimary  h-11 w-11 flex justify-center items-center rounded-sm">
                                                                                                <img
                                                                                                    src="../assets/images/svgs/icon-dd-application.svg"
                                                                                                    class="h-6 w-6">
                                                                                            </span>
                                                                                            <div class>
                                                                                                <h6
                                                                                                    class="text-fs_15  mb-1  group-hover:text-primary ">
                                                                                                    Notes Application

                                                                                                </h6>
                                                                                                <p
                                                                                                    class="text-xs text-link dark:text-darklink  font-normal">
                                                                                                    To-do and Daily tasks</p>
                                                                                            </div>

                                                                                        </a>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                            <div class="col-span-12 md:col-span-12 border-t border-border dark:border-darkborder hidden lg:flex items-stretch py-4 pr-8">
                                                                                <div class="flex items-center justify-between w-full">
                                                                                    <div class="flex items-center text-dark dark:text-white group ">
                                                                                        <i class="ti ti-help text-lg text-dark dark:text-darklink group-hover:text-primary"></i>
                                                                                        <a href="../main/page-faq.html" class="text-fs_15 font-bold text-dark dark:text-darklink ml-2 group-hover:text-primary">
                                                                                            Frequently Asked Questions
                                                                                        </a>
                                                                                    </div>
                                                                                    <a href="#" class="btn px-8">
                                                                                        Check
                                                                                    </a>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="lg:col-span-4 col-span-12  flex items-strech">
                                                                        <div class="lg:p-3 lg:border-s border-border dark:border-darkborder">
                                                                            <h5 class="text-lg font-semibold mb-4 text-dark dark:text-white">
                                                                                Quick Links</h5>
                                                                            <ul class="flex flex-col gap-4">
                                                                                <li><a href="../main/page-pricing.html" class="text-sm font-semibold text-link dark:text-darklink  hover:text-primary hover:dark:text-primary ">Pricing
                                                                                        Page</a></li>
                                                                                <li><a href="../main/authentication-login.html" class="text-sm font-semibold text-link dark:text-darklink  hover:text-primary hover:dark:text-primary ">Authentication
                                                                                        Design</a></li>
                                                                                <li><a href="../main/authentication-register.html" class="text-sm font-semibold text-link dark:text-darklink  hover:text-primary hover:dark:text-primary ">Register
                                                                                        Now</a></li>
                                                                                <li><a href="../main/authentication-error.html" class="text-sm font-semibold text-link dark:text-darklink  hover:text-primary hover:dark:text-primary ">404
                                                                                        Error
                                                                                        Page</a></li>
                                                                                <li><a href="../main/app-notes.html" class="text-sm font-semibold text-link dark:text-darklink  hover:text-primary hover:dark:text-primary ">Notes
                                                                                        App</a>
                                                                                </li>
                                                                                <li><a href="../main/page-user-profile.html" class="text-sm font-semibold text-link dark:text-darklink  hover:text-primary hover:dark:text-primary ">User
                                                                                        Application</a></li>
                                                                                <li><a href="../main/blog-posts.html" class="text-sm font-semibold text-link dark:text-darklink  hover:text-primary hover:dark:text-primary">Blog
                                                                                        Design</a></li>
                                                                                <li><a href="../main/eco-checkout.html" class="text-sm font-semibold text-link dark:text-darklink  hover:text-primary hover:dark:text-primary">Shopping
                                                                                        Cart</a></li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="icon-nav items-center gap-2  lg:flex hidden">


                                        <div class="hs-dropdown relative inline-flex [--auto-close:inside]">
                                            <a href="#" class="relative block hs-dropdown-toggle" id="hs-dropdown-default">
                                                <input type="text" class="form-control rounded-full py-[9px]  ps-12 border-bordergray  text-dark dark:text-darklink text-fs_15  placeholder:text-dark dark:placeholder:text-darklink placeholder:opacity-100 font-medium" placeholder="Try to searching ...">
                                                <iconify-icon icon="solar:magnifer-linear" class="text-dark dark:text-darklink absolute top-3  start-1 text-fs_15  ms-3"></iconify-icon>
                                            </a>



                                            <div class="hs-dropdown-menu transition-[opacity,margin] duration hs-dropdown-open:opacity-100 opacity-0 hidden w-[385px] bg-white shadow-md rounded-lg p-0 mt-2 dark:bg-gray-800 dark:divide-gray-700 after:h-4 after:absolute after:-bottom-4 after:start-0 after:w-full before:h-4 before:absolute before:-top-4 before:start-0 before:w-full"
                                                aria-labelledby="hs-dropdown-default">
                                                <div class="flex flex-col bg-white dark:bg-dark  shadow-sm  pointer-events-auto rounded-md">
                                                    <div class="p-4 overflow-y-auto">
                                                        <input type="text" class="form-control rounded-sm py-2 border-bordergray text-dark dark:text-darklink text-sm  placeholder:text-dark dark:placeholder:text-darklink placeholder:opacity-100 font-medium" placeholder="Try to searching ...">
                                                    </div>
                                                    <div class="items-center gap-x-2 py-3 px-5 border-t border-border dark:border-darkborder">



                                                    </div>
                                                </div>
                                            </div>



                                        </div>

                                        <!-- Theme Toggle  -->
                                        <button type="button" class="hs-dark-mode-active:hidden icon-hover block hs-dark-mode group items-center font-medium hover:text-primary text-link dark:text-darklink h-10 w-10 hover:bg-lightprimary dark:hover:bg-darkprimary  justify-center rounded-full"
                                            data-hs-theme-click-value="dark" id="dark-layout">
                                            <iconify-icon icon="solar:moon-line-duotone" class=" text-2xl  text-link dark:text-darklink relative  hover:text-primary"></iconify-icon>

                                        </button>
                                        <button type="button" class="hs-dark-mode-active:block icon-hover hidden hs-dark-mode group  items-center  font-medium hover:text-primary text-link dark:text-darklink h-10 w-10 hover:bg-lightprimary dark:hover:bg-darkprimary  justify-center rounded-full"
                                            data-hs-theme-click-value="light" id="light-layout">
                                            <iconify-icon icon="solar:sun-2-line-duotone" class=" text-2xl  text-link dark:text-darklink relative  hover:text-primary"></iconify-icon>

                                        </button>







                                        <!-- Profile DD -->
                                        <div class="hs-dropdown xl:[--strategy:absolute] [--adaptive:none] md:[--trigger:hover] sm:relative ms-3">
                                            <a id="hs-dropdown-hover-event-profile" class="relative hs-dropdown-toggle cursor-pointer align-middle rounded-full">
                                                <div class="flex gap-4">
                                                    <div class="relative">
                                                        <img class="object-cover w-11 h-11 rounded-full" src="<?= base_url('assets/images/profile/user-1.jpg') ?>" alt aria-hidden="true">
                                                        <span class="h-3.5 w-3.5 rounded-full bg-success block absolute top-0 -end-1 border-2 border-white dark:border-dark"></span>
                                                    </div>
                                                    <div class="hidden sm:block">
                                                        <h6 class="font-bold text-dark dark:text-white text-base mb-1 profile-name">
                                                            <?= session('nama') ?? 'Mike Nielsen' ?>
                                                        </h6>
                                                        <p class="text-sm leading-tight mb-0 text-link dark:text-darklink">
                                                            <?= session('role') ?? 'Admin' ?>
                                                        </p>
                                                    </div>
                                                </div>
                                            </a>
                                            <div class="card hs-dropdown-menu transition-[opacity,margin] duration hs-dropdown-open:opacity-100 opacity-0 mt-2 min-w-max top-auto right-0 rtl:right-auto rtl:left-0 w-full sm:w-[385px] hidden z-[2] border-none " aria-labelledby="hs-dropdown-hover-event-profile">
                                                <div class="card-body p-7">
                                                    <div class="flex items-center pb-5 justify-between">
                                                        <h3 class="mb-0 text-lg font-semibold text-dark dark:text-white">User Profile</h3>
                                                    </div>
                                                    <div class="message-body max-h-[450px]" data-simplebar>
                                                        <div class>
                                                            <div class="flex items-center gap-6 pb-5 border-b dark:border-darkborder">
                                                                <img src="<?= base_url('assets/images/profile/user-1.jpg') ?>" class="h-[90px] w-[90px] rounded-full object-cover" alt="profile">
                                                                <div class>
                                                                    <h5 class="card-title">
                                                                        <?= session('nama') ?? 'Mike Nielsen' ?>
                                                                    </h5>
                                                                    <span class="card-subtitle">
                                                                        <?= session('role') ?? 'Super Admin' ?>
                                                                    </span>
                                                                    <p class="mb-0 mt-1 flex items-center">
                                                                        <iconify-icon icon="solar:mailbox-line-duotone" class="text-base me-1"></iconify-icon>
                                                                        <?= session('email') ?? 'info@spike.com' ?>
                                                                    </p>
                                                                </div>
                                                            </div>

                                                            <ul class="mt-3 flex flex-col gap-3.5">
                                                                <li>

                                                                </li>
                                                                <li>

                                                                </li>
                                                                <li>

                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="mt-5">
                                                        <a href="<?= base_url('logout') ?>" class="btn w-full block">
                                                            Log Out
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="lg:hidden block">
                                    <div id="hs-basic-collapse-heading" class="hs-collapse hidden w-full overflow-hidden transition-[height] duration-300" aria-labelledby="hs-basic-collapse">
                                        <div class="mt-2">
                                            <div class="flex justify-between items-center">
                                                <div class="lg:hidden flex items-center">
                                                    <button type="button" class="p-2 inline-flex h-10 w-10 text-link dark:text-darklink hover:text-primary hover:bg-lightprimary dark:hover:bg-darkprimary  justify-center items-center rounded-full" data-hs-overlay="#navbar-offcanvas-example-menu" aria-controls="navbar-offcanvas-example-menu"
                                                        aria-label="Toggle navigation">
                                                        <i class="ti ti-align-justified text-2xl "></i>
                                                    </button>
                                                </div>
                                                <div class="flex items-center gap-1">
                                                    <!-- Theme Toggle  -->
                                                    <button type="button" class="hs-dark-mode-active:hidden icon-hover h-10 w-10 block hs-dark-mode group items-center font-medium hover:text-primary text-link dark:text-darklink hover:bg-lightprimary dark:hover:bg-darkprimary  justify-center rounded-full"
                                                        data-hs-theme-click-value="dark" id="dark-layout">
                                                        <iconify-icon icon="solar:moon-line-duotone" class="text-2xl  text-link dark:text-darklink relative  hover:text-primary"></iconify-icon>
                                                    </button>
                                                    <button type="button" class="hs-dark-mode-active:block icon-hover h-10 w-10 hidden hs-dark-mode group  items-center  font-medium hover:text-primary text-link dark:text-darklink hover:bg-lightprimary dark:hover:bg-darkprimary  justify-center rounded-full"
                                                        data-hs-theme-click-value="light" id="light-layout">
                                                        <iconify-icon icon="solar:sun-2-line-duotone" class="text-2xl  text-link dark:text-darklink relative  hover:text-primary"></iconify-icon>
                                                    </button>

                                                    <!-- searchbar -->
                                                    <div class="hs-dropdown relative inline-flex [--auto-close:inside]">
                                                        <a href="#" class="relative flex justify-center items-center h-10 w-10 -top-0.5 hs-dropdown-toggle" id="hs-dropdown-default">
                                                            <iconify-icon icon="solar:magnifer-linear" class="text-dark dark:text-darklink text-2xl"></iconify-icon>
                                                        </a>



                                                        <div class="hs-dropdown-menu transition-[opacity,margin] duration hs-dropdown-open:opacity-100 opacity-0 hidden w-[385px] bg-white shadow-md rounded-lg p-0 mt-2 dark:bg-gray-800 dark:divide-gray-700 after:h-4 after:absolute after:-bottom-4 after:start-0 after:w-full before:h-4 before:absolute before:-top-4 before:start-0 before:w-full"
                                                            aria-labelledby="hs-dropdown-default">
                                                            <div class="flex flex-col bg-white dark:bg-dark  shadow-sm  pointer-events-auto rounded-md">
                                                                <div class="p-4 overflow-y-auto">
                                                                    <input type="text" class="form-control rounded-sm py-2 border-bordergray text-dark dark:text-darklink text-sm  placeholder:text-dark dark:placeholder:text-darklink placeholder:opacity-100 font-medium" placeholder="Try to searching ...">
                                                                </div>
                                                                <div class="items-center gap-x-2 py-3 px-5 border-t border-border dark:border-darkborder">

                                                                    <div class="overflow-hidden">
                                                                        <h5 class="card-title mb-2">Quick Page Links</h5>
                                                                        <div class="message-body max-h-[300px]" data-simplebar="">
                                                                            <ul>
                                                                                <li class="bg-hover py-2 px-3 rounded-sm">
                                                                                    <a href="#" class="font-semibold text-sm text-link dark:text-darklink ">
                                                                                        Modern
                                                                                        <p class="text-sm text-link dark:text-darklink opacity-50 font-normal">/dashboards/modern</p>
                                                                                    </a>
                                                                                </li>
                                                                                <li class="bg-hover py-2 px-3 rounded-sm">
                                                                                    <a href="#" class="font-semibold text-sm text-link dark:text-darklink">
                                                                                        eCommerce
                                                                                        <p class="text-sm text-link dark:text-darklink opacity-50 font-normal">/dashboards/ecommerce</p>
                                                                                    </a>
                                                                                </li>
                                                                                <li class="bg-hover py-2 px-3 rounded-sm">
                                                                                    <a href="#" class="font-semibold text-sm text-link dark:text-darklink">
                                                                                        Contacts
                                                                                        <p class="text-sm text-link dark:text-darklink opacity-50 font-normal">/apps/contacts</p>
                                                                                    </a>
                                                                                </li>
                                                                                <li class="bg-hover py-2 px-3 rounded-sm">
                                                                                    <a href="#" class="font-semibold text-sm text-link dark:text-darklink">
                                                                                        Shop
                                                                                        <p class="text-sm text-link dark:text-darklink opacity-50 font-normal">/ecommerce/products</p>
                                                                                    </a>
                                                                                </li>
                                                                                <li class="bg-hover py-2 px-3 rounded-sm">
                                                                                    <a href="#" class="font-semibold text-sm text-link dark:text-darklink">
                                                                                        Checkout
                                                                                        <p class="text-sm text-link dark:text-darklink opacity-50 font-normal">/ecommerce/checkout</p>
                                                                                    </a>
                                                                                </li>
                                                                                <li class="bg-hover py-2 px-3 rounded-sm">
                                                                                    <a href="#" class="font-semibold text-sm text-link dark:text-darklink">
                                                                                        Chats
                                                                                        <p class="text-sm text-link dark:text-darklink opacity-50 font-normal">/apps/chats</p>
                                                                                    </a>
                                                                                </li>
                                                                                <li class="bg-hover py-2 px-3 rounded-sm">
                                                                                    <a href="#" class="font-semibold text-sm text-link dark:text-darklink">
                                                                                        Notes
                                                                                        <p class="text-sm text-link dark:text-darklink opacity-50 font-normal">/apps/notes</p>
                                                                                    </a>
                                                                                </li>
                                                                                <li class="bg-hover py-2 px-3 rounded-sm">
                                                                                    <a href="#" class="font-semibold text-sm text-link dark:text-darklink">
                                                                                        Pricing
                                                                                        <p class="text-sm text-link dark:text-darklink opacity-50 font-normal">/pages/pricing</p>
                                                                                    </a>
                                                                                </li>
                                                                                <li class="bg-hover py-2 px-3 rounded-sm">
                                                                                    <a href="#" class="font-semibold text-sm text-link dark:text-darklink">
                                                                                        Account Setting
                                                                                        <p class="text-sm text-link dark:text-darklink opacity-50 font-normal">/pages/account-settings</p>
                                                                                    </a>
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>



                                                    </div>
                                                    <!-- Messages -->
                                                    <div class="hs-dropdown xl:[--strategy:absolute] [--adaptive:none] md:[--trigger:hover] sm:relative  group/menu">
                                                        <a id="hs-dropdown-hover-event-messages" class="relative hs-dropdown-toggle h-10 w-10 text-link dark:text-darklink cursor-pointer hover:bg-lightprimary  hover:text-primary dark:hover:bg-darkprimary flex justify-center items-center rounded-full group-hover/menu:bg-lightprimary group-hover/menu:text-primary">
                                                            <iconify-icon icon="solar:chat-dots-line-duotone" class=" text-2xl relative z-[1]"></iconify-icon>
                                                            <span class="flex absolute top-2 end-[9px] -mt-0.5 -me-2">
                                                                <span class="animate-ping absolute inline-flex size-full rounded-full bg-yellow-400 opacity-75 dark:bg-yellow-600"></span>
                                                                <span class="relative inline-flex text-xs bg-yellow-500 text-white rounded-full py-0.5 px-1">
                                                                    <div class="h-1 rounded-full bg-primary"></div>
                                                                </span>
                                                            </span>
                                                        </a>
                                                        <div class="card hs-dropdown-menu transition-[opacity,margin] duration hs-dropdown-open:opacity-100 opacity-0 right-0 rtl:right-auto rtl:left-0 mt-2 min-w-max top-auto w-full sm:w-[385px] hidden z-[2]" aria-labelledby="hs-dropdown-hover-event-messages">
                                                            <div class="flex items-center pt-6 px-7 gap-4">
                                                                <h3 class="mb-0 text-lg font-semibold text-dark dark:text-white">
                                                                    Messages</h3>
                                                                <span class="py-1 px-3 border-0 badge text-xs font-medium bg-info text-white">5
                                                                    new</span>
                                                            </div>
                                                            <div class="message-body max-h-[320px] pt-4" data-simplebar="">
                                                                <a href="javascript:void(0)" class="dropdown-item px-7 py-3 flex justify-between items-center bg-hover">
                                                                    <div class="flex items-center">
                                                                        <span class="flex-shrink-0">
                                                                            <img src="../assets/images/profile/user-2.jpg" alt="user" class="rounded-full w-12 h-12">
                                                                        </span>
                                                                        <div class="ps-4">
                                                                            <h5 class="mb-1 font-medium text-sm">
                                                                                Mark Edverds
                                                                            </h5>
                                                                            <span class="text-xs block ">just sent you new message</span>
                                                                        </div>
                                                                    </div>
                                                                    <span class="text-xs block  self-start pt-1.5">09:00 AM</span>
                                                                </a>
                                                                <a href="javascript:void(0)" class="dropdown-item px-7 py-3 flex items-center justify-between bg-hover">
                                                                    <div class="flex items-center">
                                                                        <span class="flex-shrink-0">
                                                                            <img src="../assets/images/profile/user-3.jpg" alt="user" class="rounded-full w-11">
                                                                        </span>
                                                                        <div class="ps-4">
                                                                            <h5 class="mb-1 font-medium text-sm">
                                                                                John Mckay
                                                                            </h5>
                                                                            <span class="text-xs block ">new message from john</span>
                                                                        </div>
                                                                    </div>
                                                                    <span class="text-xs block  self-start pt-1.5">10.00 AM</span>
                                                                </a>
                                                                <a href="javascript:void(0)" class="dropdown-item px-7 py-3 flex items-center justify-between bg-hover">
                                                                    <div class="flex items-center">
                                                                        <span class="flex-shrink-0">
                                                                            <img src="../assets/images/profile/user-4.jpg" alt="user" class="rounded-full w-12 h-12">
                                                                        </span>
                                                                        <div class="ps-4">
                                                                            <h5 class="mb-1 font-medium text-sm">
                                                                                Roman Ray
                                                                            </h5>
                                                                            <span class="text-xs block ">new message from roman</span>
                                                                        </div>
                                                                    </div>
                                                                    <span class="text-xs block  self-start pt-1.5">09:08 AM</span>
                                                                </a>

                                                                <a href="javascript:void(0)" class="dropdown-item px-7 py-3 flex justify-between items-center bg-hover">
                                                                    <div class="flex items-center">
                                                                        <span class="flex-shrink-0">
                                                                            <img src="../assets/images/profile/user-5.jpg" alt="user" class="rounded-full w-11">
                                                                        </span>
                                                                        <div class="ps-4">
                                                                            <h5 class="mb-1 font-medium text-sm">
                                                                                Jolly Writes
                                                                            </h5>
                                                                            <span class="text-xs block ">just sent you new message</span>
                                                                        </div>
                                                                    </div>
                                                                    <span class="text-xs block  self-start pt-1.5">10:00 AM</span>
                                                                </a>
                                                                <a href="javascript:void(0)" class="dropdown-item px-7 py-3 flex items-center justify-between bg-hover">
                                                                    <div class="flex items-center">
                                                                        <span class="flex-shrink-0">
                                                                            <img src="../assets/images/profile/user-6.jpg" alt="user" class="rounded-full w-11">
                                                                        </span>
                                                                        <div class="ps-4">
                                                                            <h5 class="mb-1 font-medium text-sm">
                                                                                Ruby Allen
                                                                            </h5>
                                                                            <span class="text-xs block ">just sent you new message</span>
                                                                        </div>
                                                                    </div>
                                                                    <span class="text-xs block  self-start pt-1.5">11.00 AM</span>
                                                                </a>
                                                            </div>
                                                            <div class="pt-3 pb-6 px-7">
                                                                <a href="#" class="btn w-full block">
                                                                    See All Messages
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Notifications DD -->

                                                    <div class="hs-dropdown xl:[--strategy:absolute] [--adaptive:none] md:[--trigger:hover] sm:relative group/menu">
                                                        <a id="hs-dropdown-hover-event-notification" class="relative hs-dropdown-toggle h-10 w-10 text-link dark:text-darklink cursor-pointer hover:bg-lightprimary  hover:text-primary dark:hover:bg-darkprimary flex justify-center items-center rounded-full group-hover/menu:bg-lightprimary group-hover/menu:text-primary">
                                                            <iconify-icon icon="solar:bell-bing-line-duotone" class="text-2xl relative z-[1]"></iconify-icon>
                                                            <span class="flex absolute top-2 end-3 -mt-0.5 -me-2">
                                                                <span
                                                                    class="animate-ping absolute inline-flex size-full rounded-full bg-teal-400 opacity-75 dark:bg-teal-600"></span>
                                                                <span class="relative inline-flex text-xs bg-teal-500 text-white rounded-full py-0.5 px-1">
                                                                    <div class="h-1 rounded-full bg-primary"></div>
                                                                </span>
                                                            </span>
                                                        </a>
                                                        <div class="card hs-dropdown-menu transition-[opacity,margin] duration hs-dropdown-open:opacity-100 opacity-0 right-0 rtl:right-auto rtl:left-0 mt-2 min-w-max top-auto w-full sm:w-[360px] hidden z-[2]" aria-labelledby="hs-dropdown-hover-event-notification">
                                                            <div class="flex items-center pt-6 px-7 gap-4">
                                                                <h3 class="mb-0 text-lg font-semibold ">
                                                                    Notifications</h3>
                                                                <span class="py-1 px-3 border-0 badge text-xs font-medium bg-warning text-white">5
                                                                    new</span>
                                                            </div>
                                                            <div class="message-body max-h-[320px] pt-4" data-simplebar>
                                                                <a href="javascript:void(0)" class="dropdown-item px-7 py-3 flex items-center bg-hover">
                                                                    <span
                                                                        class="flex-shrink-0 h-12 w-12 rounded-full bg-lightprimary dark:bg-darkprimary flex justify-center items-center">
                                                                        <iconify-icon icon="solar:widget-3-line-duotone"
                                                                            class="text-primary text-xl"></iconify-icon>
                                                                    </span>
                                                                    <div class="ps-4">
                                                                        <h5 class="font-medium text-sm">
                                                                            Launch Admin
                                                                        </h5>
                                                                        <span class="text-xs block my-0.5">Just see the my new
                                                                            admin!</span>
                                                                        <p class="text-xs">9.00 AM</p>
                                                                    </div>
                                                                </a>
                                                                <a href="javascript:void(0)" class="dropdown-item px-7 py-3 flex items-center bg-hover">
                                                                    <span
                                                                        class="flex-shrink-0 h-12 w-12 rounded-full bg-lightsuccess dark:bg-darksuccess flex justify-center items-center">
                                                                        <iconify-icon icon="solar:user-circle-outline"
                                                                            class="text-success text-xl"></iconify-icon>
                                                                    </span>
                                                                    <div class="ps-4">
                                                                        <h5 class="font-medium text-sm ">
                                                                            Meeting Today
                                                                        </h5>
                                                                        <span class="text-xs block my-0.5">Just a reminder that you have
                                                                            meeting</span>
                                                                        <p class="text-xs">10.00 AM</p>
                                                                    </div>
                                                                </a>
                                                                <a href="javascript:void(0)" class="dropdown-item px-7 py-3 flex items-center bg-hover">
                                                                    <span
                                                                        class="flex-shrink-0 h-12 w-12 rounded-full bg-lighterror dark:bg-darkerror flex justify-center items-center">
                                                                        <iconify-icon icon="solar:calendar-line-duotone"
                                                                            class="text-error text-xl"></iconify-icon>
                                                                    </span>
                                                                    <div class="ps-4">
                                                                        <h5 class="font-medium text-sm ">
                                                                            Go for Event
                                                                        </h5>
                                                                        <span class="text-xs block my-0.5">Just a reminder that you have
                                                                            event</span>
                                                                        <p class="text-xs">09.00 AM</p>
                                                                    </div>
                                                                </a>
                                                                <a href="javascript:void(0)" class="dropdown-item px-7 py-3 flex items-center bg-hover">
                                                                    <span
                                                                        class="flex-shrink-0 h-12 w-12 rounded-full bg-lightindigo dark:bg-darkindigo flex justify-center items-center">
                                                                        <iconify-icon icon="solar:dollar-line-duotone"
                                                                            class="text-indigo text-xl"></iconify-icon>
                                                                    </span>
                                                                    <div class="ps-4">
                                                                        <h5 class="font-medium text-sm ">
                                                                            Pay Bills
                                                                        </h5>
                                                                        <span class="text-xs block my-0.5">Just a reminder that you have pay
                                                                        </span>
                                                                        <p class="text-xs">11.00 AM</p>
                                                                    </div>
                                                                </a>
                                                                <a href="javascript:void(0)" class="dropdown-item px-7 py-3 flex items-center bg-hover">
                                                                    <span
                                                                        class="flex-shrink-0 h-12 w-12 rounded-full bg-lightinfo dark:bg-darkinfo flex justify-center items-center">
                                                                        <iconify-icon icon="solar:settings-linear"
                                                                            class="text-info text-xl"></iconify-icon>
                                                                    </span>
                                                                    <div class="ps-4">
                                                                        <h5 class="font-medium text-sm ">
                                                                            Settings
                                                                        </h5>
                                                                        <span class="text-xs block my-0.5">You can customize the template</span>
                                                                        <p class="text-xs">12.00 AM</p>
                                                                    </div>
                                                                </a>

                                                            </div>
                                                            <div class="pt-3 pb-6 px-7">
                                                                <a href="#" class="btn w-full block">
                                                                    See All Notification
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Profile DD -->
                                                    <div class="hs-dropdown xl:[--strategy:absolute] [--adaptive:none] md:[--trigger:hover] sm:relative ms-3">
                                                        <a id="hs-dropdown-hover-event-profile" class="relative hs-dropdown-toggle cursor-pointer align-middle rounded-full">
                                                            <div class="flex gap-4">
                                                                <div class="relative">
                                                                    <img class="object-cover w-11 h-11 rounded-full" src="../assets/images/profile/user-1.jpg" alt aria-hidden="true">
                                                                    <span class="h-3.5 w-3.5 rounded-full bg-success block absolute top-0 -end-1 border-2 border-white dark:border-dark"></span>

                                                                </div>
                                                                <div class="hidden sm:block">
                                                                    <h6 class="font-bold text-dark dark:text-white text-base mb-1 profile-name">
                                                                        Mike Nielsen
                                                                    </h6>
                                                                    <p class="text-sm leading-tight mb-0 text-link dark:text-darklink">
                                                                        Admin
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </a>
                                                        <div class="card hs-dropdown-menu transition-[opacity,margin] duration hs-dropdown-open:opacity-100 opacity-0 mt-2 min-w-max top-auto right-0 rtl:right-auto rtl:left-0 w-full sm:w-[385px] hidden z-[2] border-none " aria-labelledby="hs-dropdown-hover-event-profile">
                                                            <div class="card-body p-7">
                                                                <div class="flex items-center pb-5 justify-between">
                                                                    <h3 class="mb-0 text-lg font-semibold text-dark dark:text-white">User Profile
                                                                    </h3>
                                                                </div>
                                                                <div class="message-body max-h-[450px]" data-simplebar>
                                                                    <div class>
                                                                        <div class="flex items-center gap-6 pb-5 border-b dark:border-darkborder">
                                                                            <img src="../assets/images/profile/user-1.jpg" class="h-[90px] w-[90px] rounded-full object-cover" alt="profile">
                                                                            <div class>
                                                                                <h5 class="card-title">
                                                                                    Mike Nielsen
                                                                                </h5>
                                                                                <span class="card-subtitle">super
                                                                                    admin</span>
                                                                                <p class=" mb-0 mt-1 flex items-center">
                                                                                    <iconify-icon icon="solar:mailbox-line-duotone" class="text-base me-1"></iconify-icon>
                                                                                    info@spike.com
                                                                                </p>
                                                                            </div>
                                                                        </div>

                                                                        <ul class="mt-3 flex flex-col gap-3.5">
                                                                            <li>
                                                                                <a href="../main/page-user-profile.html" class="flex gap-5 items-center bg-hover relative group p-2 rounded-sm">
                                                                                    <span
                                                                                        class="bg-lightinfo dark:bg-darkinfo p-2 hover:bg-info group text-info hover:text-white rounded-sm flex justify-center items-center">
                                                                                        <iconify-icon
                                                                                            icon="solar:wallet-2-line-duotone"
                                                                                            class="text-2xl "></iconify-icon>
                                                                                    </span>

                                                                                    <div>
                                                                                        <h6
                                                                                            class="font-medium text-base leading-tight mb-1  group-hover:text-primary">
                                                                                            My Profile
                                                                                        </h6>
                                                                                        <p
                                                                                            class="text-sm  font-normal leading-tight">
                                                                                            Account settings</p>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a href="../main/app-email.html" class="flex gap-5 items-center p-2 rounded-sm bg-hover relative group">
                                                                                    <span
                                                                                        class="bg-lightsuccess dark:bg-darksuccess p-2 hover:bg-success group text-success hover:text-white rounded-sm flex justify-center items-center">
                                                                                        <iconify-icon
                                                                                            icon="solar:shield-minimalistic-line-duotone"
                                                                                            class="text-2xl"></iconify-icon>
                                                                                    </span>

                                                                                    <div>
                                                                                        <h6
                                                                                            class="font-medium text-base leading-tight mb-1  group-hover:text-primary">
                                                                                            My Inbox
                                                                                        </h6>
                                                                                        <p
                                                                                            class="text-sm  font-normal leading-tight">
                                                                                            Messages & Emails</p>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a href="../main/app-kanban.html" class="flex gap-5 items-center p-2 rounded-sm bg-hover relative group">
                                                                                    <span
                                                                                        class="bg-lighterror dark:bg-darkerror p-2 hover:bg-error group text-error hover:text-white rounded-sm flex justify-center items-center">
                                                                                        <iconify-icon
                                                                                            icon="solar:card-2-line-duotone"
                                                                                            class="text-2xl"></iconify-icon>
                                                                                    </span>

                                                                                    <div>
                                                                                        <h6
                                                                                            class="font-medium text-base leading-tight mb-1  group-hover:text-primary">
                                                                                            My Task
                                                                                        </h6>
                                                                                        <p
                                                                                            class="text-sm  font-normal leading-tight">
                                                                                            To-do and Daily Tasks</p>
                                                                                    </div>
                                                                                </a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                                <div class="mt-5">
                                                                    <a href="../main/authentication-login.html" class="btn w-full block">
                                                                        Log Out
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>


                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <!--  Header End -->

            <!-- Horizontal Sidebar Menu -->
            <aside class="with-horizontal lg:flex hidden left-sidebar bg-white dark:bg-dark border-t border-border dark:border-darkborder">
                <nav class="relative py-4">
                    <div class="container">
                        <div class="flex gap-6 items-center relative">
                            <!-- Dashboard -->
                            <div class="hs-dropdown  [--strategy:static] lg:[--strategy:absolute] md:[--trigger:hover] [--adaptive:none] relative">
                                <button type="button" class="single-link-horizontal font-medium item-horizontal before:bg-lightprimary hover:text-primary
                 hs-accordion-active before:bg-lightprimary active text-primary dark:text-primary    
                ">
                                    <iconify-icon icon="solar:atom-line-duotone"
                                        class="text-xl p-2"></iconify-icon>
                                    Dashboard<i
                                        class="ti ti-chevron-down  ms-auto  text-md"></i>
                                </button>
                                <div class="py-4 px-3 hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] sm:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 left-0 hidden z-10 sm:mt-4 top-full start-0 min-w-64  before:absolute lg:bg-white bg-transparent dark:bg-dark lg:shadow-md shadow-none">
                                    <a class="dropdown-link-horizontal
                " href="../main/index.html">
                                        <i class="ti ti-circle text-sm"></i>Dashboard
                                    </a>
                                    <a class="dropdown-link-horizontal   active text-primary dark:text-primary" href="../main/index2.html">
                                        <i class="ti ti-circle text-sm"></i>Dashboard 2
                                    </a>
                                </div>
                            </div>

                            <!-- Apps -->
                            <div class="hs-dropdown  [--strategy:static] lg:[--strategy:absolute] md:[--trigger:hover] [--adaptive:none] relative">
                                <button type="button" class="single-link-horizontal font-medium item-horizontal before:bg-lightindigo hover:text-indigo
                
                ">
                                    <iconify-icon icon="solar:archive-broken"
                                        class="text-xl p-2"></iconify-icon>
                                    Apps<i class="ti ti-chevron-down  ms-auto  text-md"></i>
                                </button>
                                <div class="py-4 px-3 hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] sm:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 left-0 hidden z-10 sm:mt-4 top-full start-0 min-w-96  before:absolute lg:bg-white bg-transparent dark:bg-dark lg:shadow-md shadow-none">
                                    <div class="grid grid-cols-12">

                                        <div class="col-span-6">
                                            <a class="dropdown-link-horizontal  
                                " href="../main/app-calendar.html">
                                                <i
                                                    class="ti ti-calendar text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Calendar</span>
                                            </a>
                                        </div>
                                        <div class="col-span-6">
                                            <a class="dropdown-link-horizontal  
                                " href="../main/app-kanban.html">
                                                <i
                                                    class="ti ti-layout-kanban text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Kanban</span>
                                            </a>
                                        </div>
                                        <div class="col-span-6">
                                            <a class="dropdown-link-horizontal  
                                " href="../main/app-chat.html">
                                                <i
                                                    class="ti ti-message-dots text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Chat</span>
                                            </a>
                                        </div>
                                        <div class="col-span-6">
                                            <a class="dropdown-link-horizontal  
                                " href="../main/app-email.html">
                                                <i
                                                    class="ti ti-mail text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Email</span>
                                            </a>
                                        </div>
                                        <div class="col-span-6">
                                            <a class="dropdown-link-horizontal  
                                " href="../main/app-contact.html">
                                                <i
                                                    class="ti ti-phone text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Contact
                                                    Table</span>
                                            </a>
                                        </div>
                                        <div class="col-span-6">
                                            <a class="dropdown-link-horizontal  
                                " href="../main/app-contact2.html">
                                                <i
                                                    class="ti ti-list-details text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Contact
                                                    List</span>
                                            </a>
                                        </div>
                                        <div class="col-span-6">
                                            <a class="dropdown-link-horizontal  
                                " href="../main/app-notes.html">
                                                <i
                                                    class="ti ti-notes text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Notes</span>
                                            </a>
                                        </div>
                                        <div class="col-span-6">
                                            <a class="dropdown-link-horizontal  
                                " href="../main/app-invoice.html">
                                                <i
                                                    class="ti ti-file-text text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Invoice</span>
                                            </a>
                                        </div>
                                        <div class="col-span-6">
                                            <a class="dropdown-link-horizontal  
                                " href="../main/page-user-profile.html">
                                                <i
                                                    class="ti ti-user-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">User
                                                    Profile</span>
                                            </a>
                                        </div>
                                        <div class="col-span-6">
                                            <a class="dropdown-link-horizontal  
                                " href="../main/blog-posts.html">
                                                <i
                                                    class="ti ti-article text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Posts</span>
                                            </a>
                                        </div>
                                        <div class="col-span-6">
                                            <a class="dropdown-link-horizontal  
                                " href="../main/blog-detail.html">
                                                <i
                                                    class="ti ti-article text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Details</span>
                                            </a>
                                        </div>
                                        <div class="col-span-6">
                                            <a class="dropdown-link-horizontal  
                                " href="../main/eco-shop.html">
                                                <i
                                                    class="ti ti-shopping-cart text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Shop</span>
                                            </a>
                                        </div>
                                        <div class="col-span-6">
                                            <a class="dropdown-link-horizontal  
                                " href="../main/eco-shop-detail.html">
                                                <i
                                                    class="ti ti-basket text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Shop
                                                    Detail</span>
                                            </a>
                                        </div>
                                        <div class="col-span-6">
                                            <a class="dropdown-link-horizontal  
                                " href="../main/eco-product-list.html">
                                                <i
                                                    class="ti ti-list-check text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">List</span>
                                            </a>
                                        </div>
                                        <div class="col-span-6">
                                            <a class="dropdown-link-horizontal  
                                " href="../main/eco-checkout.html">
                                                <i
                                                    class="ti ti-brand-shopee text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Checkout</span>
                                            </a>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <!-- Pages -->
                            <div class="hs-dropdown  [--strategy:static] lg:[--strategy:absolute] md:[--trigger:hover] [--adaptive:none] relative">
                                <button type="button" class="single-link-horizontal font-medium item-horizontal before:bg-lighterror hover:text-error
                        
                ">
                                    <iconify-icon icon="solar:file-text-line-duotone"
                                        class="text-xl p-2"></iconify-icon>
                                    Pages<i class="ti ti-chevron-down  ms-auto  text-md"></i>
                                </button>
                                <div class="py-4 px-3 hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] sm:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 left-0 hidden z-10 sm:mt-4 top-full start-0 min-w-64  before:absolute lg:bg-white bg-transparent dark:bg-dark lg:shadow-md shadow-none">
                                    <a class="dropdown-link-horizontal
                    " href="../main/page-faq.html">
                                        <i class="ti ti-help text-base flex-shrink-0"></i> <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">FAQ</span>
                                    </a>
                                    <a class="dropdown-link-horizontal
                    " href="../main/page-account-settings.html">
                                        <i
                                            class="ti ti-user-circle text-base flex-shrink-0"></i>
                                        <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">Account
                                            Setting</span>
                                    </a>
                                    <a class="dropdown-link-horizontal
                    " href="../main/page-pricing.html">
                                        <i
                                            class="ti ti-currency-dollar text-base flex-shrink-0"></i>
                                        <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">Pricing</span>
                                    </a>
                                    <a class="dropdown-link-horizontal
                    " href="../main/widgets-cards.html">
                                        <i class="ti ti-cards text-base flex-shrink-0"></i>
                                        <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">Cards</span>
                                    </a>
                                    <a class="dropdown-link-horizontal
                    " href="../main/widgets-banners.html">
                                        <i class="ti ti-ad text-base flex-shrink-0"></i> <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">Banner</span>
                                    </a>
                                    <a class="dropdown-link-horizontal
                    " href="../main/widgets-charts.html">
                                        <i class="ti ti-chart-bar text-base flex-shrink-0"></i>
                                        <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">Charts</span>
                                    </a>
                                    <a class="dropdown-link-horizontal
                    " href="../landingpage/index.html">
                                        <i class="ti ti-app-window text-base flex-shrink-0"></i>
                                        <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">Landing
                                            Page</span>
                                    </a>
                                </div>
                            </div>

                            <!-- UI -->
                            <div class="hs-dropdown  [--strategy:static] lg:[--strategy:absolute] [--adaptive:none] sm:[--trigger:hover] ">
                                <button type="button" class="single-link-horizontal font-medium item-horizontal before:bg-lightwarning hover:text-warning
                        
                ">
                                    <iconify-icon icon="solar:cpu-bolt-line-duotone"
                                        class="text-xl p-2"></iconify-icon>
                                    UI<i class="ti ti-chevron-down  ms-auto  text-md"></i>
                                </button>
                                <div class="py-4 px-3 hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] sm:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 left-0 hidden z-10 sm:mt-4 top-full start-0 w-full  before:absolute lg:bg-white bg-transparent dark:bg-dark lg:shadow-md shadow-none">
                                    <div class="grid grid-cols-12">
                                        <div class="col-span-3">
                                            <a class="dropdown-link-horizontal
                            " href="../main/ui-accordion.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Accordion</span>
                                            </a>
                                        </div>
                                        <div class="col-span-3">
                                            <a class="dropdown-link-horizontal
                            " href="../main/ui-badge.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Badge</span>
                                            </a>
                                        </div>
                                        <div class="col-span-3">
                                            <a class="dropdown-link-horizontal
                            " href="../main/ui-button.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Button</span>
                                            </a>
                                        </div>
                                        <div class="col-span-3">
                                            <a class="dropdown-link-horizontal
                            " href="../main/ui-dropdowns.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Dropdowns</span>
                                            </a>
                                        </div>
                                        <div class="col-span-3">
                                            <a class="dropdown-link-horizontal
                            " href="../main/ui-modals.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Modals</span>
                                            </a>
                                        </div>
                                        <div class="col-span-3">
                                            <a class="dropdown-link-horizontal
                            " href="../main/ui-tab.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Tab</span>
                                            </a>
                                        </div>
                                        <div class="col-span-3">
                                            <a class="dropdown-link-horizontal
                            " href="../main/ui-tooltip-popover.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Tooltip
                                                    & Popover</span>
                                            </a>
                                        </div>
                                        <div class="col-span-3">
                                            <a class="dropdown-link-horizontal
                            " href="../main/ui-notification.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Notification</span>
                                            </a>
                                        </div>
                                        <div class="col-span-3">
                                            <a class="dropdown-link-horizontal
                            " href="../main/ui-progressbar.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Progressbar</span>
                                            </a>
                                        </div>
                                        <div class="col-span-3">
                                            <a class="dropdown-link-horizontal
                            " href="../main/ui-pagination.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Pagination</span>
                                            </a>
                                        </div>
                                        <div class="col-span-3">
                                            <a class="dropdown-link-horizontal
                            " href="../main/ui-typography.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Typography</span>
                                            </a>
                                        </div>
                                        <div class="col-span-3">
                                            <a class="dropdown-link-horizontal
                            " href="../main/ui-breadcrumb.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Breadcrumb</span>
                                            </a>
                                        </div>
                                        <div class="col-span-3">
                                            <a class="dropdown-link-horizontal
                            " href="../main/ui-offcanvas.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Offcanvas</span>
                                            </a>
                                        </div>

                                        <div class="col-span-3">
                                            <a class="dropdown-link-horizontal
                            " href="../main/ui-lists.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Lists</span>
                                            </a>
                                        </div>
                                        <div class="col-span-3">
                                            <a class="dropdown-link-horizontal
                            " href="../main/ui-grid.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Grid</span>
                                            </a>
                                        </div>
                                        <div class="col-span-3">
                                            <a class="dropdown-link-horizontal
                            " href="../main/ui-carousel.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Carousel</span>
                                            </a>
                                        </div>
                                        <div class="col-span-3">
                                            <a class="dropdown-link-horizontal
                            " href="../main/ui-scrollspy.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Scrollspy</span>
                                            </a>
                                        </div>
                                        <div class="col-span-3">
                                            <a class="dropdown-link-horizontal
                            " href="../main/ui-spinner.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Spinner</span>
                                            </a>
                                        </div>
                                        <div class="col-span-3">
                                            <a class="dropdown-link-horizontal
                            " href="../main/ui-link.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Link</span>
                                            </a>
                                        </div>
                                        <div class="col-span-3">
                                            <a class="dropdown-link-horizontal
                            " href="../main/ui-chat-bubbles.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Chat
                                                    Bubbles</span>
                                            </a>
                                        </div>
                                        <div class="col-span-3">
                                            <a class="dropdown-link-horizontal
                            " href="../main/ui-datepicker.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Datepicker</span>
                                            </a>
                                        </div>
                                        <div class="col-span-3">
                                            <a class="dropdown-link-horizontal
                            " href="../main/ui-devices.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Devices</span>
                                            </a>
                                        </div>
                                        <div class="col-span-3">
                                            <a class="dropdown-link-horizontal
                            " href="../main/ui-ratings.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Ratings</span>
                                            </a>
                                        </div>
                                        <div class="col-span-3">
                                            <a class="dropdown-link-horizontal
                            " href="../main/ui-stepper.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Stepper</span>
                                            </a>
                                        </div>
                                        <div class="col-span-3">
                                            <a class="dropdown-link-horizontal
                            " href="../main/ui-timeline.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Timeline</span>
                                            </a>
                                        </div>
                                        <div class="col-span-3">
                                            <a class="dropdown-link-horizontal
                            " href="../main/ui-toasts.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Toasts</span>
                                            </a>
                                        </div>
                                        <div class="col-span-3">
                                            <a class="dropdown-link-horizontal
                            " href="../main/ui-skeleton.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Skeleton</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Forms -->
                            <div class="hs-dropdown  [--strategy:static] lg:[--strategy:absolute] md:[--trigger:hover] [--adaptive:none] relative">
                                <button type="button" class="single-link-horizontal font-medium item-horizontal before:bg-lightsuccess hover:text-success
                        
                ">
                                    <iconify-icon icon="solar:book-2-line-duotone"
                                        class="text-xl p-2"></iconify-icon>
                                    Forms<i class="ti ti-chevron-down  ms-auto  text-md"></i>
                                </button>
                                <div class="py-4 px-3 hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] sm:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 left-0 hidden z-10 sm:mt-4 top-full start-0 min-w-96  before:absolute lg:bg-white bg-transparent dark:bg-dark lg:shadow-md shadow-none">
                                    <div class="grid grid-cols-12">
                                        <div class="col-span-6">
                                            <a class="dropdown-link-horizontal
                            " href="../main/form-inputs.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Forms
                                                    Input</span>
                                            </a>
                                        </div>
                                        <div class="col-span-6">
                                            <a class="dropdown-link-horizontal
                            " href="../main/form-input-groups.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Input
                                                    Groups</span>
                                            </a>
                                        </div>
                                        <div class="col-span-6">
                                            <a class="dropdown-link-horizontal
                            " href="../main/form-checkbox-radio.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Checkbox
                                                    & Radios</span>
                                            </a>
                                        </div>
                                        <div class="col-span-6">
                                            <a class="dropdown-link-horizontal
                            " href="../main/form-input-grid.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Input
                                                    Grid</span>
                                            </a>
                                        </div>
                                        <div class="col-span-6">
                                            <a class="dropdown-link-horizontal
                            " href="../main/form-input-number.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Input
                                                    Number</span>
                                            </a>
                                        </div>
                                        <div class="col-span-6">
                                            <a class="dropdown-link-horizontal
                            " href="../main/form-advanced-password.html">
                                                <i
                                                    class="ti ti-circle text-base flex-shrink-0"></i>
                                                <span
                                                    class="hide-menu flex-shrink-0 text-sm leading-tight">Advanced
                                                    Password</span>
                                            </a>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <!-- Tables -->
                            <div class="hs-dropdown  [--strategy:static] lg:[--strategy:absolute] md:[--trigger:hover] [--adaptive:none] relative">
                                <button type="button" class="single-link-horizontal font-medium item-horizontal before:bg-lightsuccess hover:text-success
                        
                ">
                                    <iconify-icon icon="solar:bedside-table-2-line-duotone"
                                        class="text-xl p-2"></iconify-icon>
                                    Tables<i class="ti ti-chevron-down  ms-auto  text-md"></i>
                                </button>
                                <div class="py-4 px-3 hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] sm:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 left-0 hidden z-10 sm:mt-4 top-full start-0 min-w-64  before:absolute lg:bg-white bg-transparent dark:bg-dark lg:shadow-md shadow-none">
                                    <a class="dropdown-link-horizontal
             " href="../main/table-basic.html">
                                        <i class="ti ti-circle text-base flex-shrink-0"></i>
                                        <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">Basic
                                            Table</span>
                                    </a>
                                    <a class="dropdown-link-horizontal
             " href="../main/table-layout-highlighted.html">
                                        <i class="ti ti-circle text-base flex-shrink-0"></i>
                                        <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">Highlighted
                                            Table</span>
                                    </a>
                                    <a class="dropdown-link-horizontal
             " href="../main/table-miscellaneous.html">
                                        <i class="ti ti-circle text-base flex-shrink-0"></i>
                                        <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">Miscellaneous
                                            Table</span>
                                    </a>
                                    <a class="dropdown-link-horizontal
             " href="../main/table-editable.html">
                                        <i class="ti ti-circle text-base flex-shrink-0"></i>
                                        <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">Editable
                                            Table</span>
                                    </a>
                                    <a class="dropdown-link-horizontal
             " href="../main/table-datatabel-basic.html">
                                        <i class="ti ti-circle text-base flex-shrink-0"></i>
                                        <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">Basic DataTable</span>
                                    </a>
                                </div>
                            </div>

                            <!-- Charts -->
                            <div class="hs-dropdown  [--strategy:static] lg:[--strategy:absolute] md:[--trigger:hover] [--adaptive:none] relative">
                                <button type="button" class="single-link-horizontal font-medium item-horizontal before:bg-lightsecondary hover:text-secondary
                        
            ">
                                    <iconify-icon
                                        icon="solar:dropper-minimalistic-2-line-duotone"
                                        class="text-xl p-2"></iconify-icon>
                                    Charts<i class="ti ti-chevron-down  ms-auto  text-md"></i>
                                </button>
                                <div class="py-4 px-3 hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] sm:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 left-0 hidden z-10 sm:mt-4 top-full start-0 min-w-64  before:absolute lg:bg-white bg-transparent dark:bg-dark lg:shadow-md shadow-none">
                                    <a class="dropdown-link-horizontal
                     " href="../main/chart-apex-line.html">
                                        <i class="ti ti-circle text-base flex-shrink-0"></i>
                                        <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">Line
                                            Chart</span>
                                    </a>
                                    <a class="dropdown-link-horizontal
                     " href="../main/chart-apex-area.html">
                                        <i class="ti ti-circle text-base flex-shrink-0"></i>
                                        <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">Area
                                            Chart</span>
                                    </a>
                                    <a class="dropdown-link-horizontal
                     " href="../main/chart-apex-bar.html">
                                        <i class="ti ti-circle text-base flex-shrink-0"></i>
                                        <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">Bar
                                            Chart</span>
                                    </a>
                                    <a class="dropdown-link-horizontal
                     " href="../main/chart-apex-pie.html">
                                        <i class="ti ti-circle text-base flex-shrink-0"></i>
                                        <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">Pie
                                            Chart</span>
                                    </a>
                                    <a class="dropdown-link-horizontal
                     " href="../main/chart-apex-radial.html">
                                        <i class="ti ti-circle text-base flex-shrink-0"></i>
                                        <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">Radial
                                            Chart</span>
                                    </a>
                                    <a class="dropdown-link-horizontal
                     " href="../main/chart-apex-radar.html">
                                        <i class="ti ti-circle text-base flex-shrink-0"></i>
                                        <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">Radar
                                            Chart</span>
                                    </a>
                                </div>
                            </div>

                            <!-- Auth -->
                            <div class="hs-dropdown  [--strategy:static] lg:[--strategy:absolute] md:[--trigger:hover] [--adaptive:none] relative">
                                <but type="button" class="single-link-horizontal font-medium item-horizontal before:bg-lightsuccess hover:text-success
                        
            ">
                                    <iconify-icon
                                        icon="solar:lock-keyhole-line-duotone"
                                        class="text-xl p-2"></iconify-icon>
                                    Auth<i class="ti ti-chevron-down  ms-auto  text-md"></i>
                                </but <div class="lg:p-0 p-5 lg:flex gap-2 items-center" data-simplebar="" style="height: calc(100vh - 100px)">ton>
                                <div class="py-4 px-3 hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] sm:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 left-0 hidden z-10 sm:mt-4 top-full start-0 min-w-64  before:absolute lg:bg-white bg-transparent dark:bg-dark lg:shadow-md shadow-none">
                                    <a class="dropdown-link-horizontal
                     " href="../main/authentication-error.html">
                                        <i class="ti ti-circle text-base flex-shrink-0"></i>
                                        <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">Error</span>
                                    </a>
                                    <a class="dropdown-link-horizontal
                     " href="../main/authentication-login2.html">
                                        <i class="ti ti-circle text-base flex-shrink-0"></i>
                                        <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">Boxed
                                            Login</span>
                                    </a>
                                    <a class="dropdown-link-horizontal
                     " href="../main/authentication-login2.html">
                                        <i class="ti ti-circle text-base flex-shrink-0"></i>
                                        <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">Boxed
                                            Login</span>
                                    </a>
                                    <a class="dropdown-link-horizontal
                     " href="../main/authentication-register.html">
                                        <i class="ti ti-circle text-base flex-shrink-0"></i>
                                        <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">Side
                                            Register</span>
                                    </a>
                                    <a class="dropdown-link-horizontal
                    " href="../main/authentication-register2.html">
                                        <i class="ti ti-circle text-base flex-shrink-0"></i>
                                        <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">Boxed
                                            Register</span>
                                    </a>
                                    <a class="dropdown-link-horizontal
                    " href="../main/authentication-forgot-password.html">
                                        <i class="ti ti-circle text-base flex-shrink-0"></i>
                                        <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">Side
                                            Forgot Password</span>
                                    </a>
                                    <a class="dropdown-link-horizontal
                   " href="../main/authentication-forgot-password2.html">
                                        <i class="ti ti-circle text-base flex-shrink-0"></i>
                                        <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">Boxed
                                            Forgot Password</span>
                                    </a>
                                    <a class="dropdown-link-horizontal
                  " href="../main/authentication-two-steps.html">
                                        <i class="ti ti-circle text-base flex-shrink-0"></i>
                                        <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">Side
                                            Two Steps</span>
                                    </a>
                                    <a class="dropdown-link-horizontal
                 " href="../main/authentication-two-steps2.html">
                                        <i class="ti ti-circle text-base flex-shrink-0"></i>
                                        <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">Boxed
                                            Two Steps</span>
                                    </a>
                                    <a class="dropdown-link-horizontal
                    " href="../main/authentication-maintenance.html">
                                        <i class="ti ti-circle text-base flex-shrink-0"></i>
                                        <span
                                            class="hide-menu flex-shrink-0 text-sm leading-tight">Maintenance</span>
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>
                </nav>
            </aside>
            <!-- Horizontal Sidebar Menu End -->

            <!------Container-------->
            <div class="max-w-full" / />
            <div class="container full-container">
                <div class="grid grid-cols-12 gap-6">
                    <!-----Welcome Card dengan Quick Access----->
                    <div class="xl:col-span-6 col-span-12">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Welcome <?= session('nama') ?? 'Admin' ?>! 👋</h5>
                                <p class="card-subtitle">Selamat datang di sistem manajemen Sekolah Alam</p>

                                <div class="mt-5">
                                    <p class="text-sm text-link dark:text-darklink mb-3">Sebagai Kepala Sekolah, Anda dapat:</p>
                                    <ul class="space-y-2 text-sm text-link dark:text-darklink">
                                        <li class="flex items-center gap-2">
                                            <iconify-icon icon="solar:eye-outline" class="text-primary"></iconify-icon>
                                            <span>Memantau seluruh aktivitas keuangan sekolah</span>
                                        </li>
                                        <li class="flex items-center gap-2">
                                            <iconify-icon icon="solar:document-text-outline" class="text-success"></iconify-icon>
                                            <span>Melihat laporan keuangan lengkap</span>
                                        </li>
                                        <li class="flex items-center gap-2">
                                            <iconify-icon icon="solar:chart-outline" class="text-warning"></iconify-icon>
                                            <span>Menganalisis pemasukan dan pengeluaran</span>
                                        </li>

                                    </ul>
                                </div>


                                <div class="md:absolute relative md:-end-6 -end-7 md:bottom-0 -bottom-8">
                                    <img src="<?= base_url('assets/images/backgrounds/school.png') ?>" alt class="max-w-[330px]">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-----Stats Cards----->
                    <div class="xl:col-span-6 col-span-12">
                        <div class="grid grid-cols-12 gap-6">
                            <!-- Total SPP -->
                            <div class="md:col-span-4 col-span-12">
                                <div class="card overflow-hidden h-44 rounded-3xl">
                                    <div class="card-body bg-primary p-6 relative h-full flex flex-col">
                                        <div class="mb-7">
                                            <iconify-icon icon="solar:document-text-outline" class="text-3xl text-white"></iconify-icon>
                                        </div>

                                        <h5 class="text-white font-semibold text-xl">
                                            <?php
                                            if (isset($jumlahSpp) && $jumlahSpp !== null) {
                                                echo $jumlahSpp;
                                                if (isset($persentaseSpp)) {
                                                    echo '<span class="text-fs_12 font-light">+' . $persentaseSpp . '%</span>';
                                                }
                                            } else {
                                                try {
                                                    $sppModel = new \App\Models\SppModel();
                                                    echo $sppModel->countAllResults();
                                                } catch (Exception $e) {
                                                    echo '0';
                                                }
                                            }
                                            ?>
                                        </h5>

                                        <p class="opacity-50 text-white">Data SPP</p>
                                        <img src="<?= base_url('assets/images/shaps/warning-shap.png') ?>" class="absolute top-0 end-0 rtl:scale-x-[-1]">
                                    </div>
                                </div>
                            </div>


                            <!-- Total Pembayaran -->
                            <div class="md:col-span-4 col-span-12">
                                <div class="card overflow-hidden h-44 rounded-3xl">
                                    <div class="card-body bg-success p-6 relative h-full flex flex-col">
                                        <div class="mb-7">
                                            <iconify-icon icon="solar:wallet-money-outline" class="text-3xl text-white"></iconify-icon>
                                        </div>

                                        <h5 class="text-white font-semibold text-xl">
                                            <?php
                                            if (isset($jumlahPembayaran) && $jumlahPembayaran !== null) {
                                                echo $jumlahPembayaran;
                                                if (isset($persentasePembayaran)) {
                                                    echo '<span class="text-fs_12 font-light">+' . $persentasePembayaran . '%</span>';
                                                }
                                            } else {
                                                try {
                                                    $pembayaranModel = new \App\Models\PembayaranModel();
                                                    echo $pembayaranModel->countAllResults();
                                                } catch (Exception $e) {
                                                    echo '0';
                                                }
                                            }
                                            ?>
                                        </h5>

                                        <p class="opacity-50 text-white">Data Pembayaran</p>
                                        <img src="<?= base_url('assets/images/shaps/danger-shap.png') ?>" class="absolute top-0 end-0 rtl:scale-x-[-1]">
                                    </div>
                                </div>
                            </div>


                            <!-- Total Users -->
                            <div class="md:col-span-4 col-span-12">
                                <div class="card overflow-hidden h-44 rounded-3xl">
                                    <div class="card-body bg-info p-6 relative h-full flex flex-col">
                                        <div class="mb-7">
                                            <iconify-icon icon="solar:user-outline" class="text-3xl text-white"></iconify-icon>
                                        </div>

                                        <h5 class="text-white font-semibold text-xl">
                                            <?php
                                            if (isset($totalUser)) {
                                                echo $totalUser;
                                            } else {
                                                try {
                                                    $userModel = new \App\Models\UserModel();
                                                    echo $userModel->countAllResults();
                                                } catch (Exception $e) {
                                                    echo '0';
                                                }
                                            }

                                            if (isset($persentaseUser)): ?>
                                                <span class="text-fs_12 font-light">+<?= $persentaseUser ?>%</span>
                                            <?php endif; ?>
                                        </h5>

                                        <p class="opacity-50 text-white">Data Users</p>
                                        <img src="<?= base_url('assets/images/shaps/info-shap.png') ?>" class="absolute top-0 end-0 rtl:scale-x-[-1]">
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Saldo Keuangan -->
                        <div class="grid grid-cols-12 gap-6 mt-6">

                            <!-- PEMASUKAN -->
                            <div class="md:col-span-6 col-span-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="flex items-center gap-3">
                                            <div class="bg-lightprimary dark:bg-darkprimary h-12 w-12 rounded-full flex justify-center items-center">
                                                <iconify-icon icon="solar:card-outline" class="text-primary text-xl"></iconify-icon>
                                            </div>
                                            <div>
                                                <h5 class="text-lg font-semibold">
                                                    <?php
                                                    if (isset($totalPemasukanLaporan) && $totalPemasukanLaporan !== null) {

                                                        echo rupiah($totalPemasukanLaporan);

                                                        if (isset($persentasePembayaran)) {
                                                            echo '<span class="text-fs_12 font-light">+' . $persentasePembayaran . '%</span>';
                                                        }
                                                    } else {
                                                        try {
                                                            $laporanModel = new \App\Models\LaporanModel();
                                                            $result = $laporanModel
                                                                ->where('jenis_laporan', 'Masuk')
                                                                ->selectSum('total_pemasukan')
                                                                ->first();

                                                            echo rupiah($result['total_pemasukan'] ?? 0);
                                                        } catch (Exception $e) {
                                                            echo rupiah(0);
                                                        }
                                                    }
                                                    ?>
                                                </h5>
                                                <p class="text-sm text-link dark:text-darklink">Total Pemasukan</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!-- PENGELUARAN -->
                            <div class="md:col-span-6 col-span-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="flex items-center gap-3">
                                            <div class="bg-lightsuccess dark:bg-darksuccess h-12 w-12 rounded-full flex justify-center items-center">
                                                <iconify-icon icon="solar:calendar-outline" class="text-success text-xl"></iconify-icon>
                                            </div>
                                            <div>
                                                <h5 class="text-lg font-semibold">
                                                    <?php

                                                    if (isset($totalPengeluaranLaporan) && $totalPengeluaranLaporan !== null) {

                                                        // tampilkan total pengeluaran apa adanya (tanpa format rupiah)
                                                        echo $totalPengeluaranLaporan;

                                                        if (isset($persentasePengeluaran)) {
                                                            echo '<span class="text-fs_12 font-light">+' . $persentasePengeluaran . '%</span>';
                                                        }
                                                    } else {

                                                        try {
                                                            $laporanModel = new \App\Models\LaporanModel();

                                                            $result = $laporanModel
                                                                ->where('jenis_laporan', 'Keluar')
                                                                ->selectSum('total_pengeluaran')
                                                                ->first();

                                                            echo rupiah($result['total_pengeluaran'] ?? 0);
                                                        } catch (Exception $e) {
                                                            echo 0;
                                                        }
                                                    }
                                                    ?>

                                                </h5>
                                                <p class="text-sm text-link dark:text-darklink">Total Pengeluaran</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-----Keuangan Sekolah----->
                    <div class="lg:col-span-8 col-span-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="flex items-center justify-between">
                                    <h5 class="card-title">Keuangan Sekolah</h5>
                                    <div class="flex gap-2">
                                        <a href="<?= base_url('admin/laporan/keuangan') ?>" class="btn btn-sm btn-primary">
                                            <i class="ti ti-chart-bar me-1"></i>
                                            Laporan Detail
                                        </a>
                                    </div>
                                </div>

                                <div class="grid grid-cols-12 gap-6">
                                    <div class="md:col-span-7 col-span-12">
                                        <div class="bg-gray-50 dark:bg-darkborder rounded-lg p-4 h-64">
                                            <div id="chartKeuangan" class="h-full w-full"></div>
                                        </div>
                                    </div>


                                    <div class="md:col-span-5 col-span-12">
                                        <div class="flex flex-col gap-6 mt-4">
                                            <div class="flex gap-5 items-center">
                                                <div class="bg-lightsuccess dark:bg-darksuccess h-12 w-12 rounded-full flex justify-center items-center">
                                                    <iconify-icon icon="solar:arrow-up-outline" class="text-success text-xl"></iconify-icon>
                                                </div>
                                                <div>
                                                    <h5 class="text-lg font-semibold">
                                                        <?php
                                                        // Jika controller mengirimkan total pemasukan
                                                        if (isset($totalPemasukan) && $totalPemasukan !== null) {

                                                            echo rupiah($totalPemasukan);

                                                            if (isset($persentasePemasukan)) {
                                                                echo '<span class="text-fs_12 font-light text-success">+' . $persentasePemasukan . '%</span>';
                                                            }
                                                        } else {

                                                            // Fallback: hitung total pemasukan gabungan (SPP + Laporan Masuk)
                                                            try {

                                                                // 1. Dari tabel pembayaran (SPP)
                                                                $pembayaranModel = new \App\Models\PembayaranModel();
                                                                $pembayaran = $pembayaranModel
                                                                    ->selectSum('nominal_bayar')
                                                                    ->first();
                                                                $totalSPP = $pembayaran['nominal_bayar'] ?? 0;

                                                                // 2. Dari tabel laporan
                                                                $laporanModel = new \App\Models\LaporanModel();
                                                                $laporan = $laporanModel
                                                                    ->where('jenis_laporan', 'Masuk')
                                                                    ->selectSum('total_pemasukan')
                                                                    ->first();
                                                                $totalLaporan = $laporan['total_pemasukan'] ?? 0;

                                                                // TOTAL GABUNGAN
                                                                $totalAll = $totalSPP + $totalLaporan;

                                                                echo rupiah($totalAll);
                                                            } catch (\Exception $e) {
                                                                echo rupiah(0);
                                                            }
                                                        }
                                                        ?>
                                                    </h5>
                                                    <p class="font-medium">Total Pemasukan</p>
                                                </div>

                                            </div>

                                            <div class="flex gap-5 items-center">
                                                <div class="bg-lighterror dark:bg-darkerror h-12 w-12 rounded-full flex justify-center items-center">
                                                    <iconify-icon icon="solar:arrow-down-outline" class="text-error text-xl"></iconify-icon>
                                                </div>
                                                <div>
                                                    <h5 class="text-lg font-semibold">
                                                        <?php
                                                        // Jika controller sudah mengirimkan nilai total pengeluaran
                                                        if (isset($totalPengeluaran) && $totalPengeluaran !== null) {

                                                            echo rupiah($totalPengeluaran);

                                                            if (isset($persentasePengeluaran)) {
                                                                echo '<span class="text-fs_12 font-light text-error">+' . $persentasePengeluaran . '%</span>';
                                                            }
                                                        } else {

                                                            try {
                                                                // 1. Dari tabel gaji
                                                                $gajiModel = new \App\Models\GajiModel();
                                                                $gaji = $gajiModel
                                                                    ->selectSum('total_gaji')
                                                                    ->first();
                                                                $totalGaji = $gaji['total_gaji'] ?? 0;

                                                                // 2. Dari tabel laporan
                                                                $laporanModel = new \App\Models\LaporanModel();
                                                                $lap = $laporanModel
                                                                    ->where('jenis_laporan', 'Keluar')
                                                                    ->selectSum('total_pengeluaran')
                                                                    ->first();
                                                                $totalLap = $lap['total_pengeluaran'] ?? 0;

                                                                // TOTAL
                                                                $totalAll = $totalGaji + $totalLap;

                                                                echo rupiah($totalAll);
                                                            } catch (\Exception $e) {
                                                                echo rupiah(0);
                                                            }
                                                        }
                                                        ?>
                                                    </h5>
                                                    <p class="font-medium">Total Pengeluaran</p>
                                                </div>
                                            </div>


                                            <div class="flex gap-5 items-center">
                                                <div class="bg-lightinfo dark:bg-darkinfo h-12 w-12 rounded-full flex justify-center items-center">
                                                    <iconify-icon icon="solar:calculator-outline" class="text-info text-xl"></iconify-icon>
                                                </div>

                                                <div>
                                                    <h5 class="text-lg font-semibold">
                                                        <?php
                                                        // Jika controller mengirimkan total transaksi
                                                        if (isset($totalTransaksi) && $totalTransaksi !== null) {

                                                            echo rupiah($totalTransaksi);

                                                            if (isset($persentaseTransaksi)) {
                                                                echo '<span class="text-fs_12 font-light text-info">+' . $persentaseTransaksi . '%</span>';
                                                            }
                                                        } else {

                                                            // Fallback: hitung gabungan pemasukan + pengeluaran
                                                            try {

                                                                // 1. TOTAL PEMASUKAN
                                                                $pembayaranModel = new \App\Models\PembayaranModel();
                                                                $pembayaran = $pembayaranModel
                                                                    ->selectSum('nominal_bayar')
                                                                    ->first();
                                                                $totalSPP = $pembayaran['nominal_bayar'] ?? 0;

                                                                $laporanModel = new \App\Models\LaporanModel();
                                                                $lapMasuk = $laporanModel
                                                                    ->where('jenis_laporan', 'Masuk')
                                                                    ->selectSum('total_pemasukan')
                                                                    ->first();
                                                                $totalMasuk = $lapMasuk['total_pemasukan'] ?? 0;

                                                                // 2. TOTAL PENGELUARAN
                                                                $gajiModel = new \App\Models\GajiModel();
                                                                $gaji = $gajiModel
                                                                    ->selectSum('total_gaji')
                                                                    ->first();
                                                                $totalGaji = $gaji['total_gaji'] ?? 0;

                                                                $lapKeluar = $laporanModel
                                                                    ->where('jenis_laporan', 'Keluar')
                                                                    ->selectSum('total_pengeluaran')
                                                                    ->first();
                                                                $totalKeluar = $lapKeluar['total_pengeluaran'] ?? 0;

                                                                // TOTAL TRANSAKSI (Pemasukan + Pengeluaran)
                                                                $totalAll = $totalSPP + $totalMasuk + $totalGaji + $totalKeluar;

                                                                echo rupiah($totalAll);
                                                            } catch (\Exception $e) {
                                                                echo rupiah(0);
                                                            }
                                                        }
                                                        ?>

                                                    </h5>

                                                    <p class="font-medium">Total Transaksi</p>
                                                </div>
                                            </div>



                                            <a href="<?= base_url('admin/laporan') ?>" class="btn btn-outline-primary w-fit px-5 py-2.5 mt-2">
                                                <i class="ti ti-file-text me-2"></i>
                                                Lihat Laporan Lengkap
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-----Info Sekolah & Quick Links----->
                    <div class="lg:col-span-4 col-span-12 lg:mt-0 mt-4 min-w-[320px]">
                        <div class=" card">
                            <div class="card-body">
                                <h5 class="card-title mb-4 whitespace-nowrap text-lg">Aktivitas & Quick Links</h5>

                                <div class="grid grid-cols-2 gap-4">
                                    <a href="<?= base_url('admin/spp/create') ?>" class="p-4 bg-lightprimary dark:bg-darkprimary/30 rounded-lg hover:bg-primary hover:text-white transition-colors group">
                                        <div class="flex items-center gap-3">
                                            <div class="h-10 w-10 rounded-full bg-primary/20 flex items-center justify-center group-hover:bg-white">
                                                <iconify-icon icon="solar:add-circle-outline" class="text-primary group-hover:text-primary text-xl"></iconify-icon>
                                            </div>
                                            <div>
                                                <h6 class="font-semibold">Tambah SPP</h6>
                                                <p class="text-xs opacity-75">Input data SPP baru</p>
                                            </div>
                                        </div>
                                    </a>

                                    <a href="<?= base_url('admin/gaji/create') ?>" class="p-4 bg-lightsuccess dark:bg-darksuccess/30 rounded-lg hover:bg-success hover:text-white transition-colors group">
                                        <div class="flex items-center gap-3">
                                            <div class="h-10 w-10 rounded-full bg-success/20 flex items-center justify-center group-hover:bg-white">
                                                <iconify-icon icon="solar:wallet-plus-outline" class="text-success group-hover:text-success text-xl"></iconify-icon>
                                            </div>
                                            <div>
                                                <h6 class="font-semibold">Input Gaji</h6>
                                                <p class="text-xs opacity-75">Tambah data gaji</p>
                                            </div>
                                        </div>
                                    </a>

                                    <a href="<?= base_url('admin/laporan/harian') ?>" class="p-4 bg-lightwarning dark:bg-darkwarning/30 rounded-lg hover:bg-warning hover:text-white transition-colors group">
                                        <div class="flex items-center gap-3">
                                            <div class="h-10 w-10 rounded-full bg-warning/20 flex items-center justify-center group-hover:bg-white">
                                                <iconify-icon icon="solar:document-add-outline" class="text-warning group-hover:text-warning text-xl"></iconify-icon>
                                            </div>
                                            <div>
                                                <h6 class="font-semibold">Laporan Harian</h6>
                                                <p class="text-xs opacity-75">Cek laporan hari ini</p>
                                            </div>
                                        </div>
                                    </a>

                                    <a href="<?= base_url('admin/settings') ?>" class="p-4 bg-lightinfo dark:bg-darkinfo/30 rounded-lg hover:bg-info hover:text-white transition-colors group">
                                        <div class="flex items-center gap-3">
                                            <div class="h-10 w-10 rounded-full bg-info/20 flex items-center justify-center group-hover:bg-white">
                                                <iconify-icon icon="solar:settings-outline" class="text-info group-hover:text-info text-xl"></iconify-icon>
                                            </div>
                                            <div>
                                                <h6 class="font-semibold">Pengaturan</h6>
                                                <p class="text-xs opacity-75">Atur sistem</p>
                                            </div>
                                        </div>
                                    </a>
                                </div>

                                <!-- Info Sekolah -->
                                <div class="mt-6 pt-6 border-t border-border dark:border-darkborder">
                                    <div class="flex items-center gap-3">
                                        <div class="h-12 w-12 rounded-full bg-primary/10 flex items-center justify-center">
                                            <iconify-icon icon="solar:school-outline" class="text-primary text-xl"></iconify-icon>
                                        </div>
                                        <div>
                                            <h6 class="font-semibold">Sekolah Alam</h6>
                                            <p class="text-sm text-link dark:text-darklink">
                                                Sistem Manajemen Keuangan Sekolah
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                function updateDashboardData() {
                    fetch('<?= base_url('admin/dashboard/get-live-data') ?>')
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {

                                const sppEl = document.querySelector('[data-stat="total-spp"]');
                                const gajiEl = document.querySelector('[data-stat="total-gaji"]');
                                const userEl = document.querySelector('[data-stat="total-user"]');

                                if (sppEl) sppEl.textContent = 'Rp ' + formatNumber(data.totalSpp);
                                if (gajiEl) gajiEl.textContent = 'Rp ' + formatNumber(data.totalGaji);
                                if (userEl) userEl.textContent = data.totalUser;
                            }
                        })
                        .catch(error => console.error('Fetch error:', error));
                }

                function formatNumber(num) {
                    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                }

                document.addEventListener('DOMContentLoaded', function() {
                    updateDashboardData(); // ✅ sekarang aman
                    setInterval(updateDashboardData, 30000);
                });
            </script>

        </div>
    </main>
    <!-- Main Content End -->
</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        // ambil data langsung dari PHP
        const pemasukan = Number(<?= json_encode($totalPemasukan ??
                                        (($totalSPP ?? 0) + ($totalLaporan ?? 0))) ?>);

        const pengeluaran = Number(<?= json_encode($totalPengeluaran ??
                                        (($totalGaji ?? 0) + ($totalLap ?? 0))) ?>);

        console.log("Chart Pemasukan:", pemasukan);
        console.log("Chart Pengeluaran:", pengeluaran);

        const el = document.querySelector("#chartKeuangan");
        if (!el) return;

        const options = {
            chart: {
                type: "bar",
                height: 280,
                toolbar: {
                    show: false
                }
            },
            series: [{
                name: "Total",
                data: [pemasukan, pengeluaran]
            }],
            xaxis: {
                categories: ["Pemasukan", "Pengeluaran"]
            },
            plotOptions: {
                bar: {
                    borderRadius: 8,
                    columnWidth: "45%"
                }
            },
            dataLabels: {
                enabled: true,
                formatter: (val) => "Rp " + new Intl.NumberFormat("id-ID").format(val)
            }
        };

        new ApexCharts(el, options).render();
    });
</script>



<?php
include APPPATH . 'Views/layout/footer.php';
?>