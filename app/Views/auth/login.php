<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login &mdash; E-Voting Trust</title>

    <!-- Custom fonts -->
    <link href="<?= base_url('sb-admin/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@200;300;400;600;700;800&display=swap" rel="stylesheet">

    <!-- SB Admin 2 Core CSS -->
    <link href="<?= base_url('sb-admin/css/sb-admin-2.min.css') ?>" rel="stylesheet">

    <style>
        body { font-family: 'Nunito', sans-serif; }
        .bg-gradient-primary { background: linear-gradient(135deg, #4e73df 0%, #224abe 100%) !important; }
    </style>
</head>

<body class="bg-gradient-primary">

<div class="container">

    <!-- Outer Row -->
    <div class="row justify-content-center">

        <div class="col-xl-10 col-lg-12 col-md-9">

            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">
                    <!-- Nested Row within Card Body -->
                    <div class="row">

                        <!-- Left Branding Panel -->
                        <div class="col-lg-6 d-none d-lg-block bg-gradient-primary text-white text-center p-5" style="min-height:520px; display:flex; flex-direction:column; justify-content:center; align-items:center;">
                            <div class="d-flex flex-column align-items-center justify-content-center h-100">
                                <div style="font-size:5rem; margin-bottom:20px;">🗳️</div>
                                <h2 class="text-white font-weight-bold mb-3">E-Voting Trust</h2>
                                <p class="text-white-50 mb-4" style="max-width:280px; line-height:1.7;">
                                    Platform pemilihan digital yang aman dengan enkripsi <strong class="text-white">SHA-256</strong>
                                    untuk menjamin integritas setiap suara.
                                </p>
                                <div class="badge badge-light px-3 py-2" style="font-size:0.82rem;">
                                    <i class="fas fa-shield-alt mr-1"></i> Secured by SHA-256 Hashing
                                </div>
                            </div>
                        </div>

                        <!-- Right Login Form -->
                        <div class="col-lg-6">
                            <div class="p-5">
                                <div class="text-center mb-4"><br><br>
                                    <h1 class="h2 text-gray-900 font-weight-bold">Selamat Datang!</h1>
                                    <p class="text-muted small">Masuk ke akun E-Voting Anda</p><br><br>
                                </div>

                                <?php if (session()->getFlashdata('msg')) : ?>
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <i class="fas fa-exclamation-triangle mr-2"></i>
                                        <?= session()->getFlashdata('msg') ?>
                                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                                    </div>
                                <?php endif; ?>

                                <form action="<?= base_url('auth/login') ?>" method="post">

                                    <div class="form-group">
                                        <label for="username" class="small font-weight-bold text-gray-600">Username</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            </div>
                                            <input type="text" name="username" id="username"
                                                   class="form-control form-control-user"
                                                   placeholder="Masukkan username"
                                                   required autofocus autocomplete="off">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="password" class="small font-weight-bold text-gray-600">Password</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                            </div>
                                            <input type="password" name="password" id="password"
                                                   class="form-control form-control-user"
                                                   placeholder="Masukkan password"
                                                   required>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-primary btn-user btn-block font-weight-bold mt-3">
                                        <i class="fas fa-sign-in-alt mr-1"></i> Sign In
                                    </button>
                                </form>

                                <hr>

                                <!-- <div class="text-center p-3 rounded" style="background:#f8f9fc; font-size:0.82rem; color:#858796;">
                                    <strong>Demo Akun:</strong><br>
                                    Admin: <code>admin</code> / <code>admin123</code><br>
                                    User: <code>user</code> / <code>user123</code>
                                </div> -->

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
