<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url('dashboard') ?>">
        <div class="sidebar-brand-icon">
            <i class="fas fa-vote-yea"></i>
        </div>
        <div class="sidebar-brand-text mx-3">E-Voting</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item – Dashboard -->
    <li class="nav-item <?= (current_url() == base_url('dashboard')) ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('dashboard') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Admin-only nav items -->
    <?php if (session()->get('role') === 'admin') : ?>
        <div class="sidebar-heading">Manajemen Data</div>

        <li class="nav-item <?= (strpos(current_url(), base_url('candidate')) !== false) ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('candidate') ?>">
                <i class="fas fa-fw fa-users"></i>
                <span>Manajemen Kandidat</span>
            </a>
        </li>

        <li class="nav-item <?= (strpos(current_url(), base_url('user')) !== false) ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('user') ?>">
                <i class="fas fa-fw fa-user-cog"></i>
                <span>Manajemen User</span>
            </a>
        </li>
    <?php endif; ?>

    <!-- User-only nav item -->
    <?php if (session()->get('role') === 'user') : ?>
        <div class="sidebar-heading">Pemilihan</div>
        <li class="nav-item <?= (current_url() == base_url('vote')) ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('vote') ?>">
                <i class="fas fa-fw fa-check-circle"></i>
                <span>Pilih Kandidat</span>
            </a>
        </li>
    <?php endif; ?>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Verify Data -->
    <div class="sidebar-heading">Integritas</div>
    <li class="nav-item <?= (strpos(current_url(), base_url('verify')) !== false) ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('verify') ?>">
            <i class="fas fa-fw fa-shield-alt"></i>
            <span>Verify Data (SHA-256)</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<!-- End of Sidebar -->
