<?php
include APPPATH . 'Views/layout/header.php';
include APPPATH . 'Views/layout/sidebar.php';
?>

<div class="page-wrapper w-full" role="main">
    <div class="container full-container py-5 xl:ps-6 ps-0 pt-0 pe-0 remove-ps">
        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-6">Tambah Data Pembayaran</h5>

                        <form action="<?= base_url('admin/pembayaran/store') ?>" method="post">
                            <?= csrf_field() ?>

                            <!-- Nama Siswa -->
                            <div class="mb-6">
                                <h6 class="text-base font-medium text-gray-800 dark:text-white mb-2">Nama Siswa</h6>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">Pilih siswa yang melakukan pembayaran</p>

                                <select name="id_siswa"
                                    class="form-select py-2.5 px-4 w-full <?= isset($validation) && $validation->hasError('id_siswa') ? 'border-error focus:border-error focus:ring-error' : '' ?>">
                                    <option value="">-- Pilih Siswa --</option>

                                    <?php foreach ($siswa as $row): ?>
                                        <option value="<?= $row['id_siswa'] ?>"
                                            <?= set_value('id_siswa') == $row['id_siswa'] ? 'selected' : '' ?>>
                                            <?= $row['nama_siswa'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <?php if (isset($validation) && $validation->hasError('id_siswa')): ?>
                                    <p class="text-error text-sm mt-2 flex items-center gap-1">
                                        <i class="ti ti-alert-circle text-sm"></i>
                                        <?= $validation->getError('id_siswa') ?>
                                    </p>
                                <?php endif; ?>
                            </div>

                            <!-- Bulan -->
                            <div class="mb-6">
                                <h6 class="text-base font-medium text-gray-800 dark:text-white mb-2">Bulan</h6>

                                <select name="bulan" class="form-select py-2.5 px-4 w-full">
                                    <?php
                                    $bulanList = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                    foreach ($bulanList as $b): ?>
                                        <option value="<?= $b ?>" <?= set_value('bulan') == $b ? 'selected' : '' ?>>
                                            <?= $b ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Tahun -->
                            <div class="mb-6">
                                <h6 class="text-base font-medium text-gray-800 dark:text-white mb-2">Tahun</h6>
                                <input type="number" name="tahun"
                                    class="py-2.5 px-4 form-control w-full"
                                    placeholder="Contoh: 2024"
                                    value="<?= set_value('tahun') ?>">
                            </div>



                            <!-- Tanggal Bayar -->
                            <div class="mb-6">
                                <h6 class="text-base font-medium text-gray-800 dark:text-white mb-2">Tanggal Bayar</h6>
                                <input type="date" name="tanggal_bayar"
                                    class="py-2.5 px-4 form-control w-full"
                                    value="<?= set_value('tanggal_bayar') ?>">
                            </div>

                            <!-- SPP -->
                            <div class="mb-6">
                                <h6 class="text-base font-medium text-gray-800 dark:text-white mb-2">Jenis SPP</h6>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">Pilih SPP untuk pembayaran</p>

                                <select name="id_spp"
                                    class="form-select py-2.5 px-4 w-full <?= isset($validation) && $validation->hasError('id_siswa') ? 'border-error focus:border-error focus:ring-error' : '' ?>">
                                    <option value="id_spp">-- Pilih SPP --</option>

                                    <?php foreach ($spp as $s): ?>
                                        <option value="<?= $s['id_spp'] ?>">
                                            <?= $s['tahun_ajaran'] ?> — Rp <?= number_format($s['nominal'], 0, ',', '.') ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <?php if (isset($validation) && $validation->hasError('id_siswa')): ?>
                                    <p class="text-error text-sm mt-2 flex items-center gap-1">
                                        <i class="ti ti-alert-circle text-sm"></i>
                                        <?= $validation->getError('id_siswa') ?>
                                    </p>
                                <?php endif; ?>
                            </div>


                            <!-- Nominal Bayar -->
                            <div class="mb-6">
                                <h6 class="text-base font-medium text-gray-800 dark:text-white mb-2">Nominal Bayar</h6>
                                <div class="relative">
                                    <span class="absolute start-3 top-1/2 transform -translate-y-1/2 text-dark dark:text-darklink font-medium">Rp</span>
                                    <input type="number" name="nominal_bayar"
                                        class="py-2.5 px-4 form-control w-full ps-10"
                                        placeholder="Contoh: 200000"
                                        value="<?= set_value('nominal_bayar') ?>">
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="mb-6">
                                <h6 class="text-base font-medium text-gray-800 dark:text-white mb-2">Status Pembayaran</h6>

                                <select name="status" class="form-select py-2.5 px-4 w-full">
                                    <option value="Lunas" <?= set_value('status') == 'Lunas' ? 'selected' : '' ?>>Lunas</option>
                                    <option value="Belum Lunas" <?= set_value('status') == 'Belum Lunas' ? 'selected' : '' ?>>Belum Lunas</option>
                                </select>
                            </div>

                            <!-- Metode -->
                            <div class="mb-8">
                                <h6 class="text-base font-medium text-gray-800 dark:text-white mb-2">Metode Pembayaran</h6>

                                <select name="metode" class="form-select py-2.5 px-4 w-full">
                                    <option value="Tunai" <?= set_value('metode') == 'Tunai' ? 'selected' : '' ?>>Tunai</option>
                                    <option value="Transfer" <?= set_value('metode') == 'Transfer' ? 'selected' : '' ?>>Transfer</option>
                                </select>
                            </div>

                            <!-- Tombol -->
                            <div class="flex gap-3 justify-end pt-4 border-t border-gray-200 dark:border-gray-700">
                                <a href="<?= base_url('admin/pembayaran') ?>" class="btn btn-light-secondary px-6">Batal</a>
                                <button type="submit" class="btn btn-primary px-6">Simpan</button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?php
include APPPATH . 'Views/layout/footer.php';
