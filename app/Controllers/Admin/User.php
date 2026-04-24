<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class User extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $data['users'] = $userModel->orderBy('created_at', 'DESC')->findAll();
        return view('admin/users/index', $data);
    }

    public function create()
    {
        return view('admin/users/create');
    }

    public function store()
    {
        $rules = [
            'name'     => 'required|min_length[3]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'role'     => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $data = [
            'name'      => $this->request->getPost('name'),
            'email'     => $this->request->getPost('email'),
            'password'  => $this->request->getPost('password'),
            'phone'     => $this->request->getPost('phone'),
            'role'      => $this->request->getPost('role'),
            'is_active' => 1
        ];

        $userModel->insert($data);

        return redirect()->to('admin/users')->with('success', 'User created successfully');
    }

    public function edit($id = null)
    {
        $userModel = new UserModel();
        $data['user'] = $userModel->find($id);

        if (!$data['user']) {
            return redirect()->to('admin/users')->with('error', 'User not found');
        }

        return view('admin/users/edit', $data);
    }

    public function update($id = null)
    {
        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (!$user) {
            return redirect()->to('admin/users')->with('error', 'User not found');
        }

        $rules = [
            'name'  => 'required|min_length[3]',
            'email' => "required|valid_email|is_unique[users.email,id,{$id}]",
            'role'  => 'required'
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $rules['password'] = 'min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'  => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'role'  => $this->request->getPost('role'),
        ];

        if (!empty($password)) {
            $data['password'] = $password;
        }

        $userModel->update($id, $data);

        return redirect()->to('admin/users')->with('success', 'User updated successfully');
    }

    public function toggleStatus($id = null)
    {
        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (!$user) {
            return redirect()->back()->with('error', 'User not found');
        }

        // Prevent admin from deactivating themselves
        if ($user['role'] === 'admin' && session()->get('user_id') == $id) {
            return redirect()->back()->with('error', 'You cannot deactivate your own account');
        }

        $newStatus = $user['is_active'] ? 0 : 1;
        $userModel->update($id, ['is_active' => $newStatus]);

        $msg = $newStatus ? 'User activated successfully' : 'User deactivated successfully';
        return redirect()->back()->with('success', $msg);
    }
}
