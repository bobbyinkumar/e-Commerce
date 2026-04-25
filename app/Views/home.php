<?= $this->extend('public_layout') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-section position-relative overflow-hidden mb-5">
    <div class="container-fluid p-0">
        <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="hero-slide d-flex align-items-center" style="background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-6 text-white animate__animated animate__fadeInLeft">
                                    <h1 class="display-3 fw-bold mb-4">Elevate Your Style</h1>
                                    <p class="lead mb-5 opacity-75">Discover our premium collection of fashion and accessories curated just for you.</p>
                                    <div class="d-flex gap-3">
                                        <a href="<?= base_url('shop') ?>" class="btn btn-primary btn-lg px-5 py-3 rounded-pill">Shop Now</a>
                                        <a href="<?= base_url('categories') ?>" class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill">Browse Categories</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="hero-slide d-flex align-items-center" style="background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.unsplash.com/photo-1491553895911-0055eca6402d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');">
                        <div class="container">
                            <div class="row justify-content-end">
                                <div class="col-lg-6 text-white text-end animate__animated animate__fadeInRight">
                                    <h1 class="display-3 fw-bold mb-4">New Arrivals</h1>
                                    <p class="lead mb-5 opacity-75">Get ahead of the curve with our latest drops in tech and lifestyle.</p>
                                    <div class="d-flex gap-3 justify-content-end">
                                        <a href="<?= base_url('shop') ?>" class="btn btn-primary btn-lg px-5 py-3 rounded-pill">Explore</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
            </button>
        </div>
    </div>
</section>

<!-- Featured Categories -->
<section class="container mb-5 py-4">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h2 class="fw-bold mb-0">Shop by Category</h2>
            <p class="text-muted mb-0">Explore our wide range of products</p>
        </div>
        <a href="<?= base_url('categories') ?>" class="btn btn-link text-primary text-decoration-none fw-bold">View All <i class="fas fa-arrow-right ms-1"></i></a>
    </div>
    
    <div class="row g-4">
        <?php foreach ($categories as $cat): ?>
        <div class="col-md-4 col-6">
            <a href="<?= base_url('shop?category=' . $cat['slug']) ?>" class="category-card text-decoration-none">
                <div class="card border-0 shadow-sm overflow-hidden h-100">
                    <div class="position-relative">
                        <?php 
                            $catName = strtolower($cat['name']);
                            $defaultCatImage = 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=800&q=80';
                            
                            if (str_contains($catName, 'elect') || str_contains($catName, 'gadget')) {
                                $defaultCatImage = 'https://images.unsplash.com/photo-1498049794561-7780e7231661?auto=format&fit=crop&w=800&q=80';
                            } elseif (str_contains($catName, 'fash') || str_contains($catName, 'cloth')) {
                                $defaultCatImage = 'https://images.unsplash.com/photo-1445205170230-053b83016050?auto=format&fit=crop&w=800&q=80';
                            } elseif (str_contains($catName, 'home') || str_contains($catName, 'decor')) {
                                $defaultCatImage = 'https://images.unsplash.com/photo-1556228453-efd6c1ff04f6?auto=format&fit=crop&w=800&q=80';
                            } elseif (str_contains($catName, 'beauty') || str_contains($catName, 'care')) {
                                $defaultCatImage = 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=800&q=80';
                            } elseif (str_contains($catName, 'kitchen')) {
                                $defaultCatImage = 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=800&q=80';
                            }
                            
                            $catImage = !empty($cat['image']) ? base_url($cat['image']) : $defaultCatImage;
                        ?>
                        <img src="<?= $catImage ?>" class="card-img-top" alt="<?= esc($cat['name']) ?>" style="height: 250px; object-fit: cover;">
                        <div class="category-overlay d-flex align-items-center justify-content-center">
                            <h4 class="text-white fw-bold mb-0"><?= esc($cat['name']) ?></h4>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Features Row -->
