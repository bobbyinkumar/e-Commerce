<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function dashboard()
    {
        $orderModel = new OrderModel();
        $productModel = new ProductModel();
        $userModel = new UserModel();
        $db = \Config\Database::connect();

        // 1. Core KPIs
        $totalSales = $orderModel->selectSum('total')->first()['total'] ?? 0;
        $totalOrders = $orderModel->countAllResults();
        
        // 2. Avg Rating
        $avgRating = $db->table('reviews')->selectAvg('rating')->get()->getRowArray()['rating'] ?? 4.5;

        // 3. Recent Orders
        $recentOrders = $orderModel->select('orders.*, users.name as customer_name')
                                  ->join('users', 'users.id = orders.user_id', 'left')
                                  ->orderBy('orders.created_at', 'DESC')
                                  ->limit(5)
                                  ->findAll();

        // 4. Recent Reviews
        $recentReviews = $db->table('reviews')
                           ->select('reviews.*, users.name as user_name, products.name as product_name')
                           ->join('users', 'users.id = reviews.user_id', 'left')
                           ->join('products', 'products.id = reviews.product_id', 'left')
                           ->orderBy('reviews.created_at', 'DESC')
                           ->limit(3)
                           ->get()
                           ->getResultArray();

        // 5. Low Stock
        $lowStock = $productModel->where('stock_qty <=', 10)
                                 ->orderBy('stock_qty', 'ASC')
                                 ->limit(3)
                                 ->findAll();

        // 6. Most Wishlisted
        $mostWishlisted = $db->table('wishlists')
                            ->select('products.name, products.price, COUNT(wishlists.id) as wishlist_count')
                            ->join('products', 'products.id = wishlists.product_id')
                            ->groupBy('wishlists.product_id')
                            ->orderBy('wishlist_count', 'DESC')
                            ->limit(3)
                            ->get()
                            ->getResultArray();

        // 7. Sales by Category
        $salesByCategory = $db->table('order_items')
                             ->select('categories.name as category_name, SUM(order_items.total_price) as total_amount')
                             ->join('products', 'products.id = order_items.product_id')
                             ->join('categories', 'categories.id = products.category_id')
                             ->groupBy('products.category_id')
                             ->orderBy('total_amount', 'DESC')
                             ->get()
                             ->getResultArray();

        // 8. Sales Trend (Last 7 Days)
        $salesTrend = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $label = date('d M', strtotime($date));
            $dailyTotal = $orderModel->selectSum('total')
                                     ->where('DATE(created_at)', $date)
                                     ->first()['total'] ?? 0;
            $salesTrend['labels'][] = $label;
            $salesTrend['data'][] = (float)$dailyTotal;
        }

        $data = [
            'total_sales'      => $totalSales,
            'total_orders'     => $totalOrders,
            'avg_order_value'  => $totalOrders > 0 ? ($totalSales / $totalOrders) : 0,
            'total_users'      => $userModel->countAllResults(),
            'avg_rating'       => number_format($avgRating, 1),
            'recent_orders'    => $recentOrders,
            'recent_reviews'   => $recentReviews,
            'low_stock'        => $lowStock,
            'most_wishlisted'  => $mostWishlisted,
            'sales_by_category' => $salesByCategory,
            'sales_trend'      => $salesTrend
        ];

        return view('admin/dashboard', $data);
    }
}
