<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Verifikasi Integritas Data (SHA-256)</h1>
</div>

<!-- Info Alert -->
<div class="alert alert-info shadow-sm mb-4" role="alert">
    <div class="d-flex align-items-start">
        <i class="fas fa-shield-alt fa-lg mr-3 mt-1"></i>
        <div>
            <strong>Sistem Simulasi Integrity Check:</strong>
            Halaman ini melakukan pengecekan integritas data secara <em>real-time</em>.
            Sistem menghitung ulang Hash (SHA-256) dari data saat ini di database dan membandingkannya dengan
            <strong>hash_code</strong> yang tersimpan saat pembuatan/pengubahan data terakhir melalui sistem.
            Jika statusnya <strong class="text-danger">Rusak</strong>, berarti data telah dimanipulasi secara
            ilegal dari luar aplikasi (misalnya langsung mengubah database via phpMyAdmin).
        </div>
    </div>
</div>

<!-- Summary Badges -->
<?php
$totalValid  = count(array_filter($results, fn($r) => $r['is_valid']));
$totalRusak  = count($results) - $totalValid;
?>
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Data Valid</div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800"><?= $totalValid ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-check-circle fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Data Rusak / Dimanipulasi</div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800"><?= $totalRusak ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-times-circle fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Data Diperiksa</div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800"><?= count($results) ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-database fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Verification Table -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-table mr-1"></i> Hasil Pengecekan Integritas
        </h6>
        <?php if ($totalRusak > 0): ?>
            <span class="badge badge-danger px-3 py-2">
                <i class="fas fa-exclamation-triangle mr-1"></i>
                <?= $totalRusak ?> data bermasalah terdeteksi!
            </span>
        <?php else: ?>
            <span class="badge badge-success px-3 py-2">
                <i class="fas fa-check-circle mr-1"></i>
                Semua data terverifikasi
            </span>
        <?php endif; ?>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered mb-0" width="100%">
                <thead class="thead-light">
                    <tr>
                        <th width="10%">Tipe Data</th>
                        <th width="20%">ID / Referensi</th>
                        <th width="25%">Hash Tersimpan (DB)</th>
                        <th width="25%">Hash Terhitung (Live)</th>
                        <th width="20%">Status Integritas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $row) : ?>
                        <tr class="<?= $row['is_valid'] ? 'table-success' : 'table-danger' ?>">
                            <td class="align-middle">
                                <span class="badge badge-<?= $row['data_type'] === 'Candidate' ? 'primary' : 'secondary' ?> px-2 py-1">
                                    <i class="fas fa-<?= $row['data_type'] === 'Candidate' ? 'user-tie' : 'vote-yea' ?> mr-1"></i>
                                    <?= esc($row['data_type']) ?>
                                </span>
                            </td>
                            <td class="align-middle small font-weight-bold">
                                <?= esc($row['name_ref']) ?>
                            </td>
                            <td class="align-middle">
                                <code class="small d-block" style="font-size:0.68rem; word-break:break-all; color:#374151;">
                                    <?= esc($row['stored_hash']) ?: '<span class="text-danger">NULL</span>' ?>
                                </code>
                            </td>
                            <td class="align-middle">
                                <code class="small d-block" style="font-size:0.68rem; word-break:break-all; color:#374151;">
                                    <?= esc($row['computed_hash']) ?>
                                </code>
                            </td>
                            <td class="align-middle text-center">
                                <?php if ($row['is_valid']) : ?>
                                    <!-- VALID: Bootstrap .bg-success / .text-success -->
                                    <span class="badge badge-success px-3 py-2 d-block text-white">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Data Valid (Terverifikasi)
                                    </span>
                                <?php else : ?>
                                    <!-- RUSAK: Bootstrap .bg-danger / .text-danger -->
                                    <span class="badge badge-danger px-3 py-2 d-block text-white">
                                        <i class="fas fa-skull-crossbones mr-1"></i>
                                        Data Rusak/Dimanipulasi
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($results)) : ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                Belum ada data (Kandidat atau Suara) untuk diverifikasi.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
