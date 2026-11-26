<?= view('layouts/header', ['title' => 'Staff Management']) ?>

<h1 class="h3 mb-4 text-gray-800">
    Staff Management
</h1>


    <!-- Currently Logged-in Staff -->
    <div class="alert alert-info">
        <strong>Logged in as:</strong>
        <?= esc(session()->get('username')) ?>

        <br>

        <strong>Role:</strong>
        <?= esc(session()->get('role')) ?>
    </div>

    <!-- Action Buttons -->
    <div class="mb-3">
        <a href="<?= site_url('users/new') ?>"
           class="btn btn-primary">
            + Add New User
        </a>

        <a href="<?= site_url('users/archived') ?>"
           class="btn btn-secondary">
            Archived Staff
        </a>
    </div>

    <!-- Error Notification -->
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <!-- Success Notification -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <!-- Staff Table -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">

            <thead class="table-dark">
                <tr>
                    <th>Avatar</th>
                    <th>Username</th>
                    <th>Full Name</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <!-- Avatar -->
                            <td>
                                <?php if (!empty($user['avatar'])): ?>
                                    <img
                                        src="<?= base_url('uploads/avatars/' . rawurlencode($user['avatar'])) ?>"
                                        width="60"
                                        height="60"
                                        style="object-fit: cover; border-radius: 5px;"
                                        alt="User Avatar">
                                <?php else: ?>
                                    <img
                                        src="<?= base_url('images/default-avatar.png') ?>"
                                        width="60"
                                        height="60"
                                        style="object-fit: cover; border-radius: 5px;"
                                        alt="Default Avatar">
                                <?php endif; ?>
                            </td>

                            <!-- Staff Information -->
                            <td><?= esc($user['username']) ?></td>
                            <td><?= esc($user['full_name']) ?></td>
                            <td><?= esc($user['role'] ?? 'Staff') ?></td>

                            <!-- Actions -->
                            <td>
                                <a href="<?= site_url('users/edit/' . $user['id']) ?>"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <!-- Only non-admin accounts can be archived -->
                                <?php if (strtolower($user['role'] ?? '') !== 'admin'): ?>

                                    <form action="<?= site_url('users/archive/' . $user['id']) ?>"
                                        method="post"
                                        class="d-inline"
                                        onsubmit="return confirmArchive(this);">

                                        <?= csrf_field() ?>

                                        <input type="hidden"
                                            name="admin_password"
                                            value="">

                                        <button type="submit"
                                                class="btn btn-secondary btn-sm">
                                            Archive
                                        </button>
                                    </form>

                                <?php else: ?>

                                    <span class="badge badge-danger px-3 py-2">
                                    <i class="fas fa-shield-alt mr-1"></i>
                                    Protected Admin
                                    </span>

                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">
                            No active staff accounts found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>

        </table>
    </div>

        <script>
        function confirmArchive(form) {
            const password = prompt(
                "Enter your administrator password to archive this staff account:"
            );

            if (password === null || password === "") {
                return false;
            }

            if (!confirm("Archive this staff account?")) {
                return false;
            }

            form.querySelector('[name="admin_password"]').value = password;
            return true;
        }
        </script>

<?= view('layouts/footer') ?>    