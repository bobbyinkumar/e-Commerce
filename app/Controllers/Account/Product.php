<?php

namespace App\Controllers\Account;

use App\Controllers\BaseController;

class Product extends BaseController
{
    public function index(): string
    {
        return view('shop');
    }

    public function detail($slug = null): string
    {
        return view('product_detail');
    }
}
