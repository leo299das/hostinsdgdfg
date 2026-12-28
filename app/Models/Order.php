<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'user_id', 'subtotal', 'discount', 'coupon_code',
        'total', 'status', 'payment_method', 'notes',
    ];

    protected function casts(): array
    {
        return ['subtotal' => 'decimal:2', 'discount' => 'decimal:2', 'total' => 'decimal:2'];
    }

    public function user() { return $this->belongsTo(User::class); }
    public function services() { return $this->hasMany(Service::class); }
    public function invoice() { return $this->hasOne(Invoice::class); }
}
