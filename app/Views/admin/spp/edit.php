<?php
// Path lebih sederhana
include APPPATH . 'Views/layout/header.php';
include APPPATH . 'Views/layout/sidebar.php';

?>


<!-- Konten halaman SPP -->
<div class="page-wrapper w-full" role="main">
    <div class="container full-container py-5 xl:ps-6 ps-0 pt-0 pe-0 remove-ps">
        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12">
                <div class="grid grid-cols-12 gap-6">
                    <div class="lg:col-span-12 md:col-span-12 sm:col-span-12 col-span-12">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title mb-6">Edit Data SPP</h5>

                                <form action="<?= base_url('admin/spp/update/' . $spp['id_spp']) ?>" method="post">
                                    <?= csrf_field() ?>


                                    <!-- Tahun Ajaran -->
                                    <div class="mb-6">
                                        <h6 class="text-base font-medium text-gray-800 dark:text-white mb-2">Tahun Ajaran</h6>
                                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">Update tahun ajaran SPP</p>
                                        <input type="number"
                                            id="tahun_ajaran"
                                            name="tahun_ajaran"
                                            class="py-2.5 px-4 form-control w-full <?= isset($validation) && $validation->hasError('tahun_ajaran') ? 'border-error focus:border-error focus:ring-error' : '' ?>"
                                            placeholder="Contoh: 2024"
                                            value="<?= old('tahun_ajaran', $spp['tahun_ajaran'] ?? '') ?>"
                                            aria-describedby="tahun-error">

                                        <?php if (isset($validation) && $validation->hasError('tahun_ajaran')): ?>
                                            <p class="text-error text-sm mt-2 flex items-center gap-1" id="tahun-error">
                                                <i class="ti ti-alert-circle text-sm"></i>
                                                <?= $validation->getError('tahun_ajaran') ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Nominal -->
                                    <div class="mb-8">
                                        <h6 class="text-base font-medium text-gray-800 dark:text-white mb-2">Nominal SPP</h6>
                                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">Update nominal pembayaran</p>
                                        <div class="relative">
                                            <span class="absolute start-3 top-1/2 transform -translate-y-1/2 text-dark dark:text-darklink font-medium">Rp</span>
                                            <input type="number"
                                                id="nominal"
                                                name="nominal"
                                                class="py-2.5 px-4 form-control w-full ps-10 <?= isset($validation) && $validation->hasError('nominal') ? 'border-error focus:border-error focus:ring-error' : '' ?>"
                                                placeholder="Contoh: 1000000"
                                                value="<?= old('nominal', $spp['nominal'] ?? '') ?>"
                                                aria-describedby="nominal-error">
                                        </div>

                                        <?php if (isset($validation) && $validation->hasError('nominal')): ?>
                                            <p class="text-error text-sm mt-2 flex items-center gap-1" id="nominal-error">
                                                <i class="ti ti-alert-circle text-sm"></i>
                                                <?= $validation->getError('nominal') ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Tombol Aksi -->
                                    <div class="flex gap-3 justify-end pt-4 border-t border-gray-200 dark:border-gray-700">
                                        <a href="<?= base_url('admin/spp') ?>" class="btn btn-light-secondary px-6">
                                            Batal
                                        </a>
                                        <button type="submit" class="btn btn-primary px-6">
                                            Update
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>


    </div>
</div>

<?php
include APPPATH . 'Views/layout/footer.php';
