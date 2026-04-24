<?= $this->extend('public_layout') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-lg-3 mb-4">
            <div class="card border-0 shadow-sm p-4 sticky-top" style="top: 100px;">
                <h5 class="fw-bold mb-4">Filters</h5>
                
                <!-- Category Filter -->
                <div class="mb-4">
                    <h6 class="fw-bold small text-uppercase mb-3">Category</h6>
                    <div class="list-group list-group-flush border-0">
                        <a href="<?= base_url('shop') ?>" class="list-group-item list-group-item-action border-0 px-0 py-1 small <?= !$current_category ? 'text-primary fw-bold' : 'text-muted' ?>">
                            All Categories
                        </a>
                        <?php foreach ($categories as $cat): ?>
                            <a href="<?= base_url('shop?category=' . $cat['slug']) ?>" class="list-group-item list-group-item-action border-0 px-0 py-1 small <?= $current_category === $cat['slug'] ? 'text-primary fw-bold' : 'text-muted' ?>">
                                <?= esc($cat['name']) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Price Range -->
                <div class="mb-4">
                    <h6 class="fw-bold small text-uppercase mb-3">Price Range</h6>
                    <input type="range" class="form-range" min="0" max="50000" step="1000" id="priceRange">
                    <div class="d-flex justify-content-between">
                        <span class="small text-muted">₹0</span>
                        <span class="small text-muted">₹50,000+</span>
                    </div>
                </div>

                <!-- Rating -->
                <div class="mb-4">
                    <h6 class="fw-bold small text-uppercase mb-3">Customer Rating</h6>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="rate4">
                        <label class="form-check-label small text-warning" for="rate4">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i> & up
                        </label>
                    </div>
                </div>

                <button class="btn btn-primary w-100 mt-3">Apply Filters</button>
            </div>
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
                    <select class="form-select form-select-sm border-0 bg-light" style="width: 150px;">
                        <option>Newest First</option>
                        <option>Price: Low to High</option>
                        <option>Price: High to Low</option>
                        <option>Popularity</option>
                    </select>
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
                                <button class="btn btn-white btn-sm position-absolute top-0 end-0 m-3 rounded-circle shadow-sm"><i class="far fa-heart text-danger"></i></button>
                            </div>
                            <div class="card-body">
                                <p class="text-muted small mb-1 text-uppercase"><?= esc($product['category_name']) ?></p>
                                <h6 class="card-title fw-bold mb-2"><?= esc($product['name']) ?></h6>
                                <div class="mb-2 small text-warning">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                                    <span class="text-muted ms-1">(<?= rand(10, 500) ?>)</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <span class="fw-bold text-primary fs-5">₹<?= number_format($product['price'], 2) ?></span>
                                    <button class="btn btn-outline-primary btn-sm rounded-pill px-3">Add</button>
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
</style>

<?= $this->endSection() ?>
