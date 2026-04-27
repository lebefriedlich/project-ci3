<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; display: flex; align-items: center; min-height: 100vh; }
        .login-card { max-width: 400px; margin: auto; padding: 2rem; border-radius: 1rem; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card login-card shadow-sm">
            <h3 class="text-center mb-4">Create Account</h3>
            
            <form action="<?= base_url('auth/register') ?>" method="POST">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" value="<?= set_value('name') ?>" required>
                    <?= form_error('name', '<small class="text-danger">', '</small>') ?>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= set_value('email') ?>" required>
                    <?= form_error('email', '<small class="text-danger">', '</small>') ?>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                    <?= form_error('password', '<small class="text-danger">', '</small>') ?>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2">Register</button>
            </form>
            
            <div class="mt-4 text-center text-muted">
                <p>Already have an account? <a href="<?= base_url('auth/login') ?>">Login here</a></p>
            </div>
        </div>
    </div>
</body>
</html>
