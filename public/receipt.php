<?php
    require_once __DIR__ . '/../controllers/OrderController.php';
    require_once __DIR__ . '/../config/helpers.php';

    $id = $_GET['id'];

    $controller = new OrderController();
    $result = $controller->fetchOrderDetails($id);
    $details = $result['data'];

    $itemResult = $controller->fetchOrderItemsbyReference($id);
    $items = $itemResult['data'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt - <?= $details['order_reference'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f5f5;
        }
        .receipt {
            max-width: 800px;
            margin: 30px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
        }
        .receipt-header {
            text-align: center;
            margin-bottom: 20px;
        }
        .receipt-header h4 {
            margin: 0;
        }
        .divider {
            border-top: 2px dashed #ccc;
            margin: 20px 0;
        }
        @media print {
            .no-print {
                display: none;
            }
            body {
                background: #fff;
            }
        }
    </style>
</head>
<body>

<div class="receipt shadow">
    <div class="receipt-header">
        <h4>OFFICIAL RECEIPT</h4>
        <small>Order Reference: <strong><?= $details['order_reference'] ?></strong></small>
    </div>

    <div class="row mb-3">
        <div class="col-6">
            <strong>Student:</strong><br>
            <?= htmlspecialchars($details['profile_firstname'] . " " . $details['profile_lastname']) ?><br>
            <?= htmlspecialchars($details['user_email']) ?><br>
            <?= htmlspecialchars($details['profile_number']) ?>
        </div>
        <div class="col-6 text-end">
            <strong>Date:</strong><br>
            <?= date('F d, Y h:i A', strtotime($details['order_date'])) ?><br>
            <strong>Payment Type:</strong><br>
            <?= ucfirst($details['payment_type']) ?>
        </div>
    </div>

    <div class="divider"></div>

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Product</th>
                <th>Variation</th>
                <th class="text-end">Price</th>
                <th class="text-center">Qty</th>
                <th class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($items as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['product_name']) ?></td>
                <td><?= htmlspecialchars($item['variation_name']) ?></td>
                <td class="text-end">₱<?= number_format($item['price'], 2) ?></td>
                <td class="text-center"><?= $item['quantity'] ?></td>
                <td class="text-end">₱<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" class="text-end">TOTAL</th>
                <th class="text-end text-success">₱<?= number_format($details['total_amount'], 2) ?></th>
            </tr>
        </tfoot>
    </table>

    <div class="divider"></div>

    <div class="row">
        <div class="col-6">
            <strong>Payment Status:</strong>
            <?= $details['payment_status'] ?>
        </div>
        <div class="col-6 text-end">
            <strong>Order Status:</strong>
            <?= $details['order_status'] ?>
        </div>
    </div>

    <p class="mt-3 text-muted">
        Thank you for your order! Please keep this receipt for your records.
    </p>

    <div class="text-center no-print mt-4">
        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer"></i> Print Receipt
        </button>
    </div>
</div>

</body>
</html>
