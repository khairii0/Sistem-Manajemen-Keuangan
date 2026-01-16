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
                        <h5 class="card-title mb-6">Edit Laporan</h5>

                        <form action="<?= base_url('admin/laporan/update/' . $laporan['id_laporan']) ?>" method="post">
                            <?= csrf_field() ?>


                            <!-- Dibuat Oleh -->
                            <div class="mb-6">
                                <h6 class="text-base font-medium text-gray-800 dark:text-white mb-2">Dibuat Oleh</h6>
                                <input type="text" class="form-control w-full" value="<?= esc(session()->get('username')) ?>" disabled>
                                <input type="hidden" name="dibuat_oleh" value="<?= esc(session()->get('id_user')) ?>">
                            </div>

                            <!-- Jenis Laporan -->
                            <div class="mb-6">
                                <h6 class="text-base font-medium text-gray-800 dark:text-white mb-2">Jenis Laporan</h6>
                                <select name="jenis_laporan" id="jenis_laporan" class="form-select w-full">
                                    <option value="">Pilih Jenis Laporan</option>
                                    <option value="Masuk" <?= $laporan['jenis_laporan'] == 'Masuk' ? 'selected' : '' ?>>Masuk</option>
                                    <option value="Keluar" <?= $laporan['jenis_laporan'] == 'Keluar' ? 'selected' : '' ?>>Keluar</option>
                                </select>
                            </div>

                            <!-- Periode -->
                            <div class="mb-6">
                                <h6 class="text-base font-medium text-gray-800 dark:text-white mb-2">Periode</h6>
                                <input type="text" name="periode" class="form-control w-full" placeholder="Contoh: Januari 2025" required value="<?= esc($laporan['periode']) ?>">
                            </div>

                            <!-- Field Masuk -->
                            <div id="field_masuk" class="mb-6">
                                <h6 class="text-base font-medium text-gray-800 dark:text-white mb-2">Total Pemasukan</h6>
                                <input type="number" name="total_pemasukan" step="0.01" class="form-control w-full" value="<?= esc($laporan['total_pemasukan']) ?>">

                                <h6 class="text-base font-medium text-gray-800 dark:text-white mt-4 mb-2">Keterangan Masuk</h6>
                                <textarea name="keterangan_masuk" rows="3" class="form-control w-full" placeholder="Masukkan keterangan pemasukan"><?= esc($laporan['keterangan_masuk']) ?></textarea>
                            </div>

                            <!-- Field Keluar -->
                            <div id="field_keluar" class="mb-6">
                                <h6 class="text-base font-medium text-gray-800 dark:text-white mb-2">Total Pengeluaran</h6>
                                <input type="number" name="total_pengeluaran" step="0.01" class="form-control w-full" value="<?= esc($laporan['total_pengeluaran']) ?>">

                                <h6 class="text-base font-medium text-gray-800 dark:text-white mt-4 mb-2">Keterangan Keluar</h6>
                                <input type="text" name="keterangan_keluar" class="form-control w-full" placeholder="Masukkan keterangan pengeluaran" value="<?= esc($laporan['keterangan_keluar']) ?>">
                            </div>


                            <!-- Tombol Aksi -->
                            <div class="flex gap-3 justify-end pt-4 border-t border-gray-200 dark:border-gray-700">
                                <a href="<?= base_url('laporan') ?>" class="btn btn-light-secondary px-6">Batal</a>
                                <button type="submit" class="btn btn-primary px-6">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const jenisLaporanSelect = document.getElementById('jenis_laporan');
                const fieldMasuk = document.getElementById('field_masuk');
                const fieldKeluar = document.getElementById('field_keluar');

                function toggleFields() {
                    const value = jenisLaporanSelect.value;
                    fieldMasuk.style.display = 'none';
                    fieldKeluar.style.display = 'none';

                    document.querySelector('input[name="total_pemasukan"]').required = false;
                    document.querySelector('textarea[name="keterangan_masuk"]').required = false;
                    document.querySelector('input[name="total_pengeluaran"]').required = false;
                    document.querySelector('input[name="keterangan_keluar"]').required = false;

                    if (value === 'Masuk') {
                        fieldMasuk.style.display = 'block';
                        document.querySelector('input[name="total_pemasukan"]').required = true;
                        document.querySelector('textarea[name="keterangan_masuk"]').required = true;
                    } else if (value === 'Keluar') {
                        fieldKeluar.style.display = 'block';
                        document.querySelector('input[name="total_pengeluaran"]').required = true;
                        document.querySelector('input[name="keterangan_keluar"]').required = true;
                    }
                }

                jenisLaporanSelect.addEventListener('change', toggleFields);
                toggleFields();
            });
        </script>
    </div>
</div>

<?php
include APPPATH . 'Views/layout/footer.php';
?>