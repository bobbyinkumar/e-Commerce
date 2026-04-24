<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h3 mb-0 text-gray-800">Category Master List</h2>
            <p class="text-muted small mb-0">Manage product categories and their structure.</p>
        </div>
        <div>
            <a href="<?= base_url('admin/categories/create') ?>" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus fa-sm text-white-50"></i> Add New Category
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 border-0" style="width: 80px;">ID</th>
                            <th class="border-0">Category Name</th>
                            <th class="border-0">Slug</th>
                            <th class="border-0">Description</th>
                            <th class="border-0 text-center">Sort Order</th>
                            <th class="border-0 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($categories)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted">No categories found. <a href="<?= base_url('admin/categories/create') ?>">Add one now</a>.</div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($categories as $category): ?>
                                <tr>
                                    <td class="ps-4 text-muted small">#<?= $category['id'] ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= esc($category['name']) ?></div>
                                    </td>
                                    <td><code class="text-xs"><?= esc($category['slug']) ?></code></td>
                                    <td class="text-muted small"><?= esc($category['description']) ?: 'No description' ?></td>
                                    <td class="text-center"><?= $category['sort_order'] ?></td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="<?= base_url('admin/categories/edit/' . $category['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                            <a href="<?= base_url('admin/categories/delete/' . $category['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this category?')"><i class="fas fa-trash"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
