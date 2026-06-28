<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">E-Voting Kandidat</h1>
</div>

<?php if ($hasVoted && $myCandidate) : ?>

    <!-- ===== ALREADY VOTED — Confirmation Card ===== -->
    <div class="card border-0 shadow mb-4" style="background: linear-gradient(135deg, #4e73df 0%, #6f42c1 100%); color: white;">
        <div class="card-body p-4">
            <div class="d-flex align-items-center mb-3">
                <i class="fas fa-check-circle fa-2x mr-3" style="color:rgba(255,255,255,0.9);"></i>
                <h4 class="mb-0 text-white font-weight-bold">Suara Anda Telah Direkam</h4>
            </div>

            <div class="d-flex flex-wrap align-items-center p-3 rounded" style="background: rgba(255,255,255,0.15); gap:20px;">
                <!-- Foto -->
                <div class="flex-shrink-0">
                    <?php if (!empty($myCandidate['photo'])): ?>
                        <img src="<?= base_url('uploads/candidates/' . $myCandidate['photo']) ?>"
                             alt="<?= esc($myCandidate['name']) ?>"
                             class="rounded-circle" style="width:90px;height:90px;object-fit:cover;border:4px solid rgba(255,255,255,0.8);">
                    <?php else: ?>
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width:90px;height:90px;background:rgba(255,255,255,0.2);border:4px solid rgba(255,255,255,0.5);font-size:2.5rem;">
                            <i class="fas fa-user"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <!-- Info Pilihan -->
                <div class="flex-grow-1">
                    <div class="small mb-1" style="opacity:0.8;">Kandidat Pilihan Anda</div>
                    <h4 class="text-white font-weight-bold mb-1"><?= esc($myCandidate['name']) ?></h4>
                    <p class="mb-0 small" style="opacity:0.85;"><?= esc($myCandidate['vision']) ?></p>
                </div>
                <!-- Hash Info -->
                <div class="flex-shrink-0" style="min-width:220px;">
                    <div class="small mb-1" style="opacity:0.7;">Waktu Voting</div>
                    <div class="font-weight-bold mb-2"><?= date('d M Y, H:i', strtotime($myVote['created_at'])) ?></div>
                    <div class="small mb-1" style="opacity:0.7;">Bukti Hash (SHA-256)</div>
                    <code class="d-block small" style="font-size:0.65rem;opacity:0.9;word-break:break-all;background:rgba(0,0,0,0.2);padding:6px 8px;border-radius:4px;">
                        <?= esc($myVote['hash_code']) ?>
                    </code>
                </div>
            </div>

            <div class="mt-3 small d-flex align-items-center" style="opacity:0.85;">
                <i class="fas fa-lock mr-2"></i>
                <span>Suara Anda telah diamankan secara kriptografi dan tidak dapat diubah.
                    Untuk memverifikasi keaslian data, cek halaman
                    <a href="<?= base_url('verify') ?>" class="text-white font-weight-bold">Verify Data</a>.
                </span>
            </div>
        </div>
    </div>

    <!-- Semua Kandidat (readonly) -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-users mr-1"></i> Semua Kandidat Pemilihan
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <?php foreach ($candidates as $c) : $isPilihan = ($c['id'] == $myCandidate['id']); ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card h-100 text-center <?= $isPilihan ? 'border-primary' : '' ?>"
                             style="opacity: <?= $isPilihan ? '1' : '0.65' ?>; transition: opacity 0.2s; position:relative;">
                            <?php if ($isPilihan): ?>
                                <div class="ribbon-top-right">
                                    <div class="bg-primary text-white small font-weight-bold py-1 px-2 text-center"
                                         style="position:absolute;top:10px;right:10px;border-radius:50rem;">
                                        <i class="fas fa-check-circle mr-1"></i> Pilihan Anda
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div class="card-body">
                                <div class="d-flex justify-content-center mb-3">
                                    <?php if (!empty($c['photo'])): ?>
                                        <img src="<?= base_url('uploads/candidates/' . $c['photo']) ?>"
                                             alt="Foto" class="rounded-circle img-fluid"
                                             style="width:80px;height:80px;object-fit:cover;border:3px solid <?= $isPilihan ? '#4e73df' : '#dee2e6' ?>;">
                                    <?php else: ?>
                                        <div class="rounded-circle d-flex align-items-center justify-content-center bg-secondary text-white"
                                             style="width:80px;height:80px;font-size:2rem;">
                                            <i class="fas fa-user"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <h5 class="font-weight-bold text-primary"><?= esc($c['name']) ?></h5>
                                <p class="small text-muted"><?= esc($c['vision']) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

