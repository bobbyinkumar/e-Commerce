<?php

namespace App\Controllers\Account;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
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
