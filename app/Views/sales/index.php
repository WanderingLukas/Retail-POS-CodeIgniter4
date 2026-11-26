<?= view('layouts/header', ['title' => 'Sales History']) ?>

<h1 class="h3 mb-4 text-gray-800">Sales History</h1>

<div class="mb-3">
    <a href="<?= site_url('sales/report') ?>" class="btn btn-primary mb-2">View Sales Report</a>
    <a href="<?= site_url('sales/new') ?>" class="btn btn-success mb-2">+ Record New Sale</a>
    <a href="<?= site_url('products/report') ?>" class="btn btn-secondary mb-2">View Inventory Report</a>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <?= esc(session()->getFlashdata('success')) ?>
    </div>
<?php endif; ?>

<style>
    #salesHistoryTable .sort-heading { cursor: pointer; white-space: nowrap; }
    #salesHistoryTable .sort-heading button {
        color: inherit; background: none; border: 0; padding: 0;
        font: inherit; font-weight: inherit; cursor: pointer;
    }
    #salesHistoryTable .sort-heading button:focus-visible { outline: 2px solid #4e73df; outline-offset: 3px; }
    #salesHistoryTable .sort-indicator { margin-left: 5px; opacity: .75; }
</style>

<div class="table-responsive">
    <table id="salesHistoryTable" class="table table-bordered table-striped">
        <thead class="thead-dark">
            <tr>
                <?php foreach (['ID', 'Product', 'Customer', 'Cashier', 'Quantity', 'Total', 'Date'] as $column): ?>
                    <th scope="col" class="sort-heading" aria-sort="none">
                        <button type="button" aria-label="Sort by <?= esc($column) ?>">
                            <?= esc($column) ?><span class="sort-indicator" aria-hidden="true">&#8645;</span>
                        </button>
                    </th>
                <?php endforeach; ?>
                <th scope="col">Receipt</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($sales)): ?>
                <?php foreach ($sales as $sale): ?>
                    <tr>
                        <td data-sort="<?= (int) $sale['id'] ?>"><?= esc($sale['id']) ?></td>
                        <td><?= esc($sale['product_name']) ?></td>
                        <td><?= esc($sale['customer_name'] ?? 'Walk-in Customer') ?></td>
                        <td><?= esc($sale['staff_name']) ?></td>
                        <td data-sort="<?= (int) $sale['quantity'] ?>"><?= esc($sale['quantity']) ?></td>
                        <td data-sort="<?= esc($sale['total_price']) ?>">₱<?= number_format((float) $sale['total_price'], 2) ?></td>
                        <td><?= esc($sale['created_at']) ?></td>
                        <td>
                            <a href="<?= site_url('sales/receipt/' . $sale['id']) ?>" class="btn btn-primary btn-sm">View Receipt</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="8" class="text-center">No sales recorded yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
(function () {
    'use strict';
    const table = document.getElementById('salesHistoryTable');
    const tbody = table.tBodies[0];
    const headers = Array.from(table.querySelectorAll('th.sort-heading'));
    const numericColumns = new Set([0, 4, 5]);
    const collator = new Intl.Collator(undefined, { sensitivity: 'base', numeric: true });
    let currentColumn = -1;
    let direction = 1;

    headers.forEach((header, column) => {
        header.querySelector('button').addEventListener('click', () => {
            direction = currentColumn === column ? -direction : 1;
            currentColumn = column;
            const rows = Array.from(tbody.rows).filter(row => row.cells.length === 8);
            rows.sort((a, b) => {
                const left = a.cells[column].dataset.sort ?? a.cells[column].textContent.trim();
                const right = b.cells[column].dataset.sort ?? b.cells[column].textContent.trim();
                let comparison;
                if (numericColumns.has(column)) {
                    comparison = Number(left) - Number(right);
                } else {
                    comparison = collator.compare(left, right);
                }
                return comparison * direction;
            });
            rows.forEach(row => tbody.appendChild(row));
            headers.forEach((th, i) => {
                const active = i === column;
                th.setAttribute('aria-sort', active ? (direction === 1 ? 'ascending' : 'descending') : 'none');
                th.querySelector('.sort-indicator').textContent = active ? (direction === 1 ? '▲' : '▼') : '⇅';
            });
        });
    });
})();
</script>

<?= view('layouts/footer') ?>
