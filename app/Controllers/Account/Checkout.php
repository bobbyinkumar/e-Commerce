<?php

namespace App\Controllers\Account;

use App\Controllers\BaseController;

class Checkout extends BaseController
{
    public function index(): string
    {
        return view('checkout');
    }

    public function process()
    {
        // To be implemented
    }
}
