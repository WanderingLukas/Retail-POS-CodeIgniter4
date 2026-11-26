<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion"
    id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center"
       href="<?= site_url('/') ?>">
        <div class="sidebar-brand-icon">
            <i class="fas fa-cash-register"></i>
        </div>

        <div class="sidebar-brand-text mx-3">
            Retail POS
        </div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('/') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Management
    </div>

    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('products') ?>">
            <i class="fas fa-fw fa-box"></i>
            <span>Products</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('customers') ?>">
            <i class="fas fa-fw fa-users"></i>
            <span>Customers</span>
        </a>
    </li>

    <?php if (strtolower(session()->get('role') ?? '') === 'admin'): ?>
        <li class="nav-item">
            <a class="nav-link" href="<?= site_url('users') ?>">
                <i class="fas fa-fw fa-user-shield"></i>
                <span>Staff Management</span>
            </a>
        </li>
    <?php endif; ?>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Sales
    </div>

    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('sales/new') ?>">
            <i class="fas fa-fw fa-shopping-cart"></i>
            <span>New Sale</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('sales') ?>">
            <i class="fas fa-fw fa-history"></i>
            <span>Sales History</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Reports
    </div>

    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('sales/report') ?>">
            <i class="fas fa-fw fa-chart-line"></i>
            <span>Sales Report</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('products/report') ?>">
            <i class="fas fa-fw fa-clipboard-list"></i>
            <span>Inventory Report</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('about') ?>">
            <i class="fas fa-fw fa-info-circle"></i>
            <span>About</span>
        </a>
    </li>

</ul>
<!-- End Sidebar -->
