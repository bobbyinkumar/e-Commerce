<?= $this->extend('public_layout') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 1.5rem;">
                <div class="card-body p-5">
                    <div class="text-center mb-5">
                        <div class="bg-primary-soft text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                            <i class="fas fa-user-plus fa-2x"></i>
                        </div>
                        <h2 class="fw-bold">Create Account</h2>
                        <p class="text-muted">Join our community for a premium experience.</p>
                    </div>

                    <?php if (session()->getFlashdata('errors')): ?>
                        <div class="alert alert-danger small p-2 mb-4">
                            <ul class="mb-0">
                                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                    <li><?= $error ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>


                    <form action="<?= base_url('register') ?>" method="post">
                        <?= csrf_field() ?>

                        <div class="mb-4">
                            <label for="username" class="form-label small fw-bold">Full Name</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="far fa-user text-muted"></i></span>
                                <input type="text" class="form-control bg-light border-0 py-3" id="username" name="username" placeholder="John Doe" required autofocus>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label small fw-bold">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="far fa-envelope text-muted"></i></span>
                                <input type="email" class="form-control bg-light border-0 py-3" id="email" name="email" placeholder="john@example.com" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label small fw-bold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="fas fa-key text-muted"></i></span>
                                <input type="password" class="form-control bg-light border-0 py-3" id="password" name="password" placeholder="••••••••" required>
                            </div>
                        </div>

                        <div class="mb-4 form-check">
                            <input type="checkbox" class="form-check-input" id="terms" required>
                            <label class="form-check-label small" for="terms">I agree to the <a href="#" class="text-decoration-none">Terms & Conditions</a></label>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100 shadow py-3 mb-4">Create Account</button>

                        <div class="d-flex align-items-center mb-4">
                            <hr class="flex-grow-1 text-muted">
                            <span class="mx-3 small text-muted text-uppercase fw-bold">Or sign up with</span>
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
                            <p class="text-muted small">Already have an account? <a href="<?= base_url('login') ?>" class="fw-bold text-decoration-none">Sign In</a></p>
                        </div>

                    </form>
                </div>
                <div class="bg-light p-4 text-center border-top">
                    <p class="small text-muted mb-0">Join 10,000+ happy shoppers!</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-primary-soft { background-color: rgba(78, 115, 223, 0.1); }
</style>

<?= $this->endSection() ?>