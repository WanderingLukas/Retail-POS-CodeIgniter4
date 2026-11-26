<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Staff Login - Retail POS</title>
    <link href="<?= base_url('assets/sb-admin-2/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/sb-admin-2/css/sb-admin-2.min.css') ?>" rel="stylesheet">
    <style>
        body { min-height: 100vh; background: linear-gradient(135deg, #4e73df, #224abe); }
        .login-card { max-width: 450px; width: 100%; }
    </style>
</head>
<body>
<div class="container min-vh-100 d-flex justify-content-center align-items-center py-4">
    <div class="card shadow-lg border-0 login-card">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <i class="fas fa-cash-register fa-3x text-primary mb-3" aria-hidden="true"></i>
                <h1 class="h4 text-gray-900 font-weight-bold">Retail POS</h1>
                <p class="text-muted mb-0">Employee Sign In</p>
            </div>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>
            <form action="<?= site_url('login') ?>" method="post">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" class="form-control" id="username" name="username"
                           value="<?= esc(old('username')) ?>" autocomplete="username" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password"
                           autocomplete="current-password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-sign-in-alt mr-1" aria-hidden="true"></i> Sign In
                </button>
            </form>
            <p class="small text-center text-muted mt-4 mb-0">Authorized staff only</p>
        </div>
    </div>
</div>
</body>
</html>
