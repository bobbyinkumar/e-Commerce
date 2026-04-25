<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Frontend Routes (Account Namespace)
$routes->get('/', 'Account\Home::index');
$routes->get('/shop', 'Account\Product::index');
$routes->get('/product/(:any)', 'Account\Product::detail/$1');
$routes->post('/product/review/submit', 'Account\Product::submitReview');
$routes->get('/categories', 'Account\Home::categories');
$routes->get('/about', 'Account\Home::about');
$routes->get('/cart', 'Account\Cart::index');
$routes->post('/cart/add', 'Account\Cart::add');
$routes->post('/cart/remove', 'Account\Cart::remove');
$routes->post('/cart/clear', 'Account\Cart::clear');
$routes->post('/cart/update', 'Account\Cart::update');
$routes->post('/wishlist/toggle', 'Account\Wishlist::toggle');
$routes->get('/checkout', 'Account\Checkout::index');
$routes->post('/checkout/process', 'Account\Checkout::process');
$routes->get('/checkout/success/(:any)', 'Account\Checkout::success/$1');

// Authentication Routes (MUST BE MATCH FOR POST SUPPORT)
$routes->match(['get', 'post'], '/register', 'Account\Home::register');
$routes->match(['get', 'post'], '/login', 'Account\Home::login');
$routes->get('/logout', 'Account\Home::logout');

// Customer Account Routes
$routes->group('account', function ($routes) {
    $routes->get('/', 'Account\Order::dashboard');
    $routes->get('orders', 'Account\Order::index');
    $routes->get('orders/view/(:num)', 'Account\Order::view/$1');
    $routes->get('orders/invoice/(:num)', 'Account\Order::invoice/$1');
    $routes->get('wallet', 'Account\Wallet::index');
    $routes->post('wallet/add', 'Account\Wallet::addMoney');
    $routes->get('settings', 'Account\Order::settings');
    $routes->get('wishlist', 'Account\Order::wishlist');
    $routes->post('update-profile', 'Account\Order::updateProfile');
    $routes->post('update-password', 'Account\Order::updatePassword');
    
    // Address Management
    $routes->get('address/create', 'Account\Order::addressCreate');
    $routes->post('address/store', 'Account\Order::addressStore');
    $routes->get('address/edit/(:num)', 'Account\Order::addressEdit/$1');
    $routes->post('address/update/(:num)', 'Account\Order::addressUpdate/$1');
    $routes->get('address/delete/(:num)', 'Account\Order::addressDelete/$1');
});

// Admin Routes (Admin Namespace)
$routes->group('admin', function ($routes) {
    $routes->get('dashboard', 'Admin\Dashboard::dashboard');
    
    // Product Management
    $routes->get('products', 'Admin\Product::index');
    $routes->get('products/create', 'Admin\Product::create');
    $routes->post('products/store', 'Admin\Product::store');
    $routes->get('products/edit/(:num)', 'Admin\Product::edit/$1');
    $routes->post('products/update/(:num)', 'Admin\Product::update/$1');
    $routes->get('products/delete/(:num)', 'Admin\Product::delete/$1');

    // Category Management
    $routes->get('categories', 'Admin\Category::index');
    $routes->get('categories/create', 'Admin\Category::create');
    $routes->post('categories/store', 'Admin\Category::store');
    $routes->get('categories/edit/(:num)', 'Admin\Category::edit/$1');
    $routes->post('categories/update/(:num)', 'Admin\Category::update/$1');
    $routes->get('categories/delete/(:num)', 'Admin\Category::delete/$1');
    
    // Order Management
    $routes->get('orders', 'Admin\Order::index');
    $routes->get('orders/view/(:any)', 'Admin\Order::view/$1');
    $routes->post('orders/update-status/(:num)', 'Admin\Order::updateStatus/$1');
    
    // User Management
    $routes->get('users', 'Admin\User::index');
    $routes->get('users/create', 'Admin\User::create');
    $routes->post('users/store', 'Admin\User::store');
    $routes->get('users/edit/(:num)', 'Admin\User::edit/$1');
    $routes->post('users/update/(:num)', 'Admin\User::update/$1');
    $routes->get('users/toggle-status/(:num)', 'Admin\User::toggleStatus/$1');
    
    // Coupon Management
    $routes->get('coupons', 'Admin\Coupon::index');
    $routes->get('coupons/create', 'Admin\Coupon::create');
    $routes->get('coupons/edit/(:num)', 'Admin\Coupon::edit/$1');
});
