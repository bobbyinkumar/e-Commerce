<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'E-COM | Premium Shopping' ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #fcfcfc;
        }

        .navbar {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .navbar-brand {
            font-weight: 700;
            color: #2c3e50;
            font-size: 1.5rem;
        }

        .nav-link {
            font-weight: 500;
            color: #555;
            transition: color 0.3s;
        }

        .nav-link:hover {
            color: #4e73df;
        }

        .cart-badge {
            position: absolute;
            top: -5px;
            right: -10px;
            font-size: 0.65rem;
            padding: 0.25em 0.5em;
        }

        .footer {
            background-color: #212529;
            color: rgba(255, 255, 255, 0.7);
            padding: 4rem 0 2rem;
        }

        .footer h5 {
            color: white;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }

        .footer a {
            color: rgba(255, 255, 255, 0.5);
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer a:hover {
            color: white;
        }

        .btn-primary {
            background-color: #4e73df;
            border-color: #4e73df;
        }

        .no-caret::after {
            display: none !important;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top py-3">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url() ?>">
                <i class="fas fa-shopping-bag text-primary"></i> E-COM
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/') ?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('shop') ?>">Shop</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('categories') ?>">Categories</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('about') ?>">About</a></li>
                </ul>

                <div class="d-flex align-items-center">
                    <a href="#" class="btn btn-link text-dark me-3"><i class="fas fa-search"></i></a>
                    <?php if (session()->get('isLoggedIn')): ?>
                        <div class="dropdown me-3">
                            <a href="#" class="btn btn-link text-dark p-0 dropdown-toggle no-caret" data-bs-toggle="dropdown">
                                <i class="far fa-user fa-lg"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3">
                                <li class="px-3 py-2 border-bottom">
                                    <p class="mb-0 small text-muted">Welcome,</p>
                                    <p class="mb-0 fw-bold"><?= session()->get('user_name') ?></p>
                                </li>
                                <li><a class="dropdown-item py-2" href="<?= base_url('account') ?>"><i class="fas fa-user-circle me-2"></i> My Profile</a></li>
                                <li><a class="dropdown-item py-2" href="<?= base_url('account/orders') ?>"><i class="fas fa-box me-2"></i> My Orders</a></li>
                                <li><a class="dropdown-item py-2" href="<?= base_url('account/wishlist') ?>"><i class="fas fa-heart me-2"></i> Wishlist</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item py-2 text-danger" href="<?= base_url('logout') ?>"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="<?= base_url('login') ?>" class="btn btn-link text-dark me-3 p-0"><i class="far fa-user fa-lg"></i></a>
                    <?php endif; ?>
                    <a href="<?= base_url('account/wishlist') ?>" class="btn btn-link text-dark me-3 p-0 position-relative">
                        <i class="far fa-heart fa-lg"></i>
                        <?php
                            $wishlistCount = 0;
                            if (session()->get('isLoggedIn')) {
                                $wishlistModel = new \App\Models\WishlistModel();
                                $wishlistCount = $wishlistModel->where('user_id', session()->get('user_id'))->countAllResults();
                            }
                        ?>
                        <span class="badge rounded-pill bg-danger wishlist-badge" style="position: absolute; top: -5px; right: -10px; font-size: 0.65rem; padding: 0.25em 0.5em;"><?= $wishlistCount ?></span>
                    </a>
                    <a href="<?= base_url('cart') ?>" class="btn btn-link text-dark p-0 position-relative">
                        <i class="fas fa-shopping-cart fa-lg"></i>
                        <?php
                            $cartCount = 0;
                            if (session()->get('isLoggedIn')) {
                                $cartModel = new \App\Models\CartItemModel();
                                $cartCount = $cartModel->where('user_id', session()->get('user_id'))->countAllResults();
                            } else {
                                $guestCart = session()->get('guest_cart') ?? [];
                                $cartCount = count($guestCart);
                            }
                        ?>
                        <span class="badge rounded-pill bg-primary cart-badge"><?= $cartCount ?></span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer class="footer mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5>E-COM STORE</h5>
                    <p>Your one-stop destination for premium products. Quality and style delivered to your doorstep.</p>
                    <div class="mt-4">
                        <a href="#" class="me-3 fs-5"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="me-3 fs-5"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="me-3 fs-5"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
                <div class="col-md-2 mb-4">
                    <h5>Shop</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">New Arrivals</a></li>
                        <li><a href="#">Best Sellers</a></li>
                        <li><a href="#">Sale Items</a></li>
                    </ul>
                </div>
                <div class="col-md-2 mb-4">
                    <h5>Support</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">Contact Us</a></li>
                        <li><a href="#">Shipping Policy</a></li>
                        <li><a href="#">Returns & Exchanges</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Newsletter</h5>
                    <p>Subscribe to get special offers and once-in-a-lifetime deals.</p>
                    <div class="input-group">
                        <input type="email" class="form-control bg-dark border-secondary text-white" placeholder="Email address">
                        <button class="btn btn-primary" type="button">Join</button>
                    </div>
                </div>
            </div>
            <hr class="mt-5 border-secondary opacity-25">
            <div class="text-center small py-3">
                &copy; <?= date('Y') ?> E-COM Store. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- Toast Container -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="liveToast" class="toast align-items-center text-white border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <span id="toast-message"></span>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function showToast(message, type = 'success') {
            const toastEl = document.getElementById('liveToast');
            const toastMessage = document.getElementById('toast-message');
            
            toastEl.classList.remove('bg-success', 'bg-danger', 'bg-warning', 'bg-info');
            toastEl.classList.add('bg-' + type);
            toastMessage.innerText = message;
            
            const toast = new bootstrap.Toast(toastEl);
            toast.show();
        }
    </script>
</body>

</html>