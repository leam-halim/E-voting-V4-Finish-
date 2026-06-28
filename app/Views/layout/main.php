<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= esc($title ?? 'E-Voting') ?> | E-Voting Trust</title>

    <!-- Custom fonts via SB Admin 2 vendor -->
    <link href="<?= base_url('sb-admin/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@200;300;400;600;700;800;900&display=swap" rel="stylesheet">

    <!-- SB Admin 2 Core CSS -->
    <link href="<?= base_url('sb-admin/css/sb-admin-2.min.css') ?>" rel="stylesheet">

    <style>
        body { font-family: 'Nunito', sans-serif; }
        /* Fix sidebar brand padding */
        .sidebar .sidebar-brand { padding: 1.5rem 1rem; }
        /* Make code blocks wrap properly */
        code { word-break: break-all; white-space: pre-wrap; }
        /* Pagination spacing */
        .pagination { margin-top: 1rem; }
        /* Print utilities */
        @media print {
            .no-print, #accordionSidebar, #topbar { display: none !important; }
            #content-wrapper { margin-left: 0 !important; }
            .card { box-shadow: none !important; border: 1px solid #ccc !important; }
            .print-only { display: block !important; }
        }
        .print-only { display: none; }
        /* Fix for sticky-top topbar inside content-wrapper */
        #content-wrapper { overflow-x: visible !important; }
    </style>
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper" class="bg-gradient-primary">

        <?= $this->include('layout/sidebar') ?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <?= $this->include('layout/topbar') ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Flash message -->
                    <?php if (session()->getFlashdata('pesan')) : ?>
                        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                            <i class="fas fa-check-circle mr-2"></i>
                            <?= session()->getFlashdata('pesan') ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('msg')) : ?>
                        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            <?= session()->getFlashdata('msg') ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <!-- Page Content Section -->
                    <?= $this->renderSection('content') ?>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <?= $this->include('layout/footer') ?>

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Bootstrap core JS (via SB Admin 2 vendor) -->
    <script src="<?= base_url('sb-admin/vendor/jquery/jquery.min.js') ?>"></script>
    <script src="<?= base_url('sb-admin/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

    <!-- Core plugin JavaScript -->
    <script src="<?= base_url('sb-admin/vendor/jquery-easing/jquery.easing.min.js') ?>"></script>

    <!-- SB Admin 2 Custom scripts -->
    <script src="<?= base_url('sb-admin/js/sb-admin-2.min.js') ?>"></script>

    <!-- Page-level JS section -->
    <?= $this->renderSection('scripts') ?>

</body>
</html>
