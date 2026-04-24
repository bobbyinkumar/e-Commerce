<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-0">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h3 mb-0 text-gray-800">Order Management</h2>
            <p class="text-muted small mb-0">Manage and track all customer orders from here.</p>
        </div>
        <div class="btn-group shadow-sm">
            <button class="btn btn-sm btn-outline-secondary"><i class="fas fa-file-export"></i> Export CSV</button>
            <button class="btn btn-sm btn-primary"><i class="fas fa-print"></i> Print Manifest</button>
        </div>
    </div>

    <!-- Order Stats Row -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body py-3">
                    <div class="small opacity-75">All Orders</div>
                    <div class="h4 mb-0"><?= count($orders) ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-warning text-dark">
                <div class="card-body py-3">
                    <div class="small opacity-75">Pending Orders</div>
                    <div class="h4 mb-0">
                        <?= count(array_filter($orders, fn($o) => $o['status'] === 'pending')) ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-info text-white">
                <div class="card-body py-3">
                    <div class="small opacity-75">Processing</div>
                    <div class="h4 mb-0">
                        <?= count(array_filter($orders, fn($o) => $o['status'] === 'processing')) ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-success text-white">
                <div class="card-body py-3">
                    <div class="small opacity-75">Completed</div>
                    <div class="h4 mb-0">
                        <?= count(array_filter($orders, fn($o) => $o['status'] === 'completed')) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Table Card -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 border-0">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control bg-light border-0" placeholder="Search orders...">
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 border-0">Order #</th>
                            <th class="border-0">Customer</th>
                            <th class="border-0">Date</th>
                            <th class="border-0">Total</th>
                            <th class="border-0 text-center">Status</th>
                            <th class="border-0 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($orders)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted">No orders found yet.</div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td class="ps-4 font-weight-bold">#<?= esc($order['order_number']) ?></td>
                                    <td>
                                        <div class="fw-bold"><?= esc($order['customer_name'] ?? 'Guest') ?></div>
                                        <div class="text-xs text-muted"><?= esc($order['customer_email'] ?? '') ?></div>
                                    </td>
                                    <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                                    <td>₹<?= number_format($order['total'], 2) ?></td>
                                    <td class="text-center">
                                        <?php 
                                            $badgeClass = 'secondary';
                                            if ($order['status'] === 'pending') $badgeClass = 'warning';
                                            if ($order['status'] === 'completed') $badgeClass = 'success';
                                            if ($order['status'] === 'cancelled') $badgeClass = 'danger';
                                            if ($order['status'] === 'processing') $badgeClass = 'info';
                                        ?>
                                        <span class="badge bg-<?= $badgeClass ?>-soft text-<?= $badgeClass ?> px-3">
                                            <?= ucfirst($order['status']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?= base_url('admin/orders/view/' . $order['id']) ?>" class="btn btn-sm btn-outline-primary px-3">View Details</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white py-3 border-0 d-flex justify-content-between align-items-center">
            <div class="small text-muted">Showing <?= count($orders) ?> orders</div>
            <nav aria-label="Page navigation">
                <ul class="pagination pagination-sm justify-content-end mb-0">
                    <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item"><a class="page-link" href="#">Next</a></li>
                </ul>
            </nav>
        </div>
    </div>
</div>

<style>
    .bg-success-soft { background-color: rgba(28, 200, 138, 0.1) !important; }
    .bg-warning-soft { background-color: rgba(246, 194, 62, 0.1) !important; }
    .bg-danger-soft { background-color: rgba(231, 74, 59, 0.1) !important; }
    .text-xs { font-size: .75rem; }
</style>

<?= $this->endSection() ?>
