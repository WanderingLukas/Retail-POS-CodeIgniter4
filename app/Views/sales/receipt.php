
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Receipt #<?= esc($sale['id']) ?></title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #222;
        }

        .receipt {
            width: 300px;
            max-width: 100%;
            margin: 0 auto;
            padding: 15px;
            border: 1px dashed #888;
        }

        h2, .center {
            text-align: center;
        }

        .row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin: 8px 0;
        }

        .row span:last-child {
            text-align: right;
        }

        hr {
            border: 0;
            border-top: 1px dashed #888;
        }

        .total {
            font-size: 18px;
            font-weight: bold;
        }

        .buttons {
            text-align: center;
            margin-top: 20px;
        }

        button, .back {
            padding: 10px 15px;
            cursor: pointer;
        }

        @media print {
            .buttons {
                display: none;
            }

            body {
                margin: 0;
            }

            .receipt {
                border: none;
            }
        }
    </style>
</head>
<body>

<div class="receipt">

    <h2>POS SYSTEM</h2>
    <p class="center">Official Sales Receipt</p>

    <hr>

    <p>Receipt #: <?= esc($sale['id']) ?></p>
    <p>Date: <?= esc($sale['created_at']) ?></p>
    <p>Cashier: <?= esc($sale['staff_name']) ?></p>
    <p>
        Customer:
        <?= esc($sale['customer_name'] ?? 'Walk-in Customer') ?>
    </p>

    <hr>

    <div class="row">
        <strong>Product</strong>
        <strong>Amount</strong>
    </div>

    <div class="row">
        <span>
            <?= esc($sale['product_name']) ?>
            x <?= esc($sale['quantity']) ?>
        </span>

        <span>
            PHP <?= number_format((float) $sale['total_price'], 2) ?>
        </span>
    </div>

    <hr>

    <div class="row total">
        <span>TOTAL</span>
        <span>
            PHP <?= number_format((float) $sale['total_price'], 2) ?>
        </span>
    </div>

    <hr>

    <p class="center">Thank you for your purchase!</p>

</div>

<div class="buttons">
    <button onclick="window.print()">Print Receipt</button>

    <a href="<?= site_url('sales') ?>" class="back">
        Back to Sales History
    </a>
</div>

</body>
</html>
