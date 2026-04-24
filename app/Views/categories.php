<?= $this->extend('public_layout') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Our Categories</h2>
        <p class="text-muted">Browse our wide range of collections curated just for you.</p>
        <div class="bg-primary mx-auto" style="width: 60px; height: 3px;"></div>
    </div>

    <div class="row">
        <?php foreach ($categories as $category): ?>
            <?php 
                // Default images if none provided in DB
                $defaultImage = 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80';
                if (stripos($category['name'], 'electronics') !== false) $defaultImage = 'https://images.unsplash.com/photo-1526733158272-60b4944e8744?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80';
                if (stripos($category['name'], 'fashion') !== false) $defaultImage = 'https://images.unsplash.com/photo-1445205170230-053b83016050?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80';
                if (stripos($category['name'], 'home') !== false) $defaultImage = 'https://images.unsplash.com/photo-1556228453-efd6c1ff04f6?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80';
                
                $image = !empty($category['image']) ? base_url('uploads/categories/' . $category['image']) : $defaultImage;
            ?>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm overflow-hidden h-100 category-hover">
                    <div class="position-relative">
                        <img src="<?= $image ?>" class="card-img-top" alt="<?= esc($category['name']) ?>" style="height: 250px; object-fit: cover;">
                        <div class="card-img-overlay d-flex flex-column justify-content-end bg-dark bg-opacity-25 p-4 text-shadow">
                            <h3 class="text-white fw-bold mb-0"><?= esc($category['name']) ?></h3>
                            <p class="text-white-50 small mb-0"><?= $category['product_count'] ?> Products</p>
                        </div>
                    </div>
                    <div class="card-body bg-white text-center">
                        <a href="<?= base_url('shop?category=' . $category['slug']) ?>" class="btn btn-outline-primary btn-sm rounded-pill px-4">Browse Collection</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
    .category-hover {
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
    .category-hover:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.12) !important;
    }
    .category-hover img {
        transition: transform 0.6s ease;
    }
    .category-hover:hover img {
        transform: scale(1.05);
    }
</style>

<?= $this->endSection() ?>
