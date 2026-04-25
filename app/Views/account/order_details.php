<?= $this->extend('account/layout') ?>

<?= $this->section('account_content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Order Details</h3>
        <p class="text-muted small mb-0">Order ID: <span class="text-primary fw-bold"><?= $order['order_number'] ?></span> | Placed on <?= date('M d, Y', strtotime($order['created_at'])) ?></p>
    </div>
    <div class="btn-group">
        <a href="<?= base_url('account/orders') ?>" class="btn btn-light rounded-pill px-4 me-2">Back to Orders</a>
        <a href="<?= base_url('account/orders/invoice/' . $order['id']) ?>" target="_blank" class="btn btn-primary rounded-pill px-4">Download Invoice</a>
    </div>
</div>

<div class="row g-4">
    <!-- Order Items -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3 px-4 border-bottom">
                <h6 class="fw-bold mb-0">Products in this Order</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3 small text-uppercase text-muted">Product</th>
                                <th class="py-3 small text-uppercase text-muted">Price</th>
                                <th class="py-3 small text-uppercase text-muted text-center">Qty</th>
                                <th class="pe-4 py-3 small text-uppercase text-muted text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                            <tr>
                                <td class="ps-4 py-3">
                                    <h6 class="fw-bold mb-0 small"><?= esc($item['product_name']) ?></h6>
                                </td>
                                <td class="small">₹<?= number_format($item['unit_price'], 2) ?></td>
                                <td class="text-center small"><?= $item['qty'] ?></td>
                                <td class="pe-4 text-end fw-bold small">₹<?= number_format($item['total_price'], 2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <h6 class="fw-bold mb-3">Shipping Address</h6>
                        <div class="p-3 bg-light rounded-3">
                            <?php if (!empty($address)): ?>
                                <p class="fw-bold mb-1"><?= esc($address['name'] ?? 'N/A') ?></p>
                                <p class="text-muted small mb-1"><?= esc($address['line1'] ?? 'N/A') ?></p>
                                <?php if (!empty($address['line2'])): ?>
                                    <p class="text-muted small mb-1"><?= esc($address['line2']) ?></p>
                                <?php endif; ?>
                                <p class="text-muted small mb-1"><?= esc($address['city'] ?? '') ?>, <?= esc($address['state'] ?? '') ?> - <?= esc($address['postal_code'] ?? '') ?></p>
                                <p class="text-muted small mb-0 fw-bold mt-2"><i class="fas fa-phone-alt me-2"></i> <?= esc($address['phone'] ?? 'N/A') ?></p>
                            <?php else: ?>
                                <p class="text-muted small mb-0 font-italic">No address information available.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-bold mb-3">Order Status History</h6>
                        <div class="timeline ps-3 border-start">
                            <div class="mb-3 position-relative">
                                <div class="bg-success rounded-circle position-absolute" style="width: 12px; height: 12px; left: -22px; top: 4px;"></div>
                                <p class="small mb-0 fw-bold text-capitalize"><?= $order['status'] ?></p>
                                <p class="text-muted extra-small mb-0"><?= date('M d, Y h:i A', strtotime($order['created_at'])) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Summary -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3 px-4 border-bottom">
                <h6 class="fw-bold mb-0">Order Summary</h6>
            </div>
            <div class="card-body p-4">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal</span>
                    <span class="fw-bold">₹<?= number_format($order['subtotal'] ?? 0, 2) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Shipping</span>
                    <span class="fw-bold"><?= ($order['shipping'] ?? 0) > 0 ? '₹' . number_format($order['shipping'], 2) : '<span class="text-success">Free</span>' ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Tax (GST)</span>
                    <span class="fw-bold">₹<?= number_format($order['tax'] ?? 0, 2) ?></span>
                </div>
                <hr class="my-3">
                <div class="d-flex justify-content-between mb-3">
                    <h5 class="fw-bold">Total</h5>
                    <h5 class="fw-bold text-primary">₹<?= number_format($order['total'], 2) ?></h5>
                </div>
                <div class="p-3 bg-light rounded-3 text-center">
                    <small class="text-muted text-uppercase fw-bold d-block mb-1">Payment Method</small>
                    <span class="fw-bold"><?= str_replace('Payment Method: ', '', $order['notes'] ?? 'Not specified') ?></span>
                </div>
            </div>
        </div>

        <div class="alert alert-primary rounded-4 border-0 p-4 mb-0 shadow-sm">
            <h6 class="fw-bold mb-2">Need help?</h6>
            <p class="small mb-3">If you have any issues with your order, please contact our 24/7 support team.</p>
            <a href="<?= base_url('about') ?>" class="btn btn-primary w-100 rounded-pill">Contact Support</a>
        </div>
    </div>
</div>

<style>
    .extra-small { font-size: 0.75rem; }
    .timeline { border-width: 2px !important; border-color: #f1f3f9 !important; }
</style>

<?= $this->endSection() ?>
