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
  .sort-indicator { display: none !important; }
  .thead-dark th { background: #eee !important; color: #000 !important; }
}
  .sortable-heading { cursor: pointer; user-select: none; white-space: nowrap; }
  .sortable-heading:focus-visible { outline: 2px solid #4e73df; outline-offset: -3px; }
  .sort-indicator { margin-left: 4px; opacity: .7; font-size: .8em; }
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
        <table id="salesReportTable" class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th scope="col" class="sortable-heading" tabindex="0" role="button" aria-sort="none" data-column="0" title="Sort by Sale ID">Sale ID<span class="sort-indicator" aria-hidden="true"> ↕</span></th>
                    <th scope="col" class="sortable-heading" tabindex="0" role="button" aria-sort="none" data-column="1" title="Sort by Date">Date<span class="sort-indicator" aria-hidden="true"> ↕</span></th>
                    <th scope="col" class="sortable-heading" tabindex="0" role="button" aria-sort="none" data-column="2" title="Sort by Product">Product<span class="sort-indicator" aria-hidden="true"> ↕</span></th>
                    <th scope="col" class="sortable-heading" tabindex="0" role="button" aria-sort="none" data-column="3" title="Sort by Customer">Customer<span class="sort-indicator" aria-hidden="true"> ↕</span></th>
                    <th scope="col" class="sortable-heading" tabindex="0" role="button" aria-sort="none" data-column="4" title="Sort by Cashier">Cashier<span class="sort-indicator" aria-hidden="true"> ↕</span></th>
                    <th scope="col" class="sortable-heading" tabindex="0" role="button" aria-sort="none" data-column="5" title="Sort by Quantity">Quantity<span class="sort-indicator" aria-hidden="true"> ↕</span></th>
                    <th scope="col" class="sortable-heading" tabindex="0" role="button" aria-sort="none" data-column="6" title="Sort by Total">Total<span class="sort-indicator" aria-hidden="true"> ↕</span></th>
                </tr>
            </thead>

            <tbody id="salesReportBody">
                <?php if (!empty($sales)): ?>
                    <?php foreach ($sales as $sale): ?>
                        <tr>
                            <td data-sort="<?= (int) $sale['id'] ?>"><?= esc($sale['id']) ?></td>
                            <td data-sort="<?= esc($sale['created_at']) ?>"><?= esc($sale['created_at']) ?></td>
                            <td><?= esc($sale['product_name']) ?></td>
                            <td>
                                <?= esc($sale['customer_name'] ?? 'Walk-in Customer') ?>
                            </td>
                            <td><?= esc($sale['staff_name']) ?></td>
                            <td><?= esc($sale['quantity']) ?></td>
                            <td data-sort="<?= esc($sale['total_price']) ?>">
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


<script>
(() => {
    const table = document.getElementById('salesReportTable');
    const body = document.getElementById('salesReportBody');
    if (!table || !body) return;

    const headings = Array.from(table.querySelectorAll('th[data-column]'));
    const numericColumns = new Set([0, 5, 6]);
    let activeColumn = -1;
    let ascending = true;

    function sortBy(column) {
        ascending = activeColumn === column ? !ascending : !numericColumns.has(column);
        activeColumn = column;
        const rows = Array.from(body.querySelectorAll('tr')).filter(row => row.cells.length === 7);
        rows.sort((a, b) => {
            const cellA = a.cells[column];
            const cellB = b.cells[column];
            const valueA = (cellA.dataset.sort ?? cellA.textContent).trim();
            const valueB = (cellB.dataset.sort ?? cellB.textContent).trim();
            const result = numericColumns.has(column)
                ? Number(valueA) - Number(valueB)
                : valueA.localeCompare(valueB, undefined, { sensitivity: 'base', numeric: true });
            return ascending ? result : -result;
        });
        rows.forEach(row => body.appendChild(row));
        headings.forEach(heading => {
            const selected = Number(heading.dataset.column) === column;
            heading.setAttribute('aria-sort', selected ? (ascending ? 'ascending' : 'descending') : 'none');
            heading.querySelector('.sort-indicator').textContent = selected ? (ascending ? ' ▲' : ' ▼') : ' ↕';
        });
    }

    headings.forEach(heading => {
        const column = Number(heading.dataset.column);
        heading.addEventListener('click', () => sortBy(column));
        heading.addEventListener('keydown', event => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                sortBy(column);
            }
        });
    });
})();
</script>

<?= view('layouts/footer') ?>
