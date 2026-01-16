<?php
include APPPATH . 'Views/layout/header.php';
include APPPATH . 'Views/layout/sidebar.php';

// Label untuk filter
$label = [
    'id_siswa'      => 'Nama Siswa',
    'bulan'         => 'Bulan',
    'tahun'         => 'Tahun',
    'tanggal_bayar' => 'Tanggal Bayar',
    'nominal_bayar' => 'Nominal Bayar',
    'status'        => 'Status',
    'metode'        => 'Metode',
];
?>


<div class="page-wrapper w-full" role="main">
    <div class="container full-container py-5 xl:ps-6 ps-0 pt-0 pe-0 remove-ps">
        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12">

                <!-- Card Filter -->
                <div class="card mb-6">
                    <div class="card-body">
                        <div class="grid grid-cols-12 gap-6">
                            <div class="lg:col-span-8 col-span-12">

                                <form action="<?= base_url('admin/pembayaran') ?>" method="get" class="flex flex-col sm:flex-row gap-4">
                                    <div class="flex flex-col sm:flex-row gap-4 w-full">

                                        <!-- Dropdown Field -->
                                        <div class="relative min-w-[180px]">
                                            <select name="field" class="form-select py-2.5 px-4 w-full appearance-none">

                                                <option value="id_siswa" <?= ($field ?? '') == 'id_siswa' ? 'selected' : '' ?>>Nama Siswa</option>
                                                <option value="bulan" <?= ($field ?? '') == 'bulan' ? 'selected' : '' ?>>Bulan</option>
                                                <option value="tahun" <?= ($field ?? '') == 'tahun' ? 'selected' : '' ?>>Tahun</option>
                                                <option value="tanggal_bayar" <?= ($field ?? '') == 'tanggal_bayar' ? 'selected' : '' ?>>Tanggal Bayar</option>
                                                <option value="nominal_bayar" <?= ($field ?? '') == 'nominal_bayar' ? 'selected' : '' ?>>Nominal Bayar</option>
                                                <option value="status" <?= ($field ?? '') == 'status' ? 'selected' : '' ?>>Status</option>
                                                <option value="metode" <?= ($field ?? '') == 'metode' ? 'selected' : '' ?>>Metode</option>

                                            </select>

                                            <div class="absolute inset-y-0 end-0 flex items-center pointer-events-none pe-4">
                                                <i class="ti ti-chevron-down text-dark dark:text-darklink"></i>
                                            </div>
                                        </div>

                                        <!-- Input Keyword -->
                                        <div class="relative flex-1">
                                            <input type="text" name="keyword" class="form-control product-search pl-11 py-2.5 w-full"
                                                placeholder="Masukkan kata kunci pencarian..."
                                                value="<?= esc($keyword ?? '') ?>">
                                            <i class="ti ti-search absolute start-3 top-1/2 transform -translate-y-1/2 text-dark text-xl"></i>
                                        </div>

                                        <!-- Tombol Filter + Reset -->
                                        <div class="flex gap-2">
                                            <button type="submit" class="btn btn-primary px-6">
                                                <i class="ti ti-filter text-lg leading-none"></i> Filter
                                            </button>

                                            <?php if (!empty($keyword) || !empty($field)): ?>
                                                <a href="<?= base_url('admin/pembayaran') ?>" class="btn btn-light-secondary px-6">
                                                    <i class="ti ti-refresh text-lg leading-none"></i> Reset
                                                </a>
                                            <?php endif; ?>
                                        </div>

                                    </div>
                                </form>

                            </div>

                            <div class="lg:col-span-4 col-span-12">
                                <div class="flex justify-end items-center gap-3">
                                    <a href="<?= base_url('admin/pembayaran/create') ?>" class="btn btn-primary flex gap-2 items-center">
                                        <i class="ti ti-plus text-white text-lg leading-none"></i> Tambah Pembayaran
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
                                                <?= $label[$field] ?? '' ?>
                                            </span>
                                            mengandung "
                                            <span class="font-bold text-primary"><?= esc($keyword) ?></span>"
                                        </span>
                                    </div>

                                    <span class="text-xs px-2 py-1 bg-primary/10 text-primary rounded-full">
                                        <?= count($pembayaran) ?> hasil
                                    </span>
                                </div>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>


                <!-- Card Tabel -->
                <div class="card">
                    <div class="card-body">

                        <!-- Flash Message -->
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="mb-4 rounded-lg border border-success/20 bg-success/10 p-4 text-success" role="alert">
                                <div class="flex items-center">
                                    <i class="ti ti-check-circle me-2 text-lg"></i>
                                    <span class="font-medium"><?= session()->getFlashdata('success') ?></span>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="mb-4 rounded-lg border border-error/20 bg-error/10 p-4 text-error" role="alert">
                                <div class="flex items-center">
                                    <i class="ti ti-alert-circle me-2 text-lg"></i>
                                    <span class="font-medium"><?= session()->getFlashdata('error') ?></span>
                                </div>
                            </div>
                        <?php endif; ?>


                        <!-- Tabel -->
                        <div class="-m-1.5 overflow-x-auto">
                            <div class="p-1.5 min-w-full inline-block align-middle">
                                <div class="border overflow-hidden rounded-md">

                                    <table class="min-w-full divide-y divide-border dark:divide-darkborder">
                                        <thead>
                                            <tr>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">NO</th>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">SISWA</th>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">BULAN</th>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">TAHUN</th>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">TANGGAL BAYAR</th>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">NOMINAL BAYAR</th>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">STATUS</th>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">METODE</th>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">AKSI</th>
                                            </tr>
                                        </thead>

                                        <tbody class="divide-y divide-border dark:divide-darkborder">
                                            <?php if (!empty($pembayaran)): ?>
                                                <?php $no = 1;
                                                foreach ($pembayaran as $row): ?>
                                                    <tr>
                                                        <td class="p-4 font-medium text-dark"><?= $no++ ?></td>
                                                        <td class="p-4 font-medium text-dark"><?= esc($row['nama_siswa']) ?></td>
                                                        <td class="p-4 font-medium text-dark"><?= esc($row['bulan']) ?></td>
                                                        <td class="p-4 font-medium text-dark"><?= esc($row['tahun']) ?></td>
                                                        <td class="p-4 font-medium text-dark"><?= esc($row['tanggal_bayar']) ?></td>
                                                        <td class="p-4 font-medium text-dark text-success font-bold">Rp <?= number_format($row['nominal_bayar'], 0, ',', '.') ?></td>
                                                        <td class="p-4 font-medium text-dark">
                                                            <span class="<?= $row['status'] == 'Lunas' ? 'text-success' : 'text-error' ?>">
                                                                <?= esc($row['status']) ?>
                                                            </span>
                                                        </td>
                                                        <td class="p-4 font-medium text-dark"><?= esc($row['metode']) ?></td>
                                                        <td class="p-4 font-medium text-dark">
                                                            <div class="flex gap-2">
                                                                <a href="<?= base_url('admin/pembayaran/edit/' . $row['id_pembayaran']) ?>" class="text-primary">
                                                                    <i class="ti ti-edit"></i> Edit
                                                                </a>

                                                                <button onclick="hapusPembayaran('<?= $row['id_pembayaran'] ?>')" class="text-error">
                                                                    <i class="ti ti-trash"></i> Hapus
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="10" class="p-8 text-center">
                                                        <i class="ti ti-inbox text-4xl text-gray-400"></i>
                                                        <h5 class="text-lg mt-2 text-gray-600">Tidak ada data pembayaran</h5>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>


                                    <!-- Footer Tabel -->
                                    <?php if (!empty($pembayaran)): ?>
                                        <div class="mt-6 pt-4 border-t">
                                            <div class="text-sm text-gray-500">
                                                <i class="ti ti-info-circle me-1"></i>
                                                Menampilkan <?= count($pembayaran) ?> data pembayaran
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>


                <script>
                    function hapusPembayaran(id) {
                        if (confirm("Yakin ingin menghapus pembayaran ini?")) {
                            window.location.href = "<?= base_url('admin/pembayaran/delete/') ?>" + id;
                        }
                    }

                    // Dynamic placeholder
                    document.addEventListener('DOMContentLoaded', function() {
                        const fieldSelect = document.querySelector('select[name="field"]');
                        const keywordInput = document.querySelector('input[name="keyword"]');

                        function updatePlaceholder() {
                            const f = fieldSelect.value;
                            const placeholders = {
                                id_siswa: "Masukkan nama siswa...",
                                bulan: "Contoh: Januari, Februari...",
                                tahun: "Contoh: 2024...",
                                tanggal_bayar: "Contoh: 2024-01-12...",
                                nominal_bayar: "Contoh: 100000, 250000...",
                                status: "Lunas / Belum Lunas...",
                                metode: "Transfer, Tunai..."
                            };
                            keywordInput.placeholder = placeholders[f] ?? "Masukkan kata kunci...";
                        }

                        updatePlaceholder();
                        fieldSelect.addEventListener('change', updatePlaceholder);
                    });
                </script>

                <?php include APPPATH . 'Views/layout/footer.php'; ?>