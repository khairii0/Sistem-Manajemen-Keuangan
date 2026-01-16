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

                        <h5 class="card-title mb-6">Edit Data Gaji</h5>

                        <form action="<?= base_url('admin/gaji/update/' . $gaji['id_gaji']) ?>" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="_method" value="PUT">

                            <!-- Pegawai -->
                            <div class="mb-6">
                                <h6 class="text-base font-medium text-gray-800 dark:text-white mb-2">Nama Pegawai</h6>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">Pilih pegawai</p>

                                <select name="id_pegawai" class="form-select py-2.5 px-4 w-full">
                                    <option value="">-- Pilih Pegawai --</option>
                                    <?php foreach ($pegawai as $p): ?>
                                        <option value="<?= $p['id_pegawai'] ?>" <?= $gaji['id_pegawai'] == $p['id_pegawai'] ? 'selected' : '' ?>>
                                            <?= $p['nama_pegawai'] ?> (<?= $p['nip'] ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Bulan -->
                            <div class="mb-6">
                                <h6 class="text-base font-medium mb-2 text-gray-800 dark:text-white">Bulan</h6>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">Pilih bulan gaji</p>

                                <select name="bulan" class="form-select py-2.5 px-4 w-full">
                                    <option value="">-- Pilih Bulan --</option>
                                    <?php
                                    $bulanList = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                    foreach ($bulanList as $b): ?>
                                        <option value="<?= $b ?>" <?= $gaji['bulan'] == $b ? 'selected' : '' ?>><?= $b ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Tahun -->
                            <div class="mb-6">
                                <h6 class="text-base font-medium text-gray-800 dark:text-white mb-2">Tahun</h6>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">Masukkan tahun gaji</p>

                                <input type="number"
                                    name="tahun"
                                    placeholder="Contoh: 2024"
                                    class="py-2.5 px-4 form-control w-full"
                                    value="<?= $gaji['tahun'] ?>">
                            </div>

                            <!-- Gaji Pokok -->
                            <div class="mb-6">
                                <h6 class="text-base font-medium text-gray-800 dark:text-white mb-2">Gaji Pokok</h6>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">Masukkan gaji pokok pegawai</p>

                                <input type="number" name="gaji_pokok" id="gaji_pokok"
                                    class="py-2.5 px-4 form-control w-full"
                                    placeholder="Contoh: 2000000"
                                    value="<?= $gaji['gaji_pokok'] ?>">
                            </div>

                            <!-- Tunjangan -->
                            <div class="mb-6">
                                <h6 class="text-base font-medium text-gray-800 dark:text-white mb-2">Tunjangan</h6>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">Masukkan tunjangan</p>

                                <input type="number" name="tunjangan" id="tunjangan"
                                    class="py-2.5 px-4 form-control w-full"
                                    placeholder="Contoh: 500000"
                                    value="<?= $gaji['tunjangan'] ?>">
                            </div>

                            <!-- Potongan -->
                            <div class="mb-6">
                                <h6 class="text-base font-medium text-gray-800 dark:text-white mb-2">Potongan</h6>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">Masukkan potongan gaji</p>

                                <input type="number" name="potongan" id="potongan"
                                    class="py-2.5 px-4 form-control w-full"
                                    placeholder="Contoh: 100000"
                                    value="<?= $gaji['potongan'] ?>">
                            </div>

                            <!-- Total Gaji (auto) -->
                            <div class="mb-6">
                                <h6 class="text-base font-medium text-gray-800 dark:text-white mb-2">Total Gaji</h6>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">Total akan dihitung otomatis</p>

                                <input type="number" name="total_gaji" id="total_gaji"
                                    class="py-2.5 px-4 form-control w-full bg-gray-100 dark:bg-gray-700"
                                    value="<?= $gaji['total_gaji'] ?>" readonly>
                            </div>

                            <!-- Tanggal Dibayar -->
                            <div class="mb-6">
                                <h6 class="text-base font-medium text-gray-800 dark:text-white mb-2">Tanggal Dibayar</h6>

                                <input type="date"
                                    name="tanggal_dibayar"
                                    class="py-2.5 px-4 form-control w-full"
                                    value="<?= $gaji['tanggal_dibayar'] ?>">
                            </div>

                            <!-- Status Pembayaran -->
                            <div class="mb-6">
                                <h6 class="text-base font-medium text-gray-800 dark:text-white mb-2">Status Pembayaran</h6>

                                <select name="status_pembayaran" class="form-select py-2.5 px-4 w-full">
                                    <option value="">-- Pilih Status --</option>
                                    <option value="Lunas" <?= $gaji['status_pembayaran'] == 'Lunas' ? 'selected' : '' ?>>Lunas</option>
                                    <option value="Pending" <?= $gaji['status_pembayaran'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                </select>
                            </div>

                            <!-- Tombol -->
                            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                                <a href="<?= base_url('admin/gaji') ?>" class="btn btn-light-secondary px-6">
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

<script>
    function hitungTotal() {
        let pokok = parseInt(document.getElementById('gaji_pokok').value) || 0;
        let tunjangan = parseInt(document.getElementById('tunjangan').value) || 0;
        let potongan = parseInt(document.getElementById('potongan').value) || 0;

        document.getElementById('total_gaji').value = pokok + tunjangan - potongan;
    }

    document.querySelectorAll('#gaji_pokok, #tunjangan, #potongan')
        .forEach(el => el.addEventListener('input', hitungTotal));
</script>

<?php
include APPPATH . 'Views/layout/footer.php';
