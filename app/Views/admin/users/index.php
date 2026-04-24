<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Users Management</h2>
    <button class="btn btn-primary btn-sm"><i class="fas fa-user-plus"></i> Add New User</button>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="border-0">ID</th>
                        <th class="border-0">User Info</th>
                        <th class="border-0">Role</th>
                        <th class="border-0">Status</th>
                        <th class="border-0">Joined Date</th>
                        <th class="border-0 text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">No users found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                            <?php 
                                $names = explode(' ', $user['name']);
                                $initials = strtoupper(substr($names[0], 0, 1) . (isset($names[1]) ? substr($names[1], 0, 1) : ''));
                                $bgColors = ['primary', 'success', 'info', 'warning', 'danger', 'dark', 'secondary'];
                                $bgColor = $bgColors[$user['id'] % count($bgColors)];
                            ?>
                            <tr>
                                <td><?= $user['id'] ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-<?= $bgColor ?> text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-size: 14px; font-weight: bold;"><?= $initials ?></div>
                                        <div>
                                            <div class="fw-bold text-dark"><?= esc($user['name']) ?></div>
                                            <div class="small text-muted"><?= esc($user['email']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-<?= ($user['role'] === 'admin') ? 'dark' : 'info' ?> text-<?= ($user['role'] === 'admin') ? 'white' : 'dark' ?> fw-normal">
                                        <?= ucfirst(esc($user['role'])) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($user['is_active']): ?>
                                        <span class="badge bg-success fw-normal">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger fw-normal">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('M d, Y', strtotime($user['created_at'])) ?></td>
                                <td class="text-center">
                                    <a href="<?= base_url('admin/users/edit/' . $user['id']) ?>" class="btn btn-sm btn-outline-primary me-1"><i class="fas fa-edit"></i></a>
                                    <a href="<?= base_url('admin/users/toggle-status/' . $user['id']) ?>" class="btn btn-sm btn-outline-<?= $user['is_active'] ? 'danger' : 'success' ?>" <?= ($user['role'] === 'admin' && session()->get('user_id') == $user['id']) ? 'disabled' : '' ?>>
                                        <i class="fas fa-<?= $user['is_active'] ? 'ban' : 'check' ?>"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
