<?= $this->extend('account/layout') ?>

<?= $this->section('account_content') ?>

<div class="mb-4">
    <h3 class="fw-bold">Account Settings</h3>
    <p class="text-muted">Manage your personal information, security, and addresses.</p>
</div>

<!-- Personal Information -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3 border-bottom">
        <h5 class="fw-bold mb-0">Personal Information</h5>
    </div>
    <div class="card-body p-4">
        <form>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Full Name</label>
                    <input type="text" class="form-control bg-light border-0 py-2" value="John Doe">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Email Address</label>
                    <input type="email" class="form-control bg-light border-0 py-2" value="john@example.com">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Phone Number</label>
                    <input type="tel" class="form-control bg-light border-0 py-2" value="+91 98765 43210">
                </div>
            </div>
            <button class="btn btn-primary mt-4 px-4">Update Profile</button>
        </form>
    </div>
</div>

<!-- Password Change -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3 border-bottom">
        <h5 class="fw-bold mb-0">Security</h5>
    </div>
    <div class="card-body p-4">
        <form>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Current Password</label>
                    <input type="password" class="form-control bg-light border-0 py-2" placeholder="••••••••">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">New Password</label>
                    <input type="password" class="form-control bg-light border-0 py-2" placeholder="••••••••">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Confirm Password</label>
                    <input type="password" class="form-control bg-light border-0 py-2" placeholder="••••••••">
                </div>
            </div>
            <button class="btn btn-dark mt-4 px-4">Change Password</button>
        </form>
    </div>
</div>

<!-- Address Book -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">Shipping Addresses</h5>
        <button class="btn btn-sm btn-outline-primary"><i class="fas fa-plus"></i> Add New</button>
    </div>
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-6">
                <div class="p-3 border rounded shadow-sm bg-light position-relative">
                    <span class="badge bg-primary position-absolute top-0 end-0 m-3 fw-normal">Default</span>
                    <h6 class="fw-bold mb-2">Home Address</h6>
                    <p class="small text-muted mb-0">123, Maple Avenue, Sector 4,<br>Rohini, New Delhi - 110085<br>India</p>
                    <div class="mt-3">
                        <button class="btn btn-sm btn-link text-decoration-none p-0 me-2">Edit</button>
                        <button class="btn btn-sm btn-link text-decoration-none text-danger p-0">Delete</button>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 border rounded shadow-sm hover-light cursor-pointer d-flex align-items-center justify-content-center" style="min-height: 120px;">
                    <div class="text-center text-muted">
                        <i class="fas fa-plus-circle fa-2x mb-2"></i>
                        <div class="small">Add New Address</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
