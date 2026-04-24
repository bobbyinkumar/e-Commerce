<?php

namespace App\Controllers\Account;

use App\Controllers\BaseController;

class Order extends BaseController
{
    public function dashboard(): string
    {
        return view('account/dashboard');
    }

    public function index(): string
    {
        return view('account/orders');
    }

    public function settings(): string
    {
        return view('account/settings');
    }

    public function wishlist(): string
    {
        $userId = session()->get('user_id');
        if (!$userId) {
            return redirect()->to('login');
        }

        $wishlistModel = new \App\Models\WishlistModel();
        $items = $wishlistModel->select('wishlists.*, products.name, products.price, products.sale_price, products.slug')
                               ->join('products', 'products.id = wishlists.product_id')
                               ->where('wishlists.user_id', $userId)
                               ->findAll();

        $imageModel = new \App\Models\ProductImageModel();
        foreach ($items as &$item) {
            $image = $imageModel->where('product_id', $item['product_id'])->first();
            $item['image'] = $image ? $image['image_path'] : 'https://via.placeholder.com/400x300';
        }

        return view('account/wishlist', ['items' => $items]);
    }
}
