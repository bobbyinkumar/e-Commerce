<?php

namespace App\Controllers\Account;

use App\Controllers\BaseController;

class Cart extends BaseController
{
    public function index(): string
    {
        $userId = session()->get('user_id');
        $cartItems = [];

        if ($userId) {
            $cartModel = new \App\Models\CartItemModel();
            $cartItems = $cartModel->select('cart_items.*, products.name, products.price, products.sale_price, products.slug')
                                   ->join('products', 'products.id = cart_items.product_id')
                                   ->where('cart_items.user_id', $userId)
                                   ->findAll();
            
            // Get first image for each product
            $imageModel = new \App\Models\ProductImageModel();
            foreach ($cartItems as &$item) {
                $image = $imageModel->where('product_id', $item['product_id'])->first();
                $item['image'] = $image ? $image['image_path'] : 'https://via.placeholder.com/80';
            }
        } else {
            // Guest cart from session
            $guestCart = session()->get('guest_cart') ?? [];
            if (!empty($guestCart)) {
                $productModel = new \App\Models\ProductModel();
                $imageModel = new \App\Models\ProductImageModel();
                foreach ($guestCart as $productId => $qty) {
                    $product = $productModel->find($productId);
                    if ($product) {
                        $image = $imageModel->where('product_id', $productId)->first();
                        $cartItems[] = [
                            'product_id' => $productId,
                            'qty'        => $qty,
                            'name'       => $product['name'],
                            'price'      => $product['price'],
                            'sale_price' => $product['sale_price'],
                            'slug'       => $product['slug'],
                            'image'      => $image ? $image['image_path'] : 'https://via.placeholder.com/80'
                        ];
                    }
                }
            }
        }

        return view('cart', ['cartItems' => $cartItems]);
    }

    public function add()
    {
        if (!$this->request->isAJAX()) {
            return redirect()->to('shop');
        }

        $productId = $this->request->getPost('product_id');
        $qty = $this->request->getPost('qty') ?? 1;
        $userId = session()->get('user_id');

        if (!$userId) {
            // Support guest cart via session
            $cart = session()->get('guest_cart') ?? [];
            if (isset($cart[$productId])) {
                $cart[$productId] += $qty;
            } else {
                $cart[$productId] = $qty;
            }
            session()->set('guest_cart', $cart);

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Product added to cart!',
                'count'   => count($cart)
            ]);
        }

        $cartModel = new \App\Models\CartItemModel();
        
        // Check if product already in cart
        $existing = $cartModel->where('user_id', $userId)
                              ->where('product_id', $productId)
                              ->first();

        if ($existing) {
            $cartModel->update($existing['id'], [
                'qty' => $existing['qty'] + $qty
            ]);
        } else {
            $cartModel->insert([
                'user_id'    => $userId,
                'product_id' => $productId,
                'qty'        => $qty,
                'added_at'   => date('Y-m-d H:i:s')
            ]);
        }

        $count = $cartModel->where('user_id', $userId)->countAllResults();

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Product added to cart!',
            'count'   => $count
        ]);
    }

    public function remove()
    {
        if (!$this->request->isAJAX()) {
            return redirect()->to('cart');
        }

        $productId = $this->request->getPost('product_id');
        $userId = session()->get('user_id');

        if ($userId) {
            $cartModel = new \App\Models\CartItemModel();
            $cartModel->where('user_id', $userId)
                      ->where('product_id', $productId)
                      ->delete();
            $count = $cartModel->where('user_id', $userId)->countAllResults();
        } else {
            $cart = session()->get('guest_cart') ?? [];
            if (isset($cart[$productId])) {
                unset($cart[$productId]);
            }
            session()->set('guest_cart', $cart);
            $count = count($cart);
        }

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Item removed from cart',
            'count'   => $count
        ]);
    }

    public function clear()
    {
        if (!$this->request->isAJAX()) {
            return redirect()->to('cart');
        }

        $userId = session()->get('user_id');

        if ($userId) {
            $cartModel = new \App\Models\CartItemModel();
            $cartModel->where('user_id', $userId)->delete();
        } else {
            session()->remove('guest_cart');
        }

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Cart cleared successfully',
            'count'   => 0
        ]);
    }
}
