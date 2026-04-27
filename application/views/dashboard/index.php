<div class="row">
    <div class="col-md-4">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title">Total Tasks</h6>
                    <h2 class="mb-0"><?= $stats['total'] ?></h2>
                </div>
                <i class="bi bi-list-task fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-warning text-dark mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title">Pending</h6>
                    <h2 class="mb-0"><?= $stats['pending'] ?></h2>
                </div>
                <i class="bi bi-clock-history fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title">Done</h6>
                    <h2 class="mb-0"><?= $stats['done'] ?></h2>
                </div>
                <i class="bi bi-check-circle fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header bg-white">
        <h5 class="mb-0">Quick Start</h5>
    </div>
    <div class="card-body">
        <p>Welcome to your task management system. Use the sidebar to navigate.</p>
        <div class="d-flex gap-2">
            <a href="<?= base_url('task') ?>" class="btn btn-primary">Go to Tasks</a>
            <?php if($this->session->userdata('role') == 'admin'): ?>
                <a href="<?= base_url('user') ?>" class="btn btn-outline-secondary">Manage Users</a>
            <?php endif; ?>
        </div>
    </div>
</div>
