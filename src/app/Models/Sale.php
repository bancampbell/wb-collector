<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'nm_id',
        'warehouse_name',
        'quantity',
        'price',
        'total_price',
        'sale_date'
    ];
}
