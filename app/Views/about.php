<?= view('layouts/header', ['title' => 'About Retail POS']) ?>

<h1 class="h3 mb-4 text-gray-800">About Retail POS</h1>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-store mr-2"></i>Retail Point-of-Sale System</h6>
    </div>
    <div class="card-body">
        <p>This Retail Point-of-Sale (POS) System is built using CodeIgniter 4, PHP, and MySQL.</p>
        <p>It helps authorized employees manage retail products, customer records, sales transactions, and inventory.</p>
        <div class="row">
            <div class="col-md-6 mb-3">
                <h6 class="font-weight-bold text-gray-800">Core Features</h6>
                <ul>
                    <li>Product and inventory management</li>
                    <li>Customer records and archive/restore</li>
                    <li>Sales checkout and transaction history</li>
                    <li>Printable receipts and reports</li>
                </ul>
            </div>
            <div class="col-md-6 mb-3">
                <h6 class="font-weight-bold text-gray-800">Employee Access</h6>
                <ul>
                    <li>Staff login and password hashing</li>
                    <li>Administrator-only staff management</li>
                    <li>Role-based access controls</li>
                    <li>Inactive account session protection</li>
                </ul>
            </div>
        </div>
        <p class="text-muted mb-0">Customers are maintained as buyer records; checkout is operated by employees.</p>
    </div>
</div>

<?= view('layouts/footer') ?>
