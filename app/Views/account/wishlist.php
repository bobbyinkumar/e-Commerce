<?= $this->extend('account/layout') ?>

<?= $this->section('account_content') ?>

<div class="mb-4">
    <h3 class="fw-bold">My Wishlist</h3>
    <p class="text-muted">Items you have saved to purchase later.</p>
</div>

<div class="row g-3">
    <!-- Wishlist Item 1 -->
    <div class="col-md-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100 product-card overflow-hidden">
            <div class="position-relative">
                <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80" class="card-img-top" alt="Product">
                <button class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2 rounded-circle shadow-sm" style="width: 32px; height: 32px; padding: 0;"><i class="fas fa-times"></i></button>
            </div>
            <div class="card-body p-3">
                <h6 class="fw-bold text-dark mb-1">Premium Smart Watch</h6>
                <p class="fw-bold text-primary mb-3">₹4,500</p>
                <button class="btn btn-primary btn-sm w-100 rounded-pill mt-auto">Add to Cart</button>
            </div>
        </div>
    </div>

    <!-- Wishlist Item 2 -->
    <div class="col-md-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100 product-card overflow-hidden">
            <div class="position-relative">
                <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80" class="card-img-top" alt="Product">
                <button class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2 rounded-circle shadow-sm" style="width: 32px; height: 32px; padding: 0;"><i class="fas fa-times"></i></button>
            </div>
            <div class="card-body p-3">
                <h6 class="fw-bold text-dark mb-1">Wireless Headphones</h6>
                <p class="fw-bold text-primary mb-3">₹2,500</p>
                <button class="btn btn-primary btn-sm w-100 rounded-pill mt-auto">Add to Cart</button>
            </div>
        </div>
    </div>
</div>

<!-- Empty Wishlist State (Hidden) -->
<div class="text-center py-5 d-none">
    <div class="mb-4">
        <i class="far fa-heart fa-4x text-muted opacity-25"></i>
    </div>
    <h4 class="fw-bold">Your wishlist is empty</h4>
    <p class="text-muted">Save items that you like in your wishlist to review them later.</p>
    <a href="<?= base_url('shop') ?>" class="btn btn-primary px-5 py-3 mt-3 rounded-pill">Continue Shopping</a>
</div>

<style>
    .product-card {
        transition: transform 0.3s ease;
    }
    .product-card:hover {
        transform: translateY(-5px);
    }
</style>

<?= $this->endSection() ?>
