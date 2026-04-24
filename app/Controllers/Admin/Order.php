<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\AddressModel;

class Order extends BaseController
{
    public function index()
    {
        $orderModel = new OrderModel();
        
        $data['orders'] = $orderModel->select('orders.*, users.name as customer_name, users.email as customer_email')
                                     ->join('users', 'users.id = orders.user_id', 'left')
                                     ->orderBy('orders.created_at', 'DESC')
                                     ->paginate(10);
        
        $data['pager'] = $orderModel->pager;
        
        // Summary stats
        $data['total_orders'] = $orderModel->countAllResults(false);
        $data['pending_orders'] = $orderModel->where('status', 'pending')->countAllResults(false);
        $data['processing_orders'] = $orderModel->where('status', 'processing')->countAllResults(false);
        $data['completed_orders'] = $orderModel->where('status', 'completed')->countAllResults(false);
        
        return view('admin/orders/index', $data);
    }

    public function view($id = null)
    {
        $orderModel     = new OrderModel();
        $orderItemModel = new OrderItemModel();
        $addressModel   = new AddressModel();

        $data['order'] = $orderModel->select('orders.*, users.name as customer_name, users.email as customer_email, users.phone as customer_phone')
                                    ->join('users', 'users.id = orders.user_id', 'left')
                                    ->where('orders.id', $id)
                                    ->first();

        if (!$data['order']) {
            return redirect()->to('admin/orders')->with('error', 'Order not found');
        }

        $data['items'] = $orderItemModel->select('order_items.*, products.name as original_name, products.sku as product_sku')
                                        ->join('products', 'products.id = order_items.product_id', 'left')
                                        ->where('order_id', $id)
                                        ->findAll();

        $data['address'] = $addressModel->find($data['order']['address_id']);

        return view('admin/orders/view', $data);
    }

    public function updateStatus($id = null)
    {
        $orderModel = new OrderModel();
        $status = $this->request->getPost('status');

        if ($orderModel->update($id, ['status' => $status])) {
            return redirect()->back()->with('success', 'Order status updated to ' . ucfirst($status));
        }

        return redirect()->back()->with('error', 'Failed to update order status');
    }
}
