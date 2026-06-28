<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><?= esc($title) ?></h1>
    <a href="<?= base_url('candidate') ?>" class="btn btn-secondary btn-sm shadow-sm">
        <i class="fas fa-arrow-left fa-sm mr-1"></i> Kembali ke Daftar
    </a>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-<?= isset($candidate) ? 'edit' : 'plus-circle' ?> mr-1"></i>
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

                <?php $isEdit = isset($candidate); ?>
                <form action="<?= base_url($isEdit ? 'candidate/update/' . $candidate['id'] : 'candidate/store') ?>"
                      method="post" enctype="multipart/form-data">

                    <div class="form-group">
                        <label for="name" class="font-weight-bold small text-gray-600">Nama Kandidat <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control"
                               value="<?= old('name', $isEdit ? $candidate['name'] : '') ?>" required autofocus
                               placeholder="Masukkan nama lengkap kandidat">
                    </div>

                    <div class="form-group">
                        <label for="vision" class="font-weight-bold small text-gray-600">Visi <span class="text-danger">*</span></label>
                        <textarea name="vision" id="vision" class="form-control" rows="3" required
                                  placeholder="Tuliskan visi kandidat..."><?= old('vision', $isEdit ? $candidate['vision'] : '') ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="mission" class="font-weight-bold small text-gray-600">Misi <span class="text-danger">*</span></label>
                        <textarea name="mission" id="mission" class="form-control" rows="5" required
                                  placeholder="Tuliskan misi kandidat..."><?= old('mission', $isEdit ? $candidate['mission'] : '') ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="photo" class="font-weight-bold small text-gray-600">
                            Foto Kandidat <?= $isEdit ? '<span class="text-muted font-weight-normal">(Kosongkan jika tidak ingin mengganti)</span>' : '' ?>
                        </label>
                        <?php if ($isEdit && !empty($candidate['photo'])): ?>
                            <div class="mb-2 d-flex align-items-center">
                                <img src="<?= base_url('uploads/candidates/' . $candidate['photo']) ?>"
                                     alt="Foto saat ini" class="img-profile rounded-circle mr-3"
                                     style="width:70px;height:70px;object-fit:cover;border:3px solid #4e73df;">
                                <small class="text-muted">Foto saat ini</small>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="photo" id="photo" class="form-control-file" accept="image/*">
                        <small class="form-text text-muted">Format: JPG/PNG/GIF. Maks. 2MB.</small>
                    </div>

                    <hr>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-<?= $isEdit ? 'save' : 'plus' ?> mr-1"></i>
                        <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Data' ?>
                    </button>
                    <a href="<?= base_url('candidate') ?>" class="btn btn-light ml-2">Batal</a>
                </form>

            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
