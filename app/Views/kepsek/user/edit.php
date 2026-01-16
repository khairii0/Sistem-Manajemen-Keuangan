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
                        <h5 class="card-title mb-6">Edit User</h5>

                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="mb-4 p-4 text-error bg-error/10 rounded border border-error/20">
                                <?= session()->getFlashdata('error') ?>
                            </div>
                        <?php endif; ?>

                        <form action="<?= base_url('kepsek/user/update/' . $user['id_user']) ?>" method="post" class="space-y-4">
                            <?= csrf_field() ?>
                            <div>
                                <label class="block mb-1 font-medium">Nama</label>
                                <input type="text" name="nama" class="form-control w-full" placeholder="Masukkan nama" value="<?= esc(old('nama', $user['nama'])) ?>" required>
                            </div>

                            <div>
                                <label class="block mb-1 font-medium">Username</label>
                                <input type="text" name="username" class="form-control w-full" placeholder="Masukkan username" value="<?= esc(old('username', $user['username'])) ?>" required>
                            </div>

                            <div>
                                <label class="block mb-1 font-medium">Email</label>
                                <input type="email" name="email" class="form-control w-full" placeholder="Masukkan email" value="<?= esc(old('email', $user['email'])) ?>" required>
                            </div>

                            <div>
                                <label class="block mb-1 font-medium">Password <small>(Kosongkan jika tidak ingin diubah)</small></label>
                                <input type="password" name="password" class="form-control w-full" placeholder="Masukkan password baru">
                            </div>

                            <div>
                                <label class="block mb-1 font-medium">Role</label>
                                <select name="role" class="form-select w-full">
                                    <option value="admin" <?= old('role', $user['role']) == 'admin' ? 'selected' : '' ?>>Admin</option>
                                    <option value="kepsek" <?= old('role', $user['role']) == 'kepsek' ? 'selected' : '' ?>>User</option>
                                </select>
                            </div>

                            <div class="text-end">
                                <a href="<?= base_url('user') ?>" class="btn btn-light-secondary px-6 me-2">Batal</a>
                                <button type="submit" class="btn btn-primary px-6">Update</button>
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
?>