<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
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
    ];

    protected $casts = [
        'quantity' => 'integer',
        'total' => 'integer',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
