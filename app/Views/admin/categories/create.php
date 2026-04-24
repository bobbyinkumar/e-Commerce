<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="mb-4">
    <a href="<?= base_url('admin/categories') ?>" class="btn btn-secondary btn-sm">Back to List</a>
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

<div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white py-3">
        <h5 class="mb-0">Add New Category</h5>
    </div>
    <div class="card-body p-4">
        <form action="<?= base_url('admin/categories/store') ?>" method="POST">
            <div class="row">
                <div class="col-md-8 mb-3">
                    <label for="name" class="form-label">Category Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="<?= old('name') ?>" placeholder="e.g. Smartphones, Clothing" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="sort_order" class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" id="sort_order" class="form-control" value="<?= old('sort_order', 0) ?>">
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" class="form-control" rows="4" placeholder="Brief description of this category"><?= old('description') ?></textarea>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-success px-4">Save Category</button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
