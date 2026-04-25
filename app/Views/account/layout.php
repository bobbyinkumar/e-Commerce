<?= $this->extend('public_layout') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row">
        <!-- Account Sidebar -->
        <div class="col-lg-3 mb-4">
            <div class="card border-0 shadow-sm p-3">
                <div class="text-center py-4 border-bottom mb-3">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; font-size: 2rem;">
                        <?= strtoupper(substr(session()->get('user_name'), 0, 1)) ?>
                    </div>
                    <h5 class="fw-bold mb-0"><?= session()->get('user_name') ?></h5>
                    <p class="text-muted small mb-0"><?= session()->get('user_email') ?? 'User' ?></p>
                </div>

                
                <div class="nav flex-column nav-pills">
                    <a href="<?= base_url('account') ?>" class="nav-link mb-2 <?= (current_url() == base_url('account')) ? 'active' : '' ?>">
                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                    </a>
                    <a href="<?= base_url('account/orders') ?>" class="nav-link mb-2 <?= (url_is('account/orders*')) ? 'active' : '' ?>">
                        <i class="fas fa-box me-2"></i> My Orders
                    </a>
                    <a href="<?= base_url('account/wishlist') ?>" class="nav-link mb-2 <?= (url_is('account/wishlist*')) ? 'active' : '' ?>">
                        <i class="fas fa-heart me-2"></i> Wishlist
                    </a>
                    <a href="<?= base_url('account/wallet') ?>" class="nav-link mb-2 <?= (url_is('account/wallet*')) ? 'active' : '' ?>">
                        <i class="fas fa-wallet me-2"></i> My Wallet
                    </a>
                    <a href="<?= base_url('account/settings') ?>" class="nav-link mb-2 <?= (url_is('account/settings*')) ? 'active' : '' ?>">
                        <i class="fas fa-user-cog me-2"></i> Settings
                    </a>
                    <hr class="my-2 opacity-10">
                    <a href="<?= base_url('logout') ?>" class="nav-link text-danger">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </a>
                </div>
            </div>
        </div>

        <!-- Account Content -->
        <div class="col-lg-9">
            <?= $this->renderSection('account_content') ?>
        </div>
    </div>
</div>

<style>
    .nav-pills .nav-link {
        color: #555;
        font-weight: 500;
        padding: 0.8rem 1rem;
        border-radius: 0.5rem;
        transition: all 0.3s;
    }
    .nav-pills .nav-link:hover {
        background-color: #f8f9fc;
        color: #4e73df;
    }
    .nav-pills .nav-link.active {
        background-color: #4e73df;
        box-shadow: 0 4px 10px rgba(78, 115, 223, 0.2);
    }
</style>

<?= $this->endSection() ?>
