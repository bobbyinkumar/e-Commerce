<?php

namespace App\Controllers\Account;

use App\Controllers\BaseController;

class Order extends BaseController
{
    public function dashboard()
    {
        $userId = session()->get('user_id');
        if (!$userId) return redirect()->to('login');

        $orderModel = new \App\Models\OrderModel();
        $wishlistModel = new \App\Models\WishlistModel();

        $totalOrders = $orderModel->where('user_id', $userId)->countAllResults();
        $pendingOrders = $orderModel->where('user_id', $userId)->whereIn('status', ['pending', 'processing'])->countAllResults();
        $wishlistItems = $wishlistModel->where('user_id', $userId)->countAllResults();

        $recentOrders = $orderModel->where('user_id', $userId)
                                   ->orderBy('created_at', 'DESC')
                                   ->limit(5)
                                   ->findAll();

        $walletModel = new \App\Models\WalletModel();
        $wallet = $walletModel->where('user_id', $userId)->first();
        $walletBalance = $wallet ? $wallet['balance'] : 0;

        return view('account/dashboard', [
            'totalOrders'   => $totalOrders,
            'pendingOrders' => $pendingOrders,
            'wishlistItems' => $wishlistItems,
            'recentOrders'  => $recentOrders,
            'walletBalance' => $walletBalance
        ]);
    }

    public function index()
    {
        $userId = session()->get('user_id');
        if (!$userId) return redirect()->to('login');

        $orderModel = new \App\Models\OrderModel();
        
        $data = [
            'orders' => $orderModel->where('user_id', $userId)
                                   ->orderBy('created_at', 'DESC')
                                   ->paginate(10, 'orders'),
            'pager'  => $orderModel->pager
        ];

        return view('account/orders', $data);
    }

    public function settings()
    {
        $userId = session()->get('user_id');
        if (!$userId) return redirect()->to('login');

        $userModel = new \App\Models\UserModel();
        $user = $userModel->find($userId);

        $addressModel = new \App\Models\AddressModel();
        $addresses = $addressModel->where('user_id', $userId)->orderBy('is_default', 'DESC')->findAll();

        return view('account/settings', [
            'user' => $user,
            'addresses' => $addresses
        ]);
    }

    public function wishlist()
    {
        $userId = session()->get('user_id');
        if (!$userId) {
            return redirect()->to('login');
        }

        $wishlistModel = new \App\Models\WishlistModel();
        $items = $wishlistModel->select('wishlists.*, products.name, products.price, products.sale_price, products.slug')
                               ->join('products', 'products.id = wishlists.product_id')
                               ->where('wishlists.user_id', $userId)
                               ->findAll();

        $imageModel = new \App\Models\ProductImageModel();
        foreach ($items as &$item) {
            $image = $imageModel->where('product_id', $item['product_id'])->first();
            $item['image'] = $image ? $image['image_path'] : 'https://via.placeholder.com/400x300';
        }

        return view('account/wishlist', ['items' => $items]);
    }

    public function updateProfile()
    {
        $userId = session()->get('user_id');
        if (!$userId) return redirect()->to('login');

        $userModel = new \App\Models\UserModel();
        
        $rules = [
            'name'  => 'required|min_length[3]',
            'email' => "required|valid_email|is_unique[users.email,id,{$userId}]",
            'phone' => 'permit_empty|min_length[10]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'  => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
        ];

        if ($userModel->update($userId, $data)) {
            // Update session if name changed
            session()->set('user_name', $data['name']);
            return redirect()->back()->with('success', 'Profile updated successfully.');
        }

        return redirect()->back()->with('error', 'Failed to update profile.');
    }

