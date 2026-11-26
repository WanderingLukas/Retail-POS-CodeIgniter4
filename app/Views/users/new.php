<?= view('layouts/header', ['title' => 'Add New Staff']) ?>

<h1 class="h3 mb-4 text-gray-800">Add New Staff</h1>
<a href="<?= site_url('users') ?>" class="btn btn-secondary mb-4"><i class="fas fa-arrow-left mr-1"></i> Back to Staff</a>

<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<?php if (!empty($errors)): ?>
<div class="alert alert-danger"><strong>Please correct these errors:</strong><ul class="mb-0 mt-2">
<?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?>
</ul></div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-user-plus mr-1"></i> Staff Information</h6></div>
    <div class="card-body">
        <form action="<?= site_url('users/create') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="form-group"><label for="username">Username</label><input class="form-control" type="text" id="username" name="username" maxlength="50" value="<?= esc(old('username')) ?>" required></div>
            <div class="form-group"><label for="full_name">Full Name</label><input class="form-control" type="text" id="full_name" name="full_name" maxlength="100" value="<?= esc(old('full_name')) ?>" required></div>
            <div class="form-group"><label for="password">Password</label><input class="form-control" type="password" id="password" name="password" minlength="12" autocomplete="new-password" required><small class="form-text text-muted">At least 12 characters.</small></div>
            <div class="form-group"><label for="password_confirm">Confirm Password</label><input class="form-control" type="password" id="password_confirm" name="password_confirm" minlength="12" autocomplete="new-password" required></div>
            <div class="form-group"><label for="role">Staff Role</label><select class="form-control" id="role" name="role" required><option value="Cashier" <?= old('role', 'Cashier') === 'Cashier' ? 'selected' : '' ?>>Cashier</option><option value="Manager" <?= old('role') === 'Manager' ? 'selected' : '' ?>>Manager</option><?php if (!empty($isPrimaryAdmin)): ?><option value="Admin" <?= old('role') === 'Admin' ? 'selected' : '' ?>>Admin</option><?php endif; ?></select></div>
            <?php if (!empty($isPrimaryAdmin)): ?>
            <div class="form-group"><label for="admin_password">Your Current Admin Password (required when creating an Admin)</label><input class="form-control" type="password" id="admin_password" name="admin_password" autocomplete="current-password"><small class="form-text text-muted">Only the Primary Admin can create administrators. Maximum 3 active admins.</small></div>
            <?php endif; ?>
            <div class="form-group"><label for="avatar">Staff Avatar (Optional)</label><input class="form-control-file" type="file" id="avatar" name="avatar" accept=".jpg,.jpeg,.png,image/jpeg,image/png"><small class="form-text text-muted">JPG or PNG, maximum 2 MB.</small></div>
            <hr>
            <button class="btn btn-primary" type="submit"><i class="fas fa-save mr-1"></i> Save Staff</button>
            <a class="btn btn-secondary" href="<?= site_url('users') ?>">Cancel</a>
        </form>
    </div>
</div>

<?= view('layouts/footer') ?>
