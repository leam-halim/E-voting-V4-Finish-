<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Aktivasi Akun &mdash; E-Voting Trust</title>

    <!-- Custom fonts -->
    <link href="<?= base_url('sb-admin/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@200;300;400;600;700;800&display=swap" rel="stylesheet">

    <!-- SB Admin 2 Core CSS -->
    <link href="<?= base_url('sb-admin/css/sb-admin-2.min.css') ?>" rel="stylesheet">

    <style>
        body { font-family: 'Nunito', sans-serif; }
        .bg-gradient-success { background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%) !important; }
    </style>
</head>

<body class="bg-gradient-success">

<div class="container">

    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">

            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">
                    <div class="row">

                        <!-- Left Branding Panel -->
                        <div class="col-lg-6 d-none d-lg-block bg-gradient-success text-white text-center p-5"
                             style="min-height:500px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                            <div class="d-flex flex-column align-items-center justify-content-center h-100">
                                <div style="font-size:5rem; margin-bottom:20px;">🔑</div>
                                <h2 class="text-white font-weight-bold mb-3">Aktivasi Akun</h2>
                                <p class="text-white-50 mb-4" style="max-width:280px; line-height:1.7;">
                                    Masukkan token PIN aktivasi yang diberikan oleh Admin untuk mengaktifkan
                                    akun pemilih Anda.
                                </p>
                                <div class="badge badge-light px-3 py-2" style="font-size:0.82rem;">
                                    <i class="fas fa-shield-alt mr-1"></i> E-Voting Trust System
                                </div>
                            </div>
                        </div>

                        <!-- Right Activation Form -->
                        <div class="col-lg-6">
                            <div class="p-5">
                                <div class="text-center mb-4">
                                    <h1 class="h4 text-gray-900 font-weight-bold">Aktivasi Akun Pemilih</h1>
                                    <p class="text-muted small">Masukkan token PIN yang diperoleh dari Administrator</p>
                                </div>

                                <!-- Flash Messages -->
                                <?php if (session()->getFlashdata('msg')) : ?>
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <i class="fas fa-exclamation-triangle mr-2"></i>
                                        <?= session()->getFlashdata('msg') ?>
                                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                                    </div>
                                <?php endif; ?>

                                <?php if (session()->getFlashdata('pesan')) : ?>
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        <i class="fas fa-check-circle mr-2"></i>
                                        <?= session()->getFlashdata('pesan') ?>
                                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                                    </div>
                                <?php endif; ?>

                                <form action="<?= base_url('auth/activate') ?>" method="post">

                                    <!-- Username field (if not logged in) -->
                                    <?php if (!session()->get('isLoggedIn')) : ?>
                                        <div class="form-group">
                                            <label for="username" class="small font-weight-bold text-gray-600">Username</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                </div>
                                                <input type="text" name="username" id="username"
                                                       class="form-control form-control-user"
                                                       placeholder="Masukkan username Anda"
                                                       required autofocus autocomplete="off">
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="alert alert-secondary py-2 px-3 mb-3 d-flex align-items-center">
                                            <i class="fas fa-user-circle fa-lg mr-2 text-primary"></i>
                                            <div>
                                                <small class="text-muted d-block">Username Terhubung</small>
                                                <strong><?= esc(session()->get('username')) ?></strong>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Token PIN -->
                                    <div class="form-group">
                                        <label for="token" class="small font-weight-bold text-gray-600">Token / PIN Aktivasi</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-key"></i></span>
                                            </div>
                                            <input type="text" name="token" id="token"
                                                   class="form-control form-control-user text-center"
                                                   style="letter-spacing:3px; font-weight:bold; font-size:1.1rem; text-transform:uppercase;"
                                                   placeholder="VOTE-XXXXXX"
                                                   required autocomplete="off">
                                        </div>
                                        <small class="form-text text-muted">Token diberikan oleh Admin saat pendaftaran.</small>
                                    </div>

                                    <button type="submit" class="btn btn-success btn-user btn-block font-weight-bold mt-3">
                                        <i class="fas fa-check-circle mr-1"></i> Aktifkan Akun
                                    </button>
                                </form>

                                <hr>

                                <div class="text-center">
                                    <?php if (session()->get('isLoggedIn')) : ?>
                                        <a href="<?= base_url('auth/logout') ?>" class="text-danger small font-weight-bold">
                                            <i class="fas fa-sign-out-alt mr-1"></i> Keluar / Logout
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= base_url('auth') ?>" class="text-primary small font-weight-bold">
                                            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Halaman Login
                                        </a>
                                    <?php endif; ?>
                                </div>

                                <!-- Demo Token Hint -->
                                <?php if (session()->get('isLoggedIn') && session()->get('username') === 'user') : ?>
                                    <div class="mt-3 p-3 rounded" style="background:#f8f9fc; font-size:0.82rem; color:#858796; text-align:center;">
                                        <strong>Token demo untuk user:</strong><br>
                                        <code class="font-weight-bold text-success" style="font-size:0.95rem;">VOTE-TOKEN-123</code>
                                    </div>
                                <?php endif; ?>

                            </div>
                        </div>
                        <!-- /.col-lg-6 -->

                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

<!-- Bootstrap core JS -->
<script src="<?= base_url('sb-admin/vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('sb-admin/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

</body>
</html>
