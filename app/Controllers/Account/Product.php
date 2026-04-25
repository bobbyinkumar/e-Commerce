<?php

namespace App\Controllers\Account;

use App\Controllers\BaseController;

class Product extends BaseController
{
    public function index(): string
    {
        $productModel = new \App\Models\ProductModel();
        $categoryModel = new \App\Models\CategoryModel();
        
        $categorySlug = $this->request->getGet('category');
        $minPrice = $this->request->getGet('min_price');
        $maxPrice = $this->request->getGet('max_price');
        $sort = $this->request->getGet('sort');
        $search = $this->request->getGet('search');

        $userId = session()->get('user_id');

        $query = $productModel->select('products.*, categories.name as category_name, product_images.image_path as primary_image')
                              ->join('categories', 'categories.id = products.category_id', 'left')
                              ->join('product_images', 'product_images.product_id = products.id AND product_images.is_primary = 1', 'left');

        if ($userId) {
            $query->select('IF(wishlists.id IS NOT NULL, 1, 0) as is_wishlisted')
                  ->join('wishlists', 'wishlists.product_id = products.id AND wishlists.user_id = ' . (int)$userId, 'left');
        } else {
            $query->select('0 as is_wishlisted');
        }

        $query->where('products.status', 'active');

        if (!empty($categorySlug)) {
            $query->where('categories.slug', $categorySlug);
        }

        if (!empty($minPrice)) {
            $query->where('products.price >=', $minPrice);
        }

        if (!empty($maxPrice)) {
            $query->where('products.price <=', $maxPrice);
        }

        if (!empty($search)) {
            $query->groupStart()
                  ->like('products.name', $search)
                  ->orLike('products.description', $search)
                  ->groupEnd();
        }

        switch ($sort) {
            case 'price_low':
                $query->orderBy('products.price', 'ASC');
                break;
            case 'price_high':
                $query->orderBy('products.price', 'DESC');
                break;
            case 'newest':
                $query->orderBy('products.created_at', 'DESC');
                break;
            default:
                $query->orderBy('products.created_at', 'DESC');
                break;
        }

        $data = [
            'products'         => $query->paginate(9, 'default'),
            'pager'            => $productModel->pager,
            'categories'       => $categoryModel->findAll(),
            'current_category' => $categorySlug,
            'min_price'        => $minPrice,
            'max_price'        => $maxPrice,
            'sort'             => $sort,
            'search'           => $search,
            'total_count'      => $query->countAllResults(false)
        ];

        return view('shop', $data);
    }

    public function detail($slug = null)
    {
        $productModel = new \App\Models\ProductModel();
        $imageModel = new \App\Models\ProductImageModel();
        $reviewModel = new \App\Models\ReviewModel();

        $product = $productModel->select('products.*, categories.name as category_name')
                                ->join('categories', 'categories.id = products.category_id', 'left')
                                ->where('products.slug', $slug)
                                ->first();

        if (!$product) {
            return redirect()->to('shop')->with('error', 'Product not found.');
        }

        $userId = session()->get('user_id');
        if ($userId) {
            $wishlistModel = new \App\Models\WishlistModel();
            $product['is_wishlisted'] = $wishlistModel->where('user_id', $userId)->where('product_id', $product['id'])->countAllResults() > 0;
        } else {
            $product['is_wishlisted'] = false;
        }

        $data = [
            'product' => $product,
            'images'  => $imageModel->where('product_id', $product['id'])->findAll(),
            'reviews' => $reviewModel->select('reviews.*, users.name as user_name')
                                     ->join('users', 'users.id = reviews.user_id')
                                     ->where('product_id', $product['id'])
                                     ->where('is_approved', 1)
                                     ->orderBy('created_at', 'DESC')
                                     ->findAll()
        ];

        return view('product_detail', $data);
    }

    public function submitReview()
    {
        if (!$this->request->isAJAX()) return redirect()->back();

        $userId = session()->get('user_id');
        if (!$userId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Please login to submit a review.']);
        }

        $productId = $this->request->getPost('product_id');
        $rating = $this->request->getPost('rating');
        $comment = $this->request->getPost('comment');

        if (!$rating || $rating < 1 || $rating > 5) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Please select a valid rating.']);
        }

        $reviewModel = new \App\Models\ReviewModel();
        
        // Check if user already reviewed this product
        $existingReview = $reviewModel->where('user_id', $userId)->where('product_id', $productId)->first();
        
        $data = [
            'user_id'     => $userId,
            'product_id'  => $productId,
            'rating'      => $rating,
            'comment'     => $comment,
            'is_approved' => 1 // Auto-approve for demo, usually needs admin approval
        ];

        if ($existingReview) {
            $reviewModel->update($existingReview['id'], $data);
        } else {
            $reviewModel->insert($data);
        }

        // Recalculate Product Rating
        $this->recalculateProductRating($productId);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Thank you! Your review has been posted.']);
    }

    private function recalculateProductRating($productId)
    {
        $reviewModel = new \App\Models\ReviewModel();
        $productModel = new \App\Models\ProductModel();

        $stats = $reviewModel->selectAvg('rating', 'avg_rating')
                             ->selectCount('id', 'total_reviews')
                             ->where('product_id', $productId)
                             ->where('is_approved', 1)
                             ->first();

        if ($stats) {
            $productModel->update($productId, [
                'rating'       => $stats['avg_rating'] ?? 0,
                'review_count' => $stats['total_reviews'] ?? 0
            ]);
        }
    }
}
