<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'user_id', 'order_id', 'plan_id', 'name', 'billing_cycle', 'location',
        'software_os', 'price_recurring', 'status', 'panel_url', 'panel_username',
        'server_ip', 'server_port', 'admin_notes', 'next_due_at',
    ];

    protected function casts(): array
    {
        return ['price_recurring' => 'decimal:2', 'next_due_at' => 'datetime'];
    }

    public function user() { return $this->belongsTo(User::class); }
    public function order() { return $this->belongsTo(Order::class); }
    public function plan() { return $this->belongsTo(Plan::class); }
}
