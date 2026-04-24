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

    public function detail($slug = null): string
    {
        return view('product_detail');
    }
}
