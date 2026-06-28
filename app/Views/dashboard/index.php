<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4 no-print">
    <h1 class="h3 mb-0 text-gray-800">Dashboard Utama</h1>
    <?php if (session()->get('role') === 'admin') : ?>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-sm btn-warning shadow-sm mr-2">
                <i class="fas fa-print fa-sm text-white-50 mr-1"></i> Cetak / PDF
            </button>
            <a href="<?= base_url('dashboard/report') ?>" class="btn btn-sm btn-success shadow-sm">
                <i class="fas fa-download fa-sm text-white-50 mr-1"></i> Unduh Excel (CSV)
            </a>
        </div>
    <?php endif; ?>
</div>

<!-- Printable Header (hidden on screen) -->
<div class="print-only text-center mb-4">
    <h2>LAPORAN AKHIR HASIL PEROLEHAN SUARA E-VOTING</h2>
    <p>Tanggal Cetak: <?= date('d F Y, H:i') ?></p>
    <hr>
</div>

<!-- Status Pemilihan Banner -->
<div class="alert alert-<?= $voting_status === 'active' ? 'success' : ($voting_status === 'pending' ? 'warning' : 'danger') ?> d-flex align-items-center justify-content-between shadow-sm mb-4 no-print" role="alert">
    <div>
        <strong>
            <?php if ($voting_status === 'active'): ?>
                <i class="fas fa-bolt mr-1"></i> Pemilihan Sedang Berlangsung (Aktif)
            <?php elseif ($voting_status === 'pending'): ?>
                <i class="fas fa-hourglass-half mr-1"></i> Pemilihan Belum Dimulai (Terjadwal)
            <?php else: ?>
                <i class="fas fa-lock mr-1"></i> Pemilihan Telah Berakhir
            <?php endif; ?>
        </strong>
        <div class="small mt-1">
            Jadwal: <strong><?= !empty($voting_start) ? date('d M Y, H:i', strtotime($voting_start)) : '—' ?></strong>
            s.d <strong><?= !empty($voting_end) ? date('d M Y, H:i', strtotime($voting_end)) : '—' ?></strong>
        </div>
    </div>
    <span style="font-size:2rem; opacity:0.75;">
        <?= $voting_status === 'active' ? '🗳️' : ($voting_status === 'pending' ? '📅' : '🔒') ?>
    </span>
</div>

<!-- Stat Cards Row -->
<div class="row mb-4">

    <!-- Total DPT Card -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Pemilih Tetap (DPT)</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_users ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Kandidat Card -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Kandidat / Paslon</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_candidates ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-tie fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Suara Card -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Suara Masuk</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_votes ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-vote-yea fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Admin Settings + SHA-256 Info Row -->
<div class="row mb-4 no-print">

    <?php if (session()->get('role') === 'admin') : ?>
    <!-- Admin Settings Panel -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-cog mr-1"></i> Atur Jadwal &amp; Privasi Pemilihan
                </h6>
            </div>
            <div class="card-body">
                <form action="<?= base_url('dashboard/settings') ?>" method="post">
                    <div class="form-group">
                        <label class="font-weight-bold small text-gray-600">Waktu Mulai Pemilihan</label>
                        <input type="datetime-local" name="voting_start" class="form-control"
                               value="<?= !empty($voting_start) ? date('Y-m-d\TH:i', strtotime($voting_start)) : '' ?>">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold small text-gray-600">Waktu Selesai Pemilihan</label>
                        <input type="datetime-local" name="voting_end" class="form-control"
                               value="<?= !empty($voting_end) ? date('Y-m-d\TH:i', strtotime($voting_end)) : '' ?>">
                    </div>
                    <div class="form-group form-check">
                        <input type="checkbox" class="form-check-input" name="show_results" id="show_results" value="1"
                               <?= $show_results === '1' ? 'checked' : '' ?>>
                        <label class="form-check-label font-weight-bold" for="show_results">
                            Publikasikan Hasil Pemilihan Real-time
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-save mr-1"></i> Simpan Pengaturan
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- SHA-256 Info Card -->
    <div class="<?= session()->get('role') === 'admin' ? 'col-lg-6' : 'col-lg-12' ?> mb-4">
        <div class="card border-left-warning shadow h-100">
            <div class="card-body d-flex flex-column justify-content-center">
                <div class="text-center mb-3" style="font-size:3rem;">🔐</div>
                <h5 class="font-weight-bold text-primary text-center">Digital Trust Sovereignty</h5>
                <p class="text-gray-600 text-center" style="font-size:0.92rem; line-height:1.6;">
                    Sistem e-voting menggunakan integritas hashing <strong>SHA-256</strong>.
                    Setiap suara dikunci bersama stempel waktu dan ID unik.
                    Manipulasi langsung pada database akan <strong>merusak hash</strong> dan langsung terdeteksi.
                </p>
                <div class="text-center">
                    <a href="<?= base_url('verify') ?>" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-shield-alt mr-1"></i> Periksa Validitas Data &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- RESULTS SECTION -->
