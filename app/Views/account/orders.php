<?= $this->extend('account/layout') ?>

<?= $this->section('account_content') ?>

<div class="mb-4">
    <h3 class="fw-bold">My Orders</h3>
    <p class="text-muted">Review your order history and track active shipments.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light border-0">
                    <tr>
                        <th class="ps-4 py-3">Order #</th>
                        <th class="py-3">Date</th>
                        <th class="py-3 text-center">Status</th>
                        <th class="py-3">Total Amount</th>
                        <th class="py-3 text-center pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for($i=1; $i<=5; $i++): ?>
                    <tr>
                        <td class="ps-4 py-4 fw-bold text-dark">#ORD-102<?= $i ?></td>
                        <td>Apr 20, 2026</td>
                        <td class="text-center">
                            <span class="badge bg-success-soft text-success px-3 py-2 fw-normal rounded-pill">Delivered</span>
                        </td>
                        <td class="fw-bold">₹2,500</td>
                        <td class="text-center pe-4">
                            <div class="btn-group shadow-sm rounded">
                                <button class="btn btn-sm btn-white border px-3">Details</button>
                                <button class="btn btn-sm btn-outline-primary border px-3"><i class="fas fa-file-invoice"></i></button>
                            </div>
                        </td>
                    </tr>
                    <?php endfor; ?>
                    <tr>
                        <td class="ps-4 py-4 fw-bold text-dark">#ORD-1019</td>
                        <td>Apr 15, 2026</td>
                        <td class="text-center">
                            <span class="badge bg-danger-soft text-danger px-3 py-2 fw-normal rounded-pill">Cancelled</span>
                        </td>
                        <td class="fw-bold">₹1,800</td>
                        <td class="text-center pe-4">
                            <button class="btn btn-sm btn-white border px-3">Details</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    <nav>
        <ul class="pagination pagination-sm mb-0">
            <li class="page-item disabled"><a class="page-link border-0 shadow-sm mx-1 rounded" href="#">Previous</a></li>
            <li class="page-item active"><a class="page-link border-0 shadow-sm mx-1 rounded" href="#">1</a></li>
            <li class="page-item"><a class="page-link border-0 shadow-sm mx-1 rounded" href="#">2</a></li>
            <li class="page-item"><a class="page-link border-0 shadow-sm mx-1 rounded" href="#">Next</a></li>
        </ul>
    </nav>
</div>

<style>
    .btn-white { background: white; color: #555; }
    .btn-white:hover { background: #f8f9fc; color: #4e73df; }
    .bg-success-soft { background-color: rgba(28, 200, 138, 0.1); }
    .bg-danger-soft { background-color: rgba(231, 74, 59, 0.1); }
</style>

<?= $this->endSection() ?>
