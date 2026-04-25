<?= $this->extend('public_layout') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('shop') ?>" class="text-decoration-none">Shop</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= esc($product['name']) ?></li>
        </ol>
    </nav>

    <div class="row g-5">
        <!-- Product Images -->
        <div class="col-lg-6">
            <div class="product-gallery">
                <div class="main-image-container mb-3 rounded-4 overflow-hidden shadow-sm">
                    <?php 
                        $mainImage = !empty($images) ? base_url($images[0]['image_path']) : 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=1000&q=80';
                    ?>
                    <img src="<?= $mainImage ?>" id="main-product-image" class="w-100 h-100 object-fit-cover" style="aspect-ratio: 1/1;" alt="<?= esc($product['name']) ?>">
                </div>
                <div class="row g-2">
                    <?php foreach ($images as $img): ?>
                    <div class="col-3">
                        <div class="thumbnail-container rounded-3 overflow-hidden cursor-pointer shadow-sm border border-2 border-transparent">
                            <img src="<?= base_url($img['image_path']) ?>" class="w-100 h-100 object-fit-cover thumbnail-img" style="aspect-ratio: 1/1;" onclick="changeMainImage(this.src)">
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Product Details -->
        <div class="col-lg-6">
            <div class="ps-lg-4">
                <p class="text-primary fw-bold text-uppercase mb-1" style="letter-spacing: 1px;"><?= esc($product['category_name']) ?></p>
                <h1 class="display-5 fw-bold mb-3"><?= esc($product['name']) ?></h1>
                
                <div class="d-flex align-items-center mb-4">
                    <div class="text-warning me-2">
                        <?php 
                            $rating = $product['rating'] ?? 0;
                            $fullStars = floor($rating);
                            $halfStar = ($rating - $fullStars) >= 0.5 ? 1 : 0;
                            $emptyStars = 5 - $fullStars - $halfStar;
                            
                            for ($i = 0; $i < $fullStars; $i++) echo '<i class="fas fa-star"></i>';
                            if ($halfStar) echo '<i class="fas fa-star-half-alt"></i>';
                            for ($i = 0; $i < $emptyStars; $i++) echo '<i class="far fa-star"></i>';
                        ?>
                    </div>
                    <span class="text-muted fw-bold"><?= number_format($rating, 1) ?></span>
                    <span class="mx-2 text-muted">|</span>
                    <a href="#reviews" class="text-muted text-decoration-none fw-bold small"><?= $product['review_count'] ?? 0 ?> Reviews</a>
                </div>

                <div class="mb-4">
                    <?php if ($product['sale_price'] > 0 && $product['sale_price'] < $product['price']): ?>
                        <h2 class="fw-bold text-primary mb-0">₹<?= number_format($product['sale_price'], 2) ?></h2>
                        <span class="text-muted text-decoration-line-through">₹<?= number_format($product['price'], 2) ?></span>
                        <span class="badge bg-danger ms-2">SAVE <?= round((($product['price'] - $product['sale_price']) / $product['price']) * 100) ?>%</span>
                    <?php else: ?>
                        <h2 class="fw-bold text-primary mb-0">₹<?= number_format($product['price'], 2) ?></h2>
                    <?php endif; ?>
                </div>

                <p class="text-muted mb-5 lead"><?= esc($product['description']) ?></p>

                <div class="row g-3 mb-5">
                    <div class="col-md-4">
                        <div class="input-group border rounded-pill overflow-hidden bg-light shadow-sm">
                            <button class="btn btn-light px-3 py-2 border-0" onclick="updateQty(-1)">-</button>
                            <input type="text" id="product-qty" class="form-control border-0 text-center bg-light fw-bold" value="1" readonly>
                            <button class="btn btn-light px-3 py-2 border-0" onclick="updateQty(1)">+</button>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <button class="btn btn-primary w-100 py-3 rounded-pill shadow-sm fw-bold btn-add-to-cart-detail" data-id="<?= $product['id'] ?>">
                            <i class="fas fa-shopping-cart me-2"></i> Add to Cart
                        </button>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-outline-danger w-100 py-3 rounded-pill shadow-sm fw-bold btn-wishlist-detail" data-id="<?= $product['id'] ?>">
                            <i class="<?= $product['is_wishlisted'] ? 'fas' : 'far' ?> fa-heart me-2"></i> 
                            <?= $product['is_wishlisted'] ? 'In Wishlist' : 'Add to Wishlist' ?>
                        </button>
                    </div>
                </div>

                <div class="border-top pt-4">
                    <div class="row g-4">
                        <div class="col-6">
                            <div class="d-flex align-items-center">
                                <div class="bg-light p-3 rounded-circle me-3">
                                    <i class="fas fa-truck text-primary"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0">Free Shipping</h6>
                                    <p class="small text-muted mb-0">On orders over ₹999</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center">
                                <div class="bg-light p-3 rounded-circle me-3">
                                    <i class="fas fa-shield-alt text-primary"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0">Secure Payment</h6>
                                    <p class="small text-muted mb-0">100% encrypted</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reviews Section -->
    <div id="reviews" class="mt-5 pt-5 border-top">
        <div class="row">
            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-5">
                    <h3 class="fw-bold mb-0">Customer Reviews</h3>
                    <button class="btn btn-dark rounded-pill px-4" data-bs-toggle="collapse" data-bs-target="#reviewFormCollapse">Write a Review</button>
                </div>

                <!-- Review Form -->
                <div class="collapse mb-5" id="reviewFormCollapse">
                    <div class="card border-0 shadow-sm p-4 bg-light">
                        <h5 class="fw-bold mb-4">Submit Your Review</h5>
                        <?php if (session()->get('isLoggedIn')): ?>
                        <form id="reviewSubmitForm">
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-uppercase">Rating</label>
                                <div class="rating-input d-flex gap-2 fs-3 text-warning cursor-pointer">
                                    <i class="far fa-star rating-star" data-rating="1"></i>
                                    <i class="far fa-star rating-star" data-rating="2"></i>
                                    <i class="far fa-star rating-star" data-rating="3"></i>
                                    <i class="far fa-star rating-star" data-rating="4"></i>
                                    <i class="far fa-star rating-star" data-rating="5"></i>
                                    <input type="hidden" name="rating" id="selected-rating" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-uppercase">Your Comment</label>
                                <textarea name="comment" class="form-control border-0 bg-white" rows="4" placeholder="Tell us what you think about this product..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill shadow-sm fw-bold" id="btn-submit-review">Post Review</button>
                        </form>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <p class="mb-3">Please login to write a review.</p>
                                <a href="<?= base_url('login') ?>" class="btn btn-primary rounded-pill px-4">Login Now</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Reviews List -->
                <div class="reviews-list">
                    <?php if (empty($reviews)): ?>
                        <div class="text-center py-5 border rounded-4 border-dashed bg-light">
                            <p class="text-muted mb-0">No reviews yet. Be the first to review this product!</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($reviews as $rev): ?>
                        <div class="review-item mb-4 pb-4 border-bottom">
                            <div class="d-flex justify-content-between mb-2">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold me-3" style="width: 40px; height: 40px;">
                                        <?= strtoupper(substr($rev['user_name'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-0"><?= esc($rev['user_name']) ?></h6>
                                        <div class="text-warning small">
                                            <?php for($i=0; $i<$rev['rating']; $i++) echo '<i class="fas fa-star"></i>'; ?>
                                            <?php for($i=0; $i<(5-$rev['rating']); $i++) echo '<i class="far fa-star"></i>'; ?>
                                        </div>
                                    </div>
                                </div>
                                <span class="text-muted small"><?= date('M d, Y', strtotime($rev['created_at'])) ?></span>
                            </div>
                            <p class="text-muted mb-0 ps-5 ms-1"><?= esc($rev['comment']) ?></p>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="col-lg-4">
                <!-- Rating Summary can go here -->
            </div>
        </div>
    </div>
</div>

<style>
    .cursor-pointer { cursor: pointer; }
    .thumbnail-container:hover, .thumbnail-container.active {
        border-color: #4e73df !important;
    }
    .border-dashed { border-style: dashed !important; }
</style>

<script>
function changeMainImage(src) {
    document.getElementById('main-product-image').src = src;
}

function updateQty(val) {
    const qtyInput = document.getElementById('product-qty');
    let currentQty = parseInt(qtyInput.value);
    currentQty += val;
    if (currentQty < 1) currentQty = 1;
    qtyInput.value = currentQty;
}

document.addEventListener('DOMContentLoaded', function() {
    // Star Rating Selection
    const stars = document.querySelectorAll('.rating-star');
    stars.forEach(star => {
        star.addEventListener('mouseover', function() {
            const rating = this.dataset.rating;
            highlightStars(rating);
        });
        
        star.addEventListener('click', function() {
            const rating = this.dataset.rating;
            document.getElementById('selected-rating').value = rating;
            lockStars(rating);
        });
    });

    function highlightStars(rating) {
        stars.forEach(s => {
            if (s.dataset.rating <= rating) {
                s.classList.replace('far', 'fas');
            } else {
                s.classList.replace('fas', 'far');
            }
        });
    }

    function lockStars(rating) {
        highlightStars(rating);
    }

    // Submit Review AJAX
    const reviewForm = document.getElementById('reviewSubmitForm');
    if (reviewForm) {
        reviewForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('btn-submit-review');
            const formData = new FormData(this);
            
            btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Posting...';
            btn.disabled = true;

            fetch('<?= base_url('product/review/submit') ?>', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                btn.innerHTML = 'Post Review';
                btn.disabled = false;
                if (data.status === 'success') {
                    showToast(data.message, 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showToast(data.message, 'danger');
                }
            })
            .catch(error => {
                btn.innerHTML = 'Post Review';
                btn.disabled = false;
                showToast('Something went wrong. Please try again.', 'danger');
            });
        });
    }

    // Add to Cart Detail
    document.querySelector('.btn-add-to-cart-detail').addEventListener('click', function() {
        const id = this.dataset.id;
        const qty = document.getElementById('product-qty').value;
        this.disabled = true;

        fetch('<?= base_url('cart/add') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: `product_id=${id}&qty=${qty}`
        })
        .then(response => response.json())
        .then(data => {
            this.disabled = false;
            if (data.status === 'success') {
                showToast(data.message, 'success');
                const badge = document.querySelector('.cart-badge');
                if (badge) badge.innerText = data.count;
            } else {
                showToast(data.message, 'danger');
                if (data.redirect) setTimeout(() => window.location.href = data.redirect, 1500);
            }
        });
    });

    // Wishlist Toggle Detail
    document.querySelector('.btn-wishlist-detail').addEventListener('click', function() {
        const id = this.dataset.id;
        this.disabled = true;

        fetch('<?= base_url('wishlist/toggle') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: `product_id=${id}`
        })
        .then(response => response.json())
        .then(data => {
            this.disabled = false;
            if (data.status === 'success') {
                showToast(data.message, 'success');
                const icon = this.querySelector('i');
                if (data.action === 'added') {
                    icon.classList.replace('far', 'fas');
                    this.innerHTML = '<i class="fas fa-heart me-2"></i> In Wishlist';
                } else {
                    icon.classList.replace('fas', 'far');
                    this.innerHTML = '<i class="far fa-heart me-2"></i> Add to Wishlist';
                }
                const badge = document.querySelector('.wishlist-badge');
                if (badge) badge.innerText = data.count;
            } else {
                showToast(data.message, 'danger');
                if (data.redirect) setTimeout(() => window.location.href = data.redirect, 1500);
            }
        });
    });
});
</script>

<?= $this->endSection() ?>
