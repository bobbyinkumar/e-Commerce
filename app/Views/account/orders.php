<?= $this->extend('account/layout') ?>

<?= $this->section('account_content') ?>

<div class="mb-4">
    <h3 class="fw-bold">My Orders</h3>
    <p class="text-muted">Review your order history and track active shipments.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light border-0">
                    <tr>
                        <th class="ps-4 py-3">Order #</th>
                        <th class="py-3">Date</th>
                        <th class="py-3 text-center">Status</th>
                        <th class="py-3">Total Amount</th>
                        <th class="py-3 text-center pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="mb-3 text-muted opacity-25">
                                    <i class="fas fa-box-open fa-4x"></i>
                                </div>
                                <h5 class="fw-bold">No orders found</h5>
                                <p class="text-muted small">You haven't placed any orders yet.</p>
                                <a href="<?= base_url('shop') ?>" class="btn btn-primary rounded-pill px-4">Shop Now</a>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td class="ps-4 py-4 fw-bold text-primary"><?= $order['order_number'] ?></td>
                            <td class="small"><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                            <td class="text-center">
                                <?php 
                                    $statusClass = 'bg-secondary';
                                    if ($order['status'] == 'completed' || $order['status'] == 'paid' || $order['status'] == 'delivered') $statusClass = 'bg-success';
                                    elseif ($order['status'] == 'pending') $statusClass = 'bg-warning';
                                    elseif ($order['status'] == 'processing' || $order['status'] == 'shipped') $statusClass = 'bg-info';
                                    elseif ($order['status'] == 'cancelled') $statusClass = 'bg-danger';
                                ?>
                                <span class="badge <?= $statusClass ?>-soft text-<?= str_replace('bg-', '', $statusClass) ?> px-3 py-2 fw-normal rounded-pill text-capitalize">
                                    <?= $order['status'] ?>
                                </span>
                            </td>
                            <td class="fw-bold small">₹<?= number_format($order['total'], 2) ?></td>
                            <td class="text-center pe-4">
                                <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                                    <a href="<?= base_url('account/orders/view/' . $order['id']) ?>" class="btn btn-sm btn-white border px-3">Details</a>
                                    <a href="<?= base_url('account/orders/invoice/' . $order['id']) ?>" class="btn btn-sm btn-outline-primary border px-3"><i class="fas fa-file-invoice"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if (!empty($pager)): ?>
<div class="mt-4 d-flex justify-content-center">
    <?= $pager->links('orders', 'bs5') ?>
</div>
<?php endif; ?>

<style>
    .btn-white { background: white; color: #555; border-color: #eee !important; }
    .btn-white:hover { background: #f8f9fc; color: #4e73df; }
    .bg-success-soft { background-color: rgba(28, 200, 138, 0.1); }
    .bg-danger-soft { background-color: rgba(231, 74, 59, 0.1); }
    .bg-warning-soft { background-color: rgba(246, 194, 62, 0.1); }
    .bg-info-soft { background-color: rgba(54, 185, 204, 0.1); }
    .bg-secondary-soft { background-color: rgba(133, 135, 150, 0.1); }
</style>

<?= $this->endSection() ?>
