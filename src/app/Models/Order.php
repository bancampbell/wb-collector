<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_id',
        'nm_id',
        'quantity',
        'total_price',
        'status',
        'order_date'
    ];
}
