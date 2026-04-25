<?= $this->extend('account/layout') ?>

<?= $this->section('account_content') ?>

<div class="mb-4">
    <h3 class="fw-bold">My Wishlist</h3>
    <p class="text-muted">Items you have saved to purchase later.</p>
</div>

<div class="row g-3" id="wishlist-grid">
    <?php if (empty($items)): ?>
        <div class="col-12 text-center py-5">
            <div class="mb-4">
                <i class="far fa-heart fa-4x text-muted opacity-25"></i>
            </div>
            <h4 class="fw-bold">Your wishlist is empty</h4>
            <p class="text-muted">Save items that you like in your wishlist to review them later.</p>
            <a href="<?= base_url('shop') ?>" class="btn btn-primary px-5 py-3 mt-3 rounded-pill">Continue Shopping</a>
        </div>
    <?php else: ?>
        <?php foreach ($items as $item): ?>
            <div class="col-md-6 col-xl-4 wishlist-item" data-product-id="<?= $item['product_id'] ?>">
                <div class="card border-0 shadow-sm h-100 product-card overflow-hidden">
                    <div class="position-relative">
                        <img src="<?= base_url($item['image']) ?>" class="card-img-top" alt="<?= $item['name'] ?>" style="height: 200px; object-fit: cover;">
                        <button class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2 rounded-circle shadow-sm remove-wishlist" data-product-id="<?= $item['product_id'] ?>" style="width: 32px; height: 32px; padding: 0;">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="card-body p-3">
                        <h6 class="fw-bold text-dark mb-1"><?= $item['name'] ?></h6>
                        <p class="fw-bold text-primary mb-3">₹<?= number_format($item['sale_price'] ?? $item['price'], 2) ?></p>
                        <button class="btn btn-primary btn-sm w-100 rounded-pill mt-auto add-to-cart-from-wishlist" data-product-id="<?= $item['product_id'] ?>">
                            Add to Cart
                        </button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Remove from Wishlist
    document.querySelectorAll('.remove-wishlist').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            const itemElement = this.closest('.wishlist-item');
            
            fetch('<?= base_url('wishlist/toggle') ?>', {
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
                    itemElement.remove();
                    updateWishlistBadge(data.count);
                    if (document.querySelectorAll('.wishlist-item').length === 0) {
                        location.reload();
                    }
                }
            });
        });
    });

    // Add to Cart from Wishlist
    document.querySelectorAll('.add-to-cart-from-wishlist').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            const originalText = this.innerHTML;
            this.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...';
            this.disabled = true;
            
            fetch('<?= base_url('cart/add') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: 'product_id=' + productId + '&qty=1'
            })
            .then(response => response.json())
            .then(data => {
                this.innerHTML = originalText;
                this.disabled = false;
                
                if (data.status === 'success') {
                    showToast('Item added to cart successfully!', 'success');
                    updateCartBadge(data.count);
                } else {
                    showToast(data.message || 'Failed to add item to cart.', 'danger');
                }
            })
            .catch(error => {
                this.innerHTML = originalText;
                this.disabled = false;
                showToast('Something went wrong. Please try again.', 'danger');
            });
        });
    });

    function updateWishlistBadge(count) {
        const badge = document.querySelector('.wishlist-badge');
        if (badge) badge.innerText = count;
    }

    function updateCartBadge(count) {
        const badge = document.querySelector('.cart-badge');
        if (badge) badge.innerText = count;
    }
});
</script>

<style>
    .product-card {
        transition: transform 0.3s ease;
    }
    .product-card:hover {
        transform: translateY(-5px);
    }
</style>

<?= $this->endSection() ?>
