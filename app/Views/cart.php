<?= $this->extend('public_layout') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <h2 class="fw-bold mb-5">Your Shopping Cart</h2>

    <div class="row">
        <!-- Cart Items List -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 border-0">Product</th>
                                    <th class="border-0">Price</th>
                                    <th class="border-0 text-center">Quantity</th>
                                    <th class="border-0">Total</th>
                                    <th class="border-0 text-center pe-4">Remove</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Item 1 -->
                                <tr>
                                    <td class="ps-4 py-4">
                                        <div class="d-flex align-items-center">
                                            <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-1.2.1&auto=format&fit=crop&w=80&q=80" class="rounded me-3 shadow-sm" alt="Product">
                                            <div>
                                                <h6 class="fw-bold mb-0">Premium Smart Watch</h6>
                                                <small class="text-muted">Color: Midnight Black</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>₹4,500</td>
                                    <td>
                                        <div class="input-group input-group-sm mx-auto" style="width: 100px;">
                                            <button class="btn btn-outline-secondary border-0 bg-light">-</button>
                                            <input type="text" class="form-control text-center border-0 bg-light" value="1">
                                            <button class="btn btn-outline-secondary border-0 bg-light">+</button>
                                        </div>
                                    </td>
                                    <td class="fw-bold">₹4,500</td>
                                    <td class="text-center pe-4">
                                        <button class="btn btn-link text-danger p-0"><i class="fas fa-trash-alt"></i></button>
                                    </td>
                                </tr>
                                <!-- Item 2 -->
                                <tr>
                                    <td class="ps-4 py-4">
                                        <div class="d-flex align-items-center">
                                            <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-1.2.1&auto=format&fit=crop&w=80&q=80" class="rounded me-3 shadow-sm" alt="Product">
                                            <div>
                                                <h6 class="fw-bold mb-0">Wireless Headphones</h6>
                                                <small class="text-muted">Color: Matte White</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>₹2,500</td>
                                    <td>
                                        <div class="input-group input-group-sm mx-auto" style="width: 100px;">
                                            <button class="btn btn-outline-secondary border-0 bg-light">-</button>
                                            <input type="text" class="form-control text-center border-0 bg-light" value="2">
                                            <button class="btn btn-outline-secondary border-0 bg-light">+</button>
                                        </div>
                                    </td>
                                    <td class="fw-bold">₹5,000</td>
                                    <td class="text-center pe-4">
                                        <button class="btn btn-link text-danger p-0"><i class="fas fa-trash-alt"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Cart Actions -->
            <div class="d-flex justify-content-between">
                <a href="<?= base_url('shop') ?>" class="btn btn-outline-secondary px-4"><i class="fas fa-arrow-left me-2"></i> Continue Shopping</a>
                <button class="btn btn-outline-danger px-4">Clear Shopping Cart</button>
            </div>
        </div>

        <!-- Order Summary Sidebar -->
        <div class="col-lg-4 mt-4 mt-lg-0">
            <div class="card border-0 shadow-sm p-4 sticky-top" style="top: 100px;">
                <h5 class="fw-bold mb-4">Order Summary</h5>
                
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal</span>
                    <span class="fw-bold">₹9,500</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Shipping</span>
                    <span class="text-success">Free</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Tax (GST)</span>
                    <span class="fw-bold">₹855</span>
                </div>
                
                <hr class="my-4 opacity-10">

                <div class="d-flex justify-content-between mb-4">
                    <h5 class="fw-bold">Total</h5>
                    <h5 class="fw-bold text-primary">₹10,355</h5>
                </div>

                <!-- Promo Code -->
                <div class="mb-4">
                    <label class="small fw-bold text-uppercase text-muted mb-2">Have a promo code?</label>
                    <div class="input-group shadow-sm">
                        <input type="text" class="form-control border-0 bg-light" placeholder="Enter code">
                        <button class="btn btn-dark" type="button">Apply</button>
                    </div>
                </div>

                <a href="#" class="btn btn-primary btn-lg w-100 shadow-sm">Proceed to Checkout <i class="fas fa-arrow-right ms-2"></i></a>
                
                <!-- Trust Badges -->
                <div class="mt-4 text-center">
                    <p class="text-muted small mb-3">Secure Payment Methods</p>
                    <div class="d-flex justify-content-center gap-3 fs-3 text-muted opacity-50">
                        <i class="fab fa-cc-visa"></i>
                        <i class="fab fa-cc-mastercard"></i>
                        <i class="fab fa-google-pay"></i>
                        <i class="fab fa-apple-pay"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
