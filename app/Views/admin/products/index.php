<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-0">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h3 mb-0 text-gray-800">Product Inventory</h2>
            <p class="text-muted small mb-0">Manage your product catalog, stock levels, and pricing.</p>
        </div>
        <div>
            <a href="<?= base_url('admin/products/create') ?>" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus fa-sm text-white-50"></i> Add New Product
            </a>
        </div>
    </div>

    <!-- Product Stats Row -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm border-left-primary">
                <div class="card-body py-3">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Products</div>
                    <div class="h4 mb-0 font-weight-bold text-gray-800"><?= $total_products ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm border-left-danger">
                <div class="card-body py-3">
                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Out of Stock</div>
                    <div class="h4 mb-0 font-weight-bold text-gray-800">
                        <?= count(array_filter($products, fn($p) => $p['stock_qty'] <= 0)) ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm border-left-warning">
                <div class="card-body py-3">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Low Stock</div>
                    <div class="h4 mb-0 font-weight-bold text-gray-800">
                        <?= count(array_filter($products, fn($p) => $p['stock_qty'] > 0 && $p['stock_qty'] <= 10)) ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm border-left-success">
                <div class="card-body py-3">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Active Products</div>
                    <div class="h4 mb-0 font-weight-bold text-gray-800">
                        <?= count(array_filter($products, fn($p) => $p['status'] === 'active')) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Table Card -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 border-0">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control bg-light border-0" placeholder="Search products...">
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 border-0">Product</th>
                            <th class="border-0">SKU</th>
                            <th class="border-0">Category</th>
                            <th class="border-0">Price</th>
                            <th class="border-0">Stock</th>
                            <th class="border-0 text-center">Status</th>
                            <th class="border-0 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($products)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted">No products found. <a href="<?= base_url('admin/products/create') ?>">Add one now</a>.</div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($products as $product): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center overflow-hidden" style="width: 45px; height: 45px;">
                                                <?php if (!empty($product['primary_image'])): ?>
                                                    <img src="<?= base_url($product['primary_image']) ?>" alt="" class="img-fluid" style="object-fit: cover; width: 100%; height: 100%;">
                                                <?php else: ?>
                                                    <i class="fas fa-box text-muted"></i>
                                                <?php endif; ?>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark"><?= esc($product['name']) ?></div>
                                                <div class="text-xs text-muted">Created: <?= date('Y-m-d', strtotime($product['created_at'])) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><code class="text-xs"><?= esc($product['sku']) ?></code></td>
                                    <td><?= esc($product['category_name'] ?? 'Uncategorized') ?></td>
                                    <td>
                                        <div class="fw-bold text-dark">₹<?= number_format($product['price'], 2) ?></div>
                                    </td>
                                    <td>
                                        <?php if ($product['stock_qty'] <= 0): ?>
                                            <span class="badge bg-danger-soft text-danger px-2 py-1">Out of stock</span>
                                        <?php elseif ($product['stock_qty'] <= 10): ?>
                                            <span class="badge bg-warning-soft text-warning px-2 py-1"><?= $product['stock_qty'] ?> left</span>
                                        <?php else: ?>
                                            <span class="text-dark"><?= $product['stock_qty'] ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-<?= $product['status'] === 'active' ? 'success' : 'secondary' ?>-soft text-<?= $product['status'] === 'active' ? 'success' : 'secondary' ?> px-3">
                                            <?= ucfirst($product['status']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="<?= base_url('admin/products/edit/' . $product['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                            <a href="<?= base_url('admin/products/delete/' . $product['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this product?')"><i class="fas fa-trash"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white py-3 border-0 d-flex justify-content-between align-items-center">
            <div class="small text-muted">Showing <?= count($products) ?> products per page</div>
            <div class="admin-pagination">
                <?= $pager->links('default', 'bs5') ?>
            </div>
        </div>
    </div>
</div>

<style>
    .border-left-primary { border-left: 0.25rem solid #4e73df !important; }
    .border-left-danger { border-left: 0.25rem solid #e74a3b !important; }
    .border-left-warning { border-left: 0.25rem solid #f6c23e !important; }
    .border-left-success { border-left: 0.25rem solid #1cc88a !important; }
    .bg-success-soft { background-color: rgba(28, 200, 138, 0.1) !important; }
    .bg-danger-soft { background-color: rgba(231, 74, 59, 0.1) !important; }
    .bg-secondary-soft { background-color: rgba(133, 135, 150, 0.1) !important; }
    .text-xs { font-size: .75rem; }
</style>

<?= $this->endSection() ?>