<?= $this->extend('public_layout') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-lg-3 mb-4">
            <form action="<?= base_url('shop') ?>" method="GET" id="filterForm">
                <!-- Keep Category if selected -->
                <?php if ($current_category): ?>
                    <input type="hidden" name="category" value="<?= esc($current_category) ?>">
                <?php endif; ?>

                <div class="card border-0 shadow-sm p-4 sticky-top" style="top: 100px;">
                    <h5 class="fw-bold mb-4">Filters</h5>
                    
                    <!-- Search Filter -->
                    <div class="mb-4">
                        <h6 class="fw-bold small text-uppercase mb-3">Search</h6>
                        <div class="input-group input-group-sm">
                            <input type="text" name="search" class="form-control border-0 bg-light" placeholder="Search products..." value="<?= esc($search) ?>">
                            <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                        </div>
                    </div>

                    <!-- Category Filter -->
                    <div class="mb-4">
                        <h6 class="fw-bold small text-uppercase mb-3">Category</h6>
                        <div class="list-group list-group-flush border-0">
                            <a href="<?= base_url('shop') . '?' . http_build_query(array_merge($_GET, ['category' => ''])) ?>" class="list-group-item list-group-item-action border-0 px-0 py-1 small <?= !$current_category ? 'text-primary fw-bold' : 'text-muted' ?>">
                                All Categories
                            </a>
                            <?php foreach ($categories as $cat): ?>
                                <a href="<?= base_url('shop') . '?' . http_build_query(array_merge($_GET, ['category' => $cat['slug']])) ?>" class="list-group-item list-group-item-action border-0 px-0 py-1 small <?= $current_category === $cat['slug'] ? 'text-primary fw-bold' : 'text-muted' ?>">
                                    <?= esc($cat['name']) ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Price Range -->
                    <div class="mb-4">
                        <h6 class="fw-bold small text-uppercase mb-3">Price Range</h6>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="small text-muted">Min</label>
                                <input type="number" name="min_price" class="form-control form-control-sm" placeholder="₹0" value="<?= esc($min_price) ?>">
                            </div>
                            <div class="col-6">
                                <label class="small text-muted">Max</label>
                                <input type="number" name="max_price" class="form-control form-control-sm" placeholder="₹50000" value="<?= esc($max_price) ?>">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mt-3">Apply Filters</button>
                    <a href="<?= base_url('shop') ?>" class="btn btn-outline-secondary btn-sm w-100 mt-2">Clear Filters</a>
                </div>
            </form>
        </div>

        <!-- Product Grid -->
        <div class="col-lg-9">
            <!-- Shop Header -->
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <div>
                    <h4 class="fw-bold mb-0"><?= $current_category ? ucfirst($current_category) : 'All Products' ?></h4>
                    <small class="text-muted">Showing <?= count($products) ?> of <?= $total_count ?> results</small>
                </div>
                <div class="d-flex align-items-center">
                    <span class="small text-muted me-2">Sort by:</span>
                    <select name="sort" class="form-select form-select-sm border-0 bg-light" style="width: 150px;" onchange="document.getElementById('sortInput').value = this.value; document.getElementById('filterForm').submit();">
                        <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest First</option>
                        <option value="price_low" <?= $sort === 'price_low' ? 'selected' : '' ?>>Price: Low to High</option>
                        <option value="price_high" <?= $sort === 'price_high' ? 'selected' : '' ?>>Price: High to Low</option>
                    </select>
                    <input type="hidden" name="sort" id="sortInput" form="filterForm" value="<?= esc($sort) ?>">
                </div>
            </div>

            <!-- Grid -->
            <div class="row">
                <?php if (empty($products)): ?>
                    <div class="col-12 text-center py-5">
                        <div class="h5 text-muted">No products found in this category.</div>
                        <a href="<?= base_url('shop') ?>" class="btn btn-primary mt-3">Back to All Products</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card border-0 shadow-sm h-100 product-card">
                            <div class="position-relative overflow-hidden">
                                <?php 
                                    $image = !empty($product['primary_image']) ? base_url($product['primary_image']) : 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60';
                                ?>
                                <img src="<?= $image ?>" class="card-img-top" alt="<?= esc($product['name']) ?>" style="height: 200px; object-fit: cover;">
                                <button class="btn btn-white btn-sm position-absolute top-0 end-0 m-3 rounded-circle shadow-sm btn-wishlist" data-id="<?= $product['id'] ?>">
                                    <i class="<?= $product['is_wishlisted'] ? 'fas' : 'far' ?> fa-heart text-danger"></i>
                                </button>
                            </div>
                            <div class="card-body">
                                <p class="text-muted small mb-1 text-uppercase"><?= esc($product['category_name']) ?></p>
                                <h6 class="card-title fw-bold mb-2"><?= esc($product['name']) ?></h6>
                                <div class="mb-2 small text-warning">
                                    <?php 
                                        $rating = $product['rating'] ?? 0;
                                        $fullStars = floor($rating);
                                        $halfStar = ($rating - $fullStars) >= 0.5 ? 1 : 0;
                                        $emptyStars = 5 - $fullStars - $halfStar;
                                        
                                        for ($i = 0; $i < $fullStars; $i++) echo '<i class="fas fa-star"></i>';
                                        if ($halfStar) echo '<i class="fas fa-star-half-alt"></i>';
                                        for ($i = 0; $i < $emptyStars; $i++) echo '<i class="far fa-star"></i>';
                                    ?>
                                    <span class="text-muted ms-1">(<?= $product['review_count'] ?? 0 ?>)</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <span class="fw-bold text-primary fs-5">₹<?= number_format($product['price'], 2) ?></span>
                                    <button class="btn btn-outline-primary btn-sm rounded-pill px-3 btn-add-to-cart" data-id="<?= $product['id'] ?>">Add</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <div class="mt-5 d-flex justify-content-center admin-pagination">
                <?= $pager->links('default', 'bs5') ?>
            </div>
        </div>
    </div>
