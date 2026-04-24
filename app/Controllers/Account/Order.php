<?php

namespace App\Controllers\Account;

use App\Controllers\BaseController;

class Order extends BaseController
{
    public function dashboard(): string
    {
        return view('account/dashboard');
    }

    public function index(): string
    {
        return view('account/orders');
    }

    public function settings(): string
    {
        return view('account/settings');
    }

    public function wishlist(): string
    {
        return view('account/wishlist');
    }
}
