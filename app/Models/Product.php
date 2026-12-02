<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'sku',
        'name',
        'category',
        'cost_price',
        'retail_price',
        'wholesale_price',
        'install_fee',
        'max_install_fee',
        'stock',
        'min_stock',
        'unit',
    ];
}