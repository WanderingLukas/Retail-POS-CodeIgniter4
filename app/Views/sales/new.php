<?= view('layouts/header', ['title' => 'Cashier Checkout']) ?>

<h1 class="h3 mb-4 text-gray-800">
    Cashier Checkout
</h1>

    <a href="<?= site_url('sales') ?>"
       class="btn btn-secondary mb-4">
        Back to Sales History
    </a>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?php $errors = session()->getFlashdata('errors') ?? []; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <div><?= esc($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="<?= site_url('sales/create') ?>"
                  method="post">

                <?= csrf_field() ?>

                <!-- Product Selection -->
                <div class="mb-3">
                    <label for="product_id" class="form-label">
                        Select Product
                    </label>

                    <select name="product_id"
                            id="product_id"
                            class="form-control"
                            required>

                        <option value="">-- Choose Product --</option>

                        <?php foreach ($products as $product): ?>
                            <option
                                value="<?= esc($product['id']) ?>"
                                data-price="<?= esc($product['price']) ?>"
                                data-stock="<?= esc($product['stock_quantity']) ?>"
                                <?= (string) old('product_id') === (string) $product['id'] ? 'selected' : '' ?>>

                                <?= esc($product['name']) ?>
                                - ₱<?= number_format((float) $product['price'], 2) ?>
                                (Stock: <?= esc($product['stock_quantity']) ?>)

                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <!-- Customer Selection -->
                <div class="mb-3">
                    <label for="customer_id" class="form-label">
                        Customer
                    </label>

                    <select name="customer_id"
                            id="customer_id"
                            class="form-control">

                        <option value="">
                            Walk-in Customer (No Account)
                        </option>

                        <?php foreach ($customers as $customer): ?>
                            <option
                                value="<?= esc($customer['id']) ?>"
                                <?= (string) old('customer_id') === (string) $customer['id'] ? 'selected' : '' ?>>
                                <?= esc($customer['full_name']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>

                    <small class="text-muted">
                        Leave as Walk-in Customer if the buyer has no account.
                    </small>
                </div>

                <!-- Quantity -->
                <div class="mb-3">
                    <label for="quantity" class="form-label">
                        Quantity
                    </label>

                    <input type="number"
                           name="quantity"
                           id="quantity"
                           class="form-control"
                           min="1"
                           step="1"
                           value="<?= esc(old('quantity', '1')) ?>"
                           required>
                </div>

                <div id="stockWarning" class="alert alert-danger" role="alert" aria-live="polite" style="display: none;"></div>

                <!-- Sale Summary -->
                <div class="alert alert-info">
                    <p class="mb-1">
                        Available Stock:
                        <strong id="availableStock">-</strong>
                    </p>

                    <p class="mb-0">
                        Estimated Total:
                        <strong id="totalPrice">₱0.00</strong>
                    </p>
                </div>

                <button type="submit"
                        id="submitSale"
                        class="btn btn-success">
                    Complete Sale
                </button>

            </form>
        </div>
    </div>
        

<script>
const productSelect = document.getElementById('product_id');
const quantityInput = document.getElementById('quantity');
const availableStock = document.getElementById('availableStock');
const totalPrice = document.getElementById('totalPrice');
const submitButton = document.getElementById('submitSale');
const stockWarning = document.getElementById('stockWarning');

function updateSaleSummary() {
    const selected = productSelect.selectedOptions[0];

    const price = Number(selected?.dataset.price || 0);
    const stock = Number(selected?.dataset.stock || 0);
    const quantity = Number(quantityInput.value);
    stockWarning.style.display = 'none';
    stockWarning.textContent = '';

    if (!productSelect.value) {
        availableStock.textContent = '-';
        totalPrice.textContent = '₱0.00';
        submitButton.disabled = true;
        return;
    }

    availableStock.textContent = stock;

    const validQuantity =
        Number.isInteger(quantity) &&
        quantity > 0 &&
        quantity <= stock;

    if (Number.isInteger(quantity) && quantity > stock) {
        stockWarning.textContent = `Insufficient stock! Only ${stock} unit${stock === 1 ? '' : 's'} available. You requested ${quantity}. Please reduce the quantity.`;
        stockWarning.style.display = 'block';
    }

    const total = price * (validQuantity ? quantity : 0);

    totalPrice.textContent = '₱' + total.toLocaleString('en-PH', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

    submitButton.disabled = !validQuantity;
}

productSelect.addEventListener('change', updateSaleSummary);
quantityInput.addEventListener('input', updateSaleSummary);

updateSaleSummary();
</script>

<?= view('layouts/footer') ?>