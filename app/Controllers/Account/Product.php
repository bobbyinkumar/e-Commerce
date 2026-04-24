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

        $query = $productModel->select('products.*, categories.name as category_name, product_images.image_path as primary_image')
                              ->join('categories', 'categories.id = products.category_id', 'left')
                              ->join('product_images', 'product_images.product_id = products.id AND product_images.is_primary = 1', 'left')
                              ->where('products.status', 'active');

        if (!empty($categorySlug)) {
            $query->where('categories.slug', $categorySlug);
        }

        $data = [
            'products'         => $query->paginate(9),
            'pager'            => $productModel->pager,
            'categories'       => $categoryModel->findAll(),
            'current_category' => $categorySlug,
            'total_count'      => $query->countAllResults(false)
        ];

        return view('shop', $data);
    }

    public function detail($slug = null): string
    {
        return view('product_detail');
    }
}
