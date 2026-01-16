<?php
include APPPATH . 'Views/layout/header.php';
include APPPATH . 'Views/layout/sidebar.php';
?>

<div class="page-wrapper w-full" role="main">
    <div class="container full-container py-5 xl:ps-6 ps-0 pt-0 pe-0 remove-ps">

        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12">

                <!-- Card Filter -->
                <div class="card mb-6">
                    <div class="card-body">

                        <div class="grid grid-cols-12 gap-6">

                            <!-- Form Filter -->
                            <div class="lg:col-span-8 col-span-12">

                                <form action="<?= base_url('admin/gaji') ?>" method="get" class="flex flex-col sm:flex-row gap-4">

                                    <div class="flex flex-col sm:flex-row gap-4 w-full">

                                        <!-- Dropdown pilih field -->
                                        <div class="relative min-w-[180px]">
                                            <select name="field" class="form-select py-2.5 px-4 w-full appearance-none">
                                                <option value="nip" <?= ($field ?? '') == 'nip' ? 'selected' : '' ?>>NIP</option>
                                                <option value="nama_pegawai" <?= ($field ?? '') == 'nama_pegawai' ? 'selected' : '' ?>>Nama Pegawai</option>
                                                <option value="bulan" <?= ($field ?? '') == 'bulan' ? 'selected' : '' ?>>Bulan</option>
                                                <option value="tahun" <?= ($field ?? '') == 'tahun' ? 'selected' : '' ?>>Tahun</option>
                                                <option value="status_pembayaran" <?= ($field ?? '') == 'status_pembayaran' ? 'selected' : '' ?>>Status</option>
                                            </select>
                                            <div class="absolute inset-y-0 end-0 flex items-center pe-4 pointer-events-none">
                                                <i class="ti ti-chevron-down text-dark"></i>
                                            </div>
                                        </div>

                                        <!-- Input pencarian -->
                                        <div class="relative flex-1">
                                            <input type="text" name="keyword" class="form-control product-search pl-11 py-2.5 w-full"
                                                placeholder="Masukkan kata kunci..."
                                                value="<?= esc($keyword ?? '') ?>">
                                            <i class="ti ti-search absolute start-3 top-1/2 transform -translate-y-1/2 text-dark text-xl"></i>
                                        </div>

                                        <!-- Tombol -->
                                        <div class="flex gap-2">
                                            <button type="submit" class="btn btn-primary px-6">
                                                <i class="ti ti-filter"></i> Filter
                                            </button>

                                            <?php if (!empty($keyword)): ?>
                                                <a href="<?= base_url('admin/gaji') ?>" class="btn btn-light-secondary px-6">
                                                    <i class="ti ti-refresh"></i> Reset
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                </form>

                            </div>

                            <div class="lg:col-span-4 col-span-12">
                                <div class="flex justify-end items-center">
                                    <a href="<?= base_url('admin/gaji/create') ?>" class="btn btn-primary flex items-center gap-2">
                                        <i class="ti ti-plus text-white text-lg"></i> Tambah Gaji
                                    </a>
                                </div>
                            </div>

                        </div>

                        <!-- Info filter aktif -->
                        <?php if (!empty($keyword)): ?>
                            <div class="mt-4 p-3 bg-lightprimary rounded-lg border border-primary/20">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2 text-sm">
                                        <i class="ti ti-filter text-primary"></i>
                                        Filter:
                                        <span class="font-bold text-primary"><?= strtoupper($field) ?></span>
                                        mengandung "<b><?= esc($keyword) ?></b>"
                                    </div>
                                    <span class="text-xs px-2 py-1 bg-primary/10 text-primary rounded-full">
                                        <?= count($gaji) ?> hasil
                                    </span>
                                </div>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>

                <!-- Card tabel -->
                <div class="card">
                    <div class="card-body">

                        <!-- Notifikasi -->
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="mb-4 border border-success/20 bg-success/10 p-4 text-success rounded-lg">
                                <div class="flex items-center">
                                    <i class="ti ti-check-circle me-2"></i>
                                    <?= session()->getFlashdata('success') ?>
                                    <button onclick="this.parentElement.parentElement.remove()" class="ml-auto">
                                        <i class="ti ti-x"></i>
                                    </button>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="mb-4 border border-error/20 bg-error/10 p-4 text-error rounded-lg">
                                <div class="flex items-center">
                                    <i class="ti ti-alert-circle me-2"></i>
                                    <?= session()->getFlashdata('error') ?>
                                    <button onclick="this.parentElement.parentElement.remove()" class="ml-auto">
                                        <i class="ti ti-x"></i>
                                    </button>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Tabel -->
                        <div class="flex justify-end gap-2 mb-4">
                            <a href="<?= base_url('admin/gaji/exportPdf') ?>"
                                class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md flex items-center gap-1 text-sm">
                                <i class="ti ti-file-type-pdf"></i> Export PDF
                            </a>

                            <a href="<?= base_url('admin/gaji/exportExcel') ?>"
                                class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-md flex items-center gap-1 text-sm">
                                <i class="ti ti-file-spreadsheet"></i> Export Excel
                            </a>
                        </div>
                        <div class="-m-1.5 overflow-x-auto">
                            <div class="p-1.5 min-w-full inline-block align-middle">

                                <div class="border overflow-hidden rounded-md">
                                    <table class="min-w-full divide-y divide-border">

                                        <thead>
                                            <tr>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">NO</th>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">NIP</th>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">NAMA PEGAWAI</th>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">BULAN / TAHUN</th>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">TOTAL GAJI</th>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">STATUS</th>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white capitalize">AKSI</th>
                                            </tr>
                                        </thead>

                                        <tbody class="divide-y divide-border">
                                            <?php if (!empty($gaji)): ?>
                                                <?php $no = 1;
                                                foreach ($gaji as $row): ?>
                                                    <tr>
                                                        <td class="p-4 font-medium text-dark"><?= $no++ ?></td>

                                                        <td class="p-4 font-medium text-dark">
                                                            <?= esc($row['nip']) ?>
                                                        </td>

                                                        <td class="p-4 font-medium text-dark">
                                                            <?= esc($row['nama_pegawai']) ?>
                                                        </td>

                                                        <td class="p-4 font-medium text-dark">
                                                            <?= esc($row['bulan']) ?> / <?= esc($row['tahun']) ?>
                                                        </td>

                                                        <td class="p-4 font-bold text-success">
                                                            Rp <?= number_format($row['total_gaji'], 0, ',', '.') ?>
                                                        </td>

                                                        <td class="p-4 font-medium text-dark">
                                                            <span class="px-3 py-1 rounded-full text-sm
                                                                <?= $row['status_pembayaran'] == 'Lunas'
                                                                    ? 'bg-success/20 text-success'
                                                                    : 'bg-warning/20 text-warning' ?>">
                                                                <?= $row['status_pembayaran'] ?>
                                                            </span>
                                                        </td>

                                                        <td class="p-4">
                                                            <div class="flex gap-2">
                                                                <a href="<?= base_url('admin/gaji/edit/' . $row['id_gaji']) ?>"
                                                                    class="text-primary flex items-center gap-1">
                                                                    <i class="ti ti-edit"></i> Edit
                                                                </a>
                                                                <button onclick="hapusGaji('<?= $row['id_gaji'] ?>')"
                                                                    class="text-error flex items-center gap-1">
                                                                    <i class="ti ti-trash"></i> Hapus
                                                                </button>
                                                            </div>
                                                        </td>

                                                    </tr>
                                                <?php endforeach; ?>

                                            <?php else: ?>

                                                <tr>
                                                    <td colspan="7" class="p-8 text-center text-gray-500">
                                                        <div class="flex flex-col items-center">
                                                            <i class="ti ti-inbox text-4xl mb-3"></i>
                                                            <h5 class="mb-1">Tidak ada data gaji</h5>
                                                            <?php if (!empty($keyword)): ?>
                                                                <p>Pencarian: "<b><?= esc($keyword) ?></b>" tidak ditemukan.</p>
                                                            <?php else: ?>
                                                                <p>Silakan tambah data gaji baru.</p>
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

                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<script>
    function hapusGaji(id) {
        if (confirm("Yakin ingin menghapus data Gaji ini?")) {
            window.location.href = "<?= base_url('admin/gaji/delete/') ?>" + id;
        }
        document.addEventListener('DOMContentLoaded', function() {

            const fieldSelect = document.querySelector('select[name="field"]');
            const keywordInput = document.querySelector('input[name="keyword"]');

            function updateInputUI() {
                const f = fieldSelect.value;

                // default
                keywordInput.type = 'text';
                keywordInput.placeholder = 'Masukkan kata kunci...';

                switch (f) {
                    case 'nip':
                        keywordInput.placeholder = 'Masukkan NIP pegawai...';
                        break;

                    case 'nama_pegawai':
                        keywordInput.placeholder = 'Masukkan nama pegawai...';
                        break;

                    case 'bulan':
                        keywordInput.placeholder = 'Contoh: Januari, Februari...';
                        break;

                    case 'tahun':
                        keywordInput.type = 'number';
                        keywordInput.placeholder = 'Contoh: 2024';
                        break;

                    case 'jumlah_gaji':
                        keywordInput.type = 'number';
                        keywordInput.placeholder = 'Contoh: 3000000, 5000000';
                        break;

                    case 'status_gaji':
                        keywordInput.placeholder = 'Lunas / Belum Lunas';
                        break;

                    case 'tanggal_dibayar':
                        keywordInput.type = 'date';
                        keywordInput.placeholder = 'Pilih tanggal gaji';
                        break;
                }
            }

            // init & event
            updateInputUI();
            fieldSelect.addEventListener('change', updateInputUI);

        });
    }
</script>

<?php include APPPATH . 'Views/layout/footer.php'; ?>