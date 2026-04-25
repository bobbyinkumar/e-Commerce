<?= $this->extend('public_layout') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <a href="<?= base_url('account') ?>" class="list-group-item list-group-item-action border-0 py-3 px-4">
                            <i class="fas fa-th-large me-2"></i> Dashboard
                        </a>
                        <a href="<?= base_url('account/orders') ?>" class="list-group-item list-group-item-action border-0 py-3 px-4">
                            <i class="fas fa-shopping-bag me-2"></i> My Orders
                        </a>
                        <a href="<?= base_url('account/wallet') ?>" class="list-group-item list-group-item-action border-0 py-3 px-4 active">
                            <i class="fas fa-wallet me-2"></i> My Wallet
                        </a>
                        <a href="<?= base_url('account/settings') ?>" class="list-group-item list-group-item-action border-0 py-3 px-4">
                            <i class="fas fa-cog me-2"></i> Settings
                        </a>
                        <a href="<?= base_url('logout') ?>" class="list-group-item list-group-item-action border-0 py-3 px-4 text-danger">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9">
            <!-- Wallet Balance Card -->
            <div class="card border-0 shadow-sm rounded-4 bg-primary text-white mb-4 overflow-hidden position-relative">
                <div class="position-absolute top-0 end-0 p-4 opacity-25">
                    <i class="fas fa-wallet fa-6x"></i>
                </div>
                <div class="card-body p-5 position-relative z-1">
                    <h5 class="opacity-75 mb-4 fw-bold text-uppercase" style="letter-spacing: 1px;">Wallet Balance</h5>
                    <h1 class="display-3 fw-bold mb-4">₹<?= number_format($wallet['balance'], 2) ?></h1>
                    <button class="btn btn-light btn-lg px-5 py-3 rounded-pill shadow fw-bold text-primary" data-bs-toggle="modal" data-bs-target="#addMoneyModal">
                        <i class="fas fa-plus-circle me-2"></i> Add Money
                    </button>
                </div>
            </div>

            <!-- Transaction History -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-4 px-4 border-0">
                    <h5 class="fw-bold mb-0">Transaction History</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 border-0 py-3 small text-uppercase text-muted">Description</th>
                                    <th class="border-0 py-3 small text-uppercase text-muted">Type</th>
                                    <th class="border-0 py-3 small text-uppercase text-muted">Date</th>
                                    <th class="pe-4 border-0 py-3 small text-uppercase text-muted text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($transactions)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">No transactions found</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($transactions as $tx): ?>
                                    <tr>
                                        <td class="ps-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-<?= $tx['type'] == 'credit' ? 'success' : 'danger' ?>-soft text-<?= $tx['type'] == 'credit' ? 'success' : 'danger' ?> rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                                    <i class="fas fa-<?= $tx['type'] == 'credit' ? 'arrow-down' : 'arrow-up' ?> small"></i>
                                                </div>
                                                <span class="fw-bold"><?= esc($tx['description']) ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill bg-<?= $tx['type'] == 'credit' ? 'success' : 'danger' ?>-soft text-<?= $tx['type'] == 'credit' ? 'success' : 'danger' ?> px-3">
                                                <?= ucfirst($tx['type']) ?>
                                            </span>
                                        </td>
                                        <td class="text-muted small"><?= date('M d, Y h:i A', strtotime($tx['created_at'])) ?></td>
                                        <td class="pe-4 text-end">
                                            <span class="fw-bold text-<?= $tx['type'] == 'credit' ? 'success' : 'danger' ?>">
                                                <?= $tx['type'] == 'credit' ? '+' : '-' ?> ₹<?= number_format($tx['amount'], 2) ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Money Modal -->
<div class="modal fade" id="addMoneyModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header border-0 p-4">
                <h5 class="modal-title fw-bold">Add Money to Wallet</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('account/wallet/add') ?>" method="POST">
                <div class="modal-body p-4 pt-0">
                    <p class="text-muted mb-4 small">Enter the amount you'd like to add to your digital wallet.</p>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-uppercase">Amount (₹)</label>
                        <div class="input-group input-group-lg shadow-sm">
                            <span class="input-group-text border-0 bg-light text-primary fw-bold">₹</span>
                            <input type="number" name="amount" class="form-control border-0 bg-light fw-bold" placeholder="500" required min="1">
                        </div>
                    </div>
                    <div class="d-grid gap-3">
                        <button type="submit" class="btn btn-primary btn-lg py-3 rounded-pill fw-bold">Confirm & Add</button>
                        <button type="button" class="btn btn-light btn-lg py-3 rounded-pill fw-bold" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .bg-success-soft { background-color: rgba(25, 135, 84, 0.1); }
    .bg-danger-soft { background-color: rgba(220, 53, 69, 0.1); }
    .bg-primary-soft { background-color: rgba(78, 115, 223, 0.1); }
</style>

<?= $this->endSection() ?>
