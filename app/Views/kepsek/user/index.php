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
                            <div class="lg:col-span-8 md:col-span-12 sm:col-span-12 col-span-12">
                                <form action="<?= base_url('user') ?>" method="get" class="flex flex-col sm:flex-row gap-4">
                                    <div class="flex flex-col sm:flex-row gap-4 w-full">

                                        <!-- Dropdown Pilih Field -->
                                        <div class="relative min-w-[180px]">
                                            <select name="field" class="form-select py-2.5 px-4 w-full appearance-none">
                                                <option value="nama" <?= ($field ?? 'nama') == 'nama' ? 'selected' : '' ?>>Nama</option>
                                                <option value="username" <?= ($field ?? '') == 'username' ? 'selected' : '' ?>>Username</option>
                                                <option value="email" <?= ($field ?? '') == 'email' ? 'selected' : '' ?>>Email</option>
                                            </select>
                                            <div class="absolute inset-y-0 end-0 flex items-center pointer-events-none pe-4">
                                                <i class="ti ti-chevron-down text-dark dark:text-darklink"></i>
                                            </div>
                                        </div>

                                        <!-- Input Pencarian -->
                                        <div class="relative flex-1">
                                            <input type="text"
                                                name="keyword"
                                                class="form-control pl-11 py-2.5 w-full"
                                                placeholder="Masukkan kata kunci..."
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
                                                <a href="<?= base_url('user') ?>" class="btn btn-light-secondary px-6">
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
                                    <a href="<?= base_url('kepsek/user/create') ?>" class="btn btn-primary flex gap-2 items-center">
                                        <i class="ti ti-plus text-white text-lg leading-none"></i>
                                        Tambah User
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
                                                <?= ucfirst($field) ?>
                                            </span>
                                            mengandung "
                                            <span class="font-bold text-primary"><?= esc($keyword) ?></span>"
                                        </span>
                                    </div>
                                    <span class="text-xs px-2 py-1 bg-primary/10 text-primary rounded-full">
                                        <?= count($users) ?> hasil
                                    </span>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Card Table -->
                <div class="card">
                    <div class="card-body">

                        <!-- Alert Sukses/Error -->
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="mb-4 rounded-lg border border-success/20 bg-success/10 p-4 text-success dark:border-success/30 dark:bg-success/5" role="alert">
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
                            <div class="mb-4 rounded-lg border border-error/20 bg-error/10 p-4 text-error dark:border-error/30 dark:bg-error/5" role="alert">
                                <div class="flex items-center">
                                    <i class="ti ti-alert-circle me-2 text-lg"></i>
                                    <span class="font-medium"><?= session()->getFlashdata('error') ?></span>
                                    <button type="button" class="ms-auto hover:opacity-80" onclick="this.parentElement.parentElement.remove()">
                                        <i class="ti ti-x text-lg"></i>
                                    </button>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Table Data User -->
                        <div class="-m-1.5 overflow-x-auto">
                            <div class="p-1.5 min-w-full inline-block align-middle">
                                <div class="border overflow-hidden dark:border-darkborder rounded-md">
                                    <table class="min-w-full divide-y divide-border dark:divide-darkborder">
                                        <thead>
                                            <tr>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white">NO</th>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white">NAMA</th>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white">USERNAME</th>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white">EMAIL</th>
                                                <th class="p-4 text-start text-base font-semibold text-link dark:text-white">ROLE</th>
                                                <th class="p-4 text-center text-base font-semibold text-link dark:text-white">AKSI</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-border dark:divide-darkborder">
                                            <?php if (!empty($users)): ?>
                                                <?php $no = 1;
                                                foreach ($users as $u): ?>
                                                    <tr>
                                                        <td class="p-4 font-medium text-dark"><?= $no++ ?></td>
                                                        <td class="p-4 font-medium text-dark"><?= esc($u['nama']) ?></td>
                                                        <td class="p-4 text-dark"><?= esc($u['username']) ?></td>
                                                        <td class="p-4 text-dark"><?= esc($u['email']) ?></td>
                                                        <td class="p-4 text-dark">
                                                            <span class="px-3 py-1 rounded-full <?= $u['role'] == 'admin' ? 'bg-blue-100 text-blue-600' : 'bg-yellow-100 text-yellow-600' ?>">
                                                                <?= ucfirst($u['role']) ?>
                                                            </span>

                                                        </td>
                                                        <td class="p-4 text-center">
                                                            <div class="flex gap-2 justify-center">
                                                                <a href="<?= base_url('kepsek/user/edit/' . $u['id_user']) ?>" class="inline-flex items-center gap-1 text-primary hover:text-primary/80">
                                                                    <i class="ti ti-edit"></i> Edit
                                                                </a>
                                                                <button type="button" onclick="hapusUser('<?= $u['id_user'] ?>')" class="inline-flex items-center gap-1 text-error hover:text-error/80">
                                                                    <i class="ti ti-trash"></i> Hapus
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="6" class="p-8 text-center">
                                                        <div class="flex flex-col items-center justify-center">
                                                            <div class="mb-4">
                                                                <i class="ti ti-inbox text-4xl text-gray-400 dark:text-gray-500"></i>
                                                            </div>
                                                            <h5 class="text-lg font-medium text-gray-600 dark:text-gray-400 mb-2">Tidak ada data user</h5>
                                                            <?php if (!empty($keyword)): ?>
                                                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                                                    Tidak ditemukan data dengan filter:
                                                                    <strong><?= ucfirst($field) ?></strong>
                                                                    mengandung "<strong><?= esc($keyword) ?></strong>"
                                                                </p>
                                                            <?php else: ?>
                                                                <p class="text-sm text-gray-500 dark:text-gray-400">Silakan tambah data user baru</p>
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

                        <!-- Footer Info -->
                        <?php if (!empty($users)): ?>
                            <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                                <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                        <i class="ti ti-info-circle me-1"></i>
                                        Menampilkan <?= count($users) ?> data user
                                    </div>
                                    <?php if (!empty($keyword)): ?>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            <i class="ti ti-filter me-1"></i>
                                            Filter: <?= ucfirst($field) ?> - "<?= esc($keyword) ?>"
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
            function hapusUser(id) {
                if (confirm("Yakin ingin menghapus user ini?")) {
                    window.location.href = "<?= base_url('kepsek/user/delete/') ?>" + id;
                }
            }

            document.addEventListener('DOMContentLoaded', function() {
                const urlParams = new URLSearchParams(window.location.search);
                if (urlParams.has('keyword')) {
                    document.querySelector('input[name="keyword"]').focus();
                }

                // Auto hide alert setelah 5 detik
                setTimeout(() => {
                    document.querySelectorAll('[role="alert"]').forEach(alert => {
                        alert.style.opacity = '0';
                        alert.style.transition = 'opacity 0.5s ease';
                        setTimeout(() => alert.remove(), 500);
                    });
                }, 5000);

                // Dynamic placeholder berdasarkan field
                const fieldSelect = document.querySelector('select[name="field"]');
                const keywordInput = document.querySelector('input[name="keyword"]');

                function updatePlaceholder() {
                    const field = fieldSelect.value;
                    if (field === 'nama') {
                        keywordInput.placeholder = 'Contoh: Rihan, Siti...';
                    } else if (field === 'username') {
                        keywordInput.placeholder = 'Contoh: rihan123, siti456...';
                    } else if (field === 'email') {
                        keywordInput.placeholder = 'Contoh: email@example.com';
                    }
                }

                fieldSelect.addEventListener('change', updatePlaceholder);
                updatePlaceholder();
            });
        </script>

    </div>
</div>

<?php
include APPPATH . 'Views/layout/footer.php';
?>