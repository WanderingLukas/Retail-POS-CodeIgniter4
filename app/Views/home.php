<?= view('layouts/header', ['title' => 'Retail POS Dashboard']) ?>

<h1 class="h3 mb-4 text-gray-800">
    Retail POS Dashboard
</h1>

<div class="row">

    <!-- Products Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                    Products
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                    Inventory Management
                </div>
                <a href="<?= site_url('products') ?>"
                   class="btn btn-primary btn-sm mt-3">
                    View Products
                </a>
            </div>
        </div>
    </div>

    <!-- Customers Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                    Customers
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                    Customer Accounts
                </div>
                <a href="<?= site_url('customers') ?>"
                   class="btn btn-success btn-sm mt-3">
                    View Customers
                </a>
            </div>
        </div>
    </div>

    <!-- Sales Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                    Sales
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                    Sales History
                </div>
                <a href="<?= site_url('sales') ?>"
                   class="btn btn-info btn-sm mt-3">
                    View Sales
                </a>
            </div>
        </div>
    </div>

    <!-- Checkout Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                    Checkout
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                    Record New Sale
                </div>
                <a href="<?= site_url('sales/new') ?>"
                   class="btn btn-warning btn-sm mt-3">
                    New Sale
                </a>
            </div>
        </div>
    </div>

</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            Welcome to Retail POS
        </h6>
    </div>

    <div class="card-body">
        <p>
            Welcome to your Retail Point-of-Sale Management System.
        </p>

        <p>
            Use the sidebar to manage products, customers,
            sales transactions, inventory, and reports.
        </p>
    </div>
</div>

<?= view('layouts/footer') ?>
