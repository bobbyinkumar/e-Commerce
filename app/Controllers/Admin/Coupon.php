<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Coupon extends BaseController
{
    public function index()
    {
        return view('admin/coupons/index');
    }

    public function create()
    {
        return view('admin/coupons/create');
    }

    public function edit($id = null)
    {
        return view('admin/coupons/create'); // Reusing create view for now
    }

    public function store()
    {
        // To be implemented
    }

    public function update($id = null)
    {
        // To be implemented
    }

    public function delete($id = null)
    {
        // To be implemented
    }
}
