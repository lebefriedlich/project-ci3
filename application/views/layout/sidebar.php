<nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
    <div class="position-sticky pt-3">
        <h5 class="px-3 mb-3">Task Manager</h5>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?= ($this->uri->segment(1) == 'dashboard') ? 'active' : '' ?>" href="<?= base_url('dashboard') ?>">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($this->uri->segment(1) == 'task') ? 'active' : '' ?>" href="<?= base_url('task') ?>">
                    <i class="bi bi-list-task me-2"></i> My Tasks
                </a>
            </li>
            <?php if ($this->session->userdata('role') != 'admin'): ?>
            <li class="nav-item">
                <a class="nav-link <?= ($this->uri->segment(1) == 'profile') ? 'active' : '' ?>" href="<?= base_url('profile') ?>">
                    <i class="bi bi-person me-2"></i> My Profile
                </a>
            </li>
            <?php endif; ?>
            <?php if ($this->session->userdata('role') == 'admin'): ?>
            <li class="nav-item">
                <a class="nav-link <?= ($this->uri->segment(1) == 'user') ? 'active' : '' ?>" href="<?= base_url('user') ?>">
                    <i class="bi bi-people me-2"></i> Users
                </a>
            </li>
            <?php endif; ?>
            <li class="nav-item mt-5">
                <a class="nav-link text-danger" href="<?= base_url('auth/logout') ?>">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </a>
            </li>
        </ul>
    </div>
</nav>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2"><?= $title ?></h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <span class="text-muted">Welcome, <?= $this->session->userdata('name') ?> (<?= ucfirst($this->session->userdata('role')) ?>)</span>
        </div>
    </div>