<?php else : ?>

    <!-- ===== SCHEDULE CHECK ===== -->
    <?php if ($voting_status === 'pending') : ?>

        <div class="card shadow mb-4">
            <div class="card-body text-center py-5">
                <div style="font-size:4rem; margin-bottom:15px;">📅</div>
                <h4 class="font-weight-bold text-warning">Pemilihan Belum Dimulai</h4>
                <p class="text-muted mt-2" style="max-width:500px; margin:0 auto; line-height:1.7;">
                    Masa pemungutan suara (voting) belum dibuka. Silakan kembali setelah jadwal dimulai pada:<br>
                    <strong class="text-gray-800 d-inline-block mt-2" style="font-size:1.05rem;">
                        <?= !empty($voting_start) ? date('d F Y, H:i', strtotime($voting_start)) . ' WIB' : 'Jadwal belum ditentukan' ?>
                    </strong>
                </p>
                <div class="badge badge-warning px-3 py-2 mt-3" style="font-size:0.85rem;">
                    <i class="fas fa-hourglass-half mr-1"></i> Hitung Mundur Menuju Pemilihan Aktif
                </div>
            </div>
        </div>

    <?php elseif ($voting_status === 'ended') : ?>

        <div class="card shadow mb-4">
            <div class="card-body text-center py-5">
                <div style="font-size:4rem; margin-bottom:15px;">🔒</div>
                <h4 class="font-weight-bold text-danger">Pemilihan Telah Ditutup</h4>
                <p class="text-muted mt-2" style="max-width:500px; margin:0 auto; line-height:1.7;">
                    Masa pemungutan suara e-voting telah berakhir pada:<br>
                    <strong class="text-gray-800 d-inline-block mt-2" style="font-size:1.05rem;">
                        <?= !empty($voting_end) ? date('d F Y, H:i', strtotime($voting_end)) . ' WIB' : 'Jadwal berakhir' ?>
                    </strong>
                </p>
                <div class="badge badge-danger px-3 py-2 mt-3" style="font-size:0.85rem;">
                    <i class="fas fa-check-circle mr-1"></i> Terima kasih atas partisipasi Anda
                </div>
            </div>
        </div>

    <?php else: ?>

        <!-- ===== ACTIVE VOTING — Cast Vote ===== -->
        <div class="alert alert-info shadow-sm mb-4" role="alert">
            <i class="fas fa-info-circle mr-2"></i>
            <strong>Informasi Penting:</strong> Silakan pilih salah satu kandidat di bawah ini.
            Keputusan Anda bersifat <strong>final</strong> dan akan diamankan menggunakan enkripsi <strong>SHA-256</strong>.
            Satu akun hanya dapat memberikan suara <strong>satu kali</strong>.
        </div>

        <?php if (!empty($candidates)) : ?>
        <div class="row justify-content-center">
            <?php foreach ($candidates as $c) : ?>
                <div class="col-lg-5 col-md-6 mb-5">
                    <div class="card h-100 shadow-lg border-0" style="border-radius: 1rem; overflow: hidden; transition: all 0.3s ease;"
                         onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 15px 30px rgba(78, 115, 223, 0.15)';"
                         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 1rem 3rem rgba(0,0,0,.175)';">
                        
                        <!-- Header Background Curve -->
                        <div class="bg-gradient-primary text-center position-relative" style="padding-top: 2.5rem; padding-bottom: 4rem; border-bottom-left-radius: 50%; border-bottom-right-radius: 50%; margin-bottom: -50px;">
                        </div>
                        
                        <!-- Candidate Photo -->
                        <div class="d-flex justify-content-center position-relative" style="z-index: 2;">
                            <?php if (!empty($c['photo'])): ?>
                                <img src="<?= base_url('uploads/candidates/' . $c['photo']) ?>"
                                     alt="Foto <?= esc($c['name']) ?>"
                                     class="rounded-circle shadow bg-white" style="width:140px;height:140px;object-fit:cover;border:6px solid #fff; margin-top: -70px;">
                            <?php else: ?>
                                <div class="rounded-circle shadow d-flex align-items-center justify-content-center bg-secondary text-white"
                                     style="width:140px;height:140px;font-size:3.5rem;border:6px solid #fff; margin-top: -70px;">
                                    <i class="fas fa-user"></i>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body d-flex flex-column pt-4 px-4 pb-4">
                            <h3 class="font-weight-bold text-center text-gray-900 mb-4 pb-2 border-bottom"><?= esc($c['name']) ?></h3>

                            <div class="flex-grow-1 mb-4">
                                <div class="mb-4">
                                    <h6 class="font-weight-bold text-primary text-uppercase mb-2"><i class="fas fa-lightbulb mr-2 text-warning"></i>Visi</h6>
                                    <div class="p-3 bg-light rounded text-gray-800" style="line-height:1.7; font-size:0.95rem;">
                                        <?= nl2br(esc($c['vision'])) ?>
                                    </div>
                                </div>
                                
                                <div>
                                    <h6 class="font-weight-bold text-primary text-uppercase mb-2"><i class="fas fa-bullseye mr-2 text-danger"></i>Misi</h6>
                                    <div class="p-3 bg-light rounded text-gray-800" style="line-height:1.7; font-size:0.95rem; white-space:pre-wrap;"><?= esc($c['mission']) ?></div>
                                </div>
                            </div>

                            <form action="<?= base_url('vote/store') ?>" method="post" class="mt-auto">
                                <input type="hidden" name="candidate_id" value="<?= $c['id'] ?>">
                                <button type="submit" class="btn btn-primary btn-block btn-lg shadow-sm"
                                        style="border-radius: 50rem; font-weight: 700; letter-spacing: 0.5px; padding: 0.75rem 1rem;"
                                        onclick="return confirm('Apakah Anda yakin memilih <?= esc($c['name']) ?>?\n\nPilihan ini bersifat final dan diamankan dengan SHA-256.');">
                                    <i class="fas fa-vote-yea mr-2"></i> Coblos / Pilih Kandidat
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
            <div class="card shadow mb-4">
                <div class="card-body text-center py-5">
                    <div style="font-size:3rem;">🗳️</div>
                    <h5 class="text-muted mt-3">Belum ada kandidat yang terdaftar saat ini.</h5>
                </div>
            </div>
        <?php endif; ?>

    <?php endif; ?>

<?php endif; ?>

<?= $this->endSection() ?>