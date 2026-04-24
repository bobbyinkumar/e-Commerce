<?= $this->extend('public_layout') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 1.5rem;">
                <div class="card-body p-5">
                    <div class="text-center mb-5">
                        <div class="bg-primary-soft text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                            <i class="fas fa-lock fa-2x"></i>
                        </div>
                        <h2 class="fw-bold">Welcome Back</h2>
                        <p class="text-muted">Enter your credentials to access your account.</p>
                    </div>

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success small mb-4">
                            <?= session()->getFlashdata('success') ?>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger small mb-4">
                            <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>


                    <form action="<?= base_url('login') ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <div class="mb-4">
                            <label for="email" class="form-label small fw-bold">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="far fa-envelope text-muted"></i></span>
                                <input type="email" class="form-control bg-light border-0 py-3" id="email" name="email" placeholder="name@example.com" required autofocus>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between">
                                <label for="password" class="form-label small fw-bold">Password</label>
                                <a href="#" class="small text-decoration-none">Forgot?</a>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="fas fa-key text-muted"></i></span>
                                <input type="password" class="form-control bg-light border-0 py-3" id="password" name="password" placeholder="••••••••" required>
                            </div>
                        </div>

                        <div class="mb-4 form-check">
                            <input type="checkbox" class="form-check-input" id="remember">
                            <label class="form-check-label small" for="remember">Remember me for 30 days</label>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100 shadow py-3 mb-4">Sign In</button>

                        <div class="d-flex align-items-center mb-4">
                            <hr class="flex-grow-1 text-muted">
                            <span class="mx-3 small text-muted text-uppercase fw-bold">Or continue with</span>
                            <hr class="flex-grow-1 text-muted">
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <a href="#" class="btn btn-outline-light border text-dark w-100 py-2">
                                    <img src="https://www.gstatic.com/images/branding/product/1x/googleg_48dp.png" width="18" class="me-2"> Google
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="#" class="btn btn-outline-light border text-dark w-100 py-2">
                                    <i class="fab fa-facebook text-primary me-2"></i> Facebook
                                </a>
                            </div>
                        </div>

                        <div class="text-center">
                            <p class="text-muted small">Don't have an account? <a href="<?= base_url('register') ?>" class="fw-bold text-decoration-none">Create Account</a></p>
                        </div>

                    </form>
                </div>
                <div class="bg-light p-4 text-center border-top">
                    <p class="small text-muted mb-0">Secure Login powered by E-COM</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-primary-soft { background-color: rgba(78, 115, 223, 0.1); }
</style>

<?= $this->endSection() ?>