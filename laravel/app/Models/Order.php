<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'plan_name',
        'amount',
        'status',
        'first_name',
        'last_name',
        'company_name',
        'country',
        'address',
        'city',
        'state',
        'pin_code',
        'phone',
        'email',
        'order_notes',
        'coupon_code',
        'discount_amount',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
