<?php

namespace App\Controllers\Account;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Home extends BaseController
{
    public function index(): string
    {
        $productModel = new \App\Models\ProductModel();
        $categoryModel = new \App\Models\CategoryModel();

        // Featured Products (Join to get images)
        $featuredProducts = $productModel->select('products.*, categories.name as category_name, product_images.image_path as primary_image')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->join('product_images', 'product_images.product_id = products.id AND product_images.is_primary = 1', 'left')
            ->where('products.status', 'active')
            ->orderBy('products.created_at', 'DESC')
            ->limit(8)
            ->find();

        $data = [
            'title' => 'E-COM | Premium Shopping Destination',
            'featured_products' => $featuredProducts,
            'categories' => $categoryModel->limit(6)->find()
        ];

        return view('home', $data);
    }

    public function register()
    {
        if ($this->request->getMethod() === 'POST') {
            $userModel = new UserModel();

            $data = [
                'name'      => $this->request->getPost('username'),
                'email'     => $this->request->getPost('email'),
                'password'  => $this->request->getPost('password'),
                'role'      => 'customer',
                'is_active' => 1
            ];

            if ($userModel->insert($data)) {
                return redirect()->to('login')->with('success', 'Registration successful! Please login.');
            } else {
                return redirect()->back()->withInput()->with('errors', $userModel->errors());
            }
        }

        return view('register');
    }

    public function login()
    {
        if ($this->request->getMethod() === 'POST') {
            $userModel = new UserModel();
            $email = $this->request->getPost('email');
            $password = $this->request->getPost('password');

            $user = $userModel->where('email', $email)->first();

            if ($user && password_verify($password, $user['password'])) {
                // Check if user is active
                if (!$user['is_active']) {
                    return redirect()->back()->with('error', 'Your account is inactive. Please contact support.');
                }

                $sessionData = [
                    'user_id'    => $user['id'],
                    'user_name'  => $user['name'],
                    'user_email' => $user['email'],
                    'user_role'  => $user['role'],
                    'isLoggedIn' => true
                ];

                session()->set($sessionData);

                if ($user['role'] === 'admin') {
                    return redirect()->to('admin/dashboard');
                }
                return redirect()->to('account');
            } else {
                return redirect()->back()->with('error', 'Invalid email or password.');
            }
        }

        return view('login');
    }

    public function about(): string
    {
        return view('about');
    }

    public function categories(): string
    {
        $categoryModel = new \App\Models\CategoryModel();
        $productModel = new \App\Models\ProductModel();

        $categories = $categoryModel->findAll();

        foreach ($categories as &$category) {
            $category['product_count'] = $productModel->where('category_id', $category['id'])
                ->where('status', 'active')
                ->countAllResults();
        }

        return view('categories', ['categories' => $categories]);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('login')->with('success', 'You have been logged out successfully.');
    }
}
