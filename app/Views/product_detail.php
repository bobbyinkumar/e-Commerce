<?= $this->extend('public_layout') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('shop') ?>" class="text-decoration-none">Shop</a></li>
            <li class="breadcrumb-item active" aria-current="page">Premium Smart Watch</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Product Images -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden mb-3">
                <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" id="mainImage" class="img-fluid" alt="Product">
            </div>
            <div class="row g-2">
                <div class="col-3">
                    <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-1.2.1&auto=format&fit=crop&w=200&q=60" class="img-fluid rounded border cursor-pointer thumbnail active" onclick="changeImage(this.src)">
                </div>
                <div class="col-3">
                    <img src="https://images.unsplash.com/photo-1508685096489-7aac291bd5b3?ixlib=rb-1.2.1&auto=format&fit=crop&w=200&q=60" class="img-fluid rounded border cursor-pointer thumbnail" onclick="changeImage(this.src)">
                </div>
                <div class="col-3">
                    <img src="https://images.unsplash.com/photo-1544117518-30dd5ff7a986?ixlib=rb-1.2.1&auto=format&fit=crop&w=200&q=60" class="img-fluid rounded border cursor-pointer thumbnail" onclick="changeImage(this.src)">
                </div>
            </div>
        </div>

        <!-- Product Info -->
        <div class="col-lg-6">
            <div class="ps-lg-4">
                <h1 class="fw-bold mb-2">Premium Smart Watch S Series</h1>
                <div class="d-flex align-items-center mb-3">
                    <div class="text-warning me-2">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                    </div>
                    <span class="text-muted small">(124 Customer Reviews)</span>
                </div>
                
                <div class="mb-4">
                    <span class="h3 fw-bold text-primary">₹4,500</span>
                    <span class="text-muted text-decoration-line-through ms-2">₹5,200</span>
                    <span class="badge bg-success ms-2">15% OFF</span>
                </div>

                <p class="text-muted mb-4">Experience the future on your wrist. Our Premium S Series Smart Watch combines elegant design with cutting-edge health tracking, seamless notifications, and a battery life that keeps up with your lifestyle.</p>

                <hr class="my-4 opacity-10">

                <!-- Color Selection -->
                <div class="mb-4">
                    <h6 class="fw-bold small text-uppercase mb-3">Color: <span id="colorName" class="text-muted fw-normal">Midnight Black</span></h6>
                    <div class="d-flex gap-2">
                        <div class="color-option active" style="background-color: #000;" onclick="selectColor('Midnight Black', this)"></div>
                        <div class="color-option" style="background-color: #ccc;" onclick="selectColor('Silver Mist', this)"></div>
                        <div class="color-option" style="background-color: #e2c0b6;" onclick="selectColor('Rose Gold', this)"></div>
                    </div>
                </div>

                <!-- Quantity & Add to Cart -->
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="input-group" style="width: 130px;">
                        <button class="btn btn-outline-secondary" type="button" onclick="updateQty(-1)">-</button>
                        <input type="text" id="quantity" class="form-control text-center" value="1">
                        <button class="btn btn-outline-secondary" type="button" onclick="updateQty(1)">+</button>
                    </div>
                    <button class="btn btn-primary btn-lg flex-grow-1 px-4"><i class="fas fa-shopping-cart me-2"></i> Add to Cart</button>
                </div>

                <button class="btn btn-outline-danger w-100 mb-4"><i class="far fa-heart me-2"></i> Add to Wishlist</button>

                <!-- Shipping Info -->
                <div class="card bg-light border-0 p-3 mb-4">
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-truck text-primary me-2"></i>
                        <span class="small fw-bold">Free Shipping</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-shield-alt text-primary me-2"></i>
                        <span class="small fw-bold">2 Year Warranty</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Details Tabs -->
    <div class="mt-5 pt-4">
        <ul class="nav nav-tabs border-bottom-0 gap-2" id="productTabs">
            <li class="nav-item">
                <button class="nav-link active border-0 rounded-top fw-bold px-4" data-bs-toggle="tab" data-bs-target="#desc">Description</button>
            </li>
            <li class="nav-item">
                <button class="nav-link border-0 rounded-top fw-bold px-4" data-bs-toggle="tab" data-bs-target="#specs">Specifications</button>
            </li>
            <li class="nav-item">
                <button class="nav-link border-0 rounded-top fw-bold px-4" data-bs-toggle="tab" data-bs-target="#reviews">Reviews (124)</button>
            </li>
        </ul>
        <div class="tab-content bg-white p-4 rounded-bottom shadow-sm border">
            <div class="tab-pane fade show active" id="desc">
                <p>The S Series Smart Watch is the ultimate companion for your daily activities. Whether you are a fitness enthusiast or a busy professional, this watch is designed to enhance your productivity and well-being.</p>
                <ul>
                    <li>1.4" AMOLED Display with Sapphire Glass</li>
                    <li>Advanced Heart Rate & SpO2 Monitoring</li>
                    <li>Built-in GPS for accurate workout tracking</li>
                    <li>Water resistant up to 50 meters</li>
                    <li>Up to 10 days of battery life</li>
                </ul>
            </div>
            <div class="tab-pane fade" id="specs">
                <table class="table table-sm">
                    <tr><th class="w-25">Brand</th><td>E-COM Premium</td></tr>
                    <tr><th>Model</th><td>S Series 2024</td></tr>
                    <tr><th>Display</th><td>1.4 inch AMOLED</td></tr>
                    <tr><th>Battery</th><td>350mAh (Lithium Polymer)</td></tr>
                    <tr><th>Weight</th><td>42g</td></tr>
                </table>
            </div>
            <div class="tab-pane fade" id="reviews">
                <div class="d-flex mb-4">
                    <div class="me-4 text-center">
                        <h1 class="display-4 fw-bold text-primary mb-0">4.5</h1>
                        <div class="text-warning small mb-1">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                        </div>
                        <p class="text-muted small">Total Reviews</p>
                    </div>
                </div>
                <!-- Single Review -->
                <div class="border-top pt-3 mt-3">
                    <div class="d-flex justify-content-between">
                        <h6 class="fw-bold mb-1">John Doe <span class="text-warning ms-2 small"><i class="fas fa-star"></i> 5</span></h6>
                        <span class="text-muted small">April 20, 2026</span>
                    </div>
                    <p class="small text-muted">Absolutely love the design and the battery life is incredible. Worth every rupee!</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .thumbnail {
        cursor: pointer;
        opacity: 0.6;
        transition: all 0.3s ease;
    }
    .thumbnail:hover, .thumbnail.active {
        opacity: 1;
        border-color: #4e73df !important;
    }
    .color-option {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        cursor: pointer;
        border: 2px solid transparent;
        transition: all 0.2s ease;
    }
    .color-option.active {
        border-color: #4e73df;
        transform: scale(1.1);
    }
    .nav-tabs .nav-link {
        color: #555;
        background-color: #f8f9fc;
    }
    .nav-tabs .nav-link.active {
        color: white;
        background-color: #4e73df;
    }
</style>

<script>
    function changeImage(src) {
        document.getElementById('mainImage').src = src;
        document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active'));
        event.target.classList.add('active');
    }

    function selectColor(name, el) {
        document.getElementById('colorName').innerText = name;
        document.querySelectorAll('.color-option').forEach(c => c.classList.remove('active'));
        el.classList.add('active');
    }

    function updateQty(val) {
        let qty = document.getElementById('quantity');
        let current = parseInt(qty.value);
        if (current + val >= 1) qty.value = current + val;
    }
</script>

<?= $this->endSection() ?>
