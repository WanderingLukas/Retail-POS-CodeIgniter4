<?= view('layouts/header', ['title' => 'Edit Staff']) ?>

<h1 class="h3 mb-4 text-gray-800">Edit Staff</h1>
<a href="<?= site_url('users') ?>" class="btn btn-secondary mb-4"><i class="fas fa-arrow-left mr-1"></i> Back to Staff</a>

<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<?php if (!empty($errors)): ?>
<div class="alert alert-danger"><strong>Please correct these errors:</strong><ul class="mb-0 mt-2">
<?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?>
</ul></div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-user-edit mr-1"></i> Edit Staff Information</h6></div>
    <div class="card-body">
        <form action="<?= site_url('users/update/' . $user['id']) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="form-group"><label for="username">Username</label><input class="form-control" type="text" id="username" name="username" maxlength="50" value="<?= esc(old('username', $user['username'])) ?>" required></div>
            <div class="form-group"><label for="full_name">Full Name</label><input class="form-control" type="text" id="full_name" name="full_name" maxlength="100" value="<?= esc(old('full_name', $user['full_name'])) ?>" required></div>
            <div class="form-group">
                <label>Current Avatar</label><div class="mb-2">
                <img src="<?= !empty($user['avatar']) ? base_url('uploads/avatars/' . rawurlencode($user['avatar'])) : base_url('images/default-avatar.png') ?>" alt="Staff avatar" class="img-thumbnail" width="100" height="100" style="object-fit:cover;">
                </div>
                <label for="avatar">Replace Avatar (Optional)</label><input class="form-control-file" type="file" id="avatar" name="avatar" accept=".jpg,.jpeg,.png,image/jpeg,image/png"><small class="form-text text-muted">Leave empty to keep the current image. JPG or PNG, maximum 2 MB.</small>
            </div>
            <div class="form-group"><label for="password">New Password (Optional)</label><input class="form-control" type="password" id="password" name="password" minlength="12" autocomplete="new-password"><small class="form-text text-muted">Leave blank to keep the current password. Minimum 12 characters.</small></div>
            <div class="form-group"><label for="password_confirm">Confirm New Password (when changing password)</label><input class="form-control" type="password" id="password_confirm" name="password_confirm" minlength="12" autocomplete="new-password"></div>
            <div class="form-group"><label for="admin_password">Your Current Admin Password</label><input class="form-control" type="password" id="admin_password" name="admin_password" autocomplete="current-password"><small class="form-text text-muted">Required to change a password or edit an administrator account.</small></div>
            <hr>
            <button class="btn btn-primary" type="submit"><i class="fas fa-save mr-1"></i> Update Staff</button>
            <a class="btn btn-secondary" href="<?= site_url('users') ?>">Cancel</a>
        </form>
    </div>
</div>

<?= view('layouts/footer') ?>
