<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'company', 'role', 'is_admin', 'wallet_balance',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'wallet_balance' => 'decimal:2',
        ];
    }

    public function canAccessAdmin(): bool
    {
        return in_array($this->role, ['super_admin', 'finance', 'support'], true) || $this->is_admin;
    }

    public function canManageFinance(): bool
    {
        return in_array($this->role, ['super_admin', 'finance'], true) || ($this->is_admin && $this->role === 'client');
    }

    public function canManageSupport(): bool
    {
        return in_array($this->role, ['super_admin', 'support'], true) || ($this->is_admin && $this->role === 'client');
    }

    public function orders() { return $this->hasMany(Order::class); }
    public function services() { return $this->hasMany(Service::class); }
    public function invoices() { return $this->hasMany(Invoice::class); }
    public function tickets() { return $this->hasMany(Ticket::class); }
    public function expenses() { return $this->hasMany(Expense::class); }
    public function walletTransactions() { return $this->hasMany(WalletTransaction::class); }
}
