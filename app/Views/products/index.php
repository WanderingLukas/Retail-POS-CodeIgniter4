
<?= view('layouts/header', ['title' => 'Product Management']) ?>

<style>
    .product-page {
        color: #334155;
    }

    .product-page .page-title {
        font-size: 1.65rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 4px;
    }

    .product-page .page-description {
        color: #64748b;
        font-size: 0.9rem;
    }

    .product-page .btn-main {
        background: #334155;
        color: #fff;
        border: 1px solid #334155;
    }

    .product-page .btn-main:hover {
        background: #1e293b;
        color: #fff;
    }

    .product-page .btn-outline-custom {
        background: #fff;
        color: #475569;
        border: 1px solid #cbd5e1;
    }

    .product-page .btn-outline-custom:hover {
        background: #f1f5f9;
        color: #1e293b;
    }

    .product-page .inventory-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        overflow: hidden;
    }

    .product-page .inventory-header {
        padding: 18px 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .product-page .inventory-table {
        margin-bottom: 0;
        color: #475569;
    }

    .product-page .inventory-table thead {
        background: #f8fafc;
    }

    .product-page .inventory-table th {
        color: #475569;
        font-weight: 600;
        font-size: 0.85rem;
        border-top: none;
        border-bottom: 1px solid #e2e8f0;
        padding: 15px;
    }

    .product-page .inventory-table td {
        padding: 14px 15px;
        vertical-align: middle;
        border-top: 1px solid #f1f5f9;
    }

    .product-page .inventory-table tbody tr:hover {
        background: #f8fafc;
    }

    .product-page .product-image {
        width: 55px;
        height: 55px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
    }

    .product-page .category-label {
        color: #64748b;
        font-size: 0.85rem;
    }

    .product-page .action-btn {
        font-size: 0.8rem;
        padding: 5px 10px;
    }

    .product-page .btn-archive {
        color: #64748b;
        background: transparent;
        border: 1px solid #cbd5e1;
    }

    .product-page .btn-archive:hover {
        color: #b91c1c;
        border-color: #b91c1c;
    }
</style>

<div class="product-page">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

        <div class="mb-3">
            <h1 class="page-title">Product Management</h1>
            <p class="page-description mb-0">
                Manage products, inventory, and stock levels.
            </p>
        </div>

        <a href="<?= site_url('products/new') ?>"
           class="btn btn-main mb-3">
            <i class="fas fa-plus mr-1"></i>
            Add Product
        </a>

    </div>

    <!-- Secondary Actions -->
    <div class="mb-4">

        <a href="<?= site_url('products/archived') ?>"
           class="btn btn-outline-custom btn-sm mr-2 mb-2">
            <i class="fas fa-archive mr-1"></i>
            Archived Products
        </a>

        <a href="<?= site_url('sales/report') ?>"
           class="btn btn-outline-custom btn-sm mr-2 mb-2">
            <i class="fas fa-chart-line mr-1"></i>
            Sales Report
        </a>

        <a href="<?= site_url('products/report') ?>"
           class="btn btn-outline-custom btn-sm mb-2">
            <i class="fas fa-file-alt mr-1"></i>
            Inventory Report
        </a>

    </div>

    <!-- Success Message -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <!-- Inventory Card -->
    <div class="inventory-card">

        <div class="inventory-header d-flex justify-content-between align-items-center">
            <h6 class="font-weight-bold mb-0">
                Product Inventory
            </h6>

            <span class="text-muted small">
                <?= count($products) ?> products
            </span>
        </div>

        <div class="table-responsive">

            <table class="table inventory-table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Image</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (!empty($products)): ?>

                    <?php foreach ($products as $product): ?>

                        <tr>
                            <td><?= esc($product['id']) ?></td>

                            <td class="font-weight-bold">
                                <?= esc($product['name']) ?>
                            </td>

                            <td>
                                <span class="category-label">
                                    <?= esc($product['category'] ?? 'Others') ?>
                                </span>
                            </td>

                            <td>
                                <?php if (!empty($product['image'])): ?>

                                    <img
                                        src="<?= base_url('uploads/products/' . rawurlencode($product['image'])) ?>"
                                        alt="<?= esc($product['name']) ?>"
                                        class="product-image">

                                <?php else: ?>

                                    <span class="text-muted small">
                                        No Image
                                    </span>

                                <?php endif; ?>
                            </td>

                            <td>
                                ₱<?= number_format((float) $product['price'], 2) ?>
                            </td>

                            <td>
                                <?= esc($product['stock_quantity']) ?>
                            </td>

                            <td>
                                <a href="<?= site_url('products/edit/' . $product['id']) ?>"
                                   class="btn btn-outline-custom action-btn mr-1">
                                    Edit
                                </a>

                                <form action="<?= site_url('products/delete/' . $product['id']) ?>"
                                      method="post"
                                      class="d-inline"
                                      onsubmit="return confirm('Archive this product?');">

                                    <?= csrf_field() ?>

                                    <button type="submit"
                                            class="btn btn-archive action-btn">
                                        Archive
                                    </button>

                                </form>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            No products available.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>
        </div>
    </div>

</div>

<?= view('layouts/footer') ?>
