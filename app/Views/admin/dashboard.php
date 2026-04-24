<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid px-0">
    <!-- Header & Quick Actions -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h3 mb-0 text-gray-800">E-Commerce Command Center</h2>
            <p class="text-muted small mb-0">Overview of your store performance and customer activity.</p>
        </div>
        <div class="btn-group shadow-sm">
            <a href="<?= base_url('admin/products/create') ?>" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Add Product</a>
            <a href="#" class="btn btn-sm btn-success"><i class="fas fa-percentage"></i> New Coupon</a>
            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">More</button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#">Generate Report</a></li>
                <li><a class="dropdown-item" href="#">Store Settings</a></li>
            </ul>
        </div>
    </div>

    <!-- KPI Cards Row -->
    <div class="row">
        <!-- Total Revenue -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Revenue</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">₹<?= number_format($total_sales, 2) ?></div>
                            <div class="text-xs text-muted mt-2">Lifetime sales</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Avg Order Value -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Avg Order Value</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">₹<?= number_format($avg_order_value, 2) ?></div>
                            <div class="text-xs text-muted mt-2">Based on <?= $total_orders ?> orders</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Customers -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Customers</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_users ?></div>
                            <div class="text-xs text-info mt-2">Registered accounts</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Store Rating -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Avg Store Rating</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">4.8 / 5.0</div>
                            <div class="text-warning mt-1">
                                <i class="fas fa-star small"></i>
                                <i class="fas fa-star small"></i>
                                <i class="fas fa-star small"></i>
                                <i class="fas fa-star small"></i>
                                <i class="fas fa-star-half-alt small"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Content Area (Left) -->
        <div class="col-lg-8">
            <!-- Sales Chart -->
            <div class="card shadow mb-4 border-top-primary">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Sales Revenue Trend</h6>
                </div>
                <div class="card-body">
                    <canvas id="salesChart" height="200"></canvas>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Orders</h6>
                    <a href="<?= base_url('admin/orders') ?>" class="btn btn-sm btn-link text-decoration-none">View All Orders</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($recent_orders)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-3 text-muted">No recent orders found.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($recent_orders as $order): ?>
                                        <tr>
                                            <td>#<?= $order['id'] ?></td>
                                            <td><?= esc($order['customer_name'] ?? 'Guest') ?></td>
                                            <td>₹<?= number_format($order['total'], 2) ?></td>
                                            <td>
                                                <?php 
                                                    $statusClass = [
                                                        'pending'   => 'warning text-dark',
                                                        'completed' => 'success',
                                                        'shipped'   => 'info',
                                                        'cancelled' => 'danger'
                                                    ][$order['status']] ?? 'secondary';
                                                ?>
                                                <span class="badge bg-<?= $statusClass ?>"><?= ucfirst($order['status']) ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Recent Reviews -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Customer Reviews</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex mb-3 pb-3 border-bottom">
                        <div class="flex-shrink-0">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">JD</div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="d-flex justify-content-between">
                                <h6 class="mb-0">John Doe <span class="text-warning ms-2"><i class="fas fa-star"></i> 5</span></h6>
                                <small class="text-muted">2 mins ago</small>
                            </div>
                            <p class="small mb-0 text-muted">"Amazing product! The delivery was super fast and the quality is top-notch."</p>
                        </div>
                    </div>
                    <div class="d-flex mb-0">
                        <div class="flex-shrink-0">
                            <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">AS</div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="d-flex justify-content-between">
                                <h6 class="mb-0">Anita Sharma <span class="text-warning ms-2"><i class="fas fa-star"></i> 4</span></h6>
                                <small class="text-muted">1 hour ago</small>
                            </div>
                            <p class="small mb-0 text-muted">"Good quality for the price. Would recommend it."</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Widgets (Right) -->
        <div class="col-lg-4">
            <!-- Low Stock Alerts -->
            <div class="card shadow mb-4 border-left-danger">
                <div class="card-header py-3 bg-danger text-white">
                    <h6 class="m-0 font-weight-bold">Inventory Alerts</h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <?php if (empty($low_stock)): ?>
                            <div class="list-group-item text-center py-3 text-success">
                                <i class="fas fa-check-circle me-1"></i> All stock levels healthy
                            </div>
                        <?php else: ?>
                            <?php foreach ($low_stock as $item): ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                                    <div>
                                        <div class="small font-weight-bold"><?= esc($item['name']) ?></div>
                                        <div class="text-xs text-danger"><?= $item['stock_qty'] <= 0 ? 'Out of Stock' : 'Critically Low' ?></div>
                                    </div>
                                    <span class="badge bg-<?= $item['stock_qty'] <= 0 ? 'danger' : 'warning text-dark' ?> rounded-pill"><?= $item['stock_qty'] ?> left</span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Most Wishlisted -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-light">
                    <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-heart text-danger"></i> Most Wishlisted</h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex align-items-center py-3">
                            <img src="https://via.placeholder.com/40" class="rounded me-3">
                            <div class="flex-grow-1">
                                <div class="small font-weight-bold">Gaming Console Pro</div>
                                <div class="text-xs text-muted">85 people wishlisted</div>
                            </div>
                            <button class="btn btn-xs btn-outline-primary py-0 px-1"><i class="fas fa-tag"></i> Offer</button>
                        </div>
                        <div class="list-group-item d-flex align-items-center py-3">
                            <img src="https://via.placeholder.com/40" class="rounded me-3">
                            <div class="flex-grow-1">
                                <div class="small font-weight-bold">Canvas Shoes</div>
                                <div class="text-xs text-muted">42 people wishlisted</div>
                            </div>
                            <button class="btn btn-xs btn-outline-primary py-0 px-1"><i class="fas fa-tag"></i> Offer</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top Categories -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Sales by Category</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span>Electronics</span>
                            <span>65%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-primary" style="width: 65%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span>Fashion</span>
                            <span>25%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: 25%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span>Home & Kitchen</span>
                            <span>10%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-info" style="width: 10%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['17 Apr', '18 Apr', '19 Apr', '20 Apr', '21 Apr', '22 Apr', '23 Apr'],
            datasets: [{
                label: 'Daily Revenue (₹)',
                data: [42000, 38000, 55000, 48000, 62000, 75000, 68000],
                borderColor: '#4e73df',
                backgroundColor: 'rgba(78, 115, 223, 0.05)',
                fill: true,
                tension: 0.3,
                pointRadius: 4,
                pointBackgroundColor: '#4e73df'
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { 
                    beginAtZero: true,
                    grid: { drawBorder: false },
                    ticks: { callback: value => '₹' + value.toLocaleString() }
                },
                x: { grid: { display: false } }
            }
        }
    });
</script>

<style>
    .border-left-primary { border-left: 0.25rem solid #4e73df !important; }
    .border-left-success { border-left: 0.25rem solid #1cc88a !important; }
    .border-left-info { border-left: 0.25rem solid #36b9cc !important; }
    .border-left-warning { border-left: 0.25rem solid #f6c23e !important; }
    .border-left-danger { border-left: 0.25rem solid #e74a3b !important; }
    .text-xs { font-size: .75rem; }
    .btn-xs { padding: .1rem .3rem; font-size: .7rem; }
    .card-header { background-color: #f8f9fc; }
</style>

<?= $this->endSection() ?>