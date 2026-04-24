<?= $this->extend('public_layout') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="py-5 bg-light mb-5">
    <div class="container text-center py-5">
        <h1 class="display-4 fw-bold text-dark mb-3">Our Story</h1>
        <p class="lead text-muted mx-auto" style="max-width: 700px;">We are more than just a store. We are a community of passionate individuals dedicated to delivering quality and style to your lifestyle.</p>
    </div>
</section>

<div class="container pb-5">
    <!-- Mission & Vision -->
    <div class="row align-items-center mb-5 pb-5">
        <div class="col-md-6 mb-4 mb-md-0">
            <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-4 shadow" alt="Our Team">
        </div>
        <div class="col-md-6 ps-md-5">
            <h2 class="fw-bold mb-4">Crafting Excellence Since 2024</h2>
            <p class="text-muted mb-4">Starting as a small family project, E-COM has grown into a premium destination for shoppers worldwide. Our mission is simple: to provide high-quality products that combine functionality with exceptional design.</p>
            <div class="row">
                <div class="col-sm-6 mb-3">
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-check-circle text-primary me-2"></i>
                        <span class="fw-bold">Premium Quality</span>
                    </div>
                    <p class="small text-muted">We source only the finest materials for our products.</p>
                </div>
                <div class="col-sm-6 mb-3">
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-check-circle text-primary me-2"></i>
                        <span class="fw-bold">Fast Delivery</span>
                    </div>
                    <p class="small text-muted">Global shipping network for lightning fast arrivals.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Our Values -->
    <div class="bg-primary text-white rounded-4 p-5 mb-5 shadow-lg">
        <div class="row text-center">
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="display-4 fw-bold mb-2">10k+</div>
                <div class="text-white-50">Happy Customers</div>
            </div>
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="display-4 fw-bold mb-2">500+</div>
                <div class="text-white-50">Unique Products</div>
            </div>
            <div class="col-md-4">
                <div class="display-4 fw-bold mb-2">99%</div>
                <div class="text-white-50">Customer Satisfaction</div>
            </div>
        </div>
    </div>

    <!-- Contact Info -->
    <div class="row mt-5 pt-5 text-center">
        <div class="col-12 mb-4">
            <h2 class="fw-bold">Connect With Us</h2>
        </div>
        <div class="col-md-4">
            <div class="p-4">
                <i class="fas fa-map-marker-alt fa-2x text-primary mb-3"></i>
                <h5>Our Office</h5>
                <p class="text-muted small">123 Tech Square, New Delhi, India</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4">
                <i class="fas fa-envelope fa-2x text-primary mb-3"></i>
                <h5>Email Us</h5>
                <p class="text-muted small">support@e-com.com</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4">
                <i class="fas fa-phone-alt fa-2x text-primary mb-3"></i>
                <h5>Call Us</h5>
                <p class="text-muted small">+91 98765 43210</p>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