    public function updatePassword()
    {
        $userId = session()->get('user_id');
        if (!$userId) return redirect()->to('login');

        $userModel = new \App\Models\UserModel();
        $user = $userModel->find($userId);

        $rules = [
            'current_password' => 'required',
            'new_password'     => 'required|min_length[6]',
            'confirm_password' => 'required|matches[new_password]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $currentPassword = $this->request->getPost('current_password');
        if (!password_verify($currentPassword, $user['password'])) {
            return redirect()->back()->with('error', 'Current password is incorrect.');
        }

        $newData = [
            'password' => $this->request->getPost('new_password')
        ];

        if ($userModel->update($userId, $newData)) {
            return redirect()->back()->with('success', 'Password updated successfully.');
        }

        return redirect()->back()->with('error', 'Failed to update password.');
    }

    public function addressCreate()
    {
        $userId = session()->get('user_id');
        if (!$userId) return redirect()->to('login');
        return view('account/address_form', ['title' => 'Add New Address']);
    }

    public function addressStore()
    {
        $userId = session()->get('user_id');
        if (!$userId) return redirect()->to('login');

        $rules = [
            'name'        => 'required|min_length[3]',
            'phone'       => 'required|min_length[10]',
            'line1'       => 'required',
            'city'        => 'required',
            'state'       => 'required',
            'postal_code' => 'required',
            'country'     => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $addressModel = new \App\Models\AddressModel();
        
        // If this is the first address, make it default
        $count = $addressModel->where('user_id', $userId)->countAllResults();
        $isDefault = ($count == 0 || $this->request->getPost('is_default')) ? 1 : 0;

        if ($isDefault) {
            $addressModel->where('user_id', $userId)->set(['is_default' => 0])->update();
        }

        $data = [
            'user_id'     => $userId,
            'name'        => $this->request->getPost('name'),
            'phone'       => $this->request->getPost('phone'),
            'line1'       => $this->request->getPost('line1'),
            'line2'       => $this->request->getPost('line2'),
            'city'        => $this->request->getPost('city'),
            'state'       => $this->request->getPost('state'),
            'postal_code' => $this->request->getPost('postal_code'),
            'country'     => $this->request->getPost('country'),
            'is_default'  => $isDefault
        ];

        if ($addressModel->insert($data)) {
            return redirect()->to('account/settings')->with('success', 'Address added successfully.');
        }

        return redirect()->back()->with('error', 'Failed to add address.');
    }

    public function addressEdit($id)
    {
        $userId = session()->get('user_id');
        if (!$userId) return redirect()->to('login');

        $addressModel = new \App\Models\AddressModel();
        $address = $addressModel->where('user_id', $userId)->find($id);

        if (!$address) return redirect()->to('account/settings')->with('error', 'Address not found.');

        return view('account/address_form', [
            'title'   => 'Edit Address',
            'address' => $address
        ]);
    }

    public function addressUpdate($id)
    {
        $userId = session()->get('user_id');
        if (!$userId) return redirect()->to('login');

        $addressModel = new \App\Models\AddressModel();
        $address = $addressModel->where('user_id', $userId)->find($id);
        if (!$address) return redirect()->to('account/settings')->with('error', 'Address not found.');

        $rules = [
            'name'        => 'required|min_length[3]',
            'phone'       => 'required|min_length[10]',
            'line1'       => 'required',
            'city'        => 'required',
            'state'       => 'required',
            'postal_code' => 'required',
            'country'     => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $isDefault = $this->request->getPost('is_default') ? 1 : 0;
        if ($isDefault) {
            $addressModel->where('user_id', $userId)->set(['is_default' => 0])->update();
        }

        $data = [
            'name'        => $this->request->getPost('name'),
            'phone'       => $this->request->getPost('phone'),
            'line1'       => $this->request->getPost('line1'),
            'line2'       => $this->request->getPost('line2'),
            'city'        => $this->request->getPost('city'),
            'state'       => $this->request->getPost('state'),
            'postal_code' => $this->request->getPost('postal_code'),
            'country'     => $this->request->getPost('country'),
            'is_default'  => $isDefault
        ];

        if ($addressModel->update($id, $data)) {
            return redirect()->to('account/settings')->with('success', 'Address updated successfully.');
        }

        return redirect()->back()->with('error', 'Failed to update address.');
    }

    public function addressDelete($id)
    {
        $userId = session()->get('user_id');
        if (!$userId) return redirect()->to('login');

        $addressModel = new \App\Models\AddressModel();
        $address = $addressModel->where('user_id', $userId)->find($id);
        if (!$address) return redirect()->to('account/settings')->with('error', 'Address not found.');

        if ($addressModel->delete($id)) {
            // If deleted default, make another one default if exists
            if ($address['is_default']) {
                $another = $addressModel->where('user_id', $userId)->first();
                if ($another) {
                    $addressModel->update($another['id'], ['is_default' => 1]);
                }
            }
            return redirect()->to('account/settings')->with('success', 'Address deleted successfully.');
        }

        return redirect()->to('account/settings')->with('error', 'Failed to delete address.');
    }

    public function view($id)
    {
        $userId = session()->get('user_id');
        if (!$userId) return redirect()->to('login');

        $orderModel = new \App\Models\OrderModel();
        $order = $orderModel->where('id', $id)->where('user_id', $userId)->first();

        if (!$order) return redirect()->to('account/orders');

        $orderItemModel = new \App\Models\OrderItemModel();
        $items = $orderItemModel->where('order_id', $order['id'])->findAll();

        $addressModel = new \App\Models\AddressModel();
        $address = $addressModel->find($order['address_id']);

        return view('account/order_details', [
            'order'   => $order,
            'items'   => $items,
            'address' => $address
        ]);
    }

    public function invoice($id)
    {
        $userId = session()->get('user_id');
        if (!$userId) return redirect()->to('login');

        $orderModel = new \App\Models\OrderModel();
        $order = $orderModel->where('id', $id)->where('user_id', $userId)->first();

        if (!$order) return redirect()->to('account/orders');

        $orderItemModel = new \App\Models\OrderItemModel();
        $items = $orderItemModel->where('order_id', $order['id'])->findAll();

        $addressModel = new \App\Models\AddressModel();
        $address = $addressModel->find($order['address_id']);

        return view('account/invoice', [
            'order'   => $order,
            'items'   => $items,
            'address' => $address
        ]);
    }
}
