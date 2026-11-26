<?= view('layouts/header', ['title' => 'Archived Products']) ?>

<h1 class="h3 mb-4 text-gray-800">
    Archived Products
</h1>

    <a href="<?= site_url('products') ?>"
    class="btn btn-secondary mb-4">
        <i class="fas fa-arrow-left mr-1"></i>
        Back to Products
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
                    <th>Product Name</th>
                    <th>Image</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= esc($product['id']) ?></td>
                            <td><?= esc($product['name']) ?></td>

                            <td>
                                <?php if (!empty($product['image'])): ?>
                                    <img
                                        src="<?= base_url('uploads/products/' . rawurlencode($product['image'])) ?>"
                                        width="60"
                                        height="60"
                                        alt="<?= esc($product['name']) ?>"
                                        style="object-fit:cover;">
                                <?php else: ?>
                                    No Image
                                <?php endif; ?>
                            </td>

                            <td>₱<?= number_format((float) $product['price'], 2) ?></td>
                            <td><?= esc($product['stock_quantity']) ?></td>

                            <td>
                                <form
                                    action="<?= site_url('products/restore/' . $product['id']) ?>"
                                    method="post">

                                    <?= csrf_field() ?>

                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="fas fa-undo mr-1"></i>
                                        Restore
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center">
                            No archived products found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

<?= view('layouts/footer') ?>
