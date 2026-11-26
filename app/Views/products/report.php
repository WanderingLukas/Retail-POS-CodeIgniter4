<?= view('layouts/header', ['title' => 'Inventory Report']) ?>

<style>
        #inventoryTable th.sortable {
        cursor: pointer;
        user-select: none;
        transition: background-color 0.2s;
    }

    #inventoryTable th.sortable:hover {
        background-color: #3b4b63 !important;
    }

    @media print {
        #inventoryTable th.sortable {
            cursor: default;
        }
    }
    @media print {
        html, body,
    #wrapper,
    #content-wrapper,
    #content {
        height: auto !important;
        max-height: none !important;
        overflow: visible !important;
    }

    .table-responsive,
    .report-table {
        height: auto !important;
        max-height: none !important;
        overflow: visible !important;
    }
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

<h1 class="h3 mb-2 text-gray-800 report-title">Inventory Report</h1>
    <p>Generated: <?= date('F d, Y h:i A') ?></p>

    <div class="no-print mb-4">
        <a href="<?= site_url('products') ?>"
           class="btn btn-secondary mr-2">
            Back to Products
        </a>

        <button onclick="window.print()"
                class="btn btn-primary">
            Print Inventory Report
        </button>
    </div>

    <div class="row mb-4 report-summary">
        <div class="col-md-4">
            <div class="card shadow-sm p-3 mb-3">
                <h5>Total Products</h5>
                <h2><?= esc($totalProducts) ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3 mb-3">
                <h5>Total Stock Units</h5>
                <h2><?= esc($totalStock) ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3 mb-3">
                <h5>Total Inventory Value</h5>
                <h2>
                    PHP <?= number_format($totalInventoryValue, 2) ?>
                </h2>
            </div>
        </div>
    </div>

    <div class="table-responsive report-table">
        <table id="inventoryTable" class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th class="sortable" data-column="0">ID ↕</th>
                    <th class="sortable" data-column="1">Product Name ↕</th>
                    <th class="sortable" data-column="2">Unit Price ↕</th>
                    <th class="sortable" data-column="3">Stock Quantity ↕</th>
                    <th class="sortable" data-column="4">Stock Value ↕</th>
                    <th class="sortable" data-column="5">Status ↕</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $product): ?>
                        <?php
                            $stock = (int) $product['stock_quantity'];
                            $price = (float) $product['price'];
                            $stockValue = $stock * $price;

                            if ($stock === 0) {
                                $status = 'Out of Stock';
                            } elseif ($stock <= 5) {
                                $status = 'Low Stock';
                            } else {
                                $status = 'In Stock';
                            }
                        ?>

                        <tr>
                            <td><?= esc($product['id']) ?></td>
                            <td><?= esc($product['name']) ?></td>
                            <td>PHP <?= number_format($price, 2) ?></td>
                            <td><?= esc($stock) ?></td>
                            <td>PHP <?= number_format($stockValue, 2) ?></td>
                            <td><?= esc($status) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center">
                            No active products found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>

            <tfoot>
                <tr class="font-weight-bold">
                    <td colspan="3" class="text-right">TOTAL</td>
                    <td><?= esc($totalStock) ?></td>
                    <td>
                        PHP <?= number_format($totalInventoryValue, 2) ?>
                    </td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const table = document.getElementById('inventoryTable');
    const tbody = table.querySelector('tbody');
    const headers = table.querySelectorAll('th.sortable');

    let currentColumn = 1;
    let ascending = true;

    headers.forEach(header => {
        header.addEventListener('click', function () {
            const column = Number(this.dataset.column);

            if (currentColumn === column) {
                ascending = !ascending;
            } else {
                currentColumn = column;
                ascending = true;
            }

            const rows = Array.from(tbody.querySelectorAll('tr'))
                .filter(row => row.cells.length === 6);

            rows.sort((a, b) => {
                const aValue = a.cells[column].textContent.trim();
                const bValue = b.cells[column].textContent.trim();

                if ([0, 2, 3, 4].includes(column)) {
                    const aNumber = Number(aValue.replace(/[^0-9.-]/g, ''));
                    const bNumber = Number(bValue.replace(/[^0-9.-]/g, ''));

                    return ascending
                        ? aNumber - bNumber
                        : bNumber - aNumber;
                }

                return ascending
                    ? aValue.localeCompare(bValue, undefined, {
                        numeric: true,
                        sensitivity: 'base'
                    })
                    : bValue.localeCompare(aValue, undefined, {
                        numeric: true,
                        sensitivity: 'base'
                    });
            });

            rows.forEach(row => tbody.appendChild(row));

            headers.forEach(h => {
                h.textContent = h.textContent.replace(/[↑↓↕]/g, '').trim() + ' ↕';
                h.setAttribute('aria-sort', 'none');
            });

            this.textContent = this.textContent.replace(/[↑↓↕]/g, '').trim()
                + (ascending ? ' ↑' : ' ↓');

            this.setAttribute('aria-sort', ascending ? 'ascending' : 'descending');
        });
    });
});
</script>

<?= view('layouts/footer') ?>
