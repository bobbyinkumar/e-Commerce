<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\ProductImageModel;

class Product extends BaseController
{
    public function index()
    {
        $productModel = new ProductModel();
        
        $data['products'] = $productModel->select('products.*, categories.name as category_name, product_images.image_path as primary_image')
                                        ->join('categories', 'categories.id = products.category_id', 'left')
                                        ->join('product_images', 'product_images.product_id = products.id AND product_images.is_primary = 1', 'left')
                                        ->orderBy('products.created_at', 'DESC')
                                        ->paginate(10);
                                        
        $data['pager'] = $productModel->pager;
        $data['total_products'] = $productModel->countAllResults(false);
        
        return view('admin/products/index', $data);
    }

    public function create()
    {
        $categoryModel = new CategoryModel();
        $data['categories'] = $categoryModel->findAll();
        return view('admin/products/create', $data);
    }

    public function edit($id = null)
    {
        $productModel = new ProductModel();
        $categoryModel = new CategoryModel();
        $imageModel = new ProductImageModel();
        
        $data['product'] = $productModel->find($id);
        $data['categories'] = $categoryModel->findAll();
        $data['primary_image'] = $imageModel->where(['product_id' => $id, 'is_primary' => 1])->first();
        
        if (!$data['product']) {
            return redirect()->to('admin/products')->with('error', 'Product not found');
        }
        
        return view('admin/products/edit', $data);
    }

    public function store()
    {
        $rules = [
            'name'        => 'required|min_length[3]',
            'category_id' => 'required',
            'price'       => 'required|numeric',
            'stock_qty'   => 'required|integer',
            'image'       => 'uploaded[image]|max_size[image,2048]|is_image[image]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $productModel = new ProductModel();
        $imageModel = new ProductImageModel();

        $name = $this->request->getPost('name');
        $data = [
            'category_id' => $this->request->getPost('category_id'),
            'name'        => $name,
            'slug'        => url_title($name, '-', true),
            'description' => $this->request->getPost('description'),
            'price'       => $this->request->getPost('price'),
            'stock_qty'   => $this->request->getPost('stock_qty'),
            'status'      => 'active',
            'sku'         => strtoupper(substr($name, 0, 3)) . '-' . rand(1000, 9999)
        ];

        $productId = $productModel->insert($data);

        if ($productId) {
            $img = $this->request->getFile('image');
            if ($img->isValid() && !$img->hasMoved()) {
                $newName = $img->getRandomName();
                $img->move(ROOTPATH . 'uploads/products', $newName);
                
                $imageModel->insert([
                    'product_id' => $productId,
                    'image_path' => 'uploads/products/' . $newName,
                    'is_primary' => 1
                ]);
            }

            return redirect()->to('admin/products')->with('success', 'Product created successfully');
        }

        return redirect()->back()->withInput()->with('error', 'Failed to create product');
    }

    public function update($id = null)
    {
        $productModel = new ProductModel();
        $imageModel = new ProductImageModel();

        $product = $productModel->find($id);
        if (!$product) {
            return redirect()->to('admin/products')->with('error', 'Product not found');
        }

        $rules = [
            'name'        => 'required|min_length[3]',
            'category_id' => 'required',
            'price'       => 'required|numeric',
            'stock_qty'   => 'required|integer',
            'image'       => 'if_exist|max_size[image,2048]|is_image[image]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = $this->request->getPost('name');
        $data = [
            'category_id' => $this->request->getPost('category_id'),
            'name'        => $name,
            'slug'        => url_title($name, '-', true),
            'description' => $this->request->getPost('description'),
            'price'       => $this->request->getPost('price'),
            'stock_qty'   => $this->request->getPost('stock_qty'),
            'status'      => $this->request->getPost('status') ?? 'active',
        ];

        $productModel->update($id, $data);

        $img = $this->request->getFile('image');
        if ($img && $img->isValid() && !$img->hasMoved()) {
            $newName = $img->getRandomName();
            $img->move(ROOTPATH . 'uploads/products', $newName);
            
            // Optional: Mark old images as not primary or delete them
            $imageModel->where('product_id', $id)->update(null, ['is_primary' => 0]);

            $imageModel->insert([
                'product_id' => $id,
                'image_path' => 'uploads/products/' . $newName,
                'is_primary' => 1
            ]);
        }

        return redirect()->to('admin/products')->with('success', 'Product updated successfully');
    }

    public function delete($id = null)
    {
        $productModel = new ProductModel();
        if ($productModel->delete($id)) {
            return redirect()->to('admin/products')->with('success', 'Product deleted successfully');
        }
        return redirect()->to('admin/products')->with('error', 'Failed to delete product');
    }
}
