<?= $this->extend('account/layout') ?>

<?= $this->section('account_content') ?>

<div class="mb-4">
    <h3 class="fw-bold">Account Settings</h3>
    <p class="text-muted">Manage your personal information, security, and addresses.</p>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success border-0 shadow-sm mb-4">
        <i class="fas fa-check-circle me-2"></i> <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger border-0 shadow-sm mb-4">
        <i class="fas fa-exclamation-circle me-2"></i> <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger border-0 shadow-sm mb-4">
        <ul class="mb-0">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- Personal Information -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3 border-bottom">
        <h5 class="fw-bold mb-0">Personal Information</h5>
    </div>
    <div class="card-body p-4">
        <form action="<?= base_url('account/update-profile') ?>" method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Full Name</label>
                    <input type="text" name="name" class="form-control bg-light border-0 py-2" value="<?= esc($user['name'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Email Address</label>
                    <input type="email" name="email" class="form-control bg-light border-0 py-2" value="<?= esc($user['email'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Phone Number</label>
                    <input type="tel" name="phone" class="form-control bg-light border-0 py-2" value="<?= esc($user['phone'] ?? '') ?>">
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-4 px-4">Update Profile</button>
        </form>
    </div>
</div>

<!-- Password Change -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3 border-bottom">
        <h5 class="fw-bold mb-0">Security</h5>
    </div>
    <div class="card-body p-4">
        <form action="<?= base_url('account/update-password') ?>" method="POST">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Current Password</label>
                    <input type="password" name="current_password" class="form-control bg-light border-0 py-2" placeholder="••••••••">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">New Password</label>
                    <input type="password" name="new_password" class="form-control bg-light border-0 py-2" placeholder="••••••••">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Confirm Password</label>
                    <input type="password" name="confirm_password" class="form-control bg-light border-0 py-2" placeholder="••••••••">
                </div>
            </div>
            <button type="submit" class="btn btn-dark mt-4 px-4">Change Password</button>
        </form>
    </div>
</div>

<!-- Address Book -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">Shipping Addresses</h5>
        <a href="<?= base_url('account/address/create') ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-plus"></i> Add New</a>
    </div>
    <div class="card-body p-4">
        <div class="row g-3">
            <?php if (empty($addresses)): ?>
                <div class="col-12 text-center py-4">
                    <p class="text-muted mb-0">No shipping addresses saved yet.</p>
                </div>
            <?php else: ?>
                <?php foreach ($addresses as $addr): ?>
                <div class="col-md-6">
                    <div class="p-3 border rounded shadow-sm bg-light position-relative h-100">
                        <?php if ($addr['is_default']): ?>
                            <span class="badge bg-primary position-absolute top-0 end-0 m-3 fw-normal">Default</span>
                        <?php endif; ?>
                        <h6 class="fw-bold mb-2"><?= esc($addr['name']) ?></h6>
                        <p class="small text-muted mb-0">
                            <?= esc($addr['line1']) ?><?= !empty($addr['line2']) ? ', ' . esc($addr['line2']) : '' ?><br>
                            <?= esc($addr['city']) ?>, <?= esc($addr['state']) ?> - <?= esc($addr['postal_code']) ?><br>
                            <?= esc($addr['country']) ?>
                        </p>
                        <div class="mt-3">
                            <a href="<?= base_url('account/address/edit/' . $addr['id']) ?>" class="btn btn-sm btn-link text-decoration-none p-0 me-2">Edit</a>
                            <a href="<?= base_url('account/address/delete/' . $addr['id']) ?>" class="btn btn-sm btn-link text-decoration-none text-danger p-0" onclick="return confirm('Delete this address?')">Delete</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
            
            <div class="col-md-6">
                <a href="<?= base_url('account/address/create') ?>" class="text-decoration-none">
                    <div class="p-3 border border-dashed rounded shadow-sm hover-light cursor-pointer d-flex align-items-center justify-content-center h-100" style="min-height: 120px;">
                        <div class="text-center text-muted">
                            <i class="fas fa-plus-circle fa-2x mb-2"></i>
                            <div class="small">Add New Address</div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
