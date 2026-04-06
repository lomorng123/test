<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductPrice extends Model
{
    protected $table = 'tbl_product_prices';
    protected $primaryKey = 'pro_price_id';
    public $timestamps = false; // 🔥 VERY IMPORTANT
    protected $fillable = [
        'pro_id',
        'emp_id',
        'price',
        'datetimes',
        'active'
    ];
}
