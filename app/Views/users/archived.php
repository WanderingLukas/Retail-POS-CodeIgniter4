<?= view('layouts/header', ['title' => 'Archived Staff']) ?>

<h1 class="h3 mb-4 text-gray-800">Archived Staff Accounts</h1>
<a href="<?= site_url('users') ?>" class="btn btn-secondary mb-4"><i class="fas fa-arrow-left mr-1"></i> Back to Staff</a>

<?php if (session()->getFlashdata('success')): ?>
<div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
<div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-archive mr-1"></i> Archived Staff Records</h6></div>
    <div class="card-body"><div class="table-responsive">
        <table class="table table-bordered table-striped" width="100%">
            <thead class="thead-dark"><tr><th>ID</th><th>Username</th><th>Full Name</th><th>Role</th><th>Action</th></tr></thead>
            <tbody>
            <?php if (!empty($users)): ?>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= esc($user['id']) ?></td><td><?= esc($user['username']) ?></td><td><?= esc($user['full_name']) ?></td><td><?= esc($user['role'] ?? 'Staff') ?></td>
                    <td><?php if (strcasecmp($user['role'] ?? '', 'Admin') === 0): ?>
                        <span class="text-muted small">Admin restoration unavailable</span>
                        <?php else: ?><form action="<?= site_url('users/restore/' . $user['id']) ?>" method="post" onsubmit="return confirm('Restore this staff account?');">
                        <?= csrf_field() ?>
                        <input type="password" name="admin_password" class="form-control form-control-sm mb-2" placeholder="Your admin password" autocomplete="current-password" required>
                        <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-undo mr-1"></i> Restore</button>
                    </form><?php endif; ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center">No archived staff accounts.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div></div>
</div>

<?= view('layouts/footer') ?>
