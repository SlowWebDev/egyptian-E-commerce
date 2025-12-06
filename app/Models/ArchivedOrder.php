<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArchivedOrder extends Model
{
    protected $fillable = [
        'original_order_id',
        'product_id',
        'product_slug',
        'product_title',
        'first_name',
        'last_name',
        'email',
        'phone',
        'quantity',
        'governorate',
        'address',
        'total',
        'message',
        'source_ip',
        'status',
        'fingerprint',
        'order_created_at',
        'archived_at',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'total' => 'integer',
        'order_created_at' => 'datetime',
        'archived_at' => 'datetime',
    ];
}
