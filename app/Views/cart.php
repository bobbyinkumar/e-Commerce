<?= $this->extend('public_layout') ?>

<?= $this->section('content') ?>

<div class="container py-5" id="cart-container">
    <h2 class="fw-bold mb-5">Your Shopping Cart</h2>

    <?php if (empty($cartItems)): ?>
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="fas fa-shopping-cart fa-5x text-muted opacity-25"></i>
            </div>
            <h3 class="fw-bold">Your cart is empty</h3>
            <p class="text-muted">Looks like you haven't added anything to your cart yet.</p>
            <a href="<?= base_url('shop') ?>" class="btn btn-primary px-5 mt-3">Start Shopping</a>
        </div>
    <?php else: ?>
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
                                <tbody id="cart-table-body">
                                    <?php 
                                    $subtotal = 0;
                                    foreach ($cartItems as $item): 
                                        $price = $item['sale_price'] ?? $item['price'];
                                        $itemTotal = $price * $item['qty'];
                                        $subtotal += $itemTotal;
                                    ?>
                                    <tr data-product-id="<?= $item['product_id'] ?>">
                                        <td class="ps-4 py-4">
                                            <div class="d-flex align-items-center">
                                                <img src="<?= base_url($item['image']) ?>" class="rounded me-3 shadow-sm" alt="<?= $item['name'] ?>" style="width: 80px; height: 80px; object-fit: cover;">
                                                <div>
                                                    <h6 class="fw-bold mb-0"><?= $item['name'] ?></h6>
                                                    <small class="text-muted">Slug: <?= $item['slug'] ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>₹<?= number_format($price, 2) ?></td>
                                        <td>
                                            <div class="input-group input-group-sm mx-auto" style="width: 100px;">
                                                <button class="btn btn-outline-secondary border-0 bg-light update-qty" data-action="minus">-</button>
                                                <input type="text" class="form-control text-center border-0 bg-light qty-input" value="<?= $item['qty'] ?>" readonly>
                                                <button class="btn btn-outline-secondary border-0 bg-light update-qty" data-action="plus">+</button>
                                            </div>
                                        </td>
                                        <td class="fw-bold item-total">₹<?= number_format($itemTotal, 2) ?></td>
                                        <td class="text-center pe-4">
                                            <button class="btn btn-link text-danger p-0 remove-item" data-product-id="<?= $item['product_id'] ?>">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Cart Actions -->
                <div class="d-flex justify-content-between">
                    <a href="<?= base_url('shop') ?>" class="btn btn-outline-secondary px-4"><i class="fas fa-arrow-left me-2"></i> Continue Shopping</a>
                    <button class="btn btn-outline-danger px-4" id="clear-cart">Clear Shopping Cart</button>
                </div>
            </div>

            <!-- Order Summary Sidebar -->
            <div class="col-lg-4 mt-4 mt-lg-0">
                <div class="card border-0 shadow-sm p-4 sticky-top" style="top: 100px;">
                    <h5 class="fw-bold mb-4">Order Summary</h5>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-bold" id="cart-subtotal">₹<?= number_format($subtotal, 2) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Shipping</span>
                        <span class="text-success">Free</span>
                    </div>
                    <?php 
                        $tax = $subtotal * 0.18; // 18% GST example
                        $total = $subtotal + $tax;
                    ?>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Tax (GST 18%)</span>
                        <span class="fw-bold" id="cart-tax">₹<?= number_format($tax, 2) ?></span>
                    </div>
                    
                    <hr class="my-4 opacity-10">

                    <div class="d-flex justify-content-between mb-4">
                        <h5 class="fw-bold">Total</h5>
                        <h5 class="fw-bold text-primary" id="cart-total">₹<?= number_format($total, 2) ?></h5>
                    </div>

                    <!-- Promo Code -->
                    <div class="mb-4">
                        <label class="small fw-bold text-uppercase text-muted mb-2">Have a promo code?</label>
                        <div class="input-group shadow-sm">
                            <input type="text" class="form-control border-0 bg-light" placeholder="Enter code">
                            <button class="btn btn-dark" type="button">Apply</button>
                        </div>
                    </div>

                    <a href="<?= base_url('checkout') ?>" class="btn btn-primary btn-lg w-100 shadow-sm">Proceed to Checkout <i class="fas fa-arrow-right ms-2"></i></a>
                    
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
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Quantity Update
    document.querySelectorAll('.update-qty').forEach(button => {
        button.addEventListener('click', function() {
            const action = this.getAttribute('data-action');
            const row = this.closest('tr');
            const productId = row.getAttribute('data-product-id');
            const qtyInput = row.querySelector('.qty-input');
            let qty = parseInt(qtyInput.value);

            if (action === 'plus') {
                qty++;
            } else if (action === 'minus' && qty > 1) {
                qty--;
            } else {
                return;
            }

            // Show loading state
            const oldQty = qtyInput.getAttribute('value');
            qtyInput.value = '...';
            
            fetch('<?= base_url('cart/update') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: 'product_id=' + productId + '&qty=' + qty
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    qtyInput.value = qty;
                    qtyInput.setAttribute('value', qty); // Update initial value
                    updateRowTotal(row, qty);
                    updateTotals();
                    showToast('Quantity updated!', 'info');
                } else {
                    qtyInput.value = oldQty; // reset
                    showToast(data.message || 'Failed to update quantity', 'danger');
                }
            })
            .catch(error => {
                qtyInput.value = oldQty;
                showToast('Something went wrong. Please try again.', 'danger');
            });
        });
    });

    function updateRowTotal(row, qty) {
        const priceText = row.children[1].innerText.replace('₹', '').replace(/,/g, '');
        const price = parseFloat(priceText);
        const itemTotalEl = row.querySelector('.item-total');
        const newTotal = price * qty;
        itemTotalEl.innerText = '₹' + newTotal.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }

    // Remove Item
    document.querySelectorAll('.remove-item').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            const row = this.closest('tr');
            
            if (confirm('Are you sure you want to remove this item?')) {
                fetch('<?= base_url('cart/remove') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: 'product_id=' + productId
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        row.style.opacity = '0';
                        setTimeout(() => {
                            row.remove();
                            updateTotals();
                            updateCartBadge(data.count);
                            showToast('Item removed from cart', 'warning');
                            if (data.count === 0) location.reload();
                        }, 300);
                    }
                });
            }
        });
    });

    // Clear Cart
    const clearBtn = document.getElementById('clear-cart');
    if (clearBtn) {
        clearBtn.addEventListener('click', function() {
            if (confirm('Are you sure you want to clear your entire cart?')) {
                fetch('<?= base_url('cart/clear') ?>', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        showToast('Cart cleared!', 'warning');
                        setTimeout(() => location.reload(), 500);
                    }
                });
            }
        });
    }

    function updateTotals() {
        let subtotal = 0;
        const rows = document.querySelectorAll('#cart-table-body tr');
        
        rows.forEach(row => {
            const priceText = row.children[1].innerText.replace('₹', '').replace(',', '');
            const qty = row.querySelector('.qty-input').value;
            if (qty !== '...') {
                subtotal += parseFloat(priceText) * parseInt(qty);
            }
        });

        const tax = subtotal * 0.18;
        const total = subtotal + tax;

        const subtotalEl = document.getElementById('cart-subtotal');
        const taxEl = document.getElementById('cart-tax');
        const totalEl = document.getElementById('cart-total');

        if (subtotalEl) subtotalEl.innerText = '₹' + subtotal.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
        if (taxEl) taxEl.innerText = '₹' + tax.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
        if (totalEl) totalEl.innerText = '₹' + total.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }

    function updateCartBadge(count) {
        const badge = document.querySelector('.cart-badge');
        if (badge) badge.innerText = count;
    }
});
</script>

<?= $this->endSection() ?>
