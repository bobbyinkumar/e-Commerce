<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\ProductModel;
use App\Models\ProductImageModel;

class ElectronicsImageSeeder extends Seeder
{
    public function run()
    {
        $productModel = new ProductModel();
        $imageModel = new ProductImageModel();

        $products = $productModel->where('category_id', 1)->findAll();

        $images = [
            'uploads/products/smartphone.png',
            'uploads/products/laptop.png'
        ];

        foreach ($products as $index => $product) {
            // Assign smartphone image to odd indices, laptop to even
            $imagePath = ($index % 2 === 0) ? 'uploads/products/smartphone.png' : 'uploads/products/laptop.png';
            
            $imageModel->insert([
                'product_id' => $product['id'],
                'image_path' => $imagePath,
                'is_primary' => 1,
                'sort_order' => 0
            ]);
        }
    }
}
