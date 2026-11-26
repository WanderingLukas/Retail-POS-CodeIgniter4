<?= view('layouts/header', ['title' => 'Sales Report']) ?>

<style>
@media print {
  @page { size: A4 landscape; margin: 12mm; }
  /* Hide the shared SB Admin 2 navigation and footer. */
  #accordionSidebar, .topbar, footer.sticky-footer, .no-print { display: none !important; }
  #wrapper, #content-wrapper, #content, .container-fluid { display: block !important; width: 100% !important; max-width: none !important; margin: 0 !important; padding: 0 !important; min-height: 0 !important; background: #fff !important; }
  body { background: #fff !important; color: #000 !important; font-size: 10pt; }
  .report-title { color: #000 !important; }
  .report-summary { display: flex !important; flex-wrap: nowrap !important; }
  .report-summary > div { flex: 1 1 0 !important; max-width: none !important; }
  .card { box-shadow: none !important; border: 1px solid #bbb !important; break-inside: avoid; }
  .report-table { overflow: visible !important; }
  table { width: 100% !important; border-collapse: collapse !important; font-size: 9pt; }
  th, td { border: 1px solid #aaa !important; padding: 5px !important; color: #000 !important; }
  thead { display: table-header-group; }
  tr { break-inside: avoid; }
  .thead-dark th { background: #eee !important; color: #000 !important; }
}
</style>

<h1 class="h3 mb-2 text-gray-800 report-title">Sales Report</h1>
    <p>Generated: <?= date('F d, Y h:i A') ?></p>

    <div class="no-print mb-4">
        <a href="<?= site_url('sales') ?>"
           class="btn btn-secondary mr-2">
            Back to Sales History
        </a>

        <button onclick="window.print()"
                class="btn btn-primary">
            Print Sales Report
        </button>
    </div>

    <div class="row mb-4 report-summary">
        <div class="col-md-6">
            <div class="card shadow-sm p-3 mb-3">
                <h5>Total Transactions</h5>
                <h2><?= esc($totalTransactions) ?></h2>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm p-3 mb-3">
                <h5>Total Revenue</h5>
                <h2>
                    PHP <?= number_format($totalRevenue, 2) ?>
                </h2>
            </div>
        </div>
    </div>

    <div class="table-responsive report-table">
        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>Sale ID</th>
                    <th>Date</th>
                    <th>Product</th>
                    <th>Customer</th>
                    <th>Cashier</th>
                    <th>Quantity</th>
                    <th>Total</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($sales)): ?>
                    <?php foreach ($sales as $sale): ?>
                        <tr>
                            <td><?= esc($sale['id']) ?></td>
                            <td><?= esc($sale['created_at']) ?></td>
                            <td><?= esc($sale['product_name']) ?></td>
                            <td>
                                <?= esc($sale['customer_name'] ?? 'Walk-in Customer') ?>
                            </td>
                            <td><?= esc($sale['staff_name']) ?></td>
                            <td><?= esc($sale['quantity']) ?></td>
                            <td>
                                PHP <?= number_format((float) $sale['total_price'], 2) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">
                            No sales recorded.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>

            <tfoot>
                <tr class="font-weight-bold">
                    <td colspan="6" class="text-right">
                        TOTAL REVENUE
                    </td>
                    <td>
                        PHP <?= number_format($totalRevenue, 2) ?>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

<?= view('layouts/footer') ?>
