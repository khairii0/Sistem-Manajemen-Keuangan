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
                <!-- Card Header dengan Form Filter -->
                <div class="card mb-6">
                    <div class="card-body">
                        <div class="grid grid-cols-12 gap-6">
                            <div class="lg:col-span-8 md:col-span-12 sm:col-span-12 col-span-12">
                                <form action="<?= base_url('admin/spp') ?>" method="get" class="flex flex-col sm:flex-row gap-4">
                                    <div class="flex flex-col sm:flex-row gap-4 w-full">
                                        <!-- Dropdown Pilih Field -->
                                        <div class="relative min-w-[180px]">
                                            <select name="field"
                                                class="form-select py-2.5 px-4 w-full appearance-none">
                                                <option value="tahun_ajaran" <?= ($field ?? 'tahun_ajaran') == 'tahun_ajaran' ? 'selected' : '' ?>>Tahun Ajaran</option>
                                                <option value="nominal" <?= ($field ?? '') == 'nominal' ? 'selected' : '' ?>>Nominal</option>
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
                                                placeholder="Masukkan kata kunci pencarian..."
                                                value="<?= esc($keyword ?? '') ?>" />
                                            <i class="ti ti-search absolute start-3 top-1/2 transform -translate-y-1/2 text-dark font-medium dark:text-darklink text-xl"></i>
                                        </div>

                                        <!-- Tombol Aksi -->
                                        <div class="flex gap-2">
                                            <button type="submit" class="btn btn-primary px-6">
                                                <i class="ti ti-filter text-lg leading-none"></i>
                                                Filter
                                            </button>

                                            <?php if (!empty($keyword) || !empty($field)): ?>
                                                <a href="<?= base_url('admin/spp') ?>" class="btn btn-light-secondary px-6">
                                                    <i class="ti ti-refresh text-lg leading-none"></i>
                                                    Reset
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="lg:col-span-4 md:col-span-12 sm:col-span-12 col-span-12">
                                <div class="flex justify-end items-center gap-3">
                                    <a href="<?= base_url('admin/spp/create') ?>" class="btn btn-primary flex gap-2 items-center">
                                        <i class="ti ti-plus text-white text-lg leading-none"></i>
                                        Tambah SPP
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
                                            <span class="font-bold text-primary">
                                                <?= $field == 'tahun_ajaran' ? 'Tahun Ajaran' : 'Nominal' ?>
                                            </span>
                                            mengandung "
                                            <span class="font-bold text-primary"><?= esc($keyword) ?></span>"
                                        </span>
                                    </div>
                                    <span class="text-xs px-2 py-1 bg-primary/10 text-primary rounded-full">
                                        <?= count($spp) ?> hasil
                                    </span>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Card Utama untuk Tabel -->
                <div class="card">
                    <div class="card-body">
                        <!-- Alert Notifikasi -->
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="mb-4 rounded-lg border border-success/20 bg-success/10 p-4 text-success dark:border-success/30 dark:bg-success/5" role="alert">
                                <div class="flex items-center">
                                    <i class="ti ti-check-circle me-2 text-lg"></i>
                                    <span class="font-medium">
                                        <?= session()->getFlashdata('success') ?>
                                    </span>
                                    <button type="button" class="ms-auto hover:opacity-80" onclick="this.parentElement.parentElement.remove()">
                                        <i class="ti ti-x text-lg"></i>
                                    </button>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="mb-4 rounded-lg border border-error/20 bg-error/10 p-4 text-error dark:border-error/30 dark:bg-error/5" role="alert">
                                <div class="flex items-center">
                                    <i class="ti ti-alert-circle me-2 text-lg"></i>
                                    <span class="font-medium">
                                        <?= session()->getFlashdata('error') ?>
                                    </span>
                                    <button type="button" class="ms-auto hover:opacity-80" onclick="this.parentElement.parentElement.remove()">
                                        <i class="ti ti-x text-lg"></i>
                                    </button>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Table Data -->
                        <div class="-m-1.5 overflow-x-auto">
                            <div class="p-1.5 min-w-full inline-block align-middle">
                                <div class="border overflow-hidden dark:border-darkborder rounded-md">
                                    <table class="min-w-full divide-y divide-border dark:divide-darkborder">
                                        <thead>
                                            <tr>
                                                <th scope="col" class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">
                                                    NO
                                                </th>
                                                <th scope="col" class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">
                                                    TAHUN AJARAN
                                                </th>
                                                <th scope="col" class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">
                                                    NOMINAL
                                                </th>
                                                <th scope="col" class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">
                                                    AKSI
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-border dark:divide-darkborder">
                                            <?php if (!empty($spp)): ?>
                                                <?php $no = 1;
                                                foreach ($spp as $row): ?>
                                                    <tr>
                                                        <td class="p-4 font-medium text-dark">
                                                            <div>
                                                                <h6 class="text-base mb-0 leading-tight text-dark dark:text-darklink"><?= $no++ ?></h6>
                                                            </div>
                                                        </td>
                                                        <td class="p-4 font-medium text-dark">
                                                            <h6 class="text-base mb-0 leading-tight text-dark dark:text-darklink font-medium">
                                                                <?= esc($row['tahun_ajaran']) ?>
                                                            </h6>
                                                        </td>
                                                        <td class="p-4 font-medium text-dark">
                                                            <h6 class="text-base mb-0 leading-tight text-success font-bold">
                                                                Rp <?= number_format($row['nominal'], 0, ',', '.') ?>
                                                            </h6>
                                                        </td>
                                                        <td class="p-4 font-medium text-dark text-start font-medium">
                                                            <div class="flex gap-2">
                                                                <a href="<?= base_url('admin/spp/edit/' . $row['id_spp']) ?>"
                                                                    class="inline-flex items-center gap-x-1 text-sm font-medium text-primary hover:text-primary/80">
                                                                    <i class="ti ti-edit text-base"></i>
                                                                    Edit
                                                                </a>
                                                                <button type="button"
                                                                    onclick="hapusSpp('<?= $row['id_spp'] ?>')"
                                                                    class="inline-flex items-center gap-x-1 text-sm font-medium text-error hover:text-error/80">
                                                                    <i class="ti ti-trash text-base"></i>
                                                                    Hapus
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="5" class="p-8 text-center">
                                                        <div class="flex flex-col items-center justify-center">
                                                            <div class="mb-4">
                                                                <i class="ti ti-inbox text-4xl text-gray-400 dark:text-gray-500"></i>
                                                            </div>
                                                            <h5 class="text-lg font-medium text-gray-600 dark:text-gray-400 mb-2">
                                                                Tidak ada data SPP
                                                            </h5>
                                                            <?php if (!empty($keyword)): ?>
                                                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                                                    Tidak ditemukan data dengan filter:
                                                                    <strong><?= $field == 'tahun_ajaran' ? 'Tahun Ajaran' : 'Nominal' ?></strong>
                                                                    mengandung "<strong><?= esc($keyword) ?></strong>"
                                                                </p>
                                                            <?php else: ?>
                                                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                                                    Silakan tambah data SPP baru
                                                                </p>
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

                        <!-- Footer dengan Info Total Data -->
                        <?php if (!empty($spp)): ?>
                            <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                                <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                        <i class="ti ti-info-circle me-1"></i>
                                        Menampilkan <?= count($spp) ?> data SPP
                                    </div>
                                    <?php if (!empty($keyword)): ?>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            <i class="ti ti-filter me-1"></i>
                                            Filter: <?= $field == 'tahun_ajaran' ? 'Tahun Ajaran' : 'Nominal' ?> - "<?= esc($keyword) ?>"
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function hapusSpp(id) {
                if (confirm("Yakin ingin menghapus data SPP ini?")) {
                    window.location.href = "<?= base_url('admin/spp/delete/') ?>" + id;
                }
            }

            document.addEventListener('DOMContentLoaded', function() {

                // Auto focus ke keyword jika ada parameter pencarian
                const urlParams = new URLSearchParams(window.location.search);
                if (urlParams.has('keyword')) {
                    document.querySelector('input[name="keyword"]')?.focus();
                }

                // Auto hide alert setelah 5 detik
                setTimeout(() => {
                    document.querySelectorAll('[role="alert"]').forEach(alert => {
                        alert.style.opacity = '0';
                        alert.style.transition = 'opacity 0.5s ease';
                        setTimeout(() => alert.remove(), 500);
                    });
                }, 5000);

                // Dynamic placeholder & input type sesuai field
                const fieldSelect = document.querySelector('select[name="field"]');
                const keywordInput = document.querySelector('input[name="keyword"]');

                function updateInputUI() {
                    const field = fieldSelect.value;

                    // Default
                    keywordInput.type = 'text';
                    keywordInput.placeholder = 'Masukkan kata kunci...';

                    switch (field) {
                        case 'id_siswa':
                            keywordInput.placeholder = 'Masukkan nama siswa...';
                            break;

                        case 'bulan':
                            keywordInput.placeholder = 'Contoh: Januari, Februari...';
                            break;

                        case 'tahun':
                            keywordInput.type = 'number';
                            keywordInput.placeholder = 'Contoh: 2024';
                            break;

                        case 'tanggal_bayar':
                            keywordInput.type = 'date';
                            keywordInput.placeholder = 'Pilih tanggal bayar';
                            break;

                        case 'nominal_bayar':
                            keywordInput.type = 'number';
                            keywordInput.placeholder = 'Contoh: 100000, 250000';
                            break;

                        case 'status':
                            keywordInput.placeholder = 'Lunas / Belum Lunas';
                            break;

                        case 'metode':
                            keywordInput.placeholder = 'Transfer / Tunai';
                            break;
                    }
                }

                // Init & listener
                updateInputUI();
                fieldSelect.addEventListener('change', updateInputUI);

            });
        </script>
    </div>
</div>

<?php
include APPPATH . 'Views/layout/footer.php';
