<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; display: flex; align-items: center; min-height: 100vh; }
        .login-card { max-width: 400px; margin: auto; padding: 2rem; border-radius: 1rem; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card login-card shadow-sm">
            <h3 class="text-center mb-4">Task Manager</h3>
            
            <?php if($this->session->flashdata('error')): ?>
                <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
            <?php endif; ?>

            <form action="<?= base_url('auth/login') ?>" method="POST">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                    <?= form_error('email', '<small class="text-danger">', '</small>') ?>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                    <?= form_error('password', '<small class="text-danger">', '</small>') ?>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2">Login</button>
            </form>
            
            <div class="mt-4 text-center text-muted">
                <p>Don't have an account? <a href="<?= base_url('auth/register') ?>">Register here</a></p>
            </div>
        </div>
    </div>
</body>
</html>
