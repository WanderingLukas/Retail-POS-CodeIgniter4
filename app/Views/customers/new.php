
<?= view('layouts/header', ['title' => 'Add New Customer']) ?>

<h1 class="h3 mb-4 text-gray-800">Add New Customer</h1>

<a href="<?= site_url('customers') ?>" class="btn btn-secondary mb-4">
    <i class="fas fa-arrow-left mr-1"></i> Back to Customers
</a>

<?php $errors = session()->getFlashdata('errors') ?? []; ?>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <strong>Please correct the following errors:</strong>
        <ul class="mb-0 mt-2">
            <?php foreach ($errors as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-user-plus mr-1"></i>
            Customer Information
        </h6>
    </div>

    <div class="card-body">
        <form action="<?= site_url('customers/create') ?>" method="post">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name"
                       class="form-control"
                       value="<?= esc(old('full_name')) ?>"
                       placeholder="Enter customer's full name"
                       required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email"
                       class="form-control"
                       value="<?= esc(old('email')) ?>"
                       placeholder="example@email.com"
                       required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="text" id="phone" name="phone"
                       class="form-control"
                       value="<?= esc(old('phone')) ?>"
                       placeholder="09XXXXXXXXX">
            </div>

            <hr>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save mr-1"></i> Save Customer
            </button>

            <a href="<?= site_url('customers') ?>" class="btn btn-secondary">
                Cancel
            </a>
        </form>
    </div>
</div>

<?= view('layouts/footer') ?>