<section class="bg-light py-5 mb-5">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="feature-icon mb-3 text-primary fs-2">
                    <i class="fas fa-shipping-fast"></i>
                </div>
                <h6 class="fw-bold">Free Shipping</h6>
                <p class="small text-muted mb-0">On orders over ₹999</p>
            </div>
            <div class="col-md-3">
                <div class="feature-icon mb-3 text-primary fs-2">
                    <i class="fas fa-undo"></i>
                </div>
                <h6 class="fw-bold">Easy Returns</h6>
                <p class="small text-muted mb-0">30-day money back guarantee</p>
            </div>
            <div class="col-md-3">
                <div class="feature-icon mb-3 text-primary fs-2">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h6 class="fw-bold">Secure Payment</h6>
                <p class="small text-muted mb-0">100% protected payments</p>
            </div>
            <div class="col-md-3">
                <div class="feature-icon mb-3 text-primary fs-2">
                    <i class="fas fa-headset"></i>
                </div>
                <h6 class="fw-bold">24/7 Support</h6>
                <p class="small text-muted mb-0">Dedicated customer care</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="container mb-5 py-4">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h2 class="fw-bold mb-0">Featured Products</h2>
            <p class="text-muted mb-0">Handpicked for your lifestyle</p>
        </div>
        <a href="<?= base_url('shop') ?>" class="btn btn-link text-primary text-decoration-none fw-bold">Shop All <i class="fas fa-arrow-right ms-1"></i></a>
    </div>

    <div class="row g-4">
        <?php foreach ($featured_products as $product): ?>
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm h-100 product-card">
                <div class="position-relative overflow-hidden">
                    <?php 
                        $image = !empty($product['primary_image']) ? base_url($product['primary_image']) : 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60';
                    ?>
                    <a href="<?= base_url('product/' . $product['slug']) ?>">
                        <img src="<?= $image ?>" class="card-img-top" alt="<?= esc($product['name']) ?>" style="height: 250px; object-fit: cover;">
                    </a>
                    <button class="btn btn-white btn-sm position-absolute top-0 end-0 m-3 rounded-circle shadow-sm btn-wishlist" data-id="<?= $product['id'] ?>">
                        <i class="far fa-heart text-danger"></i>
                    </button>
                    <?php if ($product['sale_price'] < $product['price'] && $product['sale_price'] > 0): ?>
                        <span class="badge bg-danger position-absolute top-0 start-0 m-3">Sale</span>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-1 text-uppercase"><?= esc($product['category_name']) ?></p>
                    <h6 class="card-title fw-bold mb-2">
                        <a href="<?= base_url('product/' . $product['slug']) ?>" class="text-dark text-decoration-none"><?= esc($product['name']) ?></a>
                    </h6>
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
                        <div>
                            <?php if ($product['sale_price'] < $product['price'] && $product['sale_price'] > 0): ?>
                                <span class="fw-bold text-primary fs-5">₹<?= number_format($product['sale_price'], 2) ?></span>
                                <span class="text-muted text-decoration-line-through small ms-2">₹<?= number_format($product['price'], 2) ?></span>
                            <?php else: ?>
                                <span class="fw-bold text-primary fs-5">₹<?= number_format($product['price'], 2) ?></span>
                            <?php endif; ?>
                        </div>
                        <button class="btn btn-outline-primary btn-sm rounded-pill px-3 btn-add-to-cart" data-id="<?= $product['id'] ?>">Add</button>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Newsletter -->
<section class="container mb-5">
    <div class="rounded-4 overflow-hidden bg-primary p-5 text-white text-center shadow-lg position-relative">
        <div class="position-absolute top-0 start-0 w-100 h-100 opacity-25" style="background: url('https://www.transparenttextures.com/patterns/cubes.png');"></div>
        <div class="position-relative z-1">
            <h2 class="fw-bold mb-3">Join the Club</h2>
            <p class="mb-4 opacity-75 mx-auto" style="max-width: 500px;">Subscribe to our newsletter and get 10% off your first purchase plus exclusive access to new drops.</p>
            <form class="d-flex flex-column flex-sm-row justify-content-center gap-2 mx-auto" style="max-width: 500px;">
                <input type="email" class="form-control form-control-lg border-0 px-4 py-3 rounded-pill" placeholder="Enter your email">
                <button type="submit" class="btn btn-dark btn-lg px-5 py-3 rounded-pill">Subscribe</button>
            </form>
        </div>
    </div>
</section>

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

<style>
    .hero-slide {
        height: 600px;
        background-size: cover !important;
        background-position: center !important;
    }
    .category-card {
        transition: transform 0.3s ease;
    }
    .category-card:hover {
        transform: scale(1.02);
    }
    .category-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.3);
        transition: background 0.3s ease;
    }
    .category-card:hover .category-overlay {
        background: rgba(0,0,0,0.5);
    }
    .product-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    .btn-white {
        background: white;
        border: none;
    }
    .feature-icon {
        width: 60px;
        height: 60px;
        line-height: 60px;
        margin: 0 auto;
        background: white;
        border-radius: 50%;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Reuse AJAX logic from shop if needed, or add here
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

<?= $this->endSection() ?>
