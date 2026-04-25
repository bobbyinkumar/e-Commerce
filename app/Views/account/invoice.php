<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice - <?= $order['order_number'] ?></title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; line-height: 1.5; margin: 0; padding: 40px; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0, 0, 0, .15); }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 20px; margin-bottom: 20px; }
        .logo { font-size: 24px; font-weight: bold; color: #4e73df; }
        .details { display: flex; justify-content: space-between; margin-bottom: 40px; }
        .details div { flex: 1; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background: #f8f9fc; text-align: left; padding: 12px; border-bottom: 1px solid #eee; font-size: 14px; }
        td { padding: 12px; border-bottom: 1px solid #eee; font-size: 14px; }
        .total-section { text-align: right; margin-top: 20px; }
        .total-row { display: flex; justify-content: flex-end; gap: 20px; margin-bottom: 5px; }
        .total-label { color: #666; }
        .total-value { font-weight: bold; min-width: 100px; }
        .grand-total { font-size: 18px; color: #4e73df; margin-top: 10px; padding-top: 10px; border-top: 2px solid #eee; }
        .footer { margin-top: 50px; text-align: center; color: #999; font-size: 12px; border-top: 1px solid #eee; padding-top: 20px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: right; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #4e73df; color: white; border: none; border-radius: 5px; cursor: pointer;">Print Invoice</button>
    </div>

    <div class="invoice-box">
        <div class="header">
            <div class="logo text-primary">E-COM</div>
            <div style="text-align: right;">
                <h2 style="margin: 0;">INVOICE</h2>
                <small>#<?= $order['order_number'] ?></small>
            </div>
        </div>

        <div class="details">
            <div>
                <strong>Billed To:</strong><br>
                <?php if (!empty($address) && is_array($address)): ?>
                    <?= esc($address['name'] ?? 'N/A') ?><br>
                    <?= esc($address['line1'] ?? 'N/A') ?><br>
                    <?php if(!empty($address['line2'])): ?><?= esc($address['line2']) ?><br><?php endif; ?>
                    <?= esc($address['city'] ?? '') ?>, <?= esc($address['state'] ?? '') ?> - <?= esc($address['postal_code'] ?? '') ?><br>
                    Phone: <?= esc($address['phone'] ?? 'N/A') ?>
                <?php else: ?>
                    No address info available.
                <?php endif; ?>
            </div>
            <div style="text-align: right;">
                <strong>Order Info:</strong><br>
                Order Date: <?= date('M d, Y', strtotime($order['created_at'])) ?><br>
                Payment: <?= str_replace('Payment Method: ', '', $order['notes'] ?? 'Not specified') ?><br>
                Status: <?= ucfirst($order['status']) ?>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Item Description</th>
                    <th>Price</th>
                    <th style="text-align: center;">Qty</th>
                    <th style="text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= esc($item['product_name']) ?></td>
                    <td>₹<?= number_format($item['unit_price'], 2) ?></td>
                    <td style="text-align: center;"><?= $item['qty'] ?></td>
                    <td style="text-align: right;">₹<?= number_format($item['total_price'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="total-section">
            <div class="total-row">
                <span class="total-label">Subtotal:</span>
                <span class="total-value">₹<?= number_format($order['subtotal'] ?? 0, 2) ?></span>
            </div>
            <div class="total-row">
                <span class="total-label">Shipping:</span>
                <span class="total-value">₹<?= number_format($order['shipping'] ?? 0, 2) ?></span>
            </div>
            <div class="total-row">
                <span class="total-label">Tax (GST):</span>
                <span class="total-value">₹<?= number_format($order['tax'] ?? 0, 2) ?></span>
            </div>
            <div class="total-row grand-total">
                <span class="total-label" style="color: #4e73df;">Grand Total:</span>
                <span class="total-value">₹<?= number_format($order['total'] ?? 0, 2) ?></span>
            </div>
        </div>

        <div class="footer">
            Thank you for shopping with E-COM!<br>
            This is a computer-generated invoice.
        </div>
    </div>
</body>
</html>
