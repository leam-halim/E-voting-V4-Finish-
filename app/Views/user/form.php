<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><?= esc($title) ?></h1>
    <a href="<?= base_url('user') ?>" class="btn btn-secondary btn-sm shadow-sm">
        <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali ke Daftar
    </a>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-<?= isset($user) ? 'user-edit' : 'user-plus' ?> mr-1"></i>
                    <?= esc($title) ?>
                </h6>
            </div>
            <div class="card-body">

                <?php if (isset($validation) && $validation->getErrors()) : ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <?= $validation->listErrors() ?>
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                <?php endif; ?>

                <?php $isEdit = isset($user); ?>
                <form action="<?= base_url($isEdit ? 'user/update/' . $user['id'] : 'user/store') ?>" method="post">

                    <div class="form-group">
                        <label for="username" class="font-weight-bold small text-gray-600">Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" id="username" class="form-control"
                               value="<?= old('username', $isEdit ? $user['username'] : '') ?>"
                               required autofocus autocomplete="off" placeholder="Masukkan username (min. 3 karakter)">
                    </div>

                    <div class="form-group">
                        <label for="password" class="font-weight-bold small text-gray-600">
                            Password
                            <?php if ($isEdit): ?>
                                <small class="text-muted font-weight-normal">(Kosongkan jika tidak ingin mengganti)</small>
                            <?php else: ?>
                                <span class="text-danger">*</span>
                            <?php endif; ?>
                        </label>
                        <input type="password" name="password" id="password" class="form-control"
                               <?= $isEdit ? '' : 'required' ?> autocomplete="new-password"
                               placeholder="<?= $isEdit ? 'Kosongkan jika tidak ingin mengubah' : 'Minimal 6 karakter' ?>">
                    </div>

                    <div class="form-group">
                        <label for="role" class="font-weight-bold small text-gray-600">Role <span class="text-danger">*</span></label>
                        <select name="role" id="role" class="form-control" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="admin" <?= old('role', $isEdit ? $user['role'] : '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                            <option value="user"  <?= old('role', $isEdit ? $user['role'] : '') === 'user'  ? 'selected' : '' ?>>User (Pemilih)</option>
                        </select>
                    </div>

                    <hr>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-<?= $isEdit ? 'save' : 'user-plus' ?> mr-1"></i>
                        <?= $isEdit ? 'Simpan Perubahan' : 'Tambah User' ?>
                    </button>
                    <a href="<?= base_url('user') ?>" class="btn btn-light ml-2">Batal</a>
                </form>

            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
