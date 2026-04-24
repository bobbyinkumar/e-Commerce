<?php

namespace App\Models;

use CodeIgniter\Model;

class CouponModel extends Model
{
    protected $table            = 'coupons';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'code', 'type', 'value', 'min_order', 
        'max_uses', 'used_count', 'expires_at', 'is_active'
    ];
}
