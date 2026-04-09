<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'nm_id',
        'vendor_code',
        'brand',
        'title',
        'price',
        'sizes',
        'colors'
    ];
}
