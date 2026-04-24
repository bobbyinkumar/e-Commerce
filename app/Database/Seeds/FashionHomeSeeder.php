<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\ProductModel;
use App\Models\ProductImageModel;

class FashionHomeSeeder extends Seeder
{
    public function run()
    {
        $productModel = new ProductModel();
        $imageModel = new ProductImageModel();

        // Fashion Products (Category ID: 2)
        $fashionProducts = [
            ['name' => 'Premium Cotton T-Shirt', 'price' => 999, 'sku' => 'FASH-TS-01'],
            ['name' => 'Slim Fit Denim Jeans', 'price' => 2499, 'sku' => 'FASH-JN-02'],
            ['name' => 'Summer Floral Dress', 'price' => 3299, 'sku' => 'FASH-DR-03'],
            ['name' => 'Classic Leather Jacket', 'price' => 5999, 'sku' => 'FASH-JK-04'],
            ['name' => 'Athletic Performance Shoes', 'price' => 4500, 'sku' => 'FASH-SH-05'],
            ['name' => 'Designer Silk Scarf', 'price' => 1200, 'sku' => 'FASH-SC-06'],
            ['name' => 'Woolen Winter Coat', 'price' => 7500, 'sku' => 'FASH-CT-07'],
            ['name' => 'Casual Linen Shirt', 'price' => 1800, 'sku' => 'FASH-SR-08'],
            ['name' => 'High-Waist Yoga Pants', 'price' => 2200, 'sku' => 'FASH-YP-09'],
            ['name' => 'Formal Tailored Blazer', 'price' => 4999, 'sku' => 'FASH-BZ-10'],
            ['name' => 'Knitted Cardigan Sweater', 'price' => 2800, 'sku' => 'FASH-SW-11'],
            ['name' => 'Canvas Weekend Bag', 'price' => 3500, 'sku' => 'FASH-BG-12'],
            ['name' => 'Luxury Polarized Sunglasses', 'price' => 2999, 'sku' => 'FASH-SG-13'],
            ['name' => 'Classic Polo Shirt', 'price' => 1499, 'sku' => 'FASH-PL-14'],
            ['name' => 'Bohemian Maxi Skirt', 'price' => 2600, 'sku' => 'FASH-SK-15'],
        ];

        // Home & Kitchen Products (Category ID: 3)
        $homeProducts = [
            ['name' => 'Stainless Steel Cookware Set', 'price' => 8500, 'sku' => 'HOME-CW-01'],
            ['name' => 'Memory Foam Pillow', 'price' => 1200, 'sku' => 'HOME-PL-02'],
            ['name' => 'Ceramic Dinnerware (12pc)', 'price' => 3499, 'sku' => 'HOME-DW-03'],
            ['name' => 'Digital Air Fryer 4L', 'price' => 5999, 'sku' => 'HOME-AF-04'],
            ['name' => 'Egyptian Cotton Bed Sheets', 'price' => 2800, 'sku' => 'HOME-BS-05'],
            ['name' => 'Modern Table Lamp', 'price' => 1500, 'sku' => 'HOME-LP-06'],
            ['name' => 'Electric Coffee Grinder', 'price' => 2200, 'sku' => 'HOME-CG-07'],
            ['name' => 'Non-Stick Baking Mat', 'price' => 800, 'sku' => 'HOME-BM-08'],
            ['name' => 'Aromatherapy Diffuser', 'price' => 1800, 'sku' => 'HOME-AD-09'],
            ['name' => 'Bamboo Cutting Board Set', 'price' => 1200, 'sku' => 'HOME-CB-10'],
            ['name' => 'Double-Walled Glass Mugs', 'price' => 999, 'sku' => 'HOME-MG-11'],
            ['name' => 'Portable Handheld Vacuum', 'price' => 3500, 'sku' => 'HOME-VC-12'],
            ['name' => 'Magnetic Knife Strip', 'price' => 1100, 'sku' => 'HOME-KS-13'],
            ['name' => 'Velvet Blackout Curtains', 'price' => 4200, 'sku' => 'HOME-CR-14'],
            ['name' => 'Smart Induction Cooktop', 'price' => 4800, 'sku' => 'HOME-IC-15'],
        ];

        foreach ($fashionProducts as $p) {
            $id = $productModel->insert([
                'category_id' => 2,
                'name'        => $p['name'],
                'slug'        => url_title($p['name'], '-', true),
                'description' => 'Premium quality ' . strtolower($p['name']) . ' from our latest collection.',
                'price'       => $p['price'],
                'stock_qty'   => rand(10, 50),
                'sku'         => $p['sku'],
                'status'      => 'active'
            ]);
            
            $imageModel->insert([
                'product_id' => $id,
                'image_path' => 'uploads/products/fashion.png',
                'is_primary' => 1
            ]);
        }

        foreach ($homeProducts as $p) {
            $id = $productModel->insert([
                'category_id' => 3,
                'name'        => $p['name'],
                'slug'        => url_title($p['name'], '-', true),
                'description' => 'Essential ' . strtolower($p['name']) . ' for your modern home and kitchen.',
                'price'       => $p['price'],
                'stock_qty'   => rand(10, 50),
                'sku'         => $p['sku'],
                'status'      => 'active'
            ]);
            
            $imageModel->insert([
                'product_id' => $id,
                'image_path' => 'uploads/products/home.png',
                'is_primary' => 1
            ]);
        }
    }
}
