<?= $this->extend('public_layout') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 text-center">
            <!-- Success Animation / Icon -->
            <div class="mb-5 animate__animated animate__zoomIn">
                <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center shadow-lg" style="width: 100px; height: 100px;">
                    <i class="fas fa-check fa-3x"></i>
                </div>
            </div>

            <h1 class="display-4 fw-bold mb-3 animate__animated animate__fadeInUp">Order Placed Successfully!</h1>
            <p class="lead text-muted mb-5 animate__animated animate__fadeInUp animate__delay-1s">
                Thank you for your purchase, <strong><?= esc(session()->get('user_name')) ?></strong>. 
                Your order number is <span class="text-primary fw-bold"><?= $order['order_number'] ?></span>.
            </p>

            <div class="card border-0 shadow-sm p-4 mb-5 animate__animated animate__fadeInUp animate__delay-2s text-start">
                <h5 class="fw-bold mb-4 border-bottom pb-3">Order Details</h5>
                <div class="row g-4">
                    <div class="col-sm-6">
                        <label class="small text-muted text-uppercase fw-bold">Order Date</label>
                        <p class="mb-0 fw-bold"><?= date('F d, Y', strtotime($order['created_at'])) ?></p>
                    </div>
                    <div class="col-sm-6 text-sm-end">
                        <label class="small text-muted text-uppercase fw-bold">Total Amount</label>
                        <p class="mb-0 fw-bold fs-4 text-primary">₹<?= number_format($order['total'], 2) ?></p>
                    </div>
                    <div class="col-sm-6">
                        <label class="small text-muted text-uppercase fw-bold">Payment Method</label>
                        <p class="mb-0 fw-bold"><?= str_replace('Payment Method: ', '', $order['notes'] ?? 'Not specified') ?></p>
                    </div>
                    <div class="col-sm-6 text-sm-end">
                        <label class="small text-muted text-uppercase fw-bold">Order Status</label>
                        <p class="mb-0"><span class="badge bg-primary-soft text-primary rounded-pill px-3"><?= ucfirst($order['status']) ?></span></p>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-column flex-sm-row justify-content-center gap-3 animate__animated animate__fadeInUp animate__delay-3s">
                <a href="<?= base_url('shop') ?>" class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow">Continue Shopping</a>
                <a href="<?= base_url('account/orders') ?>" class="btn btn-outline-dark btn-lg px-5 py-3 rounded-pill">View Order History</a>
            </div>

            <p class="mt-5 text-muted small">
                A confirmation email has been sent to <strong><?= esc(session()->get('user_email')) ?></strong>. 
                Need help? <a href="<?= base_url('about') ?>" class="text-decoration-none">Contact Support</a>
            </p>
        </div>
    </div>
</div>

<style>
    .bg-primary-soft { background-color: rgba(78, 115, 223, 0.1); }
</style>

<?= $this->endSection() ?>
