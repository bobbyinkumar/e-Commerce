<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="mb-4">
    <a href="<?= base_url('admin/orders') ?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back to Orders</a>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Order Details: #<?= esc($order['order_number']) ?></h3>
    <div class="btn-group">
        <button class="btn btn-outline-primary btn-sm"><i class="fas fa-print"></i> Print Invoice</button>
        <?php if ($order['status'] === 'pending' || $order['status'] === 'paid'): ?>
            <form action="<?= base_url('admin/orders/update-status/' . $order['id']) ?>" method="POST" class="d-inline">
                <input type="hidden" name="status" value="processing">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-shipping-fast"></i> Process Order</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<div class="row">
    <!-- Left Column: Items and Customer Info -->
    <div class="col-lg-8">
        <!-- Order Items -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white font-weight-bold">Items in Order</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td class="d-flex align-items-center">
                                    <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="fas fa-box text-muted"></i>
                                    </div>
                                    <div>
                                        <div class="small font-weight-bold"><?= esc($item['product_name']) ?></div>
                                        <div class="text-xs text-muted">SKU: <?= esc($item['product_sku'] ?? 'N/A') ?></div>
                                    </div>
                                </td>
                                <td>₹<?= number_format($item['unit_price'], 2) ?></td>
                                <td><?= $item['qty'] ?></td>
                                <td class="text-end font-weight-bold">₹<?= number_format($item['total_price'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="bg-light">
                        <tr>
                            <td colspan="3" class="text-end">Subtotal</td>
                            <td class="text-end font-weight-bold">₹<?= number_format($order['subtotal'] ?? 0, 2) ?></td>
                        </tr>
                        <?php if (($order['discount'] ?? 0) > 0): ?>
                            <tr>
                                <td colspan="3" class="text-end text-success">Discount</td>
                                <td class="text-end font-weight-bold text-success">-₹<?= number_format($order['discount'] ?? 0, 2) ?></td>
                            </tr>
                        <?php endif; ?>
                        <tr>
                            <td colspan="3" class="text-end">Shipping</td>
                            <td class="text-end font-weight-bold">₹<?= number_format($order['shipping'] ?? 0, 2) ?></td>
                        </tr>
                        <tr class="h5">
                            <td colspan="3" class="text-end">Grand Total</td>
                            <td class="text-end font-weight-bold text-primary">₹<?= number_format($order['total'] ?? 0, 2) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Order Info -->
        <div class="card shadow-sm">
            <div class="card-header bg-white font-weight-bold">Additional Information</div>
            <div class="card-body">
                <p class="mb-0"><strong>Notes:</strong> <?= esc($order['notes'] ?: 'No notes provided.') ?></p>
            </div>
        </div>
    </div>

    <!-- Right Column: Shipping & Payment Info -->
    <div class="col-lg-4">
        <!-- Customer Profile -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white font-weight-bold">Customer</div>
            <div class="card-body text-center">
                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                    <i class="fas fa-user fa-2x text-secondary"></i>
                </div>
                <h5 class="mb-0"><?= esc($order['customer_name'] ?? 'User #'.$order['user_id']) ?></h5>
                <p class="text-muted small">Email: <?= esc($order['customer_email'] ?? 'N/A') ?></p>
                <div class="text-start mt-3 border-top pt-3">
                    <p class="mb-0 small"><strong>Phone:</strong> <?= esc($order['customer_phone'] ?? 'N/A') ?></p>
                </div>
            </div>
        </div>

        <!-- Shipping Address -->
        <div class="card shadow-sm mb-4 border-left-info">
            <div class="card-header bg-white font-weight-bold">Shipping Address</div>
            <div class="card-body">
                <?php if (!empty($address)): ?>
                    <p class="mb-1 font-weight-bold"><?= esc($address['name'] ?? 'N/A') ?></p>
                    <p class="mb-1 small"><?= esc($address['line1'] ?? 'N/A') ?></p>
                    <?php if (!empty($address['line2'])): ?>
                        <p class="mb-1 small"><?= esc($address['line2']) ?></p>
                    <?php endif; ?>
                    <p class="mb-1 small"><?= esc($address['city'] ?? '') ?>, <?= esc($address['state'] ?? '') ?> <?= esc($address['postal_code'] ?? '') ?></p>
                    <p class="mb-0 small"><?= esc($address['country'] ?? '') ?></p>
                <?php else: ?>
                    <p class="text-muted">No address details found.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Status Card -->
        <div class="card shadow-sm border-left-primary">
            <div class="card-header bg-white font-weight-bold">Order Status</div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="small">Current Status:</span>
                    <?php 
                        $status = strtolower($order['status'] ?? 'pending');
                        $badgeClass = 'secondary';
                        if ($status === 'pending') $badgeClass = 'warning text-dark';
                        if ($status === 'paid' || $status === 'completed' || $status === 'delivered') $badgeClass = 'success';
                        if ($status === 'processing' || $status === 'shipped') $badgeClass = 'info';
                        if ($status === 'cancelled' || $status === 'failed') $badgeClass = 'danger';
                    ?>
                    <span class="badge bg-<?= $badgeClass ?>"><?= ucfirst($status) ?></span>
                </div>
                <form action="<?= base_url('admin/orders/update-status/' . $order['id']) ?>" method="POST">
                    <select name="status" class="form-select form-select-sm mb-2">
                        <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="paid" <?= $status === 'paid' ? 'selected' : '' ?>>Paid</option>
                        <option value="processing" <?= $status === 'processing' ? 'selected' : '' ?>>Processing</option>
                        <option value="shipped" <?= $status === 'shipped' ? 'selected' : '' ?>>Shipped</option>
                        <option value="completed" <?= $status === 'completed' ? 'selected' : '' ?>>Completed</option>
                        <option value="cancelled" <?= $status === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary w-100">Update Status</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
