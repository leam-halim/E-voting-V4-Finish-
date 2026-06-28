<!-- Topbar -->
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 sticky-top shadow" id="topbar" style="z-index: 1000; top: 0;">

    <!-- Sidebar Toggle (Topbar) -->
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <!-- Topbar Navbar - Right -->
    <ul class="navbar-nav ml-auto">

        <div class="topbar-divider d-none d-sm-block"></div>

        <!-- Nav Item – User Info & Logout -->
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                    <?= esc(session()->get('username')) ?>
                    <span class="badge badge-<?= session()->get('role') === 'admin' ? 'danger' : 'success' ?> ml-1">
                        <?= ucfirst(session()->get('role')) ?>
                    </span>
                </span>
                <i class="fas fa-user-circle fa-2x text-gray-300"></i>
            </a>
            <!-- Dropdown - User Information -->
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                aria-labelledby="userDropdown">
                <div class="dropdown-header">
                    Halo, <strong><?= esc(session()->get('username')) ?></strong>
                </div>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="<?= base_url('auth/logout') ?>">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                    Logout
                </a>
            </div>
        </li>

    </ul>

</nav>
<!-- End of Topbar -->
