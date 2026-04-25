<?php

namespace App\Controllers\Account;

use App\Controllers\BaseController;

class Cart extends BaseController
{
    public function index()
    {
        $userId = session()->get('user_id');
        if (!$userId) {
            return redirect()->to('login')->with('error', 'Please login to view your cart.');
        }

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
            unset($item);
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
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Please login to add items to your cart.',
                'redirect' => base_url('login')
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

    public function update()
    {
        if (!$this->request->isAJAX()) {
            return redirect()->to('cart');
        }

        $userId = session()->get('user_id');
        if (!$userId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Login required']);
        }

        $productId = $this->request->getPost('product_id');
        $qty = (int) $this->request->getPost('qty');

        if ($qty < 1) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Minimum quantity is 1']);
        }

        $cartModel = new \App\Models\CartItemModel();
        
        // Find the record first to be safe
        $item = $cartModel->where('user_id', $userId)->where('product_id', $productId)->first();
        
        if ($item) {
            $updated = $cartModel->update($item['id'], ['qty' => $qty]);
            if ($updated) {
                return $this->response->setJSON(['status' => 'success']);
            }
        }

        return $this->response->setJSON(['status' => 'error', 'message' => 'Failed to update quantity']);
    }
}
