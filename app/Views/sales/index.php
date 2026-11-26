<?= view('layouts/header', ['title' => 'Sales History']) ?>

    <h1 class="mb-4">Sales History</h1>

    <a href="<?= site_url('sales/report') ?>"
        class="btn btn-primary mb-3">
            View Sales Report
    </a>

    <a href="<?= site_url('sales/new') ?>"
        class="btn btn-success mb-3">
            + Record New Sale
    </a>


    <a href="<?= site_url('products/report') ?>"
        class="btn btn-secondary mb-3">
            View Inventory Report
    </a>


    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Product</th>
                    <th>Customer</th>
                    <th>Cashier</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Date</th>
                    <th>Receipt</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($sales)): ?>
                    <?php foreach ($sales as $sale): ?>
                        <tr>
                            <td><?= esc($sale['id']) ?></td>
                            <td><?= esc($sale['product_name']) ?></td>
                            <td>
                                <?= esc($sale['customer_name'] ?? 'Walk-in Customer') ?>
                            </td>
                            <td><?= esc($sale['staff_name']) ?></td>
                            <td><?= esc($sale['quantity']) ?></td>
                            <td>
                                ₱<?= number_format((float) $sale['total_price'], 2) ?>
                            </td>
                            <td><?= esc($sale['created_at']) ?></td>
                            <td>
                                <a href="<?= site_url('sales/receipt/' . $sale['id']) ?>"
                                class="btn btn-primary btn-sm">
                                    View Receipt
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center">
                            No sales recorded yet.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

<?= view('layouts/footer') ?>

