<?= $this->extend('public_layout') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <h2 class="fw-bold mb-5 text-center">Checkout</h2>

    <div class="row">
        <!-- Left Column: Shipping & Payment -->
        <div class="col-lg-8">
            <!-- Shipping Information -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="fw-bold mb-0">1. Shipping Information</h5>
                </div>
                <div class="card-body p-4">
                    <form>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">First Name</label>
                                <input type="text" class="form-control bg-light border-0" placeholder="John" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Last Name</label>
                                <input type="text" class="form-control bg-light border-0" placeholder="Doe" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Email Address</label>
                            <input type="email" class="form-control bg-light border-0" placeholder="john@example.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Phone Number</label>
                            <input type="tel" class="form-control bg-light border-0" placeholder="+91 98765 43210" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Shipping Address</label>
                            <input type="text" class="form-control bg-light border-0" placeholder="Street Address, P.O. box, etc." required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">City</label>
                                <input type="text" class="form-control bg-light border-0" placeholder="New Delhi" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">ZIP / Postal Code</label>
                                <input type="text" class="form-control bg-light border-0" placeholder="110085" required>
                            </div>
                        </div>
                    </form>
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
                            <input class="form-check-input ms-0 me-3" type="radio" name="payment" id="pay1" checked>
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
                        <div class="form-check payment-card p-3 mb-3 border rounded shadow-sm">
                            <input class="form-check-input ms-0 me-3" type="radio" name="payment" id="pay2">
                            <label class="form-check-label d-flex justify-content-between align-items-center w-100" for="pay2">
                                <div>
                                    <span class="fw-bold">UPI / Google Pay / PhonePe</span>
                                    <div class="small text-muted mt-1">Instant payment using UPI</div>
                                </div>
                                <div class="fs-4 text-muted">
                                    <i class="fas fa-mobile-alt"></i>
                                </div>
                            </label>
                        </div>
                        <div class="form-check payment-card p-3 mb-0 border rounded shadow-sm">
                            <input class="form-check-input ms-0 me-3" type="radio" name="payment" id="pay3">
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
                
                <div class="order-items mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-1.2.1&auto=format&fit=crop&w=50&q=80" class="rounded me-3 shadow-sm" alt="Product">
                        <div class="flex-grow-1">
                            <h6 class="fw-bold small mb-0">Premium Smart Watch</h6>
                            <small class="text-muted">Qty: 1</small>
                        </div>
                        <span class="fw-bold small">₹4,500</span>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-1.2.1&auto=format&fit=crop&w=50&q=80" class="rounded me-3 shadow-sm" alt="Product">
                        <div class="flex-grow-1">
                            <h6 class="fw-bold small mb-0">Wireless Headphones</h6>
                            <small class="text-muted">Qty: 2</small>
                        </div>
                        <span class="fw-bold small">₹5,000</span>
                    </div>
                </div>

                <div class="bg-light p-3 rounded mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="small text-muted">Subtotal</span>
                        <span class="small fw-bold">₹9,500</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="small text-muted">Shipping</span>
                        <span class="small text-success">Free</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="small text-muted">Estimated Tax</span>
                        <span class="small fw-bold">₹855</span>
                    </div>
                </div>

                <div class="d-flex justify-content-between mb-4">
                    <h5 class="fw-bold">Order Total</h5>
                    <h4 class="fw-bold text-primary">₹10,355</h4>
                </div>

                <button class="btn btn-primary btn-lg w-100 shadow">Place Your Order <i class="fas fa-check-circle ms-2"></i></button>
                
                <p class="text-center text-muted small mt-3 px-3">By placing your order, you agree to E-COM's <a href="#">privacy notice</a> and <a href="#">conditions of use</a>.</p>
            </div>
        </div>
    </div>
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
    .border-dashed {
        border-style: dashed !important;
    }
</style>

<script>
    document.querySelectorAll('.payment-card').forEach(card => {
        card.addEventListener('click', function() {
            document.querySelectorAll('.payment-card').forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            this.querySelector('input').checked = true;
            
            // Toggle card details
            const cardDetails = document.getElementById('cardDetails');
            if(this.querySelector('#pay1').checked) {
                cardDetails.style.display = 'block';
            } else {
                cardDetails.style.display = 'none';
            }
        });
    });
</script>

<?= $this->endSection() ?>
