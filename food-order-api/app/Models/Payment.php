<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'stripe_payment_id',
        'amount',
        'status',
        'error_message',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
