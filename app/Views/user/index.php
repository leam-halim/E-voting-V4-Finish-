<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Manajemen User (DPT)</h1>
    <a href="<?= base_url('user/create') ?>" class="btn btn-primary btn-sm shadow-sm">
        <i class="fas fa-user-plus fa-sm text-white-50 mr-1"></i> Tambah User / DPT
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between flex-wrap">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-user-cog mr-1"></i> Daftar Pengguna Terdaftar
        </h6>
        <small class="text-muted">Total ditampilkan: <strong><?= count($users) ?></strong> user</small>
    </div>
    <div class="card-body">

        <!-- Search Form -->
        <form action="" method="get" class="mb-3">
            <div class="input-group" style="max-width: 450px;">
                <input type="text" name="keyword" class="form-control form-control-sm bg-light border-1"
                       placeholder="Cari username..." value="<?= esc($keyword ?? '') ?>">
                <div class="input-group-append">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-search fa-sm mr-1"></i> Cari
                    </button>
                    <?php if (!empty($keyword)) : ?>
                        <a href="<?= base_url('user') ?>" class="btn btn-secondary btn-sm">Reset</a>
                    <?php endif; ?>
                </div>
            </div>
        </form>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTableUsers" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Username</th>
                        <th width="12%">Role</th>
                        <th width="18%">Status Akun</th>
                        <th width="20%">Token Aktivasi</th>
                        <th width="22%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1 + (10 * ($pager->getCurrentPage('users') - 1)); ?>
                    <?php foreach ($users as $u) : ?>
                        <tr>
                            <td class="align-middle text-center"><?= $i++ ?></td>
                            <td class="align-middle">
                                <strong><?= esc($u['username']) ?></strong>
                                <?php if ($u['id'] == session()->get('id')): ?>
                                    <span class="badge badge-info ml-1">Anda</span>
                                <?php endif; ?>
                            </td>
                            <td class="align-middle">
                                <span class="badge badge-<?= $u['role'] === 'admin' ? 'danger' : 'success' ?> px-2 py-1">
                                    <?= ucfirst($u['role']) ?>
                                </span>
                            </td>
                            <td class="align-middle">
                                <?php if ($u['role'] === 'admin'): ?>
                                    <span class="badge badge-success px-2 py-1">
                                        <i class="fas fa-check mr-1"></i> Aktif (Sistem)
                                    </span>
                                <?php else: ?>
                                    <?php if (isset($u['is_verified']) && $u['is_verified'] == 1): ?>
                                        <span class="badge badge-success px-2 py-1">
                                            <i class="fas fa-check mr-1"></i> Aktif / Terverifikasi
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-danger px-2 py-1">
                                            <i class="fas fa-times mr-1"></i> Belum Aktif
                                        </span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <td class="align-middle">
                                <?php if ($u['role'] === 'user'): ?>
                                    <?php if (!empty($u['token'])): ?>
                                        <div class="d-flex align-items-center">
                                            <code class="bg-light px-2 py-1 rounded font-weight-bold text-primary mr-2" style="font-size:0.85rem;">
                                                <?= esc($u['token']) ?>
                                            </code>
                                            <a href="<?= base_url('user/token/' . $u['id']) ?>"
                                               class="btn btn-warning btn-sm"
                                               onclick="return confirm('Regenerasi token akan menonaktifkan akun sampai diaktivasi ulang. Lanjutkan?');"
                                               title="Regenerasi Token PIN">
                                                <i class="fas fa-sync-alt fa-xs"></i>
                                            </a>
                                        </div>
                                    <?php else: ?>
                                        <a href="<?= base_url('user/token/' . $u['id']) ?>" class="btn btn-primary btn-sm">
                                            <i class="fas fa-key fa-sm mr-1"></i> Generate Token
                                        </a>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="align-middle">
                                <div class="d-flex flex-wrap gap-1" style="gap:4px;">
                                    <a href="<?= base_url('user/edit/' . $u['id']) ?>" class="btn btn-warning btn-sm mr-1 mb-1">
                                        <i class="fas fa-edit fa-sm"></i> Edit
                                    </a>

                                    <?php if ($u['role'] === 'user' && isset($u['is_verified']) && $u['is_verified'] == 0): ?>
                                        <a href="<?= base_url('user/verify/' . $u['id']) ?>"
                                           class="btn btn-success btn-sm mr-1 mb-1"
                                           onclick="return confirm('Verifikasi manual akun <?= esc($u['username']) ?> tanpa token?');">
                                            <i class="fas fa-check-circle fa-sm"></i> Verifikasi
                                        </a>
                                    <?php endif; ?>

                                    <?php if ($u['id'] != session()->get('id')): ?>
                                        <a href="<?= base_url('user/delete/' . $u['id']) ?>"
                                           class="btn btn-danger btn-sm mb-1"
                                           onclick="return confirm('Yakin ingin menghapus user ini?');">
                                            <i class="fas fa-trash fa-sm"></i> Hapus
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                <?= !empty($keyword) ? 'Tidak ada user yang cocok dengan pencarian "' . esc($keyword) . '".' : 'Belum ada user terdaftar.' ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center mt-3">
            <small class="text-muted">
                Halaman <?= $pager->getCurrentPage('users') ?> dari <?= $pager->getPageCount('users') ?>
            </small>
            <?= $pager->links('users', 'bootstrap_pagination') ?>
        </div>

    </div>
</div>

<?= $this->endSection() ?>