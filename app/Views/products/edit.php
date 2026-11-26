
<?= view('layouts/header', ['title' => 'Edit Product']) ?>

<h1 class="h3 mb-4 text-gray-800">
    Edit Product
</h1>

<a href="<?= site_url('products') ?>"
   class="btn btn-secondary mb-4">
    <i class="fas fa-arrow-left mr-1"></i>
    Back to Products
</a>

<?php $errors = session()->getFlashdata('errors') ?? []; ?>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <strong>Please correct the following errors:</strong>
        <ul class="mb-0 mt-2">
            <?php foreach ($errors as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- Edit Product Card -->
<div class="card shadow mb-4">

    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-edit mr-1"></i>
            Edit Product Information
        </h6>
    </div>

    <div class="card-body">

        <form action="<?= site_url('products/update/' . $product['id']) ?>"
              method="post"
              enctype="multipart/form-data">

            <?= csrf_field() ?>

            <!-- Product Name -->
            <div class="form-group">
                <label for="name">Product Name</label>

                <input type="text"
                       id="name"
                       name="name"
                       class="form-control"
                       value="<?= esc(old('name', $product['name'])) ?>"
                       maxlength="100"
                       required>
            </div>

            <!-- Product Category -->
            <div class="form-group">
                <label for="category">Category</label>
                <select name="category" id="category"
                        class="form-control" required>
                    <option value="">Select Category</option>

                    <?php foreach ([
                        'Beverages',
                        'Food & Snacks',
                        'Personal Care',
                        'Household',
                        'Others'
                    ] as $category): ?>

                        <option value="<?= esc($category) ?>"
                            <?= old('category', $product['category'] ?? 'Others') === $category
                                ? 'selected' : '' ?>>
                            <?= esc($category) ?>
                        </option>

                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Price -->
            <div class="form-group">
                <label for="price">Price (PHP)</label>

                <input type="number"
                       id="price"
                       name="price"
                       class="form-control"
                       step="0.01"
                       min="0"
                       value="<?= esc(old('price', $product['price'])) ?>"
                       required>
            </div>

            <!-- Stock Quantity -->
            <div class="form-group">
                <label for="stock_quantity">Stock Quantity</label>

                <input type="number"
                       id="stock_quantity"
                       name="stock_quantity"
                       class="form-control"
                       min="0"
                       step="1"
                       value="<?= esc(old('stock_quantity', $product['stock_quantity'])) ?>"
                       required>
            </div>

            <!-- Product Image -->
            <div class="form-group">
                <label>Current Product Image</label>

                <div class="mb-3">
                    <?php if (!empty($product['image'])): ?>

                        <img
                            src="<?= base_url('uploads/products/' . rawurlencode($product['image'])) ?>"
                            alt="<?= esc($product['name']) ?>"
                            width="120"
                            height="120"
                            class="img-thumbnail"
                            style="object-fit: cover;">

                    <?php else: ?>

                        <div class="text-muted">
                            <i class="fas fa-image mr-1"></i>
                            No image uploaded.
                        </div>

                    <?php endif; ?>
                </div>

                <label for="image">Replace Product Image (Optional)</label>

                <input type="file"
                       id="image"
                       name="image"
                       class="form-control-file"
                       accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                <small class="form-text text-muted">
                    Leave empty to keep the current image.
                    JPG, PNG, or WebP only. Maximum 2 MB.
                </small>
            </div>

            <hr>

            <!-- Action Buttons -->
            <button type="submit"
                    class="btn btn-primary">
                <i class="fas fa-save mr-1"></i>
                Update Product
            </button>

            <a href="<?= site_url('products') ?>"
               class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>
</div>

<?= view('layouts/footer') ?>
