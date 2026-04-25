<?= $this->extend('public_layout') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <h2 class="fw-bold mb-5 text-center">Checkout</h2>
    
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger rounded-4 border-0 shadow-sm p-4 mb-5">
            <i class="fas fa-exclamation-circle me-2"></i> <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success rounded-4 border-0 shadow-sm p-4 mb-5">
            <i class="fas fa-check-circle me-2"></i> <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('checkout/process') ?>" method="POST" id="checkoutForm">
        <?= csrf_field() ?>
    <div class="row">
        <!-- Left Column: Shipping & Payment -->
        <div class="col-lg-8">
            <!-- Shipping Information -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="fw-bold mb-0">1. Shipping Information</h5>
                </div>
                <div class="card-body p-4">
                    <?php if (!empty($addresses)): ?>
                    <div class="mb-4 pb-4 border-bottom">
                        <label class="form-label small fw-bold text-uppercase text-muted mb-3">Select a Saved Address</label>
                        <div class="row g-3">
                            <?php foreach ($addresses as $savedAddr): ?>
                            <div class="col-md-6">
                                <div class="address-selection-card p-3 border rounded shadow-sm <?= $savedAddr['is_default'] ? 'active border-primary' : '' ?>" 
                                     data-id="<?= $savedAddr['id'] ?>"
                                     data-name="<?= esc($savedAddr['name']) ?>"
                                     data-phone="<?= esc($savedAddr['phone']) ?>"
                                     data-address="<?= esc($savedAddr['line1']) ?>"
                                     data-city="<?= esc($savedAddr['city']) ?>"
                                     data-zip="<?= esc($savedAddr['postal_code']) ?>"
                                     style="cursor: pointer;">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="fw-bold small"><?= esc($savedAddr['name']) ?></span>
                                        <?php if ($savedAddr['is_default']): ?>
                                            <span class="badge bg-primary-soft text-primary small" style="font-size: 0.6rem;">Default</span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="small text-muted mb-1"><?= esc($savedAddr['line1']) ?></p>
                                    <p class="small text-muted mb-0"><?= esc($savedAddr['city']) ?>, <?= esc($savedAddr['postal_code']) ?></p>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                        <input type="hidden" name="address_id" id="selected_address_id" value="<?= $defaultAddress['id'] ?? '' ?>">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label small fw-bold">Full Name</label>
                                <input type="text" name="full_name" class="form-control bg-light border-0" placeholder="Rajendra" value="<?= esc($defaultAddress['name'] ?? $user['name'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control bg-light border-0" placeholder="john@example.com" value="<?= esc($user['email'] ?? '') ?>" required>
                        </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Phone Number</label>
                                <input type="tel" name="phone" class="form-control bg-light border-0" placeholder="+91 98765 43210" value="<?= esc($defaultAddress['phone'] ?? $user['phone'] ?? '') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Shipping Address</label>
                                <input type="text" name="address" class="form-control bg-light border-0" placeholder="Street Address, P.O. box, etc." value="<?= esc($defaultAddress['line1'] ?? '') ?>" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold">City</label>
                                    <input type="text" name="city" class="form-control bg-light border-0" placeholder="New Delhi" value="<?= esc($defaultAddress['city'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold">ZIP / Postal Code</label>
                                    <input type="text" name="zip" class="form-control bg-light border-0" placeholder="110085" value="<?= esc($defaultAddress['postal_code'] ?? '') ?>" required>
                                </div>
                            </div>
                </div>
            </div>

            <!-- Payment Method -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="fw-bold mb-0">2. Payment Method</h5>
                </div>
                <div class="card-body p-4">
                    <div class="payment-options">
                        <div class="form-check payment-card p-3 mb-3 border rounded shadow-sm position-relative active">
                            <input class="form-check-input ms-0 me-3" type="radio" name="payment_method" value="card" id="pay1" checked>
                            <label class="form-check-label d-flex justify-content-between align-items-center w-100" for="pay1">
                                <div>
                                    <span class="fw-bold">Credit / Debit Card</span>
                                    <div class="small text-muted mt-1">Visa, Mastercard, RuPay</div>
                                </div>
                                <div class="fs-4 text-muted">
                                    <i class="fab fa-cc-visa"></i> <i class="fab fa-cc-mastercard"></i>
                                </div>
                            </label>
                        </div>
                        <div class="form-check payment-card p-3 mb-3 border rounded shadow-sm opacity-50" style="cursor: not-allowed;">
                            <input class="form-check-input ms-0 me-3" type="radio" name="payment_method" value="upi" id="pay2" disabled>
                            <label class="form-check-label d-flex justify-content-between align-items-center w-100" for="pay2">
                                <div>
                                    <span class="fw-bold">UPI / Google Pay / PhonePe <small class="badge bg-secondary ms-2" style="font-size: 0.6rem;">Coming Soon</small></span>
                                    <div class="small text-muted mt-1">Instant payment using UPI (Currently Unavailable)</div>
                                </div>
                                <div class="fs-4 text-muted">
                                    <i class="fas fa-mobile-alt"></i>
                                </div>
                            </label>
                        </div>
                        <div class="form-check payment-card p-3 mb-3 border rounded shadow-sm">
                            <input class="form-check-input ms-0 me-3" type="radio" name="payment_method" value="wallet" id="payWallet">
                            <label class="form-check-label d-flex justify-content-between align-items-center w-100" for="payWallet">
                                <div>
                                    <span class="fw-bold">E-COM Wallet</span>
                                    <div class="small text-muted mt-1 text-<?= $wallet['balance'] < $total ? 'danger' : 'success' ?>">
                                        Balance: ₹<?= number_format($wallet['balance'], 2) ?>
                                        <?php if ($wallet['balance'] < $total): ?>
                                            (Insufficient Funds)
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="fs-4 text-primary">
                                    <i class="fas fa-wallet"></i>
                                </div>
                            </label>
                        </div>
                        <div class="form-check payment-card p-3 mb-0 border rounded shadow-sm">
                            <input class="form-check-input ms-0 me-3" type="radio" name="payment_method" value="cod" id="pay3">
                            <label class="form-check-label d-flex justify-content-between align-items-center w-100" for="pay3">
                                <div>
                                    <span class="fw-bold">Cash on Delivery</span>
                                    <div class="small text-muted mt-1">Pay when you receive the package</div>
                                </div>
                                <div class="fs-4 text-muted">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Card Details (shown if card selected) -->
                    <div id="cardDetails" class="mt-4 p-4 bg-light rounded border border-dashed">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Card Number</label>
                            <input type="text" class="form-control border-0" placeholder="0000 0000 0000 0000">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Expiry Date</label>
                                <input type="text" class="form-control border-0" placeholder="MM / YY">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">CVV</label>
                                <input type="password" class="form-control border-0" placeholder="***">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Order Review -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 sticky-top" style="top: 100px;">
                <h5 class="fw-bold mb-4">Order Review</h5>
                
                <div class="order-items mb-4" style="max-height: 300px; overflow-y: auto;">
                    <?php foreach ($cartItems as $item): ?>
                    <div class="d-flex align-items-center mb-3">
                        <?php 
                            $imgSrc = $item['image'];
                            if (!filter_var($imgSrc, FILTER_VALIDATE_URL)) {
                                $imgSrc = base_url($imgSrc);
                            }
                        ?>
                        <img src="<?= $imgSrc ?>" class="rounded me-3 shadow-sm" alt="<?= esc($item['name']) ?>" style="width: 50px; height: 50px; object-fit: cover;">
                        <div class="flex-grow-1">
                            <h6 class="fw-bold small mb-0"><?= esc($item['name']) ?></h6>
                            <small class="text-muted">Qty: <?= $item['qty'] ?></small>
                        </div>
                        <?php $price = $item['sale_price'] > 0 ? $item['sale_price'] : $item['price']; ?>
                        <span class="fw-bold small">₹<?= number_format($price * $item['qty'], 2) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="bg-light p-3 rounded mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="small text-muted">Subtotal</span>
                        <span class="small fw-bold">₹<?= number_format($subtotal, 2) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="small text-muted">Shipping</span>
                        <?php if ($shipping == 0): ?>
                            <span class="small text-success fw-bold">Free</span>
                        <?php else: ?>
                            <span class="small fw-bold">₹<?= number_format($shipping, 2) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="small text-muted">Tax (18% GST)</span>
                        <span class="small fw-bold">₹<?= number_format($tax, 2) ?></span>
                    </div>
                </div>

                <div class="d-flex justify-content-between mb-4">
                    <h5 class="fw-bold">Order Total</h5>
                    <h4 class="fw-bold text-primary">₹<?= number_format($total, 2) ?></h4>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100 shadow">Place Your Order <i class="fas fa-check-circle ms-2"></i></button>
                
                <p class="text-center text-muted small mt-3 px-3">By placing your order, you agree to E-COM's <a href="#">privacy notice</a> and <a href="#">conditions of use</a>.</p>
            </div>
        </div>
    </div>
    </form>
