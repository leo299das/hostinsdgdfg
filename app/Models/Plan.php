<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'badge', 'cpu', 'ram_gb', 'storage_gb',
        'storage_type', 'price_monthly', 'description', 'features', 'image',
        'is_featured', 'is_active', 'requires_quote', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'price_monthly' => 'decimal:2',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'requires_quote' => 'boolean',
        ];
    }

    public function category() { return $this->belongsTo(Category::class); }
    public function services() { return $this->hasMany(Service::class); }

    public function priceForCycle(string $cycle): float
    {
        $base = (float) $this->price_monthly;
        return match ($cycle) {
            'quarterly' => round($base * 3 * 0.90, 2),
            'yearly' => round($base * 12 * 0.80, 2),
            default => round($base, 2),
        };
    }
}