</div>

<!-- Toast Container -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="liveToast" class="toast align-items-center text-white bg-primary border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage">
                Product added to cart!
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add to Cart
    document.querySelectorAll('.btn-add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-id');
            const originalText = this.innerHTML;
            this.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
            this.disabled = true;

            fetch('<?= base_url('cart/add') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `product_id=${productId}&qty=1`
            })
            .then(response => response.json())
            .then(data => {
                this.innerHTML = originalText;
                this.disabled = false;
                
                if (data.status === 'success') {
                    showToast(data.message, 'bg-success');
                    // Update cart count in header if exists
                    const cartCount = document.querySelector('.cart-badge');
                    if (cartCount) cartCount.innerText = data.count;
                } else {
                    showToast(data.message, 'bg-danger');
                    if (data.redirect) {
                        setTimeout(() => {
                            window.location.href = data.redirect;
                        }, 1500);
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                this.innerHTML = originalText;
                this.disabled = false;
            });
        });
    });

    // Wishlist Toggle
    document.querySelectorAll('.btn-wishlist').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-id');
            const icon = this.querySelector('i');
            
            fetch('<?= base_url('wishlist/toggle') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `product_id=${productId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    showToast(data.message, 'bg-success');
                    if (data.action === 'added') {
                        icon.classList.replace('far', 'fas');
                    } else {
                        icon.classList.replace('fas', 'far');
                    }
                    const badge = document.querySelector('.wishlist-badge');
                    if (badge) badge.innerText = data.count;
                } else {
                    showToast(data.message, 'bg-danger');
                    if (data.redirect) {
                        setTimeout(() => {
                            window.location.href = data.redirect;
                        }, 1500);
                    }
                }
            })
            .catch(error => console.error('Error:', error));
        });
    });

    function showToast(message, bgColor = 'bg-primary') {
        const toastEl = document.getElementById('liveToast');
        const toastMsg = document.getElementById('toastMessage');
        toastEl.classList.remove('bg-primary', 'bg-danger', 'bg-success');
        toastEl.classList.add(bgColor);
        toastMsg.innerText = message;
        const toast = new bootstrap.Toast(toastEl);
        toast.show();
    }
});
</script>

<style>
    .product-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important;
    }
    .btn-white {
        background: white;
        border: none;
    }
    .form-range::-webkit-slider-thumb {
        background: #4e73df;
    }
    .page-link {
        color: #555;
    }
    .page-item.active .page-link {
        background-color: #4e73df;
        border-color: #4e73df;
    }
    .btn-wishlist {
        z-index: 10;
    }
</style>

<?= $this->endSection() ?>
