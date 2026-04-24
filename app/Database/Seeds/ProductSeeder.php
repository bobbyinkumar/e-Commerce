<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\ProductModel;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $productModel = new ProductModel();

        $electronics = [
            [
                'category_id' => 1,
                'name'        => 'Smartphone Pro Max 256GB',
                'slug'        => 'smartphone-pro-max-256gb',
                'description' => 'Flagship smartphone with stunning OLED display and advanced triple-camera system.',
                'price'       => 84999.00,
                'sale_price'  => 79999.00,
                'stock_qty'   => 50,
                'sku'         => 'ELEC-SP-001',
                'status'      => 'active'
            ],
            [
                'category_id' => 1,
                'name'        => 'UltraThin Laptop 14-inch',
                'slug'        => 'ultrathin-laptop-14-inch',
                'description' => 'Lightweight laptop with powerful performance, 16GB RAM, and 512GB SSD.',
                'price'       => 62990.00,
                'sale_price'  => null,
                'stock_qty'   => 20,
                'sku'         => 'ELEC-LP-002',
                'status'      => 'active'
            ],
            [
                'category_id' => 1,
                'name'        => 'Wireless Noise Cancelling Headphones',
                'slug'        => 'wireless-noise-cancelling-headphones',
                'description' => 'Premium sound quality with active noise cancellation and 30-hour battery life.',
                'price'       => 15999.00,
                'sale_price'  => 12999.00,
                'stock_qty'   => 100,
                'sku'         => 'ELEC-HD-003',
                'status'      => 'active'
            ],
            [
                'category_id' => 1,
                'name'        => 'Smart Watch Series 7',
                'slug'        => 'smart-watch-series-7',
                'description' => 'Track your health and fitness with heart rate monitor and GPS.',
                'price'       => 24900.00,
                'sale_price'  => null,
                'stock_qty'   => 75,
                'sku'         => 'ELEC-SW-004',
                'status'      => 'active'
            ],
            [
                'category_id' => 1,
                'name'        => '4K Ultra HD Smart TV 55-inch',
                'slug'        => '4k-ultra-hd-smart-tv-55-inch',
                'description' => 'Immersive cinematic experience with HDR10+ and smart assistant support.',
                'price'       => 45999.00,
                'sale_price'  => 39999.00,
                'stock_qty'   => 15,
                'sku'         => 'ELEC-TV-005',
                'status'      => 'active'
            ],
            [
                'category_id' => 1,
                'name'        => 'Portable Bluetooth Speaker',
                'slug'        => 'portable-bluetooth-speaker',
                'description' => 'Compact and waterproof speaker with powerful bass and long-lasting battery.',
                'price'       => 3499.00,
                'sale_price'  => 2999.00,
                'stock_qty'   => 200,
                'sku'         => 'ELEC-SK-006',
                'status'      => 'active'
            ],
            [
                'category_id' => 1,
                'name'        => 'Gaming Console NextGen',
                'slug'        => 'gaming-console-nextgen',
                'description' => 'Experience high-fidelity gaming with lightning-fast load times.',
                'price'       => 49990.00,
                'sale_price'  => null,
                'stock_qty'   => 10,
                'sku'         => 'ELEC-GC-007',
                'status'      => 'active'
            ],
            [
                'category_id' => 1,
                'name'        => 'DSLR Camera 24.2MP',
                'slug'        => 'dslr-camera-24-2mp',
                'description' => 'Capture professional-grade photos and videos with ease.',
                'price'       => 38500.00,
                'sale_price'  => 35999.00,
                'stock_qty'   => 30,
                'sku'         => 'ELEC-CM-008',
                'status'      => 'active'
            ],
            [
                'category_id' => 1,
                'name'        => 'External SSD 1TB',
                'slug'        => 'external-ssd-1tb',
                'description' => 'High-speed data transfer and secure storage for your important files.',
                'price'       => 8999.00,
                'sale_price'  => 7499.00,
                'stock_qty'   => 150,
                'sku'         => 'ELEC-ST-009',
                'status'      => 'active'
            ],
            [
                'category_id' => 1,
                'name'        => 'Mechanical Gaming Keyboard',
                'slug'        => 'mechanical-gaming-keyboard',
                'description' => 'RGB backlit keys with customizable macros and tactile feedback.',
                'price'       => 4500.00,
                'sale_price'  => 3999.00,
                'stock_qty'   => 60,
                'sku'         => 'ELEC-KB-010',
                'status'      => 'active'
            ],
            [
                'category_id' => 1,
                'name'        => 'Ergonomic Wireless Mouse',
                'slug'        => 'ergonomic-wireless-mouse',
                'description' => 'Precision tracking and comfortable design for long working hours.',
                'price'       => 1999.00,
                'sale_price'  => null,
                'stock_qty'   => 120,
                'sku'         => 'ELEC-MS-011',
                'status'      => 'active'
            ],
            [
                'category_id' => 1,
                'name'        => 'Smart Home Security Camera',
                'slug'        => 'smart-home-security-camera',
                'description' => 'Monitor your home from anywhere with motion detection and night vision.',
                'price'       => 2999.00,
                'sale_price'  => 2499.00,
                'stock_qty'   => 90,
                'sku'         => 'ELEC-SC-012',
                'status'      => 'active'
            ],
            [
                'category_id' => 1,
                'name'        => 'Electric Toothbrush Smart Edition',
                'slug'        => 'electric-toothbrush-smart-edition',
                'description' => 'Superior cleaning with personalized pressure sensors and timers.',
                'price'       => 5499.00,
                'sale_price'  => 4999.00,
                'stock_qty'   => 40,
                'sku'         => 'ELEC-TB-013',
                'status'      => 'active'
            ],
            [
                'category_id' => 1,
                'name'        => 'Tablet Air 10.9-inch',
                'slug'        => 'tablet-air-10-9-inch',
                'description' => 'Powerful tablet with Liquid Retina display and support for stylus.',
                'price'       => 54900.00,
                'sale_price'  => null,
                'stock_qty'   => 25,
                'sku'         => 'ELEC-TB-014',
                'status'      => 'active'
            ],
            [
                'category_id' => 1,
                'name'        => 'Smart WiFi Router AX3000',
                'slug'        => 'smart-wifi-router-ax3000',
                'description' => 'Dual-band WiFi 6 for ultra-fast speeds and wider coverage.',
                'price'       => 7999.00,
                'sale_price'  => 6499.00,
                'stock_qty'   => 80,
                'sku'         => 'ELEC-RT-015',
                'status'      => 'active'
            ],
        ];

        foreach ($electronics as $product) {
            $productModel->insert($product);
        }
    }
}
