<?= $this->extend('account/layout') ?>

<?= $this->section('account_content') ?>

<div class="mb-4 d-flex align-items-center">
    <a href="<?= base_url('account/settings') ?>" class="btn btn-link text-dark p-0 me-3"><i class="fas fa-arrow-left fa-lg"></i></a>
    <div>
        <h3 class="fw-bold mb-0"><?= $title ?></h3>
        <p class="text-muted mb-0">Provide your shipping details below.</p>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger border-0 shadow-sm mb-4">
                <ul class="mb-0">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php 
            $action = isset($address) ? base_url('account/address/update/' . $address['id']) : base_url('account/address/store');
        ?>
        <form action="<?= $action ?>" method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-uppercase">Full Name / Label</label>
                    <input type="text" name="name" class="form-control bg-light border-0 py-2" placeholder="e.g. Home, Office, or Recipient Name" value="<?= old('name', $address['name'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-uppercase">Phone Number</label>
                    <input type="tel" name="phone" class="form-control bg-light border-0 py-2" placeholder="+91 98765 43210" value="<?= old('phone', $address['phone'] ?? '') ?>" required>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-bold text-uppercase">Address Line 1</label>
                    <input type="text" name="line1" class="form-control bg-light border-0 py-2" placeholder="Street Address, P.O. Box, etc." value="<?= old('line1', $address['line1'] ?? '') ?>" required>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-bold text-uppercase">Address Line 2 (Optional)</label>
                    <input type="text" name="line2" class="form-control bg-light border-0 py-2" placeholder="Apartment, suite, unit, building, floor, etc." value="<?= old('line2', $address['line2'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-uppercase">City</label>
                    <input type="text" name="city" class="form-control bg-light border-0 py-2" placeholder="City" value="<?= old('city', $address['city'] ?? '') ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-uppercase">State / Province</label>
                    <input type="text" name="state" class="form-control bg-light border-0 py-2" placeholder="State" value="<?= old('state', $address['state'] ?? '') ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-uppercase">ZIP / Postal Code</label>
                    <input type="text" name="postal_code" class="form-control bg-light border-0 py-2" placeholder="110085" value="<?= old('postal_code', $address['postal_code'] ?? '') ?>" required>
                </div>
                <div class="col-md-12">
                    <label class="form-label small fw-bold text-uppercase">Country</label>
                    <select name="country" class="form-select bg-light border-0 py-2" required>
                        <option value="India" <?= old('country', $address['country'] ?? '') == 'India' ? 'selected' : '' ?>>India</option>
                        <option value="USA" <?= old('country', $address['country'] ?? '') == 'USA' ? 'selected' : '' ?>>USA</option>
                        <option value="UK" <?= old('country', $address['country'] ?? '') == 'UK' ? 'selected' : '' ?>>UK</option>
                        <option value="Canada" <?= old('country', $address['country'] ?? '') == 'Canada' ? 'selected' : '' ?>>Canada</option>
                    </select>
                </div>
                <div class="col-12 mt-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_default" value="1" id="isDefault" <?= old('is_default', $address['is_default'] ?? 0) ? 'checked' : '' ?>>
                        <label class="form-check-label small fw-bold" for="isDefault">
                            Set as default shipping address
                        </label>
                    </div>
                </div>
            </div>

            <div class="mt-5 pt-3 border-top d-flex gap-2">
                <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill shadow-sm">
                    <?= isset($address) ? 'Update Address' : 'Save Address' ?>
                </button>
                <a href="<?= base_url('account/settings') ?>" class="btn btn-outline-secondary px-5 py-2 rounded-pill">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
