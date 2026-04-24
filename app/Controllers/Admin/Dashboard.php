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

        $totalSales = $orderModel->selectSum('total')->first()['total'] ?? 0;
        $totalOrders = $orderModel->countAllResults();

        $data = [
            'total_sales'    => $totalSales,
            'total_orders'   => $totalOrders,
            'avg_order_value' => $totalOrders > 0 ? ($totalSales / $totalOrders) : 0,
            'total_products' => $productModel->countAllResults(),
            'total_users'    => $userModel->countAllResults(),
            'recent_orders'  => $orderModel->select('orders.*, users.name as customer_name')
                                          ->join('users', 'users.id = orders.user_id', 'left')
                                          ->orderBy('orders.created_at', 'DESC')
                                          ->limit(5)
                                          ->findAll(),
            'low_stock'      => $productModel->where('stock_qty <=', 10)
                                          ->orderBy('stock_qty', 'ASC')
                                          ->limit(3)
                                          ->findAll(),
        ];

        return view('admin/dashboard', $data);
    }
}
