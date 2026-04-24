<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-0">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h3 mb-0 text-gray-800">Coupon Management</h2>
            <p class="text-muted small mb-0">Create and manage discount codes for your customers.</p>
        </div>
        <a href="<?= base_url('admin/coupons/create') ?>" class="btn btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Create New Coupon
        </a>
    </div>

    <!-- Coupon Stats Row -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm border-left-primary h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Active Coupons</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">12</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm border-left-success h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Savings Given</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">₹45,200</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm border-left-warning h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Expired Soon</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">3</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Coupons Table Card -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 border-0">Coupon Code</th>
                            <th class="border-0">Discount</th>
                            <th class="border-0">Min. Purchase</th>
                            <th class="border-0">Usage Limit</th>
                            <th class="border-0">Expiry</th>
                            <th class="border-0 text-center">Status</th>
                            <th class="border-0 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark fs-6">SUMMER2026</div>
                                <div class="text-xs text-muted text-uppercase">Summer Sale</div>
                            </td>
                            <td>
                                <div class="badge bg-primary-soft text-primary px-3">20% OFF</div>
                            </td>
                            <td>₹1,500</td>
                            <td>
                                <div class="text-xs">45 / 100 used</div>
                                <div class="progress mt-1" style="height: 4px; width: 100px;">
                                    <div class="progress-bar bg-primary" style="width: 45%"></div>
                                </div>
                            </td>
                            <td><span class="small">June 30, 2026</span></td>
                            <td class="text-center">
                                <span class="badge bg-success-soft text-success px-3">Active</span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></button>
                                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark fs-6">WELCOME500</div>
                                <div class="text-xs text-muted text-uppercase">New User Offer</div>
                            </td>
                            <td>
                                <div class="badge bg-success-soft text-success px-3">₹500 OFF</div>
                            </td>
                            <td>₹2,500</td>
                            <td>
                                <div class="text-xs">Unlimited</div>
                            </td>
                            <td><span class="small text-muted">No Expiry</span></td>
                            <td class="text-center">
                                <span class="badge bg-success-soft text-success px-3">Active</span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></button>
                                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark fs-6">EXPIRED10</div>
                                <div class="text-xs text-muted text-uppercase">Flash Sale</div>
                            </td>
                            <td>
                                <div class="badge bg-secondary-soft text-secondary px-3">10% OFF</div>
                            </td>
                            <td>₹500</td>
                            <td>
                                <div class="text-xs">100 / 100 used</div>
                                <div class="progress mt-1" style="height: 4px; width: 100px;">
                                    <div class="progress-bar bg-secondary" style="width: 100%"></div>
                                </div>
                            </td>
                            <td><span class="small text-danger">Expired</span></td>
                            <td class="text-center">
                                <span class="badge bg-secondary-soft text-secondary px-3">Inactive</span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></button>
                                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .border-left-primary { border-left: 0.25rem solid #4e73df !important; }
    .border-left-success { border-left: 0.25rem solid #1cc88a !important; }
    .border-left-warning { border-left: 0.25rem solid #f6c23e !important; }
    .bg-primary-soft { background-color: rgba(78, 115, 223, 0.1) !important; }
    .bg-success-soft { background-color: rgba(28, 200, 138, 0.1) !important; }
    .bg-secondary-soft { background-color: rgba(133, 135, 150, 0.1) !important; }
    .text-xs { font-size: .75rem; }
</style>

<?= $this->endSection() ?>
