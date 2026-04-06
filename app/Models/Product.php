<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'tbl_products';
    protected $primaryKey = 'pro_id';
    public $timestamps = false; // 🔥 VERY IMPORTANT
    protected $fillable = [
        'cat_id',
        'pro_name',
        'picture',
    ];
}
