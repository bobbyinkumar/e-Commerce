<?= $this->extend('public_layout') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-section bg-light py-5 mb-5" style="background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'); background-size: cover; background-position: center; min-height: 500px; display: flex; align-items: center;">
    <div class="container text-white text-center">
        <h1 class="display-3 fw-bold mb-4">Elevate Your Lifestyle</h1>
        <p class="lead mb-5">Discover our curated collection of premium products designed for modern living.</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="#" class="btn btn-primary btn-lg px-5 py-3 shadow">Shop Now</a>
            <a href="#" class="btn btn-outline-light btn-lg px-5 py-3">View Collections</a>
        </div>
    </div>
</section>

<div class="container">
    <!-- Featured Categories -->
    <div class="row mb-5 text-center">
        <div class="col-12 mb-4">
            <h2 class="fw-bold">Shop by Category</h2>
            <div class="bg-primary mx-auto" style="width: 50px; height: 3px;"></div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden h-100 category-card">
                <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" class="card-img-top" alt="Electronics">
                <div class="card-img-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-25">
                    <h3 class="text-white fw-bold">Electronics</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden h-100 category-card">
                <img src="https://images.unsplash.com/photo-1445205170230-053b83016050?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" class="card-img-top" alt="Fashion">
                <div class="card-img-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-25">
                    <h3 class="text-white fw-bold">Fashion</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden h-100 category-card">
                <img src="https://images.unsplash.com/photo-1556228453-efd6c1ff04f6?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" class="card-img-top" alt="Home">
                <div class="card-img-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-25">
                    <h3 class="text-white fw-bold">Home</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- New Arrivals -->
    <div class="row mb-5">
        <div class="col-12 mb-4 text-center">
            <h2 class="fw-bold">New Arrivals</h2>
            <div class="bg-primary mx-auto" style="width: 50px; height: 3px;"></div>
        </div>
        
        <!-- Product Card -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100 product-card">
                <div class="position-relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" class="card-img-top" alt="Product">
                    <span class="badge bg-danger position-absolute top-0 end-0 m-3">New</span>
                </div>
                <div class="card-body text-center">
                    <h5 class="card-title text-dark">Wireless Headphones</h5>
                    <p class="text-muted small">Electronics</p>
                    <div class="mb-2">
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star-half-alt text-warning"></i>
                    </div>
                    <p class="fw-bold text-primary fs-5">₹2,500</p>
                    <button class="btn btn-outline-primary btn-sm w-100 rounded-pill mt-2">Add to Cart</button>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100 product-card">
                <div class="position-relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" class="card-img-top" alt="Product">
                </div>
                <div class="card-body text-center">
                    <h5 class="card-title text-dark">Polaroid Camera</h5>
                    <p class="text-muted small">Electronics</p>
                    <div class="mb-2">
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="far fa-star text-warning"></i>
                    </div>
                    <p class="fw-bold text-primary fs-5">₹5,000</p>
                    <button class="btn btn-outline-primary btn-sm w-100 rounded-pill mt-2">Add to Cart</button>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100 product-card">
                <div class="position-relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" class="card-img-top" alt="Product">
                    <span class="badge bg-primary position-absolute top-0 start-0 m-3">Sale</span>
                </div>
                <div class="card-body text-center">
                    <h5 class="card-title text-dark">Face Serum Pro</h5>
                    <p class="text-muted small">Beauty</p>
                    <div class="mb-2">
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                    </div>
                    <p class="fw-bold text-primary fs-5">₹1,200 <span class="text-muted small text-decoration-line-through">₹1,500</span></p>
                    <button class="btn btn-outline-primary btn-sm w-100 rounded-pill mt-2">Add to Cart</button>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100 product-card">
                <div class="position-relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" class="card-img-top" alt="Product">
                </div>
                <div class="card-body text-center">
                    <h5 class="card-title text-dark">Red Nike Sneakers</h5>
                    <p class="text-muted small">Fashion</p>
                    <div class="mb-2">
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star-half-alt text-warning"></i>
                    </div>
                    <p class="fw-bold text-primary fs-5">₹7,500</p>
                    <button class="btn btn-outline-primary btn-sm w-100 rounded-pill mt-2">Add to Cart</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Benefits Section -->
    <div class="row py-5 bg-white shadow-sm rounded-4 text-center mt-5">
        <div class="col-md-3 mb-4 mb-md-0">
            <i class="fas fa-truck fa-3x text-primary mb-3"></i>
            <h5 class="fw-bold">Free Shipping</h5>
            <p class="text-muted small mb-0">On orders over ₹999</p>
        </div>
        <div class="col-md-3 mb-4 mb-md-0">
            <i class="fas fa-lock fa-3x text-primary mb-3"></i>
            <h5 class="fw-bold">Secure Payment</h5>
            <p class="text-muted small mb-0">100% secure transactions</p>
        </div>
        <div class="col-md-3 mb-4 mb-md-0">
            <i class="fas fa-undo fa-3x text-primary mb-3"></i>
            <h5 class="fw-bold">Easy Returns</h5>
            <p class="text-muted small mb-0">30-day money back guarantee</p>
        </div>
        <div class="col-md-3">
            <i class="fas fa-headset fa-3x text-primary mb-3"></i>
            <h5 class="fw-bold">24/7 Support</h5>
            <p class="text-muted small mb-0">We are here to help anytime</p>
        </div>
    </div>
</div>

<style>
    .category-card {
        transition: transform 0.3s ease;
        cursor: pointer;
    }
    .category-card:hover {
        transform: translateY(-10px);
    }
    .product-card {
        transition: all 0.3s ease;
    }
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    .product-card img {
        transition: transform 0.5s ease;
    }
    .product-card:hover img {
        transform: scale(1.1);
    }
</style>

<?= $this->endSection() ?>
