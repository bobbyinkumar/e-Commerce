<?= $this->extend('account/layout') ?>

<?= $this->section('account_content') ?>

<div class="mb-4">
    <h3 class="fw-bold">Welcome back, <?= session()->get('user_name') ?>!</h3>
    <p class="text-muted">From your account dashboard you can view your recent orders, manage your shipping and billing addresses, and edit your password and account details.</p>
</div>


<!-- Stats Overview -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 bg-white h-100">
            <div class="d-flex align-items-center">
                <div class="bg-primary-soft text-primary rounded-circle p-3 me-3">
                    <i class="fas fa-shopping-bag fa-lg"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0">12</h4>
                    <p class="text-muted small mb-0">Total Orders</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 bg-white h-100">
            <div class="d-flex align-items-center">
                <div class="bg-success-soft text-success rounded-circle p-3 me-3">
                    <i class="fas fa-truck fa-lg"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0">2</h4>
                    <p class="text-muted small mb-0">Pending Shipment</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 bg-white h-100">
            <div class="d-flex align-items-center">
                <div class="bg-danger-soft text-danger rounded-circle p-3 me-3">
                    <i class="fas fa-heart fa-lg"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-0">8</h4>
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
                        <th class="ps-4">Order ID</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="ps-4 fw-bold">#ORD-1025</td>
                        <td>Apr 23, 2026</td>
                        <td><span class="badge bg-success-soft text-success px-3 py-2 fw-normal">Delivered</span></td>
                        <td>₹1,200</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-primary px-3">View</button>
                        </td>
                    </tr>
                    <tr>
                        <td class="ps-4 fw-bold">#ORD-1024</td>
                        <td>Apr 22, 2026</td>
                        <td><span class="badge bg-warning-soft text-warning px-3 py-2 fw-normal">Processing</span></td>
                        <td>₹850</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-primary px-3">View</button>
                        </td>
                    </tr>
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

<?= $this->endSection() ?>