</div>

<style>
    .payment-card {
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .payment-card.active {
        border-color: #4e73df !important;
        background-color: #f8f9fc;
    }
    .address-selection-card.active {
        border-color: #4e73df !important;
        background-color: #f8f9fc;
    }
    .bg-primary-soft { background-color: rgba(78, 115, 223, 0.1); }
</style>

<script>
    // Payment card selection
    document.querySelectorAll('.payment-card').forEach(card => {
        card.addEventListener('click', function() {
            document.querySelectorAll('.payment-card').forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            this.querySelector('input').checked = true;
            
            const cardDetails = document.getElementById('cardDetails');
            if(document.getElementById('pay1').checked) {
                cardDetails.style.display = 'block';
            } else {
                cardDetails.style.display = 'none';
            }
        });
    });

    // Address selection
    document.querySelectorAll('.address-selection-card').forEach(card => {
        card.addEventListener('click', function() {
            document.querySelectorAll('.address-selection-card').forEach(c => {
                c.classList.remove('active');
                c.classList.remove('border-primary');
            });
            this.classList.add('active');
            this.classList.add('border-primary');

            // Fill the form
            document.getElementById('selected_address_id').value = this.dataset.id;
            document.querySelector('input[name="full_name"]').value = this.dataset.name;
            document.querySelector('input[name="phone"]').value = this.dataset.phone;
            document.querySelector('input[name="address"]').value = this.dataset.address;
            document.querySelector('input[name="city"]').value = this.dataset.city;
            document.querySelector('input[name="zip"]').value = this.dataset.zip;

            showToast('Address selected!', 'info');
        });
    });
    function showToast(message, bgColor = 'bg-primary') {
        const toastEl = document.getElementById('liveToast');
        const toastMsg = document.getElementById('toastMessage');
        if (!toastEl || !toastMsg) return;
        toastEl.classList.remove('bg-primary', 'bg-danger', 'bg-success', 'bg-info');
        toastEl.classList.add(bgColor);
        toastMsg.innerText = message;
        const toast = new bootstrap.Toast(toastEl);
        toast.show();
    }
</script>

<?= $this->endSection() ?>
