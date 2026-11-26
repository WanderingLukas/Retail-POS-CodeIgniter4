<?= view('layouts/header', ['title' => 'Customer Management']) ?>

    <h1 class="mb-4">Customer Accounts</h1>

    <!-- Action Buttons -->
    <div class="mb-3">
        <a href="<?= site_url('customers/new') ?>"
           class="btn btn-primary">
            + Add New Customer
        </a>

        <a href="<?= site_url('customers/archived') ?>"
           class="btn btn-secondary">
            Archived Customers
        </a>
    </div>

    <!-- Success Message -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <!-- Customer Table -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($customers)): ?>
                    <?php foreach ($customers as $customer): ?>
                        <tr>
                            <td><?= esc($customer['full_name']) ?></td>
                            <td><?= esc($customer['email']) ?></td>
                            <td><?= esc($customer['phone'] ?? '') ?></td>

                            <td>
                                <!-- Edit -->
                                <a href="<?= site_url('customers/edit/' . $customer['id']) ?>"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <!-- Archive -->
                                <form action="<?= site_url('customers/archive/' . $customer['id']) ?>"
                                      method="post"
                                      class="d-inline"
                                      onsubmit="return confirm('Archive this customer?');">

                                    <?= csrf_field() ?>

                                    <button type="submit"
                                            class="btn btn-secondary btn-sm">
                                        Archive
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center">
                            No active customers found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

<?= view('layouts/footer') ?>