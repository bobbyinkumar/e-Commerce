<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name'        => 'Electronics',
                'slug'        => 'electronics',
                'description' => 'Gadgets and devices'
            ],
            [
                'name'        => 'Fashion',
                'slug'        => 'fashion',
                'description' => 'Clothing and accessories'
            ],
            [
                'name'        => 'Home & Kitchen',
                'slug'        => 'home-kitchen',
                'description' => 'Essentials for your home'
            ],
        ];

        // Using Query Builder
        $this->db->table('categories')->insertBatch($data);
    }
}
