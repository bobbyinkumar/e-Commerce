<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-0">
    <div class="mb-4">
        <a href="<?= base_url('admin/coupons') ?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back to List</a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0 fw-bold">Create New Coupon</h5>
                </div>
                <div class="card-body p-4">
                    <form>
                        <!-- Basic Info -->
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Coupon Code</label>
                                <input type="text" class="form-control bg-light border-0 py-2" placeholder="e.g. SUMMER2026" required>
                                <small class="text-muted">Users will enter this code at checkout.</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Coupon Name</label>
                                <input type="text" class="form-control bg-light border-0 py-2" placeholder="e.g. Seasonal Summer Sale">
                            </div>
                        </div>

                        <!-- Discount Config -->
                        <div class="row mb-4">
                            <div class="col-md-4 mb-3">
                                <label class="form-label small fw-bold">Discount Type</label>
                                <select class="form-select bg-light border-0 py-2">
                                    <option value="percentage">Percentage (%)</option>
                                    <option value="fixed">Fixed Amount (₹)</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label small fw-bold">Discount Value</label>
                                <input type="number" class="form-control bg-light border-0 py-2" placeholder="0">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label small fw-bold">Minimum Purchase (₹)</label>
                                <input type="number" class="form-control bg-light border-0 py-2" placeholder="0">
                            </div>
                        </div>

                        <!-- Limits & Expiry -->
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Usage Limit (Total)</label>
                                <input type="number" class="form-control bg-light border-0 py-2" placeholder="Leave empty for unlimited">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Expiry Date</label>
                                <input type="date" class="form-control bg-light border-0 py-2">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold">Coupon Description</label>
                            <textarea class="form-control bg-light border-0" rows="3" placeholder="Tell users what this coupon is for..."></textarea>
                        </div>

                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" id="isActive" checked>
                            <label class="form-check-label fw-bold" for="isActive">Active Status</label>
                        </div>

                        <div class="pt-3 border-top">
                            <button type="submit" class="btn btn-primary px-5 py-2">Create Coupon</button>
                            <button type="reset" class="btn btn-link text-muted text-decoration-none">Reset Form</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
