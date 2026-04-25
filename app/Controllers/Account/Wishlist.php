<?php

namespace App\Controllers\Account;

use App\Controllers\BaseController;
use App\Models\WishlistModel;

class Wishlist extends BaseController
{
    public function toggle()
    {
        if (!$this->request->isAJAX()) {
            return redirect()->to('shop');
        }

        $userId = session()->get('user_id');
        if (!$userId) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Please login to manage your wishlist.',
                'redirect' => base_url('login')
            ]);
        }

        $productId = $this->request->getPost('product_id');
        $wishlistModel = new WishlistModel();

        $existing = $wishlistModel->where('user_id', $userId)
                                  ->where('product_id', $productId)
                                  ->first();

        if ($existing) {
            $wishlistModel->delete($existing['id']);
            $count = $wishlistModel->where('user_id', $userId)->countAllResults();
            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Removed from wishlist!',
                'action'  => 'removed',
                'count'   => $count
            ]);
        } else {
            $wishlistModel->insert([
                'user_id'    => $userId,
                'product_id' => $productId,
                'added_at'   => date('Y-m-d H:i:s')
            ]);
            $count = $wishlistModel->where('user_id', $userId)->countAllResults();
            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Added to wishlist!',
                'action'  => 'added',
                'count'   => $count
            ]);
        }
    }
}
