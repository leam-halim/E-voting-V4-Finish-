<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Manajemen Kandidat</h1>
    <a href="<?= base_url('candidate/create') ?>" class="btn btn-primary btn-sm shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50 mr-1"></i> Tambah Kandidat
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-users mr-1"></i> Daftar Kandidat Pemilihan
        </h6>
    </div>
    <div class="card-body">

        <!-- Search Form -->
        <form action="" method="get" class="mb-3">
            <div class="input-group" style="max-width: 450px;">
                <input type="text" name="keyword" class="form-control form-control-sm bg-light border-1"
                       placeholder="Cari nama kandidat..." value="<?= esc($keyword ?? '') ?>">
                <div class="input-group-append">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-search fa-sm mr-1"></i> Cari
                    </button>
                    <?php if (!empty($keyword)) : ?>
                        <a href="<?= base_url('candidate') ?>" class="btn btn-secondary btn-sm">Reset</a>
                    <?php endif; ?>
                </div>
            </div>
        </form>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTableCandidates" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="8%">Foto</th>
                        <th width="18%">Nama Kandidat</th>
                        <th width="28%">Visi</th>
                        <th width="27%">Misi</th>
                        <th width="14%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1 + (5 * ($pager->getCurrentPage('candidates') - 1)); ?>
                    <?php foreach ($candidates as $c) : ?>
                        <tr>
                            <td class="align-middle text-center"><?= $i++ ?></td>
                            <td class="align-middle text-center">
                                <?php if (!empty($c['photo'])): ?>
                                    <img src="<?= base_url('uploads/candidates/' . $c['photo']) ?>"
                                         alt="Foto" class="img-profile rounded-circle" style="width:50px;height:50px;object-fit:cover;">
                                <?php else: ?>
                                    <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center mx-auto text-white"
                                         style="width:50px;height:50px;font-size:1.3rem;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="align-middle"><strong><?= esc($c['name']) ?></strong></td>
                            <td class="align-middle" style="font-size:0.88rem;"><?= esc($c['vision']) ?></td>
                            <td class="align-middle" style="font-size:0.88rem;"><?= esc($c['mission']) ?></td>
                            <td class="align-middle">
                                <a href="<?= base_url('candidate/edit/' . $c['id']) ?>"
                                   class="btn btn-warning btn-sm mb-1">
                                    <i class="fas fa-edit fa-sm mr-1"></i>Edit
                                </a>
                                <a href="<?= base_url('candidate/delete/' . $c['id']) ?>"
                                   class="btn btn-danger btn-sm mb-1"
                                   onclick="return confirm('Yakin ingin menghapus data ini?');">
                                    <i class="fas fa-trash fa-sm mr-1"></i>Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($candidates)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                <?= !empty($keyword) ? 'Tidak ada kandidat yang cocok dengan pencarian "' . esc($keyword) . '".' : 'Belum ada data kandidat yang terdaftar.' ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center mt-3">
            <small class="text-muted">
                Halaman <?= $pager->getCurrentPage('candidates') ?> dari <?= $pager->getPageCount('candidates') ?>
            </small>
            <?= $pager->links('candidates', 'bootstrap_pagination') ?>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
