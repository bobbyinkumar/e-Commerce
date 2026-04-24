<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class Category extends BaseController
{
    public function index()
    {
        $categoryModel = new CategoryModel();
        $data['categories'] = $categoryModel->findAll();
        return view('admin/categories/index', $data);
    }

    public function create()
    {
        return view('admin/categories/create');
    }

    public function store()
    {
        $rules = [
            'name' => 'required|min_length[3]|is_unique[categories.name]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $categoryModel = new CategoryModel();
        $name = $this->request->getPost('name');
        
        $data = [
            'name'        => $name,
            'slug'        => url_title($name, '-', true),
            'description' => $this->request->getPost('description'),
            'sort_order'  => $this->request->getPost('sort_order') ?? 0,
        ];

        $categoryModel->insert($data);

        return redirect()->to('admin/categories')->with('success', 'Category created successfully');
    }

    public function edit($id = null)
    {
        $categoryModel = new CategoryModel();
        $data['category'] = $categoryModel->find($id);

        if (!$data['category']) {
            return redirect()->to('admin/categories')->with('error', 'Category not found');
        }

        return view('admin/categories/edit', $data);
    }

    public function update($id = null)
    {
        $categoryModel = new CategoryModel();
        $category = $categoryModel->find($id);

        if (!$category) {
            return redirect()->to('admin/categories')->with('error', 'Category not found');
        }

        $rules = [
            'name' => "required|min_length[3]|is_unique[categories.name,id,{$id}]",
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = $this->request->getPost('name');
        $data = [
            'name'        => $name,
            'slug'        => url_title($name, '-', true),
            'description' => $this->request->getPost('description'),
            'sort_order'  => $this->request->getPost('sort_order') ?? 0,
        ];

        $categoryModel->update($id, $data);

        return redirect()->to('admin/categories')->with('success', 'Category updated successfully');
    }

    public function delete($id = null)
    {
        $categoryModel = new CategoryModel();
        if ($categoryModel->delete($id)) {
            return redirect()->to('admin/categories')->with('success', 'Category deleted successfully');
        }
        return redirect()->to('admin/categories')->with('error', 'Failed to delete category');
    }
}
