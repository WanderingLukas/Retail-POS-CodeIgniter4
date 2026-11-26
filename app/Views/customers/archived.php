
<?= view('layouts/header', ['title' => 'Archived Customers']) ?>

<h1 class="h3 mb-4 text-gray-800">Archived Customers</h1>

<a href="<?= site_url('customers') ?>" class="btn btn-secondary mb-4">
    <i class="fas fa-arrow-left mr-1"></i> Back to Customers
</a>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <?= esc(session()->getFlashdata('success')) ?>
    </div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-archive mr-1"></i>
            Archived Customer Records
        </h6>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped" width="100%">
                <thead class="thead-dark">
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($customers)): ?>
                        <?php foreach ($customers as $customer): ?>
                            <tr>
                                <td><?= esc($customer['id']) ?></td>
                                <td><?= esc($customer['full_name']) ?></td>
                                <td><?= esc($customer['email']) ?></td>
                                <td><?= esc($customer['phone'] ?? '') ?></td>
                                <td>
                                    <form action="<?= site_url('customers/restore/' . $customer['id']) ?>"
                                          method="post">
                                        <?= csrf_field() ?>
                                        <button type="submit"
                                                class="btn btn-success btn-sm">
                                            <i class="fas fa-undo mr-1"></i>
                                            Restore
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">
                                No archived customers found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= view('layouts/footer') ?>
