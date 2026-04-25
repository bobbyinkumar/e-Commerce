<?= $this->extend('account/layout') ?>

<?= $this->section('account_content') ?>

<div class="mb-4">
    <h3 class="fw-bold">Welcome back, <?= session()->get('user_name') ?>!</h3>
    <p class="text-muted">From your account dashboard you can view your recent orders, manage your shipping and billing addresses, and edit your password and account details.</p>
</div>


<!-- Stats Overview -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3 bg-white h-100">
            <div class="d-flex align-items-center">
                <div class="bg-primary-soft text-primary rounded-circle p-3 me-3">
                    <i class="fas fa-shopping-bag fa-lg"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0"><?= $totalOrders ?></h4>
                    <p class="text-muted small mb-0">Total Orders</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3 bg-white h-100">
            <div class="d-flex align-items-center">
                <div class="bg-success-soft text-success rounded-circle p-3 me-3">
                    <i class="fas fa-truck fa-lg"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0"><?= $pendingOrders ?></h4>
                    <p class="text-muted small mb-0">Pending Shipment</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3 bg-white h-100">
            <div class="d-flex align-items-center">
                <div class="bg-warning-soft text-warning rounded-circle p-3 me-3">
                    <i class="fas fa-wallet fa-lg"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0">₹<?= number_format($walletBalance, 2) ?></h4>
                    <p class="text-muted small mb-0">Wallet Balance</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3 bg-white h-100">
            <div class="d-flex align-items-center">
                <div class="bg-danger-soft text-danger rounded-circle p-3 me-3">
                    <i class="fas fa-heart fa-lg"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0"><?= $wishlistItems ?></h4>
                    <p class="text-muted small mb-0">In Wishlist</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">Recent Orders</h5>
        <a href="<?= base_url('account/orders') ?>" class="btn btn-sm btn-link text-decoration-none">View All</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 border-0">Order ID</th>
                        <th class="border-0">Date</th>
                        <th class="border-0">Status</th>
                        <th class="border-0">Total</th>
                        <th class="text-center border-0">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recentOrders)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted small">No orders found yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recentOrders as $order): ?>
                        <tr>
                            <td class="ps-4 fw-bold text-primary"><?= $order['order_number'] ?></td>
                            <td class="small"><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                            <td>
                                <?php 
                                    $statusClass = 'bg-secondary';
                                    if ($order['status'] == 'completed' || $order['status'] == 'paid' || $order['status'] == 'delivered') $statusClass = 'bg-success';
                                    elseif ($order['status'] == 'pending') $statusClass = 'bg-warning';
                                    elseif ($order['status'] == 'processing' || $order['status'] == 'shipped') $statusClass = 'bg-info';
                                    elseif ($order['status'] == 'cancelled') $statusClass = 'bg-danger';
                                ?>
                                <span class="badge <?= $statusClass ?>-soft text-<?= str_replace('bg-', '', $statusClass) ?> px-3 py-2 fw-normal text-capitalize"><?= $order['status'] ?></span>
                            </td>
                            <td class="fw-bold small">₹<?= number_format($order['total'], 2) ?></td>
                            <td class="text-center">
                                <a href="<?= base_url('account/orders/view/' . $order['id']) ?>" class="btn btn-sm btn-outline-primary px-3 rounded-pill">View</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .bg-primary-soft { background-color: rgba(78, 115, 223, 0.1); }
    .bg-success-soft { background-color: rgba(28, 200, 138, 0.1); }
    .bg-danger-soft { background-color: rgba(231, 74, 59, 0.1); }
    .bg-warning-soft { background-color: rgba(246, 194, 62, 0.1); }
</style>

<style>
    .bg-primary-soft { background-color: rgba(78, 115, 223, 0.1); }
    .bg-success-soft { background-color: rgba(28, 200, 138, 0.1); }
    .bg-warning-soft { background-color: rgba(246, 194, 62, 0.1); }
    .bg-danger-soft { background-color: rgba(231, 74, 59, 0.1); }
    .text-xs { font-size: 0.75rem; }
    .extra-small { font-size: 0.7rem; }
</style>

<?= $this->endSection() ?>