<?php if ($hide_results) : ?>
    <!-- Locked/Hidden Results for Users -->
    <div class="card shadow text-center mb-4">
        <div class="card-body py-5">
            <div style="font-size:4rem; animation: pulse 2s infinite;">🔒</div>
            <h4 class="font-weight-bold text-primary mt-3">Hasil Suara Sementara Dirahasiakan</h4>
            <p class="text-gray-600 mt-2" style="max-width:550px; margin:0 auto; line-height:1.7;">
                Untuk menjaga netralitas dan asas kerahasiaan, perolehan suara saat ini disembunyikan oleh sistem.
                Hasil akhir akan ditampilkan otomatis setelah pemilihan berakhir pada:<br>
                <strong class="text-gray-800 d-inline-block mt-2" style="font-size:1.05rem;">
                    <?= !empty($voting_end) ? date('d F Y, H:i', strtotime($voting_end)) . ' WIB' : 'Waktu yang ditentukan Admin' ?>
                </strong>
            </p>
            <div class="badge badge-pill badge-primary px-3 py-2 mt-3" style="font-size:0.85rem;">
                <i class="fas fa-lock mr-1"></i> Hak suara Anda tetap aman &amp; terenkripsi SHA-256
            </div>
        </div>
    </div>

<?php else: ?>

    <?php if (!empty($vote_results)) : ?>

    <!-- Chart Row (no-print) -->
    <div class="row mb-4 no-print">
        <!-- Bar Chart -->
        <div class="col-xl-8 col-lg-7 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-bar mr-1"></i> Diagram Batang — Perolehan Suara
                    </h6>
                </div>
                <div class="card-body">
                    <div class="chart-bar" style="position:relative; height:280px;">
                        <canvas id="barChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <!-- Pie Chart -->
        <div class="col-xl-4 col-lg-5 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-pie mr-1"></i> Persentase Suara
                    </h6>
                </div>
                <div class="card-body d-flex flex-column align-items-center">
                    <div class="chart-pie" style="position:relative; height:280px; width:100%;">
                        <canvas id="pieChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Results Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-table mr-1"></i> Rekap Perolehan Suara
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%">
                    <thead class="thead-light">
                        <tr>
                            <th width="8%">Peringkat</th>
                            <th>Nama Kandidat / Paslon</th>
                            <th width="18%">Jumlah Suara</th>
                            <th width="35%">Persentase</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $rank = 1; foreach ($vote_results as $r) : ?>
                            <tr>
                                <td><strong>#<?= $rank++ ?></strong></td>
                                <td><strong class="text-primary"><?= esc($r['name']) ?></strong></td>
                                <td><span class="font-weight-bold text-primary"><?= $r['total'] ?> suara</span></td>
                                <td>
                                    <?php $pct = $total_votes > 0 ? round(($r['total'] / $total_votes) * 100, 1) : 0; ?>
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 mr-2" style="height:10px;">
                                            <div class="progress-bar bg-primary" role="progressbar"
                                                 style="width: <?= $pct ?>%;"
                                                 aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100">
                                            </div>
                                        </div>
                                        <span class="font-weight-bold"><?= $pct ?>%</span>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php else : ?>
    <div class="card shadow mb-4">
        <div class="card-body text-center py-5">
            <div style="font-size:3rem;">🗳️</div>
            <h5 class="text-muted mt-3">Belum Ada Suara yang Masuk</h5>
            <p class="text-muted">Hasil pemungutan suara akan muncul di sini setelah pemilih memberikan suara.</p>
        </div>
    </div>
    <?php endif; ?>

<?php endif; ?>

<style>
    @keyframes pulse {
        0%   { transform: scale(1); }
        50%  { transform: scale(1.08); }
        100% { transform: scale(1); }
    }
    @media print {
        .no-print, #accordionSidebar, #topbar, footer.sticky-footer { display: none !important; }
        #content-wrapper { margin-left: 0 !important; }
        .card { box-shadow: none !important; border: 1px solid #ccc !important; }
        .print-only { display: block !important; }
        table th, table td { border: 1px solid #ddd !important; }
    }
</style>

<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<?php if (!$hide_results && !empty($vote_results)) : ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    const labels  = <?= json_encode(array_column($vote_results, 'name')) ?>;
    const totals  = <?= json_encode(array_map('intval', array_column($vote_results, 'total'))) ?>;
    const palette = ['#4e73df','#1cc88a','#36b9cc','#e74a3b','#f6c23e','#858796','#6f42c1','#fd7e14'];
    const bgColors = labels.map((_, i) => palette[i % palette.length]);

    // Bar Chart
    new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'Jumlah Suara',
                data: totals,
                backgroundColor: bgColors.map(c => c + 'aa'),
                borderColor: bgColors,
                borderWidth: 2,
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: ctx => ` ${ctx.parsed.y} suara` } }
            },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 } }
            }
        }
    });

    // Pie/Doughnut Chart
    new Chart(document.getElementById('pieChart'), {
        type: 'doughnut',
        data: {
            labels,
            datasets: [{
                data: totals,
                backgroundColor: bgColors,
                borderColor: '#ffffff',
                borderWidth: 3,
                hoverOffset: 8,
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false, cutout: '55%',
            plugins: {
                legend: { position: 'bottom', labels: { padding: 16, font: { size: 13 } } },
                tooltip: {
                    callbacks: {
                        label: ctx => {
                            const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                            const pct   = ((ctx.parsed / total) * 100).toFixed(1);
                            return ` ${ctx.label}: ${ctx.parsed} suara (${pct}%)`;
                        }
                    }
                }
            }
        }
    });
</script>
<?php endif; ?>
<?= $this->endSection() ?>