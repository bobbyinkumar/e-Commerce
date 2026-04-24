<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="mb-4">
    <a href="<?= base_url('admin/products') ?>" class="btn btn-secondary btn-sm">Back to List</a>
</div>

<?php if (session()->getFlashdata('errors')) : ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0">Edit Product: <?= esc($product['name']) ?></h5>
    </div>
    <div class="card-body">
        <form action="<?= base_url('admin/products/update/' . $product['id']) ?>" method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Product Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="<?= old('name', $product['name']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="category_id" class="form-label">Category</label>
                    <select name="category_id" id="category_id" class="form-select" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category) : ?>
                            <option value="<?= $category['id'] ?>" <?= old('category_id', $product['category_id']) == $category['id'] ? 'selected' : '' ?>><?= $category['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="price" class="form-label">Price (₹)</label>
                    <input type="number" name="price" id="price" class="form-control" value="<?= old('price', $product['price']) ?>" step="0.01" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="stock_qty" class="form-label">Stock Quantity</label>
                    <input type="number" name="stock_qty" id="stock_qty" class="form-control" value="<?= old('stock_qty', $product['stock_qty']) ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="active" <?= old('status', $product['status']) == 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= old('status', $product['status']) == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="image" class="form-label">Product Image</label>
                    <div class="mb-2">
                        <?php if (!empty($primary_image)) : ?>
                            <img src="<?= base_url($primary_image['image_path']) ?>" alt="" class="img-thumbnail" style="height: 100px; width: 100px; object-fit: cover;">
                        <?php else : ?>
                            <div class="img-thumbnail d-flex align-items-center justify-content-center bg-light" style="height: 100px; width: 100px;">
                                <i class="fas fa-box fa-2x text-muted"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <input type="file" name="image" id="image" class="form-control">
                    <small class="text-muted">Change image if needed</small>
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" class="form-control" rows="4"><?= old('description', $product['description']) ?></textarea>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Update Product</button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
