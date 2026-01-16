<?php
include APPPATH . 'Views/layout/header.php';
include APPPATH . 'Views/layout/sidebar.php';
?>

<style>
    /* Debug CSS - sementara saja */
</style>

<div class="page-wrapper w-full" role="main">
    <div class="container full-container py-5 xl:ps-6 ps-0 pt-0 pe-0 remove-ps">
        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12">

                <!-- Card Header dengan Form Filter -->
                <div class="card mb-6">
                    <div class="card-body">
                        <div class="grid grid-cols-12 gap-6">
                            <div class="lg:col-span-8 md:col-span-12 col-span-12">
                                <form action="<?= base_url('admin/laporan') ?>" method="get" class="flex flex-col sm:flex-row gap-4">
                                    <div class="flex flex-col sm:flex-row gap-4 w-full">
                                        <!-- Dropdown Pilih Field -->
                                        <div class="relative min-w-[180px]">
                                            <select name="field" class="form-select py-2.5 px-4 w-full appearance-none">
                                                <option value="jenis_laporan" <?= ($field ?? 'jenis_laporan') == 'jenis_laporan' ? 'selected' : '' ?>>Jenis Laporan</option>
                                                <option value="periode" <?= ($field ?? '') == 'periode' ? 'selected' : '' ?>>Periode</option>
                                                <option value="keterangan_masuk" <?= ($field ?? '') == 'keterangan_masuk' ? 'selected' : '' ?>>Keterangan Masuk</option>
                                                <option value="keterangan_keluar" <?= ($field ?? '') == 'keterangan_keluar' ? 'selected' : '' ?>>Keterangan Keluar</option>
                                            </select>
                                            <div class="absolute inset-y-0 end-0 flex items-center pointer-events-none pe-4">
                                                <i class="ti ti-chevron-down text-dark dark:text-darklink"></i>
                                            </div>
                                        </div>

                                        <!-- Input Pencarian -->
                                        <div class="relative flex-1">
                                            <input type="text"
                                                name="keyword"
                                                class="form-control product-search pl-11 py-2.5 w-full"
                                                placeholder="Cari data laporan..."
                                                value="<?= esc($keyword ?? '') ?>" />
                                            <i class="ti ti-search absolute start-3 top-1/2 transform -translate-y-1/2 text-dark font-medium dark:text-darklink text-xl"></i>
                                        </div>

                                        <!-- Tombol Aksi -->
                                        <div class="flex gap-2">
                                            <button type="submit" class="btn btn-primary px-6">
                                                <i class="ti ti-filter text-lg leading-none"></i> Filter
                                            </button>
                                            <?php if (!empty($keyword) || !empty($field)): ?>
                                                <a href="<?= base_url('admin/laporan') ?>" class="btn btn-light-secondary px-6">
                                                    <i class="ti ti-refresh text-lg leading-none"></i> Reset
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="lg:col-span-4 md:col-span-12 col-span-12">
                                <div class="flex justify-end items-center gap-3">
                                    <a href="<?= base_url('admin/laporan/create') ?>" class="btn btn-primary flex gap-2 items-center">
                                        <i class="ti ti-plus text-white text-lg leading-none"></i> Tambah Laporan
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Info Filter Aktif -->
                        <?php if (!empty($keyword)): ?>
                            <div class="mt-4 p-3 bg-lightprimary dark:bg-darkprimary/20 rounded-lg border border-primary/20">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <i class="ti ti-filter text-primary"></i>
                                        <span class="text-sm font-medium text-dark dark:text-white">
                                            Filter aktif:
                                            <span class="font-bold text-primary"><?= strtoupper($field) ?></span>
                                            mengandung "<span class="font-bold text-primary"><?= esc($keyword) ?></span>"
                                        </span>
                                    </div>
                                    <span class="text-xs px-2 py-1 bg-primary/10 text-primary rounded-full"><?= count($laporan) ?> hasil</span>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Card Utama Tabel Laporan -->
                <div class="card">
                    <div class="card-body">
                        <!-- Alert Notifikasi -->
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="mb-4 rounded-lg border border-success/20 bg-success/10 p-4 text-success dark:border-success/30 dark:bg-success/5">
                                <div class="flex items-center">
                                    <i class="ti ti-check-circle me-2 text-lg"></i>
                                    <span class="font-medium"><?= session()->getFlashdata('success') ?></span>
                                    <button type="button" class="ms-auto hover:opacity-80" onclick="this.parentElement.parentElement.remove()">
                                        <i class="ti ti-x text-lg"></i>
                                    </button>
                                </div>
                            </div>
                        <?php endif; ?>
                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="mb-4 rounded-lg border border-error/20 bg-error/10 p-4 text-error dark:border-error/30 dark:bg-error/5">
                                <div class="flex items-center">
                                    <i class="ti ti-alert-circle me-2 text-lg"></i>
                                    <span class="font-medium"><?= session()->getFlashdata('error') ?></span>
                                    <button type="button" class="ms-auto hover:opacity-80" onclick="this.parentElement.parentElement.remove()">
                                        <i class="ti ti-x text-lg"></i>
                                    </button>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Table Data -->

                        <div class="flex justify-end gap-2 mb-4">
                            <a href="<?= base_url('admin/laporan/exportPdf') ?>"
                                class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md flex items-center gap-1 text-sm">
                                <i class="ti ti-file-invoice" style="color: red; font-size: 20px;"></i>
                                Export PDF
                            </a>

                            <a href="<?= base_url('admin/laporan/exportExcel') ?>"
                                class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-md flex items-center gap-1 text-sm">
                                <i class="ti ti-file-spreadsheet" style="color: green; font-size: 20px;"></i>
                                Export Excel
                            </a>
                        </div>
                        <div class="-m-1.5 overflow-x-auto">
                            <div class="p-1.5 min-w-full inline-block align-middle">
                                <div class="border overflow-hidden dark:border-darkborder rounded-md">
                                    <table class="min-w-full divide-y divide-border dark:divide-darkborder">
                                        <thead>
                                            <tr>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">NO</th>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">JENIS LAPORAN</th>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">PERIODE</th>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">KETERANGAN</th>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">TOTAL</th>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">DIBUAT OLEH</th>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">TANGGAL DIBUAT</th>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">AKSI</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-border dark:divide-darkborder">
                                            <?php if (!empty($laporan)): ?>
                                                <?php $no = 1;
                                                foreach ($laporan as $row): ?>
                                                    <tr>
                                                        <td class="p-4 font-medium text-dark"><?= $no++ ?></td>
                                                        <td class="p-4">
                                                            <span class="px-3 py-1 rounded-full <?= $row['jenis_laporan'] == 'Masuk' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' ?>">
                                                                <?= esc($row['jenis_laporan']) ?>
                                                            </span>

                                                        </td>
                                                        <td class="p-4 font-medium text-dark"><?= esc($row['periode']) ?></td>
                                                        <td class="p-4 font-medium text-dark">
                                                            <?= $row['jenis_laporan'] == 'Masuk' ? esc($row['keterangan_masuk'] ?? '-') : esc($row['keterangan_keluar'] ?? '-') ?>
                                                        </td>
                                                        <td class="p-4 font-medium 
                                                            <?= $row['jenis_laporan'] == 'Masuk'
                                                                ? 'text-green-600'
                                                                : 'text-red-600' ?>">

                                                            <?= $row['jenis_laporan'] == 'Masuk'
                                                                ? '+ Rp ' . number_format($row['total_pemasukan'], 0, ',', '.')
                                                                : '- Rp ' . number_format($row['total_pengeluaran'], 0, ',', '.') ?>
                                                        </td>

                                                        <td class="p-4">
                                                            <span class="px-3 py-1 rounded-full bg-info/20 text-info text-sm">
                                                                <?= esc($row['nama_user'] ?? 'System') ?>
                                                            </span>
                                                        </td>
                                                        <td class="p-4 font-medium text-dark"><?= date('d/m/Y H:i', strtotime($row['tanggal_dibuat'])) ?></td>
                                                        <td class="p-4">
                                                            <div class="flex gap-2">
                                                                <a href="<?= base_url('admin/laporan/edit/' . $row['id_laporan']) ?>" class="text-primary flex items-center gap-1">
                                                                    <i class="ti ti-edit"></i> Edit
                                                                </a>
                                                                <button onclick="hapusLaporan('<?= $row['id_laporan'] ?>')" class="text-error flex items-center gap-1">
                                                                    <i class="ti ti-trash"></i> Hapus
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="8" class="p-8 text-center text-gray-500">
                                                        <div class="flex flex-col items-center">
                                                            <i class="ti ti-inbox text-4xl mb-3"></i>
                                                            <h5>Tidak ada data laporan</h5>
                                                            <?php if (!empty($keyword)): ?>
                                                                <p>Pencarian: "<b><?= esc($keyword) ?></b>" tidak ditemukan.</p>
                                                            <?php else: ?>
                                                                <p>Silakan tambah data laporan baru.</p>
                                                            <?php endif; ?>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Info Total -->
                        <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-between text-sm text-gray-500">
                            <div>
                                <i class="ti ti-info-circle me-1"></i>
                                Menampilkan <?= count($laporan) ?> data laporan
                            </div>
                            <?php if (!empty($keyword)): ?>
                                <div>
                                    <i class="ti ti-filter me-1"></i>
                                    Filter: <?= strtoupper($field) ?> - "<?= esc($keyword) ?>"
                                </div>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        function hapusLaporan(id) {
            if (confirm('Yakin ingin menghapus laporan ini?')) {
                window.location.href = '<?= base_url('admin/laporan/delete/') ?>' + id;
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const fieldSelect = document.querySelector('select[name="field"]');
            const keywordInput = document.querySelector('input[name="keyword"]');

            function updatePlaceholder() {
                const f = fieldSelect.value;

                // default
                keywordInput.type = 'text';
                keywordInput.placeholder = 'Masukkan kata kunci...';

                const placeholders = {
                    jenis_laporan: 'Masuk / Keluar',
                    periode: 'Contoh: Januari 2024, 2024...',
                    keterangan_masuk: 'Cari keterangan pemasukan...',
                    keterangan_keluar: 'Cari keterangan pengeluaran...',
                    nominal: 'Contoh: 100000, 500000...'
                };

                // type khusus
                if (f === 'nominal') {
                    keywordInput.type = 'number';
                }

                keywordInput.placeholder = placeholders[f] ?? 'Masukkan kata kunci...';
            }

            updatePlaceholder();
            fieldSelect.addEventListener('change', updatePlaceholder);
        });
    </script>
</div>

<?php
include APPPATH . 'Views/layout/footer.php';
?>